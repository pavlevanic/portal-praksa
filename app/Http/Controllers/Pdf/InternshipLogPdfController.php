<?php

namespace App\Http\Controllers\Pdf;

use App\Contracts\Pdf\InternshipLogPdfGenerator;
use App\Exceptions\PdfGenerationException;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class InternshipLogPdfController extends Controller
{
    public function show(Request $request, InternshipLogPdfGenerator $generator): Response|RedirectResponse
    {
        return $this->download($request->user(), $generator);
    }

    public function showForMentor(User $student, InternshipLogPdfGenerator $generator): Response|RedirectResponse
    {
        abort_unless($student->isStudent(), 404);

        $this->authorize('export-internship-log', $student);

        return $this->download($student, $generator);
    }

    private function download(User $student, InternshipLogPdfGenerator $generator): Response|RedirectResponse
    {
        $this->authorize('export-internship-log', $student);

        try {
            $content = $generator->generate($student);
        } catch (PdfGenerationException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return response($content, 200, [
            'Content-Type' => $generator->contentType(),
            'Content-Disposition' => 'inline; filename="'.$generator->filename($student).'"',
        ]);
    }
}
