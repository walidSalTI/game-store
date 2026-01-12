<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\User;
use Illuminate\Container\Attributes\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Stripe\StripeClient;

class StripeController extends Controller
{
    public $stripe;

    public function __construct()
    {
        $this->stripe = new StripeClient(env('Secret_key'));
    }
    public function pay()
    {
        // $player = User::findOrFail($request->query('player_Id'));
        // $game = Game::findOrFail($gameId);

        // $couponId = $request->query('coupon_id');

        // $coupon = $player->coupons()
        //     ->where('coupons.id', $couponId)
        //     ->where('is_used', false)
        //     ->first();

        // if (!$coupon) {
        //     return response()->json(['message' => 'Invalid or used coupon'], 403);
        // }
        // $discount =  ($coupon->discount_amount * $game->price) / 100;
        // $finalPrice = max(
        //     0,
        //     $game->price - $discount
        // );

        // if ($player->wallet->balance < $finalPrice) {
        //     return response()->json(['message' => 'Insufficient balance'], 402);
        // }

        $checkoutSession = $this->stripe->checkout->sessions->create([
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => '$game->title',
                    ],
                    'unit_amount' => 100,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',

            'metadata' => [
                'player_id'   => '$player->id',
                'game_id'   => '$game->id',
                'coupon_id' => '$coupon->id',
            ],

            'success_url' => route('stripe.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'  => route('stripe.cancel'),
        ]);

        return redirect($checkoutSession->url);
    }



    //success method
    public function success(Request $request)
    {
        $sessionId = $request->query('session_id');

        if (!$sessionId) {
            abort(400, 'Missing session_id');
        }

        $session = $this->stripe
            ->checkout
            ->sessions
            ->retrieve($sessionId);

        if ($session->payment_status !== 'paid') {
            abort(403, 'Payment not completed');
        }

        $playerId   = $session->metadata->player_id;
        $gameId   = $session->metadata->game_id;
        $couponId = $session->metadata->coupon_id;

        $player   = User::findOrFail($playerId);
        $game   = Game::findOrFail($gameId);
        $coupon = $player->coupons()
            ->where('id', $couponId)
            ->where('is_used', false)
            ->firstOrFail();



        //test library logic



        try {
            $game->players()->syncWithoutDetaching([
                $playerId => [
                    'status' => 'playing',
                    'progress_percent' => 0,
                    'joined_at' => now(),
                ]
            ]);
            //connect to other serve
            $api = 'api/player/gamificationgamestore';
            $url = $game->game_server_url;
            $fullUrl = rtrim($url, '/') . '/' . $api;
            $playerData = [
                'name' => $player->name,
                'email' => $player->email,
                'player_id' => $player->id,
            ];
            try {
                $response = Http::withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])->post($fullUrl, $playerData);
            } catch (\Exception $e) {
                return [
                    'error' => 'Connection failed',
                    'details' => $e->getMessage(),
                    'body' => $response->json(),
                ];
            }
        } catch (\Exception $e) {
            // Log the exception for debugging
            return response()->json(['message' => 'Failed to join player to game.', 'error' => 'Internal server error'], 500);
        }
        //change balances
        $developer = User::findOrFail($game->developer_id);
        $player->wallet->decrement('balance', $session->amount_total / 100);
        $developer->wallet->increment('balance', $session->amount_total / 100);

        $player->coupons()->updateExistingPivot($couponId, [
            'is_used' => true,
        ]);
        return redirect()->route('payment.success');
    }


    public function afterSuccess()
    {
        return view('payment.success');
    }
}
