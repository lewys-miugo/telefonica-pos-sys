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

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Qty Sold</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Revenue</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Profit</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Margin</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($items as $item)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $item->product?->name ?? '—' }}</td>
                    <td class="px-6 py-4 text-sm text-right text-gray-700">{{ number_format($item->total_qty) }}</td>
                    <td class="px-6 py-4 text-sm text-right font-medium text-blue-600">KES {{ number_format($item->total_revenue, 2) }}</td>
                    <td class="px-6 py-4 text-sm text-right font-medium text-green-600">KES {{ number_format($item->total_profit, 2) }}</td>
                    <td class="px-6 py-4 text-sm text-right text-gray-700">
                        @if($item->total_revenue > 0)
                            {{ number_format(($item->total_profit / $item->total_revenue) * 100, 1) }}%
                        @else
                            —
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-12 text-center text-gray-400 text-sm">No sales data for the selected period.</td></tr>
                @endforelse
            </tbody>
            @if($items->isNotEmpty())
            <tfoot class="bg-gray-50 border-t-2 border-gray-200">
                <tr>
                    <td class="px-6 py-3 text-sm font-bold text-gray-900">Total</td>
                    <td class="px-6 py-3 text-sm text-right font-bold text-gray-900">{{ number_format($items->sum('total_qty')) }}</td>
                    <td class="px-6 py-3 text-sm text-right font-bold text-blue-600">KES {{ number_format($items->sum('total_revenue'), 2) }}</td>
                    <td class="px-6 py-3 text-sm text-right font-bold text-green-600">KES {{ number_format($items->sum('total_profit'), 2) }}</td>
                    <td class="px-6 py-3 text-sm text-right text-gray-700">
                        @php $rev = $items->sum('total_revenue'); $prof = $items->sum('total_profit'); @endphp
                        {{ $rev > 0 ? number_format(($prof / $rev) * 100, 1) . '%' : '—' }}
                    </td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>

