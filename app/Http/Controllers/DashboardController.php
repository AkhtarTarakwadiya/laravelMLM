<?php

namespace App\Http\Controllers;

use App\Models\Milestone;
use App\Models\Referral;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    private function checkAuth()
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }
        return null;
    }

    public function dashboard()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $user = User::find(session('user_id'));
        $wallet = Wallet::where('user_id', $user->id)->first();
        
        $directReferrals = Referral::where('user_id', $user->id)->where('level', 1)->count();
        $totalEarnings = Transaction::where('user_id', $user->id)->where('type', 'credit')->sum('amount');
        
        $recentTransactions = Transaction::where('user_id', $user->id)->latest()->take(10)->get();

        return view('dashboard', compact('user', 'wallet', 'directReferrals', 'totalEarnings', 'recentTransactions'));
    }

    public function processPaymentSuccess(Request $request)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $user = User::find(session('user_id'));
        
        // Update user status to active
        $user->update(['status' => 'active']);
        
        // Process referral commissions
        $this->processReferralCommissions($user);
        
        return redirect()->route('dashboard')->with('success', 'Payment successful! Commissions credited.');
    }

    private function processReferralCommissions($user)
    {
        // Level 1
        if ($user->referred_by) {
            $level1 = User::where('referral_code', $user->referred_by)->first();
            if ($level1) {
                $this->giveCommission($level1->id, 100, "Level 1 Referral - User: {$user->name}");
                
                // Level 2
                if ($level1->referred_by) {
                    $level2 = User::where('referral_code', $level1->referred_by)->first();
                    if ($level2) {
                        $this->giveCommission($level2->id, 30, "Level 2 Referral - User: {$user->name}");
                        
                        // Level 3
                        if ($level2->referred_by) {
                            $level3 = User::where('referral_code', $level2->referred_by)->first();
                            if ($level3) {
                                $this->giveCommission($level3->id, 10, "Level 3 Referral - User: {$user->name}");
                            }
                        }
                    }
                }
            }
        }
        
        // Check milestones for referrers
        $this->checkMilestones($user->referred_by);
    }

    private function giveCommission($userId, $amount, $description)
    {
        $wallet = Wallet::where('user_id', $userId)->first();
        if ($wallet) {
            $wallet->increment('balance', $amount);
            
            Transaction::create([
                'user_id' => $userId,
                'amount' => $amount,
                'type' => 'credit',
                'description' => $description
            ]);
        }
    }

    private function checkMilestones($referralCode)
    {
        if (!$referralCode) return;
        
        $user = User::where('referral_code', $referralCode)->first();
        if (!$user) return;
        
        $directCount = Referral::where('user_id', $user->id)->where('level', 1)->count();
        
        // Milestone: 10 referrals
        if ($directCount == 10) {
            $existing = \App\Models\Milestone::where('user_id', $user->id)->where('referral_count', 10)->first();
            if (!$existing) {
                $this->giveCommission($user->id, 500, "Milestone Bonus - 10 Referrals");
                Milestone::create([
                    'user_id' => $user->id,
                    'referral_count' => 10,
                    'reward_amount' => 500
                ]);
            }
        }
        
        // Milestone: 50 referrals
        if ($directCount == 50) {
            $existing = \App\Models\Milestone::where('user_id', $user->id)->where('referral_count', 50)->first();
            if (!$existing) {
                $this->giveCommission($user->id, 3000, "Milestone Bonus - 50 Referrals");
                Milestone::create([
                    'user_id' => $user->id,
                    'referral_count' => 50,
                    'reward_amount' => 3000
                ]);
            }
        }
    }
}