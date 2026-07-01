<?php

use App\Controllers\HomeController;
use App\Controllers\UserController;

$router->get('/', [HomeController::class, 'index']);

$router->get('/about', [HomeController::class, 'about']);

$router->get('/users', [UserController::class, 'index']);

$router->get('/user', [UserController::class, 'show']);