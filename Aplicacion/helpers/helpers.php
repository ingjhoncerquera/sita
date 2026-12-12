<?php

/**
 * Escapa texto para mostrarlo de forma segura en HTML.
 */
function e($valor)
{
    return htmlspecialchars(
        (string) $valor,
        ENT_QUOTES,
        'UTF-8'
    );
}

/**
 * Genera una URL interna de la aplicación.
 */
function url($ruta = '')
{
    $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

    if ($ruta === '') {
        return $base . '/';
    }

    return $base . '/' . ltrim($ruta, '/');
}

/**
 * Redirecciona a una URL interna.
 */
function redirect($ruta)
{
    header('Location: ' . url($ruta));
    exit;
}

/**
 * Obtiene un valor enviado por POST.
 */
function post($nombre, $valorPorDefecto = null)
{
    return isset($_POST[$nombre])
        ? $_POST[$nombre]
        : $valorPorDefecto;
}

/**
 * Obtiene un valor enviado por GET.
 */
function get($nombre, $valorPorDefecto = null)
{
    return isset($_GET[$nombre])
        ? $_GET[$nombre]
        : $valorPorDefecto;
}
?>
