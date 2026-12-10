<?php

require_once __DIR__ . '/../Core/Controller.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/Produit.php';
require_once __DIR__ . '/../Models/StockManager.php';

class ExportController extends Controller
{
    public function csv()
    {
        $this->requireLogin();

        $connexion = new ConnexionBDD();
        $pdo = $connexion->getPdo();
        $manager = new StockManager($pdo);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="inventaire_stock.csv"');

        $manager->exporterStockCSV('php://output');
        exit;
    }
}