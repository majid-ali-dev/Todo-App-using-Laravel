@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <h2>Register</h2>

    <form method="POST" action="{{ route('register.submit') }}">
        @csrf

        <label>Name</label>
        <input type="text" name="name" placeholder="Enter name">

        <label>Email</label>
        <input type="email" name="email" placeholder="Enter email">

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password">


        <button type="submit">Register</button>
    </form>

    <p style="margin-top:10px;">
        Already have an account?
        <a href="{{ route('login') }}">Login</a>
    </p>
@endsection