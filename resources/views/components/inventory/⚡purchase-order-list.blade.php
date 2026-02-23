<?php

use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Str;

new class extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = '';
    public bool $showModal = false;
    public bool $showViewModal = false;
    public ?int $viewingId = null;

    // PO form fields
    public ?int $supplier_id = null;
    public string $expected_date = '';
    public string $notes = '';
    public array $poItems = [];

    public function updatingSearch(): void { $this->resetPage(); }

    public function openCreate(): void
    {
        $this->reset(['supplier_id','expected_date','notes','poItems']);
        $this->poItems = [['product_id' => '', 'quantity' => 1, 'unit_cost' => '']];
        $this->showModal = true;
    }

    public function addItem(): void
    {
        $this->poItems[] = ['product_id' => '', 'quantity' => 1, 'unit_cost' => ''];
    }

    public function removeItem(int $i): void
    {
        array_splice($this->poItems, $i, 1);
    }

    public function savePO(): void
    {
        $this->validate([
            'supplier_id'       => 'required|exists:suppliers,id',
            'poItems'           => 'required|array|min:1',
            'poItems.*.product_id' => 'required|exists:products,id',
            'poItems.*.quantity'   => 'required|integer|min:1',
            'poItems.*.unit_cost'  => 'required|numeric|min:0',
        ]);

        $total = collect($this->poItems)->sum(fn($i) => $i['quantity'] * $i['unit_cost']);

        $po = PurchaseOrder::create([
            'reference'   => 'PO-' . strtoupper(Str::random(8)),
            'supplier_id' => $this->supplier_id,
            'user_id'     => auth()->id(),
            'status'      => 'pending',
            'total'       => $total,
            'expected_date' => $this->expected_date ?: null,
            'notes'       => $this->notes ?: null,
        ]);

        foreach ($this->poItems as $item) {
            $product = Product::find($item['product_id']);
            $po->items()->create([
                'product_id'   => $item['product_id'],
                'product_name' => $product?->name,
                'quantity'     => $item['quantity'],
                'unit_cost'    => $item['unit_cost'],
                'total'        => $item['quantity'] * $item['unit_cost'],
            ]);
        }

        $this->showModal = false;
        session()->flash('success', "Purchase order {$po->reference} created.");
    }

    public function receive(int $poId): void
    {
        $po = PurchaseOrder::with('items.product')->findOrFail($poId);
        if ($po->status !== 'pending') return;

        foreach ($po->items as $item) {
            if ($item->product && $item->product->type === 'physical') {
                app(\App\Services\InventoryService::class)->stockIn(
                    $item->product, $item->quantity, 'Purchase Order', $po->reference
                );
            }
        }
        $po->update(['status' => 'received', 'received_at' => now()]);
        session()->flash('success', "Purchase order {$po->reference} marked as received.");
    }

    public function viewPO(int $id): void
    {
        $this->viewingId = $id;
        $this->showViewModal = true;
    }

    public function render()
    {
        $pos = PurchaseOrder::with('supplier')
            ->when($this->search, fn($q) => $q->where('reference', 'like', "%{$this->search}%"))
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->latest()->paginate(15);

        $suppliers = Supplier::active()->orderBy('name')->get();
        $products  = Product::active()->orderBy('name')->get();
        $viewing   = $this->viewingId ? PurchaseOrder::with('items.product','supplier')->find($this->viewingId) : null;
        return view('livewire.inventory.purchase-order-list', compact('pos', 'suppliers', 'products', 'viewing'));
    }
};
?>
<div></div>
