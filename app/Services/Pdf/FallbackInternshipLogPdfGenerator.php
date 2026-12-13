<?php

namespace App\Services\Pdf;

use App\Contracts\Pdf\InternshipLogPdfGenerator;
use App\Exceptions\PdfGenerationException;
use App\Models\User;

class FallbackInternshipLogPdfGenerator implements InternshipLogPdfGenerator
{
    public function __construct(
        private GotenbergInternshipLogPdfGenerator $primary,
        private DomPdfInternshipLogPdfGenerator $fallback,
    ) {}

    public function generate(User $student): string
    {
        try {
            return $this->primary->generate($student);
        } catch (PdfGenerationException $exception) {
            report($exception);

            return $this->fallback->generate($student);
        }
    }

    public function contentType(): string
    {
        return 'application/pdf';
    }

    public function filename(User $student): string
    {
        return $this->fallback->filename($student);
    }
}