<?php

require_once __DIR__ . '/../src/errors.php';
require_once __DIR__ . '/../src/session.php';
require_once __DIR__ . '/../src/langue.php';
require_once __DIR__ . '/../src/constants.php';
require_once __DIR__ . '/../src/classes/Database.php';
require_once __DIR__ . '/../src/classes/UtilisateursManager.php';

//page privée : il faut être connecté
exigerConnexion();

$titrePage = $traducteur->t('profil_titre');
$erreurs = [];
$idUtilisateur = $_SESSION['id_utilisateur'];

//après l'enregistrement, on revient sur cette page avec ?modifie=1 pour afficher un message
$modifie = filter_input(INPUT_GET, 'modifie') === '1';

//valeurs du formulaire : d'abord celles enregistrées dans la base
$nom = '';
$email = '';
$codeLangue = DEFAULT_LANGUAGE;

try {
    $utilisateursManager = new UtilisateursManager(new Database());
    $utilisateur = $utilisateursManager->getUtilisateur($idUtilisateur);

    if ($utilisateur === null) {
        throw new RuntimeException('Utilisateur introuvable.');
    }

    $nom = $utilisateur->getNom();
    $email = $utilisateur->getEmail();
    //on retrouve le code de la langue ('fr' ou 'en') à partir de son id
    $codeLangue = array_search($utilisateur->getIdLangue(), ID_LANGUES, true);
} catch (Exception $e) {
    error_log($e->getMessage());
    $erreurs[] = 'erreur_generique';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && count($erreurs) === 0) {
    $nom = trim((string) filter_input(INPUT_POST, 'nom'));
    $email = trim((string) filter_input(INPUT_POST, 'email'));
    $codeLangue = (string) filter_input(INPUT_POST, 'langue_profil');
    $motDePasse = (string) filter_input(INPUT_POST, 'mot_de_passe');
    $confirmation = (string) filter_input(INPUT_POST, 'confirmation');

    //le constructeur vérifie le nom, l'e-mail et la langue (0 si le code de langue n'existe pas)
    try {
        $utilisateurModifie = new Utilisateur($nom, $email, ID_LANGUES[$codeLangue] ?? 0, $_SESSION['id_role'], $idUtilisateur);
    } catch (ValidationException $e) {
        $erreurs = $e->getErreurs();
    }

    //le nouveau mot de passe est facultatif : on le vérifie seulement s'il est rempli
    $changerMotDePasse = $motDePasse !== '' || $confirmation !== '';
    if ($changerMotDePasse) {
        if (mb_strlen($motDePasse) < 8) {
            $erreurs[] = 'erreur_mot_de_passe';
        }
        if ($motDePasse !== $confirmation) {
            $erreurs[] = 'erreur_mot_de_passe_confirmation';
        }
    }

    if (count($erreurs) === 0) {
        try {
            //l'e-mail ne doit pas être utilisé par un autre compte
            if ($utilisateursManager->emailExiste($utilisateurModifie->getEmail(), $idUtilisateur)) {
                $erreurs[] = 'erreur_email_pris';
            } else {
                $utilisateursManager->modifierUtilisateur($utilisateurModifie);

                if ($changerMotDePasse) {
                    $utilisateursManager->modifierMotDePasse($idUtilisateur, $motDePasse);
                }

                //on met à jour le nom gardé dans la session, et le site passe dans la langue du profil
                $_SESSION['nom'] = $utilisateurModifie->getNom();
                setcookie('language', $codeLangue, [
                    'expires' => time() + 30 * 24 * 60 * 60,
                    'path' => '/',
                    'httponly' => true,
                ]);

                header('Location: profil.php?modifie=1');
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

<body class="page-profil">
    <?php require __DIR__ . '/../components/header.php'; ?>

    <main>
        <h1><?= htmlspecialchars($traducteur->t('profil_titre')) ?></h1>

        <p><?= htmlspecialchars(sprintf($traducteur->t('profil_role'), $traducteur->t(estAdmin() ? 'role_admin' : 'role_utilisateur'))) ?></p>

        <?php if ($modifie) { ?>
            <p class="message"><?= htmlspecialchars($traducteur->t('profil_modifie')) ?></p>
        <?php } ?>

        <?php if (count($erreurs) > 0) { ?>
            <ul class="erreurs">
                <?php foreach ($erreurs as $erreur) { ?>
                    <li><?= htmlspecialchars($traducteur->t($erreur)) ?></li>
                <?php } ?>
            </ul>
        <?php } ?>

        <form action="profil.php" method="POST">
            <label for="nom"><?= htmlspecialchars($traducteur->t('profil_nom')) ?></label><br>
            <input type="text" id="nom" name="nom" maxlength="50" required value="<?= htmlspecialchars($nom) ?>"><br>

            <label for="email"><?= htmlspecialchars($traducteur->t('profil_email')) ?></label><br>
            <input type="email" id="email" name="email" maxlength="50" required value="<?= htmlspecialchars($email) ?>"><br>

            <label for="langue_profil"><?= htmlspecialchars($traducteur->t('profil_langue')) ?></label><br>
            <select id="langue_profil" name="langue_profil">
                <?php foreach (ID_LANGUES as $code => $id) { ?>
                    <option value="<?= htmlspecialchars($code) ?>" <?= $code === $codeLangue ? 'selected' : '' ?>>
                        <?= htmlspecialchars($traducteur->t('langue_' . $code)) ?>
                    </option>
                <?php } ?>
            </select><br>

            <label for="mot_de_passe"><?= htmlspecialchars($traducteur->t('profil_mot_de_passe')) ?></label><br>
            <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" autocomplete="new-password"><br>

            <label for="confirmation"><?= htmlspecialchars($traducteur->t('profil_confirmation')) ?></label><br>
            <input type="password" id="confirmation" name="confirmation" minlength="8" autocomplete="new-password"><br>

            <button type="submit"><?= htmlspecialchars($traducteur->t('profil_bouton')) ?></button>
        </form>

        <form action="logout.php" method="POST">
            <button type="submit"><?= htmlspecialchars($traducteur->t('nav_deconnexion')) ?></button>
        </form>
    </main>

    <?php require __DIR__ . '/../components/footer.php'; ?>
</body>

</html>
