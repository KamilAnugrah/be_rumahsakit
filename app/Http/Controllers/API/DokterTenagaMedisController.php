<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DokterTenagaMedis;

class DokterTenagaMedisController extends Controller
{
    public function index()
    {
        try {
            $data = DokterTenagaMedis::all();
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'kategori' => 'required|string',
                'nama' => 'required|string',
                'spesialisasi' => 'nullable|string',
                'jabatan' => 'nullable|string',
                'jadwal_praktik' => 'nullable|string',
                'kontak' => 'nullable|string',
                'profil' => 'nullable|string',
            ]);

            $data = DokterTenagaMedis::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Data dokter/tenaga medis berhasil ditambahkan',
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
            $data = DokterTenagaMedis::findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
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
            $data = DokterTenagaMedis::findOrFail($id);
            $data->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Data dokter/tenaga medis berhasil diperbarui',
                'data' => $data
            ]);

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
            $data = DokterTenagaMedis::findOrFail($id);
            $data->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data dokter/tenaga medis berhasil dihapus'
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
