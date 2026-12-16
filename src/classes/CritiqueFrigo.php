<?php

require_once __DIR__ . '/Traducteur.php';
require_once __DIR__ . '/Produit.php';

//prépare le contenu de l'e-mail « la critique de ton frigo »
//cette classe ne lit pas la base et n'envoie rien : elle reçoit les produits et les recettes suggérées,
//et renvoie le sujet + le texte en HTML + le texte brut, prêts à être donnés à Mailer
class CritiqueFrigo {
    private Traducteur $traducteur;

    //le traducteur doit être dans la langue du profil de la personne (pas forcément celle du site)
    public function __construct(Traducteur $traducteur) {
        $this->traducteur = $traducteur;
    }

    //$produits : les produits du frigo, déjà triés du plus urgent au moins urgent par ProduitsManager
    //$suggestions : les recettes renvoyées par RecettesManager::getSuggestions()
    public function composer(string $nom, array $produits, array $suggestions): array {
        $html = '';
        $texte = '';

        //salutation et introduction
        $bonjour = sprintf($this->traducteur->t('mail_critique_bonjour'), $nom);
        $intro = $this->traducteur->t('mail_critique_intro');
        $html .= '<p>' . htmlspecialchars($bonjour) . '</p>';
        $html .= '<p>' . htmlspecialchars($intro) . '</p>';
        $texte .= $bonjour . "\n\n" . $intro . "\n\n";

        //on garde seulement les produits « urgent » et « bientôt » (0 à 5 jours) : un produit périmé ne se mange plus
        $aConsommer = [];
        foreach ($produits as $produit) {
            if ($produit->getUrgence() === 'urgence_urgent' || $produit->getUrgence() === 'urgence_bientot') {
                $aConsommer[] = $produit;
            }
        }

        //1. les produits à consommer rapidement
        $titreProduits = $this->traducteur->t('mail_critique_produits_titre');
        $html .= '<h2>' . htmlspecialchars($titreProduits) . '</h2>';
        $texte .= $titreProduits . "\n";

        if (count($aConsommer) === 0) {
            //rien ne presse : pas besoin de proposer des recettes
            $aucunProduit = $this->traducteur->t('mail_critique_aucun_produit');
            $html .= '<p>' . htmlspecialchars($aucunProduit) . '</p>';
            $texte .= $aucunProduit . "\n\n";
        } else {
            $html .= '<ul>';
            foreach ($aConsommer as $produit) {
                $ligne = $this->ligneProduit($produit);
                $html .= '<li>' . htmlspecialchars($ligne) . '</li>';
                $texte .= '- ' . $ligne . "\n";
            }
            $html .= '</ul>';
            $texte .= "\n";

            //2. les recettes qui permettent de les sauver
            $titreRecettes = $this->traducteur->t('mail_critique_recettes_titre');
            $html .= '<h2>' . htmlspecialchars($titreRecettes) . '</h2>';
            $texte .= $titreRecettes . "\n";

            if (count($suggestions) === 0) {
                $aucuneRecette = $this->traducteur->t('mail_critique_aucune_recette');
                $html .= '<p>' . htmlspecialchars($aucuneRecette) . '</p>';
                $texte .= $aucuneRecette . "\n\n";
            } else {
                $html .= '<ul>';
                foreach ($suggestions as $suggestion) {
                    //s'il ne manque rien, on le dit autrement (plutôt que « il te manque 0 ingrédient »)
                    if ($suggestion['nb_manquants'] === 0) {
                        $ligne = sprintf($this->traducteur->t('mail_critique_recette_complete'), $suggestion['titre'], $suggestion['nb_sauves']);
                    } else {
                        $ligne = sprintf($this->traducteur->t('mail_critique_recette'), $suggestion['titre'], $suggestion['nb_sauves'], $suggestion['nb_manquants']);
                    }
                    $html .= '<li>' . htmlspecialchars($ligne) . '</li>';
                    $texte .= '- ' . $ligne . "\n";
                }
                $html .= '</ul>';
                $texte .= "\n";
            }
        }

        //fin et signature
        $fin = $this->traducteur->t('mail_critique_fin');
        $signature = $this->traducteur->t('mail_critique_signature');
        $html .= '<p>' . htmlspecialchars($fin) . '<br>' . htmlspecialchars($signature) . '</p>';
        $texte .= $fin . "\n" . $signature . "\n";

        return [
            'sujet' => $this->traducteur->t('mail_critique_sujet'),
            'html' => $html,
            'texte' => $texte,
        ];
    }

    //même présentation que dans frigo.php, par exemple : « Tomate × 4 — à consommer avant le 15.12.2026 (urgent) »
    private function ligneProduit(Produit $produit): string {
        $nom = $this->traducteur->t('ingredient_' . $produit->getIdIngredient(), $produit->getNomIngredient());
        $date = date($this->traducteur->t('format_date'), strtotime($produit->getDatePeremption()));
        $urgence = $this->traducteur->t($produit->getUrgence());

        return $nom . ' × ' . $produit->getQuantite() . ' — ' . $this->traducteur->t('frigo_a_consommer') . ' ' . $date . ' (' . $urgence . ')';
    }
}
