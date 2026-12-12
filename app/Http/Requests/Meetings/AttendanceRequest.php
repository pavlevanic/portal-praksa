<?php

namespace App\Http\Requests\Meetings;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isMentor() ?? false;
    }

    public function rules(): array
    {
        return [
            'present' => ['nullable', 'array'],
            'present.*' => ['integer', Rule::exists('users', 'id')->where('role', 'student')],
        ];
    }

    public function messages(): array
    {
        return [
            'present.array' => 'Spisak prisutnih nije ispravan.',
            'present.*.integer' => 'Identifikator studenta nije ispravan.',
            'present.*.exists' => 'Izabrani nalog nije student.',
        ];
    }
}
