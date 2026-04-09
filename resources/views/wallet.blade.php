@extends('layouts.app')

@section('title', 'Wallet')

@section('content')
<div class="stats">
    <div class="stat-card">
        <h3>Current Balance</h3>
        <div class="amount">₹{{ number_format($wallet->balance ?? 0, 2) }}</div>
    </div>
</div>

<div class="card">
    <h3>Withdraw Funds</h3>
    <form method="POST" action="/withdraw">
        @csrf
        <input type="number" name="amount" placeholder="Enter amount (Min ₹500)" step="0.01" min="500" required>
        <button type="submit" class="btn btn-primary">Request Withdrawal</button>
    </form>
    <p style="margin-top: 10px; color: #666;">Minimum withdrawal: ₹500 | Processing time: 24-72 hours</p>
</div>

<div class="card">
    <h3>Transaction History</h3>
    <table>
        <thead>
            <tr><th>Date</th><th>Description</th><th>Amount</th><th>Type</th></tr>
        </thead>
        <tbody>
            @foreach($transactions as $transaction)
            <tr>
                <td>{{ $transaction->created_at->format('d-m-Y H:i') }}</td>
                <td>{{ $transaction->description }}</td>
                <td>₹{{ number_format($transaction->amount, 2) }}</td>
                <td style="color: {{ $transaction->type == 'credit' ? 'green' : 'red' }}">
                    {{ ucfirst($transaction->type) }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $transactions->links() }}
</div>

<div class="card">
    <h3>Withdrawal Requests</h3>
    <table>
        <thead>
            <tr><th>Date</th><th>Amount</th><th>Status</th></tr>
        </thead>
        <tbody>
            @foreach($withdrawals as $withdrawal)
            <tr>
                <td>{{ $withdrawal->created_at->format('d-m-Y') }}</td>
                <td>₹{{ number_format($withdrawal->amount, 2) }}</td>
                <td>
                    <span style="color: 
                        @if($withdrawal->status == 'approved') green
                        @elseif($withdrawal->status == 'rejected') red
                        else orange @endif">
                        {{ ucfirst($withdrawal->status) }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection