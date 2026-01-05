<?php

namespace App\Http\Controllers;

use App\Models\UangKeluar;
use App\Models\UangMasuk;
use Illuminate\Support\Facades\DB;

class KasController extends Controller
{
    public function mutasiKas()
    {
        $saldoAwal = 100000;

        $masuk = UangMasuk::select('tanggal', 'nominal')
            ->get()
            ->map(fn($m) => [
                'tanggal' => $m->tanggal,
                'masuk'   => $m->nominal,
                'keluar'  => 0
            ]);

        $keluar = UangKeluar::select('tanggal', 'nominal')
            ->get()
            ->map(fn($k) => [
                'tanggal' => $k->tanggal,
                'masuk'   => 0,
                'keluar'  => $k->nominal
            ]);

        $mutasi = $masuk->merge($keluar)
            ->sortBy('tanggal')
            ->values();

        $saldo = $saldoAwal;

        $result = $mutasi->map(function ($row) use (&$saldo) {
            $saldo += $row['masuk'] - $row['keluar'];
            $row['saldo'] = $saldo;
            return $row;
        });

        return response()->json($result);
    }

    public function mutasiKasDB()
    {
        $data = DB::select("CALL laporan_mutasi_kas()");
        return response()->json($data);
    }
}
