<?php

/**
 * Public Index - Single Entry Point
 * All web requests are routed through this file
 */

// Define base path
define('BASE_PATH', dirname(__DIR__));

// Load configuration
$config = require BASE_PATH . '/config.php';

// Load autoloader
require BASE_PATH . '/vendor/autoload.php';

// Start session
session_start();
$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

// Set default timezone
date_default_timezone_set('UTC');




// Handle the request
$request = Core\Request::capture();
$router = new App\Router();
require BASE_PATH . '/routes/web.php';

$router->dispatch();;