<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\MejaBilliardRepositoryInterface;
use App\Enums\StatusMejaEnum;
use App\Enums\TipeMejaEnum;
use App\Models\MejaBilliard;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;

final class MejaBilliardService
{
    public function __construct(
        private readonly MejaBilliardRepositoryInterface $mejaRepository
    ) {}

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function daftarSemuaMeja(?string $filterStatus = null): Collection
    {
        $statusEnum = $filterStatus !== null ? StatusMejaEnum::from($filterStatus) : null;

        return $this->mejaRepository
            ->semuaMeja($statusEnum)
            ->map(fn (MejaBilliard $meja): array => $this->formatMeja($meja));
    }

    /**
     * @return array<string, mixed>
     */
    public function detailMeja(string $kodeMeja): array
    {
        $meja = $this->mejaRepository->cariBerdasarkanKode($kodeMeja);

        if ($meja === null) {
            throw (new ModelNotFoundException())->setModel(MejaBilliard::class, [$kodeMeja]);
        }

        return $this->formatMeja($meja);
    }

    /**
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    public function tambahMejaBaru(array $payload): array
    {
        $tipeEnum = TipeMejaEnum::from((string) $payload['tipe_meja']);

        $meja = $this->mejaRepository->simpanMeja([
            'kode_meja' => strtoupper((string) $payload['kode_meja']),
            'nama_meja' => (string) $payload['nama_meja'],
            'tipe_meja' => $tipeEnum,
            'status' => StatusMejaEnum::TERSEDIA,
            'catatan' => $payload['catatan'] ?? null,
        ]);

        return $this->formatMeja($meja);
    }

    /**
     * @return array<string, mixed>
     */
    public function ubahStatusMeja(string $kodeMeja, string $statusBaru): array
    {
        $statusEnum = StatusMejaEnum::from($statusBaru);
        $meja = $this->mejaRepository->perbaruiStatus($kodeMeja, $statusEnum);

        return $this->formatMeja($meja);
    }

    /**
     * @return array<string, mixed>
     */
    public function formatMeja(MejaBilliard $meja): array
    {
        return [
            'id' => $meja->id,
            'kode_meja' => $meja->kode_meja,
            'nama_meja' => $meja->nama_meja,
            'tipe_meja' => $meja->tipe_meja->value,
            'tarif_per_jam' => $meja->tipe_meja->tarifPerJam(),
            'minimal_durasi_menit' => $meja->tipe_meja->minimalMenit(),
            'fasilitas' => $meja->tipe_meja->fasilitas(),
            'status' => $meja->status->value,
            'bisa_dipakai' => $meja->status->bisaDipakai(),
            'deskripsi_status' => $meja->status->deskripsi(),
            'catatan' => $meja->catatan,
        ];
    }
}
