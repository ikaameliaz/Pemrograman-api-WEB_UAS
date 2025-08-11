<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FilmSeeder extends Seeder

{
    public function run()
    {
        DB::table('film')->insert([
            [
                'title' => 'Suzume',
                'genre' => 'Fantasy, Adventure',
                'director' => 'Makoto Shinkai',
                'release_year' => 2023,
                'rating' => 8.3,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Jujutsu Kaisen 0',
                'genre' => 'Action, Supernatural',
                'director' => 'Sunghoo Park',
                'release_year' => 2021,
                'rating' => 8.5,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'One Piece Film: Red',
                'genre' => 'Action, Adventure',
                'director' => 'Gorō Taniguchi',
                'release_year' => 2022,
                'rating' => 8.2,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Sewu Dino',
                'genre' => 'Horror, Mystery',
                'director' => 'Kimo Stamboel',
                'release_year' => 2023,
                'rating' => 7.9,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'KKN di Desa Penari',
                'genre' => 'Horror, Thriller',
                'director' => 'Awi Suryadi',
                'release_year' => 2022,
                'rating' => 8.0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}

