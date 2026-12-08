<?php

namespace App\Services\Pdf;

use App\Contracts\Pdf\InternshipLogPdfGenerator;
use App\Models\User;

class HtmlInternshipLogPdfGenerator implements InternshipLogPdfGenerator
{
    public function generate(User $student): string
    {
        return InternshipLogReport::for($student)->html();
    }

    public function contentType(): string
    {
        return 'text/html; charset=UTF-8';
    }

    public function filename(User $student): string
    {
        return 'dnevnik-prakse-'.$student->github_username.'.html';
    }
}
