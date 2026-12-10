<?php

abstract class Controller
{
    protected function render($vue, $donnees = [])
    {
        foreach ($donnees as $cle => $valeur) {
            $$cle = $valeur;
        }

        $cheminVue = __DIR__ . '/../Views/' . $vue . '.php';

        require __DIR__ . '/../Views/layout/header.php';
        if (file_exists($cheminVue)) {
            require $cheminVue;
        }
        require __DIR__ . '/../Views/layout/footer.php';
    }

    protected function redirect($url)
    {
        header('Location: ' . $url);
        exit;
    }

    protected function requireLogin()
    {
        if (!isset($_SESSION['user'])) {
            $this->redirect('index.php?route=auth/login');
        }
    }

    protected function requireRole($role)
    {
        $this->requireLogin();

        if (!isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== $role) {
            http_response_code(403);
            echo 'Accès interdit.';
            exit;
        }
    }
}