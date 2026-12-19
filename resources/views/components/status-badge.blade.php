@props(['status'])
@php
    $s = \App\Models\Laporan::STATUS[$status] ?? ['label' => $status, 'class' => 'bg-slate-100 text-slate-700'];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ' . $s['class']]) }}>{{ $s['label'] }}</span>
