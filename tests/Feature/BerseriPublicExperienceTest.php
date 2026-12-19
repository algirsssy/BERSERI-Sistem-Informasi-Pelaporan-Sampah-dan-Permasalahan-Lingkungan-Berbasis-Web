<?php

namespace Tests\Feature;

use App\Models\Laporan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BerseriPublicExperienceTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_statistics_are_calculated_from_saved_reports(): void
    {
        $this->createLaporan([
            'lokasi' => 'Blok A, RT 01',
            'status' => 'selesai',
        ]);
        $this->createLaporan([
            'lokasi' => 'Blok A, RT 01',
            'status' => 'selesai',
        ]);
        $this->createLaporan([
            'lokasi' => 'Blok B, RT 02',
            'status' => 'diproses',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSeeText('2 laporan selesai')
            ->assertSeeText('2 lokasi tercatat')
            ->assertSee('images/berseri-hero.png')
            ->assertSeeText('BERSERI');
    }

    public function test_new_reports_require_valid_map_coordinates(): void
    {
        $payload = $this->validPayload();

        $this->post('/lapor', $payload)
            ->assertSessionHasErrors(['latitude', 'longitude']);

        $this->assertDatabaseCount('laporans', 0);

        $this->post('/lapor', $payload + [
            'latitude' => '91',
            'longitude' => '181',
        ])->assertSessionHasErrors(['latitude', 'longitude']);

        $this->assertDatabaseCount('laporans', 0);
    }

    public function test_report_coordinates_are_saved_and_visible_on_the_public_map(): void
    {
        $this->post('/lapor', $this->validPayload() + [
            'latitude' => '-6.2000000',
            'longitude' => '106.8166667',
        ])->assertRedirect();

        $laporan = Laporan::firstOrFail();
        $this->assertSame(-6.2, $laporan->latitude);
        $this->assertSame(106.8166667, $laporan->longitude);

        $this->get('/peta-lokasi')
            ->assertOk()
            ->assertSeeText('Peta Lokasi Laporan')
            ->assertSeeText('Blok A, RT 01')
            ->assertSee($laporan->kategori);
    }

    public function test_reports_without_coordinates_remain_compatible_and_are_not_plotted(): void
    {
        $laporan = $this->createLaporan(['lokasi' => 'Alamat lama tanpa koordinat']);

        $this->assertNull($laporan->latitude);
        $this->get('/peta-lokasi')
            ->assertOk()
            ->assertSeeText('Belum ada laporan dengan pin lokasi.')
            ->assertDontSee('Alamat lama tanpa koordinat');
    }

    public function test_admin_can_sign_in_with_username_and_updated_password(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin',
            'password' => Hash::make('tanyaalif1'),
        ]);
        $admin->forceFill(['role' => 'admin'])->save();

        $this->post('/login', [
            'username' => 'admin',
            'password' => 'tanyaalif1',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_can_start_processing_a_report_from_the_dashboard(): void
    {
        $admin = User::factory()->create(['email' => 'admin']);
        $admin->forceFill(['role' => 'admin'])->save();
        $laporan = $this->createLaporan([
            'status' => 'menunggu_verifikasi',
            'catatan_admin' => 'Catatan pemeriksaan awal.',
        ]);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSeeText('Mulai Proses');

        $this->put(route('admin.laporan.update', $laporan), [
            'status' => 'diproses',
        ])->assertRedirect(route('admin.laporan.show', $laporan))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('laporans', [
            'id' => $laporan->id,
            'status' => 'diproses',
            'catatan_admin' => 'Catatan pemeriksaan awal.',
        ]);
    }

    public function test_admin_can_edit_citizen_report_details_and_location_pin(): void
    {
        $admin = User::factory()->create(['email' => 'admin']);
        $admin->forceFill(['role' => 'admin'])->save();
        $laporan = $this->createLaporan([
            'latitude' => -6.2,
            'longitude' => 106.8,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.laporan.show', $laporan))
            ->assertOk()
            ->assertSeeText('Simpan perubahan data')
            ->assertSeeText('Deskripsi kejadian');

        $this->put(route('admin.laporan.update-data', $laporan), [
            'kategori' => Laporan::KATEGORI[1],
            'lokasi' => 'Blok C, RT 04',
            'deskripsi' => 'Sampah telah menumpuk dekat saluran air.',
            'waktu_laporan' => now()->subHour()->format('Y-m-d\TH:i'),
            'latitude' => '-6.2100000',
            'longitude' => '106.8200000',
        ])->assertRedirect(route('admin.laporan.show', $laporan))
            ->assertSessionHas('success', 'Data laporan warga berhasil diperbarui.');

        $this->assertDatabaseHas('laporans', [
            'id' => $laporan->id,
            'kategori' => Laporan::KATEGORI[1],
            'lokasi' => 'Blok C, RT 04',
            'deskripsi' => 'Sampah telah menumpuk dekat saluran air.',
            'latitude' => '-6.2100000',
            'longitude' => '106.8200000',
        ]);
    }

    public function test_admin_can_edit_legacy_report_without_coordinates(): void
    {
        $admin = User::factory()->create(['email' => 'admin']);
        $admin->forceFill(['role' => 'admin'])->save();
        $laporan = $this->createLaporan();

        $this->actingAs($admin)
            ->put(route('admin.laporan.update-data', $laporan), [
                'kategori' => $laporan->kategori,
                'lokasi' => 'Lokasi lama diperbarui',
                'deskripsi' => $laporan->deskripsi,
                'waktu_laporan' => $laporan->waktu_laporan->format('Y-m-d\TH:i'),
            ])->assertRedirect(route('admin.laporan.show', $laporan));

        $this->assertDatabaseHas('laporans', [
            'id' => $laporan->id,
            'lokasi' => 'Lokasi lama diperbarui',
            'latitude' => null,
            'longitude' => null,
        ]);
    }

    private function validPayload(): array
    {
        return [
            'kategori' => Laporan::KATEGORI[0],
            'deskripsi' => 'Terdapat tumpukan sampah di area taman warga.',
            'lokasi' => 'Blok A, RT 01',
            'waktu_laporan' => now()->format('Y-m-d\TH:i'),
        ];
    }

    private function createLaporan(array $attributes = []): Laporan
    {
        return Laporan::create(array_merge([
            'kode_tiket' => Laporan::generateKodeTiket(),
            'kategori' => Laporan::KATEGORI[0],
            'deskripsi' => 'Terdapat tumpukan sampah di area taman warga.',
            'lokasi' => 'Blok A, RT 01',
            'waktu_laporan' => now(),
            'status' => 'menunggu_verifikasi',
        ], $attributes));
    }
}
