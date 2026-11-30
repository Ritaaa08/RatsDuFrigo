<?php

$traductions = [
    'fr' => [
        //navigation et pied de page
        'nav_catalogue' => 'Catalogue',
        'nav_frigo' => 'Mon frigo',
        'nav_recettes' => 'Recettes',
        'footer' => 'Rats du Frigo · Margarita Demakova et Marie Lagniaz · HEIG-VD ProgServ2',

        //catalogue
        'catalogue_titre' => "Catalogue d'ingrédients",
        'catalogue_indisponible' => 'Le catalogue est indisponible pour le moment.',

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
    ],
    'en' => [
        //navigation et pied de page
        'nav_catalogue' => 'Catalogue',
        'nav_frigo' => 'My fridge',
        'nav_recettes' => 'Recipes',
        'footer' => 'Rats du Frigo · Margarita Demakova and Marie Lagniaz · HEIG-VD ProgServ2',

        //catalogue
        'catalogue_titre' => 'Ingredient catalogue',
        'catalogue_indisponible' => 'The catalogue is unavailable at the moment.',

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
    ],
];
