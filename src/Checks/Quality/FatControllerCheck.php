<?php

namespace webopstechnologies\LaravelAutopsy\Checks\Quality;

use webopstechnologies\LaravelAutopsy\Checks\BaseCheck;

class FatControllerCheck extends BaseCheck
{
    public function run(): array
    {
        return $this->safeRun(function (): array {
            $results = [];
            $files = $this->getPhpFiles($this->appPath('Http/Controllers'));
            foreach ($files as $file) {
                $lineCount = $this->countLines($file);
                if ($lineCount >= 400) {
                    $results[] = $this->critical('QUA002', 'Code Quality', 'Controller file too large', basename($file) . " has {$lineCount} lines.", 'Split by feature/resource and extract logic to services.', $file);
                }
                foreach ($this->extractMethodLineCounts($this->getFileLines($file)) as $method => $size) {
                    if ($size >= 100) {
                        $results[] = $this->critical('QUA001', 'Code Quality', "Fat controller method {$method}()", "Method length is {$size} lines.", 'Extract business logic into a dedicated service class.', $file, null, 120);
                    } elseif ($size >= 50) {
                        $results[] = $this->warning('QUA001', 'Code Quality', "Long controller method {$method}()", "Method length is {$size} lines.", 'Refactor to keep methods focused and shorter.', $file, null, 60);
                    }
                }
            }

            return $results ?: [$this->pass('QUA001', 'Code Quality', 'Controller size check passed', 'No large controller methods detected.')];
        }, 'QUA001', 'Code Quality', 'Fat controller check');
    }

    /** @return array<string,int> */
    private function extractMethodLineCounts(array $lines): array
    {
        $methods = [];
        $current = null;
        $start = 0;
        $depth = 0;
        foreach ($lines as $i => $line) {
            if (preg_match('/^\s*(public|protected|private)\s+function\s+(\w+)\s*\(/', $line, $m) === 1) {
                $current = $m[2];
                $start = $i;
                $depth = 0;
            }
            if ($current !== null) {
                $depth += substr_count($line, '{');
                $depth -= substr_count($line, '}');
                if ($depth <= 0 && $i > $start) {
                    $methods[$current] = $i - $start;
                    $current = null;
                }
            }
        }
        return $methods;
    }
}
