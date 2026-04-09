@extends('layouts.app')

@section('title', 'Referrals')

@section('content')
<div class="card">
    <h3>Your Referral Code</h3>
    <input type="text" value="{{ $user->referral_code }}" readonly onclick="this.select()" style="font-size: 20px; text-align: center;">
    <p style="margin-top: 10px;">Share this code with others to earn commissions!</p>
</div>

<div class="card">
    <h3>Level 1 Referrals (Direct) - ₹100 each</h3>
    <table>
        <thead>
            <tr><th>Name</th><th>Email</th><th>Mobile</th><th>Date</th></tr>
        </thead>
        <tbody>
            @foreach($level1Referrals as $ref)
            <tr>
                <td>{{ $ref->referredUser->name ?? 'N/A' }}</td>
                <td>{{ $ref->referredUser->email ?? 'N/A' }}</td>
                <td>{{ $ref->referredUser->mobile ?? 'N/A' }}</td>
                <td>{{ $ref->created_at->format('d-m-Y') }}</td>
            </tr>
            @endforeach
            @if($level1Referrals->isEmpty())
            <tr><td colspan="4">No direct referrals yet</td></tr>
            @endif
        </tbody>
    </table>
</div>

<div class="card">
    <h3>Level 2 Referrals (Indirect) - ₹30 each</h3>
    <table>
        <thead>
            <tr><th>Name</th><th>Email</th><th>Mobile</th><th>Date</th></tr>
        </thead>
        <tbody>
            @foreach($level2Referrals as $ref)
            <tr>
                <td>{{ $ref->referredUser->name ?? 'N/A' }}</td>
                <td>{{ $ref->referredUser->email ?? 'N/A' }}</td>
                <td>{{ $ref->referredUser->mobile ?? 'N/A' }}</td>
                <td>{{ $ref->created_at->format('d-m-Y') }}</td>
            </tr>
            @endforeach
            @if($level2Referrals->isEmpty())
            <tr><td colspan="4">No level 2 referrals yet</td></tr>
            @endif
        </tbody>
    </table>
</div>

<div class="card">
    <h3>Level 3 Referrals - ₹10 each</h3>
    <table>
        <thead>
            <tr><th>Name</th><th>Email</th><th>Mobile</th><th>Date</th></tr>
        </thead>
        <tbody>
            @foreach($level3Referrals as $ref)
            <tr>
                <td>{{ $ref->referredUser->name ?? 'N/A' }}</td>
                <td>{{ $ref->referredUser->email ?? 'N/A' }}</td>
                <td>{{ $ref->referredUser->mobile ?? 'N/A' }}</td>
                <td>{{ $ref->created_at->format('d-m-Y') }}</td>
            </tr>
            @endforeach
            @if($level3Referrals->isEmpty())
            <tr><td colspan="4">No level 3 referrals yet</td></tr>
            @endif
        </tbody>
    </table>
</div>

<div class="card">
    <h3>Commission Structure</h3>
    <ul>
        <li>Level 1 (Direct Referral): ₹100</li>
        <li>Level 2 (Referral of your referral): ₹30</li>
        <li>Level 3 (Third level network): ₹10</li>
        <li>🎯 10 Direct Referrals: ₹500 Bonus</li>
        <li>🏆 50 Direct Referrals: ₹3000 Bonus</li>
    </ul>
</div>
@endsection