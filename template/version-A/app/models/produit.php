<?php
namespace App\Models;

use PDO;

class ProduitModel
{
    public function __construct(private PDO $db) {}

    public function tous_les_produits(): array
    {
        return $this->db->query('SELECT * FROM produits');
    }

    public function produits_par_categorie($idCategorie)
    {
        $st = $this->db->query('SELECT * FROM produits WHERE categorie_id=?');
        $st->execute([$idCategorie]);
        return $st->fetch(PDO::FETCH_ASSOC);
    }





    // public function findAllTracteur(): array
    // {
    //     return $this->db->query('SELECT plaque FROM tracteur')->fetchAll();
    // }

    // public function insertIntervention($id_chauffeur, $plaque, $hectart, $date_debut, $date_fin, $heure_debut, $heure_fin, $recette, $gasoil): void
    // {
    //     $st = $this->db->prepare('INSERT INTO intervention(id_chauffeur, plaque, hectart, date_debut, date_fin, heure_debut, heure_fin, recette, gasoil) VALUES (?,?,?,?,?,?,?,?,?)');
    //     $st->execute([$id_chauffeur, $plaque, $hectart, $date_debut, $date_fin, $heure_debut, $heure_fin, $recette, $gasoil]);
    // }
    
    // public function findAllChauffeur(): array
    // {
    //     return $this->db->query('SELECT CONCAT(nom, " ", prenom) AS nom FROM chauffeur')->fetchAll();
    // }

    // public function getIdByName($name)
    // {
    //     $st = $this->db->prepare('SELECT * FROM chauffeur WHERE nom=?');
    //     $st->execute([$name]);
    //     return $st->fetch(PDO::FETCH_ASSOC);
    // }
}
