<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Layanan;

class LayananController extends Controller
{
    /**
     * GET /api/layanan
     */
    public function index()
    {
        try {
            $layanan = Layanan::all();
            return response()->json([
                'success' => true,
                'data' => $layanan
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data layanan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * POST /api/layanan
     */
    public function store(Request $request)
    {
        try {
            // Validasi input
            $validated = $request->validate([
                'nama_layanan'    => 'required|string|max:255',
                'deskripsi'       => 'nullable|string',
                'jam_operasional' => 'nullable|string|max:50',
                'kontak'          => 'nullable|string|max:50',
            ]);

            // Simpan data ke database
            $layanan = Layanan::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Layanan berhasil ditambahkan',
                'data'    => $layanan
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
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/layanan/{id}
     */
    public function show($id)
    {
        try {
            $layanan = Layanan::findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $layanan
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data layanan tidak ditemukan',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * PUT /api/layanan/{id}
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'nama_layanan'    => 'sometimes|required|string|max:255',
                'deskripsi'       => 'nullable|string',
                'jam_operasional' => 'nullable|string|max:50',
                'kontak'          => 'nullable|string|max:50',
            ]);

            $layanan = Layanan::findOrFail($id);
            $layanan->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Layanan berhasil diperbarui',
                'data' => $layanan
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui data',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * DELETE /api/layanan/{id}
     */
    public function destroy($id)
    {
        try {
            $layanan = Layanan::findOrFail($id);
            $layanan->delete();

            return response()->json([
                'success' => true,
                'message' => 'Layanan berhasil dihapus'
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
