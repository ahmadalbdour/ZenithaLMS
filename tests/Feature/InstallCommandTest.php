<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\Install\InstallState;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class InstallCommandTest extends TestCase
{
    private string $storage;

    protected function setUp(): void
    {
        parent::setUp();

        // Keep the developer's own storage folder and install state untouched
        $this->storage = sys_get_temp_dir().'/zenitha-install-'.uniqid();
        foreach (['app/public', 'framework/cache/data', 'framework/views', 'framework/sessions', 'logs'] as $folder) {
            File::ensureDirectoryExists("{$this->storage}/{$folder}");
        }
        $this->app->useStoragePath($this->storage);
        config(['filesystems.links' => [], 'view.compiled' => "{$this->storage}/framework/views"]);
        DB::connection('central')->table('tenants')->where('id', 'default')->delete();
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->storage);

        parent::tearDown();
    }

    public function test_install_command_creates_the_admin_and_opens_the_site(): void
    {
        $this->assertFalse(InstallState::isInstalled());

        $this->artisan('zenitha:install', ['--demo' => true])
            ->expectsQuestion('Admin name', 'Site Owner')
            ->expectsQuestion('Admin email', 'owner@example.test')
            ->expectsQuestion('Admin password', 'a-long-password')
            ->expectsQuestion('Confirm password', 'a-long-password')
            ->assertExitCode(0);

        $owner = User::where('email', 'owner@example.test')->firstOrFail();
        $this->assertTrue($owner->hasRole('admin'));
        $this->assertTrue(Hash::check('a-long-password', $owner->password));
        $this->assertTrue(InstallState::isInstalled());

        $this->get('/')->assertOk();
        $this->get('/courses')->assertOk();
        $this->get('/install')->assertRedirect();
    }
}
