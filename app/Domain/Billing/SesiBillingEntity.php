<?php

declare(strict_types=1);

namespace App\Domain\Billing;

use App\Enums\StatusSesiEnum;
use App\Enums\TipeMejaEnum;
use App\Exceptions\SesiBillingSudahSelesaiException;

/**
 * Aggregate Entity Sesi Billing dengan relasi Composition kuat terhadap ItemTambahanBilling.
 * Objek ItemTambahanBilling diciptakan dan dikelola sepenuhnya di dalam siklus hidup SesiBillingEntity.
 */
final class SesiBillingEntity
{
    /** @var array<int, ItemTambahanBilling> */
    private array $items = [];

    public function __construct(
        private readonly string $kodeSesi,
        private readonly string $kodeMeja,
        private readonly TipeMejaEnum $tipeMeja,
        private readonly string $namaPelanggan,
        private readonly bool $isMember,
        private readonly int $durasiMenit,
        private StatusSesiEnum $status = StatusSesiEnum::AKTIF
    ) {}

    public function getKodeSesi(): string
    {
        return $this->kodeSesi;
    }

    public function getKodeMeja(): string
    {
        return $this->kodeMeja;
    }

    public function getTipeMeja(): TipeMejaEnum
    {
        return $this->tipeMeja;
    }

    public function getNamaPelanggan(): string
    {
        return $this->namaPelanggan;
    }

    public function isMember(): bool
    {
        return $this->isMember;
    }

    public function getDurasiMenit(): int
    {
        return $this->durasiMenit;
    }

    public function getStatus(): StatusSesiEnum
    {
        return $this->status;
    }

    /**
     * Composition factory method: instansiasi part ItemTambahanBilling di dalam aggregate root.
     */
    public function tambahItem(string $namaItem, string $kategori, int $hargaSatuan, int $jumlah): ItemTambahanBilling
    {
        if (!$this->status->bisaDitambahItem()) {
            throw new SesiBillingSudahSelesaiException(
                kodeSesi: $this->kodeSesi,
                statusSesi: $this->status->value,
                waktuSelesai: date('Y-m-d H:i:s')
            );
        }

        $item = new ItemTambahanBilling($namaItem, $kategori, $hargaSatuan, $jumlah);
        $this->items[] = $item;

        return $item;
    }

    /**
     * @return array<int, ItemTambahanBilling>
     */
    public function getItems(): array
    {
        return $this->items;
    }

    public function hitungTotalItemTambahan(): int
    {
        $total = 0;
        foreach ($this->items as $item) {
            $total += $item->hitungSubtotal();
        }

        return $total;
    }

    public function hapusSemuaItem(): void
    {
        $this->items = [];
    }

    public function tandaiSelesai(): void
    {
        $this->status = StatusSesiEnum::SELESAI;
    }

    public function __destruct()
    {
        // Siklus hidup komponen item tambahan berakhir bersama entity induknya
        $this->items = [];
    }
}
