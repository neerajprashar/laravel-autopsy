<?php

namespace webopstechnologies\LaravelAutopsy\Checks\Security;

use webopstechnologies\LaravelAutopsy\Checks\BaseCheck;

class TelescopeExposureCheck extends BaseCheck
{
    public function run(): array
    {
        return $this->safeRun(function (): array {
            if (!class_exists(\Laravel\Telescope\TelescopeServiceProvider::class)) {
                return [$this->pass('SEC050', 'Security', 'Telescope not installed', 'No Telescope package detected.')];
            }

            $provider = $this->basePath('app/Providers/TelescopeServiceProvider.php');
            if (!file_exists($provider)) {
                return [$this->warning('SEC051', 'Security', 'Telescope service provider missing', 'Telescope appears installed, but no project TelescopeServiceProvider was found.', 'Create TelescopeServiceProvider with strict access gate.')];
            }

            $content = (string) file_get_contents($provider);
            if (!str_contains($content, 'Gate::define') && !str_contains($content, 'gate')) {
                return [$this->critical('SEC052', 'Security', 'Telescope gate missing', 'No explicit Telescope access gate detected.', 'Define gate to allow only trusted admin users.', $provider)];
            }

            return [$this->pass('SEC050', 'Security', 'Telescope gate detected', 'Telescope provider appears to include access restrictions.')];
        }, 'SEC050', 'Security', 'Telescope exposure check');
    }
}
