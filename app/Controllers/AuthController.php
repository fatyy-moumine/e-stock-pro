<?php

require_once __DIR__ . '/../Core/Controller.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/Personne.php';
require_once __DIR__ . '/../Models/Utilisateur.php';

class AuthController extends Controller
{
    public function login()
    {
        if (isset($_SESSION['user'])) {
            $this->redirect('index.php?route=produit/index');
        }

        $erreurs = [];
        $ancienEmail = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $motDePasse = $_POST['mot_de_passe'] ?? '';
            $ancienEmail = $email;

            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erreurs['email'] = 'Veuillez saisir une adresse e-mail valide.';
            }

            if ($motDePasse === '') {
                $erreurs['mot_de_passe'] = 'Le mot de passe est obligatoire.';
            }

            if (empty($erreurs)) {
                try {
                    $connexion = new ConnexionBDD();
                    $pdo = $connexion->getPdo();

                    $stmt = $pdo->prepare('SELECT * FROM utilisateurs WHERE email = :email');
                    $stmt->bindValue(':email', $email);
                    $stmt->execute();
                    $ligne = $stmt->fetch();

                    if ($ligne && password_verify($motDePasse, $ligne['mot_de_passe'])) {
                        session_regenerate_id(true);

                        $utilisateur = new Utilisateur(
                            $ligne['nom'],
                            $ligne['prenom'],
                            $ligne['email'],
                            $ligne['mot_de_passe'],
                            $ligne['role']
                        );

                        $_SESSION['user'] = [
                            'id'     => $ligne['id'],
                            'nom'    => $utilisateur->getnom(),
                            'prenom' => $utilisateur->getprenom(),
                            'email'  => $utilisateur->getemail(),
                            'role'   => $utilisateur->getrole(),
                        ];

                        $this->redirect('index.php?route=produit/index');
                    } else {
                        $erreurs['global'] = 'Email ou mot de passe incorrect.';
                    }
                } catch (PDOException $e) {
                    $erreurs['global'] = 'Erreur de connexion à la base de données.';
                }
            }
        }

        $this->render('auth/login', [
            'erreurs'     => $erreurs,
            'ancienEmail' => $ancienEmail,
        ]);
    }

    public function logout()
    {
        $_SESSION = [];
        session_unset();
        session_destroy();
        $this->redirect('index.php?route=auth/login');
    }
}