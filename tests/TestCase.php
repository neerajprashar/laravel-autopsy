<?php

namespace webopstechnologies\LaravelAutopsy\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use webopstechnologies\LaravelAutopsy\AutopsyServiceProvider;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [AutopsyServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:TESTKEYTESTKEYTESTKEYTESTKEYTESTKEY=');
        $app['config']->set('app.debug', false);
        $app['config']->set('queue.default', 'database');
        $app['config']->set('session.driver', 'file');
    }
}
