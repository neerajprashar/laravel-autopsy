<?php

namespace webopstechnologies\LaravelAutopsy\Checks\Quality;

use webopstechnologies\LaravelAutopsy\Checks\BaseCheck;

class QueueableOperationsCheck extends BaseCheck
{
    public function run(): array
    {
        return $this->safeRun(function (): array {
            $results = [];
            $patterns = ['Mail::send(', 'Mail::to(', 'Notification::send(', 'Http::post(', 'Http::put(', 'Http::get(', 'Artisan::call('];
            foreach ($this->getPhpFiles($this->appPath('Http/Controllers')) as $file) {
                $content = (string) file_get_contents($file);
                if (str_contains($content, 'dispatch(') || str_contains($content, '->dispatch(')) {
                    continue;
                }
                foreach ($this->getFileLines($file) as $i => $line) {
                    foreach ($patterns as $pattern) {
                        if (str_contains($line, $pattern)) {
                            $results[] = $this->warning('QUA050', 'Code Quality', 'Synchronous heavy operation in controller', 'Potentially blocking operation found in request-response cycle.', 'Move operation into queued job and dispatch asynchronously.', $file, $i + 1, 40);
                        }
                    }
                }
            }

            return $results ?: [$this->pass('QUA050', 'Code Quality', 'Queueable operations check passed', 'No obvious synchronous heavy operations found in controllers.')];
        }, 'QUA050', 'Code Quality', 'Queueable operations check');
    }
}
