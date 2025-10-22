<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wisata;

class MapController extends Controller
{
    /**
     * Tampilkan halaman peta publik
     * (user bebas melihat peta dan marker tanpa login)
     */
    public function index()
    {
        $wisatas = Wisata::all();
        return view('map.index', compact('wisatas'));
    }

    /**
     * Endpoint API yang dilindungi Sanctum (hanya bisa diakses setelah login)
     */
    public function getWisata(Request $request)
    {
        $query = Wisata::query();

        // Tambahkan filter kategori jika ada parameter ?kategori=
        if ($request->has('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $wisatas = $query->get();

        return response()->json([
            'message' => 'Data wisata berhasil diambil',
            'data' => $wisatas
        ]);
    }
}
