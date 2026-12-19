<?php

namespace Database\Seeders;

use App\Models\Laporan;
use Illuminate\Database\Seeder;

class LaporanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Penumpukan Sampah', 'Tumpukan sampah rumah tangga menggunung di sudut lahan kosong dan mulai berbau menyengat.', 'Blok A No. 12, RT 03', 2, 'menunggu_verifikasi', null],
            ['Pembuangan Sampah Sembarangan', 'Ada warga luar yang membuang kasur dan sampah bangunan di pinggir jalan pada malam hari.', 'Jl. Melati, Blok B, RT 03', 5, 'menunggu_verifikasi', null],
            ['Saluran Air Tersumbat Sampah', 'Selokan depan rumah penuh plastik dan daun, air menggenang setiap hujan deras.', 'Blok C No. 7, RT 04', 9, 'diproses', 'Petugas kebersihan dijadwalkan kerja bakti Minggu pagi.'],
            ['Penumpukan Sampah', 'Tempat pembuangan sementara melebihi kapasitas, sampah berceceran ke jalan.', 'TPS Blok D, RT 02', 14, 'diproses', 'Sudah dikoordinasikan dengan petugas pengangkut sampah.'],
            ['Pembuangan Sampah Sembarangan', 'Sampah plastik dibuang ke taman bermain anak.', 'Taman Blok A, RT 01', 20, 'selesai', 'Taman sudah dibersihkan dan dipasang papan larangan membuang sampah.'],
            ['Saluran Air Tersumbat Sampah', 'Gorong-gorong dekat pos ronda tersumbat sampah dan lumpur.', 'Pos Ronda Blok B, RT 03', 27, 'selesai', 'Saluran dikeruk dan dibersihkan oleh warga bersama petugas.'],
            ['Lainnya', 'Bak sampah umum rusak dan tutupnya hilang sehingga sampah diacak-acak kucing.', 'Blok E No. 3, RT 05', 33, 'selesai', 'Bak sampah sudah diganti baru.'],
            ['Pembuangan Sampah Sembarangan', 'Laporan sampah dibuang di tepi sungai belakang perumahan.', 'Belakang Blok F, RT 05', 41, 'ditolak', 'Lokasi berada di luar wilayah RT, mohon dilaporkan ke kelurahan.'],
            ['Penumpukan Sampah', 'Sampah dapur menumpuk di depan rumah kosong dan mengundang lalat.', 'Blok C No. 21, RT 04', 48, 'selesai', 'Pemilik rumah dihubungi dan sampah telah diangkut.'],
            ['Saluran Air Tersumbat Sampah', 'Aliran air di Jl. Anggrek terhambat tumpukan sampah plastik.', 'Jl. Anggrek, RT 02', 55, 'diproses', 'Menunggu jadwal pengerukan saluran.'],
            ['Lainnya', 'Lampu jalan padam sehingga warga sering membuang sampah di titik gelap.', 'Jl. Mawar, RT 01', 63, 'ditolak', 'Bukan termasuk permasalahan sampah, silakan sampaikan ke pengurus RT secara langsung.'],
            ['Pembuangan Sampah Sembarangan', 'Pedagang kaki lima meninggalkan sisa dagangan di trotoar depan gerbang perumahan.', 'Gerbang Utama, RT 01', 70, 'menunggu_verifikasi', null],
        ];

        foreach ($data as [$kategori, $deskripsi, $lokasi, $hariLalu, $status, $catatan]) {
            Laporan::create([
                'kode_tiket'    => Laporan::generateKodeTiket(),
                'kategori'      => $kategori,
                'deskripsi'     => $deskripsi,
                'lokasi'        => $lokasi,
                'waktu_laporan' => now()->subDays($hariLalu)->setTime(rand(6, 20), rand(0, 59)),
                'foto'          => null,
                'status'        => $status,
                'catatan_admin' => $catatan,
            ]);
        }
    }
}
