<?php

namespace App\Http\Controllers;

use App\Models\KartuStok;
use Illuminate\Http\Request;

class KartuStokController extends Controller
{
    public function mutasiStok()
    {
        $rows = KartuStok::orderBy('tanggal')->get();

        $saldoQty = 0;
        $saldoRp  = 0;

        foreach ($rows as $row) {

            if ($row->masuk > 0) {
                $saldoQty += $row->masuk;
                $saldoRp  += $row->masuk_rp;
            }

            if ($row->keluar > 0 && $saldoQty > 0) {
                $hargaRata = $saldoRp / $saldoQty;
                $row->keluar_rp = round($hargaRata * $row->keluar);

                $saldoQty -= $row->keluar;
                $saldoRp  -= $row->keluar_rp;
            }

            $row->saldo_qty = $saldoQty;
            $row->saldo_rp  = $saldoRp;

            $row->save();
        }

        return response()->json($rows);
    }
}
