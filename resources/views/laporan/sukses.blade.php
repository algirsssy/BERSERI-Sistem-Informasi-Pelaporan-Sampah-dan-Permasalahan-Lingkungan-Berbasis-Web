@extends('layouts.app')
@section('title', 'Laporan Terkirim')

@section('content')
<div class="mx-auto max-w-xl text-center">
    <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-berseri-100 text-3xl">✅</div>
    <h1 class="text-2xl font-bold text-berseri-900">Laporan Berhasil Dikirim</h1>
    <p class="mt-2 text-slate-600">Terima kasih sudah peduli lingkungan. Simpan kode tiket berikut untuk memantau status laporan Anda.</p>

    <div class="mt-6 rounded-2xl border-2 border-dashed border-berseri-400 bg-white p-6">
        <p class="text-xs uppercase tracking-widest text-slate-500">Kode Tiket</p>
        <p id="kode" class="mt-1 select-all text-3xl font-extrabold tracking-wider text-berseri-800">{{ $laporan->kode_tiket }}</p>
        <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('kode').innerText); this.innerText='Tersalin ✓'"
                class="mt-3 rounded-lg bg-berseri-100 px-3 py-1 text-sm font-medium text-berseri-800 hover:bg-berseri-200">Salin kode</button>
    </div>

    <div class="mt-6 flex flex-col sm:flex-row justify-center gap-3">
        <a href="{{ route('laporan.cek', ['kode_tiket' => $laporan->kode_tiket]) }}" class="rounded-full bg-berseri-800 px-5 py-2.5 font-bold text-white hover:bg-berseri-900">Lihat Status</a>
        <a href="{{ route('laporan.create') }}" class="rounded-full border border-berseri-600 bg-white px-5 py-2.5 font-bold text-berseri-800 hover:bg-berseri-50">Buat Laporan Lagi</a>
    </div>
</div>
@endsection
