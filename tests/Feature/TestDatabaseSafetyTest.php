<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TestDatabaseSafetyTest extends TestCase
{
    public static function unsafeConfiguration(): array
    {
        return [
            ['database.default', 'mysql'],
            ['database.connections.sqlite.database', '/tmp/valuable-fixture.sqlite'],
            ['database.connections.sqlite.driver', 'mysql'],
            ['database.connections.sqlite.url', 'mysql://fixture.invalid/valuable'],
        ];
    }

    #[DataProvider('unsafeConfiguration')]
    public function test_guard_rejects_unsafe_targets_without_executing_sql(string $key, string $value): void
    {
        $queries = [];
        DB::listen(function ($query) use (&$queries): void {
            $queries[] = $query->sql;
        });
        config([$key => $value]);
        try {
            $this->assertIsolatedTestDatabase($this->app);
            $this->fail('Unsafe test configuration should have been rejected.');
        } catch (LogicException $exception) {
            $this->assertStringContainsString('Refusing application tests', $exception->getMessage());
        }
        $this->assertSame([], $queries);
    }

    public function test_effective_database_is_an_in_memory_connection_without_a_file(): void
    {
        $this->assertIsolatedTestDatabase($this->app);
        $this->assertSame('sqlite', DB::connection()->getDriverName());
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());
        $this->assertSame('', DB::selectOne('PRAGMA database_list')->file);
    }

    public function test_cached_configuration_is_rejected_without_loading_or_touching_a_real_config_cache(): void
    {
        $originalBootstrap = $this->app->bootstrapPath();
        $wasCached = $this->app->configurationIsCached();
        $temporary = sys_get_temp_dir().'/mercy-test-cache-'.Str::uuid();
        File::ensureDirectoryExists($temporary.'/cache');
        File::put($temporary.'/cache/config.php', '<?php return [];');
        $this->app->useBootstrapPath($temporary);
        // Laravel 13 memoizes the bootstrap result; re-evaluate only this temporary fixture.
        $this->app->forgetInstance('config_loaded_from_cache');
        try {
            $this->assertTrue($this->app->configurationIsCached());
            try {
                $this->assertIsolatedTestDatabase($this->app);
                $this->fail('Cached configuration must stop test startup.');
            } catch (LogicException $exception) {
                $this->assertStringContainsString('Refusing application tests', $exception->getMessage());
            }
        } finally {
            $this->app->useBootstrapPath($originalBootstrap);
            $this->app->instance('config_loaded_from_cache', $wasCached);
            File::deleteDirectory($temporary);
        }
    }

    public function test_non_testing_environment_is_rejected_even_with_an_in_memory_database(): void
    {
        $this->app->instance('env', 'production');
        try {
            $this->expectException(LogicException::class);
            $this->assertIsolatedTestDatabase($this->app);
        } finally {
            $this->app->instance('env', 'testing');
        }
    }
}
