<?php

declare(strict_types=1);

require_once __DIR__ . '/categorie.php';

function produits_par_categorie(int $idCategorie): array
{
    $sql = 'SELECT id, nom, prix, description, note, photo, categorie_id
            FROM produit
            WHERE categorie_id = :categorie_id
            ORDER BY id ASC';

    $stmt = db_shop()->prepare($sql);
    $stmt->execute([':categorie_id' => $idCategorie]);

    return $stmt->fetchAll();
}


function trouver_categorie(int $idCategorie): ?array
{
    $sql = 'SELECT id, nom
            FROM categorie
            WHERE id = :id';

    $stmt = db_shop()->prepare($sql);
    $stmt->execute([':id' => $idCategorie]);
    $categorie = $stmt->fetch();

    return $categorie !== false ? $categorie : null;
}