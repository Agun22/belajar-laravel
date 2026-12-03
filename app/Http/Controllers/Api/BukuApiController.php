<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BukuApiController extends Controller
{
    // 1. GET /api/buku?q=...&sort=... -> koleksi buku (dengan pencarian & pengurutan aman)
    public function index(Request $request)
    {
        // AUDIT KEAMANAN (Pertemuan 19): validasi di server. Kata kunci wajib teks biasa
        // (bukan array) dan maksimal 50 karakter, sehingga input aneh ditolak 422, bukan error 500.
        $validator = Validator::make($request->query(), [
            'q'    => 'nullable|string|max:50',
            'sort' => 'nullable|string|max:30',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Parameter pencarian tidak valid!',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Nama kolom tidak bisa diikat dengan parameter binding, jadi wajib whitelist
        $kolomDiizinkan = ['kode_buku', 'judul_buku', 'penulis', 'stok'];
        $sortInput = $request->query('sort', 'id');
        $sort = in_array($sortInput, $kolomDiizinkan, true) ? $sortInput : 'id';

        // Pencarian memakai Eloquent where() -> PDO Prepared Statement (Parameter Binding)
        $keyword = $request->query('q');
        $query = Buku::query();

        if (!empty($keyword)) {
            $query->where(function ($sub) use ($keyword) {
                $sub->where('kode_buku', 'like', '%' . $keyword . '%')
                    ->orWhere('judul_buku', 'like', '%' . $keyword . '%')
                    ->orWhere('penulis', 'like', '%' . $keyword . '%');
            });
        }

        $bukus = $query->orderBy($sort, 'asc')->get();

        return response()->json([
            'status'      => true,
            'pesan'       => 'Daftar koleksi buku berhasil diambil',
            'jumlah_data' => $bukus->count(),
            'data'        => $bukus,
        ], 200);
    }

    // 2. POST /api/buku -> tambah buku baru
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_buku'  => 'required|string|max:20|unique:bukus,kode_buku',
            'judul_buku' => 'required|string|max:150',
            'penulis'    => 'required|string|max:100',
            'stok'       => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Validasi gagal! Periksa kembali data buku yang dikirim.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $buku = Buku::create($request->only(['kode_buku', 'judul_buku', 'penulis', 'stok']));

        return response()->json([
            'status' => true,
            'pesan'  => 'Buku baru berhasil ditambahkan ke katalog (201 Created)!',
            'data'   => $buku,
        ], 201);
    }

    // 3. GET /api/buku/{id} -> detail 1 buku
    public function show(string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Buku dengan ID tersebut tidak ditemukan!',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'pesan'  => 'Detail buku ditemukan',
            'data'   => $buku,
        ], 200);
    }

    // 4. PUT/PATCH /api/buku/{id} -> perbarui buku
    public function update(Request $request, string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Buku dengan ID tersebut tidak ditemukan!',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'kode_buku'  => 'required|string|max:20|unique:bukus,kode_buku,' . $buku->id,
            'judul_buku' => 'required|string|max:150',
            'penulis'    => 'required|string|max:100',
            'stok'       => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Validasi gagal saat memperbarui data buku!',
                'errors' => $validator->errors(),
            ], 422);
        }

        $buku->update($request->only(['kode_buku', 'judul_buku', 'penulis', 'stok']));

        return response()->json([
            'status' => true,
            'pesan'  => 'Data buku berhasil diperbarui!',
            'data'   => $buku,
        ], 200);
    }

    // 5. DELETE /api/buku/{id} -> hapus buku
    public function destroy(string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Buku dengan ID tersebut tidak ditemukan!',
            ], 404);
        }

        $judul = $buku->judul_buku;
        $buku->delete();

        return response()->json([
            'status' => true,
            'pesan'  => "Buku \"{$judul}\" berhasil dihapus dari katalog!",
        ], 200);
    }
}
