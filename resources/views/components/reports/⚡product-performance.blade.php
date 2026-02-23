<?php

use App\Services\ReportService;
use Illuminate\Support\Carbon;
use Livewire\Component;

new class extends Component
{
    public string $dateFrom = '';
    public string $dateTo = '';

    public function mount(): void
    {
        $this->dateFrom = today()->startOfMonth()->toDateString();
        $this->dateTo   = today()->toDateString();
    }

    public function render()
    {
        $items = app(ReportService::class)->productPerformance(
            Carbon::parse($this->dateFrom), Carbon::parse($this->dateTo)
        );
        return view('livewire.reports.product-performance', compact('items'));
    }
};
?>
<div></div>
