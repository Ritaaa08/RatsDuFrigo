<?php
//le contrat du manager des utilisateurs

interface UtilisateursManagerInterface {
    public function emailExiste(string $email): bool;
    public function ajouterUtilisateur(Utilisateur $utilisateur, string $motDePasse): int;
    public function verifierConnexion(string $email, string $motDePasse): ?Utilisateur;
    public function getUtilisateur(int $id): ?Utilisateur;
}
