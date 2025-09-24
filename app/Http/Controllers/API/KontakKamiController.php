<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KontakKami;

class KontakKamiController extends Controller
{
    /**
     * GET /api/kontak-kami
     */
    public function index()
    {
        try {
            $kontak = KontakKami::first();

            return response()->json([
                'success' => true,
                'data' => $kontak
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data Kontak Kami',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * POST /api/kontak-kami
     * Hanya 1 row, jika ada → update, jika belum ada → insert
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'alamat' => 'required|string',
                'lokasi' => 'nullable|string',
                'telepon' => 'nullable|string',
                'email' => 'nullable|email',
                'formulir_kontak' => 'nullable|string',
            ]);

            $kontak = KontakKami::first();

            if ($kontak) {
                // update jika sudah ada
                $kontak->update($validated);

                return response()->json([
                    'success' => true,
                    'message' => 'Data Kontak Kami berhasil diperbarui',
                    'data' => $kontak
                ]);
            } else {
                // insert baru jika belum ada
                $kontak = KontakKami::create($validated);

                return response()->json([
                    'success' => true,
                    'message' => 'Data Kontak Kami berhasil dibuat',
                    'data' => $kontak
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
                'message' => 'Terjadi kesalahan saat menyimpan data Kontak Kami',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
