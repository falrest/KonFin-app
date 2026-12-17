<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

/**
 * Base FormRequest untuk form di dalam modal agar error validasi membuka kembali modal terkait.
 */
abstract class ModalFormRequest extends FormRequest
{
    /** @var string */
    protected $errorBag = 'modal';

    abstract protected function modalId(): string;

    protected function failedValidation(Validator $validator): void
    {
        $this->session()->flash('open_modal', $this->modalId());

        throw (new ValidationException($validator))
            ->errorBag($this->errorBag)
            ->redirectTo($this->getRedirectUrl());
    }
}
