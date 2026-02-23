<?php

use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\SaleService;
use Livewire\Component;
use Barryvdh\DomPDF\Facade\Pdf;

new class extends Component
{
    public string $search = '';
    public array $searchResults = [];
    public array $cart = [];
    public bool $showPayment = false;
    public bool $showReceipt = false;
    public ?int $lastSaleId = null;

    // Payment fields
    public string $payment_method = 'cash';
    public string $customer_name = '';
    public string $customer_phone = '';
    public string $amount_paid = '';
    public string $mpesa_reference = '';
    public string $discount_type = '';
    public string $discount_value = '';
    public string $notes = '';

    public function updatedSearch(): void
    {
        if (strlen($this->search) < 2) {
            $this->searchResults = [];
            return;
        }
        $this->searchResults = Product::with('variants')
            ->active()
            ->where(function($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('sku', 'like', "%{$this->search}%")
                  ->orWhere('barcode', 'like', "%{$this->search}%");
            })
            ->limit(8)
            ->get()
            ->map(fn($p) => [
                'id'             => $p->id,
                'name'           => $p->name,
                'sku'            => $p->sku,
                'selling_price'  => $p->selling_price,
                'cost_price'     => $p->cost_price,
                'type'           => $p->type,
                'quantity'       => $p->quantity,
                'has_variants'   => $p->variants->count() > 0,
                'variants'       => $p->variants->map(fn($v) => [
                    'id'            => $v->id,
                    'label'         => $v->label,
                    'selling_price' => $v->selling_price ?? $p->selling_price,
                    'cost_price'    => $v->cost_price ?? $p->cost_price,
                    'quantity'      => $v->quantity,
                ])->toArray(),
            ])
            ->toArray();
    }

    public function addToCart(int $productId, ?int $variantId = null): void
    {
        $product = Product::with('variants')->findOrFail($productId);
        $variant = $variantId ? $product->variants->find($variantId) : null;

        $key = "p{$productId}" . ($variantId ? "v{$variantId}" : '');
        $price = $variant ? ($variant->selling_price ?? $product->selling_price) : $product->selling_price;
        $cost  = $variant ? ($variant->cost_price ?? $product->cost_price) : $product->cost_price;

        if (isset($this->cart[$key])) {
            $this->cart[$key]['quantity']++;
            $this->cart[$key]['total'] = $this->cart[$key]['quantity'] * $price;
        } else {
            $this->cart[$key] = [
                'product_id'   => $product->id,
                'variant_id'   => $variantId,
                'name'         => $product->name . ($variant ? ' - ' . $variant->label : ''),
                'unit_price'   => $price,
                'cost_price'   => $cost,
                'quantity'     => 1,
                'total'        => $price,
                'imei'         => null,
            ];
        }

        $this->search = '';
        $this->searchResults = [];
    }

    public function updateQty(string $key, int $qty): void
    {
        if ($qty <= 0) {
            unset($this->cart[$key]);
            return;
        }
        $this->cart[$key]['quantity'] = $qty;
        $this->cart[$key]['total']    = $qty * $this->cart[$key]['unit_price'];
    }

    public function removeFromCart(string $key): void
    {
        unset($this->cart[$key]);
    }

    public function getSubtotalProperty(): float
    {
        return collect($this->cart)->sum('total');
    }

    public function getDiscountAmountProperty(): float
    {
        if (!$this->discount_type || !$this->discount_value) return 0;
        return $this->discount_type === 'percentage'
            ? round($this->subtotal * ($this->discount_value / 100), 2)
            : min((float)$this->discount_value, $this->subtotal);
    }

    public function getTotalProperty(): float
    {
        return $this->subtotal - $this->discountAmount;
    }

    public function getChangeProperty(): float
    {
        return max(0, (float)$this->amount_paid - $this->total);
    }

    public function openPayment(): void
    {
        if (empty($this->cart)) return;
        $this->amount_paid = number_format($this->total, 2, '.', '');
        $this->showPayment = true;
    }

    public function completeSale(): void
    {
        $this->validate([
            'payment_method' => 'required|in:cash,mpesa,card',
            'amount_paid'    => 'required|numeric|min:' . $this->total,
        ]);

        $sale = app(SaleService::class)->createSale([
            'customer_name'   => $this->customer_name ?: null,
            'customer_phone'  => $this->customer_phone ?: null,
            'discount_type'   => $this->discount_type ?: null,
            'discount_value'  => $this->discount_value ?: 0,
            'payment_method'  => $this->payment_method,
            'mpesa_reference' => $this->mpesa_reference ?: null,
            'amount_paid'     => $this->amount_paid,
            'notes'           => $this->notes ?: null,
        ], array_values($this->cart));

        $this->lastSaleId = $sale->id;
        $this->cart = [];
        $this->showPayment = false;
        $this->showReceipt = true;
        $this->reset(['customer_name','customer_phone','amount_paid','mpesa_reference','discount_type','discount_value','notes']);
    }

    public function newSale(): void
    {
        $this->reset(['cart','search','searchResults','showReceipt','lastSaleId','payment_method']);
        $this->payment_method = 'cash';
    }

    public function render()
    {
        $lastSale = $this->lastSaleId ? \App\Models\Sale::with('items')->find($this->lastSaleId) : null;
        return view('livewire.pos.pos-terminal', [
            'lastSale' => $lastSale,
        ]);
    }
};
?>
<div></div>
