<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    public function show()
    {
        /** @var User $user */
        $user = Auth::user();
        $wallet = $user->wallet()->firstOrCreate([], [
            'pay_method' => 'cash',
            'balance'    => 0,
        ]);

        return response()->json([
            'wallet' => $wallet,
        ], 200);
    }

    public function updatePayMethod(Request $request)
    {
        $validated = $request->validate([
            'pay_method' => 'required|in:cash,card,e_wallet',
        ]);

        /** @var User $user */
        $user = Auth::user();
        $wallet = $user->wallet()->firstOrCreate([], [
            'pay_method' => 'cash',
            'balance'    => 0,
        ]);

        $wallet->update(['pay_method' => $validated['pay_method']]);

        return response()->json([
            'message' => 'Payment method updated successfully',
            'wallet'  => $wallet,
        ], 200);
    }

    public function deposit(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        /** @var User $user */
        $user = Auth::user();

        $wallet = DB::transaction(function () use ($user, $validated) {
            $user->wallet()->firstOrCreate([], [
                'pay_method' => 'cash',
                'balance'    => 0,
            ]);

            $lockedWallet = $user->wallet()->lockForUpdate()->first();
            $lockedWallet->increment('balance', $validated['amount']);

            return $lockedWallet->fresh();
        });

        return response()->json([
            'message' => 'Balance topped up successfully',
            'wallet'  => $wallet,
        ], 200);
    }
}
