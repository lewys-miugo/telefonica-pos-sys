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
        $report = app(ReportService::class)->airtimeCommissions(
            Carbon::parse($this->dateFrom), Carbon::parse($this->dateTo)
        );
        return view('livewire.reports.airtime-commissions', compact('report'));
    }
};
?>
<div></div>
