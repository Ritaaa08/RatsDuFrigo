<?php

require_once __DIR__ . '/../src/errors.php';
require_once __DIR__ . '/../src/session.php';
require_once __DIR__ . '/../src/langue.php';
require_once __DIR__ . '/../src/classes/Database.php';
require_once __DIR__ . '/../src/classes/IngredientsManager.php';

exigerConnexion();

$titrePage = $traducteur->t('catalogue_titre');
$erreur = null;
$ingredients = [];

try {
    $ingredientsManager = new IngredientsManager(new Database());
    $ingredients = $ingredientsManager->getIngredients();
} catch (Exception $e) {
    error_log($e->getMessage());
    $erreur = $traducteur->t('catalogue_indisponible');
}
?>

<?php require __DIR__ . '/../components/head.php'; ?>

<body class="page-catalogue">
    <?php require __DIR__ . '/../components/header.php'; ?>

    <main>
        <h1 class="bandeau"><?= htmlspecialchars($traducteur->t('catalogue_titre')) ?></h1>

        <?php if ($erreur !== null) { ?>
            <p class="message"><?= htmlspecialchars($erreur) ?></p>
        <?php } ?>

        <ul class="catalogue">
            <?php foreach ($ingredients as $ingredient) { ?>
                <li><?= htmlspecialchars($traducteur->t('ingredient_' . $ingredient->getId(), $ingredient->getNom())) ?> (<?= htmlspecialchars($traducteur->t('categorie_' . $ingredient->getIdCategorie(), $ingredient->getCategorie())) ?>)</li>
            <?php } ?>
        </ul>
    </main>

    <?php require __DIR__ . '/../components/footer.php'; ?>
</body>

</html>
