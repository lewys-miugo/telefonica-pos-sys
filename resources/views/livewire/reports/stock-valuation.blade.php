<div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <p class="text-xs text-gray-500 mb-1">Total Products</p>
            <p class="text-2xl font-bold text-gray-900">{{ count($report['products']) }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <p class="text-xs text-gray-500 mb-1">Cost Value</p>
            <p class="text-2xl font-bold text-orange-600">KES {{ number_format($report['total_cost_value'], 2) }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <p class="text-xs text-gray-500 mb-1">Retail Value</p>
            <p class="text-2xl font-bold text-blue-600">KES {{ number_format($report['total_retail_value'], 2) }}</p>
        </div>
    </div>

    @php
        $potentialProfit = $report['total_retail_value'] - $report['total_cost_value'];
    @endphp
    <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6 flex justify-between items-center">
        <div>
            <p class="text-sm font-medium text-green-800">Potential Profit (if all stock sold)</p>
            <p class="text-xs text-green-600 mt-0.5">Retail Value minus Cost Value</p>
        </div>
        <p class="text-2xl font-bold text-green-700">KES {{ number_format($potentialProfit, 2) }}</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">In Stock</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Cost Value</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Retail Value</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Markup</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($report['products'] as $product)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $product['name'] }}</td>
                    <td class="px-6 py-4 text-sm text-right {{ $product['quantity'] <= 0 ? 'text-red-500 font-medium' : 'text-gray-700' }}">
                        {{ number_format($product['quantity']) }}
                    </td>
                    <td class="px-6 py-4 text-sm text-right text-orange-600">KES {{ number_format($product['cost_value'], 2) }}</td>
                    <td class="px-6 py-4 text-sm text-right text-blue-600">KES {{ number_format($product['retail_value'], 2) }}</td>
                    <td class="px-6 py-4 text-sm text-right text-green-600">
                        @if($product['cost_value'] > 0)
                            {{ number_format((($product['retail_value'] - $product['cost_value']) / $product['cost_value']) * 100, 1) }}%
                        @else —
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-12 text-center text-gray-400 text-sm">No physical products with stock found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

