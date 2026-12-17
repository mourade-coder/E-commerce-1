<?php

require_once __DIR__ . '/../Controllers/AccueilController.php';

$accueil = new AccueilController();

Flight::route('GET /', [$accueil, 'index']);
