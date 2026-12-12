<?php

class Auth
{
    /**
     * =========================================================
     * VERIFICAR SI EXISTE UNA SESIÓN AUTENTICADA
     * =========================================================
     */
    public static function estaAutenticado()
{
    return isset($_SESSION['usuario_id'])
        && (int) $_SESSION['usuario_id'] > 0
        && isset($_SESSION['autenticado'])
        && $_SESSION['autenticado'] === true;
}


    /**
     * =========================================================
     * OBTENER ID DEL USUARIO AUTENTICADO
     * =========================================================
     */
    public static function usuarioId()
    {
        return isset($_SESSION['usuario_id'])
            ? (int) $_SESSION['usuario_id']
            : 0;
    }


    /**
     * =========================================================
     * OBTENER NOMBRE DEL USUARIO
     * =========================================================
     */
    public static function nombre()
    {
        return $_SESSION['usuario_nombre'] ?? '';
    }


    /**
     * =========================================================
     * OBTENER CORREO
     * =========================================================
     */
    public static function email()
    {
        return $_SESSION['usuario_email'] ?? '';
    }


    /**
     * =========================================================
     * OBTENER ROL
     * =========================================================
     */
    public static function rol()
    {
        return $_SESSION['usuario_rol'] ?? '';
    }


    /**
     * =========================================================
     * OBTENER SEDE
     * =========================================================
     */
    public static function sedeId()
    {
        return isset($_SESSION['usuario_sede'])
            ? (int) $_SESSION['usuario_sede']
            : null;
    }


    /**
     * =========================================================
     * INICIAR SESIÓN DEL USUARIO
     * =========================================================
     */
    public static function iniciarSesion($usuario)
    {
        if (
            !isset($usuario['id_usuario']) ||
            (int) $usuario['id_usuario'] <= 0
        ) {
            return false;
        }


        /*
         * Regenerar el ID de sesión para evitar
         * fijación de sesión.
         */
        session_regenerate_id(true);


        $_SESSION['usuario_id'] =
            (int) $usuario['id_usuario'];

        $_SESSION['usuario_nombre'] =
            $usuario['nombre'] ?? '';

        $_SESSION['usuario_email'] =
            $usuario['email'] ?? '';

        $_SESSION['usuario_rol'] =
            $usuario['rol'] ?? '';

        $_SESSION['usuario_sede'] =
            isset($usuario['sedeId']) &&
            $usuario['sedeId'] !== null &&
            $usuario['sedeId'] !== ''
                ? (int) $usuario['sedeId']
                : null;

        $_SESSION['usuario_firma'] =
            $usuario['firma'] ?? null;

        $_SESSION['autenticado'] = true;

        return true;
    }


    /**
     * =========================================================
     * CERRAR SESIÓN
     * =========================================================
     */
    public static function cerrarSesion()
    {
        /*
         * Vaciar variables de sesión.
         */
        $_SESSION = [];


        /*
         * Eliminar cookie de sesión si existe.
         */
        if (
            ini_get('session.use_cookies')
        ) {

            $parametros =
                session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $parametros['path'],
                $parametros['domain'],
                $parametros['secure'],
                $parametros['httponly']
            );
        }


        /*
         * Destruir sesión.
         */
        session_destroy();
    }


    /**
     * =========================================================
     * EXIGIR AUTENTICACIÓN
     * =========================================================
     */
    public static function requerirAutenticacion()
    {
        /*
         * Si existe una sesión válida,
         * permite continuar.
         */
        if (self::estaAutenticado()) {
            return true;
        }


        /*
         * Si no existe sesión, enviar al inicio.
         *
         * Esto mantiene el mismo comportamiento que
         * la protección centralizada del Router.
         */
        header(
            'Location: index.php?controller=Inicio&action=index'
        );

        exit;
    }


    /**
     * =========================================================
     * VERIFICAR ROL
     * =========================================================
     */
    public static function tieneRol($roles)
    {
        if (!self::estaAutenticado()) {
            return false;
        }


        if (!is_array($roles)) {
            $roles = [$roles];
        }


        return in_array(
            self::rol(),
            $roles,
            true
        );
    }


    /**
     * =========================================================
     * EXIGIR ROL
     * =========================================================
     */
    public static function requerirRol($roles)
    {
        self::requerirAutenticacion();


        if (self::tieneRol($roles)) {
            return true;
        }


        http_response_code(403);


        echo '
            <!DOCTYPE html>
            <html lang="es">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Acceso denegado</title>
                <link
                    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
                    rel="stylesheet"
                >
            </head>

            <body class="bg-light">

                <div class="container py-5">

                    <div class="row justify-content-center">

                        <div class="col-md-6">

                            <div class="card border-0 shadow-sm">

                                <div class="card-body text-center p-5">

                                    <div class="mb-3">
                                        <i
                                            class="bi bi-shield-lock"
                                            style="font-size: 3rem;"
                                        ></i>
                                    </div>

                                    <h4 class="fw-bold mb-3">
                                        Acceso denegado
                                    </h4>

                                    <p class="text-muted mb-4">
                                        No tiene permisos para acceder a esta sección.
                                    </p>

                                    <a
                                        href="index.php?controller=Inicio&action=index"
                                        class="btn btn-primary"
                                    >
                                        Volver al inicio
                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </body>
            </html>
        ';

        exit;
    }
}
?>

