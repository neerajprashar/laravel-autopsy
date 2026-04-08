<?php

namespace webopstechnologies\LaravelAutopsy\Checks\Security;

use webopstechnologies\LaravelAutopsy\Checks\BaseCheck;

class MassAssignmentCheck extends BaseCheck
{
    public function run(): array
    {
        return $this->safeRun(function (): array {
            $results = [];
            $sensitive = ['role', 'is_admin', 'admin', 'password', 'permissions', 'balance', 'credits'];
            $models = $this->getPhpFiles($this->appPath('Models'));

            foreach ($models as $file) {
                $content = (string) file_get_contents($file);
                if (preg_match('/\$guarded\s*=\s*\[\s*\]/', $content) === 1 && preg_match('/\$fillable\s*=/', $content) !== 1) {
                    $results[] = $this->critical('SEC030', 'Security', 'Model uses guarded empty array', basename($file) . ' allows unrestricted mass assignment.', 'Replace with explicit $fillable list.', $file, $this->findLineNumber($file, '$guarded'));
                }

                if (preg_match('/\$fillable\s*=\s*\[(.*?)\]/s', $content, $m) === 1) {
                    foreach ($sensitive as $field) {
                        if (str_contains($m[1], "'{$field}'") || str_contains($m[1], "\"{$field}\"")) {
                            $results[] = $this->warning('SEC031', 'Security', "Sensitive field in fillable: {$field}", basename($file) . " contains '{$field}' in fillable.", "Move '{$field}' assignment to controlled server-side logic.", $file, $this->findLineNumber($file, $field), 20);
                        }
                    }
                }
            }

            return $results ?: [$this->pass('SEC030', 'Security', 'Mass assignment check passed', 'No obvious mass-assignment misconfiguration found.')];
        }, 'SEC030', 'Security', 'Mass assignment check');
    }
}
