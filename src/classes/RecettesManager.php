<?php

require_once __DIR__ . '/Manager.php';
require_once __DIR__ . '/Recette.php';
require_once __DIR__ . '/Produit.php';
require_once __DIR__ . '/../interfaces/RecettesManagerInterface.php';

class RecettesManager extends Manager implements RecettesManagerInterface {

    //transformer ligne bdd en objet Recette
    private function creerRecette(array $ligne): Recette {
        $recette = new Recette(
            $ligne['titre'],
            $ligne['id_utilisateur'],
            $ligne['notes'],
            $ligne['lien'],
            $ligne['temps_preparation'],
            $ligne['nb_personnes'],
            $ligne['id_difficulte'],
            $ligne['date_creation'],
            $ligne['id']
        );
        $recette->setRecetteDeBase((bool) $ligne['recette_de_base']);

        return $recette;
    }

    public function getRecettesDuChef(): array {
        $sql = "SELECT * FROM recettes WHERE recette_de_base = 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        $lignes = $stmt->fetchAll();

        $recettes = [];

        foreach ($lignes as $ligne) {
            $recettes[] = $this->creerRecette($ligne);
        }
        return $recettes;
    }

    public function getRecettesDuCarnet(int $idUtilisateur): array {
        $sql = "SELECT * FROM recettes
                WHERE id_utilisateur = :idUtilisateur
                AND recette_de_base = 0";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':idUtilisateur', $idUtilisateur);
        $stmt->execute();

        $lignes = $stmt->fetchAll();

        $recettes = [];

        foreach ($lignes as $ligne) {
            $recettes[] = $this->creerRecette($ligne);
        }
        return $recettes;
    }

    public function getRecette(int $id): ?Recette {
        //Chercher recette
        $sql = "SELECT * FROM recettes WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        $ligne = $stmt->fetch();

        //Si elle n'existe pas
        if ($ligne === false) {
            return null;
        }

        //Transformer la ligne en objet Recette
        $recette = $this->creerRecette($ligne);

        //Chercher les ingrédients
        $sql = "SELECT i.id AS id_ingredient, i.nom, ri.quantite
            FROM recettes_ingredients ri
            JOIN ingredients i ON i.id = ri.id_ingredient
            WHERE ri.id_recette = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        //Ranger dans recette
        $recette->setIngredients($stmt->fetchAll());

        return $recette;
    }

    public function ajouterRecette(Recette $recette): int {
        $this->pdo->beginTransaction();

        try {
            $sql = "INSERT INTO recettes (
                titre,
                notes,
                lien,
                temps_preparation,
                nb_personnes,
                id_utilisateur,
                id_difficulte
            ) VALUES (
                :titre,
                :notes,
                :lien,
                :tempsPreparation,
                :nbPersonnes,
                :idUtilisateur,
                :idDifficulte
            )";

            $stmt = $this->pdo->prepare($sql);

            $stmt->bindValue(':titre', $recette->getTitre());
            $stmt->bindValue(':notes', $recette->getNotes());
            $stmt->bindValue(':lien', $recette->getLien());
            $stmt->bindValue(':tempsPreparation', $recette->getTempsPreparation());
            $stmt->bindValue(':nbPersonnes', $recette->getNbPersonnes());
            $stmt->bindValue(':idUtilisateur', $recette->getIdUtilisateur());
            $stmt->bindValue(':idDifficulte', $recette->getIdDifficulte());

            $stmt->execute();

            $idRecette = (int) $this->pdo->lastInsertId();

            $sql = "INSERT INTO recettes_ingredients (
                id_recette,
                id_ingredient,
                quantite
            ) VALUES (
                :idRecette,
                :idIngredient,
                :quantite
            )";

            $stmt = $this->pdo->prepare($sql);

            foreach ($recette->getIngredients() as $ingredient) {
                $stmt->bindValue(':idRecette', $idRecette);
                $stmt->bindValue(':idIngredient', $ingredient['id_ingredient']);
                $stmt->bindValue(':quantite', $ingredient['quantite']);

                $stmt->execute();
            }

            $this->pdo->commit();
            return $idRecette;
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function supprimerRecette(int $id, int $idUtilisateur): bool {
        $sql = "DELETE FROM recettes
            WHERE id = :id AND id_utilisateur = :idUtilisateur AND recette_de_base = 0";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':idUtilisateur', $idUtilisateur, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    //recettes suggérées : celles qui utilisent des produits du frigo qui vont bientôt périmer (0 à 5 jours)
    //on cherche dans les recettes de base et dans le carnet de la personne (cahier des charges : « Associations entre frigo et recettes »)
    //classement : d'abord la recette qui sauve le produit le plus urgent, puis celle à qui il manque le moins d'ingrédients
    public function getSuggestions(int $idUtilisateur): array {
        //- on relie chaque recette à ses ingrédients, puis aux produits du frigo qui périment dans 0 à 5 jours
        //- nb_sauves : combien de ces produits la recette permet d'utiliser
        //- nb_manquants (sous-requête) : les ingrédients de la recette qu'on n'a pas du tout au frigo
        //- LIMIT 5 : on garde l'e-mail court
        $sql = "SELECT r.titre,
                       MIN(p.date_peremption) AS date_plus_urgente,
                       COUNT(DISTINCT p.id_ingredient) AS nb_sauves,
                       (SELECT COUNT(*)
                        FROM recettes_ingredients ri2
                        WHERE ri2.id_recette = r.id
                          AND ri2.id_ingredient NOT IN (
                              SELECT p2.id_ingredient
                              FROM produits p2
                              WHERE p2.id_utilisateur = :idUtilisateurFrigo
                                AND p2.id_statut_produit = :idStatutFrigo
                                AND p2.date_peremption >= CURDATE()
                          )
                       ) AS nb_manquants
                FROM recettes r
                JOIN recettes_ingredients ri ON ri.id_recette = r.id
                JOIN produits p ON p.id_ingredient = ri.id_ingredient
                WHERE (r.recette_de_base = 1 OR r.id_utilisateur = :idUtilisateurCarnet)
                  AND p.id_utilisateur = :idUtilisateur
                  AND p.id_statut_produit = :idStatut
                  AND p.date_peremption BETWEEN CURDATE() AND CURDATE() + INTERVAL 5 DAY
                GROUP BY r.id, r.titre
                ORDER BY date_plus_urgente, nb_manquants, nb_sauves DESC, r.titre
                LIMIT 5";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':idUtilisateurFrigo', $idUtilisateur, PDO::PARAM_INT);
        $stmt->bindValue(':idStatutFrigo', Produit::STATUT_DANS_FRIGO, PDO::PARAM_INT);
        $stmt->bindValue(':idUtilisateurCarnet', $idUtilisateur, PDO::PARAM_INT);
        $stmt->bindValue(':idUtilisateur', $idUtilisateur, PDO::PARAM_INT);
        $stmt->bindValue(':idStatut', Produit::STATUT_DANS_FRIGO, PDO::PARAM_INT);
        $stmt->execute();

        $suggestions = [];

        foreach ($stmt->fetchAll() as $ligne) {
            $suggestions[] = [
                'titre' => $ligne['titre'],
                'nb_sauves' => (int) $ligne['nb_sauves'],
                'nb_manquants' => (int) $ligne['nb_manquants'],
            ];
        }

        return $suggestions;
    }
}
