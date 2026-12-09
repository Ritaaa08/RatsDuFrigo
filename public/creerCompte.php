<?php

require_once __DIR__ . '/../src/errors.php';
require_once __DIR__ . '/../src/session.php';
require_once __DIR__ . '/../src/langue.php';
require_once __DIR__ . '/../src/constants.php';
require_once __DIR__ . '/../src/classes/Database.php';
require_once __DIR__ . '/../src/classes/UtilisateursManager.php';

//une personne déjà connectée n'a pas besoin de créer un compte
if (estConnecte()) {
    header('Location: index.php');
    exit;
}

$titrePage = $traducteur->t('compte_titre');
$erreurs = [];

//valeurs réaffichées dans le formulaire (jamais le mot de passe)
$nom = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim((string) filter_input(INPUT_POST, 'nom'));
    $email = trim((string) filter_input(INPUT_POST, 'email'));
    //pas de trim sur les mots de passe : un espace peut en faire partie
    $motDePasse = (string) filter_input(INPUT_POST, 'mot_de_passe');
    $confirmation = (string) filter_input(INPUT_POST, 'confirmation');

    //le compte prend la langue actuelle du site
    try {
        $utilisateur = new Utilisateur($nom, $email, ID_LANGUES[$traducteur->getLangue()]);
    } catch (ValidationException $e) {
        $erreurs = $e->getErreurs();
    }

    //au moins 8 caractères ; au plus 72 octets (au-delà, password_hash ignore la fin) ; pas de caractère nul (password_hash le refuse)
    if (mb_strlen($motDePasse) < 8 || strlen($motDePasse) > 72 || str_contains($motDePasse, "\0")) {
        $erreurs[] = 'erreur_mot_de_passe';
    }

    if ($motDePasse !== $confirmation) {
        $erreurs[] = 'erreur_mot_de_passe_confirmation';
    }

    if (count($erreurs) === 0) {
        try {
            $utilisateursManager = new UtilisateursManager(new Database());

            if ($utilisateursManager->emailExiste($utilisateur->getEmail())) {
                $erreurs[] = 'erreur_email_pris';
            } else {
                $id = $utilisateursManager->ajouterUtilisateur($utilisateur, $motDePasse);
                //le compte est créé : on connecte directement la personne
                connecter($id, ID_ROLE_UTILISATEUR);
                header('Location: index.php');
                exit;
            }
        } catch (Exception $e) {
            error_log($e->getMessage());
            $erreurs[] = 'erreur_generique';
        }
    }
}
?>

<?php require __DIR__ . '/../components/head.php'; ?>

<body>
    <?php require __DIR__ . '/../components/header.php'; ?>

    <main>
        <h1><?= htmlspecialchars($traducteur->t('compte_titre')) ?></h1>

        <?php if (count($erreurs) > 0) { ?>
            <ul>
                <?php foreach ($erreurs as $erreur) { ?>
                    <li><?= htmlspecialchars($traducteur->t($erreur)) ?></li>
                <?php } ?>
            </ul>
        <?php } ?>

        <form action="creerCompte.php" method="POST">
            <label for="nom"><?= htmlspecialchars($traducteur->t('compte_nom')) ?></label><br>
            <input type="text" id="nom" name="nom" maxlength="50" required value="<?= htmlspecialchars($nom) ?>"><br>

            <label for="email"><?= htmlspecialchars($traducteur->t('compte_email')) ?></label><br>
            <input type="email" id="email" name="email" maxlength="50" required value="<?= htmlspecialchars($email) ?>"><br>

            <label for="mot_de_passe"><?= htmlspecialchars($traducteur->t('compte_mot_de_passe')) ?></label><br>
            <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" maxlength="72" required autocomplete="new-password"><br>

            <label for="confirmation"><?= htmlspecialchars($traducteur->t('compte_confirmation')) ?></label><br>
            <input type="password" id="confirmation" name="confirmation" minlength="8" maxlength="72" required autocomplete="new-password"><br>

            <button type="submit"><?= htmlspecialchars($traducteur->t('compte_bouton')) ?></button>
        </form>

        <p><a href="login.php"><?= htmlspecialchars($traducteur->t('compte_deja_inscrit')) ?></a></p>
    </main>

    <?php require __DIR__ . '/../components/footer.php'; ?>
</body>

</html>
