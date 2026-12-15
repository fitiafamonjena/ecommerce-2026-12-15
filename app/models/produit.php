<?php
function produits_par_categorie(int $idCategorie): array
{
    $st = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ?');
    $st->execute([$idCategorie]);
    return $st->fetchAll();
}

function categorie_par_id(int $id): ?array
{
    $st = Flight::db()->prepare('SELECT * FROM categorie WHERE id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}