<?php

// Retourne toutes les catégories (id, nom) pour le menu
function liste_categories()
{
    return Flight::db()->query('SELECT id, nom FROM categorie ORDER BY id')->fetchAll();
}
