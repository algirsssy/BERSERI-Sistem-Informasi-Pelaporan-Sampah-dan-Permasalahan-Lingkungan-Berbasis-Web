<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FilterLaporanRequest;
use App\Models\Laporan;
use Barryvdh\DomPDF\Facade\Pdf;

class RekapController extends Controller
{
    public function index(FilterLaporanRequest $request)
    {
        return view('admin.rekap.index', $this->data($request) + [
            'kategoris' => Laporan::KATEGORI,
            'statuses'  => Laporan::STATUS,
        ]);
    }

    public function pdf(FilterLaporanRequest $request)
    {
        $data = $this->data($request) + [
            'statuses'  => Laporan::STATUS,
            'dicetakAt' => now(),
        ];

        return Pdf::loadView('admin.rekap.pdf', $data)
            ->setPaper('a4', 'portrait')
            ->download('rekap-laporan-' . now()->format('Ymd-His') . '.pdf');
    }

    private function data(FilterLaporanRequest $request): array
    {
        $filters = $request->filters();
        $laporans = Laporan::filter($filters)->orderBy('waktu_laporan')->get();

        return [
            'filters'    => $filters,
            'laporans'   => $laporans,
            'total'      => $laporans->count(),
            'perKategori' => collect(Laporan::KATEGORI)
                ->mapWithKeys(fn ($k) => [$k => $laporans->where('kategori', $k)->count()]),
            'perStatus'  => collect(Laporan::STATUS)
                ->mapWithKeys(fn ($v, $k) => [$k => $laporans->where('status', $k)->count()]),
            'perPeriode' => $laporans
                ->groupBy(fn ($l) => $l->waktu_laporan->format('Y-m'))
                ->map->count()
                ->sortKeys(),
        ];
    }
}
