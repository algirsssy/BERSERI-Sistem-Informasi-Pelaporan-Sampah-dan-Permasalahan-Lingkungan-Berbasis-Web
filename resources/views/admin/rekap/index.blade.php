@extends('layouts.app')
@section('title', 'Rekapitulasi Laporan')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-bold text-berseri-900">Rekapitulasi Laporan</h1>
    <a href="{{ route('admin.rekap.pdf', $filters) }}" class="rounded-full bg-berseri-800 px-5 py-2.5 text-sm font-bold text-white shadow hover:bg-berseri-900">⬇ Ekspor PDF</a>
</div>

<div class="mt-5">
    @include('admin._filter', ['action' => route('admin.rekap')])
</div>

<p class="mt-5 text-sm text-slate-600">Menampilkan rekap untuk <strong>{{ $total }}</strong> laporan sesuai filter.</p>

<div class="mt-4 grid gap-5 lg:grid-cols-3">
    @php
        $blok = [
            ['Berdasarkan Kategori', $perKategori->mapWithKeys(fn ($v, $k) => [$k => $v])],
            ['Berdasarkan Status',   $perStatus->mapWithKeys(fn ($v, $k) => [$statuses[$k]['label'] => $v])],
            ['Berdasarkan Periode (bulan)', $perPeriode->mapWithKeys(fn ($v, $k) => [\Carbon\Carbon::createFromFormat('Y-m-d', $k . '-01')->translatedFormat('F Y') => $v])],
        ];
    @endphp
    @foreach ($blok as [$judul, $baris])
        <section class="rounded-2xl border border-berseri-200 bg-white p-5 shadow-sm">
            <h2 class="font-semibold text-berseri-900">{{ $judul }}</h2>
            <ul class="mt-3 space-y-3">
                @forelse ($baris as $label => $jumlah)
                    <li>
                        <div class="flex justify-between text-sm"><span>{{ $label }}</span><span class="font-semibold">{{ $jumlah }}</span></div>
                        <div class="mt-1 h-2 rounded-full bg-slate-100">
                            <div class="h-2 rounded-full bg-berseri-500" style="width: {{ $total ? round($jumlah / $total * 100) : 0 }}%"></div>
                        </div>
                    </li>
                @empty
                    <li class="text-sm text-slate-500">Tidak ada data.</li>
                @endforelse
            </ul>
        </section>
    @endforeach
</div>
@endsection
