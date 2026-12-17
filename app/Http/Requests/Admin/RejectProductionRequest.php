<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\ModalFormRequest;
use App\Models\Production;

class RejectProductionRequest extends ModalFormRequest
{
    protected function modalId(): string
    {
        $production = $this->route('production');
        $code = $production instanceof Production ? $production->code : (string) $production;

        return 'modal-reject-'.$code;
    }

    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'alasan' => ['required', 'string', 'min:3', 'max:500'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'alasan.required' => 'Tulis alasan penolakan.',
            'alasan.min' => 'Alasan penolakan terlalu singkat.',
        ];
    }
}
