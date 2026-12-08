<?php

namespace App\Services\Pdf;

use App\Contracts\Pdf\InternshipLogPdfGenerator;
use App\Exceptions\PdfGenerationException;
use App\Models\User;
use Illuminate\Support\Facades\Http;

class GotenbergInternshipLogPdfGenerator implements InternshipLogPdfGenerator
{
    public function generate(User $student): string
    {
        $html = InternshipLogReport::for($student)->html();
        $url = rtrim((string) config('portal.pdf.gotenberg_url'), '/').'/forms/chromium/convert/html';

        $response = Http::timeout(30)
            ->attach('files', $html, 'index.html')
            ->post($url);

        if ($response->failed()) {
            throw new PdfGenerationException('Generisanje PDF izveštaja nije uspelo.');
        }

        return $response->body();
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
