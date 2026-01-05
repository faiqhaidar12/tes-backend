<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DiskonController extends Controller
{
    public function hitungDsikon(Request $request)
    {
        $request->validate([
            'total_sebelum_diskon' => 'required|numeric|min:0',
            'discounts' => 'required|array|min:1',
            'discounts.*.diskon' => 'required|numeric|min:0|max:100',
        ]);

        $totalAwal = $request->total_sebelum_diskon;
        $total = $totalAwal;

        foreach ($request->discounts as $d) {
            $total -= $total * ($d['diskon'] / 100);
        }

        return response()->json([
            'total_diskon' => round($totalAwal - $total),
            'total_harga_setelah_diskon' => round($total),
        ]);
    }
}
