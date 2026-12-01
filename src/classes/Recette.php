<?php
require_once __DIR__ . '/../constants.php';
require_once __DIR__ . '/ValidationException.php';

class Recette {
    private ?int $id;
    private string $titre;
    private ?string $notes;
    private ?string $lien;
    private ?int $tempsPreparation;
    private ?int $nbPersonnes;
    private ?int $idDifficulte;
    private ?string $dateCreation;
    private int $idUtilisateur;
    private array $ingredients = [];
    private bool $recetteDeBase = false;

    public function __construct(
        string $titre,
        int $idUtilisateur,
        ?string $notes = null, //proposition de l'IA "= null" --> sans ça, tout est obligatoire
        ?string $lien = null,
        ?int $tempsPreparation = null,
        ?int $nbPersonnes = null,
        ?int $idDifficulte = null,
        ?string $dateCreation = null,
        ?int $id = null
    ) {
        $erreurs = [];

        //titre
        $titre = trim($titre);
        if ($titre === '') {
            $erreurs[] = 'erreur_recette_titre_obligatoire';
        } elseif (mb_strlen($titre) > 50) {
            $erreurs[] = 'erreur_recette_titre_long';
        }

        //note
        $notes = trim((string) $notes); //facultatif donc on indique que la note de cette recette est transformée de toute façon en string donc null -> ''. Trim pour enlever les espaces avant et après.
        if (mb_strlen($notes) > 500) {
            $erreurs[] = 'erreur_recette_notes_longues';
        }

        //lien
        $lien = trim((string) $lien);
        if ($lien !== '') {
            $protocole = strtolower((string) parse_url($lien, PHP_URL_SCHEME)); //suggestion de l'IA. On récolte la première partie entrée dans le lien pour faire les contrôles de sécurité.
            //parse_url coupe le lien pour récupérer 'https' et met tout en minuscule
            if (mb_strlen($lien) > 2048) {
                $erreurs[] = 'erreur_recette_lien_long';
            } elseif (!in_array($protocole, ['http', 'https'], true)) { //si il n'y a pas http ou https dans le lien...
                $erreurs[] = 'erreur_recette_lien_protocole';
            }
        }

        //règle spéciale : il faut au moins un lien OU une note.
        if ($notes === '' && $lien === '') {
            $erreurs[] = 'erreur_recette_notes_ou_lien';
        }

        //temps preparation
        if ($tempsPreparation !== null && ($tempsPreparation < 1 || $tempsPreparation > 9999)) {
            $erreurs[] = 'erreur_recette_temps';
        }

        //nombre de personnes
        if ($nbPersonnes !== null && ($nbPersonnes < 1 || $nbPersonnes > 100)) {
            $erreurs[] = 'erreur_recette_personnes';
        }

        //difficulté
        if ($idDifficulte !== null && !array_key_exists($idDifficulte, DIFFICULTES)) {
            $erreurs[] = 'erreur_recette_difficulte';
        }

        if (count($erreurs) > 0) {
            throw new ValidationException($erreurs);
        }

        $this->titre = $titre;
        $this->idUtilisateur = $idUtilisateur;
        $this->notes = $notes === '' ? null : $notes;
        $this->lien = $lien === '' ? null : $lien;
        $this->tempsPreparation = $tempsPreparation;
        $this->nbPersonnes = $nbPersonnes;
        $this->idDifficulte = $idDifficulte;
        $this->dateCreation = $dateCreation;
        $this->id = $id;
    }

    //----------------------------- GETTERS -----------------------------

    public function getId(): ?int {
        return $this->id;
    }
    public function getTitre(): string {
        return $this->titre;
    }
    public function getNotes(): ?string {
        return $this->notes;
    }
    public function getLien(): ?string {
        return $this->lien;
    }
    public function getTempsPreparation(): ?int {
        return $this->tempsPreparation;
    }
    public function getNbPersonnes(): ?int {
        return $this->nbPersonnes;
    }
    public function getIdDifficulte(): ?int {
        return $this->idDifficulte;
    }
    public function getDateCreation(): ?string {
        return $this->dateCreation;
    }
    public function getIdUtilisateur(): int {
        return $this->idUtilisateur;
    }
    public function getIngredients(): array {
        return $this->ingredients;
    }

    public function getRecetteDeBase(): bool {
        return $this->recetteDeBase;
    }

    //----------------------------- SETTERS -----------------------------
    //On en met seulement sur les éléments qui peuvent potentiellement changer après la création

    public function setIngredients(array $ingredients): void {
        $erreurs = [];

        //ingrédients : au moins un, et pas deux fois le même. Chaque ingrédient est un tableau. On a donc un tableau de fiches d'ingrédients.
        if (count($ingredients) === 0) {
            $erreurs[] = 'erreur_recette_ingredient_requis';
        }
        $dejaVus = []; //liste d'id ingrédients déjà rencontrés
        foreach ($ingredients as $ingredient) { //pour chaque fiche...
            $id = $ingredient['id_ingredient'];
            if (in_array($id, $dejaVus, true)) { //"num dans la liste des ingrédients déjà vu ?" Si oui...
                $erreurs[] = 'erreur_recette_ingredient_doublon';
                break;
            }
            $dejaVus[] = $id; //Si ce n'est pas le cas on ajoute l'ingrédient dans la liste des déjà-vus

            if ($ingredient['quantite'] !== null && mb_strlen($ingredient['quantite']) > 30) {
                $erreurs[] = 'erreur_recette_quantite_longue';
                break;
            }
        }

        if (count($erreurs) > 0) {
            throw new ValidationException($erreurs);
        }

        $this->ingredients = $ingredients;
    }

    public function setRecetteDeBase(bool $recetteDeBase): void {
        $this->recetteDeBase = $recetteDeBase;
    }
}
