<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;

class AnggotaController extends Controller
{
    // Menampilkan daftar anggota
    public function index()
    {
        $anggota = Anggota::all(); // Mengambil semua data dari tabel anggota
        return view('anggota.index', compact('anggota'));
    }

    // Menampilkan form tambah anggota
    public function create()
    {
        return view('anggota.create');
    }

    // Menyimpan anggota baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:anggota',
            'telepon' => 'required',
        ]);
    
        Anggota::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'telepon' => $request->telepon,
        ]);
    
        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil ditambahkan');
    }
    
    
    // Menampilkan detail anggota tertentu
    public function show($id)
    {
        $anggota = Anggota::findOrFail($id);
        return view('anggota.show', compact('anggota'));
    }

    // Menampilkan form edit anggota
    public function edit($id)
    {
        $anggota = Anggota::findOrFail($id);
        return view('anggota.edit', compact('anggota'));
    }

    // Memperbarui data anggota
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:anggota,email,' . $id, // Perbaikan tabel
            'telepon' => 'required', // Ganti alamat ke telepon sesuai tabel
        ]);

        $anggota = Anggota::findOrFail($id);
        $anggota->update([
            'nama' => $request->nama,
            'email' => $request->email,
            'telepon' => $request->telepon,
        ]);

        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil diperbarui');
    }

    // Menghapus anggota
    public function destroy($id)
    {
        Anggota::findOrFail($id)->delete();
        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil dihapus');
    }
}
