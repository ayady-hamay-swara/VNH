<?php

use App\Controllers\HomeController;
use App\Controllers\LoginController;

$router->get('/', HomeController::class, 'index');
$router->get('/VNH/{view}', HomeController::class, 'show');
$router->post('/VNH/register', LoginController::class, 'register');
$router->post('/VNH/login', LoginController::class, 'login');