<?php

require_once __DIR__ . '/Manager.php';
require_once __DIR__ . '/Utilisateur.php';
require_once __DIR__ . '/../interfaces/UtilisateursManagerInterface.php';

class UtilisateursManager extends Manager implements UtilisateursManagerInterface {
    //vrai si un compte utilise déjà cet e-mail
    public function emailExiste(string $email): bool {
        $sql = "SELECT COUNT(*) FROM utilisateurs WHERE email = :email";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    //le mot de passe est haché ici, juste avant l'enregistrement : il n'est jamais stocké en clair
    //le rôle est toujours « utilisateur » : on ne peut pas devenir admin en s'inscrivant
    public function ajouterUtilisateur(Utilisateur $utilisateur, string $motDePasse): int {
        $sql = "INSERT INTO utilisateurs (nom, email, mot_de_passe, id_role, id_langue)
                VALUES (:nom, :email, :motDePasse, :idRole, :idLangue)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':nom', $utilisateur->getNom());
        $stmt->bindValue(':email', $utilisateur->getEmail());
        $stmt->bindValue(':motDePasse', password_hash($motDePasse, PASSWORD_DEFAULT));
        $stmt->bindValue(':idRole', ID_ROLE_UTILISATEUR, PDO::PARAM_INT);
        $stmt->bindValue(':idLangue', $utilisateur->getIdLangue(), PDO::PARAM_INT);
        $stmt->execute();

        return (int) $this->pdo->lastInsertId();
    }

    //renvoie l'utilisateur si l'e-mail et le mot de passe sont bons, sinon null
    public function verifierConnexion(string $email, string $motDePasse): ?Utilisateur {
        $sql = "SELECT id, nom, email, mot_de_passe, id_role, id_langue FROM utilisateurs WHERE email = :email";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->execute();
        $ligne = $stmt->fetch();

        //même réponse (null) si l'e-mail n'existe pas ou si le mot de passe est faux
        if ($ligne === false || !password_verify($motDePasse, $ligne['mot_de_passe'])) {
            return null;
        }

        return new Utilisateur($ligne['nom'], $ligne['email'], $ligne['id_langue'], $ligne['id_role'], $ligne['id']);
    }

    public function getUtilisateur(int $id): ?Utilisateur {
        $sql = "SELECT id, nom, email, id_role, id_langue FROM utilisateurs WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $ligne = $stmt->fetch();

        if ($ligne === false) {
            return null;
        }

        return new Utilisateur($ligne['nom'], $ligne['email'], $ligne['id_langue'], $ligne['id_role'], $ligne['id']);
    }
}
