<?php
// appelle seulement le manager, sans aucun SQL

require_once __DIR__ . '/../src/errors.php';
require_once __DIR__ . '/../src/session.php';
require_once __DIR__ . '/../src/langue.php';
require_once __DIR__ . '/../src/constants.php';
require_once __DIR__ . '/../src/classes/Database.php';
require_once __DIR__ . '/../src/classes/ProduitsManager.php';

exigerConnexion();

$titrePage = $traducteur->t('nav_frigo');
$erreur = null;
$produits = [];

try {
    $produitsManager = new ProduitsManager(new Database());
    $produits = $produitsManager->getProduits($_SESSION['id_utilisateur']); //produits de la personne connectée
} catch (Exception $e) {
    error_log($e->getMessage());
    $erreur = $traducteur->t('frigo_indisponible');
    // la base est en panne, alors un message simple
}
?>

<?php require __DIR__ . '/../components/head.php'; ?>

<body>
    <?php require __DIR__ . '/../components/header.php'; ?>

    <main>
        <h1><?= htmlspecialchars($traducteur->t('nav_frigo')) ?></h1>

        <p><a href="ajouter-produit.php"><?= htmlspecialchars($traducteur->t('frigo_ajouter')) ?></a></p>

        <?php if ($erreur !== null) { ?>
            <p><?= htmlspecialchars($erreur) ?></p>
        <?php } elseif (count($produits) === 0) { ?>
            <p><?= htmlspecialchars($traducteur->t('frigo_vide')) ?></p>
        <?php } ?>

        <ul>
            <?php foreach ($produits as $produit) { ?>
                <li>
                    <?= htmlspecialchars($traducteur->t('ingredient_' . $produit->getIdIngredient(), $produit->getNomIngredient())) ?>
                    × <?= htmlspecialchars($produit->getQuantite()) ?>
                    — <?= htmlspecialchars($traducteur->t('frigo_a_consommer')) ?> <?= htmlspecialchars(date($traducteur->t('format_date'), strtotime($produit->getDatePeremption()))) ?>
                    (<?= htmlspecialchars($traducteur->t($produit->getUrgence())) ?>)
                    <form action="supprimer-produit.php" method="POST">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($produit->getId()) ?>">
                        <button type="submit"><?= htmlspecialchars($traducteur->t('bouton_supprimer')) ?></button>
                    </form>
                </li>
            <?php } ?>
        </ul>
    </main>

    <?php require __DIR__ . '/../components/footer.php'; ?>
</body>

</html>
