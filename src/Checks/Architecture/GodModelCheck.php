<?php

namespace webopstechnologies\LaravelAutopsy\Checks\Architecture;

use webopstechnologies\LaravelAutopsy\Checks\BaseCheck;

class GodModelCheck extends BaseCheck
{
    public function run(): array
    {
        return $this->safeRun(function (): array {
            $results = [];
            foreach ($this->getPhpFiles($this->appPath('Models')) as $file) {
                $lines = $this->countLines($file);
                if ($lines >= 500) {
                    $results[] = $this->critical('ARC040', 'Architecture', 'God model detected', basename($file) . " has {$lines} lines.", 'Extract business logic to services/observers and keep model focused.', $file, null, 180);
                } elseif ($lines >= 300) {
                    $results[] = $this->warning('ARC041', 'Architecture', 'Large model detected', basename($file) . " has {$lines} lines.", 'Refactor to avoid model becoming central logic dump.', $file, null, 60);
                }
            }

            return $results ?: [$this->pass('ARC040', 'Architecture', 'Model size check passed', 'No oversized models detected.')];
        }, 'ARC040', 'Architecture', 'God model check');
    }
}
