<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\StripeController;
use App\Models\Game;
use App\Models\User;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Jobs\SyncGameProgress;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class GamePlayerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        // Get the player_id from query parameters
        $player = Auth::user();

        // Get games with gameVersion relationship
        $games = $player->games()->with('gameVersions')->get();

        return response()->json([
            'message' => 'Successfully retrieved games.',
            'games' => $games
        ], 200);
    }
    /**
     * Store a newly created resource in storage.
     */


    public function store(string $game_id, Request $request)
    {
        $request->validate([
            'coupon_id' => 'nullable|integer|exists:coupons,id',
        ]);

        $game = Game::findOrFail($game_id);
        $user = Auth::user();

        // 1. Check if already joined
        if ($game->players()->where('user_id', $user->id)->exists()) {
            return response()->json(['message' => 'Already joined'], 409);
        }

        // 2. Wrap everything in a transaction
        return DB::transaction(function () use ($game, $user, $request) {

            $finalPrice = $game->price;

            // Handle Coupon logic
            if (isset($request->coupon_id)) {
                $coupon = $user->coupons()
                    ->where('coupons.id', $request->coupon_id)
                    ->wherePivot('is_used', false) // Use wherePivot for columns in the middle table
                    ->first();

                if (!$coupon) {
                    return response()->json(['message' => 'Invalid coupon'], 403);
                }

                $discount = ($coupon->discount_percentage * $game->price) / 100;
                $finalPrice = max(0, $game->price - $discount);
                $user->coupons()->updateExistingPivot($coupon->id, ['is_used' => true]);
            }

            // 3. Financial Transaction
            $wallet = $user->wallet()->lockForUpdate()->first();
            if ($wallet->balance < $finalPrice) {
                return response()->json(['message' => 'Insufficient balance'], 402);
            }

            $wallet->decrement('balance', $finalPrice);
            $developer = User::findOrFail($game->developer_id);
            $developer->wallet()->increment('balance', $finalPrice);

            // 4. Attach Player
            $game->players()->attach($user->id, [
                'status' => 'playing',
                'progress_percent' => 0,
                'joined_at' => now(),
            ]);

            // 5. External API Call
            try {
                $response = Http::timeout(10)->post(rtrim($game->game_server_url, '/') . '/api/player/gamificationgamestore', [
                    'name' => $user->name,
                    'email' => $user->email,
                    'player_id' => $user->id,
                ]);

                if ($response->failed()) {
                    throw new \Exception('Game server rejected the request');
                }
            } catch (\Exception $e) {
                // Option: Rollback transaction if API fails? 
                // If you want the payment to fail if the API fails, throw an exception here.
                throw $e;
            }

            return response()->json([
                'message' => 'Success',
                'game_server_response' => $response->json()
            ], 201);
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $gameId)
    {
        $game = Game::with(['gameVersions', 'tasks'])->find($gameId);
        if (!isset($game)) {
            return response()->json(['message' => 'game not found'], 404);
        }
        //change after auth
        $data = $request->validate([
            'player_id' => 'required|integer|exists:users,id',
        ]);
        $player = User::find($data['player_id']);
        $hasGame = $player->games()->where('game_id', $gameId)->exists();
        if (!$hasGame) {
            return response()->json(['message' => 'you don\'t have this game in your library']);
        }
        return response()->json([
            'message' => 'game found successfuly',
            'game' => $game
        ], 200);
    }

    public function syncPlayerTasks(string $game_id)
    {
        // 1. Get the User (player) and Game records
        $user = Auth::user();
        $game = Game::find($game_id);

        if (!$game) {
            return response()->json(['error' => 'Game not found.'], 404);
        }

        // 2. Build the external API URL
        $baseUrl = rtrim($game->game_server_url, '/');
        // Use YOUR user ID for the external server's player_id
        $endpoint = "/api/player/$user->id/tasks/gamificationgamestore";
        $externalApiUrl = $baseUrl . $endpoint;

        // 3. Send the HTTP Request
        try {
            $response = Http::get($externalApiUrl);
            if ($response->failed()) {
                return response()->json([
                    'error' => 'External server request failed.',
                    'status' => $response->status(),
                ], 502);
            }

            $externalData = $response->json();

            // FIX: Access the 'tasks' array inside the response
            $externalTasks = $externalData['tasks'] ?? [];
        } catch (\Exception $e) {
            return response()->json(['error' => 'Could not connect: ' . $e->getMessage()], 503);
        }

        // 4. Process and Save the Data
        $syncedCount = 0;
        $tableName = 'player_task';

        DB::beginTransaction();

        try {
            $taskIdsInGame = Task::where('game_id', $game->id)->pluck('id');
            $alreadyRewardedTaskIds = DB::table($tableName)
                ->where('user_id', $user->id)
                ->whereIn('task_id', $taskIdsInGame)
                ->where('rewarded', true) // Only grab the ones already paid out
                ->pluck('task_id')
                ->toArray();
            DB::table($tableName)
                ->where('user_id', $user->id)
                ->whereIn('task_id', $taskIdsInGame)
                ->delete();
            foreach ($externalTasks as $taskData) {
                if (!isset($taskData['taskData']['id'])) {
                    continue;
                }

                $taskId = $taskData['taskData']['id'];
                $isRewarded = in_array($taskId, $alreadyRewardedTaskIds);
                // Prepare the data
                $data = [
                    'user_id'     => $user->id,
                    'task_id'     => $taskId,
                    'points'      => (int) ($taskData['reward'] ?? 0),
                    'achieved'    => (bool) $taskData['achieved'],
                    'rewarded'    => $isRewarded,
                    'achieved_at' => $taskData['achieved_at'] ? Carbon::parse($taskData['achieved_at']) : null,
                    'updated_at'  => Carbon::now(),
                ];

                // Using updateOrInsert is cleaner than manual checking
                DB::table($tableName)->updateOrInsert(
                    $data
                );

                $syncedCount++;
            }
            $points = $this->calcPointsAndChangeStatus();
            $this->updateUserAccoutn($points,$game);
            DB::commit();

            return response()->json([
                'message' => 'Player tasks synced successfully.',
                'synced_count' => $syncedCount,
                'user_id' => $user->id,
                'game_id' => $game->id,
                'tasks' => $user->tasks()->where('game_id', $game->id)->get(),
                'ponts_earned' => $points,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Database error during task sync: ' . $e->getMessage()], 500);
        }
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    public function calcPointsAndChangeStatus()
    {
        $player = Auth::user();
        $tasksPlayerRecords = $player->tasks()
            ->wherePivot('achieved', true)
            ->wherePivot('rewarded', false)
            ->get();
        $points = 0;
        foreach ($tasksPlayerRecords as $taskRecord) {
            $points += $taskRecord->pivot->points;
            //mark as rewarded
            $taskRecord->pivot->rewarded = true;
            $taskRecord->pivot->save();
        }
        return $points;
    }
    public function updateUserAccoutn($points,$game)
    {
        $player = Auth::user();
        $categoryComplement = abs($game->category->points - 100);
        $mainStoryComplement = abs($game->main_story_points - 100);
        $totalComplement = $categoryComplement + $mainStoryComplement +1;
        $storePoints = ($points / $totalComplement);
        $player->account->points += $storePoints;
        $player->account->save();
    }
}
