<?php
#echapper en sortir (XSS)
function e(?string $val): string {
    return htmlspecialchars($val ?? '', ENT_QUOTES, 'UTF-8');
}
#classe ConnexionBDD (PDO)
class ConnexionBDD {
    private PDO $pdo;

    public function __construct() {
        try {
            $this->pdo = new PDO(
                'mysql:host=localhost;dbname=gestion_stock_db;charset=utf8mb4',
                'root',
                '',
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  //   levées les erreurs en PDOException 
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $ex) {
            die('Erreur de connexion à la base de données.');
        }
    }

    public function getPdo(): PDO {
        return $this->pdo;
    }
}