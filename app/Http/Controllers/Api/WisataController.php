<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wisata;

class WisataController extends Controller
{
    // GET /api/wisata
    public function index(Request $request)
    {
        $query = Wisata::query();

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Pencarian nama (q)
        if ($request->filled('q')) {
            $query->where('nama', 'like', '%'.$request->q.'%');
        }

        // Pagination 
        $wisata = $query->paginate($request->get('per_page', 3));

        return response()->json($wisata);
    }

    // GET /api/wisata/{id}
    public function show($id)
    {
        $wisata = Wisata::findOrFail($id);
        return response()->json($wisata);
    }
}
