<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PajakController extends Controller
{
    public function hitung(Request $request)
    {
        $request->validate([
            'total' => 'required|numeric|min:0',
            'persen_pajak' => 'required|numeric|min:0',
        ]);

        $total = $request->total;
        $persenPajak = $request->persen_pajak;

        $netSales = $total / (1 + ($persenPajak / 100));
        $pajakRp  = $total - $netSales;

        return response()->json([
            'net_sales' => round($netSales),
            'pajak_rp' => round($pajakRp),
        ]);
    }
}
