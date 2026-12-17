<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

$baseDir = dirname(__DIR__);

require_once $baseDir . '/vendor/autoload.php';

$dbPath = $baseDir . '/data/app.sqlite';
$pdo = new PDO('sqlite:' . $dbPath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

Flight::set('pdo', $pdo);
Flight::set('flight.views.path', $baseDir . '/app/views');

require_once $baseDir . '/app/config/routes.php';

Flight::set('flight.debug', true);
Flight::set('flight.log_errors', true);
Flight::start();