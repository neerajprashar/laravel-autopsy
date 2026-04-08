<?php

namespace webopstechnologies\LaravelAutopsy\Checks\Performance;

use webopstechnologies\LaravelAutopsy\Checks\BaseCheck;

class SessionDriverCheck extends BaseCheck
{
    public function run(): array
    {
        return $this->safeRun(function (): array {
            $session = (string) config('session.driver', 'file');
            $cache = (string) config('cache.default', 'file');
            if ($session === 'file' && in_array($cache, ['redis', 'memcached'], true)) {
                return [$this->warning('PER020', 'Performance', 'File sessions while fast cache exists', "Session is file-based while cache driver is {$cache}.", 'Use SESSION_DRIVER=redis for better concurrency.')];
            }
            if ($session === 'file') {
                return [$this->info('PER021', 'Performance', 'File sessions in use', 'File sessions are acceptable for low traffic but can become bottleneck.', 'Consider redis/database session backend for scale.')];
            }
            return [$this->pass('PER020', 'Performance', "Session driver: {$session}", 'Session driver is not file-based.')];
        }, 'PER020', 'Performance', 'Session driver check');
    }
}
