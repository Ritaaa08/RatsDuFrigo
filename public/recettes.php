<?php
require_once __DIR__ . '/../src/errors.php';
require_once __DIR__ . '/../src/session.php';
require_once __DIR__ . '/../src/langue.php';
require_once __DIR__ . '/../src/constants.php';
require_once __DIR__ . '/../src/classes/Database.php';
require_once __DIR__ . '/../src/classes/RecettesManager.php';

exigerConnexion();

$rubriques = [
    'chef'   => 'rubrique_chef',
    'carnet' => 'rubrique_carnet',
];

$rubrique = filter_input(INPUT_GET, 'rubrique') ?? 'chef';

$erreur = null;
$recettes = [];
$titrePage = $traducteur->t('nav_recettes'); //titre de l'onglet, utilisé par head.php

if (!array_key_exists($rubrique, $rubriques)) {
    $erreur = 'erreur_rubrique';
} else {
    $titrePage = $traducteur->t($rubriques[$rubrique]);

    try {
        $manager = new RecettesManager(new Database());

        if ($rubrique === 'chef') {
            $recettes = $manager->getRecettesDuChef();
        } else {
            $recettes = $manager->getRecettesDuCarnet($_SESSION['id_utilisateur']); //carnet de la personne connectée
        }
    } catch (RuntimeException $e) {
        error_log($e->getMessage());
        $erreur = 'erreur_generique';
    }
}
?>

<?php require __DIR__ . '/../components/head.php'; ?>

<body class="page-<?= $rubrique === 'carnet' ? 'carnet' : 'chef' ?>">
    <?php require __DIR__ . '/../components/header.php'; ?>

    <main>
        <nav class="rubriques">
            <a href="recettes.php?rubrique=chef"><?= htmlspecialchars($traducteur->t('rubrique_chef')) ?></a>
            <a href="recettes.php?rubrique=carnet"><?= htmlspecialchars($traducteur->t('rubrique_carnet')) ?></a>
        </nav>

        <h1 class="bandeau"><?= htmlspecialchars($titrePage) ?></h1>
        <p><a class="bouton-plus" href="creerRecette.php"><?= htmlspecialchars($traducteur->t('recette_creer')) ?></a></p>

        <?php if ($erreur !== null) { ?>
            <p class="message"><?= htmlspecialchars($traducteur->t($erreur)) ?></p>
        <?php } elseif (count($recettes) === 0) { ?>
            <p class="message"><?= htmlspecialchars($traducteur->t('recettes_vide')) ?></p>
        <?php } ?>

        <ul class="cartes">
            <?php foreach ($recettes as $recette) { ?>
                <li class="carte">
                    <a class="carte-lien" href="recette.php?id=<?= (int) $recette->getId() ?>">
                        <span class="carte-titre"><?= htmlspecialchars($recette->getTitre()) ?></span>

                        <?php if ($recette->getTempsPreparation() !== null) { ?>
                            <span><?= htmlspecialchars(sprintf($traducteur->t('recette_duree'), $recette->getTempsPreparation())) ?></span>
                        <?php } ?>

                        <?php if ($recette->getIdDifficulte() !== null) { ?>
                            <span><?= htmlspecialchars($traducteur->t(DIFFICULTES[$recette->getIdDifficulte()] ?? 'difficulte_inconnue')) ?></span>
                        <?php } ?>
                    </a>

                    <?php if ($rubrique === 'carnet') { ?>
                        <form action="supprimerRecette.php" method="POST">
                            <input type="hidden" name="id" value="<?= (int) $recette->getId() ?>">
                            <button type="submit"><?= htmlspecialchars($traducteur->t('bouton_supprimer')) ?></button>
                        </form>
                    <?php } ?>
                </li>
            <?php } ?>
        </ul>
    </main>

    <?php require __DIR__ . '/../components/footer.php'; ?>
</body>

</html>
