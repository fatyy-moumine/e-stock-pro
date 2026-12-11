<?php

require_once __DIR__ . '/../Core/Controller.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/Produit.php';
require_once __DIR__ . '/../Models/StockManager.php';

class ProduitController extends Controller
{
    private function getManager()
    {
        $connexion = new ConnexionBDD();
        $pdo = $connexion->getPdo();
        return new StockManager($pdo);
    }

    public function index()
    {
        $this->requireLogin();

        $manager = $this->getManager();

        $categorieId = isset($_GET['categorie']) ? (int) $_GET['categorie'] : 0;
        $recherche = isset($_GET['q']) ? trim($_GET['q']) : '';

        $stats = $manager->getStatistiques();
        $produits = $manager->getAllProduits($categorieId, $recherche);

        $this->render('produits/index', [
            'stats'        => $stats,
            'produits'     => $produits,
            'categorieId'  => $categorieId,
            'recherche'    => $recherche,
            'user'         => $_SESSION['user']
        ]);
    }

    public function ajouter()
    {
        $this->requireRole('ADMIN');

        $manager = $this->getManager();
        $categories = $manager->getAllCategories();

        $erreurs = [];
        $ancien = [
            'libelle'      => '',
            'prix'         => '',
            'quantite'     => '',
            'seuil_alerte' => '5',
            'categorie'    => ''
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ancien['libelle'] = trim($_POST['libelle'] ?? '');
            $ancien['prix'] = trim($_POST['prix'] ?? '');
            $ancien['quantite'] = trim($_POST['quantite'] ?? '');
            $ancien['seuil_alerte'] = trim($_POST['seuil_alerte'] ?? '');
            $ancien['categorie'] = trim($_POST['categorie'] ?? '');

            if ($ancien['libelle'] === '') {
                $erreurs['libelle'] = 'Le libellé est obligatoire.';
            }

            if ($ancien['prix'] === '' || !is_numeric($ancien['prix']) || (float) $ancien['prix'] < 0) {
                $erreurs['prix'] = 'Le prix doit être un nombre positif ou nul.';
            }

            if ($ancien['quantite'] === '' || !is_numeric($ancien['quantite']) || (int) $ancien['quantite'] < 0) {
                $erreurs['quantite'] = 'La quantité doit être un entier positif ou nul.';
            }

            if ($ancien['seuil_alerte'] === '' || !is_numeric($ancien['seuil_alerte']) || (int) $ancien['seuil_alerte'] < 0) {
                $erreurs['seuil_alerte'] = 'Le seuil d\'alerte doit être un entier positif ou nul.';
            }

            if (empty($erreurs)) {
                $produit = new Produit(
                    $ancien['libelle'],
                    (float) $ancien['prix'],
                    (int) $ancien['quantite'],
                    (int) $ancien['seuil_alerte'],
                    $ancien['categorie']
                );

                $manager = $this->getManager();
                if ($manager->ajouterProduit($produit)) {
                    $this->redirect('index.php?route=produit/index');
                } else {
                    $erreurs['global'] = 'Impossible d\'ajouter le produit.';
                }
            }
        }

        $this->render('produits/ajouter', [
            'erreurs' => $erreurs,
            'ancien'  => $ancien,
            'categories' => $categories,
            'user'    => $_SESSION['user']
        ]);
    }

    public function modifier()
    {
        $this->requireRole('ADMIN');

        $id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            $this->redirect('index.php?route=produit/index');
        }

        $manager = $this->getManager();
        $produitExistant = $manager->getProduitById($id);
        if ($produitExistant === null) {
            $this->redirect('index.php?route=produit/index');
        }

        $categories = $manager->getAllCategories();

        $erreurs = [];
        $donneesForm = [
            'id'           => $produitExistant->getId(),
            'libelle'      => $produitExistant->getLibelle(),
            'prix'         => $produitExistant->getPrix(),
            'quantite'     => $produitExistant->getQuantite(),
            'seuil_alerte' => $produitExistant->getSeuilAlerte(),
            'categorie'    => $produitExistant->getCategorie()
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $donneesForm['libelle'] = trim($_POST['libelle'] ?? '');
            $donneesForm['prix'] = trim($_POST['prix'] ?? '');
            $donneesForm['quantite'] = trim($_POST['quantite'] ?? '');
            $donneesForm['seuil_alerte'] = trim($_POST['seuil_alerte'] ?? '');
            $donneesForm['categorie'] = trim($_POST['categorie'] ?? '');

            if ($donneesForm['libelle'] === '') {
                $erreurs['libelle'] = 'Le libellé est obligatoire.';
            }

            if ($donneesForm['prix'] === '' || !is_numeric($donneesForm['prix']) || (float) $donneesForm['prix'] < 0) {
                $erreurs['prix'] = 'Le prix doit être un nombre positif ou nul.';
            }

            if ($donneesForm['quantite'] === '' || !is_numeric($donneesForm['quantite']) || (int) $donneesForm['quantite'] < 0) {
                $erreurs['quantite'] = 'La quantité doit être un entier positif ou nul.';
            }

            if ($donneesForm['seuil_alerte'] === '' || !is_numeric($donneesForm['seuil_alerte']) || (int) $donneesForm['seuil_alerte'] < 0) {
                $erreurs['seuil_alerte'] = 'Le seuil d\'alerte doit être un entier positif ou nul.';
            }

            if (empty($erreurs)) {
                $produitModifie = new Produit(
                    $donneesForm['libelle'],
                    (float) $donneesForm['prix'],
                    (int) $donneesForm['quantite'],
                    (int) $donneesForm['seuil_alerte'],
                    $donneesForm['categorie'],
                    $id
                );

                if ($manager->modifierProduit($produitModifie)) {
                    $this->redirect('index.php?route=produit/index');
                } else {
                    $erreurs['global'] = 'Impossible de modifier le produit.';
                }
            }
        }

        $this->render('produits/modifier', [
            'erreurs'     => $erreurs,
            'donneesForm' => $donneesForm,
            'categories'  => $categories,
            'user'        => $_SESSION['user']
        ]);
    }

    public function supprimer()
    {
        $this->requireRole('ADMIN');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
            if ($id > 0) {
                $manager = $this->getManager();
                $manager->supprimerProduit($id);
            }
        }

        $this->redirect('index.php?route=produit/index');
    }

    public function ajusterQuantite()
    {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
            $delta = isset($_POST['delta']) ? (int) $_POST['delta'] : 0;

            if ($id > 0 && ($delta === 1 || $delta === -1)) {
                $manager = $this->getManager();
                $manager->modifierQuantite($id, $delta);
            }
        }

        $this->redirect('index.php?route=produit/index');
    }
}
