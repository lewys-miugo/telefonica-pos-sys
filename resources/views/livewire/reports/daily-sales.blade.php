<div>
    <div class="flex items-center gap-4 mb-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
            <input wire:model.live="date" type="date" class="text-sm border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <p class="text-xs text-gray-500 mb-1">Total Sales</p>
            <p class="text-2xl font-bold text-gray-900">{{ $report['total_sales'] }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <p class="text-xs text-gray-500 mb-1">Revenue</p>
            <p class="text-2xl font-bold text-blue-600">KES {{ number_format($report['total_revenue'], 2) }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <p class="text-xs text-gray-500 mb-1">Profit</p>
            <p class="text-2xl font-bold text-green-600">KES {{ number_format($report['total_profit'], 2) }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <p class="text-xs text-gray-500 mb-1">Margin</p>
            <p class="text-2xl font-bold text-purple-600">
                {{ $report['total_revenue'] > 0 ? number_format(($report['total_profit'] / $report['total_revenue']) * 100, 1) : 0 }}%
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        @foreach($report['by_method'] as $method => $data)
        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm flex justify-between items-center">
            <div>
                <p class="text-sm font-medium text-gray-700 capitalize">{{ $method }}</p>
                <p class="text-xs text-gray-500">{{ $data['count'] }} transactions</p>
            </div>
            <p class="text-lg font-bold text-gray-900">KES {{ number_format($data['total'], 2) }}</p>
        </div>
        @endforeach
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reference</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Payment</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Profit</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($report['sales'] as $sale)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-mono font-medium text-gray-900">{{ $sale->reference }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $sale->customer_name ?? 'Walk-in' }}</td>
                    <td class="px-6 py-4 text-sm capitalize text-gray-500">{{ $sale->payment_method }}</td>
                    <td class="px-6 py-4 text-sm text-right font-medium text-gray-900">KES {{ number_format($sale->total, 2) }}</td>
                    <td class="px-6 py-4 text-sm text-right font-medium text-green-600">KES {{ number_format($sale->total_profit, 2) }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $sale->created_at->format('H:i') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-12 text-center text-gray-400 text-sm">No sales for this date.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

