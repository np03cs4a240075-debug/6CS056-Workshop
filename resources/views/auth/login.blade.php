
@extends('layouts.app')

@section('title', 'Login')

@section('content')

<div class="mx-auto max-w-md">

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-lg sm:p-8">

        <div class="mb-8 text-center">

            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-600 text-2xl font-bold text-white">
                S
            </div>

            <h1 class="text-2xl font-bold text-slate-900">
                Welcome Back
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Sign in to continue to your account.
            </p>

        </div>

        @if($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                    Email Address
                </label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Enter your email"
                    required
                    autofocus
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100"
                >
            </div>

            <div>
                <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                    Password
                </label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100"
                >
            </div>

            <button
                type="submit"
                class="w-full rounded-xl bg-indigo-600 px-5 py-3 font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-200"
            >
                Login to Account
            </button>

        </form>

        <p class="mt-6 text-center text-sm text-slate-500">
            Don't have an account?

            <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:text-indigo-800">
                Create an account
            </a>
        </p>

    </div>
</div>

@endsection
