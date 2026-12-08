<?php
require_once __DIR__ . '/../constants.php';
require_once __DIR__ . '/ValidationException.php';

//une personne inscrite sur le site
//le mot de passe n'est pas dans cet objet : il est haché et vérifié par UtilisateursManager, puis reste dans la base
class Utilisateur {
    private ?int $id;
    private string $nom;
    private string $email;
    private int $idLangue;
    private int $idRole;

    public function __construct(string $nom, string $email, int $idLangue, int $idRole = ID_ROLE_UTILISATEUR, ?int $id = null) {
        $erreurs = [];

        //nom : obligatoire, 50 caractères au maximum (comme la colonne nom de la base)
        $nom = trim($nom);
        if ($nom === '' || mb_strlen($nom) > 50) {
            $erreurs[] = 'erreur_utilisateur_nom';
        }

        //e-mail : format valide, 50 caractères au maximum (comme la colonne email)
        $email = trim($email);
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($email) > 50) {
            $erreurs[] = 'erreur_utilisateur_email';
        }

        //langue : un des id de ID_LANGUES
        if (!in_array($idLangue, ID_LANGUES, true)) {
            $erreurs[] = 'erreur_utilisateur_langue';
        }

        if (count($erreurs) > 0) {
            throw new ValidationException($erreurs);
        }

        $this->nom = $nom;
        $this->email = $email;
        $this->idLangue = $idLangue;
        $this->idRole = $idRole;
        $this->id = $id;
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function getNom(): string {
        return $this->nom;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function getIdLangue(): int {
        return $this->idLangue;
    }

    public function getIdRole(): int {
        return $this->idRole;
    }
}
