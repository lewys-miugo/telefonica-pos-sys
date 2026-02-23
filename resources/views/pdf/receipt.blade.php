<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Courier New', monospace; font-size: 11px; color: #111; width: 280px; padding: 10px; }
    .center { text-align: center; }
    .bold { font-weight: bold; }
    .divider { border-top: 1px dashed #999; margin: 6px 0; }
    .row { display: flex; justify-content: space-between; margin: 2px 0; }
    .total-row { font-size: 13px; font-weight: bold; }
    h2 { font-size: 16px; margin-bottom: 2px; }
    .tag { font-size: 9px; color: #555; }
</style>
</head>
<body>
<div class="center">
    <h2>TELEFONICA</h2>
    <p class="tag">Electronics & Mobile Accessories</p>
    <p class="tag">Tel: +254 700 000 000</p>
</div>
<div class="divider"></div>
<div class="row">
    <span>Ref:</span>
    <span class="bold">{{ $sale->reference }}</span>
</div>
<div class="row">
    <span>Date:</span>
    <span>{{ $sale->created_at->format('d/m/Y H:i') }}</span>
</div>
@if($sale->customer_name)
<div class="row">
    <span>Customer:</span>
    <span>{{ $sale->customer_name }}</span>
</div>
@endif
@if($sale->customer_phone)
<div class="row">
    <span>Phone:</span>
    <span>{{ $sale->customer_phone }}</span>
</div>
@endif
<div class="row">
    <span>Cashier:</span>
    <span>{{ $sale->user?->name ?? 'System' }}</span>
</div>
<div class="divider"></div>

@foreach($sale->items as $item)
<div style="margin: 3px 0;">
    <div>{{ $item->product_name }}</div>
    <div class="row">
        <span>  {{ $item->quantity }} x KES {{ number_format($item->unit_price, 2) }}</span>
        <span class="bold">KES {{ number_format($item->total, 2) }}</span>
    </div>
</div>
@endforeach

<div class="divider"></div>
<div class="row">
    <span>Subtotal:</span>
    <span>KES {{ number_format($sale->subtotal, 2) }}</span>
</div>
@if($sale->discount_amount > 0)
<div class="row">
    <span>Discount:</span>
    <span>- KES {{ number_format($sale->discount_amount, 2) }}</span>
</div>
@endif
<div class="divider"></div>
<div class="row total-row">
    <span>TOTAL:</span>
    <span>KES {{ number_format($sale->total, 2) }}</span>
</div>
<div class="row">
    <span>{{ ucfirst($sale->payment_method) }}:</span>
    <span>KES {{ number_format($sale->amount_paid, 2) }}</span>
</div>
@if($sale->change_amount > 0)
<div class="row">
    <span>Change:</span>
    <span>KES {{ number_format($sale->change_amount, 2) }}</span>
</div>
@endif
@if($sale->mpesa_reference)
<div class="row">
    <span>M-Pesa Ref:</span>
    <span>{{ $sale->mpesa_reference }}</span>
</div>
@endif
<div class="divider"></div>
<div class="center" style="margin-top: 6px;">
    <p>Thank you for shopping with us!</p>
    <p class="tag">Goods once sold are not returnable</p>
    <p class="tag">unless proven defective</p>
</div>
</body>
</html>

