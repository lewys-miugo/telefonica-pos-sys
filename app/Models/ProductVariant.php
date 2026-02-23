<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id', 'color', 'storage_size', 'sku', 'imei',
        'cost_price', 'selling_price', 'quantity', 'is_active',
    ];

    protected $casts = [
        'cost_price'    => 'decimal:2',
        'selling_price' => 'decimal:2',
        'is_active'     => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function getLabelAttribute(): string
    {
        return implode(' / ', array_filter([$this->color, $this->storage_size]));
    }

    public function getEffectivePriceAttribute(): float
    {
        return $this->selling_price ?? $this->product->selling_price;
    }

    public function getEffectiveCostAttribute(): float
    {
        return $this->cost_price ?? $this->product->cost_price;
    }
}

