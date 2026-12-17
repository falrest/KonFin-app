<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\ModalFormRequest;
use App\Services\KonveksiService;
use Illuminate\Validation\Rule;

class StoreBudgetRequest extends ModalFormRequest
{
    protected function modalId(): string
    {
        return 'modal-budget-create';
    }

    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'kategori' => ['required', 'string', Rule::in(KonveksiService::EXPENSE_CATEGORIES)],
            'nominal' => ['required', 'numeric', 'min:1'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'kategori.required' => 'Kategori anggaran wajib dipilih.',
            'nominal.required' => 'Nominal anggaran harus lebih dari 0.',
            'nominal.min' => 'Nominal anggaran harus lebih dari 0.',
        ];
    }
}
