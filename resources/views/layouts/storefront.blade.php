<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'Vellora — Bags, Clothing & Accessories' }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|nunito:400,500,600,700|playfair-display:600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>[x-cloak] { display: none !important; }</style>
    </head>
    <body id="store-top" class="flex min-h-screen flex-col bg-white font-sans text-slate-800 antialiased">

        <x-storefront.announcement-bar />

        <!-- Header -->
        <header class="sticky top-0 z-40 border-b border-slate-200 bg-white" x-data="{ mobileOpen: false }">
            <!-- Logo row -->
            <div class="mx-auto grid max-w-7xl grid-cols-3 items-center px-4 py-5 sm:px-6 lg:px-8">
                <div class="flex items-center gap-1">
                    <button @click="mobileOpen = true" class="-ml-2 rounded-md p-2 text-slate-500 hover:bg-slate-100 lg:hidden" aria-label="Open menu">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
                    </button>
                </div>

                <a href="{{ route('home') }}" class="justify-self-center font-display text-3xl font-bold tracking-wide text-brand-950">
                    VELLORA
                </a>

                <div class="flex items-center justify-end gap-1 sm:gap-2">
                    <livewire:storefront.cart-badge />
                    <a href="{{ route('login') }}" class="rounded-md p-2 text-slate-500 hover:bg-slate-100 hover:text-brand-700" aria-label="Account">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
                    </a>
                </div>
            </div>

            <!-- Category nav row -->
            <nav class="hidden justify-center gap-8 border-t border-slate-100 py-3 lg:flex">
                @foreach ($navCategories ?? [] as $navCategory)
                    <a href="{{ route('category', $navCategory) }}" class="text-sm font-medium uppercase tracking-wide text-slate-600 transition hover:text-brand-700">
                        {{ $navCategory->name }}
                    </a>
                @endforeach
            </nav>

            <!-- Mobile menu -->
            <div x-show="mobileOpen" x-cloak class="fixed inset-0 z-50 lg:hidden">
                <div @click="mobileOpen = false" x-transition.opacity class="fixed inset-0 bg-slate-900/60"></div>
                <div x-transition:enter="transition ease-out duration-200" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" class="relative flex h-full w-72 flex-col bg-white p-6 shadow-xl">
                    <div class="flex items-center justify-between">
                        <span class="font-display text-xl font-bold text-brand-950">VELLORA</span>
                        <button @click="mobileOpen = false" class="rounded-md p-1 text-slate-400 hover:bg-slate-100" aria-label="Close menu">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                        </button>
                    </div>
                    <nav class="mt-8 flex flex-col gap-1">
                        @foreach ($navCategories ?? [] as $navCategory)
                            <a href="{{ route('category', $navCategory) }}" class="rounded-lg px-3 py-2.5 text-sm font-medium uppercase tracking-wide text-slate-700 hover:bg-brand-50 hover:text-brand-700">
                                {{ $navCategory->name }}
                            </a>
                        @endforeach
                    </nav>
                </div>
            </div>
        </header>

        <main class="flex-1">
            {{ $slot }}
        </main>

        <!-- Toast notifications -->
        <div
            x-data="{ show: false, message: '' }"
            x-on:toast.window="message = $event.detail.message; show = true; setTimeout(() => show = false, 2500)"
            x-show="show"
            x-cloak
            x-transition
            class="fixed bottom-6 left-1/2 z-50 -translate-x-1/2 rounded-full bg-slate-900 px-5 py-3 text-sm font-medium text-white shadow-lg"
        >
            <span x-text="message"></span>
        </div>

        <x-storefront.footer :nav-categories="$navCategories ?? collect()" />
        @unless(request()->routeIs('checkout*', 'orders.show'))
            <x-storefront.purchase-popup />
        @endunless
        <x-storefront.whatsapp-chat />
        <x-storefront.chatbot />
    </body>
</html>
