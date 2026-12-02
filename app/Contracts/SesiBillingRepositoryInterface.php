<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Domain\Billing\ItemTambahanBilling;
use App\Enums\StatusSesiEnum;
use App\Models\SesiBilling;
use Illuminate\Support\Collection;

interface SesiBillingRepositoryInterface
{
    /**
     * @return Collection<int, SesiBilling>
     */
    public function semuaSesi(?StatusSesiEnum $status = null): Collection;

    public function cariBerdasarkanKodeSesi(string $kodeSesi): ?SesiBilling;

    public function cariSesiAktifPadaMeja(string $kodeMeja): ?SesiBilling;

    /**
     * @param array<string, mixed> $data
     */
    public function buatSesiBaru(array $data): SesiBilling;

    public function tambahItemKeSesi(SesiBilling $sesi, ItemTambahanBilling $item): SesiBilling;

    /**
     * @param array<string, mixed> $dataCheckout
     */
    public function selesaikanSesi(SesiBilling $sesi, array $dataCheckout): SesiBilling;
}
