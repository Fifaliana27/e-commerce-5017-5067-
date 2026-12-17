<?php

class ProductController
{
    private ProductModel $productModel;

    public function __construct(ProductModel $productModel)
    {
        $this->productModel = $productModel;
    }

    public function detail($id): void
    {
        $idInt = (int) $id;
        $produit = $this->productModel->ficheProduit($idInt);

        if (!$produit) {
            Flight::notFound();
            return;
        }

        $categorieId = isset($produit['categorie_id']) ? (int) $produit['categorie_id'] : null;
        $autres = $this->productModel->produitsSimilaires($idInt, $categorieId, 3);

        $titre = (string) ($produit['nom'] ?? 'Produit');

        if (function_exists('page')) {
            page('fiche', [
                'titre'   => $titre,
                'produit' => $produit,
                'autres'  => $autres,
            ]);
            return;
        }

        $categories = [];
        Flight::render('partials/header', ['categories' => $categories], 'header');
        Flight::render('partials/footer', [], 'footer');
        Flight::render('fiche', [
            'titre'   => $titre,
            'produit' => $produit,
            'autres'  => $autres,
        ], 'contenu');
        Flight::render('layout', [
            'titre'      => $titre,
            'categories' => $categories,
        ]);
    }
}