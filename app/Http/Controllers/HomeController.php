<?php

namespace App\Http\Controllers;

use App\Models\Laporan;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'laporanSelesai' => Laporan::where('status', 'selesai')->count(),
            'lokasiTercatat' => Laporan::query()->distinct()->count('lokasi'),
        ]);
    }

    public function peta()
    {
        $laporans = Laporan::query()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->latest('waktu_laporan')
            ->get([
                'kode_tiket',
                'kategori',
                'lokasi',
                'status',
                'latitude',
                'longitude',
                'waktu_laporan',
            ]);

        return view('lokasi.index', compact('laporans'));
    }
}
