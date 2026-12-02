<?php

declare(strict_types=1);

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class BillingApiEndpointTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_get_daftar_meja_billiard_mengembalikan_json_valid(): void
    {
        $response = $this->getJson('/api/meja');

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'total' => 6,
            ]);
    }

    public function test_post_tambah_meja_billiard_baru(): void
    {
        $response = $this->postJson('/api/meja', [
            'kode_meja' => 'VIP-02',
            'nama_meja' => 'VIP Private Room 02',
            'tipe_meja' => 'vip',
            'catatan' => 'Meja baru lantai 2',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'status' => true,
                'data' => [
                    'kode_meja' => 'VIP-02',
                    'tipe_meja' => 'vip',
                    'tarif_per_jam' => 85000,
                ],
            ]);
    }

    public function test_alur_lengkap_api_mulai_sesi_tambah_item_dan_checkout(): void
    {
        // 1. Mulai sesi di meja VIP-01
        $mulaiResponse = $this->postJson('/api/sesi/mulai', [
            'kode_meja' => 'VIP-01',
            'nama_pelanggan' => 'Muhammad Faathir Madani',
            'no_hp' => '081234567890',
            'is_member' => true,
            'mode_tarif' => 'hourly',
            'durasi_menit' => 60,
        ]);

        $mulaiResponse->assertStatus(201)
            ->assertJsonPath('status', true)
            ->assertJsonPath('data.meja.kode_meja', 'VIP-01');

        $kodeSesi = (string) $mulaiResponse->json('data.kode_sesi');

        // 2. Tambah item tambahan ke sesi aktif
        $itemResponse = $this->postJson("/api/sesi/{$kodeSesi}/item", [
            'nama_item' => 'Sewa Stik Carbon Cue',
            'kategori' => 'stik_sewa',
            'harga_satuan' => 25000,
            'jumlah' => 1,
        ]);

        $itemResponse->assertStatus(201)
            ->assertJsonPath('data.ringkasan_biaya.total_item_tambahan', 25000);

        $grandTotal = (int) $itemResponse->json('data.ringkasan_biaya.grand_total');

        // 3. Checkout & pembayaran lunas
        $checkoutResponse = $this->postJson("/api/sesi/{$kodeSesi}/checkout", [
            'jumlah_bayar' => $grandTotal + 20000,
        ]);

        $checkoutResponse->assertStatus(200)
            ->assertJsonPath('status', true)
            ->assertJsonPath('data.pembayaran.kembalian', 20000);
    }

    public function test_api_mengembalikan_json_409_saat_meja_sedang_digunakan(): void
    {
        // REG-02 sudah berstatus digunakan dari DatabaseSeeder
        $response = $this->postJson('/api/sesi/mulai', [
            'kode_meja' => 'REG-02',
            'nama_pelanggan' => 'Pelanggan Baru',
            'durasi_menit' => 60,
        ]);

        $response->assertStatus(409)
            ->assertJson([
                'status' => false,
                'error_type' => 'MEJA_TIDAK_TERSEDIA',
            ]);
    }

    public function test_api_mengembalikan_json_422_saat_durasi_tournament_kurang_dari_minimal(): void
    {
        $response = $this->postJson('/api/sesi/mulai', [
            'kode_meja' => 'MATCH-01',
            'nama_pelanggan' => 'Pemain Turnamen',
            'durasi_menit' => 60, // minimal tournament adalah 120 menit
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'status' => false,
                'error_type' => 'DURASI_BILLING_TIDAK_VALID',
            ]);
    }

    public function test_get_laporan_ringkasan_mengembalikan_statistik_pendapatan(): void
    {
        $response = $this->getJson('/api/laporan/ringkasan');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'statistik_meja' => ['total_meja', 'tersedia', 'digunakan', 'booking', 'maintenance'],
                    'statistik_billing' => ['total_sesi_aktif', 'total_sesi_selesai', 'total_omzet_bersih'],
                ],
            ]);
    }
}
