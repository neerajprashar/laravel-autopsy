<?php

namespace webopstechnologies\LaravelAutopsy\Support;

class PhpFileParser
{
    /** @return array<int, array{line:int,text:string}> */
    public function findPatternInFile(string $filePath, string $regex): array
    {
        if (!file_exists($filePath)) {
            return [];
        }

        $lines = file($filePath, FILE_IGNORE_NEW_LINES) ?: [];
        $matches = [];
        foreach ($lines as $idx => $line) {
            if (preg_match($regex, $line) === 1) {
                $matches[] = ['line' => $idx + 1, 'text' => $line];
            }
        }

        return $matches;
    }
}
