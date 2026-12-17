<?php

Flight::route('GET /', function () {
    $cats = []; // ou récupérées depuis la base quand elle sera prête

    Flight::render('home', [
        'titre' => 'Accueil',
        'categories' => $cats,
    ]);
});

Flight::route('GET /', function () {
    $categories = [];

   
    Flight::render('partials/header', ['categories' => $categories], 'header');

   
    Flight::render('partials/footer', [], 'footer');

  
    Flight::render('home', ['titre' => 'Accueil'], 'contenu');

   
    Flight::render('layout', ['titre' => 'Accueil']);
});