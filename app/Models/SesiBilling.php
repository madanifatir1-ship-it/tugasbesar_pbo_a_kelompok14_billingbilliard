<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\StatusSesiEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SesiBilling extends Model
{
    protected $table = 'sesi_billings';

    protected $fillable = [
        'kode_sesi',
        'meja_billiard_id',
        'nama_pelanggan',
        'no_hp',
        'is_member',
        'mode_tarif',
        'durasi_menit',
        'waktu_mulai',
        'waktu_selesai',
        'status',
        'total_sewa_meja',
        'total_item_tambahan',
        'diskon_total',
        'pajak_hiburan',
        'grand_total',
        'jumlah_bayar',
        'kembalian',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_member' => 'boolean',
            'durasi_menit' => 'integer',
            'waktu_mulai' => 'datetime',
            'waktu_selesai' => 'datetime',
            'status' => StatusSesiEnum::class,
            'total_sewa_meja' => 'integer',
            'total_item_tambahan' => 'integer',
            'diskon_total' => 'integer',
            'pajak_hiburan' => 'integer',
            'grand_total' => 'integer',
            'jumlah_bayar' => 'integer',
            'kembalian' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<MejaBilliard, $this>
     */
    public function meja(): BelongsTo
    {
        return $this->belongsTo(MejaBilliard::class, 'meja_billiard_id');
    }

    /**
     * @return HasMany<ItemTambahanModel, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(ItemTambahanModel::class, 'sesi_billing_id');
    }
}
