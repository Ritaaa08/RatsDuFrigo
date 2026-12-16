<?php

require_once __DIR__ . '/../src/errors.php';
require_once __DIR__ . '/../src/session.php';
require_once __DIR__ . '/../src/langue.php';
require_once __DIR__ . '/../src/classes/Database.php';
require_once __DIR__ . '/../src/classes/UtilisateursManager.php';

//page réservée à l'admin : sinon login.php ou page 403 (comme admin.php dans l'exemple du cours)
exigerAdmin();

$titrePage = $traducteur->t('admin_titre');
$erreur = null;
$utilisateurs = [];

try {
    $utilisateursManager = new UtilisateursManager(new Database());
    $utilisateurs = $utilisateursManager->getUtilisateurs();
} catch (Exception $e) {
    error_log($e->getMessage());
    $erreur = 'erreur_generique';
}
?>

<?php require __DIR__ . '/../components/head.php'; ?>

<body class="page-admin">
    <?php require __DIR__ . '/../components/header.php'; ?>

    <main>
        <h1><?= htmlspecialchars($traducteur->t('admin_titre')) ?></h1>
        <p><?= htmlspecialchars($traducteur->t('admin_texte')) ?></p>

        <?php if ($erreur !== null) { ?>
            <p class="message"><?= htmlspecialchars($traducteur->t($erreur)) ?></p>
        <?php } ?>

        <table>
            <thead>
                <tr>
                    <th><?= htmlspecialchars($traducteur->t('admin_id')) ?></th>
                    <th><?= htmlspecialchars($traducteur->t('admin_nom')) ?></th>
                    <th><?= htmlspecialchars($traducteur->t('admin_email')) ?></th>
                    <th><?= htmlspecialchars($traducteur->t('admin_role')) ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($utilisateurs as $utilisateur) { ?>
                    <tr>
                        <td><?= htmlspecialchars($utilisateur->getId()) ?></td>
                        <td><?= htmlspecialchars($utilisateur->getNom()) ?></td>
                        <td><?= htmlspecialchars($utilisateur->getEmail()) ?></td>
                        <td><?= htmlspecialchars($traducteur->t($utilisateur->getIdRole() === ID_ROLE_ADMIN ? 'role_admin' : 'role_utilisateur')) ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </main>

    <?php require __DIR__ . '/../components/footer.php'; ?>
</body>

</html>
