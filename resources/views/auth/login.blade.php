@extends('layouts.auth')

@section('title', 'Partner Login')

@section('content')
    <header class="flex flex-col gap-1">
        <h2 class="text-xl font-semibold text-slate-900">Partner Login</h2>
        <p class="text-sm text-slate-600">Sign in to place bulk orders or manage your scheduled deliveries.</p>
    </header>

    <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-4">
        @csrf

        <label class="flex flex-col gap-1">
            <span class="text-xs font-semibold text-slate-700">Email Address</span>
            <input type="email" name="email" value="{{ old('email') }}" inputmode="email" autocomplete="email" placeholder="orders@jmgrocery.ph" required autofocus
                class="w-full rounded-md border bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-1 {{ $errors->has('email') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-slate-300 focus:border-[#166534] focus:ring-[#166534]' }}">
            @error('email')
                <span class="text-xs text-red-600">{{ $message }}</span>
            @enderror
        </label>

        <label class="flex flex-col gap-1">
            <span class="text-xs font-semibold text-slate-700">Password</span>
            <input type="password" name="password" autocomplete="current-password" placeholder="Enter your password" required
                class="w-full rounded-md border bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-1 {{ $errors->has('password') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-slate-300 focus:border-[#166534] focus:ring-[#166534]' }}">
            @error('password')
                <span class="text-xs text-red-600">{{ $message }}</span>
            @enderror
        </label>

        <button type="submit" class="mt-1 inline-flex w-full items-center justify-center rounded-md bg-[#166534] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#14532d] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#166534]">
            Sign In to Wholesale Portal
        </button>
    </form>

    <p class="text-center text-xs text-slate-600">
        New to Ago &amp; Mariz?
        <a href="{{ route('register') }}" class="font-semibold text-[#166534] hover:underline">Apply for a wholesale account</a>
    </p>
@endsection
