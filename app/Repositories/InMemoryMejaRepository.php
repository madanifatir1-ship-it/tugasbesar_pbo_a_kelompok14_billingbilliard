<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\MejaBilliardRepositoryInterface;
use App\Enums\StatusMejaEnum;
use App\Enums\TipeMejaEnum;
use App\Models\MejaBilliard;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;

/**
 * Implementasi In-Memory Repository untuk pengujian Unit Test murni tanpa ketergantungan database.
 */
final class InMemoryMejaRepository implements MejaBilliardRepositoryInterface
{
    /** @var array<string, MejaBilliard> */
    private array $storage = [];

    private int $autoIncrement = 1;

    public function semuaMeja(?StatusMejaEnum $status = null): Collection
    {
        $items = array_values($this->storage);

        if ($status !== null) {
            $items = array_filter(
                $items,
                static fn (MejaBilliard $meja): bool => $meja->status === $status
            );
        }

        return new Collection(array_values($items));
    }

    public function cariBerdasarkanKode(string $kodeMeja): ?MejaBilliard
    {
        return $this->storage[strtoupper($kodeMeja)] ?? null;
    }

    public function simpanMeja(array $data): MejaBilliard
    {
        $kode = strtoupper((string) $data['kode_meja']);

        $meja = new MejaBilliard();
        $meja->id = $this->autoIncrement++;
        $meja->kode_meja = $kode;
        $meja->nama_meja = (string) $data['nama_meja'];
        $meja->tipe_meja = $data['tipe_meja'] instanceof TipeMejaEnum
            ? $data['tipe_meja']
            : TipeMejaEnum::from((string) $data['tipe_meja']);
        $meja->status = isset($data['status'])
            ? ($data['status'] instanceof StatusMejaEnum ? $data['status'] : StatusMejaEnum::from((string) $data['status']))
            : StatusMejaEnum::TERSEDIA;
        $meja->catatan = $data['catatan'] ?? null;

        $this->storage[$kode] = $meja;

        return $meja;
    }

    public function perbaruiStatus(string $kodeMeja, StatusMejaEnum $statusBaru): MejaBilliard
    {
        $kode = strtoupper($kodeMeja);

        if (!isset($this->storage[$kode])) {
            throw (new ModelNotFoundException())->setModel(MejaBilliard::class, [$kode]);
        }

        $this->storage[$kode]->status = $statusBaru;

        return $this->storage[$kode];
    }
}
