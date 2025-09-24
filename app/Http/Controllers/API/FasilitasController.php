<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Fasilitas;

class FasilitasController extends Controller
{
    // Method index tetap sederhana karena hanya membaca data
   public function index()
{
    try {
        $data = Fasilitas::all();
        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengambil data fasilitas',
            'error' => $e->getMessage(),
            'trace' => $e->getTrace()
        ], 500);
    }
}


    // Insert data dengan try-catch
    public function insert(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama'      => 'required|string|max:255',
                'deskripsi' => 'nullable|string',
                'lokasi'    => 'nullable|string|max:255',
                'kapasitas' => 'nullable|integer|min:0',
                'kontak'    => 'nullable|string|max:50',
            ]);

            $data = Fasilitas::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Fasilitas berhasil ditambahkan',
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
                'message' => 'Gagal menambahkan fasilitas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Show data tetap sederhana
    public function show($id)
    {
        try {
            $data = Fasilitas::findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data fasilitas tidak ditemukan',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    // Update data dengan try-catch
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'nama'      => 'sometimes|required|string|max:255',
                'deskripsi' => 'nullable|string',
                'lokasi'    => 'nullable|string|max:255',
                'kapasitas' => 'nullable|integer|min:0',
                'kontak'    => 'nullable|string|max:50',
            ]);

            $data = Fasilitas::findOrFail($id);
            $data->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Fasilitas berhasil diperbarui',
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
                'message' => 'Gagal memperbarui fasilitas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Hapus data dengan try-catch
    public function destroy($id)
    {
        try {
            $data = Fasilitas::findOrFail($id);
            $data->delete();

            return response()->json([
                'success' => true,
                'message' => 'Fasilitas berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus fasilitas',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
