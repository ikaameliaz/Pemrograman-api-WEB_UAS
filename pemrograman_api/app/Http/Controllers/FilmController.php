<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Film;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class FilmController extends Controller
{
    // Menampilkan semua data film
    public function index()
    {
        return response()->json(Film::all(), 200);
    }

    // Menambahkan data film baru
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'title' => 'required|string',
                'genre' => 'required|string',
                'director' => 'required|string',
                'release_year' => 'required|integer',
                'rating' => 'required|numeric|min:0|max:10',
            ]);

            $film = Film::create($validatedData);

            return response()->json([
                'message' => 'Film berhasil ditambahkan',
                'data' => $film
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan server',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Menampilkan data film berdasarkan ID
    public function show($id)
    {
        try {
            $film = Film::findOrFail($id);
            return response()->json($film, 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Film tidak ditemukan'], 404);
        }
    }

    // Menampilkan data film berdasarkan rating tertentu
    public function showByRating($rating)
    {
        $films = Film::where('rating', '>', $rating)->get();
    
        if ($films->isEmpty()) {
            return response()->json(['message' => 'Tidak ada film dengan rating di atas ' . $rating], 404);
        }
    
        return response()->json($films, 200);
    }
    

    // Mengupdate data film berdasarkan ID
    public function update(Request $request, $id)
    {
        try {
            $film = Film::findOrFail($id);

            $validatedData = $request->validate([
                'title' => 'sometimes|string',
                'genre' => 'sometimes|string',
                'director' => 'sometimes|string',
                'release_year' => 'sometimes|integer',
                'rating' => 'sometimes|numeric|min:0|max:10',
            ]);

            $film->update($validatedData);

            return response()->json([
                'message' => 'Film berhasil diperbarui',
                'data' => $film
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Film tidak ditemukan'], 404);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        }
    }

    // Menghapus data film berdasarkan ID
    public function destroy($id)
    {
        try {
            $film = Film::findOrFail($id);
            $film->delete();
            return response()->json(['message' => 'Film berhasil dihapus'], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Film tidak ditemukan'], 404);
        }
    }
}



