<?php

class Router
{
    public function dispatch($route)
    {
        if (empty($route)) {
            $route = 'auth/login';
        }

        $parties = explode('/', $route);
        $controleurNom = ucfirst($parties[0]) . 'Controller';
        $action = isset($parties[1]) && $parties[1] !== '' ? $parties[1] : 'index';

        $fichier = __DIR__ . '/../Controllers/' . $controleurNom . '.php';

        if (!file_exists($fichier)) {
            http_response_code(404);
            echo 'Page introuvable.';
            return;
        }

        require_once $fichier;

        if (!class_exists($controleurNom)) {
            http_response_code(404);
            echo 'Contrôleur introuvable.';
            return;
        }

        $objet = new $controleurNom();

        if (!method_exists($objet, $action)) {
            http_response_code(404);
            echo 'Action introuvable.';
            return;
        }

        $objet->$action();
    }
}