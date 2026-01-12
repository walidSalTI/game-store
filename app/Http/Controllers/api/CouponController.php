<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::where(function ($query) {
            $query->where('valid_until', '>', now())
                ->orWhereNull('valid_until');
        })->get();
        return response()->json($coupons);
    }
    public function show($id)
    {
        $coupon = Coupon::find($id);
        if (!$coupon) {
            return response()->json(['message' => 'Coupon not found'], 404);
        }
        return response()->json($coupon);
    }
    public function indexForAdmin()
    {
        $coupons = Coupon::all();
        return response()->json($coupons);
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:coupons',
            'discount_percentage' => 'required|numeric|min:0|max:100',
            'price' => 'required|numeric|min:0',
            'valid_until' => 'nullable|date',
        ]);

        $coupon = Coupon::create($request->all());

        return response()->json([
            'message' => 'Coupon created successfully',
            'coupon' => $coupon
        ], 201);
    }
    public function showForAdmin($id)
    {
        $coupon = Coupon::find($id);

        if (!$coupon) {
            return response()->json([
                'message' => 'Coupon not found'
            ], 404);
        }

        return response()->json($coupon);
    }
    public function update(Request $request, $id)
    {
        $coupon = Coupon::find($id);

        if (!$coupon) {
            return response()->json([
                'message' => 'Coupon not found'
            ], 404);
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:coupons,name,' . $id,
            'discount_percentage' => 'required|numeric|min:0|max:100',
            'price' => 'required|numeric|min:0',
            'valid_until' => 'nullable|date',
        ]);

        $coupon->update($request->all());

        return response()->json([
            'message' => 'Coupon updated successfully',
            'coupon' => $coupon
        ]);
    }
    public function destroy($id)
    {
        $coupon = Coupon::find($id);

        if (!$coupon) {
            return response()->json([
                'message' => 'Coupon not found'
            ], 404);
        }

        $coupon->delete();

        return response()->json([
            'message' => 'Coupon deleted successfully'
        ]);
    }
}
