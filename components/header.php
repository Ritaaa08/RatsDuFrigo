<header class="entete">
    <a class="logo" href="index.php">Rats du Frigo</a>

    <form class="langues" method="POST">
        <button type="submit" name="langue" value="fr">FR</button>
        <button type="submit" name="langue" value="en">EN</button>
    </form>

    <?php if (estConnecte()) { ?>
        <!-- les trois onglets de la maquette : en bas sur téléphone, en haut sur ordinateur -->
        <nav class="onglets">
            <a class="onglet-frigo" href="frigo.php"><?= htmlspecialchars($traducteur->t('nav_frigo')) ?></a>
            <a class="onglet-carnet" href="recettes.php?rubrique=carnet"><?= htmlspecialchars($traducteur->t('rubrique_carnet')) ?></a>
            <a class="onglet-chef" href="recettes.php?rubrique=chef"><?= htmlspecialchars($traducteur->t('rubrique_chef')) ?></a>
        </nav>
        <nav class="compte">
            <?php if (estAdmin()) { ?>
                <a href="admin.php"><?= htmlspecialchars($traducteur->t('nav_admin')) ?></a>
            <?php } ?>
            <a class="lien-profil" href="profil.php"><?= htmlspecialchars($traducteur->t('nav_profil')) ?></a>
        </nav>
    <?php } else { ?>
        <nav class="compte">
            <a href="login.php"><?= htmlspecialchars($traducteur->t('nav_connexion')) ?></a>
            <a href="creerCompte.php"><?= htmlspecialchars($traducteur->t('nav_inscription')) ?></a>
        </nav>
    <?php } ?>
</header>
