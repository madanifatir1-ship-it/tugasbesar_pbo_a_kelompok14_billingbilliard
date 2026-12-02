<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMejaRequest extends FormRequest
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
            'kode_meja' => ['required', 'string', 'max:20', 'unique:meja_billiards,kode_meja'],
            'nama_meja' => ['required', 'string', 'max:100'],
            'tipe_meja' => ['required', 'string', 'in:regular,vip,tournament'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ];
    }
}
