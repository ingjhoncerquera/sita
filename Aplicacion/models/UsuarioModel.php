<?php

class UsuarioModel
{
    private $db;


    /**
     * =====================================================
     * CONSTRUCTOR
     * =====================================================
     */
    public function __construct()
    {
        $database = new Database();

        $this->db = $database->conectar();
    }


    /**
     * =====================================================
     * LISTAR USUARIOS
     * =====================================================
     */
    public function listar(
        $busqueda = '',
        $inicio = 0,
        $cantidad = 10
    ) {
        $sql = "
            SELECT
                u.id_usuario,
                u.tipo_identificacion,
                u.identificacion,
                u.nombre,
                u.cargo,
                u.firma,
                u.autoriza,
                u.rol,
                u.email,
                u.password,
                u.estado,
                u.token,
                u.sedeId,
                s.nombre AS sede_nombre
            FROM usuarios u
            LEFT JOIN sedes s
                ON s.id_sede = u.sedeId
            WHERE 1 = 1
        ";

        $parametros = [];


        /*
         * Búsqueda
         */
        if ($busqueda !== '') {

            $sql .= "
                AND (
                    u.identificacion LIKE :buscar_identificacion
                    OR u.nombre LIKE :buscar_nombre
                    OR u.cargo LIKE :buscar_cargo
                    OR u.email LIKE :buscar_email
                    OR u.rol LIKE :buscar_rol
                    OR s.nombre LIKE :buscar_sede
                )
            ";

            $valorBusqueda = '%' . $busqueda . '%';

            $parametros[':buscar_identificacion'] = $valorBusqueda;
            $parametros[':buscar_nombre'] = $valorBusqueda;
            $parametros[':buscar_cargo'] = $valorBusqueda;
            $parametros[':buscar_email'] = $valorBusqueda;
            $parametros[':buscar_rol'] = $valorBusqueda;
            $parametros[':buscar_sede'] = $valorBusqueda;
        }


        /*
         * Orden y paginación
         */
        $sql .= "
            ORDER BY u.id_usuario DESC
            LIMIT :inicio, :cantidad
        ";

        $stmt = $this->db->prepare($sql);


        foreach ($parametros as $nombre => $valor) {

            $stmt->bindValue(
                $nombre,
                $valor,
                PDO::PARAM_STR
            );
        }


        $stmt->bindValue(
            ':inicio',
            (int) $inicio,
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':cantidad',
            (int) $cantidad,
            PDO::PARAM_INT
        );


        $stmt->execute();


        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /**
     * =====================================================
     * CONTAR USUARIOS
     * =====================================================
     */
    public function contar($busqueda = '')
    {
        $sql = "
            SELECT COUNT(*) AS total
            FROM usuarios u
            LEFT JOIN sedes s
                ON s.id_sede = u.sedeId
            WHERE 1 = 1
        ";

        $parametros = [];


        if ($busqueda !== '') {

            $sql .= "
                AND (
                    u.identificacion LIKE :contar_identificacion
                    OR u.nombre LIKE :contar_nombre
                    OR u.cargo LIKE :contar_cargo
                    OR u.email LIKE :contar_email
                    OR u.rol LIKE :contar_rol
                    OR s.nombre LIKE :contar_sede
                )
            ";

            $valorBusqueda = '%' . $busqueda . '%';

            $parametros[':contar_identificacion'] = $valorBusqueda;
            $parametros[':contar_nombre'] = $valorBusqueda;
            $parametros[':contar_cargo'] = $valorBusqueda;
            $parametros[':contar_email'] = $valorBusqueda;
            $parametros[':contar_rol'] = $valorBusqueda;
            $parametros[':contar_sede'] = $valorBusqueda;
        }


        $stmt = $this->db->prepare($sql);


        foreach ($parametros as $nombre => $valor) {

            $stmt->bindValue(
                $nombre,
                $valor,
                PDO::PARAM_STR
            );
        }


        $stmt->execute();


        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);


        return (int) ($resultado['total'] ?? 0);
    }


    /**
     * =====================================================
     * OBTENER USUARIO POR ID
     * =====================================================
     */
    public function obtenerPorId($id)
    {
        $sql = "
            SELECT
                u.id_usuario,
                u.tipo_identificacion,
                u.identificacion,
                u.nombre,
                u.cargo,
                u.firma,
                u.autoriza,
                u.rol,
                u.email,
                u.password,
                u.estado,
                u.token,
                u.sedeId,
                s.nombre AS sede_nombre
            FROM usuarios u
            LEFT JOIN sedes s
                ON s.id_sede = u.sedeId
            WHERE u.id_usuario = :id
            LIMIT 1
        ";


        $stmt = $this->db->prepare($sql);


        $stmt->bindValue(
            ':id',
            (int) $id,
            PDO::PARAM_INT
        );


        $stmt->execute();


        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    /**
     * =====================================================
     * OBTENER USUARIO POR IDENTIFICACIÓN
     * =====================================================
     */
    public function obtenerPorIdentificacion(
        $identificacion,
        $idExcluir = null
    ) {

        if ($idExcluir !== null) {

            $sql = "
                SELECT
                    id_usuario,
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
                FROM usuarios
                WHERE identificacion = :identificacion
                  AND id_usuario <> :id_excluir
                LIMIT 1
            ";


            $stmt = $this->db->prepare($sql);


            $stmt->bindValue(
                ':identificacion',
                $identificacion,
                PDO::PARAM_STR
            );


            $stmt->bindValue(
                ':id_excluir',
                (int) $idExcluir,
                PDO::PARAM_INT
            );

        } else {

            $sql = "
                SELECT
                    id_usuario,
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
                FROM usuarios
                WHERE identificacion = :identificacion
                LIMIT 1
            ";


            $stmt = $this->db->prepare($sql);


            $stmt->bindValue(
                ':identificacion',
                $identificacion,
                PDO::PARAM_STR
            );
        }


        $stmt->execute();


        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    /**
     * =====================================================
     * CREAR USUARIO
     * =====================================================
     */
    public function crear($datos)
    {
        $sql = "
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


        $stmt = $this->db->prepare($sql);


        $stmt->bindValue(
            ':tipo_identificacion',
            $datos['tipo_identificacion'],
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':identificacion',
            $datos['identificacion'],
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':nombre',
            $datos['nombre'],
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':cargo',
            $datos['cargo'],
            PDO::PARAM_STR
        );


        if (
            isset($datos['firma']) &&
            $datos['firma'] !== null &&
            $datos['firma'] !== ''
        ) {

            $stmt->bindValue(
                ':firma',
                $datos['firma'],
                PDO::PARAM_STR
            );

        } else {

            $stmt->bindValue(
                ':firma',
                null,
                PDO::PARAM_NULL
            );
        }


        if (
            isset($datos['autoriza']) &&
            $datos['autoriza'] !== null &&
            $datos['autoriza'] !== ''
        ) {

            $stmt->bindValue(
                ':autoriza',
                $datos['autoriza'],
                PDO::PARAM_STR
            );

        } else {

            $stmt->bindValue(
                ':autoriza',
                null,
                PDO::PARAM_NULL
            );
        }


        $stmt->bindValue(
            ':rol',
            $datos['rol'],
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':email',
            $datos['email'],
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':password',
            $datos['password'],
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':estado',
            $datos['estado'],
            PDO::PARAM_STR
        );


        if (
            isset($datos['token']) &&
            $datos['token'] !== null &&
            $datos['token'] !== ''
        ) {

            $stmt->bindValue(
                ':token',
                $datos['token'],
                PDO::PARAM_STR
            );

        } else {

            $stmt->bindValue(
                ':token',
                null,
                PDO::PARAM_NULL
            );
        }


        if (
            isset($datos['sedeId']) &&
            $datos['sedeId'] !== null &&
            $datos['sedeId'] !== ''
        ) {

            $stmt->bindValue(
                ':sedeId',
                (int) $datos['sedeId'],
                PDO::PARAM_INT
            );

        } else {

            $stmt->bindValue(
                ':sedeId',
                null,
                PDO::PARAM_NULL
            );
        }


        return $stmt->execute();
    }


    /**
     * =====================================================
     * ACTUALIZAR USUARIO
     * =====================================================
     */
    public function actualizar($id, $datos)
    {
        /*
         * =================================================
         * ACTUALIZAR CON CONTRASEÑA
         * =================================================
         */
        if (
            isset($datos['password']) &&
            $datos['password'] !== ''
        ) {

            $sql = "
                UPDATE usuarios
                SET
                    tipo_identificacion = :tipo_identificacion,
                    identificacion = :identificacion,
                    nombre = :nombre,
                    cargo = :cargo,
                    firma = :firma,
                    autoriza = :autoriza,
                    rol = :rol,
                    email = :email,
                    password = :password,
                    estado = :estado,
                    sedeId = :sedeId
                WHERE id_usuario = :id
            ";

        } else {

            /*
             * =================================================
             * ACTUALIZAR SIN CAMBIAR CONTRASEÑA
             * =================================================
             */
            $sql = "
                UPDATE usuarios
                SET
                    tipo_identificacion = :tipo_identificacion,
                    identificacion = :identificacion,
                    nombre = :nombre,
                    cargo = :cargo,
                    firma = :firma,
                    autoriza = :autoriza,
                    rol = :rol,
                    email = :email,
                    estado = :estado,
                    sedeId = :sedeId
                WHERE id_usuario = :id
            ";
        }


        $stmt = $this->db->prepare($sql);


        /*
         * =================================================
         * DATOS BÁSICOS
         * =================================================
         */

        $stmt->bindValue(
            ':tipo_identificacion',
            $datos['tipo_identificacion'],
            PDO::PARAM_STR
        );


        $stmt->bindValue(
            ':identificacion',
            $datos['identificacion'],
            PDO::PARAM_STR
        );


        $stmt->bindValue(
            ':nombre',
            $datos['nombre'],
            PDO::PARAM_STR
        );


        $stmt->bindValue(
            ':cargo',
            $datos['cargo'],
            PDO::PARAM_STR
        );


        /*
         * =================================================
         * FIRMA
         * =================================================
         *
         * Este campo SIEMPRE se actualiza.
         *
         * El controlador decide si conserva la anterior
         * o si envía la nueva.
         */
        if (
            isset($datos['firma']) &&
            $datos['firma'] !== null &&
            trim((string)$datos['firma']) !== ''
        ) {

            $stmt->bindValue(
                ':firma',
                $datos['firma'],
                PDO::PARAM_STR
            );

        } else {

            $stmt->bindValue(
                ':firma',
                null,
                PDO::PARAM_NULL
            );
        }


        /*
         * =================================================
         * AUTORIZA
         * =================================================
         */
        if (
            isset($datos['autoriza']) &&
            $datos['autoriza'] !== null &&
            $datos['autoriza'] !== ''
        ) {

            $stmt->bindValue(
                ':autoriza',
                $datos['autoriza'],
                PDO::PARAM_STR
            );

        } else {

            $stmt->bindValue(
                ':autoriza',
                null,
                PDO::PARAM_NULL
            );
        }


        /*
         * =================================================
         * ROL Y CORREO
         * =================================================
         */
        $stmt->bindValue(
            ':rol',
            $datos['rol'],
            PDO::PARAM_STR
        );


        $stmt->bindValue(
            ':email',
            $datos['email'],
            PDO::PARAM_STR
        );


        /*
         * =================================================
         * CONTRASEÑA
         * =================================================
         */
        if (
            isset($datos['password']) &&
            $datos['password'] !== ''
        ) {

            $stmt->bindValue(
                ':password',
                $datos['password'],
                PDO::PARAM_STR
            );
        }


        /*
         * =================================================
         * ESTADO
         * =================================================
         */
        $stmt->bindValue(
            ':estado',
            $datos['estado'],
            PDO::PARAM_STR
        );


        /*
         * =================================================
         * SEDE
         * =================================================
         */
        if (
            isset($datos['sedeId']) &&
            $datos['sedeId'] !== null &&
            $datos['sedeId'] !== ''
        ) {

            $stmt->bindValue(
                ':sedeId',
                (int) $datos['sedeId'],
                PDO::PARAM_INT
            );

        } else {

            $stmt->bindValue(
                ':sedeId',
                null,
                PDO::PARAM_NULL
            );
        }


        /*
         * =================================================
         * ID
         * =================================================
         */
        $stmt->bindValue(
            ':id',
            (int) $id,
            PDO::PARAM_INT
        );


        /*
         * Ejecutar actualización.
         */
        return $stmt->execute();
    }


    /**
     * =====================================================
     * CAMBIAR ESTADO
     * =====================================================
     */
    public function cambiarEstado(
        $id,
        $estado
    ) {
        $sql = "
            UPDATE usuarios
            SET estado = :estado
            WHERE id_usuario = :id
        ";


        $stmt = $this->db->prepare($sql);


        $stmt->bindValue(
            ':estado',
            $estado,
            PDO::PARAM_STR
        );


        $stmt->bindValue(
            ':id',
            (int) $id,
            PDO::PARAM_INT
        );


        return $stmt->execute();
    }


    /**
     * =====================================================
     * LISTAR SEDES
     * =====================================================
     */
    public function listarSedes()
    {
        $sql = "
            SELECT
                id_sede,
                nombre
            FROM sedes
            ORDER BY nombre ASC
        ";


        $stmt = $this->db->prepare($sql);

        $stmt->execute();


        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /**
     * =====================================================
     * CONTAR USUARIOS ACTIVOS
     * =====================================================
     */
    public function contarActivos()
    {
        $sql = "
            SELECT COUNT(*) AS total
            FROM usuarios
            WHERE estado = :estado
        ";


        $stmt = $this->db->prepare($sql);


        $stmt->bindValue(
            ':estado',
            'Activo',
            PDO::PARAM_STR
        );


        $stmt->execute();


        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);


        return (int) ($resultado['total'] ?? 0);
    }


    /**
     * =====================================================
     * LISTAR ÁREAS
     * =====================================================
     */
    public function listarAreas()
    {
        $sql = "
            SELECT
                id_area,
                nombre
            FROM areas
            ORDER BY nombre ASC
        ";


        $stmt = $this->db->prepare($sql);

        $stmt->execute();


        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /**
     * =====================================================
     * OBTENER ÁREAS DE UN USUARIO
     * =====================================================
     */
    public function obtenerAreasUsuario($usuarioId)
    {
        $sql = "
            SELECT
                areaId
            FROM vinculaciones
            WHERE usuarioId = :usuarioId
            ORDER BY areaId ASC
        ";


        $stmt = $this->db->prepare($sql);


        $stmt->bindValue(
            ':usuarioId',
            (int) $usuarioId,
            PDO::PARAM_INT
        );


        $stmt->execute();


        $areas = $stmt->fetchAll(
            PDO::FETCH_COLUMN
        );


        return array_map(
            'intval',
            $areas
        );
    }


    /**
     * =====================================================
     * INICIAR TRANSACCIÓN
     * =====================================================
     */
    public function iniciarTransaccion()
    {
        if (!$this->db->inTransaction()) {

            $this->db->beginTransaction();
        }
    }


    /**
     * =====================================================
     * CONFIRMAR TRANSACCIÓN
     * =====================================================
     */
    public function confirmarTransaccion()
    {
        if ($this->db->inTransaction()) {

            $this->db->commit();
        }
    }


    /**
     * =====================================================
     * CANCELAR TRANSACCIÓN
     * =====================================================
     */
    public function cancelarTransaccion()
    {
        if ($this->db->inTransaction()) {

            $this->db->rollBack();
        }
    }


    /**
     * =====================================================
     * OBTENER ÚLTIMO ID INSERTADO
     * =====================================================
     */
    public function obtenerUltimoId()
    {
        return (int) $this->db->lastInsertId();
    }


    /**
     * =====================================================
     * GUARDAR VINCULACIONES DE USUARIO
     * =====================================================
     */
    public function guardarVinculaciones(
        $usuarioId,
        $areas = []
    ) {
        $usuarioId = (int) $usuarioId;


        /*
         * Normalizar áreas.
         */
        $areasLimpias = [];


        if (is_array($areas)) {

            foreach ($areas as $areaId) {

                $areaId = (int) $areaId;


                if ($areaId > 0) {

                    $areasLimpias[$areaId] = $areaId;
                }
            }
        }


        /*
         * Eliminar vinculaciones actuales.
         */
        $sqlEliminar = "
            DELETE FROM vinculaciones
            WHERE usuarioId = :usuarioId
        ";


        $stmtEliminar =
            $this->db->prepare(
                $sqlEliminar
            );


        $stmtEliminar->bindValue(
            ':usuarioId',
            $usuarioId,
            PDO::PARAM_INT
        );


        $stmtEliminar->execute();


        /*
         * No hay áreas.
         */
        if (empty($areasLimpias)) {

            return true;
        }


        /*
         * Insertar vinculaciones.
         */
        $sqlInsertar = "
            INSERT INTO vinculaciones (
                usuarioId,
                areaId
            )
            VALUES (
                :usuarioId,
                :areaId
            )
        ";


        $stmtInsertar =
            $this->db->prepare(
                $sqlInsertar
            );


        foreach ($areasLimpias as $areaId) {

            $stmtInsertar->bindValue(
                ':usuarioId',
                $usuarioId,
                PDO::PARAM_INT
            );


            $stmtInsertar->bindValue(
                ':areaId',
                $areaId,
                PDO::PARAM_INT
            );


            $stmtInsertar->execute();
        }


        return true;
    }
}