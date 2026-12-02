<?php

class Ingredient {
    private int $id;
    private string $nom;
    private int $idCategorie;
    private string $categorie;

    public function __construct(int $id, string $nom, int $idCategorie, string $categorie) {
        $this->id = $id;
        $this->nom = $nom;
        $this->idCategorie = $idCategorie;
        $this->categorie = $categorie;
    }

    public function getId(): int {
        return $this->id;
    }

    public function getNom(): string {
        return $this->nom;
    }

    public function getIdCategorie(): int {
        return $this->idCategorie;
    }

    public function getCategorie(): string {
        return $this->categorie;
    }
}
