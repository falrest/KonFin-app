<?php

namespace App\Http\Requests\Admin;

use App\Enums\TransactionType;
use App\Http\Requests\ModalFormRequest;
use App\Services\KonveksiService;
use Illuminate\Validation\Rule;

class StoreTransactionRequest extends ModalFormRequest
{
    protected function modalId(): string
    {
        return $this->input('jenis') === TransactionType::Income->value
            ? 'modal-add-in'
            : 'modal-add-out';
    }

    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $jenis = $this->input('jenis');

        return [
            'tanggal' => ['required', 'date'],
            'jenis' => ['required', Rule::in(TransactionType::values())],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'label' => [
                'required',
                'string',
                'max:100',
                Rule::when(
                    $jenis === TransactionType::Income->value,
                    Rule::in(KonveksiService::INCOME_SOURCES)
                ),
                Rule::when(
                    $jenis === TransactionType::Expense->value,
                    Rule::in(KonveksiService::EXPENSE_CATEGORIES)
                ),
            ],
            'nominal' => ['required', 'numeric', 'min:1'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'tanggal.required' => 'Tanggal wajib diisi.',
            'jenis.required' => 'Jenis transaksi wajib dipilih.',
            'label.required' => 'Kategori atau sumber wajib diisi.',
            'label.in' => 'Pilih sumber atau kategori dari daftar yang tersedia.',
            'nominal.required' => 'Nominal harus lebih dari 0.',
            'nominal.min' => 'Nominal harus lebih dari 0.',
        ];
    }
}
