<?php

require_once __DIR__ . '/../src/errors.php';
require_once __DIR__ . '/../src/session.php';
require_once __DIR__ . '/../src/langue.php';
require_once __DIR__ . '/../src/constants.php';
require_once __DIR__ . '/../src/classes/Database.php';
require_once __DIR__ . '/../src/classes/IngredientsManager.php';
require_once __DIR__ . '/../src/classes/ProduitsManager.php';

exigerConnexion();

$titrePage = $traducteur->t('frigo_ajouter');
$erreurs = [];
$ingredients = [];

// Valeurs réaffichées dans le formulaire
$idIngredient = '';
$quantite = '1';
$datePeremption = '';

try {
    $database = new Database();
    $ingredientsManager = new IngredientsManager($database);
    $produitsManager = new ProduitsManager($database);
    $ingredients = $ingredientsManager->getIngredients();
} catch (Exception $e) {
    error_log($e->getMessage());
    $erreurs[] = 'ajout_indisponible';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && count($erreurs) === 0) {
    $idIngredient = trim((string) filter_input(INPUT_POST, 'id_ingredient'));
    $quantite = trim((string) filter_input(INPUT_POST, 'quantite'));
    $datePeremption = trim((string) filter_input(INPUT_POST, 'date_peremption'));

    try {
        $produit = new Produit((int) $idIngredient, (int) $quantite, $datePeremption);
    } catch (ValidationException $e) {
        $erreurs = $e->getErreurs();
    }

    // L'ingrédient doit exister dans la base
    $idsExistants = [];
    foreach ($ingredients as $ingredient) {
        $idsExistants[] = $ingredient->getId();
    }
    if (!in_array((int) $idIngredient, $idsExistants, true)) {
        $erreurs[] = 'erreur_ingredient';
    }

    if (count($erreurs) === 0) {
        try {
            $produitsManager->ajouterProduit($produit, $_SESSION['id_utilisateur']); //ajoute le produit dans le frigo de la personne connectée
            header('Location: frigo.php');
            exit;
        } catch (Exception $e) {
            error_log($e->getMessage());
            $erreurs[] = 'ajout_echec';
        }
    }
}
?>

<?php require __DIR__ . '/../components/head.php'; ?>

<body class="page-frigo">
    <?php require __DIR__ . '/../components/header.php'; ?>

    <main>
        <h1><?= htmlspecialchars($traducteur->t('frigo_ajouter')) ?></h1>

        <?php if (count($erreurs) > 0) { ?>
            <ul class="erreurs">
                <?php foreach ($erreurs as $erreur) { ?>
                    <li><?= htmlspecialchars($traducteur->t($erreur)) ?></li>
                <?php } ?>
            </ul>
        <?php } ?>

        <form action="ajouter-produit.php" method="POST">
            <label for="id_ingredient"><?= htmlspecialchars($traducteur->t('ajout_ingredient')) ?></label><br>
            <select id="id_ingredient" name="id_ingredient" required>
                <option value=""><?= htmlspecialchars($traducteur->t('ajout_choisir')) ?></option>
                <?php foreach ($ingredients as $ingredient) { ?>
                    <option value="<?= htmlspecialchars($ingredient->getId()) ?>" <?= $idIngredient === (string) $ingredient->getId() ? 'selected' : '' ?>>
                        <?= htmlspecialchars($traducteur->t('ingredient_' . $ingredient->getId(), $ingredient->getNom())) ?>
                    </option>
                <?php } ?>
            </select><br>

            <label for="quantite"><?= htmlspecialchars($traducteur->t('ajout_quantite')) ?></label><br>
            <input type="number" id="quantite" name="quantite" min="1" max="999" required value="<?= htmlspecialchars($quantite) ?>"><br>

            <label for="date_peremption"><?= htmlspecialchars($traducteur->t('ajout_date')) ?></label><br>
            <input type="date" id="date_peremption" name="date_peremption" required value="<?= htmlspecialchars($datePeremption) ?>"><br>

            <button type="submit"><?= htmlspecialchars($traducteur->t('ajout_bouton')) ?></button>
        </form>

        <p class="retour"><a href="frigo.php"><?= htmlspecialchars($traducteur->t('ajout_retour')) ?></a></p>
    </main>

    <?php require __DIR__ . '/../components/footer.php'; ?>
</body>

</html>
