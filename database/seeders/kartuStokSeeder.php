<?php

namespace Database\Seeders;

use App\Models\KartuStok;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class kartuStokSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        KartuStok::insert([
            [
                'tanggal' => '2021-10-01',
                'masuk' => 10,
                'keluar' => 0,
                'masuk_rp' => 10000,
            ],
            [
                'tanggal' => '2021-10-03',
                'masuk' => 45,
                'keluar' => 0,
                'masuk_rp' => 36000,
            ],
            [
                'tanggal' => '2021-10-05',
                'masuk' => 40,
                'keluar' => 0,
                'masuk_rp' => 35000,
            ],
            [
                'tanggal' => '2021-10-02',
                'masuk' => 0,
                'keluar' => 5,
                'masuk_rp' => 0,
            ],
            [
                'tanggal' => '2021-10-04',
                'masuk' => 0,
                'keluar' => 40,
                'masuk_rp' => 0,
            ],
            [
                'tanggal' => '2021-10-06',
                'masuk' => 0,
                'keluar' => 35,
                'masuk_rp' => 0,
            ],
        ]);
    }
}
