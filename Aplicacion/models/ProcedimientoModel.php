<?php

require_once __DIR__ . '/../config/Database.php';

class ProcedimientoModel
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->conectar();
    }

    /**
     * ============================================================
     * SERVICIOS
     * ============================================================
     */

    public function listarServicios()
    {
        $sql = "
            SELECT
                id_servicio,
                nombre,
                estado,
                grupo_servicio,
                modalidad_atencion,
                prestadorId,
                tipo_servicioId
            FROM servicios
            ORDER BY nombre ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerServicio($idServicio)
    {
        $sql = "
            SELECT
                id_servicio,
                nombre,
                estado,
                grupo_servicio,
                modalidad_atencion,
                prestadorId,
                tipo_servicioId
            FROM servicios
            WHERE id_servicio = :id_servicio
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':id_servicio',
            (int)$idServicio,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * ============================================================
     * CUPS
     * ============================================================
     */

    public function listarCups()
    {
        $sql = "
            SELECT
                id_cups,
                codigo,
                nombre,
                descripcion
            FROM cups
            ORDER BY codigo ASC, nombre ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * ============================================================
     * FINALIDADES
     * ============================================================
     */

    public function listarFinalidades()
    {
        $sql = "
            SELECT
                id_finalidad,
                codigo,
                nombre,
                estado
            FROM finalidad
            WHERE estado = 'Activo'
            ORDER BY codigo ASC, nombre ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * ============================================================
     * ÁREAS
     * ============================================================
     *
     * La tabla areas NO tiene columna estado.
     */

    public function listarAreas()
    {
        $sql = "
            SELECT
                id_area,
                nombre,
                prestadorId
            FROM areas
            ORDER BY nombre ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * ============================================================
     * CONTAR PROCEDIMIENTOS
     * ============================================================
     */

    public function contarProcedimientos(
        $servicioId = 0,
        $busqueda = ''
    ) {
        $sql = "
            SELECT
                COUNT(*) AS total

            FROM procedimientos p

            LEFT JOIN cups cu
                ON cu.id_cups = p.cupsId

            LEFT JOIN finalidad f
                ON f.id_finalidad = p.finalidadId

            LEFT JOIN servicios s
                ON s.id_servicio = p.servicioId

            LEFT JOIN areas a
                ON a.id_area = p.areaId

            WHERE 1 = 1
        ";

        $params = [];

        /**
         * --------------------------------------------------------
         * FILTRO POR SERVICIO
         * --------------------------------------------------------
         */

        if ((int)$servicioId > 0) {

            $sql .= "
                AND p.servicioId = :servicioId
            ";

            $params[':servicioId'] = (int)$servicioId;
        }

        /**
         * --------------------------------------------------------
         * BUSCADOR
         * --------------------------------------------------------
         *
         * Busca por:
         *
         * - Código CUPS
         * - Nombre CUPS
         * - Descripción CUPS
         * - Código finalidad
         * - Nombre finalidad
         * - Técnica
         * - Nombre del área
         */

        if (trim($busqueda) !== '') {

            $textoBusqueda =
                '%' . trim($busqueda) . '%';

            $sql .= "
                AND (
                    cu.codigo LIKE :busqueda_cups_codigo
                    OR cu.nombre LIKE :busqueda_cups_nombre
                    OR cu.descripcion LIKE :busqueda_cups_descripcion
                    OR f.codigo LIKE :busqueda_finalidad_codigo
                    OR f.nombre LIKE :busqueda_finalidad_nombre
                    OR p.tecnica LIKE :busqueda_tecnica
                    OR a.nombre LIKE :busqueda_area
                )
            ";

            $params[':busqueda_cups_codigo'] =
                $textoBusqueda;

            $params[':busqueda_cups_nombre'] =
                $textoBusqueda;

            $params[':busqueda_cups_descripcion'] =
                $textoBusqueda;

            $params[':busqueda_finalidad_codigo'] =
                $textoBusqueda;

            $params[':busqueda_finalidad_nombre'] =
                $textoBusqueda;

            $params[':busqueda_tecnica'] =
                $textoBusqueda;

            $params[':busqueda_area'] =
                $textoBusqueda;
        }

        $stmt = $this->db->prepare($sql);

        foreach ($params as $parametro => $valor) {

            if ($parametro === ':servicioId') {

                $stmt->bindValue(
                    $parametro,
                    $valor,
                    PDO::PARAM_INT
                );

            } else {

                $stmt->bindValue(
                    $parametro,
                    $valor,
                    PDO::PARAM_STR
                );
            }
        }

        $stmt->execute();

        $resultado =
            $stmt->fetch(PDO::FETCH_ASSOC);

        return (int)(
            $resultado['total'] ?? 0
        );
    }

    /**
     * ============================================================
     * LISTAR PROCEDIMIENTOS
     * ============================================================
     */

    public function listarProcedimientos(
        $servicioId = 0,
        $busqueda = '',
        $limite = 10,
        $offset = 0
    ) {
        $sql = "
            SELECT
                p.id_procedimiento,
                p.estado,
                p.resultado_laboratorio,
                p.tecnica,
                p.servicioId,
                p.finalidadId,
                p.cupsId,
                p.areaId,
                p.precio,

                s.nombre AS servicio_nombre,

                cu.codigo AS cups_codigo,
                cu.nombre AS cups_nombre,
                cu.descripcion AS cups_descripcion,

                f.codigo AS finalidad_codigo,
                f.nombre AS finalidad_nombre,

                a.nombre AS area_nombre

            FROM procedimientos p

            LEFT JOIN servicios s
                ON s.id_servicio = p.servicioId

            LEFT JOIN cups cu
                ON cu.id_cups = p.cupsId

            LEFT JOIN finalidad f
                ON f.id_finalidad = p.finalidadId

            LEFT JOIN areas a
                ON a.id_area = p.areaId

            WHERE 1 = 1
        ";

        $params = [];

        /**
         * --------------------------------------------------------
         * FILTRO POR SERVICIO
         * --------------------------------------------------------
         */

        if ((int)$servicioId > 0) {

            $sql .= "
                AND p.servicioId = :servicioId
            ";

            $params[':servicioId'] =
                (int)$servicioId;
        }

        /**
         * --------------------------------------------------------
         * BUSCADOR
         * --------------------------------------------------------
         *
         * Busca por:
         *
         * - Código CUPS
         * - Nombre CUPS
         * - Descripción CUPS
         * - Código finalidad
         * - Nombre finalidad
         * - Técnica
         * - Área
         */

        if (trim($busqueda) !== '') {

            $textoBusqueda =
                '%' . trim($busqueda) . '%';

            $sql .= "
                AND (
                    cu.codigo LIKE :busqueda_cups_codigo
                    OR cu.nombre LIKE :busqueda_cups_nombre
                    OR cu.descripcion LIKE :busqueda_cups_descripcion
                    OR f.codigo LIKE :busqueda_finalidad_codigo
                    OR f.nombre LIKE :busqueda_finalidad_nombre
                    OR p.tecnica LIKE :busqueda_tecnica
                    OR a.nombre LIKE :busqueda_area
                )
            ";

            $params[':busqueda_cups_codigo'] =
                $textoBusqueda;

            $params[':busqueda_cups_nombre'] =
                $textoBusqueda;

            $params[':busqueda_cups_descripcion'] =
                $textoBusqueda;

            $params[':busqueda_finalidad_codigo'] =
                $textoBusqueda;

            $params[':busqueda_finalidad_nombre'] =
                $textoBusqueda;

            $params[':busqueda_tecnica'] =
                $textoBusqueda;

            $params[':busqueda_area'] =
                $textoBusqueda;
        }

        /**
         * --------------------------------------------------------
         * ORDEN Y PAGINACIÓN
         * --------------------------------------------------------
         */

        $sql .= "
            ORDER BY
                cu.codigo ASC,
                cu.nombre ASC,
                p.id_procedimiento ASC

            LIMIT :limite
            OFFSET :offset
        ";

        $stmt = $this->db->prepare($sql);

        foreach ($params as $parametro => $valor) {

            if ($parametro === ':servicioId') {

                $stmt->bindValue(
                    $parametro,
                    $valor,
                    PDO::PARAM_INT
                );

            } else {

                $stmt->bindValue(
                    $parametro,
                    $valor,
                    PDO::PARAM_STR
                );
            }
        }

        $stmt->bindValue(
            ':limite',
            max(1, (int)$limite),
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':offset',
            max(0, (int)$offset),
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * ============================================================
     * OBTENER PROCEDIMIENTO POR ID
     * ============================================================
     */

    public function obtenerPorId($idProcedimiento)
    {
        $sql = "
            SELECT
                p.id_procedimiento,
                p.estado,
                p.resultado_laboratorio,
                p.tecnica,
                p.servicioId,
                p.finalidadId,
                p.cupsId,
                p.areaId,
                p.precio
            FROM procedimientos p
            WHERE p.id_procedimiento = :id_procedimiento
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':id_procedimiento',
            (int)$idProcedimiento,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * ============================================================
     * VALIDAR DUPLICADO
     * ============================================================
     */

    public function existeProcedimiento(
        $servicioId,
        $cupsId,
        $idExcluir = 0
    ) {
        $sql = "
            SELECT
                id_procedimiento
            FROM procedimientos
            WHERE servicioId = :servicioId
            AND cupsId = :cupsId
        ";

        $params = [
            ':servicioId' => (int)$servicioId,
            ':cupsId'     => (int)$cupsId
        ];

        if ((int)$idExcluir > 0) {

            $sql .= "
                AND id_procedimiento <> :idExcluir
            ";

            $params[':idExcluir'] =
                (int)$idExcluir;
        }

        $sql .= "
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':servicioId',
            $params[':servicioId'],
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':cupsId',
            $params[':cupsId'],
            PDO::PARAM_INT
        );

        if (isset($params[':idExcluir'])) {

            $stmt->bindValue(
                ':idExcluir',
                $params[':idExcluir'],
                PDO::PARAM_INT
            );
        }

        $stmt->execute();

        return (bool)$stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * ============================================================
     * CREAR PROCEDIMIENTO
     * ============================================================
     */

    public function crear($datos)
    {
        $sql = "
            INSERT INTO procedimientos (
                estado,
                resultado_laboratorio,
                tecnica,
                servicioId,
                finalidadId,
                cupsId,
                areaId,
                precio
            )
            VALUES (
                :estado,
                :resultado_laboratorio,
                :tecnica,
                :servicioId,
                :finalidadId,
                :cupsId,
                :areaId,
                :precio
            )
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':estado',
            $datos['estado'],
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':resultado_laboratorio',
            $datos['resultado_laboratorio'],
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':tecnica',
            $datos['tecnica'] !== ''
                ? $datos['tecnica']
                : null,
            $datos['tecnica'] !== ''
                ? PDO::PARAM_STR
                : PDO::PARAM_NULL
        );

        $stmt->bindValue(
            ':servicioId',
            (int)$datos['servicioId'],
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':finalidadId',
            (int)$datos['finalidadId'],
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':cupsId',
            (int)$datos['cupsId'],
            PDO::PARAM_INT
        );

        if (
            isset($datos['areaId']) &&
            (int)$datos['areaId'] > 0
        ) {

            $stmt->bindValue(
                ':areaId',
                (int)$datos['areaId'],
                PDO::PARAM_INT
            );

        } else {

            $stmt->bindValue(
                ':areaId',
                null,
                PDO::PARAM_NULL
            );
        }

        $stmt->bindValue(
            ':precio',
            (float)$datos['precio']
        );

        return $stmt->execute();
    }

    /**
     * ============================================================
     * ACTUALIZAR PROCEDIMIENTO
     * ============================================================
     */

    public function actualizar(
        $idProcedimiento,
        $datos
    ) {
        $sql = "
            UPDATE procedimientos
            SET
                estado = :estado,
                resultado_laboratorio = :resultado_laboratorio,
                tecnica = :tecnica,
                servicioId = :servicioId,
                finalidadId = :finalidadId,
                cupsId = :cupsId,
                areaId = :areaId,
                precio = :precio
            WHERE id_procedimiento = :id_procedimiento
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':estado',
            $datos['estado'],
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':resultado_laboratorio',
            $datos['resultado_laboratorio'],
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':tecnica',
            $datos['tecnica'] !== ''
                ? $datos['tecnica']
                : null,
            $datos['tecnica'] !== ''
                ? PDO::PARAM_STR
                : PDO::PARAM_NULL
        );

        $stmt->bindValue(
            ':servicioId',
            (int)$datos['servicioId'],
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':finalidadId',
            (int)$datos['finalidadId'],
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':cupsId',
            (int)$datos['cupsId'],
            PDO::PARAM_INT
        );

        if (
            isset($datos['areaId']) &&
            (int)$datos['areaId'] > 0
        ) {

            $stmt->bindValue(
                ':areaId',
                (int)$datos['areaId'],
                PDO::PARAM_INT
            );

        } else {

            $stmt->bindValue(
                ':areaId',
                null,
                PDO::PARAM_NULL
            );
        }

        $stmt->bindValue(
            ':precio',
            (float)$datos['precio']
        );

        $stmt->bindValue(
            ':id_procedimiento',
            (int)$idProcedimiento,
            PDO::PARAM_INT
        );

        return $stmt->execute();
    }

    /**
     * ============================================================
     * CAMBIAR ESTADO
     * ============================================================
     */

    public function cambiarEstado(
        $idProcedimiento,
        $estado
    ) {
        $sql = "
            UPDATE procedimientos
            SET estado = :estado
            WHERE id_procedimiento = :id_procedimiento
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':estado',
            $estado,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':id_procedimiento',
            (int)$idProcedimiento,
            PDO::PARAM_INT
        );

        return $stmt->execute();
    }
}