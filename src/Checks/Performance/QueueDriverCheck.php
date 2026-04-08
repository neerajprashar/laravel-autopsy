<?php

namespace webopstechnologies\LaravelAutopsy\Checks\Performance;

use webopstechnologies\LaravelAutopsy\Checks\BaseCheck;

class QueueDriverCheck extends BaseCheck
{
    public function run(): array
    {
        return $this->safeRun(function (): array {
            $driver = (string) config('queue.default', 'sync');
            if ($driver === 'sync' && app()->environment('production')) {
                return [$this->critical('PER030', 'Performance', 'Sync queue in production', 'QUEUE_CONNECTION=sync executes all jobs inline in requests.', 'Set QUEUE_CONNECTION=redis or database and run queue workers.', null, null, 30)];
            }
            if ($driver === 'sync') {
                return [$this->info('PER031', 'Performance', 'Sync queue in non-production', 'Acceptable in development but not for production workloads.', 'Ensure production env uses async queue backend.')];
            }
            return [$this->pass('PER030', 'Performance', "Queue driver: {$driver}", 'Queue backend is asynchronous.')];
        }, 'PER030', 'Performance', 'Queue driver check');
    }
}
