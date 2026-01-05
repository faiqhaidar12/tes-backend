<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KartuStok extends Model
{
    protected $table = 'kartu_stok';

    protected $fillable = [
        'tanggal',
        'masuk',
        'keluar',
        'masuk_rp',
        'keluar_rp',
        'saldo_qty',
        'saldo_rp',
    ];
}
