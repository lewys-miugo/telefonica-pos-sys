<x-app-layout>
    <x-slot name="header">Dashboard</x-slot>

    <div class="space-y-6">
        {{-- Stats --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @php
                $today = now();
                $todaySales = \App\Models\Sale::whereDate('created_at', $today)->where('status','completed')->get();
                $todayRevenue = $todaySales->sum('total');
                $lowStockCount = \App\Models\Product::where('type','physical')->whereColumn('quantity','<=','low_stock_threshold')->count();
                $totalProducts = \App\Models\Product::where('is_active', true)->count();
            @endphp
            <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
                <p class="text-sm text-gray-500">Today's Sales</p>
                <p class="mt-1 text-3xl font-bold text-gray-900">{{ $todaySales->count() }}</p>
                <p class="mt-1 text-sm text-green-600">KES {{ number_format($todayRevenue, 2) }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
                <p class="text-sm text-gray-500">Active Products</p>
                <p class="mt-1 text-3xl font-bold text-gray-900">{{ $totalProducts }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
                <p class="text-sm text-gray-500">Low Stock Alerts</p>
                <p class="mt-1 text-3xl font-bold {{ $lowStockCount > 0 ? 'text-red-600' : 'text-gray-900' }}">{{ $lowStockCount }}</p>
                @if($lowStockCount > 0)<a href="{{ route('inventory.index') }}" class="text-xs text-red-500 underline">View items</a>@endif
            </div>
            <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
                <p class="text-sm text-gray-500">Logged in as</p>
                <p class="mt-1 text-lg font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                <p class="text-sm text-blue-600 capitalize">{{ Auth::user()->getRoleNames()->first() }}</p>
            </div>
        </div>

        {{-- Quick actions --}}
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h2 class="text-base font-semibold text-gray-700 mb-4">Quick Actions</h2>
            <div class="flex flex-wrap gap-3">
                @can('create sale')
                <a href="{{ route('pos') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    New Sale
                </a>
                @endcan
                @can('create product')
                <a href="{{ route('products.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add Product
                </a>
                @endcan
                @can('view reports')
                <a href="{{ route('reports.daily') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-purple-600 text-white text-sm rounded-lg hover:bg-purple-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Daily Report
                </a>
                @endcan
            </div>
        </div>
    </div>
</x-app-layout>
