<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Laporan extends Model
{
    public const KATEGORI = [
        'Penumpukan Sampah',
        'Pembuangan Sampah Sembarangan',
        'Saluran Air Tersumbat Sampah',
        'Lainnya',
    ];

    public const STATUS = [
        'menunggu_verifikasi' => ['label' => 'Menunggu Verifikasi', 'class' => 'bg-amber-100 text-amber-800'],
        'diproses'            => ['label' => 'Diproses',            'class' => 'bg-sky-100 text-sky-800'],
        'selesai'             => ['label' => 'Selesai',             'class' => 'bg-emerald-100 text-emerald-800'],
        'ditolak'             => ['label' => 'Ditolak',             'class' => 'bg-rose-100 text-rose-800'],
    ];

    protected $fillable = [
        'kode_tiket', 'kategori', 'deskripsi', 'lokasi',
        'waktu_laporan', 'foto', 'status', 'catatan_admin',
        'latitude', 'longitude',
    ];

    protected $casts = [
        'waktu_laporan' => 'datetime',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public static function generateKodeTiket(): string
    {
        do {
            $kode = 'LPR-' . now()->format('ymd') . '-' . Str::upper(Str::random(5));
        } while (static::where('kode_tiket', $kode)->exists());

        return $kode;
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('storage/' . $this->foto) : null;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status]['label'] ?? $this->status;
    }

    /** Filter: kategori, status, dari, sampai (berdasarkan waktu_laporan). */
    public function scopeFilter(Builder $query, array $f): Builder
    {
        return $query
            ->when($f['kategori'] ?? null, fn ($q, $v) => $q->where('kategori', $v))
            ->when($f['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($f['dari'] ?? null, fn ($q, $v) => $q->whereDate('waktu_laporan', '>=', $v))
            ->when($f['sampai'] ?? null, fn ($q, $v) => $q->whereDate('waktu_laporan', '<=', $v));
    }
}
