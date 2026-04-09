@extends('layouts.app')

@section('title', 'Admin Panel')

@section('content')
<div class="stats">
    <div class="stat-card">
        <h3>Total Users</h3>
        <div class="amount">{{ $totalUsers }}</div>
    </div>
    <div class="stat-card">
        <h3>Total Earnings</h3>
        <div class="amount">₹{{ number_format($totalEarnings, 2) }}</div>
    </div>
    <div class="stat-card">
        <h3>Total Withdrawals</h3>
        <div class="amount">₹{{ number_format($totalWithdrawals, 2) }}</div>
    </div>
</div>

<div class="card">
    <h3>Pending Withdrawals</h3>
    @if($withdrawals->count() > 0)
    <table>
        <thead>
            <tr><th>User</th><th>Amount</th><th>Date</th><th>Action</th></tr>
        </thead>
        <tbody>
            @foreach($withdrawals as $withdrawal)
            <tr>
                <td>{{ $withdrawal->user->name ?? 'N/A' }}<br>{{ $withdrawal->user->email ?? 'N/A' }}</td>
                <td>₹{{ number_format($withdrawal->amount, 2) }}</td>
                <td>{{ $withdrawal->created_at->format('d-m-Y H:i') }}</td>
                <td>
                    <a href="/admin/approve-withdrawal/{{ $withdrawal->id }}" class="btn btn-success" style="margin-right: 5px;">Approve</a>
                    <a href="/admin/reject-withdrawal/{{ $withdrawal->id }}" class="btn btn-danger">Reject</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
        <p>No pending withdrawals</p>
    @endif
</div>

<div class="card">
    <h3>All Users</h3>
    <table>
        <thead>
            <tr><th>ID</th><th>Name</th><th>Email</th><th>Mobile</th><th>Referral Code</th><th>Status</th><th>Joined</th></tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->mobile }}</td>
                <td>{{ $user->referral_code }}</td>
                <td style="color: {{ $user->status == 'active' ? 'green' : 'orange' }}">
                    {{ ucfirst($user->status) }}
                </td>
                <td>{{ $user->created_at->format('d-m-Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $users->links() }}
</div>
@endsection