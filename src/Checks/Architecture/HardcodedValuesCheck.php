<?php

namespace webopstechnologies\LaravelAutopsy\Checks\Architecture;

use webopstechnologies\LaravelAutopsy\Checks\BaseCheck;

class HardcodedValuesCheck extends BaseCheck
{
    public function run(): array
    {
        return $this->safeRun(function (): array {
            $results = [];
            $patterns = [
                ['regex' => '/["\']sk_live_[a-zA-Z0-9]{20,}["\']/', 'label' => 'Stripe key', 'severity' => 'critical'],
                ['regex' => '/["\']AKIA[A-Z0-9]{16}["\']/', 'label' => 'AWS key', 'severity' => 'critical'],
                ['regex' => '/mysql:\/\/\w+:\w+@/', 'label' => 'DB URI', 'severity' => 'critical'],
                ['regex' => '/["\']https?:\/\/[^"\']{10,}["\']/', 'label' => 'Hardcoded URL', 'severity' => 'info'],
            ];
            $files = array_merge($this->getPhpFiles($this->appPath('Http/Controllers')), $this->getPhpFiles($this->appPath('Services')));
            foreach ($files as $file) {
                foreach ($this->getFileLines($file) as $i => $line) {
                    foreach ($patterns as $pattern) {
                        if (preg_match($pattern['regex'], $line) === 1) {
                            if ($pattern['severity'] === 'critical') {
                                $results[] = $this->critical('ARC020', 'Architecture', 'Hardcoded sensitive value', "{$pattern['label']} detected in source code.", 'Move value to .env/config and rotate credentials if exposed.', $file, $i + 1);
                            } else {
                                $results[] = $this->info('ARC020', 'Architecture', 'Hardcoded URL detected', 'URL literal found in business code.', 'Consider config-driven endpoint values.', $file, $i + 1);
                            }
                        }
                    }
                }
            }
            return $results ?: [$this->pass('ARC020', 'Architecture', 'No obvious hardcoded secrets', 'No known secret signatures detected in inspected files.')];
        }, 'ARC020', 'Architecture', 'Hardcoded values check');
    }
}
