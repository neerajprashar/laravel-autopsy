<?php

namespace webopstechnologies\LaravelAutopsy\Checks\Security;

use webopstechnologies\LaravelAutopsy\Checks\BaseCheck;

class RateLimitingCheck extends BaseCheck
{
    public function run(): array
    {
        return $this->safeRun(function (): array {
            $results = [];
            $patterns = ['/login', '/register', '/password', '/forgot', '/reset', '/two-factor'];
            $routeFiles = [$this->basePath('routes/web.php'), $this->basePath('routes/api.php'), $this->basePath('routes/auth.php')];

            foreach ($routeFiles as $routeFile) {
                if (!file_exists($routeFile)) {
                    continue;
                }
                $lines = $this->getFileLines($routeFile);
                foreach ($lines as $i => $line) {
                    foreach ($patterns as $pattern) {
                        if (str_contains($line, $pattern)) {
                            $context = implode(' ', array_slice($lines, max(0, $i - 6), 12));
                            if (!str_contains($context, 'throttle')) {
                                $results[] = $this->critical('SEC020', 'Security', 'Potential missing auth rate limit', 'Authentication-like route appears without throttle middleware.', "Add middleware('throttle:5,1') or app-specific limiter.", $routeFile, $i + 1, 15);
                            }
                        }
                    }
                }
            }

            return $results ?: [$this->pass('SEC020', 'Security', 'Rate limiting check passed', 'No obvious unthrottled authentication routes found.')];
        }, 'SEC020', 'Security', 'Rate limiting check');
    }
}
