<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\MejaBilliardRepositoryInterface;
use App\Enums\StatusMejaEnum;
use App\Models\MejaBilliard;
use Illuminate\Support\Collection;

final class EloquentMejaRepository implements MejaBilliardRepositoryInterface
{
    public function semuaMeja(?StatusMejaEnum $status = null): Collection
    {
        $query = MejaBilliard::query()->orderBy('kode_meja');

        if ($status !== null) {
            $query->where('status', $status->value);
        }

        return $query->get();
    }

    public function cariBerdasarkanKode(string $kodeMeja): ?MejaBilliard
    {
        return MejaBilliard::query()
            ->where('kode_meja', strtoupper($kodeMeja))
            ->first();
    }

    public function simpanMeja(array $data): MejaBilliard
    {
        return MejaBilliard::query()->create($data);
    }

    public function perbaruiStatus(string $kodeMeja, StatusMejaEnum $statusBaru): MejaBilliard
    {
        $meja = MejaBilliard::query()
            ->where('kode_meja', strtoupper($kodeMeja))
            ->firstOrFail();

        $meja->update(['status' => $statusBaru]);

        return $meja->fresh();
    }
}
