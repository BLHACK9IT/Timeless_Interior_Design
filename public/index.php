<?php
// Debug temporary directory
// echo "Current temp dir: " . sys_get_temp_dir() . "<br>";
// echo "Is writable: " . (is_writable(sys_get_temp_dir()) ? 'Yes' : 'No') . "<br>";
// echo "Temp dir exists: " . (is_dir(sys_get_temp_dir()) ? 'Yes' : 'No') . "<br>";
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
