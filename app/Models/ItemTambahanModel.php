<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemTambahanModel extends Model
{
    protected $table = 'item_tambahans';

    protected $fillable = [
        'sesi_billing_id',
        'nama_item',
        'kategori',
        'harga_satuan',
        'jumlah',
        'subtotal',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga_satuan' => 'integer',
            'jumlah' => 'integer',
            'subtotal' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<SesiBilling, $this>
     */
    public function sesiBilling(): BelongsTo
    {
        return $this->belongsTo(SesiBilling::class, 'sesi_billing_id');
    }
}
