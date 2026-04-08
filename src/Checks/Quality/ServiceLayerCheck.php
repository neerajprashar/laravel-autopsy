<?php

namespace webopstechnologies\LaravelAutopsy\Checks\Quality;

use webopstechnologies\LaravelAutopsy\Checks\BaseCheck;

class ServiceLayerCheck extends BaseCheck
{
    public function run(): array
    {
        return $this->safeRun(function (): array {
            $servicesDir = $this->appPath('Services');
            $controllers = $this->getPhpFiles($this->appPath('Http/Controllers'));
            $serviceFiles = $this->getPhpFiles($servicesDir);

            if (count($controllers) > 3 && count($serviceFiles) === 0) {
                return [$this->warning('QUA010', 'Code Quality', 'No service layer detected', 'Multiple controllers found but app/Services is empty or missing.', 'Create app/Services and move business logic from controllers.')];
            }

            return [$this->pass('QUA010', 'Code Quality', 'Service layer check passed', count($serviceFiles) . ' service class(es) found.')];
        }, 'QUA010', 'Code Quality', 'Service layer check');
    }
}
