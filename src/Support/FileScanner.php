<?php

namespace webopstechnologies\LaravelAutopsy\Support;

class FileScanner
{
    /** @return array<int, string> */
    public function filesByExtension(string $directory, string $extension): array
    {
        if (!is_dir($directory)) {
            return [];
        }

        $files = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if (strtolower($file->getExtension()) === strtolower($extension)) {
                $files[] = str_replace('\\', '/', $file->getPathname());
            }
        }

        return $files;
    }
}
