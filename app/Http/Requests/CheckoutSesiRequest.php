<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutSesiRequest extends FormRequest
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
            'jumlah_bayar' => ['required', 'integer', 'min:0'],
            'mode_tarif' => ['sometimes', 'string', 'in:hourly,package'],
        ];
    }
}
