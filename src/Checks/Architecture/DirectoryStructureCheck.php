<?php

namespace webopstechnologies\LaravelAutopsy\Checks\Architecture;

use webopstechnologies\LaravelAutopsy\Checks\BaseCheck;

class DirectoryStructureCheck extends BaseCheck
{
    public function run(): array
    {
        return $this->safeRun(function (): array {
            $checks = [
                ['id' => 'ARC001', 'dir' => 'Services', 'label' => 'app/Services'],
                ['id' => 'ARC002', 'dir' => 'Http/Requests', 'label' => 'app/Http/Requests'],
                ['id' => 'ARC003', 'dir' => 'Enums', 'label' => 'app/Enums'],
                ['id' => 'ARC004', 'dir' => 'Observers', 'label' => 'app/Observers'],
                ['id' => 'ARC005', 'dir' => 'Jobs', 'label' => 'app/Jobs'],
            ];
            $results = [];
            foreach ($checks as $check) {
                $files = $this->getPhpFiles($this->appPath($check['dir']));
                if (count($files) > 0) {
                    $results[] = $this->pass($check['id'], 'Architecture', "{$check['label']} present", count($files) . ' files found.');
                } else {
                    $results[] = $this->info($check['id'], 'Architecture', "{$check['label']} missing or empty", "{$check['label']} is not present or has no PHP files.", "Create {$check['label']} and organize project code by responsibility.");
                }
            }
            return $results;
        }, 'ARC001', 'Architecture', 'Directory structure check');
    }
}
