<?php

namespace webopstechnologies\LaravelAutopsy\Checks\Architecture;

use webopstechnologies\LaravelAutopsy\Checks\BaseCheck;

class RouteOrganizationCheck extends BaseCheck
{
    public function run(): array
    {
        return $this->safeRun(function (): array {
            $results = [];
            foreach ([$this->basePath('routes/web.php'), $this->basePath('routes/api.php')] as $file) {
                if (!file_exists($file)) {
                    continue;
                }
                $lines = $this->countLines($file);
                if ($lines >= 300) {
                    $results[] = $this->warning('ARC050', 'Architecture', 'Large route file', basename($file) . " has {$lines} lines.", 'Split routes by feature and include them from RouteServiceProvider.', $file);
                }
                $content = (string) file_get_contents($file);
                $closures = preg_match_all('/Route::\w+\([^,]+,\s*function\s*\(/', $content);
                if ($closures >= 5) {
                    $results[] = $this->info('ARC051', 'Architecture', 'Many route closures detected', basename($file) . " includes {$closures} closure routes.", 'Move route logic to controller methods to improve route caching.', $file);
                }
            }

            return $results ?: [$this->pass('ARC050', 'Architecture', 'Route organization check passed', 'Route files look reasonably organized.')];
        }, 'ARC050', 'Architecture', 'Route organization check');
    }
}
