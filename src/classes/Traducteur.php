<?php
require_once __DIR__ . '/../constants.php';

//traduit les textes de l'interface dans la langue choisie, à partir de leur clé
//exemple : $traducteur->t('nav_frigo') au lieu de $traductions[$language]['nav_frigo']
class Traducteur {
    private string $langue;
    private array $traductions;

    //la langue est vérifiée dès la création : si elle n'existe pas dans LANGUES_DISPONIBLES, on prend la langue par défaut
    public function __construct(string $langueDemandee, array $traductions) {
        $this->langue = in_array($langueDemandee, LANGUES_DISPONIBLES, true) ? $langueDemandee : DEFAULT_LANGUAGE; //in_array vérifie l'existence de la valeur dans le tableau
        $this->traductions = $traductions;
    }

    public function getLangue(): string {
        return $this->langue;
    }

    //1. on vérifie si la clé existe dans la langue choisie : si oui, on renvoie la traduction
    //2. sinon (traduction manquante dans cette langue), on renvoie la traduction de la langue par défaut
    //3. sinon, on renvoie le texte par défaut s'il est donné (par exemple le nom venant de la base), sinon la clé elle-même
    public function t(string $cle, ?string $parDefaut = null): string {
        if (isset($this->traductions[$this->langue][$cle])) {
            return $this->traductions[$this->langue][$cle];
        }

        if (isset($this->traductions[DEFAULT_LANGUAGE][$cle])) {
            return $this->traductions[DEFAULT_LANGUAGE][$cle];
        }

        return $parDefaut ?? $cle;
    }
}
