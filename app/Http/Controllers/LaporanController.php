<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLaporanRequest;
use App\Models\Laporan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function create()
    {
        return view('laporan.create', ['kategoris' => Laporan::KATEGORI]);
    }

    public function store(StoreLaporanRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('laporan', 'public');
        }

        $data['kode_tiket'] = Laporan::generateKodeTiket();
        $data['status'] = 'menunggu_verifikasi';

        $laporan = Laporan::create($data);

        return redirect()->route('laporan.sukses', $laporan->kode_tiket);
    }

    public function sukses(string $kodeTiket)
    {
        $laporan = Laporan::where('kode_tiket', $kodeTiket)->firstOrFail();

        return view('laporan.sukses', compact('laporan'));
    }

    public function cek(Request $request)
    {
        $laporan = null;
        $kode = null;

        if ($request->filled('kode_tiket')) {
            $request->validate(['kode_tiket' => ['string', 'max:30']]);
            $kode = strtoupper(trim($request->input('kode_tiket')));
            $laporan = Laporan::where('kode_tiket', $kode)->first();
        }

        return view('laporan.cek', compact('laporan', 'kode'));
    }
}
