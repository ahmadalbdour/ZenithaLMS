<?php
require __DIR__.'/vendor/autoload.php';
use Illuminate\Support\Str;

$files = array_merge(
    glob(__DIR__.'/database/migrations/*.php'),
    glob(__DIR__.'/database/migrations/tenant/*.php')
);

foreach ($files as $f) {
    echo "Processing " . basename($f) . ": ";
    $name = basename($f, '.php');
    $name = implode('_', array_slice(explode('_', $name), 4));
    $class = Str::studly($name);
    
    // We get file contents and check if it's returning anonymous class
    $content = file_get_contents($f);
    if (strpos($content, 'return new class') !== false) {
        try {
            $migration = require $f;
            if (!is_object($migration)) {
                echo "Failed to return object\n";
            } else {
                echo "OK (Anonymous)\n";
            }
        } catch (Throwable $e) {
            echo "Error requiring: " . $e->getMessage() . "\n";
        }
    } else {
        try {
            require_once $f;
            if (!class_exists($class) && !class_exists('\\'.$class)) {
                echo "CLASS '$class' NOT FOUND!\n";
            } else {
                echo "OK (Named '$class')\n";
            }
        } catch (Throwable $e) {
            echo "Error requiring: " . $e->getMessage() . "\n";
        }
    }
}
echo "Finished.\n";
