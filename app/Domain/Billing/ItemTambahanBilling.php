<?php

declare(strict_types=1);

namespace App\Domain\Billing;

final class ItemTambahanBilling
{
    public function __construct(
        private readonly string $namaItem,
        private readonly string $kategori,
        private readonly int $hargaSatuan,
        private readonly int $jumlah
    ) {}

    public function getNamaItem(): string
    {
        return $this->namaItem;
    }

    public function getKategori(): string
    {
        return $this->kategori;
    }

    public function getHargaSatuan(): int
    {
        return $this->hargaSatuan;
    }

    public function getJumlah(): int
    {
        return $this->jumlah;
    }

    public function hitungSubtotal(): int
    {
        return $this->hargaSatuan * $this->jumlah;
    }

    /**
     * @return array<string, int|string>
     */
    public function toArray(): array
    {
        return [
            'nama_item' => $this->namaItem,
            'kategori' => $this->kategori,
            'harga_satuan' => $this->hargaSatuan,
            'jumlah' => $this->jumlah,
            'subtotal' => $this->hitungSubtotal(),
        ];
    }
}
