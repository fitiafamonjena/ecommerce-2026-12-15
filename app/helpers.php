<?php
function page(string $vue, array $donnees = [], string $titre = 'Ma boutique'): void
{
    Flight::render('partials/header', ['categories' => liste_categories()], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}