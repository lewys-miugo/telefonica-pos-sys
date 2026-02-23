<div>
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    <div class="flex items-center justify-between mb-6">
        <div class="relative">
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search by sale reference..."
                   class="pl-9 pr-4 py-2 text-sm border border-gray-300 rounded-lg w-64 focus:ring-2 focus:ring-blue-500">
            <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
        @can('process refund')
        <button wire:click="$set('showModal', true)" class="inline-flex items-center gap-2 px-4 py-2 bg-orange-600 text-white text-sm rounded-lg hover:bg-orange-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
            Process Refund
        </button>
        @endcan
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sale Ref</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reason</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Processed By</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($refunds as $refund)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $refund->created_at->format('d M Y H:i') }}</td>
                    <td class="px-6 py-4 text-sm font-mono font-medium text-gray-900">{{ $refund->sale?->reference }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">{{ $refund->reason }}</td>
                    <td class="px-6 py-4 text-sm text-right font-medium text-red-600">- KES {{ number_format($refund->amount, 2) }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $refund->user?->name ?? '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-12 text-center text-gray-400 text-sm">No refunds found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4 border-t border-gray-100">{{ $refunds->links() }}</div>
    </div>

    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 overflow-y-auto py-6">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl mx-4">
            <div class="flex items-center justify-between p-6 border-b">
                <h3 class="text-lg font-semibold text-gray-900">Process Refund</h3>
                <button wire:click="$set('showModal', false)" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-6 space-y-4">
                @if(!$selectedSaleId)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Search Sale to Refund</label>
                    <input wire:model.live.debounce.300ms="saleSearch" type="text" placeholder="Enter sale reference or customer name..."
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="space-y-2 max-h-64 overflow-y-auto">
                    @foreach($salesToRefund as $sale)
                    <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                        <div>
                            <p class="text-sm font-mono font-medium text-gray-900">{{ $sale->reference }}</p>
                            <p class="text-xs text-gray-500">{{ $sale->customer_name ?? 'Walk-in' }} &bull; {{ $sale->created_at->format('d M Y') }} &bull; KES {{ number_format($sale->total, 2) }}</p>
                        </div>
                        <button wire:click="selectSale({{ $sale->id }})" class="px-3 py-1 bg-orange-100 text-orange-700 text-xs rounded-lg hover:bg-orange-200 font-medium">
                            Select
                        </button>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="bg-orange-50 border border-orange-200 rounded-lg p-3 flex justify-between items-center">
                    <div>
                        <p class="text-sm font-mono font-medium text-orange-900">{{ $selectedSale?->reference }}</p>
                        <p class="text-xs text-orange-700">{{ $selectedSale?->customer_name ?? 'Walk-in' }}</p>
                    </div>
                    <button wire:click="$set('selectedSaleId', null)" class="text-xs text-orange-600 hover:text-orange-800">Change</button>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Select Items to Refund</label>
                    @error('refundItems')<p class="text-red-500 text-xs mb-2">{{ $message }}</p>@enderror
                    @foreach($refundItems as $i => $item)
                    <div class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg mb-2">
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">{{ $item['product_name'] }}</p>
                            <p class="text-xs text-gray-500">Max: {{ $item['max_quantity'] }} &bull; KES {{ number_format($item['unit_price'], 2) }} each</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <input wire:model.live="refundItems.{{ $i }}.quantity" type="number"
                                   min="0" max="{{ $item['max_quantity'] }}"
                                   class="w-16 border border-gray-300 rounded px-2 py-1 text-sm text-center">
                            <div class="flex items-center gap-1">
                                <input wire:model="refundItems.{{ $i }}.restock" type="checkbox" id="restock_{{ $i }}" class="rounded border-gray-300 text-blue-600">
                                <label for="restock_{{ $i }}" class="text-xs text-gray-600">Restock</label>
                            </div>
                        </div>
                        <div class="text-sm font-medium text-red-600 w-24 text-right">
                            KES {{ number_format($item['amount'], 2) }}
                        </div>
                    </div>
                    @endforeach
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Reason <span class="text-red-500">*</span></label>
                    <textarea wire:model="reason" rows="2" placeholder="Reason for refund..."
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500"></textarea>
                    @error('reason')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                @endif
            </div>
            @if($selectedSaleId)
            <div class="flex justify-end gap-3 p-6 border-t bg-gray-50 rounded-b-xl">
                <button wire:click="$set('showModal', false)" class="px-4 py-2 text-sm text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                <button wire:click="processRefund" class="px-4 py-2 text-sm bg-orange-600 text-white rounded-lg hover:bg-orange-700">Process Refund</button>
            </div>
            @endif
        </div>
    </div>
    @endif
</div>

