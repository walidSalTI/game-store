<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class PointController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $points = $user->account ? $user->account->points : 0;

        return response()->json([
            'points' => $points
        ]);
    }
}
