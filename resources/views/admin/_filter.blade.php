<form method="GET" action="{{ $action }}" class="grid gap-3 rounded-2xl border border-berseri-200 bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-5 lg:items-end">
    <div>
        <label class="block text-xs font-medium text-slate-500">Kategori</label>
        <select name="kategori" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua</option>
            @foreach ($kategoris as $k)
                <option value="{{ $k }}" @selected(($filters['kategori'] ?? '') === $k)>{{ $k }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-medium text-slate-500">Status</label>
        <select name="status" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua</option>
            @foreach ($statuses as $key => $s)
                <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $s['label'] }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-medium text-slate-500">Dari tanggal</label>
        <input type="date" name="dari" value="{{ $filters['dari'] ?? '' }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-medium text-slate-500">Sampai tanggal</label>
        <input type="date" name="sampai" value="{{ $filters['sampai'] ?? '' }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div class="flex gap-2">
        <button class="flex-1 rounded-full bg-berseri-800 px-4 py-2 text-sm font-bold text-white hover:bg-berseri-900">Terapkan</button>
        <a href="{{ $action }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">Reset</a>
    </div>
    @if ($errors->any())
        <p class="text-sm text-rose-600 sm:col-span-2 lg:col-span-5">{{ $errors->first() }}</p>
    @endif
</form>
