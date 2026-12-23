<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title') — Ago &amp; Mariz Wholesale Portal</title>

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
        <div class="grid min-h-screen grid-cols-1 lg:grid-cols-[45fr_55fr]">
            <aside class="relative flex flex-col justify-between gap-8 overflow-hidden bg-[#166534] px-6 py-8 text-white sm:px-10 lg:px-8 lg:py-12">
                <a href="{{ url('/') }}" class="relative z-10 flex items-center gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-white text-sm font-bold text-[#166534] shadow-sm">A&amp;M</span>
                    <span>
                        <span class="block text-base font-semibold leading-tight text-white">Ago &amp; Mariz Homemade Products</span>
                        <span class="block text-xs text-[#dcfce7]">Wholesale Partner Portal &bull; Dasmariñas, Cavite</span>
                    </span>
                </a>

                <div class="relative z-10 my-auto hidden flex-col gap-8 py-8 lg:flex">
                    <div class="flex flex-col gap-3">
                        <h1 class="text-4xl font-bold leading-tight tracking-tight text-white">
                            Fresh Homemade Meat Products Delivered Bulk to Your Store
                        </h1>
                        <p class="text-sm leading-6 text-[#dcfce7]">
                            Supplying Cavite grocery stores with Longganisa, Pork Tocino, Beef Tapa, and Siomai straight from our daily production kitchen.
                        </p>
                    </div>

                    <ul class="flex flex-col gap-4" aria-label="Wholesale partner benefits">
                        <li class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/15 text-sm font-bold text-white">1</span>
                            <div>
                                <h2 class="text-sm font-semibold text-white">Daily Fresh Production</h2>
                                <p class="text-xs leading-5 text-[#dcfce7]">~1,000 kg prepared fresh every morning in Dasmariñas, Cavite.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/15 text-sm font-bold text-white">2</span>
                            <div>
                                <h2 class="text-sm font-semibold text-white">Guaranteed Freshness Batches</h2>
                                <p class="text-xs leading-5 text-[#dcfce7]">Strict FEFO batch allocation ensures maximum shelf life for your store.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/15 text-sm font-bold text-white">3</span>
                            <div>
                                <h2 class="text-sm font-semibold text-white">Easy Online Bulk Scheduling</h2>
                                <p class="text-xs leading-5 text-[#dcfce7]">Reserve pickup or delivery dates online and reschedule anytime.</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="relative z-10 flex items-center justify-between gap-3 border-t border-white/20 pt-4">
                    <span class="text-xs text-[#dcfce7]">Direct Factory-to-Grocery Supply</span>
                    <span class="text-xs font-medium text-[#dcfce7]">Cavite B2B Network</span>
                </div>
            </aside>

            <main class="flex items-center justify-center bg-slate-50 px-4 py-10 sm:px-6 lg:px-8">
                <div class="flex w-full max-w-lg flex-col gap-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <nav class="grid grid-cols-2 gap-1 rounded-lg bg-slate-100 p-1" aria-label="Authentication mode">
                        <a href="{{ route('login') }}"
                            @if (request()->routeIs('login')) aria-current="page" @endif
                            class="rounded-md px-3 py-2 text-center text-xs font-semibold transition {{ request()->routeIs('login') ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                            Partner Login
                        </a>
                        <a href="{{ route('register') }}"
                            @if (request()->routeIs('register')) aria-current="page" @endif
                            class="rounded-md px-3 py-2 text-center text-xs font-semibold transition {{ request()->routeIs('register') ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                            Apply for Wholesale Account
                        </a>
                    </nav>

                    @yield('content')
                </div>
            </main>
        </div>
    </body>
</html>
