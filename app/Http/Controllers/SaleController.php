<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class SaleController extends Controller
{
    public function receipt(Sale $sale): Response
    {
        $sale->load('items', 'user');
        $pdf = Pdf::loadView('pdf.receipt', compact('sale'))
            ->setPaper([0, 0, 226.77, 700], 'portrait'); // 80mm receipt paper
        return $pdf->stream("receipt-{$sale->reference}.pdf");
    }
}
