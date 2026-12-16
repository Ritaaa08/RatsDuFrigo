<?php
require_once __DIR__ . '/../src/errors.php';
require_once __DIR__ . '/../src/session.php';
require_once __DIR__ . '/../src/langue.php';
require_once __DIR__ . '/../src/classes/Database.php';
require_once __DIR__ . '/../src/classes/RecettesManager.php';
require_once __DIR__ . '/../src/constants.php';

exigerConnexion();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$erreur = null;
$recette = null;

if ($id === null || $id === false) {
    $erreur = 'recette_invalide';
} else {
    try {
        $manager = new RecettesManager(new Database());
        $recette = $manager->getRecette($id);

        //recette introuvable, ou carnet d'un autre utilisateur : même message pour ne rien révéler
        if (
            $recette === null
            || (!$recette->getRecetteDeBase() && $recette->getIdUtilisateur() !== $_SESSION['id_utilisateur'])
        ) {
            $erreur = 'recette_introuvable';
        }
    } catch (RuntimeException $e) {
        error_log($e->getMessage());
        $erreur = 'erreur_generique';
    }
}

$titrePage = ($erreur === null) ? $recette->getTitre() : $traducteur->t('recette_titre_defaut');

//rubrique d'où vient la recette : sert pour le lien retour et pour la couleur de la page
$rubriqueRetour = ($recette !== null && !$recette->getRecetteDeBase()) ? 'carnet' : 'chef';
?>

<?php require __DIR__ . '/../components/head.php'; ?>

<body class="page-<?= $rubriqueRetour ?>">
    <?php require __DIR__ . '/../components/header.php'; ?>

    <main>
        <?php if ($erreur !== null) { ?>
            <p class="message"><?= htmlspecialchars($traducteur->t($erreur)) ?></p>
        <?php } else { ?>

            <h1><?= htmlspecialchars($recette->getTitre()) ?></h1>

            <div class="recette-infos">
            <?php if ($recette->getTempsPreparation() !== null) { ?>
                <p><?= htmlspecialchars(sprintf($traducteur->t('recette_temps'), $recette->getTempsPreparation())) ?></p>
            <?php } ?>

            <?php if ($recette->getNbPersonnes() !== null) { ?>
                <p><?= htmlspecialchars(sprintf($traducteur->t('recette_pour'), $recette->getNbPersonnes())) ?></p>
            <?php } ?>

            <?php if ($recette->getIdDifficulte() !== null) { ?>
                <p><?= htmlspecialchars(sprintf(
                        $traducteur->t('recette_difficulte'),
                        $traducteur->t(DIFFICULTES[$recette->getIdDifficulte()] ?? 'difficulte_inconnue')
                    )) ?></p>
            <?php } ?>
            </div>

            <h2><?= htmlspecialchars($traducteur->t('recette_ingredients')) ?></h2>
            <ul class="ingredients">
                <?php foreach ($recette->getIngredients() as $ingredient) { ?>
                    <li>
                        <span><?= htmlspecialchars($traducteur->t('ingredient_' . $ingredient['id_ingredient'], $ingredient['nom'])) ?></span>
                        <?php if ($ingredient['quantite'] !== null) { ?>
                            <span class="quantite"><?= htmlspecialchars($ingredient['quantite']) ?></span>
                        <?php } ?>
                    </li>
                <?php } ?>
            </ul>

            <?php if ($recette->getNotes() !== null) { ?>
                <p class="notes"><?= nl2br(htmlspecialchars($recette->getNotes())) ?></p>
            <?php } ?>

            <?php if ($recette->getLien() !== null) { ?>
                <p><a class="bouton" href="<?= htmlspecialchars($recette->getLien()) ?>"><?= htmlspecialchars($traducteur->t('recette_voir')) ?></a></p>
            <?php } ?>
        <?php } ?>

        <p class="retour"><a href="recettes.php?rubrique=<?= $rubriqueRetour ?>"><?= htmlspecialchars($traducteur->t('recette_retour')) ?></a></p>
    </main>

    <?php require __DIR__ . '/../components/footer.php'; ?>
</body>

</html>
