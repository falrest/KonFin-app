<?php

namespace App\Http\Requests\User;

use App\Http\Requests\ModalFormRequest;

class UpdatePasswordRequest extends ModalFormRequest
{
    protected function modalId(): string
    {
        return 'modal-password';
    }

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'old_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:6', 'max:100'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'old_password.required' => 'Kata sandi lama harus diisi.',
            'new_password.required' => 'Kata sandi baru minimal 6 karakter.',
            'new_password.min' => 'Kata sandi baru minimal 6 karakter.',
        ];
    }
}
