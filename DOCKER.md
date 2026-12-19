# Menjalankan BERSERI dengan Docker

## Prasyarat

- Docker Desktop terpasang dan berjalan di Windows, atau Docker Engine dan Compose
  Plugin di VPS Linux.
- Untuk akses publik: VPS dengan IP publik, domain, serta akses firewall untuk
  port TCP 80 dan 443.

## Jalankan secara lokal

Buka PowerShell di folder proyek `laporan-sampah`:

```powershell
Copy-Item .env.docker.example .env.docker
notepad .env.docker
```

Di `.env.docker`, ganti `DB_PASSWORD`, `MYSQL_ROOT_PASSWORD`, dan
`BERSERI_ADMIN_PASSWORD` dengan nilai acak yang kuat dan berbeda. Jangan
menggunakan ulang kredensial admin lama. Untuk percobaan lokal, biarkan
`APP_URL=http://localhost:8080` dan `APP_DOMAIN=berseri.example.com`.

Build image, buat application key, lalu tempel nilai yang dicetak (termasuk
`base64:`) ke `APP_KEY` di `.env.docker`:

```powershell
docker compose --env-file .env.docker build app
docker compose --env-file .env.docker run --rm --no-deps app php artisan key:generate --show
notepad .env.docker

```

Kemudian jalankan aplikasi dan siapkan database serta akun admin:

```powershell
docker compose --env-file .env.docker up -d
docker compose --env-file .env.docker exec app php artisan migrate --force
docker compose --env-file .env.docker exec app php artisan db:seed --class=ProductionAdminSeeder --force
```

Buka [http://localhost:8080](http://localhost:8080). Username dan password
admin adalah nilai `BERSERI_ADMIN_EMAIL` dan `BERSERI_ADMIN_PASSWORD` yang
diatur di `.env.docker`. Perintah seeder membuat atau memperbarui akun admin
tersebut; jalankan kembali hanya bila memang ingin mengganti password akun itu.

Perintah operasional:

```powershell
docker compose --env-file .env.docker logs -f app
docker compose --env-file .env.docker down
```

Database dan foto laporan disimpan di Docker volumes `mysql_data` dan `uploads`,
sehingga tetap ada ketika container dihentikan atau dibuat ulang. Jangan
menjalankan `docker compose down -v` kecuali memang ingin menghapus data tersebut.
Siapkan backup rutin volume/database sebelum penggunaan nyata.

## Pasang di VPS agar dapat diakses publik

1. Pasang Docker Engine dan Compose Plugin di VPS.
2. Unggah/clone folder proyek ke VPS dan buat `.env.docker` dari
   `.env.docker.example`. Isi password kuat yang berbeda, dan buat `APP_KEY`
   menggunakan langkah build/key di atas.
3. Arahkan record DNS `A` domain ke IP publik VPS. Jika memakai `www`, tambahkan
   record `www` yang sesuai.
4. Di `.env.docker`, atur `APP_DOMAIN` ke domain sebenarnya,
   `APP_URL=https://domain-anda`, dan `APP_PORT=8080`. Pastikan port 80 dan 443
   pada firewall VPS terbuka.
5. Jalankan migrasi, buat admin, dan aktifkan profil publik:

   ```sh
   docker compose --env-file .env.docker build app
   docker compose --env-file .env.docker run --rm --no-deps app php artisan key:generate --show
   # Masukkan key yang dicetak ke APP_KEY dalam .env.docker, lalu:
   docker compose --env-file .env.docker --profile public up -d
   docker compose --env-file .env.docker exec app php artisan migrate --force
   docker compose --env-file .env.docker exec app php artisan db:seed --class=ProductionAdminSeeder --force
   ```

   Caddy pada profil `public` meneruskan trafik ke Laravel dan mengurus sertifikat
   HTTPS secara otomatis setelah DNS mengarah ke VPS dan port 80/443 dapat
   diakses dari internet.

Simpan `.env.docker` hanya di server; jangan commit atau membagikan file itu.
Untuk deployment sungguhan, gunakan penyedia VPS tepercaya, perbarui image
secara berkala, dan pantau backup serta log aplikasi.
