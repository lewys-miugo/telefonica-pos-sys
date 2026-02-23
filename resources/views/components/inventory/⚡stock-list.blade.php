<?php

use App\Models\Product;
use App\Models\StockMovement;
use App\Services\InventoryService;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public string $typeFilter = '';
    public string $productFilter = '';
    public string $dateFrom = '';
    public string $dateTo = '';
    public bool $showStockInModal = false;

    // Stock-in form
    public int $stockInProductId = 0;
    public int $stockInQty = 1;
    public string $stockInReason = '';
    public string $stockInRef = '';

    public function updatingTypeFilter(): void { $this->resetPage(); }
    public function updatingProductFilter(): void { $this->resetPage(); }

    public function openStockIn(): void
    {
        $this->reset(['stockInProductId','stockInQty','stockInReason','stockInRef']);
        $this->stockInQty = 1;
        $this->showStockInModal = true;
    }

    public function stockIn(): void
    {
        $this->validate([
            'stockInProductId' => 'required|exists:products,id',
            'stockInQty'       => 'required|integer|min:1',
            'stockInReason'    => 'required|string|max:255',
        ]);
        $product = Product::findOrFail($this->stockInProductId);
        app(InventoryService::class)->stockIn($product, $this->stockInQty, $this->stockInReason, $this->stockInRef ?: null);
        $this->showStockInModal = false;
        session()->flash('success', "Stock updated: +{$this->stockInQty} units added.");
    }

    public function render()
    {
        $movements = StockMovement::with(['product', 'user'])
            ->when($this->typeFilter, fn($q) => $q->where('type', $this->typeFilter))
            ->when($this->productFilter, fn($q) => $q->where('product_id', $this->productFilter))
            ->when($this->dateFrom, fn($q) => $q->whereDate('created_at', '>=', $this->dateFrom))
            ->when($this->dateTo,   fn($q) => $q->whereDate('created_at', '<=', $this->dateTo))
            ->latest()->paginate(25);

        $products = Product::active()->where('type', 'physical')->orderBy('name')->get();
        return view('livewire.inventory.stock-list', compact('movements', 'products'));
    }
};
?>
<div></div>
