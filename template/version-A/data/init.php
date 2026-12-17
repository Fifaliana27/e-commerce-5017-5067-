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
$pdo->exec('CREATE TABLE produits (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL,
    description TEXT NOT NULL,
    photo TEXT,
    categorie_id INTEGER
)');

$st = $pdo->prepare('INSERT INTO categories (nom, description, image) VALUES (?,?,?)');
$st2 = $pdo->prepare('INSERT INTO produits (nom, prix, description, photo, categorie_id) VALUES (?,?,?,?,?)');

// categories
foreach ([
    ['Femmes', 'Des détails soignés, du jour au soir.', 'women-01.jpg'],
    ['Hommes', 'Des basiques solides et quelques audaces.', 'men-02.jpg'],
    ['Enfants', 'Confortable, résistant, prêt pour la récré.', 'kid-01.jpg'],
] as $row) {
    $st->execute($row);
}

// produits
foreach ([
    ['New Green Jacket', 75.00, 'Veste verte, coupe droite.', 'assets/images/women-01.jpg', 1],
    ['Classic Dress', 45.00, 'Robe simple, du jour au soir.', 'assets/images/women-02.jpg', 1],
    ['Spring Collection', 130.00, 'Ensemble de printemps.', 'assets/images/women-03.jpg', 1],
    ['Classic Spring', 120.00, 'Tenue de printemps.', 'assets/images/men-01.jpg', 2],
    ['Air Force 1 X', 90.00, 'Basket basse blanche, talon et semelle noirs.', 'assets/images/men-02.jpg', 2],
<<<<<<< HEAD
    ['Love Nana \'20', 150.00, 'Sweat à capuche.', 'assets/images/men-03.jpg', 2],
    ['School Collection', 80.00, 'Tenue d\'école.', 'assets/images/kid-01.jpg', 3],
    ['Summer Cap', 12.00, 'Casquette d\'été.', 'assets/images/kid-02.jpg', 3],
=======
    ['Love Nana 20', 150.00, 'Sweat à capuche.', 'assets/images/men-03.jpg', 2],
    ['School Collection', 80.00, 'Tenue d''école.', 'assets/images/kid-01.jpg', 3],
    ['Summer Cap', 12.00, 'Casquette d''été.', 'assets/images/kid-02.jpg', 3].
>>>>>>> e5f62b9 (fonction tous_les_categories() terminer)
    ['Classic Kid', 30.00, 'Tenue enfant, résistante.', 'assets/images/kid-03.jpg', 3],
] as $row) {
    $st2->execute($row);
}

echo "Base créée : data/app.sqlite\n";