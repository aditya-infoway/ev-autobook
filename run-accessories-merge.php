
<?php

use Illuminate\Contracts\Console\Kernel;

define('LARAVEL_START', microtime(true));

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

$lockFile = storage_path('app/accessories-merge.lock');

if (file_exists($lockFile)) {
    exit('Command already executed or locked.');
}

file_put_contents($lockFile, 'RUNNING');

try {
    \Illuminate\Support\Facades\Artisan::call('accessories:merge');

    file_put_contents($lockFile, 'COMPLETED');

    echo '<pre>';
    echo \Illuminate\Support\Facades\Artisan::output();
    echo "\nCommand completed successfully.";
    echo '</pre>';

} catch (\Throwable $e) {
    file_put_contents($lockFile, 'FAILED: ' . $e->getMessage());

    echo 'Error: ' . $e->getMessage();
}
