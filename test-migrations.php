<?php
// Check for migration files that might cause class loading errors
$files = array_merge(
    glob(__DIR__.'/database/migrations/*.php'),
    glob(__DIR__.'/database/migrations/tenant/*.php')
);

foreach ($files as $f) {
    $content = file_get_contents($f);
    // If it's not a standard named class, it must be anonymous. If so, it must have 'return new class'
    if (strpos($content, 'class') !== false) {
        if (!preg_match('/class\s+[a-zA-Z0-9_]+\s+extends/', $content)) {
            if (strpos($content, 'return new class') === false) {
                echo basename($f) . " is missing return new class\n";
            }
        }
    }
}
echo "Done.\n";
