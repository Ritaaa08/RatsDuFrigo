<?php

require_once __DIR__ . '/constants.php';

//le cookie de session (PHPSESSID) ne peut pas être lu par JavaScript (httponly)
//en ligne, le site est en HTTPS : le cookie ne voyage alors que par une connexion sécurisée (secure)
session_set_cookie_params([
    'path' => '/',
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']),
]);
session_start();

//vrai si quelqu'un est connecté (login.php range son id dans la session)
function estConnecte(): bool {
    return isset($_SESSION['id_utilisateur']);
}

//vrai si la personne connectée a le rôle administrateur·rice
function estAdmin(): bool {
    return ($_SESSION['id_role'] ?? null) === ID_ROLE_ADMIN;
}

//à appeler en haut d'une page privée : si personne n'est connecté, on va vers la page de connexion
function exigerConnexion(): void {
    if (!estConnecte()) {
        header('Location: login.php');
        exit;
    }
}

//connecte la personne : on range son id, son rôle et son nom dans la session
function connecter(int $idUtilisateur, int $idRole, string $nom): void {
    $_SESSION['id_utilisateur'] = $idUtilisateur;
    $_SESSION['id_role'] = $idRole;
    $_SESSION['nom'] = $nom;
}

//en haut d'une page réservée à l'admin : sinon, accès refusé
function exigerAdmin(): void {
    exigerConnexion();
    if (!estAdmin()) {
        header('Location: 403.php');
        exit;
    }
}
