<?php

class Controller
{
    /**
     * Carga una vista.
     *
     * @param string $vista
     * @param array $datos
     */
    protected function view($vista, $datos = [])
    {
        extract($datos);

        $archivo = __DIR__ . '/../views/' . $vista . '.php';

        if (file_exists($archivo)) {
            require_once $archivo;
        } else {
            die('La vista no existe: ' . $vista);
        }
    }
}
?>
