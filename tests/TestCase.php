<?php

namespace Tests;

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use LogicException;

abstract class TestCase extends BaseTestCase
{
    public function createApplication()
    {
        $app = parent::createApplication();
        // This runs before RefreshDatabase/DatabaseMigrations can execute any migration.
        $this->assertIsolatedTestDatabase($app);

        return $app;
    }

    protected function assertIsolatedTestDatabase(Application $app): void
    {
        $config = $app->make('config');
        if (! $app->environment('testing') || $app->configurationIsCached()
            || $config->get('database.default') !== 'sqlite'
            || $config->get('database.connections.sqlite.driver') !== 'sqlite'
            || $config->get('database.connections.sqlite.database') !== ':memory:'
            || filled($config->get('database.connections.sqlite.url'))) {
            throw new LogicException('Refusing application tests: use uncached APP_ENV=testing with SQLite :memory: and no DB_URL. Clear configuration cache before testing.');
        }
    }
}
