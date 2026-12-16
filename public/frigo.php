<?php
// appelle seulement le manager, sans aucun SQL

require_once __DIR__ . '/../src/errors.php';
require_once __DIR__ . '/../src/session.php';
require_once __DIR__ . '/../src/langue.php';
require_once __DIR__ . '/../src/constants.php';
require_once __DIR__ . '/../src/classes/Database.php';
require_once __DIR__ . '/../src/classes/ProduitsManager.php';
require_once __DIR__ . '/../src/classes/UtilisateursManager.php';
require_once __DIR__ . '/../src/classes/RecettesManager.php';
require_once __DIR__ . '/../src/classes/Mailer.php';
require_once __DIR__ . '/../src/classes/CritiqueFrigo.php';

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

//envoi de la critique du frigo par e-mail, seulement si le bouton a été cliqué et si les produits ont bien été chargés
$succes = null;

if ($erreur === null && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['envoyer_critique'])) {
    try {
        $database = new Database();
        $utilisateur = (new UtilisateursManager($database))->getUtilisateur($_SESSION['id_utilisateur']);

        if ($utilisateur === null) {
            throw new RuntimeException('erreur_mail_utilisateur');
        }

        //le mail est écrit dans la langue du profil, pas dans celle du cookie
        $codeLangue = (string) array_search($utilisateur->getIdLangue(), ID_LANGUES, true);
        $traducteurProfil = new Traducteur($codeLangue, $traductions);

        $suggestions = (new RecettesManager($database))->getSuggestions($_SESSION['id_utilisateur']);
        $critique = (new CritiqueFrigo($traducteurProfil))->composer($utilisateur->getNom(), $produits, $suggestions);

        (new Mailer())->envoyer($utilisateur->getEmail(), $critique['sujet'], $critique['html'], $critique['texte']);

        //le message affiché suit la langue de l'interface
        $succes = sprintf($traducteur->t('frigo_mail_envoye'), $utilisateur->getEmail());
    } catch (RuntimeException $e) {
        error_log($e->getMessage());

        //on n'affiche que les clés d'erreur prévues, jamais le message technique d'une autre exception
        $clesMail = ['erreur_mail_config', 'erreur_mail_envoi', 'erreur_mail_utilisateur'];
        $erreur = $traducteur->t(in_array($e->getMessage(), $clesMail, true) ? $e->getMessage() : 'erreur_mail_envoi');
    }
}

?>

<?php require __DIR__ . '/../components/head.php'; ?>

<body>
    <?php require __DIR__ . '/../components/header.php'; ?>

    <main>
        <h1><?= htmlspecialchars($traducteur->t('nav_frigo')) ?></h1>

        <p><a href="ajouter-produit.php"><?= htmlspecialchars($traducteur->t('frigo_ajouter')) ?></a></p>

        <form action="frigo.php" method="POST">
            <button type="submit" name="envoyer_critique" value="1"><?= htmlspecialchars($traducteur->t('frigo_mail_bouton')) ?></button>
        </form>

        <?php if ($succes !== null) { ?>
            <p><?= htmlspecialchars($succes) ?></p>
        <?php } ?>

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
