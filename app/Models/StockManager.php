<?php
class StockManager
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAllProduits(int $categorieId = 0, string $recherche = ''): array
    {
        $reponse = $this->pdo->query('SELECT id, libelle FROM categories');
        $lignesCategories = $reponse->fetchAll();
        $noms = [];
        foreach ($lignesCategories as $cat) {
            $noms[(int) $cat['id']] = (string) $cat['libelle'];
        }

        $recherche = trim($recherche);

        if ($categorieId <= 0) {
            if ($recherche === '') {
                $stmt = $this->pdo->query('SELECT * FROM produits');
            } else {
                $stmt = $this->pdo->prepare('SELECT * FROM produits WHERE libelle LIKE :recherche');
                $stmt->bindValue(':recherche', '%' . $recherche . '%', PDO::PARAM_STR);
                $stmt->execute();
            }
        } else {
            if ($recherche === '') {
                $stmt = $this->pdo->prepare('SELECT * FROM produits WHERE categorie_id = :categorieId');
                $stmt->bindValue(':categorieId', $categorieId, PDO::PARAM_INT);
                $stmt->execute();
            } else {
                $stmt = $this->pdo->prepare(
                    'SELECT * FROM produits WHERE categorie_id = :categorieId AND libelle LIKE :recherche'
                );
                $stmt->bindValue(':categorieId', $categorieId, PDO::PARAM_INT);
                $stmt->bindValue(':recherche', '%' . $recherche . '%', PDO::PARAM_STR);
                $stmt->execute();
            }
        }

        $lignes = $stmt->fetchAll();
        $produits = [];
        $i = 0;

        foreach ($lignes as $ligne) {
            $categorie = '';
            $catId = $ligne['categorie_id'] !== null ? (int) $ligne['categorie_id'] : 0;
            if ($catId > 0 && isset($noms[$catId])) {
                $categorie = $noms[$catId];
            }

            $produits[$i] = new Produit(
                (string) $ligne['libelle'],
                (float) $ligne['prix'],
                (int) $ligne['quantite'],
                (int) $ligne['seuil_alerte'],
                $categorie,
                (int) $ligne['id']
            );
            $i++;
        }

        return $produits;
    }
        public function getProduitById(int $id): ?Produit {
        $stmt = $this->pdo->prepare('SELECT * FROM produits WHERE id = :id');
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        $ligne = $stmt->fetch();
        if ($ligne === false) {
            return null;
        }

        $categorie = '';
        if ($ligne['categorie_id'] !== null) {
            $stmtCat = $this->pdo->prepare('SELECT * FROM categories WHERE id = :id');
            $stmtCat->bindValue(':id', $ligne['categorie_id']);
            $stmtCat->execute();
            $cat = $stmtCat->fetch();
            if ($cat !== false) {
                $categorie = $cat['libelle'];
            }
        }

        return new Produit(
            $ligne['libelle'],
            $ligne['prix'],
            $ligne['quantite'],
            $ligne['seuil_alerte'],
            $categorie,
            $ligne['id']
        );
    }

    public function getStatistiques(): array {
        $stmt = $this->pdo->query('SELECT SUM(prix * quantite) AS valeur_totale FROM produits');
        $ligne = $stmt->fetch();
        $valeur = $ligne['valeur_totale'];
        if ($valeur === null) {
            $valeur = 0;
        }

        $stmt = $this->pdo->query('SELECT COUNT(*) AS nb_references FROM produits');
        $ligne = $stmt->fetch();
        $nbReferences = $ligne['nb_references'];

        $stmt = $this->pdo->query('SELECT COUNT(*) AS nb_alertes FROM produits WHERE quantite <= seuil_alerte');
        $ligne = $stmt->fetch();
        $nbAlertes = $ligne['nb_alertes'];

        $stats = [];
        $stats['valeur_totale'] = $valeur;
        $stats['nb_references'] = $nbReferences;
        $stats['nb_alertes'] = $nbAlertes;
        return $stats;
    }

    public function ajouterProduit(Produit $p): bool {
        try {
            $stmtCat = $this->pdo->prepare('SELECT * FROM categories WHERE libelle = :libelle');
            $stmtCat->bindValue(':libelle', $p->getCategorie());
            $stmtCat->execute();
            $cat = $stmtCat->fetch();

            $categorieId = null;
            if ($cat !== false) {
                $categorieId = $cat['id'];
            }

            $stmt = $this->pdo->prepare(
                'INSERT INTO produits (libelle, prix, quantite, seuil_alerte, categorie_id)
                 VALUES (:libelle, :prix, :quantite, :seuil, :categorieId)'
            );
            $stmt->bindValue(':libelle', $p->getLibelle());
            $stmt->bindValue(':prix', $p->getPrix());
            $stmt->bindValue(':quantite', $p->getQuantite());
            $stmt->bindValue(':seuil', $p->getSeuilAlerte());
            $stmt->bindValue(':categorieId', $categorieId);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function modifierProduit(Produit $p): bool {
        try {
            $stmtCat = $this->pdo->prepare('SELECT * FROM categories WHERE libelle = :libelle');
            $stmtCat->bindValue(':libelle', $p->getCategorie());
            $stmtCat->execute();
            $cat = $stmtCat->fetch();

            $categorieId = null;
            if ($cat !== false) {
                $categorieId = $cat['id'];
            }

            $stmt = $this->pdo->prepare(
                'UPDATE produits
                 SET libelle = :libelle, prix = :prix, quantite = :quantite,
                     seuil_alerte = :seuil, categorie_id = :categorieId
                 WHERE id = :id'
            );
            $stmt->bindValue(':libelle', $p->getLibelle());
            $stmt->bindValue(':prix', $p->getPrix());
            $stmt->bindValue(':quantite', $p->getQuantite());
            $stmt->bindValue(':seuil', $p->getSeuilAlerte());
            $stmt->bindValue(':categorieId', $categorieId);
            $stmt->bindValue(':id', $p->getId());
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function modifierQuantite(int $idProduit, int $delta): bool {
        try {
            $p = $this->getProduitById($idProduit);
            if ($p === null) {
                return false;
            }

            $nouvelle = $p->getQuantite() + $delta;
            if ($p->setQuantite($nouvelle) === false) {
                return false;
            }

            $stmt = $this->pdo->prepare('UPDATE produits SET quantite = :quantite WHERE id = :id');
            $stmt->bindValue(':quantite', $p->getQuantite());
            $stmt->bindValue(':id', $idProduit);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function supprimerProduit(int $idProduit): bool {
        try {
            $stmt = $this->pdo->prepare('DELETE FROM produits WHERE id = :id');
            $stmt->bindValue(':id', $idProduit);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
    public function exporterStockCSV($cheminFichier = 'php://output')
    {
        $produits = $this->getAllProduits();

        $fichier = fopen($cheminFichier, 'w');
        if ($fichier === false) {
            return false;
        }

        
        fprintf($fichier, chr(0xEF) . chr(0xBB) . chr(0xBF));

        $entetes = [
            'ID',
            'Libellé',
            'Catégorie',
            'Prix unitaire',
            'Quantité',
            'Seuil d\'alerte',
            'Valeur stock',
            'Statut'
        ];
        fputcsv($fichier, $entetes, ';');

        foreach ($produits as $produit) {
            $quantite = $produit->getQuantite();
            $seuil = $produit->getSeuilAlerte();
            $prix = $produit->getPrix();
            $valeurStock = $quantite * $prix;
            $statut = ($quantite <= $seuil) ? 'ALERTE STOCK' : 'EN STOCK';

            $ligne = [
                $produit->getId(),
                $produit->getLibelle(),
                $produit->getCategorie(),
                $prix,
                $quantite,
                $seuil,
                $valeurStock,
                $statut
            ];

            fputcsv($fichier, $ligne, ';');
        }

        fclose($fichier);
        return true;
    }

    public function getAllCategories(): array
{
    $stmt = $this->pdo->query("SELECT id, libelle FROM categories ORDER BY libelle ASC");
    return $stmt->fetchAll();
}
}

