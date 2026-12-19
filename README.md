# BERSERI

**BERSERI** adalah aplikasi web berbahasa Indonesia untuk pelaporan sampah dan
permasalahan lingkungan. Warga dapat mengirim laporan serta mengecek statusnya,
sementara admin RT dapat meninjau dan mengelola laporan.

## Fitur

- Pelaporan publik tanpa akun, dengan lokasi dan foto.
- Pengecekan status menggunakan kode tiket.
- Peta lokasi laporan.
- Dashboard admin untuk memperbarui data dan status laporan.
- Rekap laporan dan ekspor PDF.

## Teknologi

- Laravel 13 dan PHP 8.3
- MySQL 8.4
- Docker Compose, Apache, dan Caddy (opsional untuk domain/HTTPS)
- Vite dan Tailwind CSS

## Persyaratan

- Docker Desktop di Windows/macOS, atau Docker Engine dan Docker Compose di Linux.
- Git jika ingin meng-clone proyek dari GitHub.

## Instalasi dengan Docker

### 1. Dapatkan kode proyek

Jika proyek sudah ada di komputer, buka terminal di folder proyek. Jika
diunduh dari GitHub:

```sh
git clone https://github.com/USERNAME/NAMA-REPOSITORY.git
cd NAMA-REPOSITORY
```

### 2. Buat konfigurasi lokal

Windows PowerShell:

```powershell
Copy-Item .env.docker.example .env.docker
notepad .env.docker
```

macOS/Linux:

```sh
cp .env.docker.example .env.docker
nano .env.docker
```

Di `.env.docker`, ubah nilai berikut:

- `DB_PASSWORD` dan `MYSQL_ROOT_PASSWORD`: password acak yang kuat dan berbeda.
- `BERSERI_ADMIN_EMAIL`: username/email untuk login admin.
- `BERSERI_ADMIN_PASSWORD`: password admin unik, minimal 12 karakter.
- Untuk akses lokal, biarkan `APP_URL=http://localhost:8080` dan
  `APP_DOMAIN=berseri.example.com`.

Jangan gunakan kembali password development atau mengunggah `.env.docker` ke
GitHub. File ini berisi rahasia dan seharusnya tetap hanya di komputer/server.

### 3. Build image dan buat application key

```sh
docker compose --env-file .env.docker build app
docker compose --env-file .env.docker run --rm --no-deps app php artisan key:generate --show
```

Salin seluruh key yang dicetak (termasuk awalan `base64:`) ke nilai `APP_KEY`
di `.env.docker`, lalu simpan file tersebut. Buat key sekali dan pertahankan
nilainya; jangan menggantinya saat container dimulai ulang.

### 4. Jalankan aplikasi dan siapkan database

```sh
docker compose --env-file .env.docker up -d
docker compose --env-file .env.docker exec app php artisan migrate --force
docker compose --env-file .env.docker exec app php artisan db:seed --class=ProductionAdminSeeder --force
```

Buka [http://localhost:8080](http://localhost:8080). Halaman login admin ada
di `/login`. Gunakan nilai `BERSERI_ADMIN_EMAIL` dan
`BERSERI_ADMIN_PASSWORD` dari `.env.docker`. Seeder admin membuat atau
memperbarui akun tersebut; jangan jalankan ulang kecuali memang ingin
mengatur ulang password admin.

Database baru mulai kosong. Langkah ini tidak mengimpor laporan dari instalasi
atau database lokal lain.

## Perintah Docker

Lihat log aplikasi:

```sh
docker compose --env-file .env.docker logs -f app
```

Hentikan container tanpa menghapus data:

```sh
docker compose --env-file .env.docker down
```

Database dan foto laporan disimpan di Docker volumes. Jangan gunakan
`docker compose down -v` kecuali memang ingin menghapus data tersebut.
Siapkan backup berkala sebelum aplikasi dipakai sungguhan.

## Akses publik melalui domain

Untuk memasang aplikasi di VPS dengan domain dan HTTPS otomatis melalui Caddy,
ikuti [panduan Docker untuk VPS](DOCKER.md). Jangan membuka port aplikasi
langsung ke publik tanpa mengatur domain, HTTPS, password kuat, dan backup.

## Lisensi

Periksa lisensi dependency Laravel dan package yang digunakan sebelum
mendistribusikan aplikasi.
