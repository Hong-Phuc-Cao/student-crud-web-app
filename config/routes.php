<?php

use StudentCRUDApp\Src\Controllers\StudentController;
use StudentCRUDApp\Src\Controllers\CourseController;
use StudentCRUDApp\Src\Controllers\MajorController;
use StudentCRUDApp\Src\Controllers\ClassController;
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

$router->get('/courses', [CourseController::class, 'index']);
$router->get('/courses/create', [CourseController::class, 'create']); //Display the “Create Course page
$router->post('/courses', [CourseController::class, 'store']); //Insert new course into the database
$router->get('/courses/{id}/edit', [CourseController::class, 'edit']);
$router->post('/courses/{id}/update', [CourseController::class, 'update']);
$router->post('/courses/{id}/delete', [CourseController::class, 'delete']);

$router->get('/majors', [MajorController::class, 'index']);
$router->get('/majors/create', [MajorController::class, 'create']);
$router->post('/majors', [MajorController::class, 'store']);
$router->get('/majors/{id}/edit', [MajorController::class, 'edit']);
$router->post('/majors/{id}/update', [MajorController::class, 'update']);
$router->post('/majors/{id}/delete', [MajorController::class, 'delete']);

$router->get('/classes', [ClassController::class, 'index']);
$router->get('/classes/create', [ClassController::class, 'create']);
$router->post('/classes', [ClassController::class, 'store']);
$router->get('/classes/{id}/edit', [ClassController::class, 'edit']);
$router->post('/classes/{id}/update', [ClassController::class, 'update']);
$router->post('/classes/{id}/delete', [ClassController::class, 'delete']);