<div>
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    <div class="flex flex-wrap items-center gap-3 mb-6">
        <div class="relative flex-1 min-w-48">
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search by reference..."
                   class="pl-9 pr-4 py-2 text-sm border border-gray-300 rounded-lg w-full focus:ring-2 focus:ring-blue-500">
            <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
        <select wire:model.live="statusFilter" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
            <option value="">All Statuses</option>
            <option value="pending">Pending</option>
            <option value="received">Received</option>
            <option value="cancelled">Cancelled</option>
        </select>
        <button wire:click="openCreate" class="ml-auto inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            New Purchase Order
        </button>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reference</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Supplier</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($pos as $po)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-mono font-medium text-gray-900">{{ $po->reference }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $po->supplier?->name ?? '—' }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full
                            {{ $po->status === 'received' ? 'bg-green-100 text-green-700' : ($po->status === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                            {{ ucfirst($po->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-right font-medium text-gray-900">KES {{ number_format($po->total, 2) }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $po->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <button wire:click="viewPO({{ $po->id }})" class="text-blue-600 hover:text-blue-800 text-sm font-medium">View</button>
                        @if($po->status === 'pending')
                            <button wire:click="receive({{ $po->id }})" wire:confirm="Mark this PO as received and update stock?"
                                    class="text-green-600 hover:text-green-800 text-sm font-medium">Receive</button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-12 text-center text-gray-400 text-sm">No purchase orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4 border-t border-gray-100">{{ $pos->links() }}</div>
    </div>

    {{-- Create PO Modal --}}
    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 overflow-y-auto py-6">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl mx-4">
            <div class="flex items-center justify-between p-6 border-b">
                <h3 class="text-lg font-semibold text-gray-900">New Purchase Order</h3>
                <button wire:click="$set('showModal', false)" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Supplier <span class="text-red-500">*</span></label>
                        <select wire:model="supplier_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            <option value="">— Select —</option>
                            @foreach($suppliers as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
                        </select>
                        @error('supplier_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Expected Date</label>
                        <input wire:model="expected_date" type="date" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-sm font-medium text-gray-700">Items <span class="text-red-500">*</span></label>
                        <button wire:click="addItem" type="button" class="text-sm text-blue-600 hover:text-blue-800">+ Add Item</button>
                    </div>
                    @foreach($poItems as $i => $item)
                    <div class="grid grid-cols-3 gap-2 mb-2">
                        <select wire:model="poItems.{{ $i }}.product_id" class="border border-gray-300 rounded-lg px-2 py-1.5 text-sm col-span-1">
                            <option value="">Product</option>
                            @foreach($products as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach
                        </select>
                        <input wire:model="poItems.{{ $i }}.quantity" type="number" min="1" placeholder="Qty" class="border border-gray-300 rounded-lg px-2 py-1.5 text-sm">
                        <div class="flex gap-1">
                            <input wire:model="poItems.{{ $i }}.unit_cost" type="number" step="0.01" min="0" placeholder="Unit Cost" class="border border-gray-300 rounded-lg px-2 py-1.5 text-sm flex-1">
                            @if(count($poItems) > 1)
                            <button wire:click="removeItem({{ $i }})" class="text-red-400 hover:text-red-600 px-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                    <textarea wire:model="notes" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm"></textarea>
                </div>
            </div>
            <div class="flex justify-end gap-3 p-6 border-t bg-gray-50 rounded-b-xl">
                <button wire:click="$set('showModal', false)" class="px-4 py-2 text-sm text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                <button wire:click="savePO" class="px-4 py-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700">Create PO</button>
            </div>
        </div>
    </div>
    @endif

    {{-- View PO Modal --}}
    @if($showViewModal && $viewing)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 overflow-y-auto py-6">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-lg mx-4">
            <div class="flex items-center justify-between p-6 border-b">
                <h3 class="text-lg font-semibold text-gray-900">{{ $viewing->reference }}</h3>
                <button wire:click="$set('showViewModal', false)" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-6 space-y-3">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div><span class="text-gray-500">Supplier:</span> <span class="font-medium">{{ $viewing->supplier?->name }}</span></div>
                    <div><span class="text-gray-500">Status:</span> <span class="font-medium capitalize">{{ $viewing->status }}</span></div>
                    <div><span class="text-gray-500">Total:</span> <span class="font-medium">KES {{ number_format($viewing->total, 2) }}</span></div>
                    <div><span class="text-gray-500">Created:</span> <span class="font-medium">{{ $viewing->created_at->format('d M Y') }}</span></div>
                </div>
                <table class="w-full mt-4 text-sm border-t pt-4">
                    <thead><tr class="text-gray-500">
                        <th class="text-left py-1">Product</th><th class="text-right py-1">Qty</th><th class="text-right py-1">Unit</th><th class="text-right py-1">Total</th>
                    </tr></thead>
                    <tbody>
                        @foreach($viewing->items as $item)
                        <tr class="border-t border-gray-100">
                            <td class="py-1.5">{{ $item->product_name }}</td>
                            <td class="text-right">{{ $item->quantity }}</td>
                            <td class="text-right">{{ number_format($item->unit_cost, 2) }}</td>
                            <td class="text-right font-medium">{{ number_format($item->total, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>

