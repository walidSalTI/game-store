<?php


namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\User;
use App\Models\GameVersion;
use App\Models\TriageRecords;
use App\Models\Notification;
use App\Models\AssignmentQueue;
use App\Models\TestRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class TriageRecordsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        // $games2 = Game::where('id','2')->first();
        // $versions = $games2->versions;
        // return response()->json(['message' => 'Success',"game" => $games2], 200);

        $games = Game::with(['gameVersions'])
            ->where('status', 'uploaded')
            ->orderBy('created_at', 'desc')->get();
        return response()->json(['message' => 'Success', "game" => $games], 200);
    }

    public function store(Request $request)
    {
        //there is no direct store funcoin for triage record 
    }




    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    public function changeStatus(string $triageRecord_id, Request $request)
    {
        // --- 1. Find the Record and Basic Checks ---
        $triageRecord = TriageRecords::with('gameVersion.game')->find($triageRecord_id);
        $status = $request->query('fate');
        if (!$triageRecord) {
            // Use standard HTTP status constants for clarity
            return response()->json(['message' => 'Triage record not found'], 404);
        }

        $game = $triageRecord->gameVersion->game;

        if ($game->status !== 'triage_pending') {
            return response()->json(
                ['message' => 'Cannot perform this action. Game status is currently ' . $game->status . '.'],
                Response::HTTP_CONFLICT // 409 Conflict is often better for business logic rule violations
            );
        }
        if (
            $triageRecord->is_game === null
            || $triageRecord->category_valid === null
            || $triageRecord->main_story_estimate_hours === null
            || $triageRecord->main_story_confidence === null
        ) {
            return response()->json(
                ['message' => 'Cannot perform this action. Triage record is incomplete.'],
                Response::HTTP_BAD_REQUEST
            );
        }
        try {
            $data = $request->validate([
                'priority' => 'nullable|integer|min:0|max:5',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], Response::HTTP_UNPROCESSABLE_ENTITY);
        }
        // --- 3. Status Handling ---
        switch ($status) {
            case 'accepted':
                // Explicitly set the variables for cleaner transaction logic
                $gameVersion = $triageRecord->gameVersion;
                $testerId = $request->query('tester_id');

                DB::beginTransaction();
                try {
                    // Update Triage Record Status
                    $triageRecord->update([
                        'triage_status' => 'accepted',
                        'completed_at' => now(),
                    ]);

                    if ($testerId) {
                        // Scenario A: Direct Assignment (Move to 'testing')
                        $game->status = 'testing';
                        $game->save();

                        // Create New Test Record
                        $testRecord = new TestRecord();
                        $testRecord->game_version_id = $gameVersion->id;
                        $testRecord->tester_id = $testerId;
                        $testRecord->save();

                        DB::commit();
                        return response()->json(['message' => 'Game status updated to testing and new test record created.'], 200);
                    }

                    // Scenario B: Assignment to Queue (Move to 'queue')
                    $game->status = 'queue';
                    $game->save();

                    // Create Queue Assignment
                    $assignmentQueue = new AssignmentQueue();
                    $assignmentQueue->game_version_id = $gameVersion->id;
                    $assignmentQueue->triage_record_id = $triageRecord->id;
                    $assignmentQueue->status = 'waiting';


                    // Use array key existence check from validated data
                    if (isset($data['priority'])) {
                        $assignmentQueue->priority = $data['priority'];
                    }

                    $assignmentQueue->save();

                    DB::commit();
                    return response()->json(['message' => 'Game status updated to queue and new assignment queue record created.'], 200);
                } catch (\Exception $e) {
                    DB::rollBack();
                    return response()->json(
                        ['error' => 'Failed to update game status or create subsequent records.', 'msg' => $e->getMessage()],
                        500
                    );
                }

                // Add cases for other statuses (e.g., 'rejected', 'deferred')
            case 'rejected':
                $developerId = $game->developer_id;
                $developer = User::where('id', $developerId)->first();
                $developerEmail = $developer->email;
                $game->delete();
                return response()->json([
                    'status' => 'success',
                    'message' => 'email sended and game deleted.',
                    'dev' => $developerEmail,
                ]);
                break;

            default:
                return response()->json(['message' => "Invalid status action: {$status}"], Response::HTTP_BAD_REQUEST);
        }
    }


    /**
     * since there is no store in triage record, so we updated the new record here
     */
    public function update(Request $request, string $triageRecord_id)
    {
        $triageRecord = TriageRecords::find($triageRecord_id);
        if (!$triageRecord) {
            return response()->json(['message' => 'triage record not found'], 404);
        }

        $data = $request->validate([
            'is_game' => 'sometimes|boolean',
            'category_valid' => 'sometimes|boolean',
            'main_story_estimate_hours' => 'sometimes|integer|min:0',
            'main_story_confidence' => 'sometimes|integer|min:1|max:5',
            'notes' => 'nullable|string',
        ]);

        try {
            $triageRecord->fill($data);
            $triageRecord->save();

            return response()->json([
                'message' => 'triage record updated successfully',
                'triage_record' => $triageRecord
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update triage record',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
