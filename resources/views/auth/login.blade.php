@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <h2>Login</h2>

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf

        <label>Email</label>
        <input type="email" name="email" placeholder="Enter email">

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password">

        <button type="submit">Login</button>
    </form>

    <p style="margin-top:10px;">
        Don’t have an account?
        <a href="{{ route('register') }}">Register</a>
    </p>
@endsection
