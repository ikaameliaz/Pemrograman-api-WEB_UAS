<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DosenSeeder extends Seeder
{
    /**
     * Jalankan database seed.
     */
    public function run(): void
    {
        DB::table('dosen')->insert([
            'nama_dosen' => 'Faris Abdi El Hakim, S.Kom., M.Tr.Kom.',
            'nidn' => '0016089503',
            'alamat' => 'Jl. Kusuma Bangsa gg. Beringin II, Lamongan',
            'program_studi' => 'Manajemen Informatika',
            'email' => 'farishakim@unesa.ac.id',
            'tanggal_lahir' => '1995-08-16',
            'jenis_kelamin' => 'L',
            'status' => 'dosen tetap',
            'bidang_keahlian' => 'pemrograman web',
            'created_at' => Carbon::now()
        ]);
    }
}

