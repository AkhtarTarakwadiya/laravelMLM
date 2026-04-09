<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Referral;
use Illuminate\Http\Request;

class ReferralController extends Controller
{
    private function checkAuth()
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }
        return null;
    }

    public function referrals()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $user = User::find(session('user_id'));
        
        $level1Referrals = Referral::where('user_id', $user->id)->where('level', 1)->with('referredUser')->get();
        $level2Referrals = Referral::where('user_id', $user->id)->where('level', 2)->with('referredUser')->get();
        $level3Referrals = Referral::where('user_id', $user->id)->where('level', 3)->with('referredUser')->get();

        return view('referrals', compact('user', 'level1Referrals', 'level2Referrals', 'level3Referrals'));
    }
}