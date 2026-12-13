@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-heading">
            <div class="brand-mark" style="margin: 0 auto 15px;">S</div>
            <h1>Welcome Back</h1>
            <p>Sign in to continue to your account.</p>
        </div>

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email Address</label>
                <input id="email" type="email" name="email"
                       value="{{ old('email') }}"
                       placeholder="Enter your email" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password"
                       placeholder="Enter your password" required>
            </div>

            <button type="submit" class="btn">Login to Account</button>
        </form>

        <div class="auth-bottom">
            Don't have an account?
            <a href="{{ route('register') }}">Create an account</a>
        </div>
    </div>
</div>
@endsection
