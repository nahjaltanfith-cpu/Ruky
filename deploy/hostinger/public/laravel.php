<?php

declare(strict_types=1);

/*
| Front controller for the API on Hostinger shared hosting.
|
| The Laravel app lives outside the web root (~/ruky-app); only this file
| and the built SPA sit in public_html. .htaccess sends /api/*, /sanctum/*
| and /up here, everything else to the SPA.
*/

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$appRoot = dirname(__DIR__, 3).'/ruky-app';

if (file_exists($maintenance = $appRoot.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $appRoot.'/vendor/autoload.php';

/** @var Application $app */
$app = require_once $appRoot.'/bootstrap/app.php';

$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
