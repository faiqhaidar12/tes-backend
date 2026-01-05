<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OjolController extends Controller
{
    public function hitungOjol(Request $request)
    {
        $request->validate([
            'harga_sebelum_markup' => 'required|numeric|min:0',
            'markup_persen' => 'required|numeric|min:0',
            'share_persen' => 'required|numeric|min:0|max:100',
        ]);

        $hargaAwal   = $request->harga_sebelum_markup;
        $markup      = $request->markup_persen;
        $sharePersen = $request->share_persen;

        $hargaMarkup = $hargaAwal * (1 + ($markup / 100));

        $shareOjol = $hargaMarkup * ($sharePersen / 100);

        $netResto = $hargaMarkup - $shareOjol;

        return response()->json([
            'net_untuk_resto' => round($netResto),
            'share_untuk_ojol' => round($shareOjol),
        ]);
    }
}
