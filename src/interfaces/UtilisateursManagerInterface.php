<?php
//le contrat du manager des utilisateurs

interface UtilisateursManagerInterface {
    public function emailExiste(string $email, int $saufId = 0): bool;
    public function ajouterUtilisateur(Utilisateur $utilisateur, string $motDePasse): int;
    public function verifierConnexion(string $email, string $motDePasse): ?Utilisateur;
    public function getUtilisateur(int $id): ?Utilisateur;
    public function modifierUtilisateur(Utilisateur $utilisateur): void;
    public function modifierMotDePasse(int $id, string $motDePasse): void;
    public function getUtilisateurs(): array;
}
