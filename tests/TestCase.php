<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    /** @var array<string, string> template file => database file */
    private static array $databaseTemplates = [];

    protected function setUp(): void
    {
        parent::setUp();
        
        // Mark as installed for all tests to avoid redirects to /install
        $data = ['installed_at' => now()->toISOString(), 'app_version' => '1.0.0'];
        $path = storage_path('app/installed.json');
        \Illuminate\Support\Facades\File::ensureDirectoryExists(dirname($path));
        \Illuminate\Support\Facades\File::put($path, json_encode($data));

        // Disable CSRF protection for all tests to prevent 419 errors
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);

        $this->refreshTestDatabase();
    }

    /**
     * Override RefreshDatabase's behavior to handle multiple connections.
     */
    protected function refreshTestDatabase()
    {
        // Create test database files if they don't exist
        $centralDbPath = storage_path('test_central.sqlite');
        $tenantDbPath = storage_path('test_tenant.sqlite');
        
        if (!file_exists($centralDbPath)) {
            touch($centralDbPath);
        }
        if (!file_exists($tenantDbPath)) {
            touch($tenantDbPath);
        }

        // Migrating takes seconds, so do it once per process and give every
        // test a fresh copy of the migrated, seeded databases.
        if (self::$databaseTemplates) {
            foreach (self::$databaseTemplates as $template => $path) {
                if (! copy($template, $path)) {
                    throw new \RuntimeException("Could not reset test database {$path}");
                }
            }
            $this->beginDatabaseTransaction();

            return;
        }

        // Run central migrations first
        $this->artisan('migrate:fresh', [
            '--database' => 'central',
            '--path' => 'database/migrations',
            '--realpath' => false,
        ]);

        // Run tenant migrations on default connection (sqlite)
        $this->artisan('migrate:fresh', [
            '--database' => 'sqlite',
            '--path' => 'database/migrations',
            '--realpath' => false,
        ]);

        // Seed roles and permissions
        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\TestRolesSeeder']);

        foreach ([$centralDbPath, $tenantDbPath] as $path) {
            copy($path, $path.'.template');
            self::$databaseTemplates[$path.'.template'] = $path;
        }

        $this->beginDatabaseTransaction();
    }

    /**
     * Begin a database transaction on all connections.
     */
    protected function beginDatabaseTransaction()
    {
        $database = $this->app->make('db');

        foreach (['central', 'sqlite'] as $connection) {
            $database->connection($connection)->beginTransaction();
        }

        $this->beforeApplicationDestroyed(function () use ($database) {
            foreach (['central', 'sqlite'] as $connection) {
                $database->connection($connection)->rollBack();
            }
        });
    }
}
