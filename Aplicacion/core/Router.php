<?php

require_once __DIR__ . '/Auth.php';


class Router
{
    public function ejecutar()
    {
        /*
         * =====================================================
         * CONTROLADOR SOLICITADO
         * =====================================================
         */
        $controllerNombre = isset($_GET['controller'])
            ? trim($_GET['controller'])
            : 'Inicio';


        /*
         * =====================================================
         * ACCIÓN SOLICITADA
         * =====================================================
         */
        $accion = isset($_GET['action'])
            ? trim($_GET['action'])
            : 'index';


        /*
         * =====================================================
         * LIMPIAR CONTROLADOR Y ACCIÓN
         * =====================================================
         *
         * Evita caracteres no permitidos en nombres de
         * controladores y acciones.
         */
        $controllerNombre =
            preg_replace(
                '/[^a-zA-Z0-9_]/',
                '',
                $controllerNombre
            );

        $accion =
            preg_replace(
                '/[^a-zA-Z0-9_]/',
                '',
                $accion
            );


        /*
         * =====================================================
         * CONTROLADORES PÚBLICOS
         * =====================================================
         *
         * SOLAMENTE Auth puede ejecutarse sin autenticación.
         *
         * Auth permite:
         *
         * - Mostrar el formulario de inicio de sesión.
         * - Procesar el inicio de sesión.
         * - Cerrar sesión.
         *
         * Inicio NO es público porque InicioController
         * corresponde al Dashboard del sistema.
         */
        $controladoresPublicos = [
            'auth'
        ];


        /*
         * =====================================================
         * DETERMINAR SI EL CONTROLADOR ES PÚBLICO
         * =====================================================
         */
        $controllerPublico =
            in_array(
                strtolower($controllerNombre),
                $controladoresPublicos,
                true
            );


        /*
         * =====================================================
         * AUTENTICACIÓN CENTRALIZADA
         * =====================================================
         *
         * Si el controlador NO es público y el usuario
         * NO está autenticado:
         *
         * 1. No se carga el controlador.
         * 2. No se crea la instancia.
         * 3. No se ejecuta ninguna acción.
         * 4. Se envía al LOGIN.
         *
         * De esta forma NO necesitamos colocar
         * Auth::requerirAutenticacion() en cada controlador.
         */
        if (!$controllerPublico) {

            if (!Auth::estaAutenticado()) {

                header(
                    'Location: index.php?controller=auth&action=index'
                );

                exit;
            }
        }


        /*
         * =====================================================
         * NOMBRE DE LA CLASE DEL CONTROLADOR
         * =====================================================
         */
        $controllerClase =
            $controllerNombre . 'Controller';


        /*
         * =====================================================
         * ARCHIVO DEL CONTROLADOR
         * =====================================================
         */
        $controllerArchivo =
            __DIR__ .
            '/../controllers/' .
            $controllerClase .
            '.php';


        /*
         * =====================================================
         * VERIFICAR QUE EXISTA EL ARCHIVO
         * =====================================================
         */
        if (!file_exists($controllerArchivo)) {

            http_response_code(404);

            die(
                'Controlador no encontrado: ' .
                $controllerClase
            );
        }


        /*
         * =====================================================
         * CARGAR CONTROLADOR
         * =====================================================
         */
        require_once $controllerArchivo;


        /*
         * =====================================================
         * VERIFICAR QUE EXISTA LA CLASE
         * =====================================================
         */
        if (!class_exists($controllerClase)) {

            http_response_code(500);

            die(
                'La clase del controlador no existe: ' .
                $controllerClase
            );
        }


        /*
         * =====================================================
         * CREAR INSTANCIA DEL CONTROLADOR
         * =====================================================
         */
        $controller =
            new $controllerClase();


        /*
         * =====================================================
         * VERIFICAR ACCIÓN
         * =====================================================
         */
        if (!method_exists(
            $controller,
            $accion
        )) {

            http_response_code(404);

            die(
                'La acción "' .
                $accion .
                '" no existe en el controlador "' .
                $controllerClase .
                '".'
            );
        }


        /*
         * =====================================================
         * EJECUTAR ACCIÓN
         * =====================================================
         */
        $controller->$accion();
    }
}
?>