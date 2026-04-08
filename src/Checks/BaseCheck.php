<?php

namespace webopstechnologies\LaravelAutopsy\Checks;

use webopstechnologies\LaravelAutopsy\Result;

abstract class BaseCheck
{
    /** @return array<int, Result> */
    abstract public function run(): array;

    protected function pass(string $id, string $category, string $title, string $description): Result
    {
        return new Result($id, Result::PASS, $category, $title, $description, 'No action required.', null, null, 0);
    }

    protected function critical(string $id, string $category, string $title, string $description, string $recommendation, ?string $file = null, ?int $line = null, int $estimatedFixMinutes = 60): Result
    {
        return new Result($id, Result::CRITICAL, $category, $title, $description, $recommendation, $file, $line, $estimatedFixMinutes);
    }

    protected function warning(string $id, string $category, string $title, string $description, string $recommendation, ?string $file = null, ?int $line = null, int $estimatedFixMinutes = 30): Result
    {
        return new Result($id, Result::WARNING, $category, $title, $description, $recommendation, $file, $line, $estimatedFixMinutes);
    }

    protected function info(string $id, string $category, string $title, string $description, string $recommendation, ?string $file = null, ?int $line = null, int $estimatedFixMinutes = 15): Result
    {
        return new Result($id, Result::INFO, $category, $title, $description, $recommendation, $file, $line, $estimatedFixMinutes);
    }

    protected function safeRun(callable $runner, string $id, string $category, string $name): array
    {
        try {
            return $runner();
        } catch (\Throwable $e) {
            return [
                $this->info(
                    $id,
                    $category,
                    $name . ' failed to execute',
                    $e->getMessage(),
                    'Review this check implementation or run the module manually for additional context.'
                ),
            ];
        }
    }

    protected function basePath(string $path = ''): string
    {
        return base_path($path);
    }

    protected function appPath(string $path = ''): string
    {
        return app_path($path);
    }

    /** @return array<int, string> */
    protected function getPhpFiles(string $directory): array
    {
        if (!is_dir($directory)) {
            return [];
        }

        $files = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ($file->getExtension() === 'php') {
                $files[] = str_replace('\\', '/', $file->getPathname());
            }
        }

        return $files;
    }

    /** @return array<int, string> */
    protected function getFileLines(string $filePath): array
    {
        if (!file_exists($filePath)) {
            return [];
        }

        return file($filePath, FILE_IGNORE_NEW_LINES) ?: [];
    }

    protected function countLines(string $filePath): int
    {
        return count($this->getFileLines($filePath));
    }

    protected function findLineNumber(string $filePath, string $search): ?int
    {
        $lines = $this->getFileLines($filePath);
        foreach ($lines as $i => $line) {
            if (str_contains($line, $search)) {
                return $i + 1;
            }
        }

        return null;
    }
}
