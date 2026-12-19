@extends('layouts.app')
@section('title', 'Buat Laporan')

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
@endpush

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="mb-7">
        <p class="text-sm font-bold uppercase tracking-[.18em] text-berseri-600">Bersama jaga lingkungan</p>
        <h1 class="mt-2 text-3xl font-extrabold text-berseri-900">Buat Laporan</h1>
        <p class="mt-2 text-berseri-700/80">Ceritakan masalah lingkungan yang Anda temukan. Kolom bertanda <span class="text-rose-600">*</span> wajib diisi.</p>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">
            Mohon periksa kembali isian formulir di bawah.
        </div>
    @endif

    <form method="POST" action="{{ route('laporan.store') }}" enctype="multipart/form-data"
          class="space-y-6 rounded-3xl border border-berseri-200 bg-white p-5 shadow-[0_20px_60px_-40px_rgba(26,92,56,.5)] sm:p-8">
        @csrf

        <div>
            <label for="kategori" class="block text-sm font-medium">Kategori permasalahan <span class="text-rose-600">*</span></label>
            <select id="kategori" name="kategori" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-3 focus:border-berseri-500 focus:outline-none focus:ring-2 focus:ring-berseri-100">
                <option value="">— Pilih kategori —</option>
                @foreach ($kategoris as $k)
                    <option value="{{ $k }}" @selected(old('kategori') === $k)>{{ $k }}</option>
                @endforeach
            </select>
            @error('kategori') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="lokasi" class="block text-sm font-medium">Lokasi kejadian <span class="text-rose-600">*</span></label>
            <input id="lokasi" name="lokasi" type="text" value="{{ old('lokasi') }}" placeholder="Contoh: Blok B No. 5, RT 03" required maxlength="255"
                   class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-3 focus:border-berseri-500 focus:outline-none focus:ring-2 focus:ring-berseri-100">
            @error('lokasi') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <label class="block text-sm font-medium text-berseri-900" for="report-map">Tandai lokasi pada peta <span class="text-rose-600">*</span></label>
                    <p class="mt-1 text-xs text-slate-500">Ketuk peta untuk memasang pin. Alamat tetap diperlukan untuk memudahkan tindak lanjut.</p>
                </div>
                <button type="button" id="use-current-location" class="rounded-full border border-berseri-300 px-4 py-2 text-xs font-bold text-berseri-800 transition hover:bg-berseri-50">
                    Gunakan lokasi saya
                </button>
            </div>
            <div id="report-map" class="mt-3 h-72 overflow-hidden rounded-2xl border border-berseri-200 bg-berseri-100 sm:h-80" role="application" aria-label="Pilih titik lokasi kejadian pada peta"></div>
            <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
            <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">
            <p id="map-selection-status" class="mt-2 text-sm text-berseri-700" aria-live="polite">
                @if (old('latitude') && old('longitude'))
                    Pin terpilih: {{ old('latitude') }}, {{ old('longitude') }}
                @else
                    Belum ada pin. Pilih lokasi yang tepat pada peta.
                @endif
            </p>
            @error('latitude') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            @error('longitude') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="deskripsi" class="block text-sm font-medium">Deskripsi kejadian <span class="text-rose-600">*</span></label>
            <textarea id="deskripsi" name="deskripsi" rows="5" required minlength="10" maxlength="2000" placeholder="Jelaskan apa yang terjadi, sejak kapan, dan seberapa parah."
                      class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-3 focus:border-berseri-500 focus:outline-none focus:ring-2 focus:ring-berseri-100">{{ old('deskripsi') }}</textarea>
            @error('deskripsi') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="waktu_laporan" class="block text-sm font-medium">Waktu pelaporan <span class="text-rose-600">*</span></label>
            <input id="waktu_laporan" name="waktu_laporan" type="datetime-local" required
                   value="{{ old('waktu_laporan', now()->format('Y-m-d\TH:i')) }}" max="{{ now()->format('Y-m-d\TH:i') }}"
                   class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-3 focus:border-berseri-500 focus:outline-none focus:ring-2 focus:ring-berseri-100">
            @error('waktu_laporan') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="foto" class="block text-sm font-medium">Foto pendukung <span class="text-slate-400">(opsional, JPG/PNG/WEBP, maks. 2 MB)</span></label>
            <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp"
                   class="mt-1 block w-full text-sm file:mr-4 file:rounded-full file:border-0 file:bg-berseri-100 file:px-4 file:py-2 file:font-semibold file:text-berseri-800 hover:file:bg-berseri-200">
            @error('foto') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="w-full rounded-full bg-berseri-800 px-6 py-3.5 font-extrabold text-white shadow-sm transition hover:bg-berseri-900">Kirim Laporan <span aria-hidden="true">→</span></button>
    </form>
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
            selectionStatus.textContent = `Pin terpilih: ${latitudeInput.value}, ${longitudeInput.value}`;
            selectionStatus.classList.remove('text-rose-700');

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

        document.getElementById('use-current-location').addEventListener('click', () => {
            if (!navigator.geolocation) {
                selectionStatus.textContent = 'Peramban ini tidak mendukung pembacaan lokasi. Silakan pilih titik pada peta.';
                return;
            }

            selectionStatus.textContent = 'Meminta izin lokasi perangkat…';
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const { latitude, longitude } = position.coords;
                    map.setView([latitude, longitude], 17);
                    selectPoint(latitude, longitude);
                },
                () => {
                    selectionStatus.textContent = 'Lokasi tidak dapat diakses. Silakan pilih titik pada peta.';
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 },
            );
        });

        document.querySelector('form[action="{{ route('laporan.store') }}"]').addEventListener('submit', (event) => {
            if (latitudeInput.value && longitudeInput.value) {
                return;
            }

            event.preventDefault();
            selectionStatus.textContent = 'Pilih titik lokasi pada peta sebelum mengirim laporan.';
            selectionStatus.classList.add('text-rose-700');
            document.getElementById('report-map').scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    </script>
@endpush
