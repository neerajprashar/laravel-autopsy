<?php

namespace webopstechnologies\LaravelAutopsy\Checks\Quality;

use webopstechnologies\LaravelAutopsy\Checks\BaseCheck;

class NplusOneCheck extends BaseCheck
{
    public function run(): array
    {
        return $this->safeRun(function (): array {
            $results = [];
            $viewDir = resource_path('views');
            if (is_dir($viewDir)) {
                $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($viewDir, \FilesystemIterator::SKIP_DOTS));
                foreach ($iterator as $file) {
                    $path = str_replace('\\', '/', $file->getPathname());
                    if (!str_ends_with($path, '.blade.php')) {
                        continue;
                    }
                    $lines = $this->getFileLines($path);
                    $inForeach = false;
                    foreach ($lines as $i => $line) {
                        if (preg_match('/@foreach\s*\(/', $line) === 1) {
                            $inForeach = true;
                        }
                        if (str_contains($line, '@endforeach')) {
                            $inForeach = false;
                        }
                        if ($inForeach && preg_match('/\$\w+->\w+->/', $line) === 1) {
                            $results[] = $this->warning('QUA020', 'Code Quality', 'Potential N+1 in Blade loop', 'Relationship-like chained property access found inside @foreach.', 'Eager load relations in query using with().', $path, $i + 1);
                        }
                    }
                }
            }

            return $results ?: [$this->pass('QUA020', 'Code Quality', 'N+1 check passed', 'No obvious relationship access in loops detected.')];
        }, 'QUA020', 'Code Quality', 'N+1 query check');
    }
}
