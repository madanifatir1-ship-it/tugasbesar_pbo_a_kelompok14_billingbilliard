<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Enums\StatusMejaEnum;
use App\Models\MejaBilliard;
use Illuminate\Support\Collection;

interface MejaBilliardRepositoryInterface
{
    /**
     * @return Collection<int, MejaBilliard>
     */
    public function semuaMeja(?StatusMejaEnum $status = null): Collection;

    public function cariBerdasarkanKode(string $kodeMeja): ?MejaBilliard;

    /**
     * @param array<string, mixed> $data
     */
    public function simpanMeja(array $data): MejaBilliard;

    public function perbaruiStatus(string $kodeMeja, StatusMejaEnum $statusBaru): MejaBilliard;
}
