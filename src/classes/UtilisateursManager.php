<?php

require_once __DIR__ . '/Manager.php';
require_once __DIR__ . '/Utilisateur.php';
require_once __DIR__ . '/../interfaces/UtilisateursManagerInterface.php';

class UtilisateursManager extends Manager implements UtilisateursManagerInterface {
    //vrai si un autre compte utilise déjà cet e-mail ($saufId : le compte à ignorer, par exemple celui qu'on modifie)
    public function emailExiste(string $email, int $saufId = 0): bool {
        $sql = "SELECT COUNT(*) FROM utilisateurs WHERE email = :email AND id <> :saufId";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':saufId', $saufId, PDO::PARAM_INT);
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

    //modifie le nom, l'e-mail et la langue (le rôle ne change jamais ici)
    public function modifierUtilisateur(Utilisateur $utilisateur): void {
        $sql = "UPDATE utilisateurs SET nom = :nom, email = :email, id_langue = :idLangue WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':nom', $utilisateur->getNom());
        $stmt->bindValue(':email', $utilisateur->getEmail());
        $stmt->bindValue(':idLangue', $utilisateur->getIdLangue(), PDO::PARAM_INT);
        $stmt->bindValue(':id', $utilisateur->getId(), PDO::PARAM_INT);
        $stmt->execute();
    }

    //le nouveau mot de passe est haché, comme à l'inscription
    public function modifierMotDePasse(int $id, string $motDePasse): void {
        $sql = "UPDATE utilisateurs SET mot_de_passe = :motDePasse WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':motDePasse', password_hash($motDePasse, PASSWORD_DEFAULT));
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    //liste de tous les comptes, pour la page admin (sans les mots de passe)
    public function getUtilisateurs(): array {
        $sql = "SELECT id, nom, email, id_role, id_langue FROM utilisateurs ORDER BY id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $utilisateurs = [];

        foreach ($stmt->fetchAll() as $ligne) {
            $utilisateurs[] = new Utilisateur($ligne['nom'], $ligne['email'], $ligne['id_langue'], $ligne['id_role'], $ligne['id']);
        }

        return $utilisateurs;
    }
}
