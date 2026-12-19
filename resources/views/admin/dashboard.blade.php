@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
<h1 class="text-2xl font-bold text-berseri-900">Dashboard Laporan</h1>

<div class="mt-5 grid grid-cols-2 gap-3 lg:grid-cols-5">
    <div class="rounded-2xl bg-berseri-800 p-4 text-white shadow">
        <p class="text-xs uppercase tracking-wide opacity-80">Total Laporan</p>
        <p class="mt-1 text-3xl font-extrabold">{{ $total }}</p>
    </div>
    @foreach ($statuses as $key => $s)
        <div class="rounded-2xl border border-berseri-200 bg-white p-4 shadow-sm">
            <p class="text-xs uppercase tracking-wide text-slate-500">{{ $s['label'] }}</p>
            <p class="mt-1 text-3xl font-extrabold text-slate-800">{{ $perStatus[$key] ?? 0 }}</p>
        </div>
    @endforeach
</div>

<div class="mt-6">
    @include('admin._filter', ['action' => route('admin.dashboard')])
</div>

<div class="mt-6 overflow-hidden rounded-2xl border border-berseri-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-berseri-100 text-left text-xs uppercase tracking-wide text-berseri-900">
                <tr>
                    <th class="px-4 py-3">Kode Tiket</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Lokasi</th>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($laporans as $l)
                    <tr class="hover:bg-slate-50">
                        <td class="whitespace-nowrap px-4 py-3 font-semibold text-berseri-800">{{ $l->kode_tiket }}</td>
                        <td class="px-4 py-3">{{ $l->kategori }}</td>
                        <td class="px-4 py-3">{{ $l->lokasi }}</td>
                        <td class="whitespace-nowrap px-4 py-3">{{ $l->waktu_laporan->translatedFormat('d M Y, H:i') }}</td>
                        <td class="px-4 py-3"><x-status-badge :status="$l->status" /></td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-3">
                                @if ($l->status === 'menunggu_verifikasi')
                                    <form method="POST" action="{{ route('admin.laporan.update', $l) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="diproses">
                                        <button type="submit" class="rounded-full bg-berseri-100 px-3 py-1.5 text-xs font-bold text-berseri-800 transition hover:bg-berseri-200"
                                                aria-label="Mulai proses laporan {{ $l->kode_tiket }}">
                                            Mulai Proses
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.laporan.show', $l) }}" class="font-medium text-berseri-700 hover:underline">Lihat / Edit</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">Tidak ada laporan yang cocok dengan filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($laporans->hasPages())
        <div class="border-t border-slate-100 px-4 py-3">{{ $laporans->links() }}</div>
    @endif
</div>
@endsection
