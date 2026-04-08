<?php

namespace webopstechnologies\LaravelAutopsy\Checks\Performance;

use webopstechnologies\LaravelAutopsy\Checks\BaseCheck;

class MissingIndexCheck extends BaseCheck
{
    public function run(): array
    {
        return $this->safeRun(function (): array {
            $migrationPath = $this->basePath('database/migrations');
            if (!is_dir($migrationPath)) {
                return [$this->pass('PER001', 'Performance', 'No migrations found', 'No migrations folder detected to analyze indexes.')];
            }
            $results = [];
            foreach ($this->getPhpFiles($migrationPath) as $file) {
                $content = (string) file_get_contents($file);
                preg_match_all('/\$table->foreignId\([\'"](\w+)[\'"]\)/', $content, $matches);
                foreach ($matches[1] as $column) {
                    if (!str_contains($content, "->index()") && !str_contains($content, "->constrained()") && !str_contains($content, "index('{$column}')")) {
                        $results[] = $this->warning('PER001', 'Performance', "Possible missing FK index: {$column}", 'foreignId found without clear index/constrained chain.', "Add index for '{$column}' to improve join/filter performance.");
                    }
                }
            }
            return $results ?: [$this->pass('PER001', 'Performance', 'Index check passed', 'No obvious missing foreign key indexes detected.')];
        }, 'PER001', 'Performance', 'Missing index check');
    }
}
