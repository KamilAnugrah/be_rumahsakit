<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Karir;

class KarirController extends Controller
{
    /**
     * GET /api/karir
     * Ambil semua data karir (lowongan & magang)
     */
    public function index()
    {
        try {
            $karir = Karir::all();
            return response()->json([
                'success' => true,
                'data' => $karir
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data karir',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/karir/{id}
     */
    public function show($id)
    {
        try {
            $karir = Karir::findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $karir
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data karir tidak ditemukan',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * POST /api/karir
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'judul'           => 'required|string|max:255',
                'tipe'            => 'required|in:lowongan,magang',
                'deskripsi'       => 'nullable|string',
                'lokasi'          => 'nullable|string|max:255',
                'tanggal_mulai'   => 'nullable|date',
                'tanggal_selesai' => 'nullable|date',
            ]);

            $karir = Karir::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Karir berhasil ditambahkan',
                'data' => $karir
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $e->errors()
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
     * PUT /api/karir/{id}
     */
    public function update(Request $request, $id)
    {
        try {
            $karir = Karir::findOrFail($id);

            $validated = $request->validate([
                'judul'           => 'sometimes|required|string|max:255',
                'tipe'            => 'sometimes|required|in:lowongan,magang',
                'deskripsi'       => 'nullable|string',
                'lokasi'          => 'nullable|string|max:255',
                'tanggal_mulai'   => 'nullable|date',
                'tanggal_selesai' => 'nullable|date',
            ]);

            $karir->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Karir berhasil diupdate',
                'data' => $karir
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

    /**
     * DELETE /api/karir/{id}
     */
    public function destroy($id)
    {
        try {
            $karir = Karir::findOrFail($id);
            $karir->delete();

            return response()->json([
                'success' => true,
                'message' => 'Karir berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
