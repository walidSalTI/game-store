<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Coupon;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CouponUserController extends Controller
{
    public function getUserCoupons()
    {
        $user = Auth::user();
        $coupons = $user->coupons()->where('is_used', false)->get();
        return response()->json($coupons);
    }
    public function index()
    {
        $user = Auth::user();
        $coupons = $user->coupons()->where('is_used', false)->get();
        return response()->json($coupons);
    }
    public function buyCoupon(Request $request)
    {
        $user = Auth::user();
        $couponId = $request->coupon_id;
        // 1. Validate if the coupon exists
        $coupon = Coupon::findOrFail($couponId);

        // 2. The "Ownership" Check
        // We check if there is an UNUSED entry for this specific coupon ID
        $alreadyOwned = $user->coupons()
            ->where('coupon_id', $couponId)
            ->where('is_used', false)
            ->exists();

        if ($alreadyOwned) {
            return response()->json([
                'status' => 'error',
                'message' => 'You already have an active ' . $coupon->name . '. Use it before buying another.'
            ], 422); // 422 Unprocessable Entity
        }

        // 3. Check Points (Balance)
        if ($user->account->points < $coupon->price) {
            return response()->json(['message' => 'there is not enogh points'], 400);
        }

        // 4. Complete Transaction
        DB::beginTransaction();
        try {
            $user->account->decrement('points', $coupon->price);
            $user->coupons()->attach($couponId);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Transaction failed'], 500);
        }
        return response()->json(['message' => 'Coupon added to your inventory!']);
    }
}
