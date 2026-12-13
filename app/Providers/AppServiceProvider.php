<?php

namespace App\Providers;

use App\Contracts\Pdf\InternshipLogPdfGenerator;
use App\Models\User;
use App\Services\Pdf\DomPdfInternshipLogPdfGenerator;
use App\Services\Pdf\GotenbergInternshipLogPdfGenerator;
use App\Services\Pdf\HtmlInternshipLogPdfGenerator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use App\Services\Pdf\FallbackInternshipLogPdfGenerator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(InternshipLogPdfGenerator::class, function ($app) {
            return match (config('portal.pdf.driver')) {
                'auto' => $app->make(FallbackInternshipLogPdfGenerator::class),
                'gotenberg' => $app->make(GotenbergInternshipLogPdfGenerator::class),
                'dompdf' => $app->make(DomPdfInternshipLogPdfGenerator::class),
                default => $app->make(HtmlInternshipLogPdfGenerator::class),
            };
        });
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Gate::define('access-student', fn (User $user): bool => $user->isStudent());
        Gate::define('access-mentor', fn (User $user): bool => $user->isMentor());
        Gate::define('export-internship-log', function (User $user, User $student): bool {
            if ($user->isMentor()) {
                return $student->isStudent();
            }

            return $user->id === $student->id && $user->isStudent();
        });
    }
}
