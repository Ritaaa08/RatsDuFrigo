<?php
require_once __DIR__ . '/../src/errors.php';
require_once __DIR__ . '/../src/session.php';
require_once __DIR__ . '/../src/langue.php';
require_once __DIR__ . '/../src/constants.php';
require_once __DIR__ . '/../src/classes/Database.php';
require_once __DIR__ . '/../src/classes/RecettesManager.php';
require_once __DIR__ . '/../src/classes/IngredientsManager.php';

exigerConnexion();

$erreurs = [];
$titrePage = $traducteur->t('recette_creer'); //titre de l'onglet, utilisé par head.php

// Valeurs affichées dans le formulaire (vides au départ)
$titre = '';
$notes = '';
$lien = '';
$temps = '';
$personnes = '';
$difficulte = '';
$idsIngredients = ['', '', ''];
$quantites = ['', '', ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //lire et nettoyer
    $titre = trim((string) filter_input(INPUT_POST, 'titre'));
    $notes = trim((string) filter_input(INPUT_POST, 'notes'));
    $lien = trim((string) filter_input(INPUT_POST, 'lien'));
    $temps = trim((string) filter_input(INPUT_POST, 'temps'));
    $personnes = trim((string) filter_input(INPUT_POST, 'personnes'));
    $difficulte = trim((string) filter_input(INPUT_POST, 'difficulte'));
    $idsIngredients = filter_input(INPUT_POST, 'id_ingredient', FILTER_DEFAULT, FILTER_REQUIRE_ARRAY) ?: [];
    $quantites = filter_input(INPUT_POST, 'quantite', FILTER_DEFAULT, FILTER_REQUIRE_ARRAY) ?: [];
    $idsIngredients = array_filter($idsIngredients, 'is_string');
    $quantites = array_filter($quantites, 'is_string');

    //gestion des champs vides
    $notesBdd = $notes === '' ? null : $notes;
    $lienBdd = $lien === '' ? null : $lien;
    $tempsBdd = $temps === '' ? null : (int) $temps;
    $personnesBdd = $personnes === '' ? null : (int) $personnes;
    $difficulteBdd = $difficulte === '' ? null : (int) $difficulte;

    //construire la liste des ingrédients
    $ingredients = [];
    foreach ($idsIngredients as $i => $idIngredient) {
        if ((string) $idIngredient !== '') {
            $quantite = trim((string) ($quantites[$i] ?? ''));
            $ingredients[] = [
                'id_ingredient' => (int) $idIngredient,
                'quantite' => $quantite === '' ? null : $quantite,
            ];
        }
    }

    try {
        //création de recette
        $recette = new Recette($titre, $_SESSION['id_utilisateur'], $notesBdd, $lienBdd, $tempsBdd, $personnesBdd, $difficulteBdd); //crée une recette qui appartient à la personne connectée
        $recette->setIngredients($ingredients);

        //enregistrement de la recette
        $manager = new RecettesManager(new Database());
        $idNouvelle = $manager->ajouterRecette($recette);
        header('Location: recette.php?id=' . $idNouvelle);
        exit;
    } catch (ValidationException $e) {
        $erreurs = $e->getErreurs();
    } catch (RuntimeException $e) {
        error_log($e->getMessage());
        $erreurs[] = 'erreur_generique';
    }
}

//menu déroulant de la liste d'ingrédients
$listeIngredients = [];
$erreurListe = null;
try {
    $listeIngredients = (new IngredientsManager(new Database()))->getIngredients();
} catch (Exception $e) {
    error_log($e->getMessage());
    $erreurListe = 'erreur_creer_ingredients_indisponible';
}
?>

<?php require __DIR__ . '/../components/head.php'; ?>

<body>
    <?php require __DIR__ . '/../components/header.php'; ?>

    <main>
        <h1><?= htmlspecialchars($traducteur->t('recette_creer')) ?></h1>

        <?php if (!empty($erreurs)) { ?>
            <ul>
                <?php foreach ($erreurs as $erreur) { ?>
                    <li><?= htmlspecialchars($traducteur->t($erreur)) ?></li>
                <?php } ?>
            </ul>
        <?php } ?>

        <form action="creerRecette.php" method="POST">
            <label for="titre"><?= htmlspecialchars($traducteur->t('creer_titre')) ?></label><br>
            <input type="text" id="titre" name="titre" maxlength="50" value="<?= htmlspecialchars($titre) ?>"><br>

            <label for="notes"><?= htmlspecialchars($traducteur->t('creer_notes')) ?></label><br>
            <textarea id="notes" name="notes" maxlength="500"><?= htmlspecialchars($notes) ?></textarea><br>

            <label for="lien"><?= htmlspecialchars($traducteur->t('creer_lien')) ?></label><br>
            <input type="text" id="lien" name="lien" value="<?= htmlspecialchars($lien) ?>"><br>

            <label for="temps"><?= htmlspecialchars($traducteur->t('creer_temps')) ?></label><br>
            <input type="number" id="temps" name="temps" min="1" value="<?= htmlspecialchars($temps) ?>"><br>

            <label for="personnes"><?= htmlspecialchars($traducteur->t('creer_personnes')) ?></label><br>
            <input type="number" id="personnes" name="personnes" min="1" value="<?= htmlspecialchars($personnes) ?>"><br>

            <label for="difficulte"><?= htmlspecialchars($traducteur->t('creer_difficulte')) ?></label><br>
            <select id="difficulte" name="difficulte">
                <option value="">-</option>
                <?php foreach (DIFFICULTES as $idDifficulte => $libelle) { ?>
                    <option value="<?= $idDifficulte ?>" <?= $difficulte === (string) $idDifficulte ? 'selected' : '' ?>><?= htmlspecialchars($traducteur->t($libelle)) ?></option>
                <?php } ?>
            </select><br>

            <h2><?= htmlspecialchars($traducteur->t('recette_ingredients')) ?></h2> <?php //suggestion de l'IA 
                                                                                    ?>
            <?php if ($erreurListe !== null) { ?>
                <p><?= htmlspecialchars($traducteur->t($erreurListe)) ?></p>
            <?php } ?>
            <?php for ($i = 0; $i < 3; $i++) { //à chaque tour on crée un menu déroulant. Maximum trois ingrédients pour le moment 
            ?>
                <select name="id_ingredient[<?= $i ?>]">
                    <option value="">-</option>
                    <?php foreach ($listeIngredients as $ingredient) { ?>
                        <option value="<?= (int) $ingredient->getId() ?>"
                            <?= ($idsIngredients[$i] ?? '') === (string) $ingredient->getId() ? 'selected' : '' ?>>
                            <?= htmlspecialchars($traducteur->t('ingredient_' . $ingredient->getId(), $ingredient->getNom())) ?>
                        </option>
                    <?php } ?>
                </select>
                <input type="text" name="quantite[<?= $i ?>]" maxlength="30" placeholder="<?= htmlspecialchars($traducteur->t('ajout_quantite')) ?>"
                    value="<?= htmlspecialchars($quantites[$i] ?? '') ?>"><br>
            <?php } ?>

            <button type="submit"><?= htmlspecialchars($traducteur->t('creer_enregistrer')) ?></button>
        </form>

        <p><a href="recettes.php?rubrique=carnet"><?= htmlspecialchars($traducteur->t('creer_retour')) ?></a></p>
    </main>

    <?php require __DIR__ . '/../components/footer.php'; ?>
</body>

</html>
