<?php

namespace App\Http\Requests\Logs;

class UpdateInternshipLogRequest extends StoreInternshipLogRequest
{
    public function authorize(): bool
    {
        $log = $this->route('log');

        return $log !== null && $log->user_id === $this->user()?->id;
    }
}