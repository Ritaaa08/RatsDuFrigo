<?php

require_once __DIR__ . '/../src/errors.php';
require_once __DIR__ . '/../src/session.php';
require_once __DIR__ . '/../src/langue.php';

//page publique : on peut la voir sans être connecté·e, pour comprendre à quoi sert le site avant de s'inscrire
$titrePage = $traducteur->t('accueil_titre');
?>

<?php require __DIR__ . '/../components/head.php'; ?>

<body class="page-accueil">
    <?php require __DIR__ . '/../components/header.php'; ?>

    <main>
        <h1 class="bandeau"><?= htmlspecialchars($traducteur->t('accueil_titre')) ?></h1>

        <p class="accueil-texte"><?= htmlspecialchars($traducteur->t('accueil_texte')) ?></p>
    </main>

    <?php require __DIR__ . '/../components/footer.php'; ?>
</body>

</html>
