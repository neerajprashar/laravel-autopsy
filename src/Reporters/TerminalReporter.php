<?php

namespace webopstechnologies\LaravelAutopsy\Reporters;

use Illuminate\Console\Command;
use webopstechnologies\LaravelAutopsy\Result;
use webopstechnologies\LaravelAutopsy\ResultCollection;

class TerminalReporter
{
    public function __construct(private Command $command)
    {
    }

    public function render(ResultCollection $results, int $score, string $grade, string $label): void
    {
        $colors = [
            Result::CRITICAL => 'red',
            Result::WARNING => 'yellow',
            Result::INFO => 'blue',
            Result::PASS => 'green',
        ];
        $icons = [
            Result::CRITICAL => 'X',
            Result::WARNING => '!',
            Result::INFO => 'i',
            Result::PASS => '+',
        ];

        foreach ($results->byCategory() as $category => $items) {
            $this->command->line('');
            $this->command->line("  <options=bold>{$category}</>");
            foreach ($items as $result) {
                $color = $colors[$result->severity] ?? 'white';
                $icon = $icons[$result->severity] ?? '-';
                $this->command->line("  <fg={$color}>{$icon}</> {$result->title}");
                if (!$result->isPass()) {
                    $this->command->line("     {$result->description}");
                    $this->command->line("     Fix: {$result->recommendation}");
                    if ($result->file) {
                        $line = $result->line ? ':' . $result->line : '';
                        $this->command->line("     File: {$result->file}{$line}");
                    }
                }
            }
        }

        $this->command->line('');
        $this->command->line("Score: {$score}/100 ({$grade} - {$label})");
        $this->command->line(
            'Critical: ' . $results->criticals()->count() .
            ' | Warning: ' . $results->warnings()->count() .
            ' | Info: ' . $results->infos()->count() .
            ' | Pass: ' . $results->passes()->count()
        );
        $this->command->line('Estimated remediation: ' . round($results->totalEstimatedMinutes() / 60, 1) . 'h');
    }
}
