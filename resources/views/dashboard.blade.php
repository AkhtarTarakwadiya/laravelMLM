@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="stats">
    <div class="stat-card">
        <h3>Wallet Balance</h3>
        <div class="amount">₹{{ number_format($wallet->balance ?? 0, 2) }}</div>
    </div>
    <div class="stat-card">
        <h3>Direct Referrals</h3>
        <div class="amount">{{ $directReferrals }}</div>
    </div>
    <div class="stat-card">
        <h3>Total Earnings</h3>
        <div class="amount">₹{{ number_format($totalEarnings, 2) }}</div>
    </div>
</div>

<div class="card">
    <h3>Your Referral Link</h3>
    <input type="text" value="{{ url('/register') }}?ref={{ $user->referral_code }}" readonly onclick="this.select()">
    <p style="margin-top: 10px;">Share this link to earn commissions!</p>
</div>

<div class="card">
    <h3>Payment Required</h3>
    @if($user->status == 'inactive')
        <p>You need to pay ₹799 to activate your account and start earning commissions.</p>
        <button class="btn btn-success" onclick="processPayment()">Pay ₹799</button>
        
        <script>
        function processPayment() {
            // Integrate Razorpay here
            // After success, redirect to: /payment-success
            alert('Payment integration required. After payment, redirect to /payment-success');
            window.location.href = '/payment-success';
        }
        </script>
    @else
        <p style="color: green;">✅ Account Active - You're earning commissions!</p>
    @endif
</div>

<div class="card">
    <h3>Recent Transactions</h3>
    <table>
        <thead>
            <tr><th>Date</th><th>Description</th><th>Amount</th></tr>
        </thead>
        <tbody>
            @foreach($recentTransactions as $transaction)
            <tr>
                <td>{{ $transaction->created_at->format('d-m-Y') }}</td>
                <td>{{ $transaction->description }}</td>
                <td style="color: {{ $transaction->type == 'credit' ? 'green' : 'red' }}">
                    {{ $transaction->type == 'credit' ? '+' : '-' }}₹{{ number_format($transaction->amount, 2) }}
                </td>
            </tr>
            @endforeach
            @if($recentTransactions->isEmpty())
            <tr><td colspan="3">No transactions yet</td></tr>
            @endif
        </tbody>
    </table>
</div>
@endsection