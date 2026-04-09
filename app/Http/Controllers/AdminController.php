<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Transaction;
use App\Models\Withdrawal;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function adminPanel()
    {
        $users = User::latest()->paginate(20);
        $withdrawals = Withdrawal::with('user')->where('status', 'pending')->get();
        $totalUsers = User::count();
        $totalEarnings = Transaction::where('type', 'credit')->sum('amount');
        $totalWithdrawals = Withdrawal::where('status', 'approved')->sum('amount');

        return view('admin', compact('users', 'withdrawals', 'totalUsers', 'totalEarnings', 'totalWithdrawals'));
    }

    public function approveWithdrawal($id)
    {
        $withdrawal = Withdrawal::find($id);
        if ($withdrawal) {
            $withdrawal->update(['status' => 'approved']);
            return back()->with('success', 'Withdrawal approved!');
        }
        return back()->with('error', 'Withdrawal not found!');
    }

    public function rejectWithdrawal($id)
    {
        $withdrawal = Withdrawal::find($id);
        if ($withdrawal) {
            // Refund money back to wallet
            $wallet = Wallet::where('user_id', $withdrawal->user_id)->first();
            if ($wallet) {
                $wallet->increment('balance', $withdrawal->amount);
                
                Transaction::create([
                    'user_id' => $withdrawal->user_id,
                    'amount' => $withdrawal->amount,
                    'type' => 'credit',
                    'description' => 'Withdrawal rejected - Money refunded'
                ]);
            }
            
            $withdrawal->update(['status' => 'rejected']);
            return back()->with('success', 'Withdrawal rejected and money refunded!');
        }
        return back()->with('error', 'Withdrawal not found!');
    }

    public function monthlyBonus()
    {
        $activeUsers = User::where('status', 'active')->get();
        
        foreach ($activeUsers as $user) {
            $bonusAmount = 10; // Base monthly bonus
            
            // Check active referrals for additional bonus
            $activeReferrals = \App\Models\Referral::where('user_id', $user->id)
                ->where('level', 1)
                ->count();
            
            if ($activeReferrals >= 20) {
                $bonusAmount = 50;
            } elseif ($activeReferrals >= 5) {
                $bonusAmount = 20;
            }
            
            $wallet = Wallet::where('user_id', $user->id)->first();
            if ($wallet) {
                $wallet->increment('balance', $bonusAmount);
                
                Transaction::create([
                    'user_id' => $user->id,
                    'amount' => $bonusAmount,
                    'type' => 'credit',
                    'description' => "Monthly Bonus - {$bonusAmount} Referrals: {$activeReferrals}"
                ]);
            }
        }
        
        return response()->json(['message' => 'Monthly bonus credited to all active users']);
    }
}