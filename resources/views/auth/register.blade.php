

@extends('layouts.app')

@section('title', 'Register')

@section('content')
<style>
    .auth-card {
        max-width: 450px;
        margin: 40px auto;
        padding: 30px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }

    .auth-card h1 {
        margin-top: 0;
        text-align: center;
    }

    .auth-card label {
        display: block;
        margin: 15px 0 7px;
        font-weight: bold;
    }

    .auth-card input {
        width: 100%;
        box-sizing: border-box;
        padding: 11px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 15px;
    }

    .auth-card button {
        width: 100%;
        margin-top: 22px;
        padding: 12px;
        background: #263445;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
    }

    .auth-card button:hover {
        background: #344b63;
    }

    .auth-card .error {
        color: #dc3545;
        margin-top: 15px;
    }

    .auth-card .auth-link {
        text-align: center;
        margin-top: 20px;
    }
</style>

<div class="auth-card">
    <h1>Register</h1>

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <label>Name</label>
        <input
            type="text"
            name="name"
            value="{{ old('name') }}"
            placeholder="Enter your name"
            required
        >

        <label>Email</label>
        <input
            type="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="Enter your email"
            required
        >

        <label>Password</label>
        <input
            type="password"
            name="password"
            placeholder="Enter your password"
            required
        >

        <label>Confirm Password</label>
        <input
            type="password"
            name="password_confirmation"
            placeholder="Confirm your password"
            required
        >

        <button type="submit">Register</button>
    </form>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="auth-link">
        Already have an account?
        <a href="{{ route('login') }}">Login</a>
    </div>
</div>
@endsection
