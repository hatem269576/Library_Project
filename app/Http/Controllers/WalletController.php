<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    public function index()
    {
        $users = User::with('wallet')
            ->where('role', 'customer')
            ->orderBy('name')
            ->get();

        $totalUsers = $users->count();
        $totalBalance = $users->sum(fn (User $user) => (float) ($user->wallet?->balance ?? 0));

        return view('admin.wallets', compact('users', 'totalUsers', 'totalBalance'));
    }

    public function deposit(Request $request, int $user_id)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $user = User::findOrFail($user_id);

        DB::transaction(function () use ($user, $validated) {
            $user->wallet()->firstOrCreate([], [
                'pay_method' => 'cash',
                'balance'    => 0,
            ]);

            $lockedWallet = $user->wallet()->lockForUpdate()->first();
            $lockedWallet->increment('balance', $validated['amount']);
        });

        return redirect()
            ->route('admin.wallets')
            ->with('success', "Deposited $" . number_format((float) $validated['amount'], 2) . " to {$user->name}'s wallet.");
    }
}
