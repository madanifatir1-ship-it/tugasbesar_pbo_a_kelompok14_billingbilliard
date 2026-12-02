<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\StatusMejaEnum;
use App\Enums\StatusSesiEnum;
use App\Enums\TipeMejaEnum;
use App\Models\MejaBilliard;
use App\Models\SesiBilling;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $mejaList = [
            [
                'kode_meja' => 'REG-01',
                'nama_meja' => 'Meja Regular 01 (Lantai 1)',
                'tipe_meja' => TipeMejaEnum::REGULAR,
                'status' => StatusMejaEnum::TERSEDIA,
                'catatan' => 'Dekat area kasir utama',
            ],
            [
                'kode_meja' => 'REG-02',
                'nama_meja' => 'Meja Regular 02 (Lantai 1)',
                'tipe_meja' => TipeMejaEnum::REGULAR,
                'status' => StatusMejaEnum::DIGUNAKAN,
                'catatan' => 'Sedang dipakai sesi aktif',
            ],
            [
                'kode_meja' => 'REG-03',
                'nama_meja' => 'Meja Regular 03 (Lantai 1)',
                'tipe_meja' => TipeMejaEnum::REGULAR,
                'status' => StatusMejaEnum::TERSEDIA,
                'catatan' => 'Kain laken baru diganti',
            ],
            [
                'kode_meja' => 'REG-04',
                'nama_meja' => 'Meja Regular 04 (Lantai 1)',
                'tipe_meja' => TipeMejaEnum::REGULAR,
                'status' => StatusMejaEnum::MAINTENANCE,
                'catatan' => 'Perbaikan karet cushion sudut kanan',
            ],
            [
                'kode_meja' => 'VIP-01',
                'nama_meja' => 'VIP Private Room 01',
                'tipe_meja' => TipeMejaEnum::VIP,
                'status' => StatusMejaEnum::TERSEDIA,
                'catatan' => 'Dilengkapi sofa lounge & smart TV',
            ],
            [
                'kode_meja' => 'MATCH-01',
                'nama_meja' => 'Tournament Arena Table 01',
                'tipe_meja' => TipeMejaEnum::TOURNAMENT,
                'status' => StatusMejaEnum::TERSEDIA,
                'catatan' => 'Meja standar kompetisi 9-ball',
            ],
        ];

        $savedMeja = [];
        foreach ($mejaList as $item) {
            $savedMeja[$item['kode_meja']] = MejaBilliard::query()->create($item);
        }

        // 1. Riwayat Sesi Selesai (Member di Meja VIP-01)
        $sesiSelesai = SesiBilling::query()->create([
            'kode_sesi' => 'SESI-20261201-0001',
            'meja_billiard_id' => $savedMeja['VIP-01']->id,
            'nama_pelanggan' => 'Faathir Madani',
            'no_hp' => '081288990011',
            'is_member' => true,
            'mode_tarif' => 'package',
            'durasi_menit' => 120,
            'waktu_mulai' => now()->subHours(4),
            'waktu_selesai' => now()->subHours(2),
            'status' => StatusSesiEnum::SELESAI,
            'total_sewa_meja' => 153000,
            'total_item_tambahan' => 35000,
            'diskon_total' => 47000,
            'pajak_hiburan' => 18800,
            'grand_total' => 206800,
            'jumlah_bayar' => 250000,
            'kembalian' => 43200,
        ]);

        $sesiSelesai->items()->create([
            'nama_item' => 'Sewa Stik Carbon Cue Cuppa',
            'kategori' => 'stik_sewa',
            'harga_satuan' => 25000,
            'jumlah' => 1,
            'subtotal' => 25000,
        ]);

        $sesiSelesai->items()->create([
            'nama_item' => 'Sarung Tangan Billiard Pro',
            'kategori' => 'aksesoris',
            'harga_satuan' => 10000,
            'jumlah' => 1,
            'subtotal' => 10000,
        ]);

        // 2. Sesi Aktif yang sedang berlangsung pada Meja REG-02
        $sesiAktif = SesiBilling::query()->create([
            'kode_sesi' => 'SESI-20261202-0002',
            'meja_billiard_id' => $savedMeja['REG-02']->id,
            'nama_pelanggan' => 'Farid Zhahir',
            'no_hp' => '085711223344',
            'is_member' => true,
            'mode_tarif' => 'hourly',
            'durasi_menit' => 120,
            'waktu_mulai' => now()->subMinutes(35),
            'waktu_selesai' => null,
            'status' => StatusSesiEnum::AKTIF,
            'total_sewa_meja' => 81000,
            'total_item_tambahan' => 15000,
            'diskon_total' => 9000,
            'pajak_hiburan' => 9600,
            'grand_total' => 105600,
            'jumlah_bayar' => 0,
            'kembalian' => 0,
        ]);

        $sesiAktif->items()->create([
            'nama_item' => 'Kamui Chalk Blue',
            'kategori' => 'aksesoris',
            'harga_satuan' => 15000,
            'jumlah' => 1,
            'subtotal' => 15000,
        ]);
    }
}
