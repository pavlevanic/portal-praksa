<?php

namespace App\Http\Requests\Meetings;

use Illuminate\Foundation\Http\FormRequest;

class MeetingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isMentor() ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Unesite naziv termina.',
            'title.string' => 'Naziv termina nije ispravan.',
            'title.max' => 'Naziv može imati najviše 150 karaktera.',
            'starts_at.required' => 'Unesite početak termina.',
            'starts_at.date' => 'Početak termina nije ispravan datum.',
            'ends_at.required' => 'Unesite kraj termina.',
            'ends_at.date' => 'Kraj termina nije ispravan datum.',
            'ends_at.after' => 'Kraj termina mora biti posle početka.',
        ];
    }
}
