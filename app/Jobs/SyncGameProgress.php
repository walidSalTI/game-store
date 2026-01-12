<?php
// use Illuminate\Bus\Queueable;
// use Illuminate\Contracts\Queue\ShouldQueue;
// use Illuminate\Foundation\Bus\Dispatchable;
// use Illuminate\Queue\InteractsWithQueue;
// use Illuminate\Queue\SerializesModels;
// use Illuminate\Support\Facades\Http;
// use Illuminate\Support\Facades\log;
// use App\Models\User;
// use App\Models\Game;
// // use App\Models\PlayerTask; // Assuming this model exists

// class SyncGameProgress implements ShouldQueue
// {
//     use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

//     protected $player;
//     protected $game;

//     public function __construct(User $player, Game $game)
//     {
//         $this->player = $player;
//         $this->game = $game;
//     }

//     public function handle(): void
//     {
//         // 1. Get Game Server URL
//         $serverUrl = $this->game->game_server_url;
//         if (empty($serverUrl)) {
//             // Log an error if the URL is missing
//             Log::error("Missing game server URL for Game ID: {$this->game->id}");
//             return;
//         }

//         // 2. Connect to the External Server and Get Data
//         try {
//             $response = Http::timeout(10)->get($serverUrl . '/api/player/progress', [
//                 // Send identifying data for the other server
//                 'user_id' => $this->player->id, 
//                 'game_slug' => $this->game->slug, // Use a slug or other key
//             ]);

//             // Check if the request was successful (2xx status code)
//             if ($response->successful()) {
//                 $externalData = $response->json();
                
//                 // 3. Update Player Tasks
//                 $this->updatePlayerTasks($externalData);

//             } else {
//                 Log::warning("External server failed for User ID: {$this->player->id}. Status: {$response->status()}");
//             }
//         } catch (\Exception $e) {
//             Log::error("HTTP connection failed for User ID: {$this->player->id}. Error: {$e->getMessage()}");
//         }
//     }

//     /**
//      * Helper to process external data and update the database.
//      */
//     protected function updatePlayerTasks(array $data): void
//     {
//         // Assuming $data['tasks'] contains an array like: 
//         // [{"task_id": 1, "status": "completed", "progress": 100}, ...]
        
//         if (isset($data['tasks']) && is_array($data['tasks'])) {
//             foreach ($data['tasks'] as $taskData) {
//                 // Find or Create the player_task record
//                 PlayerTask::updateOrCreate(
//                     [
//                         'user_id' => $this->player->id,
//                         'game_id' => $this->game->id,
//                         'task_id' => $taskData['task_id'],
//                     ],
//                     [
//                         'status' => $taskData['status'],
//                         'progress' => $taskData['progress'] ?? 0,
//                     ]
//                 );
//             }
//         }
//     }
// }