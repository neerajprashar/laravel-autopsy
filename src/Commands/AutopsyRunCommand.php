<?php

namespace webopstechnologies\LaravelAutopsy\Commands;

use Illuminate\Console\Command;
use webopstechnologies\LaravelAutopsy\Checks\Architecture\DirectoryStructureCheck;
use webopstechnologies\LaravelAutopsy\Checks\Architecture\GodModelCheck;
use webopstechnologies\LaravelAutopsy\Checks\Architecture\HardcodedValuesCheck;
use webopstechnologies\LaravelAutopsy\Checks\Architecture\RouteOrganizationCheck;
use webopstechnologies\LaravelAutopsy\Checks\Architecture\TestPresenceCheck;
use webopstechnologies\LaravelAutopsy\Checks\Performance\MissingIndexCheck;
use webopstechnologies\LaravelAutopsy\Checks\Performance\ModelAllCheck;
use webopstechnologies\LaravelAutopsy\Checks\Performance\QueueDriverCheck;
use webopstechnologies\LaravelAutopsy\Checks\Performance\SessionDriverCheck;
use webopstechnologies\LaravelAutopsy\Checks\Quality\FatControllerCheck;
use webopstechnologies\LaravelAutopsy\Checks\Quality\InlineValidationCheck;
use webopstechnologies\LaravelAutopsy\Checks\Quality\NplusOneCheck;
use webopstechnologies\LaravelAutopsy\Checks\Quality\QueueableOperationsCheck;
use webopstechnologies\LaravelAutopsy\Checks\Quality\RawDbInViewCheck;
use webopstechnologies\LaravelAutopsy\Checks\Quality\ServiceLayerCheck;
use webopstechnologies\LaravelAutopsy\Checks\Security\ComposerAuditCheck;
use webopstechnologies\LaravelAutopsy\Checks\Security\CorsCheck;
use webopstechnologies\LaravelAutopsy\Checks\Security\DebugModeCheck;
use webopstechnologies\LaravelAutopsy\Checks\Security\EnvExposureCheck;
use webopstechnologies\LaravelAutopsy\Checks\Security\MassAssignmentCheck;
use webopstechnologies\LaravelAutopsy\Checks\Security\RateLimitingCheck;
use webopstechnologies\LaravelAutopsy\Checks\Security\TelescopeExposureCheck;
use webopstechnologies\LaravelAutopsy\Reporters\JsonReporter;
use webopstechnologies\LaravelAutopsy\Reporters\PdfReporter;
use webopstechnologies\LaravelAutopsy\Reporters\TerminalReporter;
use webopstechnologies\LaravelAutopsy\ResultCollection;
use webopstechnologies\LaravelAutopsy\Score;

class AutopsyRunCommand extends Command
{
    protected $signature = 'autopsy:run
                            {--module= : Run only security|quality|architecture|performance}
                            {--format=terminal : terminal|json}
                            {--report : Generate PDF report}
                            {--brand= : Agency brand for PDF footer}
                            {--ci : Exit 1 when critical issues are found}
                            {--output= : Output path for JSON/PDF}';

    protected $description = 'Run a forensic audit of this Laravel application';

    /** @var array<string, array<int, class-string>> */
    private array $checkGroups = [
        'security' => [EnvExposureCheck::class, DebugModeCheck::class, RateLimitingCheck::class, MassAssignmentCheck::class, CorsCheck::class, TelescopeExposureCheck::class, ComposerAuditCheck::class],
        'quality' => [FatControllerCheck::class, ServiceLayerCheck::class, NplusOneCheck::class, RawDbInViewCheck::class, InlineValidationCheck::class, QueueableOperationsCheck::class],
        'architecture' => [DirectoryStructureCheck::class, RouteOrganizationCheck::class, HardcodedValuesCheck::class, TestPresenceCheck::class, GodModelCheck::class],
        'performance' => [MissingIndexCheck::class, ModelAllCheck::class, SessionDriverCheck::class, QueueDriverCheck::class],
    ];

    public function handle(): int
    {
        $module = $this->option('module');
        $format = (string) $this->option('format');
        $report = (bool) $this->option('report');
        $brand = (string) ($this->option('brand') ?: config('autopsy.brand', 'Laravel Autopsy'));
        $ci = (bool) $this->option('ci');
        $output = $this->option('output');

        if ($module && !isset($this->checkGroups[$module])) {
            $this->error('Unknown module: ' . $module);
            return self::FAILURE;
        }

        $groups = $module ? [$module => $this->checkGroups[$module]] : $this->checkGroups;
        $results = new ResultCollection();
        foreach ($groups as $groupName => $checks) {
            $this->line('Running ' . ucfirst($groupName) . ' checks...');
            foreach ($checks as $checkClass) {
                $check = new $checkClass();
                $results->addMany($check->run());
            }
        }

        $score = Score::calculate($results);
        if ($format === 'json') {
            $path = (string) ($output ?: base_path('autopsy-report.json'));
            file_put_contents($path, (new JsonReporter())->generate($results, $score));
            $this->info('JSON report saved to: ' . $path);
        } else {
            (new TerminalReporter($this))->render($results, $score, Score::grade($score), Score::label($score));
        }

        if ($report) {
            $path = (string) ($output ?: base_path('autopsy-report.pdf'));
            (new PdfReporter())->generate($results, $score, $brand, $path);
            $this->info('PDF report saved to: ' . $path);
        }

        if ($ci && $results->criticals()->count() > 0) {
            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
