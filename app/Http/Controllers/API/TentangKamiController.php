<?php

namespace App\Http\Controllers\API;

use App\Models\TentangKami;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TentangKamiController extends Controller
{
    /**
     * GET /api/tentang-kami
     */
    public function index()
    {
        try {
            $tentangKami = TentangKami::first();

            return response()->json([
                'success' => true,
                'data' => $tentangKami
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data Tentang Kami',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * POST /api/tentang-kami
     */
    public function store(Request $request)
    {
        try {
            // Validasi input
            $validated = $request->validate([
                'sejarah' => 'required|string',
                'visi' => 'required|string',
                'misi' => 'required|string',
                'nilai' => 'required|string',
                'struktur_organisasi' => 'required|string',
            ]);

            // Cek apakah sudah ada data
            $tentangKami = TentangKami::first();

            if ($tentangKami) {
                // Update jika sudah ada
                $tentangKami->update($validated);

                return response()->json([
                    'success' => true,
                    'message' => 'Data Tentang Kami berhasil diperbarui.',
                    'data' => $tentangKami
                ]);
            } else {
                // Insert baru jika belum ada
                $tentangKami = TentangKami::create($validated);

                return response()->json([
                    'success' => true,
                    'message' => 'Data Tentang Kami berhasil dibuat.',
                    'data' => $tentangKami
                ], 201);
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data Tentang Kami',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
