<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Config;

class SQLiteBootstrapServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $connections = config('database.connections', []);

        foreach ($connections as $name => $config) {
            if (($config['driver'] ?? '') !== 'sqlite') {
                continue;
            }

            $databasePath = $config['database'] ?? '';
            
            if (empty($databasePath) || $databasePath === ':memory:') {
                continue;
            }

            // If path is relative, make it absolute from base_path
            $isAbsolute = str_starts_with($databasePath, '/') || 
                          str_starts_with($databasePath, '\\') || 
                          (strlen($databasePath) > 1 && $databasePath[1] === ':');

            if (!$isAbsolute) {
                $databasePath = base_path($databasePath);
            }

            // Ensure database directory exists
            $databaseDir = dirname($databasePath);
            if (!File::isDirectory($databaseDir)) {
                File::makeDirectory($databaseDir, 0755, true);
            }
            
            // Create empty SQLite file if it doesn't exist
            if (!File::exists($databasePath)) {
                File::put($databasePath, '');
                chmod($databasePath, 0644);
            }
        }
    }
}
