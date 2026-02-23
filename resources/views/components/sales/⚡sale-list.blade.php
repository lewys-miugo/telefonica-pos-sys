<?php

use App\Models\Sale;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public string $search = '';
    public string $dateFrom = '';
    public string $dateTo = '';
    public string $paymentMethod = '';

    public function updatingSearch(): void { $this->resetPage(); }

    public function render()
    {
        $sales = Sale::with('user')
            ->when($this->search, fn($q) => $q->where('reference', 'like', "%{$this->search}%")
                ->orWhere('customer_name', 'like', "%{$this->search}%"))
            ->when($this->dateFrom, fn($q) => $q->whereDate('created_at', '>=', $this->dateFrom))
            ->when($this->dateTo, fn($q) => $q->whereDate('created_at', '<=', $this->dateTo))
            ->when($this->paymentMethod, fn($q) => $q->where('payment_method', $this->paymentMethod))
            ->latest()
            ->paginate(20);

        return view('livewire.sales.sale-list', compact('sales'));
    }
};
?>
<div></div>
