<?php

use App\Controllers\HomeController;
use App\Controllers\AdminController;
use App\Controllers\LoginController;
use App\Controllers\NewsController;

$router->get('/', HomeController::class, 'index');
$router->get('/VNH/admin/dashboard', AdminController::class, 'dashboard');
$router->get('/VNH/admin/news/create', NewsController::class, 'create');
$router->get('/VNH/admin/news/edit/{id}', NewsController::class, 'edit');
$router->post('/VNH/admin/news', NewsController::class, 'store');
$router->post('/VNH/admin/news/update/{id}', NewsController::class, 'update');
$router->post('/VNH/admin/news/delete/{id}', NewsController::class, 'delete');
$router->get('/VNH/news/{slug}', NewsController::class, 'show');
$router->get('/VNH/news', NewsController::class, 'index');
$router->get('/VNH', HomeController::class, 'index');
$router->get('/VNH/login', LoginController::class, 'showLogin');
$router->get('/VNH/register', LoginController::class, 'showRegister');
$router->get('/VNH/newshub', HomeController::class, 'newsHub');
$router->get('/VNH/newsHub', HomeController::class, 'newsHub');
$router->post('/VNH/logout', LoginController::class, 'logout');
$router->get('/VNH/{view}', HomeController::class, 'show');
$router->post('/VNH/register', LoginController::class, 'register');
$router->post('/VNH/login', LoginController::class, 'login');