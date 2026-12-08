<?php

namespace App\Http\Requests\Teams;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGithubRepoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $team = $this->user()?->currentTeam();

        return $team !== null && ($this->user()?->can('update', $team) ?? false);
    }

    public function rules(): array
    {
        return [
            'github_repo_url' => ['required', 'url', 'max:255', 'regex:/^https:\/\/github\.com\/.+/i'],
        ];
    }

    public function messages(): array
    {
        return [
            'github_repo_url.required' => 'Unesite link ka GitHub repozitorijumu.',
            'github_repo_url.url' => 'Link ka repozitorijumu nije ispravan.',
            'github_repo_url.regex' => 'Link mora da vodi na github.com.',
        ];
    }
}
