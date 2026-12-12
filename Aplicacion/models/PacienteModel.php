<?php

require_once __DIR__ . '/../core/Model.php';

class PacienteModel extends Model
{
    /**
     * Listar todos los pacientes.
     */
    /**
 * Listar pacientes con búsqueda y paginación.
 */
public function listar($pagina = 1, $porPagina = 20, $buscar = '')
{
    $pagina = max(1, (int)$pagina);
    $porPagina = max(1, (int)$porPagina);

    $offset = ($pagina - 1) * $porPagina;

    $sql = "SELECT
                p.id_paciente,
                p.tipo_identificacion,
                p.identificacion,
                p.nombres,
                p.fecha_nacimiento,
                p.sexo,
                p.email,
                p.telefono,
                p.direccion,
                p.estado,
                p.tipo_paciente,
                p.incapacidad,
                p.zona,
                p.paisId,
                p.municipioId,
                p.epsId,
                pa.nombre AS pais_nombre,
                m.nombre AS municipio_nombre,
                e.nombre AS eps_nombre
            FROM pacientes p
            LEFT JOIN paises pa
                ON pa.id_pais = p.paisId
            LEFT JOIN municipios m
                ON m.id_municipio = p.municipioId
            LEFT JOIN eps e
                ON e.id_eps = p.epsId
            WHERE 1=1";

    if ($buscar !== '') {

        $sql .= " AND (
                    p.identificacion LIKE :buscar_identificacion
                    OR p.nombres LIKE :buscar_nombres
                    OR p.email LIKE :buscar_email
                    OR p.telefono LIKE :buscar_telefono
                    OR pa.nombre LIKE :buscar_pais
                    OR m.nombre LIKE :buscar_municipio
                    OR e.nombre LIKE :buscar_eps
                )";
    }

    $sql .= " ORDER BY p.nombres ASC
              LIMIT :offset, :porPagina";

    $stmt = $this->db->prepare($sql);

    if ($buscar !== '') {

        $textoBusqueda = '%' . $buscar . '%';

        $stmt->bindValue(
            ':buscar_identificacion',
            $textoBusqueda,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':buscar_nombres',
            $textoBusqueda,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':buscar_email',
            $textoBusqueda,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':buscar_telefono',
            $textoBusqueda,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':buscar_pais',
            $textoBusqueda,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':buscar_municipio',
            $textoBusqueda,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':buscar_eps',
            $textoBusqueda,
            PDO::PARAM_STR
        );
    }

    $stmt->bindValue(
        ':offset',
        $offset,
        PDO::PARAM_INT
    );

    $stmt->bindValue(
        ':porPagina',
        $porPagina,
        PDO::PARAM_INT
    );

    $stmt->execute();

    return $stmt->fetchAll();
}

/**
 * Contar pacientes para la paginación.
 */
public function contar($buscar = '')
{
    $sql = "SELECT COUNT(*)
            FROM pacientes p
            LEFT JOIN paises pa
                ON pa.id_pais = p.paisId
            LEFT JOIN municipios m
                ON m.id_municipio = p.municipioId
            LEFT JOIN eps e
                ON e.id_eps = p.epsId
            WHERE 1=1";

    if ($buscar !== '') {

        $sql .= " AND (
                    p.identificacion LIKE :buscar_identificacion
                    OR p.nombres LIKE :buscar_nombres
                    OR p.email LIKE :buscar_email
                    OR p.telefono LIKE :buscar_telefono
                    OR pa.nombre LIKE :buscar_pais
                    OR m.nombre LIKE :buscar_municipio
                    OR e.nombre LIKE :buscar_eps
                )";
    }

    $stmt = $this->db->prepare($sql);

    if ($buscar !== '') {

        $textoBusqueda = '%' . $buscar . '%';

        $stmt->bindValue(
            ':buscar_identificacion',
            $textoBusqueda,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':buscar_nombres',
            $textoBusqueda,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':buscar_email',
            $textoBusqueda,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':buscar_telefono',
            $textoBusqueda,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':buscar_pais',
            $textoBusqueda,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':buscar_municipio',
            $textoBusqueda,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':buscar_eps',
            $textoBusqueda,
            PDO::PARAM_STR
        );
    }

    $stmt->execute();

    return (int)$stmt->fetchColumn();
}

    /**
     * Obtener un paciente por su ID.
     */
    public function obtenerPorId($id)
    {
        $sql = "SELECT *
                FROM pacientes
                WHERE id_paciente = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch();
    }

    /**
     * Verificar si una identificación ya existe.
     */
    public function existeIdentificacion($identificacion, $idPaciente = null)
    {
        $sql = "SELECT id_paciente
                FROM pacientes
                WHERE identificacion = :identificacion";

        if ($idPaciente !== null) {
            $sql .= " AND id_paciente != :id_paciente";
        }

        $sql .= " LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':identificacion',
            trim($identificacion),
            PDO::PARAM_STR
        );

        if ($idPaciente !== null) {
            $stmt->bindValue(
                ':id_paciente',
                $idPaciente,
                PDO::PARAM_INT
            );
        }

        $stmt->execute();

        return $stmt->fetch() !== false;
    }

    /**
     * Verificar si un correo electrónico ya existe.
     */
    public function existeEmail($email, $idPaciente = null)
    {
        if ($email === null || trim($email) === '') {
            return false;
        }

        $sql = "SELECT id_paciente
                FROM pacientes
                WHERE email = :email";

        if ($idPaciente !== null) {
            $sql .= " AND id_paciente != :id_paciente";
        }

        $sql .= " LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':email',
            trim($email),
            PDO::PARAM_STR
        );

        if ($idPaciente !== null) {
            $stmt->bindValue(
                ':id_paciente',
                $idPaciente,
                PDO::PARAM_INT
            );
        }

        $stmt->execute();

        return $stmt->fetch() !== false;
    }

    /**
     * Crear un paciente.
     *
     * Al crear un paciente también se crea automáticamente
     * su usuario de acceso con rol Invitado.
     */
    public function crear($datos)
    {
        /*
        |--------------------------------------------------------------------------
        | INICIAR TRANSACCIÓN
        |--------------------------------------------------------------------------
        |
        | El paciente y su usuario se crean como una sola operación.
        | Si alguna de las dos operaciones falla, se deshacen ambas.
        |
        */

        $this->db->beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | CREAR PACIENTE
            |--------------------------------------------------------------------------
            */

            $sql = "INSERT INTO pacientes (
                        tipo_identificacion,
                        identificacion,
                        nombres,
                        fecha_nacimiento,
                        sexo,
                        email,
                        telefono,
                        direccion,
                        estado,
                        tipo_paciente,
                        incapacidad,
                        zona,
                        paisId,
                        municipioId,
                        epsId
                    ) VALUES (
                        :tipo_identificacion,
                        :identificacion,
                        :nombres,
                        :fecha_nacimiento,
                        :sexo,
                        :email,
                        :telefono,
                        :direccion,
                        :estado,
                        :tipo_paciente,
                        :incapacidad,
                        :zona,
                        :paisId,
                        :municipioId,
                        :epsId
                    )";

            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(
                ':tipo_identificacion',
                $datos['tipo_identificacion']
            );

            $stmt->bindValue(
                ':identificacion',
                $datos['identificacion']
            );

            $stmt->bindValue(
                ':nombres',
                $datos['nombres']
            );

            $stmt->bindValue(
                ':fecha_nacimiento',
                $datos['fecha_nacimiento'] !== ''
                    ? $datos['fecha_nacimiento']
                    : null,
                $datos['fecha_nacimiento'] !== ''
                    ? PDO::PARAM_STR
                    : PDO::PARAM_NULL
            );

            $stmt->bindValue(
                ':sexo',
                $datos['sexo']
            );

            $stmt->bindValue(
                ':email',
                $datos['email'] !== ''
                    ? $datos['email']
                    : null,
                $datos['email'] !== ''
                    ? PDO::PARAM_STR
                    : PDO::PARAM_NULL
            );

            $stmt->bindValue(
                ':telefono',
                $datos['telefono'] !== ''
                    ? $datos['telefono']
                    : null,
                $datos['telefono'] !== ''
                    ? PDO::PARAM_STR
                    : PDO::PARAM_NULL
            );

            $stmt->bindValue(
                ':direccion',
                $datos['direccion'] !== ''
                    ? $datos['direccion']
                    : null,
                $datos['direccion'] !== ''
                    ? PDO::PARAM_STR
                    : PDO::PARAM_NULL
            );

            $stmt->bindValue(
                ':estado',
                $datos['estado']
            );

            $stmt->bindValue(
                ':tipo_paciente',
                $datos['tipo_paciente']
            );

            $stmt->bindValue(
                ':incapacidad',
                $datos['incapacidad']
            );

            $stmt->bindValue(
                ':zona',
                $datos['zona'] !== ''
                    ? $datos['zona']
                    : null,
                $datos['zona'] !== ''
                    ? PDO::PARAM_STR
                    : PDO::PARAM_NULL
            );

            $stmt->bindValue(
                ':paisId',
                $datos['paisId'] !== ''
                    ? $datos['paisId']
                    : null,
                $datos['paisId'] !== ''
                    ? PDO::PARAM_INT
                    : PDO::PARAM_NULL
            );

            $stmt->bindValue(
                ':municipioId',
                $datos['municipioId'] !== ''
                    ? $datos['municipioId']
                    : null,
                $datos['municipioId'] !== ''
                    ? PDO::PARAM_INT
                    : PDO::PARAM_NULL
            );

            $stmt->bindValue(
                ':epsId',
                $datos['epsId'] !== ''
                    ? $datos['epsId']
                    : null,
                $datos['epsId'] !== ''
                    ? PDO::PARAM_INT
                    : PDO::PARAM_NULL
            );

            $stmt->execute();


            /*
            |--------------------------------------------------------------------------
            | VERIFICAR SI YA EXISTE USUARIO
            |--------------------------------------------------------------------------
            |
            | La identificación de usuarios es UNIQUE.
            | Si ya existe un usuario con esta identificación,
            | no se crea otro.
            |
            */

            $sqlUsuarioExiste = "
                SELECT id_usuario
                FROM usuarios
                WHERE identificacion = :identificacion
                LIMIT 1
            ";

            $stmtUsuarioExiste =
                $this->db->prepare(
                    $sqlUsuarioExiste
                );

            $stmtUsuarioExiste->bindValue(
                ':identificacion',
                $datos['identificacion'],
                PDO::PARAM_STR
            );

            $stmtUsuarioExiste->execute();

            $usuarioExistente =
                $stmtUsuarioExiste->fetch(
                    PDO::FETCH_ASSOC
                );


            /*
            |--------------------------------------------------------------------------
            | CREAR USUARIO INVITADO
            |--------------------------------------------------------------------------
            */

            if (!$usuarioExistente) {

                /*
                |--------------------------------------------------------------------------
                | NOMBRE PARA USUARIOS
                |--------------------------------------------------------------------------
                |
                | usuarios.nombre tiene máximo 30 caracteres.
                | El nombre completo permanece intacto en pacientes.
                |
                */

                if (
                    function_exists('mb_substr')
                ) {

                    $nombreUsuario =
                        mb_substr(
                            $datos['nombres'],
                            0,
                            30,
                            'UTF-8'
                        );

                } else {

                    $nombreUsuario =
                        substr(
                            $datos['nombres'],
                            0,
                            30
                        );
                }


                /*
                |--------------------------------------------------------------------------
                | CORREO DEL USUARIO
                |--------------------------------------------------------------------------
                |
                | usuarios.email es NOT NULL.
                | Cuando el paciente no tiene correo,
                | se guarda una cadena vacía.
                |
                */

                $emailUsuario =
                    isset($datos['email'])
                        ? trim($datos['email'])
                        : '';


                /*
                |--------------------------------------------------------------------------
                | CONTRASEÑA INICIAL
                |--------------------------------------------------------------------------
                |
                | La contraseña inicial es la identificación
                | del paciente, pero se almacena como hash.
                |
                */

                $passwordUsuario =
                    password_hash(
                        $datos['identificacion'],
                        PASSWORD_DEFAULT
                    );


                /*
                |--------------------------------------------------------------------------
                | INSERTAR USUARIO
                |--------------------------------------------------------------------------
                */

                $sqlUsuario = "
                    INSERT INTO usuarios (
                        tipo_identificacion,
                        identificacion,
                        nombre,
                        cargo,
                        firma,
                        autoriza,
                        rol,
                        email,
                        password,
                        estado,
                        token,
                        sedeId
                    )
                    VALUES (
                        :tipo_identificacion,
                        :identificacion,
                        :nombre,
                        :cargo,
                        :firma,
                        :autoriza,
                        :rol,
                        :email,
                        :password,
                        :estado,
                        :token,
                        :sedeId
                    )
                ";

                $stmtUsuario =
                    $this->db->prepare(
                        $sqlUsuario
                    );


                /*
                | Tipo de identificación
                */
                $stmtUsuario->bindValue(
                    ':tipo_identificacion',
                    $datos['tipo_identificacion'],
                    PDO::PARAM_STR
                );


                /*
                | Identificación
                */
                $stmtUsuario->bindValue(
                    ':identificacion',
                    $datos['identificacion'],
                    PDO::PARAM_STR
                );


                /*
                | Nombre
                */
                $stmtUsuario->bindValue(
                    ':nombre',
                    $nombreUsuario,
                    PDO::PARAM_STR
                );


                /*
                | Cargo
                */
                $stmtUsuario->bindValue(
                    ':cargo',
                    'Invitado',
                    PDO::PARAM_STR
                );


                /*
                | Firma
                */
                $stmtUsuario->bindValue(
                    ':firma',
                    null,
                    PDO::PARAM_NULL
                );


                /*
                | Autoriza
                */
                $stmtUsuario->bindValue(
                    ':autoriza',
                    null,
                    PDO::PARAM_NULL
                );


                /*
                | Rol
                */
                $stmtUsuario->bindValue(
                    ':rol',
                    'Invitado',
                    PDO::PARAM_STR
                );


                /*
                | Email
                |
                | Puede quedar vacío.
                */
                $stmtUsuario->bindValue(
                    ':email',
                    $emailUsuario,
                    PDO::PARAM_STR
                );


                /*
                | Contraseña
                */
                $stmtUsuario->bindValue(
                    ':password',
                    $passwordUsuario,
                    PDO::PARAM_STR
                );


                /*
                | Estado
                */
                $stmtUsuario->bindValue(
                    ':estado',
                    $datos['estado'],
                    PDO::PARAM_STR
                );


                /*
                | Token
                */
                $stmtUsuario->bindValue(
                    ':token',
                    null,
                    PDO::PARAM_NULL
                );


                /*
                | Sede
                |
                | No se asigna una sede automáticamente.
                */
                $stmtUsuario->bindValue(
                    ':sedeId',
                    null,
                    PDO::PARAM_NULL
                );


                /*
                | Ejecutar creación del usuario.
                */
                $stmtUsuario->execute();
            }


            /*
            |--------------------------------------------------------------------------
            | CONFIRMAR TRANSACCIÓN
            |--------------------------------------------------------------------------
            */

            $this->db->commit();


            return true;

        } catch (Throwable $e) {

            /*
            |--------------------------------------------------------------------------
            | DESHACER TRANSACCIÓN
            |--------------------------------------------------------------------------
            */

            if ($this->db->inTransaction()) {

                $this->db->rollBack();
            }


            /*
            | Devolver el error al controlador.
            */
            throw $e;
        }
    }

    /**
     * Actualizar un paciente.
     */
    public function actualizar($id, $datos)
    {
        $sql = "UPDATE pacientes SET
                    tipo_identificacion = :tipo_identificacion,
                    identificacion = :identificacion,
                    nombres = :nombres,
                    fecha_nacimiento = :fecha_nacimiento,
                    sexo = :sexo,
                    email = :email,
                    telefono = :telefono,
                    direccion = :direccion,
                    estado = :estado,
                    tipo_paciente = :tipo_paciente,
                    incapacidad = :incapacidad,
                    zona = :zona,
                    paisId = :paisId,
                    municipioId = :municipioId,
                    epsId = :epsId
                WHERE id_paciente = :id_paciente";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':tipo_identificacion',
            $datos['tipo_identificacion']
        );

        $stmt->bindValue(
            ':identificacion',
            $datos['identificacion']
        );

        $stmt->bindValue(
            ':nombres',
            $datos['nombres']
        );

        $stmt->bindValue(
            ':fecha_nacimiento',
            $datos['fecha_nacimiento'] !== ''
                ? $datos['fecha_nacimiento']
                : null,
            $datos['fecha_nacimiento'] !== ''
                ? PDO::PARAM_STR
                : PDO::PARAM_NULL
        );

        $stmt->bindValue(
            ':sexo',
            $datos['sexo']
        );

        $stmt->bindValue(
            ':email',
            $datos['email'] !== ''
                ? $datos['email']
                : null,
            $datos['email'] !== ''
                ? PDO::PARAM_STR
                : PDO::PARAM_NULL
        );

        $stmt->bindValue(
            ':telefono',
            $datos['telefono'] !== ''
                ? $datos['telefono']
                : null,
            $datos['telefono'] !== ''
                ? PDO::PARAM_STR
                : PDO::PARAM_NULL
        );

        $stmt->bindValue(
            ':direccion',
            $datos['direccion'] !== ''
                ? $datos['direccion']
                : null,
            $datos['direccion'] !== ''
                ? PDO::PARAM_STR
                : PDO::PARAM_NULL
        );

        $stmt->bindValue(
            ':estado',
            $datos['estado']
        );

        $stmt->bindValue(
            ':tipo_paciente',
            $datos['tipo_paciente']
        );

        $stmt->bindValue(
            ':incapacidad',
            $datos['incapacidad']
        );

        $stmt->bindValue(
            ':zona',
            $datos['zona'] !== ''
                ? $datos['zona']
                : null,
            $datos['zona'] !== ''
                ? PDO::PARAM_STR
                : PDO::PARAM_NULL
        );

        $stmt->bindValue(
            ':paisId',
            $datos['paisId'] !== ''
                ? $datos['paisId']
                : null,
            $datos['paisId'] !== ''
                ? PDO::PARAM_INT
                : PDO::PARAM_NULL
        );

        $stmt->bindValue(
            ':municipioId',
            $datos['municipioId'] !== ''
                ? $datos['municipioId']
                : null,
            $datos['municipioId'] !== ''
                ? PDO::PARAM_INT
                : PDO::PARAM_NULL
        );

        $stmt->bindValue(
            ':epsId',
            $datos['epsId'] !== ''
                ? $datos['epsId']
                : null,
            $datos['epsId'] !== ''
                ? PDO::PARAM_INT
                : PDO::PARAM_NULL
        );

        $stmt->bindValue(
            ':id_paciente',
            $id,
            PDO::PARAM_INT
        );

        return $stmt->execute();
    }

    /**
     * Cambiar el estado de un paciente.
     */
    public function cambiarEstado($id, $estado)
    {
        $sql = "UPDATE pacientes
                SET estado = :estado
                WHERE id_paciente = :id";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':estado', $estado);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }
}
?>