<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BeritaArtikel;

class BeritaArtikelController extends Controller
{
    /**
     * GET /api/berita-artikel
     */
    public function index()
    {
        try {
            $berita = BeritaArtikel::latest()->get();
            return response()->json([
                'success' => true,
                'data' => $berita
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data berita',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * POST /api/berita-artikel
     */
    public function store(Request $request)
    {
        try {
            // Validasi input
            $validated = $request->validate([
                'judul' => 'required|string|max:255',
                'isi' => 'required|string',
                'kategori' => 'required|string|max:100',
                'tanggal' => 'required|date',
                'deskripsi' => 'nullable|string',
                'gambar' => 'nullable|string' // nanti bisa diubah untuk upload file
            ]);

            // Simpan data
            $berita = BeritaArtikel::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil ditambahkan',
                'data' => $berita
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * PUT /api/berita-artikel/{id}
     * Update data berita berdasarkan ID
     */
    public function update(Request $request, $id)
    {
        try {
            // Validasi input (nullable karena bisa update sebagian)
            $validated = $request->validate([
                'judul' => 'nullable|string|max:255',
                'isi' => 'nullable|string',
                'kategori' => 'nullable|string|max:100',
                'tanggal' => 'nullable|date',
                'deskripsi' => 'nullable|string',
                'gambar' => 'nullable|string'
            ]);

            $berita = BeritaArtikel::findOrFail($id);
            $berita->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diperbarui',
                'data' => $berita
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui data',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
