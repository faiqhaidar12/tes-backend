<?php

namespace Database\Seeders;

use App\Models\UangMasuk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UangMasukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        UangMasuk::insert([
            ['tanggal' => '2021-10-01', 'nominal' => 200000],
            ['tanggal' => '2021-10-03', 'nominal' => 300000],
            ['tanggal' => '2021-10-05', 'nominal' => 150000],
        ]);
    }
}
