<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\User;
use App\Models\TriageRecords;
use App\Models\TestRecord;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;


class GameController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // $tester_id = $request->query('tester_id') ? $request->query('tester_id') : null;
        $urlSegments = $request->segments();
        $status = array_pop($urlSegments);
        $statusCode = 200;
        $games = [];
        $message = 'Success';
        $user = Auth::user();

        switch ($status) {
            case 'uploaded':
                $games = Game::with([
                    'category',
                    'gameVersions' => [
                        'platform',
                        'triageRecord',
                    ]
                ])->where('status', 'uploaded')
                    ->get();
                break;
            case 'triage_pending':
                $games = Game::with([
                    'category',
                    'gameVersions' => function ($query) use ($user) {
                        $query->with(['platform', 'triageRecord'])
                            ->whereHas('triageRecord', function ($q) use ($user) {
                                $q->where('brain_tester_id', $user->id);
                            });
                    }
                ])
                    ->whereHas('gameVersions.triageRecord', function ($query) use ($user) {
                        $query->where('brain_tester_id', $user->id);
                    })
                    ->where('status', 'triage_pending')
                    ->get();
                break;
            case 'queue':
                $games = Game::with([
                    'category',
                    'gameVersions' => [
                        'platform',
                        'triageRecord',
                    ]
                ])->where('status', 'queue')
                    ->get();
                break;
            case 'testing':
                $tester_id = $user->id;
                $games = Game::with([
                    'category',
                    // eager-load versions and, for each version, only this tester's testRecords
                    'gameVersions.platform',
                    'gameVersions.triageRecord',
                    'gameVersions.testRecord' => function ($q) use ($tester_id) {
                        $q->where('tester_id', $tester_id)->orderBy('created_at', 'desc');
                    },
                ])
                    ->where('status', 'testing')
                    ->whereExists(function ($query) use ($tester_id) {
                        // $query is a query builder; join test_records -> game_versions and ensure game_versions.game_id = games.id
                        $query->select(DB::raw(1))
                            ->from('test_records')
                            ->join('game_versions', 'test_records.game_version_id', '=', 'game_versions.id')
                            ->whereColumn('game_versions.game_id', 'games.id')  // link back to outer games table
                            ->where('test_records.tester_id', $tester_id);
                    })
                    ->get();

                break;
            case 'published':
                $games = Game::with([
                    'category',
                    'gameVersions' => [
                        'platform',
                    ]
                ])->where('status', 'published')
                    ->get();
                break;
            default:
                $statusCode = 404;
                $message = 'no such status';
                break;
        }

        if ($statusCode !== 200) {
            return response()->json(['error' => $message], $statusCode);
        }

        return response()->json(['message' => $message, "games" => $games], $statusCode);
    }
    public function brainTesterGetTesterGames(Request $request){
        $tester = $request->query('tester_id');
        $games = Game::with([
            'category',
            'tasks',
            'gameVersions.platform',
            'gameVersions.triageRecord',
            'gameVersions.testRecord' => function ($q) use ($tester) {
                $q->where('tester_id', $tester)
                    ->orderBy('created_at', 'desc');
            },
        ])
            ->whereExists(function ($query) use ($tester) {
                $query->select(DB::raw(1))
                    ->from('test_records')
                    ->join('game_versions', 'test_records.game_version_id', '=', 'game_versions.id')
                    ->whereColumn('game_versions.game_id', 'games.id')
                    ->where('test_records.tester_id', $tester);
            })
            ->get();
        return response()->json(['message' => "Success", "games" => $games], 200);
    }
    public function brainTesterGetTesterGame(Request $request, $game_id){
        $tester = $request->query('tester_id');
        $game = Game::with([
            'category',
            'tasks',
            'gameVersions.platform',
            'gameVersions.triageRecord',
            'gameVersions.testRecord' => function ($q) use ($tester) {
                $q->where('tester_id', $tester)
                    ->orderBy('created_at', 'desc');
            },
        ])
            ->where('id', $game_id)
            ->whereExists(function ($query) use ($tester) {
                $query->select(DB::raw(1))
                    ->from('test_records')
                    ->join('game_versions', 'test_records.game_version_id', '=', 'game_versions.id')
                    ->whereColumn('game_versions.game_id', 'games.id')
                    ->where('test_records.tester_id', $tester);
            })
            ->first();
        if(!$game){
            return response()->json(['error' => 'Game not found'],404);
        }
        return response()->json(['message' => "Success", "game" => $game], 200);

    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    //?developer_id
    //what should the single taks look like ?
    //  -kill 10 players in a single match 
    {
        $data = $request->all();
        if (isset($data['tasks']) && is_string($data['tasks'])) {
            $data['tasks'] = json_decode($data['tasks'], true);
        }
        $validated = validator($data, [
            //game 
            'title' => 'required|string',
            'image' => 'required|image|mimes:png,jpg',
            'short_description' => 'required|string',
            'long_description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'game_server_url' => 'nullable|url',
            'main_story' => 'nullable|numeric|min:0',
            'price' => 'nullable|numeric|min:0',
            //game version
            'version_string' => 'required|string',
            // 'platform_id' => 'required|exists:platforms,id',
            //tasks
            'tasks' => 'nullable|array',
            'tasks.*.name' => 'required|string|max:255',
            'tasks.*.description' => 'nullable|string',
            'tasks.*.reward' => 'required|numeric|min:0',
        ])->validate();
        $developer = Auth::user();
        $validated['developer_id'] = $developer->id;
        $validated['slug'] = str_replace(' ', '_', strtolower($data['title']));
        $validated['status'] = 'uploaded'; // it should be draft but for now make it uploaded
        $validated['file_path'] = 'games/' . $data['title'] . '/setup_v' . $data['version_string'] . 'exe'; //you should soter the actual game before make the path
        $validated['file_size_bytes'] = 220;
        $validated['auto_check_status'] = 'ok';
        $image = $request->file('image');
        $imageName  = time() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('images/games/'), $imageName);
        $validated['image'] = $imageName;
        DB::beginTransaction();
        try {
            //save the game
            $game = new Game();
            $game->title = $validated['title'];
            $game->slug = $validated['slug'];
            $game->image = $validated['image'];
            $game->short_description = $validated['short_description'];
            $game->long_description = $validated['long_description'];
            $game->category_id  = $validated['category_id'];
            $game->game_server_url = $validated['game_server_url'] ?? null;
            $game->main_story = $validated['main_story'];
            $game->price = $validated['price'];
            $game->status  = $validated['status'];
            $game->developer_id = $validated['developer_id'];
            $game->save();
            //save the game_version
            $version  = $game->gameVersions()->create([
                'version_string' => $validated['version_string'],
                'file_path' => $validated['file_path'],
                'file_size_bytes' => $validated['file_size_bytes'],
                'auto_check_status' => $validated['auto_check_status'],
            ]);
            //save the tasks
            if (!empty($validated['tasks']) && is_array($validated['tasks'])) {
                $tasksToInsert = [];
                foreach ($validated['tasks'] as $t) {
                    // ensure defaults for each task
                    $tasksToInsert[] = [
                        'game_id' => $game->id,
                        'name' => $t['name'],
                        'description' => $t['description'] ?? null,
                        'reward' => $t['reward'] ?? 0,
                        'status' => 'pending',
                    ];
                }
            }
            if (!empty($tasksToInsert)) {
                DB::table('tasks')->insert($tasksToInsert);
            }
            DB::commit();
            $game->load(['gameVersions', 'tasks', 'category']);

            return response()->json([
                'message' => 'Game created successfully',
                'game' => $game
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to create game',
                'error' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id, Request $request)
    {
        // $tester_id = $request->query('tester_id') ? $request->query('tester_id') : null;
        $testers = [];
        $urlSegments = $request->segments();
        $status = array_pop($urlSegments);
        $statusCode = 200;
        $user = Auth::user();
        $game = [];
        if (!Game::find($id)) {
            $statusCode = 404;
        }

        switch ($status) {
            case 'uploaded':
                $game = Game::with([
                    'category',
                    'gameVersions' => [
                        'platform',
                        'triageRecord',
                    ],
                    'tasks'
                ])->where('status', 'uploaded')
                    ->where('id', $id)
                    ->first();
                $statusCode = $game ? $statusCode : 404;
                break;
            case 'triage_pending':
                $game = Game::with([
                    'category',
                    'gameVersions.triageRecord',
                    'tasks'
                ])->where('status', 'triage_pending')
                    ->where('id', $id)
                    ->first();
                $statusCode = $game ? $statusCode : 404;
                break;
            case 'queue':
                $testers = User::whereIn('id', [3, 4])->get();
                $game = Game::with([
                    'category',
                    'gameVersions' => [
                        'platform',
                        'triageRecord',
                    ]
                ])->where('status', 'queue')
                    ->where('id', $id)
                    ->first();
                $statusCode = $game ? $statusCode : 404;
                break;
            case 'testing':
                $tester_id = $user->id;
                $game = Game::with([
                    'category',
                    'tasks',
                    'gameVersions.platform',
                    'gameVersions.triageRecord',
                    'gameVersions.testRecord' => function ($q) use ($tester_id) {
                        $q->where('tester_id', $tester_id)
                            ->orderBy('created_at', 'desc');
                    },
                ])
                    ->where('id', $id)
                    ->whereExists(function ($query) use ($tester_id) {
                        $query->select(DB::raw(1))
                            ->from('test_records')
                            ->join('game_versions', 'test_records.game_version_id', '=', 'game_versions.id')
                            ->whereColumn('game_versions.game_id', 'games.id')
                            ->where('test_records.tester_id', $tester_id);
                    })
                    ->first();
                $statusCode = $game ? $statusCode : 404;
                break;
            case 'published':
                $game = Game::with([
                    'category',
                    'tasks',
                    'gameVersions' => [
                        'platform',
                    ]
                ])->where('status', 'published')
                    ->where('id', $id)
                    ->first();
                $statusCode = $game ? $statusCode : 404;
                break;
            default:
                $statusCode = 404;
                break;
        }

        if ($statusCode !== 200) {
            return response()->json(['error' => "there is no game"], $statusCode);
        }

        return response()->json(['message' => "Success", "game" => $game, "testers" => $testers], $statusCode);
    }

    //to chnage status of the game on each clikc that change the game stored in
    public function changeStatus(string $id)
    {
        $game = Game::find($id);
        if (!$game) {
            return response()->json(['error' => 'Game not found'], 404);
        }

        $gameStatus = $game->status;
        DB::beginTransaction();

        try {
            if ($gameStatus === 'uploaded') {
                $game->status = 'triage_pending';
                $game->save();

                $version = $game->gameVersions->last();

                TriageRecords::create([
                    'brain_tester_id' => Auth::user()->id,
                    'game_version_id' => $version->id,
                    'triage_status' => 'claimed',
                    'claimed_at' => now(),
                ]);

                $result = ['message' => 'Game moved to triage_pending'];
            } elseif ($gameStatus === 'queue') {
                $game->status = 'testing';
                $game->save();

                $version = $game->gameVersions->last();

                TestRecord::create([
                    'tester_id' => 2,
                    'game_version_id' => $version->id,
                    'claimed_at' => now(),
                ]);

                $result = ['message' => 'Game moved to testing'];
            } else {
                DB::rollBack();  // rollback manually here
                return response()->json(['message' => 'Invalid status'], 404);
            }

            DB::commit();
            return response()->json($result, 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed', 'message' => $e->getMessage()], 500);
        }
    }

    public function acceptOrReject(Request $request, string $game_id)
    {

        $fate = $request->query('game_fate'); // expected 'accept' or 'reject'
        $game = Game::find($game_id);

        // Basic validation: game must exist and be in testing status
        if (! $game || $game->status !== 'testing') {
            return response()->json(['message' => 'fail', 'reason' => 'game not found or not in testing'], 400);
        }

        // Get the latest version for this game (safe)
        $versions = $game->gameVersions ?? collect();
        $version = $versions->last();
        if (! $version) {
            return response()->json(['message' => 'fail', 'reason' => 'game version not found'], 400);
        }

        $testRecord = null;
        $testRecord = $version->testRecord; // returns model or null

        if (! $testRecord) {
            return response()->json(['message' => 'fail', 'reason' => 'test record not found'], 400);
        }

        // Validate fate
        if (! in_array($fate, ['accept', 'reject'], true)) {
            return response()->json(['message' => 'fail', 'reason' => 'invalid fate value'], 400);
        }

        DB::beginTransaction();
        try {
            if ($fate === 'accept') {
                $game->status = 'published';
                $testRecord->accepted = 1;
                $testRecord->published_at = now();
            } else { // reject
                $game->status = 'rejected';
                $testRecord->accepted = 0;
            }

            // Save both, still inside transaction
            $game->save();
            $testRecord->save();

            DB::commit();

            //send to game server logic 

            if ($fate === 'accept') {
                // Capture the return value from the other server
                $otherServerResponse = $this->saveAcceptedTasksInGameServer($game);

                return response()->json([
                    'message' => 'success',
                    'fate' => $fate,
                    'game' => $game->fresh(),
                    'testRecord' => $testRecord->fresh(),
                    // This will show ['message' => 'tasks added successfully'] from the other server
                    'other_server_output' => $otherServerResponse
                ], 200);
            }

            return response()->json([
                'message' => 'success', 
                'fate' => $fate,
                'game' => $game->fresh(),                 // fresh to reflect DB state
                'testRecord' => $testRecord->fresh(),     // fresh to reflect DB state
                'gameVersion' => $version,
            ], 200);
        } catch (\Throwable $e) {
            DB::rollBack();
            // single fail response for exceptions (500)
            return response()->json([
                'message' => 'fail',
                'reason' => 'server_error',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $gameId)
    {
        $game = Game::firstOrFail($gameId);
        $user = Auth::user();
        if ($user->getRoleNames()->contains('developer')) {
            if ($game->developer_id != Auth::user()->id) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }
        }
        $game->delete();
        return response()->json(['message' => 'Game deleted successfully'], 200);
    }
    public function developerGames()
    {
        $developer = Auth::user();
        $games = Game::with(['category', 'gameVersions', 'tasks'])
            ->where('developer_id', $developer->id)
            ->get();
        return response()->json(['message' => 'Success', 'games' => $games], 200);
    }
    public function developerGame($gameId)
    {
        $developer = Auth::user();
        $game = Game::with(['category', 'gameVersions', 'tasks'])
            ->where('developer_id', $developer->id)
            ->findOrFail($gameId);
        return response()->json(['message' => 'Success', 'game' => $game], 200);
    }


    public function saveAcceptedTasksInGameServer(Game $game)
    {
        $acceptedTasks = $game->tasks()->where('status', 'accepted')->get();

        // Safety check: are there tasks to send?
        if ($acceptedTasks->isEmpty()) {
            return ['error' => 'No tasks with status "accepted" found for this game.'];
        }

        $api = 'api/tasks/gamificationgamestore';
        $formattedTasks = $acceptedTasks->map(function ($task) {
            return [
                'name' => $task->name,
                'description' => $task->description,
                'reward' => $task->reward,
                'task_gamestore_id' => $task->id,
            ];
        })->toArray();

        $fullUrl = rtrim($game->game_server_url, '/') . '/' . $api;

        try {
            $response = Http::post($fullUrl, ['tasks' => $formattedTasks]);

            // Return the JSON body from the other server
            return $response->json();
        } catch (\Exception $e) {
            return ['error' => 'Connection failed', 'details' => $e->getMessage()];
        }
    }
}   
