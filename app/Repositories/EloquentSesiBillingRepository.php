<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\SesiBillingRepositoryInterface;
use App\Domain\Billing\ItemTambahanBilling;
use App\Enums\StatusSesiEnum;
use App\Models\SesiBilling;
use Illuminate\Support\Collection;

final class EloquentSesiBillingRepository implements SesiBillingRepositoryInterface
{
    public function semuaSesi(?StatusSesiEnum $status = null): Collection
    {
        $query = SesiBilling::query()
            ->with(['meja', 'items'])
            ->latest('id');

        if ($status !== null) {
            $query->where('status', $status->value);
        }

        return $query->get();
    }

    public function cariBerdasarkanKodeSesi(string $kodeSesi): ?SesiBilling
    {
        return SesiBilling::query()
            ->with(['meja', 'items'])
            ->where('kode_sesi', strtoupper($kodeSesi))
            ->first();
    }

    public function cariSesiAktifPadaMeja(string $kodeMeja): ?SesiBilling
    {
        return SesiBilling::query()
            ->with(['meja', 'items'])
            ->where('status', StatusSesiEnum::AKTIF->value)
            ->whereHas('meja', static function ($q) use ($kodeMeja): void {
                $q->where('kode_meja', strtoupper($kodeMeja));
            })
            ->first();
    }

    public function buatSesiBaru(array $data): SesiBilling
    {
        $sesi = SesiBilling::query()->create($data);

        return $sesi->load(['meja', 'items']);
    }

    public function tambahItemKeSesi(SesiBilling $sesi, ItemTambahanBilling $item): SesiBilling
    {
        $sesi->items()->create([
            'nama_item' => $item->getNamaItem(),
            'kategori' => $item->getKategori(),
            'harga_satuan' => $item->getHargaSatuan(),
            'jumlah' => $item->getJumlah(),
            'subtotal' => $item->hitungSubtotal(),
        ]);

        $totalItem = (int) $sesi->items()->sum('subtotal');
        $sesi->update(['total_item_tambahan' => $totalItem]);

        return $sesi->fresh(['meja', 'items']);
    }

    public function selesaikanSesi(SesiBilling $sesi, array $dataCheckout): SesiBilling
    {
        $sesi->update($dataCheckout);

        return $sesi->fresh(['meja', 'items']);
    }
}
