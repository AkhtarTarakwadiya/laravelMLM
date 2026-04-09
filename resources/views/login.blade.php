@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="card" style="max-width: 400px; margin: 50px auto;">
    <h2>Login</h2>
    <form method="POST" action="/login">
        @csrf
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" class="btn btn-primary" style="width: 100%">Login</button>
    </form>
    <p style="margin-top: 20px; text-align: center;">Don't have an account? <a href="/register">Register</a></p>
</div>
@endsection