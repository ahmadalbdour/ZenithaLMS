<?php
require __DIR__.'/vendor/autoload.php';
use Illuminate\Support\Str;

$files = array_merge(
    glob(__DIR__.'/database/migrations/*.php'),
    glob(__DIR__.'/database/migrations/tenant/*.php')
);

foreach ($files as $f) {
    $name = basename($f, '.php');
    $name = implode('_', array_slice(explode('_', $name), 4));
    $class = Str::studly($name);
    
    $content = file_get_contents($f);
    if (strpos($content, 'return new class') !== false) {
        try {
            $migration = require $f;
            if (!is_object($migration)) {
                echo "FAIL object: " . basename($f) . "\n";
            }
        } catch (Throwable $e) {
            echo "ERROR: " . basename($f) . " -> " . $e->getMessage() . "\n";
        }
    } else {
        try {
            require_once $f;
            if (!class_exists($class) && !class_exists('\\'.$class)) {
                echo "NOT FOUND " . basename($f) . " -> Expected Class: $class\n";
            }
        } catch (Throwable $e) {
            echo "ERROR named: " . basename($f) . " -> " . $e->getMessage() . "\n";
        }
    }
}
