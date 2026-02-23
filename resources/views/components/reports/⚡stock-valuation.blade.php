<?php

use App\Services\ReportService;
use Livewire\Component;

new class extends Component
{
    public function render()
    {
        $report = app(ReportService::class)->stockValuation();
        return view('livewire.reports.stock-valuation', compact('report'));
    }
};
?>
<div></div>
