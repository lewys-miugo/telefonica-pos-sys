<?php

use App\Models\Sale;
use App\Models\Refund;
use App\Services\SaleService;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showModal = false;
    public ?int $selectedSaleId = null;
    public string $saleSearch = '';
    public array $refundItems = [];
    public string $reason = '';

    public function updatingSearch(): void { $this->resetPage(); }

    public function searchSale(): void
    {
        // Sale search is done in the modal via $saleSearch
    }

    public function selectSale(int $id): void
    {
        $sale = Sale::with('items.product')->findOrFail($id);
        $this->selectedSaleId = $id;
        $this->refundItems = $sale->items->map(fn($item) => [
            'sale_item_id'  => $item->id,
            'product_name'  => $item->product_name,
            'max_quantity'  => $item->quantity,
            'quantity'      => 0,
            'unit_price'    => $item->unit_price,
            'amount'        => 0,
            'restock'       => true,
        ])->toArray();
    }

    public function updatedRefundItems(): void
    {
        foreach ($this->refundItems as $i => $item) {
            $this->refundItems[$i]['amount'] = $item['quantity'] * $item['unit_price'];
        }
    }

    public function processRefund(): void
    {
        $this->validate([
            'selectedSaleId' => 'required|exists:sales,id',
            'reason'         => 'required|string|max:500',
            'refundItems'    => 'required|array',
        ]);

        $items = collect($this->refundItems)
            ->filter(fn($i) => $i['quantity'] > 0)
            ->toArray();

        if (empty($items)) {
            $this->addError('refundItems', 'Select at least one item to refund.');
            return;
        }

        $sale = Sale::findOrFail($this->selectedSaleId);
        app(SaleService::class)->processRefund($sale, array_values($items), $this->reason);

        $this->showModal = false;
        $this->reset(['selectedSaleId', 'refundItems', 'reason', 'saleSearch']);
        session()->flash('success', 'Refund processed successfully.');
    }

    public function render()
    {
        $refunds = Refund::with(['sale', 'user'])
            ->when($this->search, fn($q) => $q->whereHas('sale', fn($s) =>
                $s->where('reference', 'like', "%{$this->search}%")
            ))
            ->latest()->paginate(15);

        $salesToRefund = Sale::with('items')
            ->completed()
            ->when($this->saleSearch, fn($q) => $q->where('reference', 'like', "%{$this->saleSearch}%")
                ->orWhere('customer_name', 'like', "%{$this->saleSearch}%"))
            ->latest()->limit(10)->get();

        $selectedSale = $this->selectedSaleId ? Sale::with('items')->find($this->selectedSaleId) : null;

        return view('livewire.refunds.refund-list', compact('refunds', 'salesToRefund', 'selectedSale'));
    }
};
?>
<div></div>
