<?php

use StudentCRUDApp\Src\Controllers\StudentController;
use StudentCRUDApp\Src\Controllers\HomeController;

$router->get('/', [HomeController::class, 'index']);

$router->get('/students', [StudentController::class, 'index']);
$router->get('/students/create', [StudentController::class, 'create']); //Display the “Create Student” page
$router->post('/students', [StudentController::class, 'store']); //Insert new student into the database
$router->get('/students/{id}/edit', [StudentController::class, 'edit']);
$router->post('/students/{id}/update', [StudentController::class, 'update']);
$router->post('/students/{id}/delete', [StudentController::class, 'delete']);
