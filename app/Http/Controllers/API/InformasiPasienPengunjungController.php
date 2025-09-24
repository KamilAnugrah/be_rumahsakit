<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\InformasiPasienPengunjung;

class InformasiPasienPengunjungController extends Controller
{
    public function index()
    {
        try {
            $data = InformasiPasienPengunjung::all();
            return response()->json(['success' => true, 'data' => $data]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'kategori'  => 'required|string|max:255',
                'judul'     => 'required|string|max:255',
                'deskripsi' => 'required|string',
            ]);

            $data = InformasiPasienPengunjung::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Informasi berhasil ditambahkan',
                'data' => $data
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

    public function show($id)
    {
        try {
            $data = InformasiPasienPengunjung::findOrFail($id);
            return response()->json(['success' => true, 'data' => $data]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'kategori'  => 'nullable|string|max:255',
                'judul'     => 'nullable|string|max:255',
                'deskripsi' => 'nullable|string',
            ]);

            $data = InformasiPasienPengunjung::findOrFail($id);
            $data->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Informasi berhasil diperbarui',
                'data' => $data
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

    public function destroy($id)
    {
        try {
            $data = InformasiPasienPengunjung::findOrFail($id);
            $data->delete();

            return response()->json([
                'success' => true,
                'message' => 'Informasi berhasil dihapus'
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
