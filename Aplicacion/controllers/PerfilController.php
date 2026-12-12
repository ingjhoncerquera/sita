<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/PerfilModel.php';


class PerfilController extends Controller
{
    private $modelo;


    /**
     * =========================================================
     * CONSTRUCTOR
     * =========================================================
     */
    public function __construct()
    {
        Auth::requerirAutenticacion();

        $this->modelo = new PerfilModel();
    }


    /**
     * =========================================================
     * MOSTRAR PERFIL
     * =========================================================
     */
    public function index()
    {
        $usuarioId = Auth::usuarioId();


        $perfil =
            $this->modelo->obtenerPerfil(
                $usuarioId
            );


        if (!$perfil) {

            http_response_code(404);

            die('No fue posible obtener el perfil.');
        }


        $datos = [
            'titulo' => 'Mi perfil',
            'perfil' => $perfil
        ];


        $this->view(
            'perfil/index',
            $datos
        );
    }


    /**
     * =========================================================
     * OBTENER DATOS DEL PERFIL
     * =========================================================
     *
     * Se utiliza principalmente desde el modal.
     */
    public function datos()
    {
        header(
            'Content-Type: application/json; charset=utf-8'
        );


        $usuarioId =
            Auth::usuarioId();


        $perfil =
            $this->modelo->obtenerPerfil(
                $usuarioId
            );


        if (!$perfil) {

            http_response_code(404);

            echo json_encode([
                'ok' => false,
                'mensaje' =>
                    'No fue posible obtener la información del perfil.'
            ]);

            exit;
        }


        /*
         * Nunca enviamos la contraseña al navegador.
         */
        unset(
            $perfil['password']
        );


        echo json_encode([
            'ok' => true,
            'perfil' => $perfil
        ]);

        exit;
    }


    /**
     * =========================================================
     * ACTUALIZAR PERFIL
     * =========================================================
     */
    public function actualizar()
    {
        header(
            'Content-Type: application/json; charset=utf-8'
        );


        /*
         * Solo permitir POST.
         */
        if (
            $_SERVER['REQUEST_METHOD'] !== 'POST'
        ) {

            http_response_code(405);

            echo json_encode([
                'ok' => false,
                'mensaje' =>
                    'Método no permitido.'
            ]);

            exit;
        }


        $usuarioId =
            Auth::usuarioId();


        if ($usuarioId <= 0) {

            http_response_code(401);

            echo json_encode([
                'ok' => false,
                'mensaje' =>
                    'La sesión no es válida.'
            ]);

            exit;
        }


        /*
         * =====================================================
         * DATOS RECIBIDOS
         * =====================================================
         */
        $email =
            strtolower(
                trim(
                    $_POST['email'] ?? ''
                )
            );

        $telefono =
            trim(
                $_POST['telefono'] ?? ''
            );

        $passwordActual =
            $_POST['password_actual'] ?? '';

        $passwordNueva =
            $_POST['password_nueva'] ?? '';

        $passwordConfirmar =
            $_POST['password_confirmar'] ?? '';


        /*
         * =====================================================
         * OBTENER PERFIL ACTUAL
         * =====================================================
         */
        $perfil =
            $this->modelo->obtenerPerfil(
                $usuarioId
            );


        if (!$perfil) {

            http_response_code(404);

            echo json_encode([
                'ok' => false,
                'mensaje' =>
                    'No fue posible obtener el perfil.'
            ]);

            exit;
        }


        /*
         * =====================================================
         * VALIDAR CORREO
         * =====================================================
         */
        if ($email === '') {

            echo json_encode([
                'ok' => false,
                'mensaje' =>
                    'El correo electrónico es obligatorio.'
            ]);

            exit;
        }


        if (
            !filter_var(
                $email,
                FILTER_VALIDATE_EMAIL
            )
        ) {

            echo json_encode([
                'ok' => false,
                'mensaje' =>
                    'Ingrese un correo electrónico válido.'
            ]);

            exit;
        }


        /*
         * =====================================================
         * VALIDAR CORREO SEGÚN TIPO DE USUARIO
         * =====================================================
         */
        if (
            $perfil['tipo'] === 'paciente'
        ) {

            if (
                $this->modelo->correoPacienteExiste(
                    $email,
                    (int) $perfil['id_paciente']
                )
            ) {

                echo json_encode([
                    'ok' => false,
                    'mensaje' =>
                        'El correo electrónico ya está registrado en otro paciente.'
                ]);

                exit;
            }

        } else {

            if (
                $this->modelo->correoUsuarioExiste(
                    $email,
                    $usuarioId
                )
            ) {

                echo json_encode([
                    'ok' => false,
                    'mensaje' =>
                        'El correo electrónico ya está registrado en otro usuario.'
                ]);

                exit;
            }
        }


        /*
         * =====================================================
         * VALIDAR TELÉFONO
         * =====================================================
         *
         * Solamente paciente tiene actualmente campo teléfono.
         */
        if (
            $perfil['tipo'] === 'paciente'
        ) {

            if (
                $telefono !== '' &&
                !preg_match(
                    '/^[0-9+\-\s()]{7,25}$/',
                    $telefono
                )
            ) {

                echo json_encode([
                    'ok' => false,
                    'mensaje' =>
                        'El número de teléfono no tiene un formato válido.'
                ]);

                exit;
            }
        }


        /*
         * =====================================================
         * DETERMINAR SI QUIERE CAMBIAR CONTRASEÑA
         * =====================================================
         */
        $quiereCambiarPassword =
            $passwordActual !== '' ||
            $passwordNueva !== '' ||
            $passwordConfirmar !== '';


        if ($quiereCambiarPassword) {

            /*
             * Los tres campos son obligatorios.
             */
            if (
                $passwordActual === '' ||
                $passwordNueva === '' ||
                $passwordConfirmar === ''
            ) {

                echo json_encode([
                    'ok' => false,
                    'mensaje' =>
                        'Para cambiar la contraseña debe completar los tres campos.'
                ]);

                exit;
            }


            /*
             * Obtener contraseña almacenada.
             */
            $passwordActualHash =
                $this->modelo->obtenerPasswordActual(
                    $usuarioId
                );


            /*
             * Verificar contraseña actual.
             */
            if (
                !password_verify(
                    $passwordActual,
                    $passwordActualHash
                )
            ) {

                echo json_encode([
                    'ok' => false,
                    'mensaje' =>
                        'La contraseña actual no es correcta.'
                ]);

                exit;
            }


            /*
             * Longitud mínima.
             */
            if (
                strlen($passwordNueva) < 6
            ) {

                echo json_encode([
                    'ok' => false,
                    'mensaje' =>
                        'La nueva contraseña debe tener mínimo 6 caracteres.'
                ]);

                exit;
            }


            /*
             * Confirmación.
             */
            if (
                $passwordNueva !==
                $passwordConfirmar
            ) {

                echo json_encode([
                    'ok' => false,
                    'mensaje' =>
                        'La confirmación de la contraseña no coincide.'
                ]);

                exit;
            }


            /*
             * Evitar reutilizar exactamente la contraseña actual.
             */
            if (
                password_verify(
                    $passwordNueva,
                    $passwordActualHash
                )
            ) {

                echo json_encode([
                    'ok' => false,
                    'mensaje' =>
                        'La nueva contraseña debe ser diferente de la actual.'
                ]);

                exit;
            }
        }


        /*
         * =====================================================
         * ACTUALIZAR INFORMACIÓN
         * =====================================================
         */
        try {

            /*
             * PACIENTE
             */
            if (
                $perfil['tipo'] === 'paciente'
            ) {

                $resultado =
                    $this->modelo->actualizarPaciente(
                        (int) $perfil['id_paciente'],
                        $email,
                        $telefono
                    );

            } else {

                /*
                 * FUNCIONARIO / EMPRESA
                 */
                $resultado =
                    $this->modelo->actualizarCorreoUsuario(
                        $usuarioId,
                        $email
                    );
            }


            if (!$resultado) {

                throw new Exception(
                    'No fue posible actualizar los datos del perfil.'
                );
            }


            /*
             * =================================================
             * ACTUALIZAR CONTRASEÑA SI FUE SOLICITADA
             * =================================================
             */
            if ($quiereCambiarPassword) {

                $passwordHash =
                    password_hash(
                        $passwordNueva,
                        PASSWORD_DEFAULT
                    );


                $resultadoPassword =
                    $this->modelo->actualizarPassword(
                        $usuarioId,
                        $passwordHash
                    );


                if (!$resultadoPassword) {

                    throw new Exception(
                        'No fue posible actualizar la contraseña.'
                    );
                }
            }


            /*
             * =================================================
             * ACTUALIZAR SESIÓN
             * =================================================
             *
             * Para funcionarios y empresas el correo se toma
             * directamente de usuarios.
             */
            if (
                $perfil['tipo'] !== 'paciente'
            ) {

                $_SESSION['usuario_email'] =
                    $email;
            }


            echo json_encode([
                'ok' => true,
                'mensaje' =>
                    'Los datos del perfil fueron actualizados correctamente.'
            ]);

            exit;

        } catch (Throwable $e) {

            http_response_code(500);

            echo json_encode([
                'ok' => false,
                'mensaje' =>
                    'No fue posible actualizar el perfil.'
            ]);

            exit;
        }
    }
}
?>