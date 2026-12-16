<!DOCTYPE html>
<html lang="<?= htmlspecialchars($traducteur->getLangue()) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titrePage ?? 'Rats du Frigo') ?></title>
    <!-- polices de la maquette : Fredoka pour les titres, Poppins pour le texte -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600&family=Poppins:wght@400;500;700&display=swap">
    <link rel="stylesheet" href="css/style.css">
</head>
