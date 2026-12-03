<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function getUserOrder() {
        $orders = Auth::user()->orders;
        return response()->json([
            'orders' => $orders
        ], 200);
    }
}
