<?php

use StudentCRUDApp\Src\Controllers\StudentController;
use StudentCRUDApp\Src\Controllers\HomeController;
use StudentCRUDApp\Src\Controllers\AuthController;
$router->get('/',        [AuthController::class, 'showLoginForm']);
$router->get('/login',   [AuthController::class, 'showLoginForm']);
$router->post('/login',  [AuthController::class, 'login']);
$router->get('/register',  [AuthController::class, 'showRegisterForm']);
$router->post('/register', [AuthController::class, 'register']);

$router->post('/logout', [AuthController::class, 'logout']);
$router->get('/students', [StudentController::class, 'index']);
$router->get('/students/create', [StudentController::class, 'create']); //Display the “Create Student” page
$router->post('/students', [StudentController::class, 'store']); //Insert new student into the database
$router->get('/students/{id}/edit', [StudentController::class, 'edit']);
$router->post('/students/{id}/update', [StudentController::class, 'update']);
$router->post('/students/{id}/delete', [StudentController::class, 'delete']);
