@extends('layouts.auth')

@section('title', 'Apply for Wholesale Account')

@section('content')
    <header class="flex flex-col gap-1">
        <h2 class="text-xl font-semibold text-slate-900">Apply for Wholesale Account</h2>
        <p class="text-sm text-slate-600">Register your grocery store to access wholesale pricing and FEFO bulk scheduling.</p>
    </header>

    <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-4">
        @csrf

        <label class="flex flex-col gap-1">
            <span class="text-xs font-semibold text-slate-700">Grocery / Store Name</span>
            <input type="text" name="business_name" value="{{ old('business_name') }}" placeholder="e.g., J&amp;M Grocery Store" required autofocus
                class="w-full rounded-md border bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-1 {{ $errors->has('business_name') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-slate-300 focus:border-[#166534] focus:ring-[#166534]' }}">
            @error('business_name')
                <span class="text-xs text-red-600">{{ $message }}</span>
            @enderror
        </label>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <label class="flex flex-col gap-1">
                <span class="text-xs font-semibold text-slate-700">Contact Person Full Name</span>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g., Juanita Mendoza" required
                    class="w-full rounded-md border bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-1 {{ $errors->has('name') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-slate-300 focus:border-[#166534] focus:ring-[#166534]' }}">
                @error('name')
                    <span class="text-xs text-red-600">{{ $message }}</span>
                @enderror
            </label>

            <label class="flex flex-col gap-1">
                <span class="text-xs font-semibold text-slate-700">Mobile Number</span>
                <input type="tel" name="phone" value="{{ old('phone') }}" inputmode="numeric" placeholder="0917 555 0148" required
                    class="w-full rounded-md border bg-white px-3 py-2 text-sm tabular-nums text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-1 {{ $errors->has('phone') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-slate-300 focus:border-[#166534] focus:ring-[#166534]' }}">
                @error('phone')
                    <span class="text-xs text-red-600">{{ $message }}</span>
                @enderror
            </label>
        </div>

        <label class="flex flex-col gap-1">
            <span class="text-xs font-semibold text-slate-700">Store Delivery Address</span>
            <input type="text" name="address" value="{{ old('address') }}" placeholder="Brgy. Salitran II, Dasmariñas, Cavite" required
                class="w-full rounded-md border bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-1 {{ $errors->has('address') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-slate-300 focus:border-[#166534] focus:ring-[#166534]' }}">
            @error('address')
                <span class="text-xs text-red-600">{{ $message }}</span>
            @enderror
        </label>

        <label class="flex flex-col gap-1">
            <span class="text-xs font-semibold text-slate-700">Email Address</span>
            <input type="email" name="email" value="{{ old('email') }}" inputmode="email" autocomplete="email" placeholder="orders@jmgrocery.ph" required
                class="w-full rounded-md border bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-1 {{ $errors->has('email') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-slate-300 focus:border-[#166534] focus:ring-[#166534]' }}">
            @error('email')
                <span class="text-xs text-red-600">{{ $message }}</span>
            @enderror
        </label>

        <label class="flex flex-col gap-1">
            <span class="text-xs font-semibold text-slate-700">Password</span>
            <input type="password" name="password" autocomplete="new-password" placeholder="Minimum 8 characters" required
                class="w-full rounded-md border bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-1 {{ $errors->has('password') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-slate-300 focus:border-[#166534] focus:ring-[#166534]' }}">
            @error('password')
                <span class="text-xs text-red-600">{{ $message }}</span>
            @enderror
        </label>

        <button type="submit" class="mt-1 inline-flex w-full items-center justify-center rounded-md bg-[#166534] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#14532d] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#166534]">
            Create Wholesale Account
        </button>
    </form>

    <p class="text-center text-xs text-slate-600">
        Already have a wholesale account?
        <a href="{{ route('login') }}" class="font-semibold text-[#166534] hover:underline">Partner Login</a>
    </p>
@endsection
