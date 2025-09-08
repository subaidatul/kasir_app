<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UnitUsahaSeeder extends Seeder
{
    public function run()
    {
        DB::table('unit_usaha')->insert([
            ['nama_unit' => 'Caffe / Wifi / Parkir'],
            ['nama_unit' => 'Seluncuran'],
            ['nama_unit' => 'ATV'],
            ['nama_unit' => 'Sewa Tempat'],
        ]);
    }
}