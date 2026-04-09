@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="card" style="max-width: 400px; margin: 50px auto;">
    <h2>Register</h2>
    <form method="POST" action="/register">
        @csrf
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="mobile" placeholder="Mobile Number" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="text" name="referral_code" placeholder="Referral Code (Optional)">
        <button type="submit" class="btn btn-primary" style="width: 100%">Register</button>
    </form>
    <p style="margin-top: 20px; text-align: center;">Already have an account? <a href="/">Login</a></p>
</div>
@endsection