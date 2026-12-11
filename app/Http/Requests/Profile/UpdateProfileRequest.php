<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $user = $this->user();

        $rules = [
            'name_cyrillic' => [
                'required',
                'string',
                'max:150',
                'regex:/^[\p{Cyrillic}\s\.\-]+$/u',
                'regex:/^\S+(\s+\S+)+$/u',
            ],
            'index_number' => $user->isStudent()
                ? [
                    'required',
                    'string',
                    'max:30',
                    'regex:/^[\p{L}\p{N}\s\/\-\.]+$/u',
                    Rule::unique('users', 'index_number')->ignore($user->id),
                ]
                : ['prohibited'],
        ];

        if ($user->email === null) {
            $rules['email'] = [
                'required',
                'email:rfc',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'name_cyrillic.required' => 'Unesite ime i prezime.',
            'name_cyrillic.regex' => 'Ime i prezime unesite ćirilicom (npr. Петар Петровић).',
            'name_cyrillic.max' => 'Ime i prezime može imati najviše 150 znakova.',
            'index_number.required' => 'Unesite broj indeksa.',
            'index_number.regex' => 'Broj indeksa sadrži nedozvoljene znakove.',
            'index_number.unique' => 'Ovaj broj indeksa je već unet.',
            'index_number.prohibited' => 'Mentor nema broj indeksa.',
            'email.required' => 'Unesite e-adresu.',
            'email.email' => 'E-adresa nije ispravna.',
            'email.unique' => 'Nalog sa ovom e-adresom već postoji.',
        ];
    }
}