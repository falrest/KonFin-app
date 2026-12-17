<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class VerifyProductionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $production = $this->route('production');
        $max = is_object($production) ? (int) $production->jumlah : 999999;

        return [
            'fisik' => ['required', 'integer', 'min:0', 'max:'.$max],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'fisik.required' => 'Isi dulu jumlah fisik yang diterima.',
            'fisik.integer' => 'Jumlah fisik harus angka bulat, minimal 0.',
            'fisik.min' => 'Jumlah fisik harus angka bulat, minimal 0.',
            'fisik.max' => 'Jumlah fisik tidak boleh lebih besar dari yang dicatat.',
        ];
    }
}
