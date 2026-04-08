<?php

namespace webopstechnologies\LaravelAutopsy\Checks\Quality;

use webopstechnologies\LaravelAutopsy\Checks\BaseCheck;

class RawDbInViewCheck extends BaseCheck
{
    public function run(): array
    {
        return $this->safeRun(function (): array {
            $results = [];
            $viewDir = resource_path('views');
            if (!is_dir($viewDir)) {
                return [$this->pass('QUA030', 'Code Quality', 'Views directory missing', 'No Blade views found to inspect.')];
            }
            $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($viewDir, \FilesystemIterator::SKIP_DOTS));
            foreach ($iterator as $file) {
                $path = str_replace('\\', '/', $file->getPathname());
                if (!str_ends_with($path, '.blade.php')) {
                    continue;
                }
                foreach ($this->getFileLines($path) as $i => $line) {
                    if (preg_match('/DB::|::where\(|::find\(|::all\(|->get\(\)|->first\(/', $line) === 1) {
                        $results[] = $this->critical('QUA030', 'Code Quality', 'Database access in Blade view', 'View contains query-like expression.', 'Move data access to controller/service and pass prepared data to the view.', $path, $i + 1);
                    }
                }
            }

            return $results ?: [$this->pass('QUA030', 'Code Quality', 'No DB calls in views', 'No obvious DB query patterns found in Blade templates.')];
        }, 'QUA030', 'Code Quality', 'Raw DB in view check');
    }
}
