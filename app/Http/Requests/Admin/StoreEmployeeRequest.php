<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\ModalFormRequest;
use App\Services\KonveksiService;
use Illuminate\Validation\Rule;

class StoreEmployeeRequest extends ModalFormRequest
{
    protected function modalId(): string
    {
        return 'modal-add-employee';
    }

    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6', 'max:100'],
            'produk' => ['required', Rule::in(KonveksiService::PRODUCTS)],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama karyawan wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah dipakai.',
            'password.min' => 'Password minimal 6 karakter.',
            'produk.required' => 'Produk wajib dipilih.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('username')) {
            $this->merge(['username' => strtolower(trim((string) $this->input('username')))]);
        }
    }
}
