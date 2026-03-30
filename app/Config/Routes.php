<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public Routes
$routes->get('login', 'Auth\AuthController::login');
$routes->post('login', 'Auth\AuthController::attemptLogin');
$routes->get('logout', 'Auth\AuthController::logout');
$routes->get('register', 'Auth\AuthController::register');
$routes->post('register', 'Auth\AuthController::attemptRegister');
$routes->get('verify-email', 'Auth\AuthController::verifyEmail');
$routes->post('resend-verification', 'Auth\AuthController::resendVerification');
$routes->get('forgot-password', 'Auth\AuthController::forgotPassword');
$routes->post('forgot-password', 'Auth\AuthController::sendResetLink');
$routes->get('reset-password', 'Auth\AuthController::resetPassword');
$routes->post('reset-password', 'Auth\AuthController::processReset');

// Test User
$routes->get('create-test-user', 'Home::createTestUser');

// Protected Routes
$routes->get('/', 'Home::index', ['filter' => 'auth']);

// Projects
$routes->get('projects', 'Projects\ProjectsController::index', ['filter' => 'auth']);
$routes->get('projects/create', 'Projects\ProjectsController::create', ['filter' => 'auth']);
$routes->post('projects', 'Projects\ProjectsController::store', ['filter' => 'auth']);
$routes->get('projects/(:num)/edit', 'Projects\ProjectsController::edit/$1', ['filter' => 'auth']);
$routes->post('projects/(:num)/update', 'Projects\ProjectsController::update/$1', ['filter' => 'auth']);
$routes->get('projects/(:num)/delete', 'Projects\ProjectsController::delete/$1', ['filter' => 'auth']);

// Kanban
$routes->get('kanban', 'Kanban\KanbanController::index', ['filter' => 'auth']);
$routes->get('kanban/(:num)', 'Kanban\KanbanController::index/$1', ['filter' => 'auth']);

// Kanban API
$routes->post('api/kanban/task/create', 'Kanban\KanbanController::createTask', ['filter' => 'auth']);
$routes->post('api/kanban/task/move', 'Kanban\KanbanController::moveTask', ['filter' => 'auth']);
$routes->post('api/kanban/task/update', 'Kanban\KanbanController::updateTask', ['filter' => 'auth']);
$routes->post('api/kanban/task/delete/(:num)', 'Kanban\KanbanController::deleteTask/$1', ['filter' => 'auth']);

// Comments API
$routes->get('api/kanban/comments/(:num)', 'Kanban\KanbanController::getComments/$1', ['filter' => 'auth']);
$routes->post('api/kanban/comment/add', 'Kanban\KanbanController::addComment', ['filter' => 'auth']);
$routes->post('api/kanban/comment/delete/(:num)', 'Kanban\KanbanController::deleteComment/$1', ['filter' => 'auth']);

// Activity
$routes->get('activity', 'Activity\ActivityController::index', ['filter' => 'auth']);

// Files
$routes->get('files', 'Files\FilesController::index', ['filter' => 'auth']);
$routes->post('api/files/upload', 'Files\FilesController::upload', ['filter' => 'auth']);
$routes->get('files/(:num)/download', 'Files\FilesController::download/$1', ['filter' => 'auth']);
$routes->post('api/files/delete/(:num)', 'Files\FilesController::delete/$1', ['filter' => 'auth']);
