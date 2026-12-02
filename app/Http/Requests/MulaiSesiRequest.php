<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MulaiSesiRequest extends FormRequest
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
            'kode_meja' => ['required', 'string', 'max:20'],
            'nama_pelanggan' => ['required', 'string', 'max:120'],
            'no_hp' => ['nullable', 'string', 'max:25'],
            'is_member' => ['sometimes', 'boolean'],
            'mode_tarif' => ['sometimes', 'string', 'in:hourly,package'],
            'durasi_menit' => ['required', 'integer', 'min:1'],
        ];
    }
}
