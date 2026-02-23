<div class="flex h-full gap-4" x-data="{}">
    {{-- Left: Product Search --}}
    <div class="flex-1 flex flex-col gap-4">
        <div class="relative">
            <input wire:model.live="search" type="text" placeholder="Search product by name, SKU or barcode..."
                   class="w-full pl-10 pr-4 py-3 text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm">
            <svg class="absolute left-3 top-3.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>

        @if(count($searchResults))
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            @foreach($searchResults as $product)
            <div class="p-4 border-b last:border-b-0 hover:bg-gray-50">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $product['name'] }}</p>
                        <p class="text-xs text-gray-400">{{ $product['sku'] }} &bull; KES {{ number_format($product['selling_price'], 2) }}</p>
                        @if($product['type'] === 'physical')
                            <p class="text-xs {{ $product['quantity'] <= 0 ? 'text-red-500' : 'text-green-600' }}">
                                {{ $product['quantity'] }} in stock
                            </p>
                        @endif
                    </div>
                    @if(!$product['has_variants'])
                        <button wire:click="addToCart({{ $product['id'] }})"
                                class="px-3 py-1.5 bg-blue-600 text-white text-xs rounded-lg hover:bg-blue-700 font-medium">
                            + Add
                        </button>
                    @else
                        <div class="flex flex-wrap gap-1">
                            @foreach($product['variants'] as $v)
                            <button wire:click="addToCart({{ $product['id'] }}, {{ $v['id'] }})"
                                    class="px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded hover:bg-blue-200 font-medium">
                                {{ $v['label'] }}
                            </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Low stock alerts --}}
        @php $lowStock = \App\Models\Product::lowStock()->take(5)->get(); @endphp
        @if($lowStock->isNotEmpty() && empty($search))
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
            <p class="text-xs font-semibold text-amber-700 mb-2">⚠ Low Stock Alerts</p>
            @foreach($lowStock as $p)
            <p class="text-xs text-amber-600">{{ $p->name }}: <strong>{{ $p->quantity }}</strong> remaining</p>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Right: Cart --}}
    <div class="w-96 flex flex-col bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="p-4 border-b">
            <h3 class="font-semibold text-gray-900">Current Sale</h3>
        </div>

        <div class="flex-1 overflow-y-auto p-4 space-y-2">
            @forelse($cart as $key => $item)
            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 truncate">{{ $item['name'] }}</p>
                    <p class="text-xs text-gray-500">KES {{ number_format($item['unit_price'], 2) }} each</p>
                </div>
                <div class="flex items-center gap-1">
                    <button wire:click="updateQty('{{ $key }}', {{ $item['quantity'] - 1 }})" class="w-6 h-6 flex items-center justify-center rounded bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-bold">-</button>
                    <span class="w-8 text-center text-sm font-medium">{{ $item['quantity'] }}</span>
                    <button wire:click="updateQty('{{ $key }}', {{ $item['quantity'] + 1 }})" class="w-6 h-6 flex items-center justify-center rounded bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-bold">+</button>
                </div>
                <div class="text-right min-w-16">
                    <p class="text-sm font-semibold text-gray-900">KES {{ number_format($item['total'], 2) }}</p>
                    <button wire:click="removeFromCart('{{ $key }}')" class="text-xs text-red-400 hover:text-red-600">Remove</button>
                </div>
            </div>
            @empty
            <div class="flex flex-col items-center justify-center h-32 text-gray-400">
                <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                <p class="text-sm">Cart is empty</p>
            </div>
            @endforelse
        </div>

        @if(count($cart))
        <div class="p-4 border-t space-y-2">
            <div class="flex justify-between text-sm text-gray-600">
                <span>Subtotal</span><span>KES {{ number_format($subtotal, 2) }}</span>
            </div>
            @if($discountAmount > 0)
            <div class="flex justify-between text-sm text-red-600">
                <span>Discount</span><span>- KES {{ number_format($discountAmount, 2) }}</span>
            </div>
            @endif
            <div class="flex justify-between text-base font-bold text-gray-900 border-t pt-2">
                <span>Total</span><span>KES {{ number_format($total, 2) }}</span>
            </div>
            <button wire:click="openPayment" class="w-full py-3 bg-blue-600 text-white rounded-xl font-semibold hover:bg-blue-700 mt-2">
                Proceed to Payment
            </button>
        </div>
        @endif
    </div>

    {{-- Payment Modal --}}
    @if($showPayment)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4">
            <div class="flex items-center justify-between p-6 border-b">
                <h3 class="text-xl font-bold text-gray-900">Payment</h3>
                <button wire:click="$set('showPayment', false)" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-6 space-y-4">
                <div class="bg-blue-50 rounded-xl p-4 flex justify-between items-center">
                    <span class="text-blue-700 font-medium">Total Due</span>
                    <span class="text-2xl font-bold text-blue-700">KES {{ number_format($total, 2) }}</span>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method</label>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach(['cash' => '💵 Cash', 'mpesa' => '📱 M-Pesa', 'card' => '💳 Card'] as $val => $label)
                        <button wire:click="$set('payment_method', '{{ $val }}')"
                                class="py-2 text-sm rounded-lg font-medium border-2 transition-colors {{ $payment_method === $val ? 'border-blue-500 bg-blue-50 text-blue-700' : 'border-gray-200 text-gray-600 hover:border-gray-300' }}">
                            {{ $label }}
                        </button>
                        @endforeach
                    </div>
                </div>
                @if($payment_method === 'mpesa')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">M-Pesa Reference</label>
                    <input wire:model="mpesa_reference" type="text" placeholder="e.g. QHX7XXXXXX" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                @endif
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Amount Paid</label>
                        <input wire:model="amount_paid" type="number" step="0.01" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                        @error('amount_paid')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Change</label>
                        <div class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 font-semibold {{ $change > 0 ? 'text-green-600' : 'text-gray-900' }}">
                            KES {{ number_format($change, 2) }}
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Customer Name</label>
                        <input wire:model="customer_name" type="text" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                        <input wire:model="customer_phone" type="text" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Discount Type</label>
                        <select wire:model="discount_type" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            <option value="">None</option>
                            <option value="percentage">Percentage %</option>
                            <option value="fixed">Fixed KES</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Discount Value</label>
                        <input wire:model.live="discount_value" type="number" step="0.01" min="0" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>
            </div>
            <div class="flex gap-3 p-6 border-t">
                <button wire:click="$set('showPayment', false)" class="flex-1 py-2.5 text-sm border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50">Cancel</button>
                <button wire:click="completeSale" wire:loading.attr="disabled"
                        class="flex-1 py-2.5 text-sm bg-green-600 text-white rounded-xl hover:bg-green-700 font-semibold disabled:opacity-50">
                    <span wire:loading.remove>Complete Sale</span>
                    <span wire:loading>Processing...</span>
                </button>
            </div>
        </div>
    </div>
    @endif

    {{-- Receipt Modal --}}
    @if($showReceipt && $lastSale)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm mx-4">
            <div class="p-6 text-center border-b">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900">Sale Complete!</h3>
                <p class="text-sm text-gray-500 mt-1">{{ $lastSale->reference }}</p>
            </div>
            <div class="p-6 space-y-2">
                @foreach($lastSale->items as $item)
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">{{ $item->product_name }} x{{ $item->quantity }}</span>
                    <span class="font-medium">KES {{ number_format($item->total, 2) }}</span>
                </div>
                @endforeach
                <div class="border-t pt-2 space-y-1">
                    @if($lastSale->discount_amount > 0)
                    <div class="flex justify-between text-sm text-red-600">
                        <span>Discount</span><span>- KES {{ number_format($lastSale->discount_amount, 2) }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between font-bold text-gray-900">
                        <span>Total</span><span>KES {{ number_format($lastSale->total, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-500">
                        <span>Paid ({{ ucfirst($lastSale->payment_method) }})</span>
                        <span>KES {{ number_format($lastSale->amount_paid, 2) }}</span>
                    </div>
                    @if($lastSale->change_amount > 0)
                    <div class="flex justify-between text-sm font-semibold text-green-600">
                        <span>Change</span><span>KES {{ number_format($lastSale->change_amount, 2) }}</span>
                    </div>
                    @endif
                </div>
            </div>
            <div class="flex gap-3 p-6 border-t">
                <a href="{{ route('sales.receipt', $lastSale->id) }}" target="_blank"
                   class="flex-1 py-2.5 text-sm text-center border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50">
                    🖨 Print
                </a>
                <button wire:click="newSale" class="flex-1 py-2.5 text-sm bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-semibold">
                    New Sale
                </button>
            </div>
        </div>
    </div>
    @endif
</div>

