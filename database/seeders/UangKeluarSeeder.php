<?php

namespace Database\Seeders;

use App\Models\UangKeluar;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UangKeluarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        UangKeluar::insert([
            ['tanggal' => '2021-10-02', 'nominal' => 100000],
            ['tanggal' => '2021-10-04', 'nominal' => 150000],
            ['tanggal' => '2021-10-06', 'nominal' => 50000],
        ]);
    }
}
