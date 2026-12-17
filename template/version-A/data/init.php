<?php
// Crée la base SQLite et quelques données : php data/init.php
$pdo = new PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec('DROP TABLE IF EXISTS categories');
$pdo->exec('DROP TABLE IF EXISTS produits');

$pdo->exec('CREATE TABLE categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    description TEXT,
    image TEXT
)');

$st = $pdo->prepare('INSERT INTO categories (nom, description, image) VALUES (?,?,?)');

// categories
foreach ([
    ['Femmes', 'Des détails soignés, du jour au soir.', 'women-01.jpg'],
    ['Hommes', 'Des basiques solides et quelques audaces.', 'men-02.jpg'],
    ['Enfants', 'Confortable, résistant, prêt pour la récré.', 'kid-01.jpg'],
] as $row) { $st->execute($row); }

echo "Base créée : database/app.sqlite\n";