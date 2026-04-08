<?php

namespace webopstechnologies\LaravelAutopsy\Checks\Security;

use webopstechnologies\LaravelAutopsy\Checks\BaseCheck;
use webopstechnologies\LaravelAutopsy\Result;

class ComposerAuditCheck extends BaseCheck
{
    public function run(): array
    {
        return $this->safeRun(function (): array {
            $output = @shell_exec('composer audit --format=json --no-interaction 2>NUL');
            if (!$output) {
                return [$this->info('SEC060', 'Security', 'composer audit unavailable', 'Composer audit could not be executed in this environment.', 'Run composer audit manually and patch vulnerable dependencies.')];
            }

            $decoded = json_decode($output, true);
            $advisories = $decoded['advisories'] ?? [];
            if (empty($advisories)) {
                return [$this->pass('SEC060', 'Security', 'No known advisories', 'composer audit returned no advisories.')];
            }

            $results = [];
            foreach ($advisories as $package => $items) {
                foreach ($items as $item) {
                    $sev = strtolower((string) ($item['severity'] ?? 'warning'));
                    $severity = str_contains($sev, 'critical') ? Result::CRITICAL : Result::WARNING;
                    $results[] = new Result(
                        'SEC061',
                        $severity,
                        'Security',
                        "Dependency advisory: {$package}",
                        (string) ($item['title'] ?? 'Known security advisory detected'),
                        'Update package to a patched version and verify lockfile constraints.'
                    );
                }
            }

            return $results;
        }, 'SEC060', 'Security', 'Composer audit check');
    }
}
