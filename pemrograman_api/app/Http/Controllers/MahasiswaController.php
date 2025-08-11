<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * @OA\Info(
 *     title="API Mahasiswa",
 *     version="1.0",
 *     description="Dokumentasi API untuk data mahasiswa"
 * )
 *
 * @OA\Tag(
 *     name="Mahasiswa",
 *     description="Operasi CRUD data mahasiswa"
 * )
 *
 * @OA\Schema(
 *     schema="Mahasiswa",
 *     type="object",
 *     required={"nim", "nama", "jenis_kelamin", "alamat", "tanggal_lahir", "program_studi", "angkatan", "email", "status", "agama", "hobi"},
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="nim", type="string", example="22010001"),
 *     @OA\Property(property="nama", type="string", example="Rina"),
 *     @OA\Property(property="jenis_kelamin", type="string", example="P"),
 *     @OA\Property(property="alamat", type="string", example="Jl. Merdeka"),
 *     @OA\Property(property="tanggal_lahir", type="string", example="2002-04-10"),
 *     @OA\Property(property="program_studi", type="string", example="Informatika"),
 *     @OA\Property(property="angkatan", type="integer", example=2022),
 *     @OA\Property(property="email", type="string", example="rina@mail.com"),
 *     @OA\Property(property="status", type="string", example="aktif"),
 *     @OA\Property(property="agama", type="string", example="Islam"),
 *     @OA\Property(property="hobi", type="string", example="Membaca"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
class MahasiswaController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/mahasiswa",
     *     tags={"Mahasiswa"},
     *     summary="Ambil semua data mahasiswa",
     *     @OA\Response(
     *         response=200,
     *         description="Daftar mahasiswa",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Mahasiswa"))
     *     )
     * )
     */
    public function index()
    {
        return response()->json(Mahasiswa::all(), 200);
    }

    /**
     * @OA\Post(
     *     path="/api/mahasiswa",
     *     tags={"Mahasiswa"},
     *     summary="Tambah mahasiswa baru",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"nim", "nama", "jenis_kelamin", "alamat", "tanggal_lahir", "program_studi", "angkatan", "email", "status", "agama", "hobi"},
     *             @OA\Property(property="nim", type="string"),
     *             @OA\Property(property="nama", type="string"),
     *             @OA\Property(property="jenis_kelamin", type="string"),
     *             @OA\Property(property="alamat", type="string"),
     *             @OA\Property(property="tanggal_lahir", type="string"),
     *             @OA\Property(property="program_studi", type="string"),
     *             @OA\Property(property="angkatan", type="integer"),
     *             @OA\Property(property="email", type="string"),
     *             @OA\Property(property="status", type="string"),
     *             @OA\Property(property="agama", type="string"),
     *             @OA\Property(property="hobi", type="string")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Mahasiswa berhasil ditambahkan"),
     *     @OA\Response(response=422, description="Validasi gagal")
     * )
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'nim' => 'required|string',
                'nama' => 'required|string',
                'jenis_kelamin' => 'required',
                'alamat' => 'required|string',
                'tanggal_lahir' => 'required',
                'program_studi' => 'required',
                'angkatan' => 'required',
                'email' => 'required',
                'status' => 'required',
                'agama' => 'required',
                'hobi' => 'required'
            ]);

            $mahasiswa = Mahasiswa::create($validatedData);

            return response()->json([
                'message' => 'Mahasiswa berhasil ditambahkan',
                'data' => $mahasiswa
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

    /**
 * @OA\Get(
 *     path="/api/mahasiswa/id/{id}",
 *     tags={"Mahasiswa"},
 *     summary="Ambil data mahasiswa berdasarkan ID",
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Mahasiswa ditemukan",
 *         @OA\JsonContent(ref="#/components/schemas/Mahasiswa")
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Data tidak ditemukan"
 *     )
 * )
 */
public function showById($id)
{
    $mahasiswa = Mahasiswa::find($id);

    if (!$mahasiswa) {
        return response()->json(['message' => 'Data tidak ditemukan'], 404);
    }

    return response()->json($mahasiswa, 200);
}

    /**
     * @OA\Get(
     *     path="/api/mahasiswa/{nim}",
     *     tags={"Mahasiswa"},
     *     summary="Ambil data mahasiswa berdasarkan NIM",
     *     @OA\Parameter(
     *         name="nim",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(response=200, description="Data ditemukan", @OA\JsonContent(ref="#/components/schemas/Mahasiswa")),
     *     @OA\Response(response=404, description="Data tidak ditemukan")
     * )
     */
    public function show($nim)
    {
        $mahasiswa = Mahasiswa::where('nim', $nim)->first();
    
        if (!$mahasiswa) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
    
        return response()->json($mahasiswa, 200);
    }

    /**
     * @OA\Put(
     *     path="/api/mahasiswa/{id}",
     *     tags={"Mahasiswa"},
     *     summary="Update data mahasiswa",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="nama", type="string"),
     *             @OA\Property(property="nim", type="string"),
     *             @OA\Property(property="email", type="string"),
     *             @OA\Property(property="status", type="string")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Berhasil diperbarui"),
     *     @OA\Response(response=404, description="Data tidak ditemukan"),
     *     @OA\Response(response=422, description="Validasi gagal")
     * )
     */
    public function update(Request $request, $id)
    {
        try {
            $mahasiswa = Mahasiswa::findOrFail($id);

            $validatedData = $request->validate([
                'nim' => 'sometimes|string|unique:mahasiswa,nim,' . $id,
                'nama' => 'sometimes|string',
                'jenis_kelamin' => 'sometimes|in:L,P',
                'alamat' => 'sometimes|string',
                'tanggal_lahir' => 'sometimes|date',
                'program_studi' => 'sometimes|string',
                'email' => 'sometimes|email|unique:mahasiswa,email,' . $id,
                'status' => 'sometimes|string|in:aktif,cuti,lulus',
                'agama' => 'sometimes|string'
            ]);

            $mahasiswa->update($validatedData);

            return response()->json([
                'message' => 'Data berhasil diperbarui',
                'data' => $mahasiswa
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * @OA\Delete(
     *     path="/api/mahasiswa/{nim}",
     *     tags={"Mahasiswa"},
     *     summary="Hapus data mahasiswa berdasarkan NIM",
     *     @OA\Parameter(
     *         name="nim",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(response=200, description="Data berhasil dihapus"),
     *     @OA\Response(response=404, description="Data tidak ditemukan")
     * )
     */
    public function destroy($nim)
    {
        try {
            $mahasiswa = Mahasiswa::where('nim', $nim)->firstOrFail();
            $mahasiswa->delete();
            return response()->json(['message' => 'Data berhasil dihapus'], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
    }
}

