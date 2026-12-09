<?php

require_once __DIR__ . '/../src/errors.php';
require_once __DIR__ . '/../src/session.php';
require_once __DIR__ . '/../src/constants.php';
require_once __DIR__ . '/../src/classes/Database.php';
require_once __DIR__ . '/../src/classes/ProduitsManager.php';

exigerConnexion();

// Supprimer modifie la base : seulement en POST, jamais avec un simple lien
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if ($id !== null && $id !== false) {
        try {
            $produitsManager = new ProduitsManager(new Database());
            $produitsManager->supprimerProduit($id, $_SESSION['id_utilisateur']); //supprime le produit n° $id, seulement s'il appartient à la personne connectée
        } catch (Exception $e) {
            error_log($e->getMessage());
        }
    }
}

header('Location: frigo.php');
exit;
