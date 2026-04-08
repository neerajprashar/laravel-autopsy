<?php

namespace webopstechnologies\LaravelAutopsy\Checks\Quality;

use webopstechnologies\LaravelAutopsy\Checks\BaseCheck;

class InlineValidationCheck extends BaseCheck
{
    public function run(): array
    {
        return $this->safeRun(function (): array {
            $results = [];
            foreach ($this->getPhpFiles($this->appPath('Http/Controllers')) as $file) {
                foreach ($this->getFileLines($file) as $i => $line) {
                    if (preg_match('/\$request->validate\s*\(/', $line) === 1) {
                        $results[] = $this->info('QUA040', 'Code Quality', 'Inline validation in controller', 'Controller uses $request->validate inline.', 'Use Form Request classes for reusable and testable validation.', $file, $i + 1);
                    }
                }
            }

            return $results ?: [$this->pass('QUA040', 'Code Quality', 'Validation organization check passed', 'No inline request validation calls detected.')];
        }, 'QUA040', 'Code Quality', 'Inline validation check');
    }
}
