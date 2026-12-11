<?php

namespace App\Http\Requests\Projects;

use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isMentor() ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:5000'],
            'max_team_size' => ['required', 'integer', 'min:1', 'max:10'],
            'difficulty' => ['nullable', Rule::in(Project::DIFFICULTIES)],
            'stack' => ['nullable', 'string', 'max:255'],
            'mvp' => ['nullable', 'string', 'max:5000'],
            'bonus' => ['nullable', 'string', 'max:5000'],
            'status' => ['nullable', Rule::in([Project::STATUS_AVAILABLE, Project::STATUS_ARCHIVED])],
            'extra' => ['nullable', 'array', 'max:10'],
            'extra.*.label' => ['nullable', 'string', 'max:60'],
            'extra.*.value' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Unesite naziv projekta.',
            'description.required' => 'Unesite opis projekta.',
            'max_team_size.required' => 'Unesite maksimalnu veličinu tima.',
            'max_team_size.min' => 'Tim mora imati bar 1 člana.',
            'max_team_size.max' => 'Maksimalna veličina tima je 10.',
            'difficulty.in' => 'Izabrana težina nije ispravna.',
            'extra.max' => 'Najviše 10 dodatnih stavki.',
        ];
    }
}