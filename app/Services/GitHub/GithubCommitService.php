<?php

namespace App\Services\GitHub;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class GithubCommitService
{
    public function latest(?string $repoUrl, int $limit = 10): array
    {
        if ($repoUrl === null || trim($repoUrl) === '') {
            return $this->result(null, 'Tim još nije uneo link ka repozitorijumu.');
        }

        $parsed = $this->parse($repoUrl);

        if ($parsed === null) {
            return $this->result(null, 'Link ka repozitorijumu nije prepoznat.');
        }

        [$owner, $repo] = $parsed;
        $key = "github.commits.{$owner}/{$repo}.{$limit}";

        $cached = Cache::get($key);

        if ($cached !== null) {
            return $cached;
        }

        $result = $this->fetch($owner, $repo, $limit);

        Cache::put($key, $result, $result['error'] ? now()->addMinute() : now()->addMinutes(5));

        return $result;
    }

    private function fetch(string $owner, string $repo, int $limit): array
    {
        $slug = "{$owner}/{$repo}";

        try {
            $request = Http::withHeaders([
                'Accept' => 'application/vnd.github+json',
                'X-GitHub-Api-Version' => '2022-11-28',
                'User-Agent' => 'portal-za-strucnu-praksu',
            ])->connectTimeout(3)->timeout(8);

            if ($token = config('services.github.api_token')) {
                $request = $request->withToken($token);
            }

            $response = $request->get("https://api.github.com/repos/{$slug}/commits", ['per_page' => $limit]);
        } catch (ConnectionException) {
            return $this->result($slug, 'GitHub trenutno nije dostupan.');
        }

        $status = $response->status();

        if (! $response->successful()) {
            return $this->result($slug, match (true) {
                $status === 404 => 'Repozitorijum nije pronađen ili nije javan.',
                $status === 409 => 'Repozitorijum je prazan.',
                in_array($status, [403, 429], true) && $response->header('X-RateLimit-Remaining') === '0'
                    => 'GitHub je ograničio broj zahteva. Pokušajte kasnije.',
                $status === 403 => 'GitHub je odbio pristup repozitorijumu.',
                default => "GitHub je vratio grešku ({$status}).",
            });
        }

        $commits = collect($response->json())->map(fn (array $item) => [
            'sha' => substr($item['sha'], 0, 7),
            'message' => Str::of($item['commit']['message'] ?? '')->before("\n")->limit(90)->toString(),
            'author' => $item['author']['login'] ?? ($item['commit']['author']['name'] ?? 'nepoznat'),
            'avatar' => $item['author']['avatar_url'] ?? null,
            'date' => Carbon::parse($item['commit']['author']['date'] ?? now())
                ->timezone(config('app.timezone'))
                ->format('d.m.Y. H:i'),
            'url' => $item['html_url'] ?? null,
        ])->all();

        return $this->result($slug, null, $commits);
    }

    private function parse(string $url): ?array
    {
        $pattern = '~^https://github\.com/([A-Za-z0-9_.-]+)/([A-Za-z0-9_.-]+?)(?:\.git)?(?:[/?#].*)?$~i';

        if (! preg_match($pattern, trim($url), $m)) {
            return null;
        }

        return [$m[1], $m[2]];
    }

    private function result(?string $slug, ?string $error, array $commits = []): array
    {
        return [
            'repo' => $slug,
            'url' => $slug ? "https://github.com/{$slug}" : null,
            'commits' => $commits,
            'error' => $error,
        ];
    }
}