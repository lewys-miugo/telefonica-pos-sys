<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Refund;
use App\Models\RefundItem;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SaleService
{
    public function __construct(protected InventoryService $inventoryService) {}

    public function createSale(array $data, array $cartItems): Sale
    {
        return DB::transaction(function () use ($data, $cartItems) {
            $subtotal = collect($cartItems)->sum('total');
            $discountAmount = $this->calculateDiscount($subtotal, $data['discount_type'] ?? null, $data['discount_value'] ?? 0);
            $total = $subtotal - $discountAmount;

            $sale = Sale::create([
                'reference'       => 'SALE-' . strtoupper(Str::random(8)),
                'user_id'         => Auth::id(),
                'customer_name'   => $data['customer_name'] ?? null,
                'customer_phone'  => $data['customer_phone'] ?? null,
                'subtotal'        => $subtotal,
                'discount_type'   => $data['discount_type'] ?? null,
                'discount_value'  => $data['discount_value'] ?? 0,
                'discount_amount' => $discountAmount,
                'total'           => $total,
                'amount_paid'     => $data['amount_paid'],
                'change_amount'   => max(0, $data['amount_paid'] - $total),
                'payment_method'  => $data['payment_method'],
                'mpesa_reference' => $data['mpesa_reference'] ?? null,
                'status'          => 'completed',
                'notes'           => $data['notes'] ?? null,
            ]);

            foreach ($cartItems as $item) {
                $product = Product::findOrFail($item['product_id']);
                $variant = isset($item['variant_id']) ? $product->variants()->findOrFail($item['variant_id']) : null;

                SaleItem::create([
                    'sale_id'            => $sale->id,
                    'product_id'         => $product->id,
                    'product_variant_id' => $variant?->id,
                    'product_name'       => $product->name,
                    'variant_label'      => $variant?->label,
                    'unit_price'         => $item['unit_price'],
                    'cost_price'         => $variant?->cost_price ?? $product->cost_price,
                    'quantity'           => $item['quantity'],
                    'total'              => $item['total'],
                    'imei'               => $item['imei'] ?? null,
                ]);

                if ($product->type === 'physical') {
                    $this->inventoryService->stockOut($product, $item['quantity'], 'Sale', $sale->reference, $variant);
                }
            }

            return $sale->load('items');
        });
    }

    public function processRefund(Sale $sale, array $items, string $reason): Refund
    {
        return DB::transaction(function () use ($sale, $items, $reason) {
            $total = collect($items)->sum('amount');

            $refund = Refund::create([
                'sale_id' => $sale->id,
                'user_id' => Auth::id(),
                'amount'  => $total,
                'reason'  => $reason,
                'status'  => 'approved',
            ]);

            foreach ($items as $item) {
                $saleItem = SaleItem::findOrFail($item['sale_item_id']);
                RefundItem::create([
                    'refund_id'    => $refund->id,
                    'sale_item_id' => $saleItem->id,
                    'quantity'     => $item['quantity'],
                    'amount'       => $item['amount'],
                    'restock'      => $item['restock'] ?? true,
                ]);

                if ($item['restock'] ?? true) {
                    $product = $saleItem->product;
                    $variant = $saleItem->variant;
                    if ($product->type === 'physical') {
                        $this->inventoryService->stockIn($product, $item['quantity'], 'Refund', $refund->id, $variant);
                    }
                }
            }

            $sale->update(['status' => 'refunded']);
            return $refund->load('items');
        });
    }

    private function calculateDiscount(float $subtotal, ?string $type, float $value): float
    {
        if (!$type || $value <= 0) return 0;
        return $type === 'percentage'
            ? round($subtotal * ($value / 100), 2)
            : min($value, $subtotal);
    }
}

