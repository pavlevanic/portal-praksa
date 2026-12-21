<?php

namespace App\Http\Requests\Meetings;

use Illuminate\Foundation\Http\FormRequest;

class CheckinRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStudent() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $code = preg_replace('/\D/', '', (string) $this->input('code'));

        $this->merge(['code' => $code === '' ? null : $code]);
    }

    public function rules(): array
    {
        return [
            'token' => ['nullable', 'alpha_num', 'size:48', 'required_without:code'],
            'code' => ['nullable', 'digits:6', 'required_without:token'],
        ];
    }

    public function messages(): array
    {
        return [
            'token.required_without' => 'Unesite kod ili skenirajte QR kod.',
            'code.required_without' => 'Unesite kod ili skenirajte QR kod.',
            'code.digits' => 'Kod ima 6 cifara.',
            'token.size' => 'QR kod nije ispravan.',
        ];
    }
}