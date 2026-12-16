<?php
require_once __DIR__ . '/../src/errors.php';
require_once __DIR__ . '/../src/session.php';
require_once __DIR__ . '/../src/langue.php';

//comme dans l'exemple du cours : il faut d'abord être connecté
exigerConnexion();

http_response_code(403);

$titrePage = $traducteur->t('acces_refuse_titre');
?>

<?php require __DIR__ . '/../components/head.php'; ?>

<body class="page-erreur">
    <?php require __DIR__ . '/../components/header.php'; ?>

    <main>
        <h1><?= htmlspecialchars($traducteur->t('acces_refuse_titre')) ?></h1>
        <p><?= htmlspecialchars($traducteur->t('acces_refuse_texte')) ?></p>
        <p><a class="bouton" href="index.php"><?= htmlspecialchars($traducteur->t('acces_refuse_retour')) ?></a></p>
    </main>

    <?php require __DIR__ . '/../components/footer.php'; ?>
</body>

</html>
