<?php

namespace App\Services\Pdf;

use App\Contracts\Pdf\InternshipLogPdfGenerator;
use App\Exceptions\PdfGenerationException;
use App\Models\User;

class DomPdfInternshipLogPdfGenerator implements InternshipLogPdfGenerator
{
    public function generate(User $student): string
    {
        if (! class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            throw new PdfGenerationException(
                'PDF biblioteka nije instalirana. Pokrenite composer require barryvdh/laravel-dompdf i podesite PDF_DRIVER=dompdf.'
            );
        }

        $html = InternshipLogReport::for($student)->html('dompdf');

        return \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html)->output();
    }

    public function contentType(): string
    {
        return 'application/pdf';
    }

    public function filename(User $student): string
    {
        return 'dnevnik-prakse-'.$student->github_username.'.pdf';
    }
}
