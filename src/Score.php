<?php

namespace webopstechnologies\LaravelAutopsy;

class Score
{
    public static function calculate(ResultCollection $results): int
    {
        $score = 100;
        $score -= $results->criticals()->count() * 15;
        $score -= $results->warnings()->count() * 5;
        $score -= $results->infos()->count();

        return max(0, min(100, $score));
    }

    public static function grade(int $score): string
    {
        return match (true) {
            $score >= 90 => 'A',
            $score >= 75 => 'B',
            $score >= 60 => 'C',
            $score >= 40 => 'D',
            default => 'F',
        };
    }

    public static function label(int $score): string
    {
        return match (true) {
            $score >= 90 => 'Excellent',
            $score >= 75 => 'Good',
            $score >= 60 => 'Needs Attention',
            $score >= 40 => 'Poor',
            default => 'Critical Risk',
        };
    }
}
