# Rats du Frigo

Notre site est disponible sur : https://ratsdufrigo.thenox.ch

Rats du Frigo est une application web pour gérer les produits de son frigo et
ses recettes, afin de cuisiner à temps ce qui va bientôt périmer et de réduire
le gaspillage.

Projet réalisé dans le cadre du cours _Programmation serveur 2 (ProgServ2)_ à la
[HEIG-VD](https://heig-vd.ch), année académique 2026-2027, à partir du modèle de
projet du cours.

Équipe : Margarita Demakova et Marie Lagniaz.

Le détail du projet se trouve dans le
[cahier des charges](cahier-des-charges.md).

## Fonctionnalités réalisées

- **Catalogue** : la liste des ingrédients, par catégorie.
- **Mon frigo** : les produits classés par date de péremption, avec leur niveau
  d'urgence (périmé, urgent, bientôt, OK). On peut ajouter et supprimer un
  produit.
- **Recettes** : le livre du chef (recettes de base) et mon carnet (recettes
  personnelles). On peut voir, créer et supprimer une recette.
- **Multilingue** : le site s'affiche en français ou en anglais, avec les
  boutons FR / EN du menu.
- **Comptes** : inscription, connexion, déconnexion et profil (nom, e-mail, mot
  de passe, langue). Il faut être connecté pour utiliser le site, et chacun ne
  voit que son frigo et son carnet.

## Structure du projet

- `public/` : les pages du site. En ligne, c'est le seul dossier accessible
  depuis le web.
- `components/` : les morceaux communs à toutes les pages (head, header,
  footer).
- `src/classes/` : les classes de l'application (`Recette`,`Produit`,
  `Ingredient`), les managers qui font les requêtes SQL, `Database`
  et`ValidationException`.
- `src/interfaces/` : les interfaces des managers.
- `src/constants.php` : les valeurs fixes.
- `src/errors.php` : affiche un message neutre en cas d'erreur imprévue.
- `src/db/` : les scripts SQL (`schema.sql`, `donnees-reference.sql`, et
  `donnees-test.sql` pour le local uniquement).
- `config/database.ini.example` : le modèle de configuration de la base de
  données. Le vrai fichier `config/database.ini` ne va jamais dans Git.

## Lancer le projet en local

1. Ouvrir le dossier du projet dans Visual Studio Code, puis choisir _"Reopen in
   Container"_.
2. Dans le terminal, démarrer les services :

   ```bash
   docker compose up -d
   ```

3. Copier `config/database.ini.example` en `config/database.ini`. Les valeurs
   par défaut correspondent à `compose.yaml`.
4. Ouvrir phpMyAdmin sur <http://localhost:9090> (identifiants dans
   `compose.yaml`), choisir la base `my_database`, puis exécuter dans l'onglet
   SQL, dans cet ordre : `schema.sql`, `donnees-reference.sql` et
   `donnees-test.sql`.
5. Ouvrir le site sur <http://localhost:8080/public/index.php>.

## Multilingue (français / anglais)

- **Traductions** : tous les textes de l'interface sont dans
  `src/traductions.php`, avec une clé par texte et sa version en français et en
  anglais.
- **Choix de la langue** : la langue est gardée 30 jours dans un cookie
  `language`. Elle n'est acceptée que si elle fait partie de
  `LANGUES_DISPONIBLES` (`src/constants.php`) ; sinon, le site s'affiche en
  français.
- **Classe `Traducteur`** : elle vérifie la langue dans son constructeur.
  `$traducteur->t('cle')` renvoie le texte dans la langue choisie, sinon en
  français, sinon la clé elle-même (ce qui montre qu'une traduction manque).
- **Changement de langue** (`src/langue.php`) : les boutons FR / EN envoient un
  formulaire (POST). La langue est vérifiée, le cookie est créé avec
  `setcookie()` avant tout affichage (avec `HttpOnly`), puis la
  même page est rechargée.
- **Classes** : `Produit` et `Recette` renvoient des clés de traduction au lieu
  de phrases, et c'est la page qui les traduit. Une classe n'a pas besoin de
  connaître la langue de l'utilisateur.
- **Formats** : la date suit la langue (`d.m.Y` en français, `d/m/Y` en
  anglais), tout comme l'attribut `<html lang>`.

Limites et cas particuliers :

- **Recettes** : le titre, les notes et les quantités sont écrits par les
  utilisateurs. Ils ne sont pas traduits et restent dans leur langue d'origine.
- **Ingrédients et catégories** : leurs noms viennent de la base de données. La
  version anglaise est dans `src/traductions.php`, avec les clés
  `ingredient_<id>` et `categorie_<id>`. Un nouvel ingrédient sans traduction
  s'affiche avec son nom de la base.
- **Ordre du catalogue** : en anglais, le catalogue reste trié selon les noms
  français, car c'est la base de données qui fait le tri.
- **Message d'erreur** : le message d'erreur générique (`src/errors.php`)
  s'affiche en français et en anglais en même temps. Il doit pouvoir s'afficher
  même si le traducteur n'a pas pu se charger.

## Sécurité

- **Injections SQL** : toutes les requêtes utilisent des requêtes préparées
  (`prepare` + `bindValue`).
- **XSS** : toutes les données affichées passent par `htmlspecialchars`.
- **Validation** : les données sont vérifiées côté serveur, dans le constructeur
  des classes. Un objet avec des données invalides ne peut pas être créé.
- **Nettoyage des saisies** : les champs sont lus avec `filter_input`, et les
  identifiants avec `FILTER_VALIDATE_INT`.
- **Suppressions** : uniquement par formulaire (POST), et seulement sur les
  données de l'utilisateur.
- **Erreurs** : un message neutre s'affiche à l'écran, et le détail va dans le
  journal du serveur.
- **Configuration** : en ligne, `config/` et `src/` ne sont pas accessibles
  depuis le web.

Limites connues :

- Il n'y a pas de protection contre les attaques CSRF (pas d'option `SameSite`
  sur les cookies).
- L'identifiant de session ne change pas à la connexion (`session_regenerate_id`
  n'est pas vu dans le cours).

## Utilisation de l'IA

Nous avons utilisé **Claude Code (Anthropic)** pour :

- nous aider à nous souvenir comment créer le MLD et le MPD de la base de
  données en demandant des explications sur des notions pas vues ou oubliées ;
- aider à écrire les scripts SQL du dossier `src/db/` surtout pour les données
  de test et les requêtes de test.

Pour les séances 5 à 7, nous l'avons aussi utilisé pour :

- nous expliquer la POO (classes, managers, interfaces) et nous aider à
  organiser nos classes ;
- proposer du code pour certaines parties, par exemple les composants communs
  (head, header, footer) et l'ajout et suppression de produits dans le frigo ;
- relire notre code, trouver des bugs et nous expliquer comment le code
  fonctionne et comment on peut corriger les bugs (étape par étape) ;
- après les remarques du prof, nous aider à déplacer la validation dans les
  constructeurs ;
- vérifier la sécurité de l'application (injections SQL, XSS, affichage des
  erreurs) et proposer des corrections ;
- tester les pages et nous guider pour Git (branches, pull requests) quand on a
  eu des difficultés.

Pour la séance 8 (multilingue), nous l'avons utilisé pour :

- traduire le reste des textes en anglais, après avoir traduit les premiers à la
  main, pour gagner du temps sur un travail répétitif ;
- créer la méthode `t()` de la classe `Traducteur`
  (`src/classes/Traducteur.php`). Elle cherche la clé dans la langue choisie et
  renvoie sa traduction, sinon le texte français. Nous avons relu et commenté le
  code avant de l'ajouter ;
- proposer `sprintf` avec `%d` et `%s` pour les textes qui contiennent un nombre
  ou un mot, par exemple « Pour 4 personne(s) » ou « 30 min » ;
- traduire les noms des ingrédients et des catégories qui viennent de la base de
  données, avec les clés `ingredient_<id>` et `categorie_<id>`.

Ce qui a été généré par l'IA a été testé, vérifié et corrigé par le groupe.
