<?php

function h($texte)
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

function page($vue, $donnees = [])
{
    Flight::render('partials/Header', [], 'header');
    Flight::render('partials/Footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('Layout', ['titre' => $donnees['titre'] ?? 'Hexashop']);
}
