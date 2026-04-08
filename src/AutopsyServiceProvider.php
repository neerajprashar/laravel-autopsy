<?php

namespace webopstechnologies\LaravelAutopsy;

use Illuminate\Support\ServiceProvider;
use webopstechnologies\LaravelAutopsy\Commands\AutopsyRunCommand;

class AutopsyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/autopsy.php', 'autopsy');
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'autopsy');

        if ($this->app->runningInConsole()) {
            $this->commands([AutopsyRunCommand::class]);
            $this->publishes([
                __DIR__ . '/../config/autopsy.php' => config_path('autopsy.php'),
            ], 'autopsy-config');
        }
    }
}
