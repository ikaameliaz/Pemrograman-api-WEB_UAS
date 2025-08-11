<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProdiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('prodi')->insert([
            [
                'kode_prodi' => 'T236',
                'nama_prodi' => 'Teknik Informatika',
                'jenjang' => 'S1',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'kode_prodi' => 'V475',
                'nama_prodi' => 'Manajemen informatika',
                'jenjang' => 'D4',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ]);
    
    }
}
