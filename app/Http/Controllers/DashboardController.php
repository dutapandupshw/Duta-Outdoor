<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Persewaan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Barang::count();
        $totalKategori = Kategori::count();
        $persewaanAktif = Persewaan::where('status', 'disewa')->count();
        $riwayat = Persewaan::where('status', 'kembali')->count();

        $persewaanTerbaru = Persewaan::with('details.barang')
            ->where('status', 'disewa')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBarang',
            'totalKategori',
            'persewaanAktif',
            'riwayat',
            'persewaanTerbaru'
        ));
    }
}
