@extends('layouts.app')
@section('title', 'Login Admin')

@section('content')
<div class="mx-auto max-w-md">
    <div class="rounded-3xl border border-berseri-200 bg-white p-8 shadow-sm">
        @if (file_exists(public_path('images/berseri-logo.png')))
            <img src="{{ asset('images/berseri-logo.png') }}" alt="Logo BERSERI" class="mb-4 h-16 w-auto max-w-40 rounded-lg object-contain">
        @else
            <p class="text-sm font-bold uppercase tracking-[.18em] text-berseri-600">BERSERI</p>
        @endif
        <h1 class="mt-2 text-2xl font-extrabold text-berseri-900">Masuk Admin RT</h1>
        <p class="mt-1 text-sm text-slate-600">Khusus pengurus RT untuk mengelola laporan.</p>

        <form method="POST" action="{{ route('login.attempt') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="username" class="block text-sm font-medium">Email / Username</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}" placeholder="admin atau email Anda" autocomplete="username" required autofocus
                       class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-3 focus:border-berseri-500 focus:outline-none focus:ring-2 focus:ring-berseri-100">
                @error('username') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="block text-sm font-medium">Password</label>
                <input id="password" name="password" type="password" required
                       class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-3 focus:border-berseri-500 focus:outline-none focus:ring-2 focus:ring-berseri-100">
                @error('password') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" class="rounded border-slate-300 text-berseri-600"> Ingat saya</label>
            <button class="w-full rounded-full bg-berseri-800 px-6 py-3 font-extrabold text-white transition hover:bg-berseri-900">Masuk</button>
        </form>
    </div>
</div>
@endsection
