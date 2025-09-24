<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Beranda;

class BerandaController extends Controller
{
    /**
     * GET /api/beranda
     */
    public function index()
    {
        $beranda = Beranda::first(); // biasanya hanya 1 data
        return response()->json([
            'success' => true,
            'data' => $beranda
        ]);
    }
}
