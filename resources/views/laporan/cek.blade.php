@extends('layouts.app')
@section('title', 'Cek Status Laporan')

@section('content')
<div class="mx-auto max-w-2xl">
    <h1 class="text-2xl font-bold text-berseri-900">Cek Status Laporan</h1>
    <p class="mt-1 text-sm text-slate-600">Masukkan kode tiket yang Anda terima setelah mengirim laporan.</p>

    <form method="GET" action="{{ route('laporan.cek') }}" class="mt-5 flex flex-col sm:flex-row gap-3">
        <input name="kode_tiket" type="text" value="{{ $kode ?? '' }}" placeholder="Contoh: LPR-261219-AB12C" required
               class="flex-1 rounded-xl border border-slate-300 bg-white px-4 py-3 uppercase focus:border-berseri-500 focus:outline-none focus:ring-2 focus:ring-berseri-100">
        <button class="rounded-full bg-berseri-800 px-6 py-3 font-bold text-white transition hover:bg-berseri-900">Cari</button>
    </form>
    @error('kode_tiket') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror

    @if ($kode && ! $laporan)
        <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-amber-800">
            Laporan dengan kode <strong>{{ $kode }}</strong> tidak ditemukan. Periksa kembali penulisan kode tiket Anda.
        </div>
    @endif

    @if ($laporan)
        <div class="mt-6 rounded-2xl border border-berseri-200 bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <p class="text-xs uppercase tracking-widest text-slate-500">Kode Tiket</p>
                    <p class="text-xl font-bold text-berseri-800">{{ $laporan->kode_tiket }}</p>
                </div>
                <x-status-badge :status="$laporan->status" class="!text-sm !px-3 !py-1" />
            </div>

            <dl class="mt-5 grid gap-4 sm:grid-cols-2 text-sm">
                <div><dt class="text-slate-500">Kategori</dt><dd class="font-medium">{{ $laporan->kategori }}</dd></div>
                <div><dt class="text-slate-500">Lokasi</dt><dd class="font-medium">{{ $laporan->lokasi }}</dd></div>
                <div><dt class="text-slate-500">Waktu pelaporan</dt><dd class="font-medium">{{ $laporan->waktu_laporan->translatedFormat('d F Y, H:i') }}</dd></div>
                <div><dt class="text-slate-500">Terakhir diperbarui</dt><dd class="font-medium">{{ $laporan->updated_at->translatedFormat('d F Y, H:i') }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-slate-500">Deskripsi</dt><dd class="whitespace-pre-line">{{ $laporan->deskripsi }}</dd></div>
            </dl>

            @if ($laporan->foto_url)
                <img src="{{ $laporan->foto_url }}" alt="Foto laporan" class="mt-5 max-h-80 w-full rounded-xl object-cover">
            @endif

            @if ($laporan->catatan_admin)
                <div class="mt-5 rounded-xl bg-berseri-50 p-4 text-sm">
                    <p class="font-semibold text-berseri-800">Catatan dari pengurus RT</p>
                    <p class="mt-1 whitespace-pre-line text-slate-700">{{ $laporan->catatan_admin }}</p>
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
