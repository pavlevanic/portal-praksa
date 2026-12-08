<?php

namespace App\Contracts\Pdf;

use App\Models\User;

interface InternshipLogPdfGenerator
{
    public function generate(User $student): string;

    public function contentType(): string;

    public function filename(User $student): string;
}
