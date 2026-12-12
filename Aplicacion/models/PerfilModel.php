<?php

require_once __DIR__ . '/../config/Database.php';


class PerfilModel
{
    private $db;


    /**
     * =========================================================
     * CONSTRUCTOR
     * =========================================================
     */
    public function __construct()
    {
        $database = new Database();

        $this->db = $database->conectar();
    }


    /**
     * =========================================================
     * OBTENER PERFIL COMPLETO
     * =========================================================
     */
    public function obtenerPerfil($usuarioId)
    {
        $sql = "
            SELECT
                id_usuario,
                tipo_identificacion,
                identificacion,
                nombre,
                cargo,
                rol,
                email,
                password,
                estado,
                sedeId
            FROM usuarios
            WHERE id_usuario = :id_usuario
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':id_usuario',
            (int) $usuarioId,
            PDO::PARAM_INT
        );

        $stmt->execute();

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);


        if (!$usuario) {
            return null;
        }


        /*
         * =====================================================
         * PERFIL BASE
         * =====================================================
         */
        $perfil = [
            'tipo' => 'funcionario',

            'id_usuario' =>
                (int) $usuario['id_usuario'],

            'identificacion' =>
                $usuario['identificacion'] ?? '',

            'nombre' =>
                $usuario['nombre'] ?? '',

            'cargo' =>
                $usuario['cargo'] ?? '',

            'rol' =>
                $usuario['rol'] ?? '',

            'email' =>
                $usuario['email'] ?? '',

            'telefono' => '',

            'password' =>
                $usuario['password'] ?? '',

            'estado' =>
                $usuario['estado'] ?? ''
        ];


        /*
         * =====================================================
         * PACIENTE
         * =====================================================
         *
         * Los usuarios Invitado pueden corresponder a un
         * paciente. El AuthController ya guarda el ID en:
         *
         * $_SESSION['portal_paciente_id']
         */
        if (
            ($usuario['rol'] ?? '') === 'Invitado' &&
            isset($_SESSION['portal_paciente_id']) &&
            (int) $_SESSION['portal_paciente_id'] > 0
        ) {

            $sqlPaciente = "
                SELECT
                    id_paciente,
                    identificacion,
                    nombres,
                    email,
                    telefono,
                    estado
                FROM pacientes
                WHERE id_paciente = :id_paciente
                LIMIT 1
            ";

            $stmtPaciente =
                $this->db->prepare($sqlPaciente);

            $stmtPaciente->bindValue(
                ':id_paciente',
                (int) $_SESSION['portal_paciente_id'],
                PDO::PARAM_INT
            );

            $stmtPaciente->execute();

            $paciente =
                $stmtPaciente->fetch(PDO::FETCH_ASSOC);


            if ($paciente) {

                $perfil['tipo'] = 'paciente';

                $perfil['id_paciente'] =
                    (int) $paciente['id_paciente'];

                $perfil['nombre'] =
                    $paciente['nombres'] ?? '';

                $perfil['identificacion'] =
                    $paciente['identificacion'] ?? '';

                $perfil['email'] =
                    $paciente['email'] ?? '';

                $perfil['telefono'] =
                    $paciente['telefono'] ?? '';

                $perfil['estado'] =
                    $paciente['estado'] ?? '';
            }


            return $perfil;
        }


        /*
         * =====================================================
         * EMPRESA
         * =====================================================
         *
         * Para empresa:
         *
         * - nombre viene de empresas
         * - NIT viene de empresas
         * - correo continúa almacenado en usuarios
         *
         * La tabla empresas actualmente NO tiene teléfono.
         */
        if (
            ($usuario['rol'] ?? '') === 'Invitado' &&
            isset($_SESSION['portal_empresa_id']) &&
            (int) $_SESSION['portal_empresa_id'] > 0
        ) {

            $sqlEmpresa = "
                SELECT
                    id_empresa,
                    nit,
                    codigo,
                    nombre,
                    sigla,
                    tipo,
                    estado
                FROM empresas
                WHERE id_empresa = :id_empresa
                LIMIT 1
            ";

            $stmtEmpresa =
                $this->db->prepare($sqlEmpresa);

            $stmtEmpresa->bindValue(
                ':id_empresa',
                (int) $_SESSION['portal_empresa_id'],
                PDO::PARAM_INT
            );

            $stmtEmpresa->execute();

            $empresa =
                $stmtEmpresa->fetch(PDO::FETCH_ASSOC);


            if ($empresa) {

                $perfil['tipo'] = 'empresa';

                $perfil['id_empresa'] =
                    (int) $empresa['id_empresa'];

                $perfil['nombre'] =
                    $empresa['nombre'] ?? '';

                $perfil['identificacion'] =
                    $empresa['nit'] ?? '';

                $perfil['sigla'] =
                    $empresa['sigla'] ?? '';

                $perfil['tipo_empresa'] =
                    $empresa['tipo'] ?? '';

                /*
                 * El correo permanece tomado de usuarios.
                 */
                $perfil['email'] =
                    $usuario['email'] ?? '';

                /*
                 * Actualmente empresas no tiene teléfono.
                 */
                $perfil['telefono'] = '';

                $perfil['estado'] =
                    $empresa['estado'] ?? '';
            }


            return $perfil;
        }


        /*
         * =====================================================
         * FUNCIONARIO
         * =====================================================
         */
        return $perfil;
    }


    /**
     * =========================================================
     * OBTENER CONTRASEÑA ACTUAL
     * =========================================================
     */
    public function obtenerPasswordActual($usuarioId)
    {
        $sql = "
            SELECT password
            FROM usuarios
            WHERE id_usuario = :id_usuario
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':id_usuario',
            (int) $usuarioId,
            PDO::PARAM_INT
        );

        $stmt->execute();

        $resultado =
            $stmt->fetch(PDO::FETCH_ASSOC);

        return $resultado['password'] ?? '';
    }


    /**
     * =========================================================
     * VERIFICAR CORREO DE USUARIO
     * =========================================================
     */
    public function correoUsuarioExiste(
        $email,
        $usuarioId
    ) {
        $sql = "
            SELECT id_usuario
            FROM usuarios
            WHERE LOWER(TRIM(email)) = LOWER(TRIM(:email))
              AND id_usuario <> :id_usuario
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':email',
            $email,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':id_usuario',
            (int) $usuarioId,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return (bool) $stmt->fetch(PDO::FETCH_ASSOC);
    }


    /**
     * =========================================================
     * VERIFICAR CORREO DE PACIENTE
     * =========================================================
     */
    public function correoPacienteExiste(
        $email,
        $pacienteId
    ) {
        $sql = "
            SELECT id_paciente
            FROM pacientes
            WHERE LOWER(TRIM(email)) = LOWER(TRIM(:email))
              AND id_paciente <> :id_paciente
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':email',
            $email,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':id_paciente',
            (int) $pacienteId,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return (bool) $stmt->fetch(PDO::FETCH_ASSOC);
    }


    /**
     * =========================================================
     * ACTUALIZAR CORREO DE USUARIO
     * =========================================================
     */
    public function actualizarCorreoUsuario(
        $usuarioId,
        $email
    ) {
        $sql = "
            UPDATE usuarios
            SET email = :email
            WHERE id_usuario = :id_usuario
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':email',
            $email,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':id_usuario',
            (int) $usuarioId,
            PDO::PARAM_INT
        );

        return $stmt->execute();
    }


    /**
     * =========================================================
     * ACTUALIZAR CORREO Y TELÉFONO DE PACIENTE
     * =========================================================
     */
    public function actualizarPaciente(
        $pacienteId,
        $email,
        $telefono
    ) {
        $sql = "
            UPDATE pacientes
            SET
                email = :email,
                telefono = :telefono
            WHERE id_paciente = :id_paciente
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':email',
            $email !== '' ? $email : null,
            $email !== ''
                ? PDO::PARAM_STR
                : PDO::PARAM_NULL
        );

        $stmt->bindValue(
            ':telefono',
            $telefono !== '' ? $telefono : null,
            $telefono !== ''
                ? PDO::PARAM_STR
                : PDO::PARAM_NULL
        );

        $stmt->bindValue(
            ':id_paciente',
            (int) $pacienteId,
            PDO::PARAM_INT
        );

        return $stmt->execute();
    }


    /**
     * =========================================================
     * ACTUALIZAR CONTRASEÑA
     * =========================================================
     */
    public function actualizarPassword(
        $usuarioId,
        $passwordHash
    ) {
        $sql = "
            UPDATE usuarios
            SET password = :password
            WHERE id_usuario = :id_usuario
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':password',
            $passwordHash,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':id_usuario',
            (int) $usuarioId,
            PDO::PARAM_INT
        );

        return $stmt->execute();
    }
}
?>