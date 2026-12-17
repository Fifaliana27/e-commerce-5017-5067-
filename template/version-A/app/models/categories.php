<?php
namespace App\Models;

use PDO;

class CategorieModel
{
    public function __construct(private PDO $db) {}

    public function liste_categories(): array
    {
        return $this->db->query('SELECT * FROM categories')->fetchAll();
    }
}
