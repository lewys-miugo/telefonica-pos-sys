<?php

use App\Services\ReportService;
use Illuminate\Support\Carbon;
use Livewire\Component;

new class extends Component
{
    public string $date = '';

    public function mount(): void
    {
        $this->date = today()->toDateString();
    }

    public function render()
    {
        $report = app(ReportService::class)->dailySales(Carbon::parse($this->date));
        return view('livewire.reports.daily-sales', compact('report'));
    }
};
?>
<div></div>
