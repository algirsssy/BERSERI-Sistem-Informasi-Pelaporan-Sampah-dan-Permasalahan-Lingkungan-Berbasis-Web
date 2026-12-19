<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FilterLaporanRequest;
use App\Models\Laporan;

class DashboardController extends Controller
{
    public function index(FilterLaporanRequest $request)
    {
        $filters = $request->filters();

        $laporans = Laporan::filter($filters)
            ->latest('waktu_laporan')
            ->paginate(10)
            ->withQueryString();

        $perStatus = Laporan::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.dashboard', [
            'laporans'  => $laporans,
            'perStatus' => $perStatus,
            'total'     => $perStatus->sum(),
            'kategoris' => Laporan::KATEGORI,
            'statuses'  => Laporan::STATUS,
            'filters'   => $filters,
        ]);
    }
}
