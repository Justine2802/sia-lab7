<?php

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/config/database.php';

use App\Models\CatModel;
use App\Controllers\CatController;

$router = new \Bramus\Router\Router();

$router->get('/', function() {
    echo "Welcome to the AUF SIA API Platform";
});

// Cats resource routes
$db = getConnection();
$catModel = new CatModel($db);
$catController = new CatController($catModel);

$router->get('/cats', function() use ($catController) {
    $catController->index();
});

$router->get('/cats/{id}', function($id) use ($catController) {
    $catController->show($id);
});

$router->post('/cats', function() use ($catController) {
    $catController->store();
});

$router->put('/cats/{id}', function($id) use ($catController) {
    $catController->update($id);
});

$router->delete('/cats/{id}', function($id) use ($catController) {
    $catController->destroy($id);
});

$router->run();
?>