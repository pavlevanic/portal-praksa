<?php

namespace App\Http\Requests\Teams;

use Illuminate\Foundation\Http\FormRequest;

class AddTeamMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStudent() ?? false;
    }

    public function rules(): array
    {
        return [
            'github_username' => ['required', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'github_username.required' => 'Unesite GitHub korisničko ime kolege.',
        ];
    }
}