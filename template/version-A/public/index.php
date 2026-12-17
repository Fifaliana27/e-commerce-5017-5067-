<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
require __DIR__ . '/../vendor/autoload.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', PDO::class, ['sqlite:' . __DIR__ . '/../data/shop.db'], function (PDO $pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

require __DIR__ . '/../app/config/routes.php';
Flight::set('flight.debug', true);
Flight::set('flight.log_errors', true);
Flight::start();