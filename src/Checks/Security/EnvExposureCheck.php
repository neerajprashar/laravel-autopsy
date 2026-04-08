<?php

namespace webopstechnologies\LaravelAutopsy\Checks\Security;

use webopstechnologies\LaravelAutopsy\Checks\BaseCheck;

class EnvExposureCheck extends BaseCheck
{
    public function run(): array
    {
        return $this->safeRun(function (): array {
            $results = [];
            $gitignore = $this->basePath('.gitignore');

            if (file_exists($gitignore) && !str_contains((string) file_get_contents($gitignore), '.env')) {
                $results[] = $this->critical('SEC001', 'Security', '.env missing in .gitignore', 'The .env file is not ignored by git.', 'Add .env to .gitignore and remove it from git history if committed.', $gitignore);
            }

            if (!file_exists($this->basePath('.env.example'))) {
                $results[] = $this->warning('SEC002', 'Security', '.env.example missing', 'No .env.example was found.', 'Create .env.example with required keys and safe placeholders.');
            }

            foreach (['.env.backup', '.env.bak', '.env.production', '.env.old'] as $file) {
                if (file_exists($this->basePath($file))) {
                    $results[] = $this->critical('SEC003', 'Security', "Sensitive backup file present: {$file}", 'Environment backup files in project root are high risk.', "Delete {$file} and rotate exposed secrets.", $this->basePath($file));
                }
            }

            return $results ?: [$this->pass('SEC001', 'Security', '.env exposure check passed', 'Environment files appear safely handled.')];
        }, 'SEC000', 'Security', 'Env exposure check');
    }
}
