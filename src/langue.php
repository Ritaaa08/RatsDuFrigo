<?php

require_once __DIR__ . '/constants.php';
require_once __DIR__ . '/traductions.php';
require_once __DIR__ . '/classes/Traducteur.php';

//langue demandée par le cookie : filter_input renvoie null si le cookie n'existe pas et false si ce n'est pas un simple texte, (string) les transforme en ''
//le Traducteur vérifie ensuite que la langue existe, sinon il prend la langue par défaut
//à utiliser dans les pages : <?= htmlspecialchars($traducteur->t('nav_frigo'))
$traducteur = new Traducteur((string) filter_input(INPUT_COOKIE, 'language'), $traductions);
