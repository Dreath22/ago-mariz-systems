<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Ago &amp; Mariz Homemade Products — Wholesale Bulk Ordering</title>

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
        <header class="sticky top-0 z-20 border-b border-slate-200 bg-white/90 backdrop-blur">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                <a href="{{ url('/') }}" class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#166534] text-sm font-bold text-white">A&amp;M</span>
                    <span class="flex flex-col leading-tight">
                        <span class="text-sm font-semibold text-slate-900 sm:text-base">Ago &amp; Mariz Homemade Products</span>
                        <span class="text-xs text-slate-500">Wholesale Supply • Dasmariñas, Cavite</span>
                    </span>
                </a>

                <nav class="hidden items-center gap-8 text-sm font-medium text-slate-600 md:flex" aria-label="Main">
                    <a href="#products" class="transition hover:text-[#166534]">Products</a>
                    <a href="#why" class="transition hover:text-[#166534]">Why Ago &amp; Mariz</a>
                    <a href="#how" class="transition hover:text-[#166534]">How Ordering Works</a>
                </nav>

                <div class="flex items-center gap-2">
                    @auth
                        @if (auth()->user()->isAdmin() || auth()->user()->isStaff())
                            <a href="{{ url('/admin') }}" class="inline-flex items-center rounded-lg bg-[#166534] px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-[#14532d]">
                                Open Admin Panel
                            </a>
                        @else
                            <a href="{{ route('portal') }}" class="inline-flex items-center rounded-lg bg-[#166534] px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-[#14532d]">
                                Open Customer Portal
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-[#166534] hover:text-[#166534]">
                                Log out
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center rounded-lg bg-[#166534] px-3 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-[#14532d] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#166534] sm:px-4">
                            Partner Login
                        </a>
                        <a href="{{ route('filament.admin.auth.login') }}" class="hidden items-center rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-[#166534] hover:text-[#166534] sm:inline-flex">
                            Staff / Admin
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        <main>
            <section class="relative overflow-hidden">
                <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:gap-16 lg:px-8 lg:py-24">
                    <div>
                        <span class="inline-flex items-center gap-2 rounded-full border border-[#166534]/20 bg-[#166534]/5 px-3 py-1 text-xs font-semibold tracking-wide text-[#166534]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#d97706]"></span>
                            Fresh homemade meat products, made daily
                        </span>

                        <h1 class="mt-6 text-4xl font-bold leading-tight tracking-tight text-slate-900 sm:text-5xl">
                            Fresh homemade meat products, delivered bulk to your store.
                        </h1>

                        <p class="mt-6 max-w-xl text-base leading-7 text-slate-600">
                            Ago &amp; Mariz Homemade Products supplies grocery stores in Cavite with Longganisa, Pork Tocino, Beef Tapa, and Siomai straight from our daily production kitchen in Dasmariñas.
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-3">
                            @guest
                                <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-lg bg-[#166534] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#14532d] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#166534]">
                                    Apply for Wholesale Account
                                </a>
                                <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-[#166534] hover:text-[#166534]">
                                    Partner Login
                                </a>
                            @else
                                <a href="#products" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-[#166534] hover:text-[#166534]">
                                    View Products
                                </a>
                            @endguest
                        </div>

                        <dl class="mt-10 grid max-w-lg grid-cols-3 gap-6 border-t border-slate-200 pt-8">
                            <div>
                                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Daily output</dt>
                                <dd class="mt-1 text-2xl font-bold text-[#166534]">1,000 kg</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Batch system</dt>
                                <dd class="mt-1 text-2xl font-bold text-[#166534]">FEFO</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Order channels</dt>
                                <dd class="mt-1 text-2xl font-bold text-[#166534]">4</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="relative">
                        <div class="absolute -inset-4 -z-10 rounded-3xl bg-gradient-to-br from-[#166534]/10 via-transparent to-[#d97706]/10 blur-2xl"></div>

                        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <div class="flex items-center justify-between gap-4 border-b border-slate-200 pb-4">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Fresh batch overview</p>
                                    <h2 class="mt-1 text-lg font-semibold text-slate-900">Today&rsquo;s production</h2>
                                </div>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#fef3c7] px-2.5 py-1 text-xs font-semibold text-[#92400e]">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#d97706]"></span>
                                    FEFO rotation
                                </span>
                            </div>

                            <ul class="mt-4 divide-y divide-slate-100">
                                <li class="flex items-center justify-between gap-4 py-3">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">Homemade Longganisa</p>
                                        <p class="text-xs text-slate-500">Sold by the kilogram</p>
                                    </div>
                                    <span class="rounded-full bg-[#dcfce7] px-2.5 py-1 text-xs font-semibold text-[#14532d]">In stock</span>
                                </li>
                                <li class="flex items-center justify-between gap-4 py-3">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">Pork Tocino</p>
                                        <p class="text-xs text-slate-500">Sold by the kilogram</p>
                                    </div>
                                    <span class="rounded-full bg-[#dcfce7] px-2.5 py-1 text-xs font-semibold text-[#14532d]">In stock</span>
                                </li>
                                <li class="flex items-center justify-between gap-4 py-3">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">Beef Tapa</p>
                                        <p class="text-xs text-slate-500">Sold by the kilogram</p>
                                    </div>
                                    <span class="rounded-full bg-[#dcfce7] px-2.5 py-1 text-xs font-semibold text-[#14532d]">In stock</span>
                                </li>
                                <li class="flex items-center justify-between gap-4 py-3">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">Siomai</p>
                                        <p class="text-xs text-slate-500">Sold by the pack</p>
                                    </div>
                                    <span class="rounded-full bg-[#dcfce7] px-2.5 py-1 text-xs font-semibold text-[#14532d]">In stock</span>
                                </li>
                            </ul>

                            <p class="mt-4 rounded-lg bg-slate-50 px-3 py-2 text-xs leading-5 text-slate-500">
                                Every order is picked from the earliest-expiring batch first, so your store gets the longest shelf life.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="products" class="border-t border-slate-200 bg-white py-16 sm:py-20">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="max-w-2xl">
                        <p class="text-sm font-semibold uppercase tracking-wide text-[#166534]">Our products</p>
                        <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Bulk favorites for grocery stores</h2>
                        <p class="mt-4 text-base leading-7 text-slate-600">Wholesale pricing is available to registered grocery store partners. Ask our team about minimum order quantities for each product.</p>
                    </div>

                    <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        <article class="rounded-2xl border border-slate-200 bg-slate-50 p-6 transition hover:border-[#166534]/40 hover:bg-white hover:shadow-sm">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#166534] text-sm font-bold text-white">L</span>
                            <h3 class="mt-4 text-lg font-semibold text-slate-900">Homemade Longganisa</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Classic savory pork sausage prepared fresh for retail packs and store displays.</p>
                            <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-[#166534]">Sold by kilogram</p>
                        </article>

                        <article class="rounded-2xl border border-slate-200 bg-slate-50 p-6 transition hover:border-[#166534]/40 hover:bg-white hover:shadow-sm">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#166534] text-sm font-bold text-white">T</span>
                            <h3 class="mt-4 text-lg font-semibold text-slate-900">Pork Tocino</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Sweet-cured pork slices, a steady breakfast seller for neighborhood groceries.</p>
                            <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-[#166534]">Sold by kilogram</p>
                        </article>

                        <article class="rounded-2xl border border-slate-200 bg-slate-50 p-6 transition hover:border-[#166534]/40 hover:bg-white hover:shadow-sm">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#166534] text-sm font-bold text-white">B</span>
                            <h3 class="mt-4 text-lg font-semibold text-slate-900">Beef Tapa</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Marinated beef cuts, ready for quick pan-frying at home or in-store.</p>
                            <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-[#166534]">Sold by kilogram</p>
                        </article>

                        <article class="rounded-2xl border border-slate-200 bg-slate-50 p-6 transition hover:border-[#166534]/40 hover:bg-white hover:shadow-sm">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#166534] text-sm font-bold text-white">S</span>
                            <h3 class="mt-4 text-lg font-semibold text-slate-900">Siomai</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Ready-to-steam dumplings packed for busy grocery freezers.</p>
                            <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-[#166534]">Sold by pack</p>
                        </article>
                    </div>
                </div>
            </section>

            <section id="why" class="border-t border-slate-200 bg-slate-50 py-16 sm:py-20">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="max-w-2xl">
                        <p class="text-sm font-semibold uppercase tracking-wide text-[#166534]">Why Ago &amp; Mariz</p>
                        <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Built for grocery partners</h2>
                    </div>

                    <div class="mt-10 grid gap-6 md:grid-cols-3">
                        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#dcfce7] text-[#166534]">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 3v18M5 8h14M6.5 8l-2.5 5a3 3 0 0 0 5 0L6.5 8ZM17.5 8L15 13a3 3 0 0 0 5 0l-2.5-5Z" />
                                </svg>
                            </span>
                            <h3 class="mt-4 text-lg font-semibold text-slate-900">Daily fresh production</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">About 1,000 kg is prepared fresh every morning in Dasmariñas, Cavite, so your shelves never wait long for new stock.</p>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#dcfce7] text-[#166534]">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9 12l2 2 4-4" />
                                    <path d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                            </span>
                            <h3 class="mt-4 text-lg font-semibold text-slate-900">Guaranteed freshness batches</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Strict First-Expired, First-Out (FEFO) allocation sends the oldest fresh batch first. Expired batches are blocked from picking.</p>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#dcfce7] text-[#166534]">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="4" width="18" height="18" rx="2" />
                                    <path d="M16 2v4M8 2v4M3 10h18" />
                                </svg>
                            </span>
                            <h3 class="mt-4 text-lg font-semibold text-slate-900">Easy bulk scheduling</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Reserve pickup or delivery dates ahead of time. Reschedule when your store needs change, and cancel pending orders any time.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="how" class="border-t border-slate-200 bg-white py-16 sm:py-20">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="max-w-2xl">
                        <p class="text-sm font-semibold uppercase tracking-wide text-[#166534]">How ordering works</p>
                        <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">From our kitchen to your store</h2>
                    </div>

                    <ol class="mt-10 grid gap-6 md:grid-cols-3">
                        <li class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#166534] text-sm font-bold text-white">1</span>
                            <h3 class="mt-4 text-lg font-semibold text-slate-900">Send your order</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Order through the customer portal, or call, message us on Messenger, or walk in. Our staff record every channel in one system.</p>
                        </li>
                        <li class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#166534] text-sm font-bold text-white">2</span>
                            <h3 class="mt-4 text-lg font-semibold text-slate-900">We pick fresh batches</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Our team checks stock against your pickup date and prepares a FEFO picking guide, so the earliest-expiring safe batch goes out first.</p>
                        </li>
                        <li class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#166534] text-sm font-bold text-white">3</span>
                            <h3 class="mt-4 text-lg font-semibold text-slate-900">Pick up or get delivery</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Once the order is packed and completed, stock is deducted from the exact batches used, and you receive your receipt with the batch record.</p>
                        </li>
                    </ol>
                </div>
            </section>

            <section class="border-t border-slate-200 bg-[#166534]">
                <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-8 px-4 py-14 sm:px-6 md:flex-row md:items-center lg:px-8">
                    <div class="max-w-2xl">
                        <h2 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">Ready to stock up on fresh batches?</h2>
                        <p class="mt-3 text-sm leading-6 text-[#dcfce7]">Staff and administrators can sign in to manage orders, batches, and daily operations. Grocery store buyers can join our wholesale partner program.</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        @guest
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-lg bg-white px-6 py-3 text-sm font-semibold text-[#166534] shadow-sm transition hover:bg-[#f0fdf4]">
                                Apply for Wholesale Account
                            </a>
                        @endguest
                        <a href="mailto:orders@agomariz.ph" class="inline-flex items-center justify-center rounded-lg border border-white/40 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                            Contact our team
                        </a>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-slate-200 bg-white">
            <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-4 px-4 py-8 sm:flex-row sm:items-center sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#166534] text-xs font-bold text-white">A&amp;M</span>
                    <span class="text-sm text-slate-600">Ago &amp; Mariz Homemade Products &middot; Dasmariñas, Cavite</span>
                </div>
                <p class="text-xs text-slate-500">&copy; {{ date('Y') }} Ago &amp; Mariz Homemade Products. Direct factory-to-grocery supply.</p>
            </div>
        </footer>
    </body>
</html>
