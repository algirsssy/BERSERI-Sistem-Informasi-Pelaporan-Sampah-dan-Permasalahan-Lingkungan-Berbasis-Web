@extends('layouts.app')
@section('title', 'Peta Lokasi')

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
@endpush

@section('content')
<section class="mx-auto max-w-6xl">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-bold uppercase tracking-[0.18em] text-berseri-600">Transparan dan tepat sasaran</p>
            <h1 class="mt-2 text-3xl font-extrabold text-berseri-900">Peta Lokasi Laporan</h1>
            <p class="mt-2 max-w-2xl text-berseri-700/80">Lihat titik laporan yang dibagikan warga. Data alamat dan koordinat berasal dari laporan yang masuk.</p>
        </div>
        <a href="{{ route('laporan.create') }}" class="inline-flex items-center gap-2 rounded-full bg-berseri-800 px-5 py-3 font-bold text-white shadow-sm transition hover:bg-berseri-900">
            Buat laporan <span aria-hidden="true">→</span>
        </a>
    </div>

    <div class="mt-8 overflow-hidden rounded-3xl border border-berseri-200 bg-white p-2 shadow-[0_24px_70px_-42px_rgba(26,92,56,.45)]">
        <div id="report-map" class="h-[60vh] min-h-[380px] overflow-hidden rounded-2xl bg-berseri-100" role="application" aria-label="Peta interaktif lokasi laporan"></div>
    </div>

    <div class="mt-5 flex flex-wrap items-center justify-between gap-3 text-sm text-berseri-700">
        <p><strong class="text-berseri-900">{{ $laporans->count() }}</strong> laporan memiliki pin lokasi.</p>
        <p>Peta dasar menggunakan OpenStreetMap.</p>
    </div>

    <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($laporans as $laporan)
            <article class="rounded-2xl border border-berseri-200 bg-white p-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-bold text-berseri-900">{{ $laporan->kategori }}</p>
                        <p class="mt-1 text-sm text-berseri-700">{{ $laporan->lokasi }}</p>
                    </div>
                    <x-status-badge :status="$laporan->status" />
                </div>
                <p class="mt-3 text-xs text-berseri-600">{{ $laporan->waktu_laporan->translatedFormat('d F Y, H:i') }}</p>
            </article>
        @empty
            <p class="rounded-2xl border border-dashed border-berseri-300 bg-white/70 p-6 text-sm text-berseri-700 sm:col-span-2 lg:col-span-3">
                Belum ada laporan dengan pin lokasi. Kirim laporan dan tandai lokasinya pada peta agar titiknya tampil di sini.
            </p>
        @endforelse
    </div>
</section>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        const reports = @js($laporans->map(fn ($laporan) => [
            'latitude' => (float) $laporan->latitude,
            'longitude' => (float) $laporan->longitude,
            'kategori' => $laporan->kategori,
            'lokasi' => $laporan->lokasi,
            'status' => $laporan->status,
            'statusLabel' => $laporan->status_label,
        ])->values());

        const map = L.map('report-map');
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        }).addTo(map);

        const markerColors = {
            menunggu_verifikasi: '#b7791f',
            diproses: '#32804e',
            selesai: '#1a5c38',
            ditolak: '#b54747',
        };

        const markerIcon = (status) => L.divIcon({
            className: 'berseri-map-marker',
            html: `<span style="background:${markerColors[status] || '#1a5c38'}"></span>`,
            iconSize: [22, 22],
            iconAnchor: [11, 11],
        });

        const bounds = [];
        reports.forEach((report) => {
            const point = [report.latitude, report.longitude];
            bounds.push(point);

            const popup = document.createElement('div');
            const title = document.createElement('strong');
            const location = document.createElement('p');
            const status = document.createElement('small');
            title.textContent = report.kategori;
            location.textContent = report.lokasi;
            status.textContent = `Status: ${report.statusLabel}`;
            popup.append(title, location, status);

            L.marker(point, { icon: markerIcon(report.status) })
                .addTo(map)
                .bindPopup(popup);
        });

        if (bounds.length) {
            map.fitBounds(bounds, { padding: [36, 36], maxZoom: 16 });
        } else {
            map.setView([0, 118], 4);
        }
    </script>
@endpush
