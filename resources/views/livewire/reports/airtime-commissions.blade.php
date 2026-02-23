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

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <p class="text-xs text-gray-500 mb-1">Airtime Units Sold</p>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($report['total_qty']) }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <p class="text-xs text-gray-500 mb-1">Total Airtime Sold</p>
            <p class="text-2xl font-bold text-blue-600">KES {{ number_format($report['total_sold'], 2) }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <p class="text-xs text-gray-500 mb-1">Estimated Commission</p>
            <p class="text-2xl font-bold text-green-600">KES {{ number_format($report['estimated_comm'], 2) }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Qty</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Unit Price</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Commission</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($report['items'] as $item)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $item->product?->name ?? '—' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $item->product?->category?->name ?? '—' }}</td>
                    <td class="px-6 py-4 text-sm text-right text-gray-700">{{ $item->quantity }}</td>
                    <td class="px-6 py-4 text-sm text-right text-gray-700">KES {{ number_format($item->unit_price, 2) }}</td>
                    <td class="px-6 py-4 text-sm text-right font-medium text-blue-600">KES {{ number_format($item->total, 2) }}</td>
                    <td class="px-6 py-4 text-sm text-right font-medium text-green-600">
                        KES {{ number_format(($item->unit_price - $item->cost_price) * $item->quantity, 2) }}
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-12 text-center text-gray-400 text-sm">No airtime sales found for this period.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

