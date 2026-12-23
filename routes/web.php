<?php

use App\Controllers\HomeController;
use App\Controllers\AdminController;
use App\Controllers\LoginController;
use App\Controllers\NewsController;

$router->get('/', HomeController::class, 'index');
$router->get('/VNH/admin/dashboard', AdminController::class, 'dashboard');
$router->get('/VNH/admin/news/create', NewsController::class, 'create');
$router->post('/VNH/admin/news', NewsController::class, 'store');
$router->get('/VNH/news/{slug}', NewsController::class, 'show');
$router->get('/VNH/news', NewsController::class, 'index');
$router->get('/VNH', HomeController::class, 'index');
$router->get('/VNH/login', LoginController::class, 'showLogin');
$router->get('/VNH/register', LoginController::class, 'showRegister');
$router->get('/VNH/newshub', HomeController::class, 'newsHub');
$router->post('/VNH/logout', LoginController::class, 'logout');
$router->get('/VNH/{view}', HomeController::class, 'show');
$router->post('/VNH/register', LoginController::class, 'register');
$router->post('/VNH/login', LoginController::class, 'login');