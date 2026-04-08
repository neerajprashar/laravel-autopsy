<?php

namespace webopstechnologies\LaravelAutopsy\Reporters;

use webopstechnologies\LaravelAutopsy\ResultCollection;
use webopstechnologies\LaravelAutopsy\Score;

class PdfReporter
{
    public function generate(ResultCollection $results, int $score, string $brand, string $outputPath): void
    {
        $html = view('autopsy::pdf-report', [
            'results' => $results,
            'score' => $score,
            'grade' => Score::grade($score),
            'label' => Score::label($score),
            'brand' => $brand,
            'appName' => config('app.name'),
            'appUrl' => config('app.url'),
            'generatedAt' => now()->format('d M Y, H:i'),
            'criticals' => $results->criticals(),
            'warnings' => $results->warnings(),
            'infos' => $results->infos(),
            'passes' => $results->passes(),
            'byCategory' => $results->byCategory(),
            'totalMinutes' => $results->totalEstimatedMinutes(),
        ])->render();

        $pdf = app('dompdf.wrapper');
        $pdf->loadHTML($html);
        $pdf->setPaper('A4', 'portrait');
        $pdf->save($outputPath);
    }
}
