<?php

namespace webopstechnologies\LaravelAutopsy\Checks\Security;

use webopstechnologies\LaravelAutopsy\Checks\BaseCheck;

class CorsCheck extends BaseCheck
{
    public function run(): array
    {
        return $this->safeRun(function (): array {
            $cors = config('cors');
            if (!$cors) {
                return [$this->info('SEC040', 'Security', 'CORS config missing', 'No CORS config was detected.', 'Publish and configure cors.php if this app serves browser API traffic.')];
            }

            $origins = $cors['allowed_origins'] ?? [];
            $credentials = (bool) ($cors['supports_credentials'] ?? false);
            if (in_array('*', $origins, true) && $credentials) {
                return [$this->critical('SEC041', 'Security', 'CORS wildcard with credentials', 'Wildcard origins with credentials permit broad cross-site authenticated requests.', 'Use explicit trusted origins; never wildcard with credentials.', $this->basePath('config/cors.php'))];
            }
            if (in_array('*', $origins, true)) {
                return [$this->warning('SEC042', 'Security', 'CORS allows any origin', 'allowed_origins includes *.', 'Restrict origins to explicit domains.', $this->basePath('config/cors.php'))];
            }

            return [$this->pass('SEC040', 'Security', 'CORS check passed', 'CORS appears constrained to specific origins.')];
        }, 'SEC040', 'Security', 'CORS check');
    }
}
