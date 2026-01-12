    <?php

    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\api\TriageRecordsController;
    use App\Http\Controllers\api\GameController;
    use App\Http\Controllers\api\TestRecordController;
    use App\Http\Controllers\api\UserController;
    use App\Http\Controllers\api\GamePlayerController;
    use App\Http\Controllers\api\AuthController;
    use App\Http\Controllers\api\PointController;
    use App\Http\Controllers\api\CouponController;
use App\Http\Controllers\api\CouponUserController;
use App\Http\Controllers\api\StripeController;
use App\Models\TriageRecords;
    use App\Models\TestRecord;

    //login and register
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(
        function () {
            Route::post('/logout', [AuthController::class, 'logout']);
             //player
                Route::get('games/published', [GameController::class, 'index']);
                Route::get('games/{game_id}/published', [GameController::class, 'show']);
                Route::post('games/{game_id}/players', [GamePlayerController::class, 'store']);
                Route::get('library/games', [GamePlayerController::class, 'index']);
                Route::get('library/games/{game_id}', [GamePlayerController::class, 'show']);
                Route::get('points',[PointController::class,'show']);
                //coupons
                Route::get('user/coupons', [CouponUserController::class, 'getUserCoupons']);
                Route::get('coupons',[CouponController::class,'index']);
                Route::get('coupons/user',[CouponUserController::class,'index']);
                Route::get('coupons/{coupon_id}',[CouponController::class,'show']);
                Route::post('coupons/buy',[CouponUserController::class,'buyCoupon']);
                //sync task
                Route::put('games/{gameId}/players/sync-tasks', [GamePlayerController::class, 'syncPlayerTasks'])
                    ->name('player.tasks.sync');
            //brain tester routes
            Route::middleware(['role:brain_tester'])->group(function () {
                //inside the page (developer_braintester)
                Route::get('games/uploaded', [GameController::class, 'index']);
                Route::get('games/{game_id}/uploaded', [GameController::class, 'show']);
                Route::put('games/{game_id}/chnagestatus', [GameController::class, 'changeStatus']);
                // Route::post('games/{game_id}',[TriageRecords::class,'store']);
                //inside the page (braintester_storage)
                Route::get('games/triage_pending', [GameController::class, 'index']);
                Route::get('games/{game_id}/triage_pending', [GameController::class, 'show']);
                // Route::apiResource('triage', TriageRecordsController::class); //all needed CRUD for triage 
                Route::put('triage/{triageRecord_id}', [TriageRecordsController::class, 'update']); //all needed CRUD for triage 
                Route::put('triage/{triage_id}/midacceptorreject', [TriageRecordsController::class, 'changeStatus']);

                //inside the page (braintester_queue)
                Route::get('games/queue', [GameController::class, 'index']);
                Route::get('games/{game_id}/queue', [GameController::class, 'show']);
                Route::post('testrecord', [TestRecordController::class, 'store']);

                //inside the page (braintester_tester)
                Route::get('testers', [UserController::class, 'getTesters']);
                Route::get('games/braintester/testing', [GameController::class, 'brainTesterGetTesterGames']);  
                Route::get('games/{game_id}/braintester/testing', [GameController::class, 'brainTesterGetTesterGame']);
            });
            //tester routes
            Route::middleware(['role:tester'])->group(function () {
                Route::get('games/testing', [GameController::class, 'index']);
                Route::get('games/{game_id}/testing', [GameController::class, 'show']);
                Route::put('testrecord/{testrecord_id}', [TestRecordController::class, "update"]);
                Route::put('games/{game_id}/acceptorreject', [GameController::class, 'acceptOrReject']);
            });
            //developer
            //delete game
            Route::middleware(['permission:delete_game'])->delete('games/{game_id}', [GameController::class, 'destroy']);
            Route::middleware(['role:developer'])->group(function () {
                Route::post('games', [GameController::class, 'store']);
                Route::get('games/specific_developer',[GameController::class, 'developerGames']);
                Route::get('games/{game_id}/specific_developer',[GameController::class, 'developerGame']);
            });
            //admin routes
            Route::middleware(['role:admin'])->group(function () {
                //deal with coupons
                Route::get('coupons/admin/all',[CouponController::class,'indexForAdmin']);
                Route::get('coupons/admin/{id}',[CouponController::class,'showForAdmin']);
                Route::apiResource('coupons', CouponController::class)->except(['index', 'show']);
                //deal with users
                Route::apiResource('users', UserController::class);
                Route::get('users/roles/testers', [UserController::class, 'getTesters']);
                Route::get('users/roles/braintesters', [UserController::class, 'getBrainTesters']);
                Route::get('users/roles/developers', [UserController::class, 'getDevelopers']);
                Route::get('users/roles/players', [UserController::class, 'getPlayers']);
            });
        }


    );
    // List games that are uploaded and ready for triage
    Route::get('triage/games', [TriageRecordsController::class, 'index']);

    // Show single game detail (including the latest version)
    // Route::get('triage/games/{game}', [TriageController::class, 'show']);

    // Claim a game for triage (brain tester clicks "Test" on frontend)
    // Route::post('triage/games/{game}/claim', [TriageController::class, 'claim']);

    Route::get('test/{game_id}' ,[GameController::class,'saveAcceptedTasksInGameServer']);