<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Faker\Factory as Faker;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Insert data manual
        DB::table('mahasiswa')->insert([
            'nim' => '23091397190',
            'nama' => 'Ika Amelia',
            'jenis_kelamin' => 'P',
            'alamat' => 'Jl. Jetis Kulon 1, Wonokromo, Surabaya',
            'tanggal_lahir' => '2002-05-30',
            'program_studi' => 'Manajemen Informatika',
            'angkatan' => '2023',
            'email' => 'ika.23190@mhs.unesa.ac.id',
            'status' => 'Aktif',
            'agama' => 'Islam',
            'hobi' => 'Mendengarkan musik',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        // Buat data dummy menggunakan Faker
        $faker = Faker::create();

        foreach (range(1, 20) as $index) {
            DB::table('mahasiswa')->insert([
                'nim' => $faker->unique()->numerify('23000####'),
                'nama' => $faker->name,
                'jenis_kelamin' => $faker->randomElement(['L', 'P']),
                'alamat' => $faker->address,
                'tanggal_lahir' => $faker->date,
                'program_studi' => 'Informatika',
                'angkatan' => $faker->year,
                'email' => $faker->unique()->safeEmail,
                'status' => $faker->randomElement(['Aktif', 'Cuti', 'Lulus', 'Drop Out']),
                'agama' => $faker->randomElement(['Islam', 'Kristen Protestan', 'Katolik', 'Hindu', 'Buddha', 'Konghucu']),
                'hobi' => $faker->word,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        }
    }
}
