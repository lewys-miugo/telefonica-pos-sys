<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'Telefonica POS') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans antialiased bg-gray-50" x-data="{ sidebarOpen: false }">

<div class="flex h-screen overflow-hidden">

    {{-- SIDEBAR --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-50 flex flex-col w-64 bg-gray-900 text-white transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0">

        {{-- Logo --}}
        <div class="flex items-center justify-between h-16 px-6 bg-gray-800 shrink-0">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                <span class="text-lg font-bold tracking-wide text-white">Telefonica</span>
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden text-gray-400 hover:text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="home">
                Dashboard
            </x-sidebar-link>

            @canany(['view sales','create sale'])
            <x-sidebar-link :href="route('pos')" :active="request()->routeIs('pos')" icon="shopping-cart">
                POS / New Sale
            </x-sidebar-link>
            @endcanany

            @can('view sales')
            <x-sidebar-link :href="route('sales.index')" :active="request()->routeIs('sales.*')" icon="receipt-refund">
                Sales History
            </x-sidebar-link>
            @endcan

            @can('refund sale')
            <x-sidebar-link :href="route('refunds.index')" :active="request()->routeIs('refunds.*')" icon="arrow-uturn-left">
                Refunds
            </x-sidebar-link>
            @endcan

            <div class="pt-3 pb-1 px-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">Inventory</div>

            @can('view products')
            <x-sidebar-link :href="route('products.index')" :active="request()->routeIs('products.*')" icon="cube">
                Products
            </x-sidebar-link>
            @endcan

            @can('view categories')
            <x-sidebar-link :href="route('categories.index')" :active="request()->routeIs('categories.*')" icon="tag">
                Categories
            </x-sidebar-link>
            @endcan

            @canany(['view stock','manage inventory'])
            <x-sidebar-link :href="route('inventory.index')" :active="request()->routeIs('inventory.*')" icon="arrow-path">
                Stock Management
            </x-sidebar-link>
            @endcanany

            @can('view suppliers')
            <x-sidebar-link :href="route('suppliers.index')" :active="request()->routeIs('suppliers.*')" icon="truck">
                Suppliers
            </x-sidebar-link>
            @endcan

            @can('view purchase orders')
            <x-sidebar-link :href="route('purchase-orders.index')" :active="request()->routeIs('purchase-orders.*')" icon="document-text">
                Purchase Orders
            </x-sidebar-link>
            @endcan

            @can('view reports')
            <div class="pt-3 pb-1 px-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">Reports</div>
            <x-sidebar-link :href="route('reports.daily')" :active="request()->routeIs('reports.daily')" icon="chart-bar">
                Daily Sales
            </x-sidebar-link>
            <x-sidebar-link :href="route('reports.products')" :active="request()->routeIs('reports.products')" icon="chart-pie">
                Product Performance
            </x-sidebar-link>
            <x-sidebar-link :href="route('reports.stock')" :active="request()->routeIs('reports.stock')" icon="inbox-stack">
                Stock Valuation
            </x-sidebar-link>
            <x-sidebar-link :href="route('reports.airtime')" :active="request()->routeIs('reports.airtime')" icon="signal">
                Airtime Commission
            </x-sidebar-link>
            <x-sidebar-link :href="route('reports.profit')" :active="request()->routeIs('reports.profit')" icon="banknotes">
                Profit Margins
            </x-sidebar-link>
            @endcan
        </nav>

        {{-- User --}}
        <div class="shrink-0 p-4 border-t border-gray-700">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-sm font-bold uppercase">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-400 truncate">{{ Auth::user()->getRoleNames()->first() }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-gray-400 hover:text-white" title="Logout">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Mobile sidebar overlay --}}
    <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-black bg-opacity-50 lg:hidden" x-transition.opacity></div>

    {{-- MAIN CONTENT --}}
    <div class="flex flex-col flex-1 min-w-0 overflow-hidden">

        {{-- Top bar --}}
        <header class="flex items-center justify-between h-16 px-4 bg-white border-b border-gray-200 shrink-0 sm:px-6 lg:px-8">
            <button @click="sidebarOpen = true" class="text-gray-500 hover:text-gray-700 lg:hidden">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <div class="flex-1 lg:flex-none">
                @isset($header)<h1 class="text-xl font-semibold text-gray-800">{{ $header }}</h1>@endisset
            </div>
            <div class="flex items-center gap-4">
                <span class="hidden sm:block text-sm text-gray-500">{{ now()->format('D, d M Y') }}</span>
            </div>
        </header>

        {{-- Page content --}}
        <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
            {{ $slot }}
        </main>
    </div>
</div>

@livewireScripts
</body>
</html>
