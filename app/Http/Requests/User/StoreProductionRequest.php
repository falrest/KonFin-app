<?php

namespace App\Http\Requests\User;

use App\Services\KonveksiService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && ! $this->user()->isAdmin();
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'produk' => ['required', Rule::in(KonveksiService::PRODUCTS)],
            'jumlah' => ['required', 'integer', 'min:1', 'max:9999'],
            'catatan' => ['nullable', 'string', 'max:140'],
            'action' => ['nullable', Rule::in(['send', 'draft'])],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'produk.required' => 'Pilih dulu barangnya: Topi atau Dasi.',
            'produk.in' => 'Pilih dulu barangnya: Topi atau Dasi.',
            'jumlah.required' => 'Isi jumlah barang, minimal 1.',
            'jumlah.integer' => 'Isi jumlah barang, minimal 1.',
            'jumlah.min' => 'Isi jumlah barang, minimal 1.',
        ];
    }
}
