<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\StatusMejaEnum;
use App\Enums\TipeMejaEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MejaBilliard extends Model
{
    protected $table = 'meja_billiards';

    protected $fillable = [
        'kode_meja',
        'nama_meja',
        'tipe_meja',
        'status',
        'catatan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tipe_meja' => TipeMejaEnum::class,
            'status' => StatusMejaEnum::class,
        ];
    }

    /**
     * @return HasMany<SesiBilling, $this>
     */
    public function sesiBillings(): HasMany
    {
        return $this->hasMany(SesiBilling::class, 'meja_billiard_id');
    }
}
