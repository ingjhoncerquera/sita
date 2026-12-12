<?php

// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cargar helpers
require_once __DIR__ . '/helpers/helpers.php';

// Cargar núcleo MVC
require_once __DIR__ . '/core/Controller.php';
require_once __DIR__ . '/core/Model.php';
require_once __DIR__ . '/core/Router.php';

// Crear y ejecutar el Router
$router = new Router();

$router->ejecutar();
?>
