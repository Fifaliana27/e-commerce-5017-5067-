<?php

class ProductModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function ficheProduit(int $id): ?array
    {
        $sql = 'SELECT p.*, c.nom AS categorie_nom
                FROM produits p
                LEFT JOIN categories c ON c.id = p.categorie_id
                WHERE p.id = :id
                LIMIT 1';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $produit = $stmt->fetch(PDO::FETCH_ASSOC);

        return $produit ?: null;
    }

    public function produitsSimilaires(int $id, ?int $categorieId, int $limite = 3): array
    {
        $sql = 'SELECT p.*, c.nom AS categorie_nom
                FROM produits p
                LEFT JOIN categories c ON c.id = p.categorie_id
                WHERE p.id != :id
                ORDER BY (p.categorie_id = :categorie_id) DESC, p.id DESC
                LIMIT :limite';

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':categorie_id', $categorieId ?? 0, PDO::PARAM_INT);
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function produitsParCategorie(int $categorieId, int $limite = 3): array
{
    $sql = 'SELECT * FROM produits WHERE categorie_id = :cat_id ORDER BY id ASC LIMIT :limite';
    $stmt = $this->pdo->prepare($sql);
    $stmt->bindValue(':cat_id', $categorieId, PDO::PARAM_INT);
    $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function tousLesProduits(): array
{
    $stmt = $this->pdo->query('SELECT * FROM produits ORDER BY id ASC');
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}