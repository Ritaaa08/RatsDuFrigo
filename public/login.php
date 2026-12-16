<?php

require_once __DIR__ . '/../src/errors.php';
require_once __DIR__ . '/../src/session.php';
require_once __DIR__ . '/../src/langue.php';
require_once __DIR__ . '/../src/classes/Database.php';
require_once __DIR__ . '/../src/classes/UtilisateursManager.php';

//une personne déjà connectée n'a pas besoin de se reconnecter
if (estConnecte()) {
    header('Location: index.php');
    exit;
}

$titrePage = $traducteur->t('login_titre');
$erreurs = [];

//e-mail réaffiché dans le formulaire (jamais le mot de passe)
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) filter_input(INPUT_POST, 'email'));
    $motDePasse = (string) filter_input(INPUT_POST, 'mot_de_passe');

    //comme dans l'exemple du cours : les deux champs sont obligatoires
    if ($email === '' || $motDePasse === '') {
        $erreurs[] = 'erreur_champs_obligatoires';
    } else {
        try {
            $utilisateursManager = new UtilisateursManager(new Database());
            $utilisateur = $utilisateursManager->verifierConnexion($email, $motDePasse);

            //même message si l'e-mail ou le mot de passe est faux : on ne dit pas quels e-mails ont un compte
            if ($utilisateur === null) {
                $erreurs[] = 'erreur_login';
            } else {
                connecter($utilisateur->getId(), $utilisateur->getIdRole(), $utilisateur->getNom());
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

<body class="page-compte">
    <?php require __DIR__ . '/../components/header.php'; ?>

    <main>
        <h1><?= htmlspecialchars($traducteur->t('login_titre')) ?></h1>

        <?php if (count($erreurs) > 0) { ?>
            <ul class="erreurs">
                <?php foreach ($erreurs as $erreur) { ?>
                    <li><?= htmlspecialchars($traducteur->t($erreur)) ?></li>
                <?php } ?>
            </ul>
        <?php } ?>

        <form action="login.php" method="POST">
            <label for="email"><?= htmlspecialchars($traducteur->t('login_email')) ?></label><br>
            <input type="email" id="email" name="email" maxlength="50" required autocomplete="email" value="<?= htmlspecialchars($email) ?>"><br>

            <label for="mot_de_passe"><?= htmlspecialchars($traducteur->t('login_mot_de_passe')) ?></label><br>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required autocomplete="current-password"><br>

            <button type="submit"><?= htmlspecialchars($traducteur->t('login_bouton')) ?></button>
        </form>

        <p class="lien-bas"><a href="creerCompte.php"><?= htmlspecialchars($traducteur->t('login_pas_de_compte')) ?></a></p>
    </main>

    <?php require __DIR__ . '/../components/footer.php'; ?>
</body>

</html>
