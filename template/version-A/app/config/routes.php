<?php

require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../controllers/ProductController.php';

Flight::route('GET /', function () {
    $pdo = Flight::get('pdo');
    $model = new ProductModel($pdo);

    $femmes = $model->produitsParCategorie(1, 3);
    $hommes = $model->produitsParCategorie(2, 3);
    $enfants = $model->produitsParCategorie(3, 3);
    $categories = [];

    Flight::render('partials/header', ['categories' => $categories], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render('home', [
        'titre'      => 'Accueil',
        'categories' => $categories,
        'femmes'     => $femmes,
        'hommes'     => $hommes,
        'enfants'    => $enfants,
    ], 'contenu');
    Flight::render('layout', [
        'titre'      => 'Accueil',
        'categories' => $categories,
    ]);
});

Flight::route('GET /produit/@id:[0-9]+', function ($id) {
    $pdo = Flight::get('pdo');
    $model = new ProductModel($pdo);
    $controller = new ProductController($model);
    $controller->detail($id);
});