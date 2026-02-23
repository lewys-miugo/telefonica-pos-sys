<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    public function stockIn(Product $product, int $quantity, string $reason = 'Stock in', ?string $reference = null, ?ProductVariant $variant = null): StockMovement
    {
        return DB::transaction(function () use ($product, $quantity, $reason, $reference, $variant) {
            if ($variant) {
                $before = $variant->quantity;
                $variant->increment('quantity', $quantity);
                $after = $before + $quantity;
            } else {
                $before = $product->quantity;
                $product->increment('quantity', $quantity);
                $after = $before + $quantity;
            }

            return StockMovement::create([
                'product_id'         => $product->id,
                'product_variant_id' => $variant?->id,
                'user_id'            => Auth::id(),
                'type'               => 'in',
                'quantity'           => $quantity,
                'quantity_before'    => $before,
                'quantity_after'     => $after,
                'reference'          => $reference,
                'reason'             => $reason,
            ]);
        });
    }

    public function stockOut(Product $product, int $quantity, string $reason = 'Stock out', ?string $reference = null, ?ProductVariant $variant = null): StockMovement
    {
        return DB::transaction(function () use ($product, $quantity, $reason, $reference, $variant) {
            if ($variant) {
                $before = $variant->quantity;
                $variant->decrement('quantity', $quantity);
                $after = $before - $quantity;
            } else {
                $before = $product->quantity;
                $product->decrement('quantity', $quantity);
                $after = $before - $quantity;
            }

            return StockMovement::create([
                'product_id'         => $product->id,
                'product_variant_id' => $variant?->id,
                'user_id'            => Auth::id(),
                'type'               => 'out',
                'quantity'           => $quantity,
                'quantity_before'    => $before,
                'quantity_after'     => $after,
                'reference'          => $reference,
                'reason'             => $reason,
            ]);
        });
    }

    public function adjustment(Product $product, int $newQuantity, string $reason = 'Adjustment', ?ProductVariant $variant = null): StockMovement
    {
        return DB::transaction(function () use ($product, $newQuantity, $reason, $variant) {
            if ($variant) {
                $before = $variant->quantity;
                $variant->update(['quantity' => $newQuantity]);
            } else {
                $before = $product->quantity;
                $product->update(['quantity' => $newQuantity]);
            }

            return StockMovement::create([
                'product_id'         => $product->id,
                'product_variant_id' => $variant?->id,
                'user_id'            => Auth::id(),
                'type'               => 'adjustment',
                'quantity'           => abs($newQuantity - $before),
                'quantity_before'    => $before,
                'quantity_after'     => $newQuantity,
                'reason'             => $reason,
            ]);
        });
    }
}

