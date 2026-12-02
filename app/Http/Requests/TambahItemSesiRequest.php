<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TambahItemSesiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama_item' => ['required', 'string', 'max:100'],
            'kategori' => ['sometimes', 'string', 'in:aksesoris,stik_sewa,makanan_minuman'],
            'harga_satuan' => ['required', 'integer', 'min:1000'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:50'],
        ];
    }
}
