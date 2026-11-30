<?php

require_once __DIR__ . '/constants.php';
require_once __DIR__ . '/traductions.php';
require_once __DIR__ . '/classes/Traducteur.php';

//changement de langue : les boutons FR / EN du menu envoient un formulaire (POST) vers la page actuelle
//on accepte seulement une langue de LANGUES_DISPONIBLES, on la garde 30 jours dans le cookie, puis on recharge la même page
$langueChoisie = filter_input(INPUT_POST, 'langue');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($langueChoisie, LANGUES_DISPONIBLES, true)) {
    setcookie('language', $langueChoisie, [
        'expires' => time() + 30 * 24 * 60 * 60,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    header('Location: ' . $_SERVER['REQUEST_URI']);
    exit;
}

//langue demandée par le cookie : filter_input renvoie null si le cookie n'existe pas et false si ce n'est pas un simple texte, (string) les transforme en ''
//le Traducteur vérifie ensuite que la langue existe, sinon il prend la langue par défaut
//à utiliser dans les pages : <?= htmlspecialchars($traducteur->t('nav_frigo'))
$traducteur = new Traducteur((string) filter_input(INPUT_COOKIE, 'language'), $traductions);
