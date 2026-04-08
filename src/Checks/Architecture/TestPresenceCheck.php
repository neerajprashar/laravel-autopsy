<?php

namespace webopstechnologies\LaravelAutopsy\Checks\Architecture;

use webopstechnologies\LaravelAutopsy\Checks\BaseCheck;

class TestPresenceCheck extends BaseCheck
{
    public function run(): array
    {
        return $this->safeRun(function (): array {
            $testsPath = $this->basePath('tests');
            if (!is_dir($testsPath)) {
                return [$this->critical('ARC030', 'Architecture', 'No tests directory found', 'tests/ directory is missing.', 'Create feature and unit tests for critical application flows.', null, null, 120)];
            }

            $count = count($this->getPhpFiles($testsPath));
            if ($count <= 2) {
                return [$this->warning('ARC031', 'Architecture', 'Very few test files found', "Only {$count} test file(s) detected.", 'Increase test coverage for authentication and primary business flows.', null, null, 240)];
            }

            return [$this->pass('ARC030', 'Architecture', 'Test presence check passed', "{$count} test files found.")];
        }, 'ARC030', 'Architecture', 'Test presence check');
    }
}
