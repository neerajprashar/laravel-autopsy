<?php

namespace webopstechnologies\LaravelAutopsy\Checks\Performance;

use webopstechnologies\LaravelAutopsy\Checks\BaseCheck;

class ModelAllCheck extends BaseCheck
{
    public function run(): array
    {
        return $this->safeRun(function (): array {
            $results = [];
            $files = array_merge($this->getPhpFiles($this->appPath('Http/Controllers')), $this->getPhpFiles($this->appPath('Services')));
            foreach ($files as $file) {
                foreach ($this->getFileLines($file) as $i => $line) {
                    if (preg_match('/\w+::all\(\)/', $line) === 1) {
                        $results[] = $this->warning('PER010', 'Performance', 'Model::all() usage detected', 'Unbounded full-table load may impact memory and response time.', 'Use paginate(), chunk(), cursor(), or constrained select().', $file, $i + 1, 15);
                    }
                }
            }
            return $results ?: [$this->pass('PER010', 'Performance', 'Model::all() check passed', 'No Model::all() usage detected in controllers/services.')];
        }, 'PER010', 'Performance', 'Model all check');
    }
}
