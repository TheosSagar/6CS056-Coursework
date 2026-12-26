@extends('layouts.auth')

@section('title', 'Create Account')
@section('heading', 'Create your account')
@section('subheading', 'Start tracking your income, expenses, and monthly budgets')

@section('content')
    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        {{-- Full Name --}}
        <div>
            <label for="name" class="block text-sm font-medium text-slate-700">
                Full name
            </label>
            <div class="mt-1.5">
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Alex Johnson"
                    class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 shadow-2xs focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 @error('name') border-red-500 focus:border-red-500 focus:ring-red-500/20 @enderror"
                >
            </div>
            @error('name')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email Address --}}
        <div>
            <label for="email" class="block text-sm font-medium text-slate-700">
                Email address
            </label>
            <div class="mt-1.5">
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    placeholder="you@example.com"
                    class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 shadow-2xs focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 @error('email') border-red-500 focus:border-red-500 focus:ring-red-500/20 @enderror"
                >
            </div>
            @error('email')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="block text-sm font-medium text-slate-700">
                Password
            </label>
            <div class="mt-1.5 relative">
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="new-password"
                    placeholder="Minimum 8 characters"
                    class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 pr-14 text-sm text-slate-900 placeholder:text-slate-400 shadow-2xs focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 @error('password') border-red-500 focus:border-red-500 focus:ring-red-500/20 @enderror"
                >
                <button
                    type="button"
                    onclick="togglePassword('password', this)"
                    class="absolute inset-y-0 right-0 flex items-center px-3 text-xs font-medium text-slate-500 hover:text-slate-700 cursor-pointer"
                >
                    Show
                </button>
            </div>
            @error('password')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Confirm Password --}}
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-700">
                Confirm password
            </label>
            <div class="mt-1.5 relative">
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    required
                    autocomplete="new-password"
                    placeholder="Re-enter your password"
                    class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 pr-14 text-sm text-slate-900 placeholder:text-slate-400 shadow-2xs focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
                >
                <button
                    type="button"
                    onclick="togglePassword('password_confirmation', this)"
                    class="absolute inset-y-0 right-0 flex items-center px-3 text-xs font-medium text-slate-500 hover:text-slate-700 cursor-pointer"
                >
                    Show
                </button>
            </div>
        </div>

        {{-- Submit Button --}}
        <div>
            <button
                type="submit"
                class="flex w-full justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2 transition-colors cursor-pointer"
            >
                Create account
            </button>
        </div>
    </form>

    <div class="mt-6 border-t border-slate-200 pt-5 text-center text-sm text-slate-600">
        Already have an account?
        <a href="{{ route('login') }}" class="font-semibold text-emerald-600 hover:text-emerald-700">
            Sign in
        </a>
    </div>
@endsection
