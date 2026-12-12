<?php

require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../config/Database.php';

class AuthController
{
    private $modelo;


    /**
     * =========================================================
     * CONSTRUCTOR
     * =========================================================
     */
    public function __construct()
    {
        $this->modelo = new UsuarioModel();
    }


    /**
     * =========================================================
     * MOSTRAR LOGIN
     * =========================================================
     */
    public function index()
    {
        /*
         * Si el usuario ya tiene una sesión iniciada,
         * no es necesario mostrar nuevamente el login.
         */
        if (Auth::estaAutenticado()) {

            /*
             * Si el usuario autenticado es un paciente externo,
             * lo enviamos directamente a su portal.
             *
             * Verificamos también que exista el identificador
             * del paciente guardado en sesión.
             */
            if (
                Auth::rol() === 'Invitado' &&
                isset($_SESSION['portal_paciente_id']) &&
                (int) $_SESSION['portal_paciente_id'] > 0
            ) {

                header(
                    'Location: index.php?controller=Paciente&action=portal'
                );

                exit;
            }


            /*
             * Si el usuario autenticado es una empresa externa,
             * lo enviamos directamente a su portal.
             *
             * Verificamos también que exista el identificador
             * de la empresa guardado en sesión.
             */
            if (
                Auth::rol() === 'Invitado' &&
                isset($_SESSION['portal_empresa_id']) &&
                (int) $_SESSION['portal_empresa_id'] > 0
            ) {

                header(
                    'Location: index.php?controller=Empresa&action=portal'
                );

                exit;
            }


            /*
             * Para los demás usuarios conservamos
             * el comportamiento actual.
             */
            header(
                'Location: index.php?controller=Inicio&action=index'
            );

            exit;
        }


        /*
         * Recuperar mensaje de error.
         */
        $error =
            $_SESSION['login_error'] ?? '';

        unset(
            $_SESSION['login_error']
        );


        /*
         * Cargar vista del login.
         */
        require_once __DIR__ .
            '/../views/auth/login.php';
    }


    /**
     * =========================================================
     * AUTENTICAR USUARIO
     * =========================================================
     */
    public function autenticar()
    {
        /*
         * Solo permitir solicitudes POST.
         */
        if (
            $_SERVER['REQUEST_METHOD'] !== 'POST'
        ) {

            header(
                'Location: index.php?controller=auth&action=index'
            );

            exit;
        }


        /*
         * =====================================================
         * RECIBIR DATOS
         * =====================================================
         */

        $identificacion =
            trim(
                $_POST['identificacion'] ?? ''
            );

        $password =
            $_POST['password'] ?? '';


        /*
         * =====================================================
         * VALIDAR CAMPOS
         * =====================================================
         */

        if (
            $identificacion === '' ||
            $password === ''
        ) {

            $_SESSION['login_error'] =
                'Por favor ingrese la identificación y la contraseña.';

            header(
                'Location: index.php?controller=auth&action=index'
            );

            exit;
        }


        /*
         * =====================================================
         * BUSCAR USUARIO POR IDENTIFICACIÓN
         * =====================================================
         *
         * Utilizamos el método que ya existe en UsuarioModel.
         */
        try {

            $usuario =
                $this->modelo->obtenerPorIdentificacion(
                    $identificacion
                );

        } catch (Throwable $e) {

            $_SESSION['login_error'] =
                'No fue posible procesar el inicio de sesión.';

            header(
                'Location: index.php?controller=auth&action=index'
            );

            exit;
        }


        /*
         * =====================================================
         * USUARIO NO ENCONTRADO
         * =====================================================
         */

        if (
            !$usuario ||
            !is_array($usuario)
        ) {

            $_SESSION['login_error'] =
                'La identificación o la contraseña son incorrectas.';

            header(
                'Location: index.php?controller=auth&action=index'
            );

            exit;
        }


        /*
         * =====================================================
         * VERIFICAR ESTADO DEL USUARIO
         * =====================================================
         */

        if (
            ($usuario['estado'] ?? '') !== 'Activo'
        ) {

            $_SESSION['login_error'] =
                'Su usuario se encuentra inactivo. Comuníquese con el administrador.';

            header(
                'Location: index.php?controller=auth&action=index'
            );

            exit;
        }


        /*
         * =====================================================
         * VERIFICAR CONTRASEÑA
         * =====================================================
         *
         * Las contraseñas existentes se almacenan utilizando
         * password_hash(), por lo que se validan mediante
         * password_verify().
         */
        if (
            !password_verify(
                $password,
                $usuario['password'] ?? ''
            )
        ) {

            $_SESSION['login_error'] =
                'La identificación o la contraseña son incorrectas.';

            header(
                'Location: index.php?controller=auth&action=index'
            );

            exit;
        }


        /*
         * =====================================================
         * INICIAR SESIÓN
         * =====================================================
         */

        if (
            !Auth::iniciarSesion($usuario)
        ) {

            $_SESSION['login_error'] =
                'No fue posible iniciar la sesión.';

            header(
                'Location: index.php?controller=auth&action=index'
            );

            exit;
        }


        /*
         * =====================================================
         * DETERMINAR TIPO DE ACCESO PARA INVITADOS
         * =====================================================
         *
         * No modificamos la base de datos.
         *
         * Para los usuarios Invitado utilizamos la identificación
         * que ya existe en usuarios:
         *
         * 1. Si existe en pacientes, es un paciente.
         * 2. Si corresponde al NIT de una empresa con contrato
         *    vigente, es una empresa.
         * 3. Si no cumple ninguna de las condiciones anteriores,
         *    no se concede acceso externo.
         */
        if (
            ($usuario['rol'] ?? '') === 'Invitado'
        ) {

            $acceso =
                $this->determinarAccesoInvitado(
                    $identificacion
                );


            /*
             * Guardamos temporalmente en sesión el tipo
             * de usuario externo identificado.
             *
             * Esto no modifica la base de datos.
             */
            $_SESSION['tipo_acceso'] =
                $acceso['tipo'] ?? '';


            /*
             * Si corresponde a una empresa pero no tiene
             * contrato vigente, se cierra inmediatamente
             * la sesión.
             */
            if (
                ($acceso['tipo'] ?? '') === 'empresa_sin_contrato'
            ) {

                Auth::cerrarSesion();

                $_SESSION['login_error'] =
                    'La empresa no tiene actualmente un contrato vigente con el laboratorio.';

                header(
                    'Location: index.php?controller=auth&action=index'
                );

                exit;
            }


            /*
             * Si el usuario Invitado no corresponde a un
             * paciente ni a una empresa válida, también
             * impedimos el acceso.
             */
            if (
                ($acceso['tipo'] ?? '') === 'no_identificado'
            ) {

                Auth::cerrarSesion();

                $_SESSION['login_error'] =
                    'El usuario no tiene un acceso externo válido configurado.';

                header(
                    'Location: index.php?controller=auth&action=index'
                );

                exit;
            }


            /*
             * Guardar identificadores encontrados.
             *
             * Estos datos provienen de la base de datos actual.
             * No se agrega ninguna columna nueva.
             */
            if (
                isset($acceso['id_paciente'])
            ) {

                $_SESSION['portal_paciente_id'] =
                    (int) $acceso['id_paciente'];
            }

            if (
                isset($acceso['id_empresa'])
            ) {

                $_SESSION['portal_empresa_id'] =
                    (int) $acceso['id_empresa'];
            }


            /*
             * =================================================
             * REDIRECCIÓN DEL PACIENTE AL PORTAL
             * =================================================
             *
             * Si el usuario Invitado corresponde a un paciente,
             * enviamos directamente al portal del paciente.
             */
            if (
                ($acceso['tipo'] ?? '') === 'paciente' &&
                isset($_SESSION['portal_paciente_id']) &&
                (int) $_SESSION['portal_paciente_id'] > 0
            ) {

                header(
                    'Location: index.php?controller=Paciente&action=portal'
                );

                exit;
            }


            /*
             * =================================================
             * REDIRECCIÓN DE LA EMPRESA AL PORTAL
             * =================================================
             *
             * Si el usuario Invitado corresponde a una empresa
             * con contrato vigente, enviamos directamente al
             * portal empresarial.
             */
            if (
                ($acceso['tipo'] ?? '') === 'empresa' &&
                isset($_SESSION['portal_empresa_id']) &&
                (int) $_SESSION['portal_empresa_id'] > 0
            ) {

                header(
                    'Location: index.php?controller=Empresa&action=portal'
                );

                exit;
            }
        }


        /*
         * =====================================================
         * REDIRECCIONAR AL INICIO
         * =====================================================
         *
         * Todos los usuarios que no sean pacientes o empresas
         * externos continúan utilizando el destino actual.
         */
        header(
            'Location: index.php?controller=Inicio&action=index'
        );

        exit;
    }


    /**
     * =========================================================
     * DETERMINAR ACCESO DEL USUARIO INVITADO
     * =========================================================
     *
     * Esta función utiliza únicamente las tablas existentes.
     *
     * No modifica la base de datos.
     *
     * Retorna:
     *
     * paciente
     * empresa
     * empresa_sin_contrato
     * no_identificado
     */
    private function determinarAccesoInvitado($identificacion)
    {
        try {

            /*
             * Crear conexión utilizando la clase Database
             * existente del proyecto.
             */
            $database =
                new Database();

            $db =
                $database->conectar();


            /*
             * =================================================
             * 1. BUSCAR PACIENTE
             * =================================================
             *
             * pacientes.identificacion es UNIQUE.
             */
            $sqlPaciente = "
                SELECT
                    id_paciente,
                    identificacion,
                    nombres,
                    estado
                FROM pacientes
                WHERE identificacion = :identificacion
                LIMIT 1
            ";

            $stmtPaciente =
                $db->prepare(
                    $sqlPaciente
                );

            $stmtPaciente->execute([
                ':identificacion' =>
                    $identificacion
            ]);

            $paciente =
                $stmtPaciente->fetch(
                    PDO::FETCH_ASSOC
                );


            /*
             * Si encontramos el paciente, este usuario
             * corresponde al portal del paciente.
             */
            if (
                $paciente &&
                is_array($paciente)
            ) {

                /*
                 * Un paciente inactivo no debe tener
                 * acceso al portal.
                 */
                if (
                    ($paciente['estado'] ?? '') !== 'Activo'
                ) {

                    return [
                        'tipo' =>
                            'no_identificado'
                    ];
                }


                return [
                    'tipo' =>
                        'paciente',

                    'id_paciente' =>
                        (int) $paciente['id_paciente']
                ];
            }


            /*
             * =================================================
             * 2. BUSCAR EMPRESA POR NIT
             * =================================================
             *
             * La empresa no necesita una columna adicional
             * en usuarios.
             *
             * Utilizamos la identificación del usuario como
             * NIT de acceso empresarial.
             */
            $sqlEmpresa = "
                SELECT
                    id_empresa,
                    nit,
                    nombre,
                    estado
                FROM empresas
                WHERE nit = :nit
                LIMIT 1
            ";

            $stmtEmpresa =
                $db->prepare(
                    $sqlEmpresa
                );

            $stmtEmpresa->execute([
                ':nit' =>
                    $identificacion
            ]);

            $empresa =
                $stmtEmpresa->fetch(
                    PDO::FETCH_ASSOC
                );


            /*
             * Si no existe paciente ni empresa, el usuario
             * Invitado no tiene un origen externo reconocido.
             */
            if (
                !$empresa ||
                !is_array($empresa)
            ) {

                return [
                    'tipo' =>
                        'no_identificado'
                ];
            }


            /*
             * Una empresa inactiva tampoco puede acceder.
             */
            if (
                ($empresa['estado'] ?? '') !== 'Activo'
            ) {

                return [
                    'tipo' =>
                        'empresa_sin_contrato'
                ];
            }


            /*
             * =================================================
             * 3. BUSCAR CONTRATO VIGENTE
             * =================================================
             *
             * No modificamos contratos.
             *
             * Se verifica:
             *
             * - contrato activo
             * - fecha de inicio menor o igual a hoy
             * - fecha de finalización mayor o igual a hoy
             */
            $sqlContrato = "
                SELECT
                    id_contrato,
                    nombre,
                    fecha_inicio,
                    fecha_fin,
                    estado
                FROM contratos
                WHERE empresaId = :empresaId
                  AND estado = 'Activo'
                  AND fecha_inicio <= CURDATE()
                  AND fecha_fin >= CURDATE()
                ORDER BY fecha_fin DESC
                LIMIT 1
            ";

            $stmtContrato =
                $db->prepare(
                    $sqlContrato
                );

            $stmtContrato->execute([
                ':empresaId' =>
                    (int) $empresa['id_empresa']
            ]);

            $contrato =
                $stmtContrato->fetch(
                    PDO::FETCH_ASSOC
                );


            /*
             * Si no existe un contrato vigente, la empresa
             * no puede utilizar el portal.
             */
            if (
                !$contrato ||
                !is_array($contrato)
            ) {

                return [
                    'tipo' =>
                        'empresa_sin_contrato',

                    'id_empresa' =>
                        (int) $empresa['id_empresa']
                ];
            }


            /*
             * =================================================
             * EMPRESA CON ACCESO VIGENTE
             * =================================================
             */
            return [
                'tipo' =>
                    'empresa',

                'id_empresa' =>
                    (int) $empresa['id_empresa'],

                'id_contrato' =>
                    (int) $contrato['id_contrato']
            ];

        } catch (Throwable $e) {

            /*
             * Si ocurre un problema de consulta, no otorgamos
             * acceso externo.
             */
            return [
                'tipo' =>
                    'no_identificado'
            ];
        }
    }


    /**
     * =========================================================
     * CERRAR SESIÓN
     * =========================================================
     */
    public function logout()
    {
        Auth::cerrarSesion();


        header(
            'Location: index.php?controller=auth&action=index'
        );

        exit;
    }
}
?>