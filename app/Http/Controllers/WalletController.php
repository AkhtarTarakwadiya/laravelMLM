<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Withdrawal;
use App\Models\Transaction;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    private function checkAuth()
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }
        return null;
    }

    public function wallet()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $user = User::find(session('user_id'));
        $wallet = Wallet::where('user_id', $user->id)->first();
        $transactions = Transaction::where('user_id', $user->id)->latest()->paginate(20);
        $withdrawals = Withdrawal::where('user_id', $user->id)->latest()->get();

        return view('wallet', compact('user', 'wallet', 'transactions', 'withdrawals'));
    }

    public function withdrawRequest(Request $request)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $request->validate([
            'amount' => 'required|numeric|min:500'
        ]);

        $user = User::find(session('user_id'));
        $wallet = Wallet::where('user_id', $user->id)->first();

        if ($wallet->balance >= $request->amount) {
            // Deduct from wallet
            $wallet->decrement('balance', $request->amount);
            
            // Create transaction record
            Transaction::create([
                'user_id' => $user->id,
                'amount' => $request->amount,
                'type' => 'debit',
                'description' => 'Withdrawal Request'
            ]);
            
            // Create withdrawal request
            Withdrawal::create([
                'user_id' => $user->id,
                'amount' => $request->amount,
                'status' => 'pending'
            ]);
            
            return back()->with('success', 'Withdrawal request submitted successfully!');
        }
        
        return back()->with('error', 'Insufficient balance!');
    }
}