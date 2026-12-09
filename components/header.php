<header>
    <p><a href="index.php">Rats du Frigo</a></p>
    <nav>
        <a href="index.php"><?= htmlspecialchars($traducteur->t('nav_catalogue')) ?></a>
        <a href="frigo.php"><?= htmlspecialchars($traducteur->t('nav_frigo')) ?></a>
        <a href="recettes.php"><?= htmlspecialchars($traducteur->t('nav_recettes')) ?></a>
        <a href="profil.php"><?= htmlspecialchars($traducteur->t('nav_profil')) ?></a>
    </nav>
    <form method="POST">
        <button type="submit" name="langue" value="fr">FR</button>
        <button type="submit" name="langue" value="en">EN</button>
    </form>
</header>
