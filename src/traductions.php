<?php

$traductions = [
    'fr' => [
        //e-mail « la critique de ton frigo » (src/classes/CritiqueFrigo.php)
        //les lignes de produits réutilisent les clés du frigo (frigo_a_consommer, format_date, urgence_*)
        'mail_critique_sujet' => 'La critique de ton frigo : il a des choses à te dire',
        'mail_critique_bonjour' => 'Salut %s,',
        'mail_critique_intro' => "Ici ton frigo. J'ai fait le tour de mes étagères et, franchement, il faut qu'on parle.",
        'mail_critique_produits_titre' => "Ils n'attendent plus que toi (mais plus pour longtemps)",
        'mail_critique_aucun_produit' => "Rien ne presse, tout est encore frais. Je n'ai rien à te reprocher… pour cette fois !",
        'mail_critique_recettes_titre' => 'De quoi les sauver (et te régaler)',
        'mail_critique_recette' => '%s : sauve %d produit(s) de mes étagères, il te manque juste %d ingrédient(s)',
        'mail_critique_aucune_recette' => "Je n'ai trouvé aucune recette avec ce que j'ai à l'intérieur. Un petit tour au marché ?",
        'mail_critique_fin' => 'Allez, à tes casseroles !',
        'mail_critique_signature' => 'Ton frigo (et les Rats du Frigo)',
        'mail_critique_recette_complete' => "%s : sauve %d produit(s) de mes étagères, et tu as déjà tout ce qu'il faut !",

        //bouton d'envoi dans public/frigo.php
        'frigo_mail_bouton' => 'Recevoir la critique de mon frigo par e-mail',
        'frigo_mail_envoye' => "C'est envoyé ! Ton frigo t'a écrit à %s.",

        //erreurs d'envoi (renvoyées par src/classes/Mailer.php)
        'erreur_mail_config' => "Ton frigo est en pause : l'envoi d'e-mails n'est pas disponible pour le moment.",
        'erreur_mail_envoi' => "Oups, la lettre de ton frigo s'est perdue en route. Réessaie plus tard.",
        'erreur_mail_utilisateur' => "Ton compte est introuvable : reconnecte-toi.",

        //public/admin.php
        'admin_titre' => 'Administration',
        'admin_texte' => 'Cette page est réservée aux administrateur·rices.',
        'admin_id' => 'Id',
        'admin_nom' => 'Nom',
        'admin_email' => 'E-mail',
        'admin_role' => 'Rôle',

        //public/profil.php
        'profil_titre' => 'Mon profil',
        'profil_role' => 'Rôle : %s',
        'role_utilisateur' => 'utilisateur·rice',
        'role_admin' => 'administrateur·rice',
        'profil_nom' => 'Nom',
        'profil_email' => 'E-mail',
        'profil_langue' => 'Langue',
        'langue_fr' => 'Français',
        'langue_en' => 'English',
        'profil_mot_de_passe' => "Nouveau mot de passe (laisser vide pour garder l'actuel)",
        'profil_confirmation' => 'Confirmer le nouveau mot de passe',
        'profil_bouton' => 'Enregistrer',
        'profil_modifie' => 'Votre profil a été mis à jour.',

        //public/login.php
        'login_titre' => 'Connexion',
        'login_email' => 'E-mail',
        'login_mot_de_passe' => 'Mot de passe',
        'login_bouton' => 'Se connecter',
        'login_pas_de_compte' => 'Pas encore de compte ? Créer un compte',
        'erreur_champs_obligatoires' => 'Tous les champs sont obligatoires.',
        'erreur_login' => 'E-mail ou mot de passe incorrect.',

        //public/creerCompte.php
        'compte_titre' => 'Créer un compte',
        'compte_nom' => 'Nom',
        'compte_email' => 'E-mail',
        'compte_mot_de_passe' => 'Mot de passe (8 caractères minimum)',
        'compte_confirmation' => 'Confirmer le mot de passe',
        'compte_bouton' => 'Créer mon compte',
        'compte_deja_inscrit' => 'Déjà un compte ? Se connecter',
        'erreur_mot_de_passe' => 'Le mot de passe doit contenir au moins 8 caractères.',
        'erreur_mot_de_passe_confirmation' => 'Les deux mots de passe ne sont pas identiques.',
        'erreur_email_pris' => 'Un compte existe déjà avec cette adresse e-mail.',

        //src/classes/Utilisateur.php
        'erreur_utilisateur_nom' => 'Le nom est obligatoire et ne peut pas dépasser 50 caractères.',
        'erreur_utilisateur_email' => "L'adresse e-mail n'est pas valide (50 caractères au maximum).",
        'erreur_utilisateur_langue' => "La langue choisie n'existe pas.",

        //navigation et pied de page
        'nav_catalogue' => 'Catalogue',
        'nav_frigo' => 'Mon frigo',
        'nav_recettes' => 'Recettes',
        'nav_profil' => 'Profil',
        'nav_connexion' => 'Connexion',
        'nav_deconnexion' => 'Se déconnecter',
        'nav_inscription' => 'Créer un compte',
        'nav_admin' => 'Administration',
        'footer' => 'Rats du Frigo · Margarita Demakova et Marie Lagniaz · HEIG-VD ProgServ2',

        //page d'accueil (public/index.php)
        'accueil_titre' => 'Bienvenue chez les Rats du Frigo 🐀',
        'accueil_texte' => "Ton frigo cache des trésors (et quelques yaourts oubliés). Dis-nous ce que tu as, on te dit quoi cuisiner avant que ça périme.",

        //frigo
        'frigo_ajouter' => 'Ajouter un produit',
        'frigo_vide' => 'Ton frigo est vide.',
        'frigo_indisponible' => 'Le frigo est indisponible pour le moment.',
        'frigo_a_consommer' => 'à consommer avant le',
        'format_date' => 'd.m.Y',
        'bouton_supprimer' => 'Supprimer',

        //niveaux d'urgence (renvoyés par Produit::getUrgence())
        'urgence_perime' => 'périmé',
        'urgence_urgent' => 'urgent',
        'urgence_bientot' => 'bientôt',
        'urgence_ok' => 'OK',

        //formulaire d'ajout d'un produit
        'ajout_ingredient' => 'Ingrédient',
        'ajout_choisir' => '-- Choisir --',
        'ajout_quantite' => 'Quantité',
        'ajout_date' => 'Date de péremption',
        'ajout_bouton' => 'Ajouter',
        'ajout_retour' => 'Retour au frigo',
        'ajout_indisponible' => 'Le formulaire est indisponible pour le moment.',
        'ajout_echec' => "Le produit n'a pas pu être ajouté. Réessayez plus tard.",

        //messages d'erreur (renvoyés par Produit et par ajouter-produit.php)
        'erreur_ingredient' => 'Choisissez un ingrédient dans la liste.',
        'erreur_quantite' => 'La quantité doit être comprise entre 1 et 999.',
        'erreur_date' => "La date de péremption n'est pas valide.",

        //recettes.php
        'rubrique_chef' => 'Le livre du chef',
        'rubrique_carnet' => 'Mon carnet',
        'recettes_vide' => 'Aucune recette pour le moment.',
        'recette_creer' => 'Créer une recette',
        'recette_duree' => '%d min',
        'difficulte_facile' => 'Facile',
        'difficulte_moyen' => 'Moyen',
        'difficulte_difficile' => 'Difficile',
        'difficulte_inconnue' => 'Inconnue',
        'erreur_rubrique' => 'Cette rubrique n\'existe pas.',
        'erreur_generique' => 'Une erreur est survenue. Réessayez plus tard.',

        //src/classes/Recette.php
        'erreur_recette_titre_obligatoire' => 'Le titre est obligatoire.',
        'erreur_recette_titre_long' => 'Le titre ne peut pas dépasser 50 caractères.',
        'erreur_recette_notes_longues' => 'Les notes ne peuvent pas dépasser 500 caractères.',
        'erreur_recette_lien_long' => 'Le lien ne peut pas dépasser 2048 caractères.',
        'erreur_recette_lien_protocole' => 'Le lien doit commencer par http:// ou https://.',
        'erreur_recette_notes_ou_lien' => 'Indiquez au moins des notes ou un lien.',
        'erreur_recette_temps' => 'Durée invalide : elle doit être comprise entre 1 et 9999 minutes.',
        'erreur_recette_personnes' => 'Nombre de personnes invalide : il doit être entre 1 et 100.',
        'erreur_recette_difficulte' => "La difficulté choisie n'existe pas.",
        'erreur_recette_ingredient_requis' => 'Ajoutez au moins un ingrédient.',
        'erreur_recette_ingredient_doublon' => "Un ingrédient ne peut être ajouté qu'une seule fois.",
        'erreur_recette_quantite_longue' => 'La quantité ne peut pas dépasser 30 caractères.',

        //public/recette.php
        'recette_titre_defaut' => 'Recette',
        'recette_temps' => 'Temps : %d min',
        'recette_pour' => 'Pour %d personne(s)',
        'recette_difficulte' => 'Difficulté : %s',
        'recette_voir' => 'Voir la recette',
        'recette_ingredients' => 'Ingrédients',
        'recette_retour' => 'Voir les recettes',
        'recette_invalide' => 'Recette invalide.',
        'recette_introuvable' => "Cette recette n'existe pas.",

        //creerRecette.php
        'creer_titre' => 'Titre',
        'creer_notes' => 'Notes',
        'creer_lien' => 'Lien',
        'creer_temps' => 'Temps de préparation (min)',
        'creer_personnes' => 'Nombre de personnes',
        'creer_difficulte' => 'Difficulté',
        'creer_enregistrer' => 'Enregistrer',
        'creer_retour' => 'Retour au carnet',
        'erreur_creer_ingredients_indisponible' => 'La liste des ingrédients est indisponible pour le moment.',

        //accès refusé et administration
        'acces_refuse_titre' => 'Accès refusé',
        'acces_refuse_texte' => "Vous n'avez pas le droit d'accéder à cette page.",
        'acces_refuse_retour' => "Retour à l'accueil",
    ],
    'en' => [
        //e-mail « la critique de ton frigo » (src/classes/CritiqueFrigo.php)
        //les lignes de produits réutilisent les clés du frigo (frigo_a_consommer, format_date, urgence_*)
        'mail_critique_sujet' => 'Your fridge review: it has a few things to say',
        'mail_critique_bonjour' => 'Hi %s,',
        'mail_critique_intro' => "Your fridge here. I've checked all my shelves and, honestly, we need to talk.",
        'mail_critique_produits_titre' => 'Waiting for you (but not for long)',
        'mail_critique_aucun_produit' => 'No rush, everything is still fresh. Nothing to complain about… this time!',
        'mail_critique_recettes_titre' => 'How to save them (and treat yourself)',
        'mail_critique_recette' => '%s: saves %d product(s) from my shelves, you only need %d more ingredient(s)',
        'mail_critique_aucune_recette' => "I couldn't find a single recipe with what I've got inside. Time for a trip to the market?",
        'mail_critique_fin' => 'Now go grab your pans!',
        'mail_critique_signature' => 'Your fridge (and the Rats du Frigo)',
        'mail_critique_recette_complete' => '%s: saves %d product(s) from my shelves, and you already have everything!',

        //bouton d'envoi dans public/frigo.php
        'frigo_mail_bouton' => 'Get my fridge review by e-mail',
        'frigo_mail_envoye' => 'Sent! Your fridge has written to %s.',

        //erreurs d'envoi (renvoyées par src/classes/Mailer.php)
        'erreur_mail_config' => 'Your fridge lost its pen: sending e-mails is not available at the moment.',
        'erreur_mail_envoi' => "Oops, your fridge's letter got lost on the way. Please try again later.",
        'erreur_mail_utilisateur' => 'Your account could not be found: please log in again.',

        //public/admin.php
        'admin_titre' => 'Administration',
        'admin_texte' => 'This page is for administrators only.',
        'admin_id' => 'Id',
        'admin_nom' => 'Name',
        'admin_email' => 'E-mail',
        'admin_role' => 'Role',

        //public/profil.php
        'profil_titre' => 'My profile',
        'profil_role' => 'Role: %s',
        'role_utilisateur' => 'user',
        'role_admin' => 'administrator',
        'profil_nom' => 'Name',
        'profil_email' => 'E-mail',
        'profil_langue' => 'Language',
        'langue_fr' => 'Français',
        'langue_en' => 'English',
        'profil_mot_de_passe' => 'New password (leave empty to keep the current one)',
        'profil_confirmation' => 'Confirm the new password',
        'profil_bouton' => 'Save',
        'profil_modifie' => 'Your profile has been updated.',

        //public/login.php
        'login_titre' => 'Log in',
        'login_email' => 'E-mail',
        'login_mot_de_passe' => 'Password',
        'login_bouton' => 'Log in',
        'login_pas_de_compte' => 'No account yet? Create one',
        'erreur_champs_obligatoires' => 'All fields are required.',
        'erreur_login' => 'Incorrect e-mail or password.',

        //public/creerCompte.php
        'compte_titre' => 'Create an account',
        'compte_nom' => 'Name',
        'compte_email' => 'E-mail',
        'compte_mot_de_passe' => 'Password (at least 8 characters)',
        'compte_confirmation' => 'Confirm the password',
        'compte_bouton' => 'Create my account',
        'compte_deja_inscrit' => 'Already have an account? Log in',
        'erreur_mot_de_passe' => 'The password must contain at least 8 characters.',
        'erreur_mot_de_passe_confirmation' => 'The two passwords do not match.',
        'erreur_email_pris' => 'An account already exists with this e-mail address.',

        //src/classes/Utilisateur.php
        'erreur_utilisateur_nom' => 'The name is required and cannot exceed 50 characters.',
        'erreur_utilisateur_email' => 'The e-mail address is not valid (50 characters maximum).',
        'erreur_utilisateur_langue' => 'The selected language does not exist.',

        //navigation et pied de page
        'nav_catalogue' => 'Catalogue',
        'nav_frigo' => 'My fridge',
        'nav_recettes' => 'Recipes',
        'nav_profil' => 'Profile',
        'nav_connexion' => 'Log in',
        'nav_deconnexion' => 'Log out',
        'nav_inscription' => 'Sign up',
        'nav_admin' => 'Administration',
        'footer' => 'Rats du Frigo · Margarita Demakova and Marie Lagniaz · HEIG-VD ProgServ2',

        //page d'accueil (public/index.php)
        'accueil_titre' => 'Welcome to Rats du Frigo ',
        'accueil_texte' => "Your fridge is full of treasures (and a few forgotten yogurts). Tell us what you have, we'll tell you what to cook before it goes off.",

        //frigo
        'frigo_ajouter' => 'Add a product',
        'frigo_vide' => 'Your fridge is empty.',
        'frigo_indisponible' => 'The fridge is unavailable at the moment.',
        'frigo_a_consommer' => 'best before',
        'format_date' => 'd/m/Y',
        'bouton_supprimer' => 'Delete',

        //niveaux d'urgence (renvoyés par Produit::getUrgence())
        'urgence_perime' => 'expired',
        'urgence_urgent' => 'urgent',
        'urgence_bientot' => 'soon',
        'urgence_ok' => 'OK',

        //formulaire d'ajout d'un produit
        'ajout_ingredient' => 'Ingredient',
        'ajout_choisir' => '-- Choose --',
        'ajout_quantite' => 'Quantity',
        'ajout_date' => 'Expiry date',
        'ajout_bouton' => 'Add',
        'ajout_retour' => 'Back to the fridge',
        'ajout_indisponible' => 'The form is unavailable at the moment.',
        'ajout_echec' => 'The product could not be added. Please try again later.',

        //messages d'erreur (renvoyés par Produit et par ajouter-produit.php)
        'erreur_ingredient' => 'Choose an ingredient from the list.',
        'erreur_quantite' => 'The quantity must be between 1 and 999.',
        'erreur_date' => 'The expiry date is not valid.',

        //recettes.php
        'rubrique_chef' => "The chef's book",
        'rubrique_carnet' => 'My notebook',
        'recettes_vide' => 'No recipes yet.',
        'recette_creer' => 'Create a recipe',
        'recette_duree' => '%d min',
        'difficulte_facile' => 'Easy',
        'difficulte_moyen' => 'Medium',
        'difficulte_difficile' => 'Hard',
        'difficulte_inconnue' => 'Unknown',
        'erreur_rubrique' => 'This section does not exist.',
        'erreur_generique' => 'Something went wrong. Please try again later.',

        //src/classes/Recette.php
        'erreur_recette_titre_obligatoire' => 'The title is required.',
        'erreur_recette_titre_long' => 'The title cannot exceed 50 characters.',
        'erreur_recette_notes_longues' => 'The notes cannot exceed 500 characters.',
        'erreur_recette_lien_long' => 'The link cannot exceed 2048 characters.',
        'erreur_recette_lien_protocole' => 'The link must start with http:// or https://.',
        'erreur_recette_notes_ou_lien' => 'Enter at least notes or a link.',
        'erreur_recette_temps' => 'Invalid duration: it must be between 1 and 9999 minutes.',
        'erreur_recette_personnes' => 'Invalid number of people: it must be between 1 and 100.',
        'erreur_recette_difficulte' => 'The selected difficulty does not exist.',
        'erreur_recette_ingredient_requis' => 'Add at least one ingredient.',
        'erreur_recette_ingredient_doublon' => 'An ingredient can only be added once.',
        'erreur_recette_quantite_longue' => 'The quantity cannot exceed 30 characters.',

        //public/recette.php
        'recette_titre_defaut' => 'Recipe',
        'recette_temps' => 'Time: %d min',
        'recette_pour' => 'For %d person(s)',
        'recette_difficulte' => 'Difficulty: %s',
        'recette_voir' => 'View the recipe',
        'recette_ingredients' => 'Ingredients',
        'recette_retour' => 'Back to recipes',
        'recette_invalide' => 'Invalid recipe.',
        'recette_introuvable' => 'This recipe does not exist.',

        //creerRecette.php
        'creer_titre' => 'Title',
        'creer_notes' => 'Notes',
        'creer_lien' => 'Link',
        'creer_temps' => 'Preparation time (min)',
        'creer_personnes' => 'Number of people',
        'creer_difficulte' => 'Difficulty',
        'creer_enregistrer' => 'Save',
        'creer_retour' => 'Back to the notebook',
        'erreur_creer_ingredients_indisponible' => 'The ingredient list is unavailable at the moment.',

        //noms des ingrédients et des catégories (la clé contient l'id de la base ; en français, c'est le nom de la base qui s'affiche)
        'categorie_1' => 'Vegetables',
        'categorie_2' => 'Fruit',
        'categorie_3' => 'Dairy and eggs',
        'categorie_4' => 'Meat and fish',
        'categorie_5' => 'Drinks',
        'categorie_6' => 'Groceries',
        'ingredient_1' => 'Tomato',
        'ingredient_2' => 'Courgette',
        'ingredient_3' => 'Aubergine',
        'ingredient_4' => 'Pepper',
        'ingredient_5' => 'Onion',
        'ingredient_6' => 'Lettuce',
        'ingredient_7' => 'Apple',
        'ingredient_8' => 'Banana',
        'ingredient_9' => 'Milk',
        'ingredient_10' => 'Yoghurt',
        'ingredient_11' => 'Eggs',
        'ingredient_12' => 'Gruyère',
        'ingredient_13' => 'Mozzarella',
        'ingredient_14' => 'Butter',
        'ingredient_15' => 'Ham',
        'ingredient_16' => 'Chicken',
        'ingredient_17' => 'Orange juice',
        'ingredient_18' => 'Coconut milk',
        'ingredient_19' => 'Rice',
        'ingredient_20' => 'Flour',
        'ingredient_21' => 'Sugar',
        'ingredient_22' => 'Salt',
        'ingredient_23' => 'Olive oil',

        //accès refusé et administration
        'acces_refuse_titre' => 'Access denied',
        'acces_refuse_texte' => 'You are not allowed to access this page.',
        'acces_refuse_retour' => 'Back to home',
    ],
];
