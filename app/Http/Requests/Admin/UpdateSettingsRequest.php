<?php

namespace App\Http\Requests\Admin;

use App\Services\KonveksiService;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $rules = [
            'businessName' => ['required', 'string', 'max:100'],
            'rates' => ['required', 'array'],
        ];

        foreach (KonveksiService::PRODUCTS as $product) {
            $rules['rates.'.$product] = ['required', 'numeric', 'min:1'];
        }

        return $rules;
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'businessName.required' => 'Nama usaha harus diisi.',
            'rates.*.min' => 'Tarif harus lebih dari 0.',
        ];
    }
}
