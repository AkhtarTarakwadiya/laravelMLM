<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'mobile' => '9999999999',
            'password' => Hash::make('admin123'),
            'referral_code' => Str::random(8),
            'referred_by' => null,
            'status' => 'active'
        ]);
        
        Wallet::create(['user_id' => $admin->id, 'balance' => 0]);
    }
}