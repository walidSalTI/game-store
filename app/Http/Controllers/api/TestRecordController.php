<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\TestRecord;
use App\Models\Game;
use App\Models\Task;

class TestRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $game_id = $request->query('game_id');
        $game = Game::find($game_id);
        if (!isset($game) || $game->status != 'queue') {
            return response()->json(['message' => 'game not founded'], 404);
        }
        $data = $request->validate([
            'game_version_id' => 'required|exists:game_versions,id',
            'tester_id' => 'required|exists:users,id',
        ]);
        $data['claimed_at'] = now();
        DB::beginTransaction();
        try {
            //save the new test record 
            $testRecord = new TestRecord();
            // return response()->json($data);
            $testRecord->game_version_id = $data['game_version_id'];
            $testRecord->tester_id = $data['tester_id'];
            $testRecord->save();
            //change game status
            $game->status = 'testing';
            $game->save();
            DB::commit();
            return response()->json(['message' => 'Success', 'testRecord' => $testRecord]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $testRecord = TestRecord::find($id);
        
        if (!$testRecord) {
            return response()->json(['message' => 'Test Record not found'], 404);
        }



        $testRecordData = $request->validate([
            'final_main_story_hours' => 'nullable|numeric',
            'final_category_type' => 'nullable|exists:categories,id',
            'final_notes' => 'nullable|string|max:1000',
        ]);
        
        try {
            $currentTasks = $testRecord->gameVersion->game->tasks ?? collect();
        } catch (\Exception $e) {
            // If relationships fail, treat it as no current tasks
            $currentTasks = collect();
        }
        
        if ($currentTasks->isNotEmpty()) {
            $tasksData = $request->validate([
                'tasks' => ['required', 'array','size:' .$currentTasks->count()],
                'tasks.*.id' => ['required', 'integer', 'exists:tasks,id'],
                'tasks.*.status' => ['required', 'string', 'in:accepted,rejected'],
            ]);
            
            // Convert $currentTasks to an array of IDs for quick checking
            $currentTaskIds = $currentTasks->pluck('id')->all();
        } else {
            // Initialize tasksData to an empty array if no tasks are present
            $tasksData = ['tasks' => []];
        }
        DB::beginTransaction();

        try {
            // 3. Update the TestRecord with new data
            $testRecord->final_main_story_hours = $testRecordData['final_main_story_hours'] ?? $testRecord->final_main_story_hours;
            $testRecord->final_category_type = $testRecordData['final_category_type'] ?? $testRecord->final_category_type;
            $testRecord->final_notes = $testRecordData['final_notes'] ?? $testRecord->final_notes;
            $testRecord->save();

            // 4. Update the Tasks with new data (if tasks were present and validated)
            if (!empty($tasksData['tasks'])) {
                foreach ($tasksData['tasks'] as $tData) {
                    $taskId =  $tData['id'];
                    $newStatus = $tData['status'];

                    // Make sure this task belongs to this game
                    if (in_array($taskId, $currentTaskIds)) {
                        // Update the Task status
                        Task::where('id', $taskId)->update([
                            'status' => $newStatus,
                        ]);
                    }
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Update failed during transaction: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to complete update.', 'error' => 'An internal error occurred.'], 500);
        }


        // --- Step 5: Final Response ---

        return response()->json([
            'message' => 'Success',
            'testRecord' => $testRecord->refresh(),
            'tasks_processed_count' => count($tasksData['tasks']),
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
