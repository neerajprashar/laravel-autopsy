<?php

namespace webopstechnologies\LaravelAutopsy\Checks\Security;

use webopstechnologies\LaravelAutopsy\Checks\BaseCheck;

class DebugModeCheck extends BaseCheck
{
    public function run(): array
    {
        return $this->safeRun(function (): array {
            $results = [];
            if (app()->environment('production') && (bool) config('app.debug', false)) {
                $results[] = $this->critical('SEC010', 'Security', 'Debug enabled in production', 'APP_DEBUG=true in production can leak internals.', 'Set APP_DEBUG=false in production.');
            } else {
                $results[] = $this->pass('SEC010', 'Security', 'Debug mode configuration acceptable', 'Debug mode state is acceptable for current environment.');
            }

            if (empty(config('app.key'))) {
                $results[] = $this->critical('SEC011', 'Security', 'APP_KEY missing', 'Application key is required for encryption and signed data.', 'Run php artisan key:generate and set APP_KEY.');
            }

            return $results;
        }, 'SEC010', 'Security', 'Debug mode check');
    }
}
