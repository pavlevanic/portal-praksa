<?php

namespace App\Http\Requests\Logs;

use Illuminate\Foundation\Http\FormRequest;

class StoreInternshipLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', \App\Models\InternshipLog::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'log_date' => ['required', 'date', 'before_or_equal:today'],
            'hours' => ['required', 'numeric', 'min:0.5', 'max:12'],
            'summary' => ['required', 'string', 'max:5000'],
            'learned' => ['required', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'log_date.required' => 'Izaberite datum.',
            'log_date.before_or_equal' => 'Datum ne može biti u budućnosti.',
            'hours.required' => 'Unesite broj sati.',
            'hours.min' => 'Minimalan unos je 0.5 sati.',
            'hours.max' => 'Maksimalan unos je 12 sati.',
            'summary.required' => 'Opišite šta ste radili.',
            'learned.required' => 'Unesite šta ste naučili.',
        ];
    }
}
