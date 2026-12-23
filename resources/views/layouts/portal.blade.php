<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', $title ?? 'Wholesale Portal') — Ago &amp; Mariz Wholesale</title>

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
        <div class="flex min-h-screen flex-col">
            <header class="sticky top-0 z-30 border-b border-slate-200 bg-white">
                <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">
                    <a href="{{ route('portal') }}" class="flex items-center gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#166534] text-xs font-bold text-white">A&amp;M</span>
                        <span>
                            <span class="block text-sm font-semibold leading-tight text-slate-900">Ago &amp; Mariz Wholesale</span>
                            <span class="block text-xs text-slate-500">Dasmariñas, Cavite &bull; B2B Bulk Ordering</span>
                        </span>
                    </a>

                    <nav class="flex items-center gap-1" aria-label="Wholesale portal navigation">
                        <a href="{{ route('portal') }}"
                            @if (request()->routeIs('portal')) aria-current="page" @endif
                            class="rounded-md px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('portal') ? 'bg-[#dcfce7] text-[#14532d]' : 'text-slate-600 hover:bg-slate-100' }}">
                            Bulk Catalog
                        </a>
                        <a href="{{ route('portal.orders') }}"
                            @if (request()->routeIs('portal.orders*')) aria-current="page" @endif
                            class="rounded-md px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('portal.orders*') ? 'bg-[#dcfce7] text-[#14532d]' : 'text-slate-600 hover:bg-slate-100' }}">
                            My Orders
                        </a>
                    </nav>

                    <div class="flex items-center gap-2">
                        @auth
                            <span class="hidden items-center rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-700 sm:inline-flex">
                                {{ auth()->user()->business_name ?: auth()->user()->name }}
                            </span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-[#166534] hover:text-[#166534]">
                                    Logout
                                </button>
                            </form>
                        @endauth
                    </div>
                </div>
            </header>

            <main class="flex-1">
                <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    @if (session('status'))
                        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800" role="status">
                            {{ session('status') }}
                        </div>
                    @endif

                    @yield('content')
                    {{ $slot ?? '' }}
                </div>
            </main>
        </div>
    </body>
</html>
