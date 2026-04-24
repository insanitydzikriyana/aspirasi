<?php

namespace Tests\Feature;

use App\Models\Aspirasi;
use App\Models\Kategori;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AspirasiFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_legacy_dahboard_route_redirects_to_dashboard(): void
    {
        $response = $this->get('/dahboard');

        $response->assertRedirect('/dashboard');
    }

    public function test_status_page_shows_all_data_when_nis_is_empty(): void
    {
        $kategori = Kategori::query()->create(['ket_kategori' => 'Fasilitas']);
        Aspirasi::query()->create([
            'nis' => '2324',
            'kelas' => 'X-RPL-1',
            'kategori_id' => $kategori->id,
            'lokasi' => 'Lab Komputer',
            'ket' => 'Kursi rusak',
            'status' => 'menunggu',
        ]);

        $response = $this->get(route('aspirasi.status'));

        $response->assertOk();
        $response->assertSeeText('Semua Aspirasi');
        $response->assertSeeText('2324');
    }

    public function test_admin_status_update_creates_progress_history(): void
    {
        $kategori = Kategori::query()->create(['ket_kategori' => 'Kebersihan']);
        $aspirasi = Aspirasi::query()->create([
            'nis' => '4556',
            'kelas' => 'XI-TKJ-2',
            'kategori_id' => $kategori->id,
            'lokasi' => 'Toilet Timur',
            'ket' => 'Keran bocor',
            'status' => 'menunggu',
        ]);

        $response = $this
            ->withSession(['is_admin' => true, 'admin_username' => 'admin'])
            ->patch(route('admin.aspirasi.update', $aspirasi), [
                'status' => 'diproses',
                'feedback' => '',
            ]);

        $response->assertRedirect(route('admin.dashboard', ['status_tab' => 'diproses']));
        $this->assertDatabaseHas('progress_updates', [
            'aspirasi_id' => $aspirasi->id,
            'progress_percent' => 65,
            'catatan' => 'Status diperbarui menjadi Proses.',
            'updated_by' => 'admin',
        ]);
        $this->assertDatabaseHas('aspirasis', [
            'id' => $aspirasi->id,
            'status' => 'diproses',
        ]);
    }

    public function test_admin_feedback_update_creates_progress_history(): void
    {
        $kategori = Kategori::query()->create(['ket_kategori' => 'Keamanan']);
        $aspirasi = Aspirasi::query()->create([
            'nis' => '8877',
            'kelas' => 'XII-RPL-1',
            'kategori_id' => $kategori->id,
            'lokasi' => 'Gerbang Sekolah',
            'ket' => 'Lampu mati',
            'status' => 'diproses',
            'feedback' => null,
        ]);

        $response = $this
            ->withSession(['is_admin' => true, 'admin_username' => 'admin'])
            ->patch(route('admin.aspirasi.update', $aspirasi), [
                'status' => 'diproses',
                'feedback' => 'Perbaikan dijadwalkan pekan ini.',
            ])
            ->assertRedirect(route('admin.dashboard', ['status_tab' => 'diproses']));

        $response->assertSessionHas('success', 'Status dan feedback berhasil diperbarui.');
        $this->assertDatabaseHas('aspirasis', [
            'id' => $aspirasi->id,
            'status' => 'diproses',
            'feedback' => 'Perbaikan dijadwalkan pekan ini.',
        ]);
        $this->assertDatabaseHas('progress_updates', [
            'aspirasi_id' => $aspirasi->id,
            'progress_percent' => 65,
            'catatan' => 'Umpan balik admin diperbarui.',
            'updated_by' => 'admin',
        ]);
    }

    public function test_admin_update_with_same_values_does_not_create_history(): void
    {
        $kategori = Kategori::query()->create(['ket_kategori' => 'Akademik']);
        $aspirasi = Aspirasi::query()->create([
            'nis' => '9999',
            'kelas' => 'X-IPA-1',
            'kategori_id' => $kategori->id,
            'lokasi' => 'Ruang 1',
            'ket' => 'Papan tulis rusak',
            'status' => 'menunggu',
            'feedback' => null,
        ]);

        $this
            ->withSession(['is_admin' => true, 'admin_username' => 'admin'])
            ->patch(route('admin.aspirasi.update', $aspirasi), [
                'status' => 'menunggu',
                'feedback' => '',
            ])
            ->assertRedirect(route('admin.aspirasi.show', $aspirasi))
            ->assertSessionHas('success', 'Tidak ada perubahan data.');

        $this->assertDatabaseCount('progress_updates', 0);
    }

    public function test_admin_update_status_and_feedback_creates_combined_history_note(): void
    {
        $kategori = Kategori::query()->create(['ket_kategori' => 'Lainnya']);
        $aspirasi = Aspirasi::query()->create([
            'nis' => '1212',
            'kelas' => 'XI-RPL-1',
            'kategori_id' => $kategori->id,
            'lokasi' => 'Lapangan',
            'ket' => 'Bangku patah',
            'status' => 'menunggu',
            'feedback' => null,
        ]);

        $this
            ->withSession(['is_admin' => true, 'admin_username' => 'admin'])
            ->patch(route('admin.aspirasi.update', $aspirasi), [
                'status' => 'selesai',
                'feedback' => 'Sudah diperbaiki.',
            ])
            ->assertRedirect(route('admin.dashboard', ['status_tab' => 'selesai']));

        $this->assertDatabaseHas('progress_updates', [
            'aspirasi_id' => $aspirasi->id,
            'progress_percent' => 100,
            'catatan' => 'Status diperbarui menjadi Selesai. Umpan balik admin diperbarui.',
        ]);
    }

    public function test_admin_cannot_update_when_status_is_selesai(): void
    {
        $kategori = Kategori::query()->create(['ket_kategori' => 'Fasilitas']);
        $aspirasi = Aspirasi::query()->create([
            'nis' => '3333',
            'kelas' => 'X-RPL-2',
            'kategori_id' => $kategori->id,
            'lokasi' => 'Ruang Kelas',
            'ket' => 'Lampu redup',
            'status' => 'selesai',
            'feedback' => 'Sudah selesai.',
        ]);

        $this
            ->withSession(['is_admin' => true, 'admin_username' => 'admin'])
            ->patch(route('admin.aspirasi.update', $aspirasi), [
                'status' => 'diproses',
                'feedback' => 'Coba ubah lagi',
            ])
            ->assertRedirect(route('admin.aspirasi.show', $aspirasi))
            ->assertSessionHasErrors(['status']);

        $this->assertDatabaseHas('aspirasis', [
            'id' => $aspirasi->id,
            'status' => 'selesai',
            'feedback' => 'Sudah selesai.',
        ]);
        $this->assertDatabaseCount('progress_updates', 0);
    }

    public function test_admin_detail_is_read_only_when_status_is_selesai(): void
    {
        $kategori = Kategori::query()->create(['ket_kategori' => 'Kebersihan']);
        $aspirasi = Aspirasi::query()->create([
            'nis' => '4444',
            'kelas' => 'XI-RPL-2',
            'kategori_id' => $kategori->id,
            'lokasi' => 'Koridor',
            'ket' => 'Lantai licin',
            'status' => 'selesai',
            'feedback' => 'Sudah dibersihkan.',
        ]);

        $response = $this
            ->withSession(['is_admin' => true, 'admin_username' => 'admin'])
            ->get(route('admin.aspirasi.show', $aspirasi));

        $response->assertOk();
        $response->assertSeeText('Feedback Admin');
        $response->assertSeeText('Sudah dibersihkan.');
        $response->assertDontSeeText('Update Status & Feedback');
        $response->assertDontSee('name="status"', false);
        $response->assertDontSee('name="feedback"', false);
    }

    public function test_admin_dashboard_status_tab_filters_data(): void
    {
        $kategori = Kategori::query()->create(['ket_kategori' => 'Akademik']);
        Aspirasi::query()->create([
            'nis' => '1001',
            'kelas' => 'X-RPL-1',
            'kategori_id' => $kategori->id,
            'lokasi' => 'Ruang A',
            'ket' => 'Data menunggu',
            'status' => 'menunggu',
        ]);
        Aspirasi::query()->create([
            'nis' => '1002',
            'kelas' => 'X-RPL-2',
            'kategori_id' => $kategori->id,
            'lokasi' => 'Ruang B',
            'ket' => 'Data proses',
            'status' => 'diproses',
        ]);

        $response = $this
            ->withSession(['is_admin' => true, 'admin_username' => 'admin'])
            ->get(route('admin.dashboard', ['status_tab' => 'menunggu']));

        $response->assertOk();
        $response->assertSeeText('1001');
        $response->assertDontSeeText('1002');
    }
}
