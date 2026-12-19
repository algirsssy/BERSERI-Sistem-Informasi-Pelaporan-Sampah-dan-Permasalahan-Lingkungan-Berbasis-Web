@extends('layouts.app')
@section('title', 'Laporkan Sampah, Rawat Lingkungan Bersama')

@section('content')
<section class="relative isolate overflow-hidden bg-berseri-800 text-white">
    <div class="hero-orb -right-36 -top-56 h-[34rem] w-[34rem]"></div>
    <div class="hero-orb -bottom-72 left-[38%] h-[38rem] w-[38rem]"></div>
    <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 py-14 sm:px-6 sm:py-20 lg:grid-cols-[1.02fr_.98fr] lg:px-8 lg:py-24">
        <div class="max-w-2xl">
            <p class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-[.18em] text-berseri-100">
                <span class="h-2 w-2 rounded-full bg-berseri-400"></span>
                BERSERI · Peduli Lingkungan
            </p>
            <h1 class="mt-6 text-4xl font-black leading-[1.08] tracking-tight sm:text-5xl lg:text-6xl">
                Laporkan Sampah,<br>
                <span class="text-berseri-200">Rawat Lingkungan</span><br>
                Bersama
            </h1>
            <p class="mt-6 max-w-xl text-base leading-7 text-white/75 sm:text-lg">
                Sistem informasi pelaporan sampah berbasis web untuk lingkungan yang lebih bersih, hijau, dan lestari.
            </p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('laporan.create') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-white px-6 py-3.5 font-extrabold text-berseri-800 shadow-lg shadow-black/10 transition hover:-translate-y-0.5 hover:bg-berseri-50">
                    Buat Laporan Sekarang <span aria-hidden="true">→</span>
                </a>
                <a href="#fitur" class="inline-flex items-center justify-center rounded-full border border-white/35 px-6 py-3.5 font-bold text-white transition hover:bg-white/10">
                    Pelajari Selengkapnya
                </a>
            </div>
            <div class="mt-10 flex flex-wrap items-center gap-x-7 gap-y-3 border-t border-white/15 pt-6">
                <p class="text-sm text-white/70"><strong class="mr-1 text-xl font-extrabold text-white">{{ number_format($laporanSelesai, 0, ',', '.') }}</strong> laporan selesai</p>
                <span class="hidden h-8 w-px bg-white/20 sm:block" aria-hidden="true"></span>
                <p class="text-sm text-white/70"><strong class="mr-1 text-xl font-extrabold text-white">{{ number_format($lokasiTercatat, 0, ',', '.') }}</strong> lokasi tercatat</p>
                <p class="w-full text-xs text-white/45">Statistik dihitung dari laporan yang tersimpan.</p>
            </div>
        </div>

        <div class="relative mx-auto w-full max-w-[610px]">
            <div class="absolute -inset-5 rounded-[2.5rem] bg-white/5 blur-2xl"></div>
            <img src="{{ asset('images/berseri-hero.png') }}"
                 alt="Warga memilah sampah dan menjaga lingkungan, dengan peta lokasi laporan BERSERI."
                 width="1365" height="768" fetchpriority="high"
                 class="relative w-full rounded-[1.75rem] border border-white/60 shadow-2xl shadow-black/25">
        </div>
    </div>
</section>

<section id="fitur" class="scroll-mt-24 bg-berseri-50 px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
    <div class="mx-auto max-w-7xl">
        <div class="flex flex-wrap items-end justify-between gap-5">
            <div>
                <p class="text-sm font-bold uppercase tracking-[.18em] text-berseri-600">Bersama untuk lingkungan</p>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-berseri-900 sm:text-4xl">Fitur Utama Layanan Kami</h2>
                <p class="mt-3 max-w-2xl leading-7 text-berseri-700/80">Cara yang lebih mudah untuk menyampaikan masalah lingkungan dan melihat tindak lanjutnya.</p>
            </div>
            <span class="rounded-full border border-berseri-200 bg-berseri-100 px-4 py-2 text-xs font-extrabold tracking-[.16em] text-berseri-800">FITUR BERSERI</span>
        </div>

        <div class="mt-9 grid gap-5 md:grid-cols-3">
            <a href="{{ route('laporan.create') }}" class="group rounded-3xl border border-berseri-200/80 bg-white p-6 shadow-[0_12px_35px_-30px_rgba(26,92,56,.5)] transition hover:-translate-y-1 hover:shadow-lg">
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-berseri-100 text-berseri-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <h3 class="mt-5 text-lg font-extrabold text-berseri-900">Pelaporan Cepat</h3>
                <p class="mt-2 leading-6 text-slate-600">Laporkan tumpukan sampah liar atau fasilitas rusak dalam hitungan menit lewat platform web.</p>
                <span class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-berseri-700 group-hover:text-berseri-900">Mulai melapor <span aria-hidden="true">→</span></span>
            </a>

            <a href="{{ route('lokasi.index') }}" class="group rounded-3xl border border-berseri-200/80 bg-white p-6 shadow-[0_12px_35px_-30px_rgba(26,92,56,.5)] transition hover:-translate-y-1 hover:shadow-lg">
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-berseri-100 text-berseri-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                </span>
                <h3 class="mt-5 text-lg font-extrabold text-berseri-900">Pemetaan Lokasi</h3>
                <p class="mt-2 leading-6 text-slate-600">Lihat sebaran lokasi penumpukan sampah per blok/RT untuk penanganan tepat sasaran.</p>
                <span class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-berseri-700 group-hover:text-berseri-900">Lihat peta <span aria-hidden="true">→</span></span>
            </a>

            <a href="{{ route('laporan.cek') }}" class="group rounded-3xl border border-berseri-200/80 bg-white p-6 shadow-[0_12px_35px_-30px_rgba(26,92,56,.5)] transition hover:-translate-y-1 hover:shadow-lg">
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-berseri-100 text-berseri-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 12a9 9 0 1 0 2.64-6.36L3 8m0-5v5h5m4-1v5l3 2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <h3 class="mt-5 text-lg font-extrabold text-berseri-900">Pantau Status</h3>
                <p class="mt-2 leading-6 text-slate-600">Ikuti perkembangan penanganan laporan secara transparan dari pengurus RT.</p>
                <span class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-berseri-700 group-hover:text-berseri-900">Cek laporan <span aria-hidden="true">→</span></span>
            </a>
        </div>
    </div>
</section>

<section id="edukasi" class="scroll-mt-24 bg-white px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
    <div class="mx-auto grid max-w-7xl gap-10 lg:grid-cols-[.8fr_1.2fr] lg:items-center">
        <div>
            <p class="text-sm font-bold uppercase tracking-[.18em] text-berseri-600">Kebiasaan baik, dampak nyata</p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-berseri-900 sm:text-4xl">Lingkungan lestari dimulai dari langkah kecil.</h2>
            <p class="mt-4 leading-7 text-slate-600">Selain melaporkan masalah, kita bisa menjaga lingkungan bersama lewat kebiasaan sederhana setiap hari.</p>
            <a href="{{ route('laporan.create') }}" class="mt-6 inline-flex items-center gap-2 font-bold text-berseri-700 hover:text-berseri-900">Ambil bagian <span aria-hidden="true">→</span></a>
        </div>
        <div class="grid gap-4 sm:grid-cols-3">
            <article class="rounded-2xl bg-berseri-50 p-5">
                <span class="text-2xl" aria-hidden="true">♻️</span>
                <h3 class="mt-4 font-extrabold text-berseri-900">Pilah dari rumah</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">Pisahkan sampah sesuai jenisnya agar lebih mudah dikelola.</p>
            </article>
            <article class="rounded-2xl bg-berseri-50 p-5">
                <span class="text-2xl" aria-hidden="true">🧺</span>
                <h3 class="mt-4 font-extrabold text-berseri-900">Kurangi sekali pakai</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">Gunakan kembali wadah dan tas saat berbelanja.</p>
            </article>
            <article class="rounded-2xl bg-berseri-50 p-5">
                <span class="text-2xl" aria-hidden="true">🌧️</span>
                <h3 class="mt-4 font-extrabold text-berseri-900">Jaga saluran air</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">Jangan buang sampah ke selokan dan laporkan sumbatan.</p>
            </article>
        </div>
    </div>
</section>
@endsection
