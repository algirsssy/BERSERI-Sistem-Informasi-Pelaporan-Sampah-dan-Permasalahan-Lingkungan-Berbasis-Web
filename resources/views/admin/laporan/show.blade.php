@extends('layouts.app')
@section('title', 'Detail Laporan ' . $laporan->kode_tiket)

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
@endpush

@section('content')
<a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-berseri-700 hover:underline">← Kembali ke daftar laporan</a>

@if ($errors->any())
    <div class="mt-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">
        Periksa kembali data laporan yang akan disimpan.
    </div>
@endif

<div class="mt-4 grid gap-6 lg:grid-cols-3">
    <section class="lg:col-span-2 rounded-2xl border border-berseri-200 bg-white p-5 shadow-sm sm:p-6">
        <form method="POST" action="{{ route('admin.laporan.update-data', $laporan) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <p class="text-xs uppercase tracking-widest text-slate-500">Kode Tiket</p>
                    <h1 class="mt-1 text-2xl font-extrabold text-berseri-800">{{ $laporan->kode_tiket }}</h1>
                    <p class="mt-1 text-xs text-slate-500">Diterima {{ $laporan->created_at->translatedFormat('d F Y, H:i') }}</p>
                </div>
                <x-status-badge :status="$laporan->status" class="!text-sm !px-3 !py-1" />
            </div>

            <div>
                <label for="kategori" class="block text-sm font-semibold text-berseri-900">Kategori permasalahan</label>
                <select id="kategori" name="kategori" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-3 focus:border-berseri-500 focus:outline-none focus:ring-2 focus:ring-berseri-100">
                    @foreach (\App\Models\Laporan::KATEGORI as $kategori)
                        <option value="{{ $kategori }}" @selected(old('kategori', $laporan->kategori) === $kategori)>{{ $kategori }}</option>
                    @endforeach
                </select>
                @error('kategori') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="lokasi" class="block text-sm font-semibold text-berseri-900">Lokasi kejadian</label>
                <input id="lokasi" name="lokasi" type="text" value="{{ old('lokasi', $laporan->lokasi) }}" maxlength="255" required
                       class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-3 focus:border-berseri-500 focus:outline-none focus:ring-2 focus:ring-berseri-100">
                @error('lokasi') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="deskripsi" class="block text-sm font-semibold text-berseri-900">Deskripsi kejadian</label>
                <textarea id="deskripsi" name="deskripsi" rows="5" minlength="10" maxlength="2000" required
                          class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-3 focus:border-berseri-500 focus:outline-none focus:ring-2 focus:ring-berseri-100">{{ old('deskripsi', $laporan->deskripsi) }}</textarea>
                @error('deskripsi') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="waktu_laporan" class="block text-sm font-semibold text-berseri-900">Waktu pelaporan</label>
                <input id="waktu_laporan" name="waktu_laporan" type="datetime-local"
                       value="{{ old('waktu_laporan', $laporan->waktu_laporan->format('Y-m-d\TH:i')) }}"
                       max="{{ now()->format('Y-m-d\TH:i') }}" required
                       class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-3 focus:border-berseri-500 focus:outline-none focus:ring-2 focus:ring-berseri-100">
                @error('waktu_laporan') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <div class="flex flex-wrap items-end justify-between gap-2">
                    <div>
                        <label for="report-map" class="block text-sm font-semibold text-berseri-900">Pin lokasi <span class="font-normal text-slate-500">(opsional)</span></label>
                        <p class="mt-1 text-xs text-slate-500">Klik peta untuk memperbarui titik lokasi. Biarkan kosong jika laporan lama belum memiliki koordinat.</p>
                    </div>
                </div>
                <div id="report-map" class="mt-3 h-64 overflow-hidden rounded-2xl border border-berseri-200 bg-berseri-100" role="application" aria-label="Pilih pin lokasi laporan"></div>
                <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $laporan->latitude) }}">
                <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $laporan->longitude) }}">
                <p id="map-selection-status" class="mt-2 text-xs text-berseri-700" aria-live="polite">
                    @if ($laporan->latitude !== null && $laporan->longitude !== null)
                        Pin tersimpan: {{ $laporan->latitude }}, {{ $laporan->longitude }}
                    @else
                        Belum ada pin lokasi.
                    @endif
                </p>
                @error('latitude') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                @error('longitude') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="foto" class="block text-sm font-semibold text-berseri-900">Foto pendukung</label>
                @if ($laporan->foto_url)
                    <a href="{{ $laporan->foto_url }}" target="_blank" rel="noopener" class="mt-2 inline-block">
                        <img src="{{ $laporan->foto_url }}" alt="Foto pendukung laporan {{ $laporan->kode_tiket }}" class="max-h-64 rounded-xl object-cover">
                    </a>
                    <p class="mt-1 text-xs text-slate-500">Pilih foto baru jika ingin mengganti foto saat ini.</p>
                @else
                    <p class="mt-1 text-xs text-slate-500">Belum ada foto. JPG, PNG, atau WEBP, maksimal 2 MB.</p>
                @endif
                <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp"
                       class="mt-2 block w-full text-sm file:mr-4 file:rounded-full file:border-0 file:bg-berseri-100 file:px-4 file:py-2 file:font-semibold file:text-berseri-800 hover:file:bg-berseri-200">
                @error('foto') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="w-full rounded-full bg-berseri-800 px-5 py-3 font-bold text-white transition hover:bg-berseri-900 sm:w-auto">
                Simpan perubahan data
            </button>
        </form>
    </section>

    <aside class="h-fit rounded-2xl border border-berseri-200 bg-white p-5 shadow-sm sm:p-6">
        <h2 class="font-bold text-berseri-900">Verifikasi &amp; Ubah Status</h2>
        <p class="mt-1 text-sm text-slate-600">Perbarui tindak lanjut laporan warga.</p>
        <form method="POST" action="{{ route('admin.laporan.update', $laporan) }}" class="mt-4 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="status" class="block text-sm font-medium">Status</label>
                <select id="status" name="status" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5">
                    @foreach ($statuses as $key => $status)
                        <option value="{{ $key }}" @selected(old('status', $laporan->status) === $key)>{{ $status['label'] }}</option>
                    @endforeach
                </select>
                @error('status') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="catatan_admin" class="block text-sm font-medium">Catatan admin</label>
                <textarea id="catatan_admin" name="catatan_admin" rows="5" maxlength="1000" placeholder="Hasil pemeriksaan / tindak lanjut (wajib jika ditolak)"
                          class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5">{{ old('catatan_admin', $laporan->catatan_admin) }}</textarea>
                @error('catatan_admin') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>
            <button class="w-full rounded-full bg-berseri-800 px-4 py-2.5 font-bold text-white transition hover:bg-berseri-900">Simpan status</button>
        </form>
    </aside>
</div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        const latitudeInput = document.getElementById('latitude');
        const longitudeInput = document.getElementById('longitude');
        const selectionStatus = document.getElementById('map-selection-status');
        const map = L.map('report-map');
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        }).addTo(map);

        const initialLatitude = Number(latitudeInput.value);
        const initialLongitude = Number(longitudeInput.value);
        const hasInitialPoint = latitudeInput.value !== ''
            && longitudeInput.value !== ''
            && Number.isFinite(initialLatitude)
            && Number.isFinite(initialLongitude)
            && initialLatitude >= -90
            && initialLatitude <= 90
            && initialLongitude >= -180
            && initialLongitude <= 180;
        map.setView(hasInitialPoint ? [initialLatitude, initialLongitude] : [0, 118], hasInitialPoint ? 16 : 4);

        let marker = null;
        const selectPoint = (latitude, longitude) => {
            latitudeInput.value = latitude.toFixed(7);
            longitudeInput.value = longitude.toFixed(7);
            selectionStatus.textContent = `Pin tersimpan: ${latitudeInput.value}, ${longitudeInput.value}`;

            if (marker) {
                marker.setLatLng([latitude, longitude]);
            } else {
                marker = L.marker([latitude, longitude], { draggable: true }).addTo(map);
                marker.on('dragend', () => {
                    const point = marker.getLatLng();
                    selectPoint(point.lat, point.lng);
                });
            }
        };

        if (hasInitialPoint) {
            selectPoint(initialLatitude, initialLongitude);
        }

        map.on('click', (event) => selectPoint(event.latlng.lat, event.latlng.lng));
    </script>
@endpush
