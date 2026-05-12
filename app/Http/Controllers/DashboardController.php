<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with('kategori');

        // Filter pencarian nama
        if ($request->filled('cari')) {
            $query->where('nama', 'like', '%' . $request->cari . '%');
        }

        // Filter kategori
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        $barangs    = $query->orderBy('nama')->paginate(10)->withQueryString();
        $kategoris  = Kategori::orderBy('nama')->get();

        // Statistik card
        $stats = [
            'total_barang'   => Barang::count(),
            'total_kategori' => Kategori::count(),
            'stok_menipis'   => Barang::where('jumlah_stok', '<', 20)->count(),
            'stok_habis'     => Barang::where('jumlah_stok', 0)->count(),
        ];

        return view('dashboard.index', compact('barangs', 'kategoris', 'stats'));
    }
}
