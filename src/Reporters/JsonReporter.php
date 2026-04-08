<?php

namespace webopstechnologies\LaravelAutopsy\Reporters;

use webopstechnologies\LaravelAutopsy\ResultCollection;
use webopstechnologies\LaravelAutopsy\Score;

class JsonReporter
{
    public function generate(ResultCollection $results, int $score): string
    {
        $payload = [
            'meta' => [
                'generated_at' => now()->toIso8601String(),
                'app_name' => config('app.name'),
                'app_url' => config('app.url'),
                'environment' => app()->environment(),
                'laravel_version' => app()->version(),
            ],
            'summary' => [
                'score' => $score,
                'grade' => Score::grade($score),
                'label' => Score::label($score),
                'total_issues' => $results->failures()->count(),
                'critical' => $results->criticals()->count(),
                'warnings' => $results->warnings()->count(),
                'info' => $results->infos()->count(),
                'passed' => $results->passes()->count(),
                'estimated_fix_minutes' => $results->totalEstimatedMinutes(),
            ],
            'results' => $results->all()->map(fn ($r) => $r->toArray())->values()->toArray(),
        ];

        return (string) json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }
}
