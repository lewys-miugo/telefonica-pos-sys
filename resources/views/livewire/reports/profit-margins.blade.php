<div>
    <div class="flex flex-wrap items-end gap-4 mb-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">From</label>
            <input wire:model.live="dateFrom" type="date" class="text-sm border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">To</label>
            <input wire:model.live="dateTo" type="date" class="text-sm border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <p class="text-xs text-gray-500 mb-1">Total Sales</p>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($report['sales_count']) }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <p class="text-xs text-gray-500 mb-1">Revenue</p>
            <p class="text-2xl font-bold text-blue-600">KES {{ number_format($report['revenue'], 2) }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <p class="text-xs text-gray-500 mb-1">Net Profit</p>
            <p class="text-2xl font-bold {{ $report['profit'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                KES {{ number_format($report['profit'], 2) }}
            </p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <p class="text-xs text-gray-500 mb-1">Profit Margin</p>
            <p class="text-2xl font-bold {{ $report['margin_percent'] >= 20 ? 'text-green-600' : ($report['margin_percent'] >= 10 ? 'text-yellow-600' : 'text-red-600') }}">
                {{ $report['margin_percent'] }}%
            </p>
        </div>
    </div>

    {{-- Visual margin bar --}}
    <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm mb-6">
        <div class="flex justify-between items-center mb-3">
            <h3 class="text-sm font-semibold text-gray-700">Profit Margin Gauge</h3>
            <span class="text-sm text-gray-500">Target: 20%</span>
        </div>
        <div class="h-6 bg-gray-100 rounded-full overflow-hidden">
            <div class="h-full rounded-full transition-all duration-500
                {{ $report['margin_percent'] >= 20 ? 'bg-green-500' : ($report['margin_percent'] >= 10 ? 'bg-yellow-500' : 'bg-red-500') }}"
                style="width: {{ min(100, max(0, $report['margin_percent'])) }}%">
            </div>
        </div>
        <div class="flex justify-between mt-2 text-xs text-gray-400">
            <span>0%</span>
            <span>10%</span>
            <span>20%</span>
            <span>30%+</span>
        </div>
    </div>

    @if($report['revenue'] > 0)
    <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm">
        <h3 class="text-sm font-semibold text-gray-700 mb-4">Revenue Breakdown</h3>
        <div class="flex items-center gap-4">
            <div class="flex-1">
                <div class="flex justify-between text-sm mb-1">
                    <span class="text-gray-600">Cost of Goods</span>
                    <span class="font-medium text-gray-900">KES {{ number_format($report['revenue'] - $report['profit'], 2) }}</span>
                </div>
                <div class="h-3 bg-red-100 rounded-full">
                    <div class="h-full bg-red-400 rounded-full" style="width: {{ number_format(min(100, (($report['revenue'] - $report['profit']) / $report['revenue']) * 100), 1) }}%"></div>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-4 mt-3">
            <div class="flex-1">
                <div class="flex justify-between text-sm mb-1">
                    <span class="text-gray-600">Gross Profit</span>
                    <span class="font-medium text-green-600">KES {{ number_format($report['profit'], 2) }}</span>
                </div>
                <div class="h-3 bg-green-100 rounded-full">
                    <div class="h-full bg-green-500 rounded-full" style="width: {{ number_format(min(100, max(0, $report['margin_percent'])), 1) }}%"></div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

