<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Film; // Pastikan model Film dipanggil

class FilmViewController extends Controller
{
    public function index()
    {
        $film = Film::all(); // Ambil semua data film
        return view('index', compact('film')); // Kirim ke view
    }
}




