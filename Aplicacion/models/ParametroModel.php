<?php

require_once __DIR__ . '/../config/Database.php';

class ParametroModel
{
    private PDO $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->conectar();
    }


    /*
     * =========================================================
     * LISTAR PARÁMETROS
     * =========================================================
     */

    public function listar(
        string $buscar = '',
        int $limite = 20,
        int $offset = 0,
        ?int $procedimientoId = null
    ): array {

        $sql = "
            SELECT
                p.id_parametro,
                p.nombre,
                p.metodo,
                p.unidad,
                p.valor_referencia,
                p.procedimientoId,
                p.estado,
                p.tipo_parametroId,
                p.codigo_maquina,

                pr.id_procedimiento,
                pr.estado AS procedimiento_estado,
                pr.cupsId,
                pr.servicioId,
                pr.areaId,
                pr.tecnica,

                c.id_cups,
                c.codigo AS cups_codigo,
                c.nombre AS cups_nombre,

                a.nombre AS area_nombre,

                tp.nombre AS tipo_parametro_nombre

            FROM parametros p

            INNER JOIN procedimientos pr
                ON pr.id_procedimiento = p.procedimientoId

            LEFT JOIN cups c
                ON c.id_cups = pr.cupsId

            LEFT JOIN areas a
                ON a.id_area = pr.areaId

            LEFT JOIN tipo_parametros tp
                ON tp.id_tipo_parametro = p.tipo_parametroId

            WHERE 1 = 1
        ";

        $parametros = [];


        /*
         * ---------------------------------------------------------
         * BUSCADOR
         * ---------------------------------------------------------
         */

        if ($buscar !== '') {

            $sql .= "
                AND (
                    p.nombre LIKE :buscar_nombre
                    OR p.metodo LIKE :buscar_metodo
                    OR p.unidad LIKE :buscar_unidad
                    OR p.valor_referencia LIKE :buscar_referencia
                    OR p.codigo_maquina LIKE :buscar_maquina
                    OR c.codigo LIKE :buscar_cups_codigo
                    OR c.nombre LIKE :buscar_cups_nombre
                    OR a.nombre LIKE :buscar_area
                    OR tp.nombre LIKE :buscar_tipo
                )
            ";

            $valorBuscar =
                '%' . $buscar . '%';

            $parametros[':buscar_nombre'] =
                $valorBuscar;

            $parametros[':buscar_metodo'] =
                $valorBuscar;

            $parametros[':buscar_unidad'] =
                $valorBuscar;

            $parametros[':buscar_referencia'] =
                $valorBuscar;

            $parametros[':buscar_maquina'] =
                $valorBuscar;

            $parametros[':buscar_cups_codigo'] =
                $valorBuscar;

            $parametros[':buscar_cups_nombre'] =
                $valorBuscar;

            $parametros[':buscar_area'] =
                $valorBuscar;

            $parametros[':buscar_tipo'] =
                $valorBuscar;
        }


        /*
         * ---------------------------------------------------------
         * FILTRO POR PROCEDIMIENTO
         * ---------------------------------------------------------
         */

        if (
            $procedimientoId !== null &&
            $procedimientoId > 0
        ) {

            $sql .= "
                AND p.procedimientoId = :procedimientoId
            ";

            $parametros[':procedimientoId'] =
                $procedimientoId;
        }


        /*
         * ---------------------------------------------------------
         * ORDEN Y PAGINACIÓN
         * ---------------------------------------------------------
         */

        $sql .= "
            ORDER BY
                p.id_parametro DESC

            LIMIT :limite

            OFFSET :offset
        ";


        $stmt =
            $this->db->prepare($sql);


        foreach (
            $parametros as $nombre => $valor
        ) {

            if ($nombre === ':procedimientoId') {

                $stmt->bindValue(
                    $nombre,
                    $valor,
                    PDO::PARAM_INT
                );

            } else {

                $stmt->bindValue(
                    $nombre,
                    $valor,
                    PDO::PARAM_STR
                );
            }
        }


        $stmt->bindValue(
            ':limite',
            max(1, $limite),
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':offset',
            max(0, $offset),
            PDO::PARAM_INT
        );


        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /*
     * =========================================================
     * CONTAR PARÁMETROS
     * =========================================================
     */

    public function contar(
        string $buscar = '',
        ?int $procedimientoId = null
    ): int {

        $sql = "
            SELECT
                COUNT(*) AS total

            FROM parametros p

            INNER JOIN procedimientos pr
                ON pr.id_procedimiento = p.procedimientoId

            LEFT JOIN cups c
                ON c.id_cups = pr.cupsId

            LEFT JOIN areas a
                ON a.id_area = pr.areaId

            LEFT JOIN tipo_parametros tp
                ON tp.id_tipo_parametro = p.tipo_parametroId

            WHERE 1 = 1
        ";

        $parametros = [];


        /*
         * ---------------------------------------------------------
         * BUSCADOR
         * ---------------------------------------------------------
         */

        if ($buscar !== '') {

            $sql .= "
                AND (
                    p.nombre LIKE :contar_nombre
                    OR p.metodo LIKE :contar_metodo
                    OR p.unidad LIKE :contar_unidad
                    OR p.valor_referencia LIKE :contar_referencia
                    OR p.codigo_maquina LIKE :contar_maquina
                    OR c.codigo LIKE :contar_cups_codigo
                    OR c.nombre LIKE :contar_cups_nombre
                    OR a.nombre LIKE :contar_area
                    OR tp.nombre LIKE :contar_tipo
                )
            ";

            $valorBuscar =
                '%' . $buscar . '%';

            $parametros[':contar_nombre'] =
                $valorBuscar;

            $parametros[':contar_metodo'] =
                $valorBuscar;

            $parametros[':contar_unidad'] =
                $valorBuscar;

            $parametros[':contar_referencia'] =
                $valorBuscar;

            $parametros[':contar_maquina'] =
                $valorBuscar;

            $parametros[':contar_cups_codigo'] =
                $valorBuscar;

            $parametros[':contar_cups_nombre'] =
                $valorBuscar;

            $parametros[':contar_area'] =
                $valorBuscar;

            $parametros[':contar_tipo'] =
                $valorBuscar;
        }


        /*
         * ---------------------------------------------------------
         * FILTRO POR PROCEDIMIENTO
         * ---------------------------------------------------------
         */

        if (
            $procedimientoId !== null &&
            $procedimientoId > 0
        ) {

            $sql .= "
                AND p.procedimientoId = :contar_procedimientoId
            ";

            $parametros[':contar_procedimientoId'] =
                $procedimientoId;
        }


        $stmt =
            $this->db->prepare($sql);


        foreach (
            $parametros as $nombre => $valor
        ) {

            if (
                $nombre === ':contar_procedimientoId'
            ) {

                $stmt->bindValue(
                    $nombre,
                    $valor,
                    PDO::PARAM_INT
                );

            } else {

                $stmt->bindValue(
                    $nombre,
                    $valor,
                    PDO::PARAM_STR
                );
            }
        }


        $stmt->execute();

        return (int)$stmt->fetchColumn();
    }


    /*
     * =========================================================
     * OBTENER PARÁMETRO
     * =========================================================
     */

    public function obtener(int $id): ?array
    {
        $sql = "
            SELECT
                p.id_parametro,
                p.nombre,
                p.metodo,
                p.unidad,
                p.valor_referencia,
                p.procedimientoId,
                p.estado,
                p.tipo_parametroId,
                p.codigo_maquina,

                pr.id_procedimiento,
                pr.estado AS procedimiento_estado,
                pr.cupsId,
                pr.servicioId,
                pr.areaId,
                pr.tecnica,

                c.id_cups,
                c.codigo AS cups_codigo,
                c.nombre AS cups_nombre,

                a.nombre AS area_nombre,

                tp.nombre AS tipo_parametro_nombre

            FROM parametros p

            INNER JOIN procedimientos pr
                ON pr.id_procedimiento = p.procedimientoId

            LEFT JOIN cups c
                ON c.id_cups = pr.cupsId

            LEFT JOIN areas a
                ON a.id_area = pr.areaId

            LEFT JOIN tipo_parametros tp
                ON tp.id_tipo_parametro = p.tipo_parametroId

            WHERE p.id_parametro = :id

            LIMIT 1
        ";

        $stmt =
            $this->db->prepare($sql);

        $stmt->bindValue(
            ':id',
            $id,
            PDO::PARAM_INT
        );

        $stmt->execute();

        $resultado =
            $stmt->fetch(PDO::FETCH_ASSOC);

        return $resultado ?: null;
    }


    /*
     * =========================================================
     * COMPATIBILIDAD
     * =========================================================
     */

    public function obtenerPorId(int $id): ?array
    {
        return $this->obtener($id);
    }


    /*
     * =========================================================
     * OBTENER RESPUESTAS DE UN PARÁMETRO
     * =========================================================
     *
     * Devuelve las opciones configuradas en tipo_resultados.
     *
     * =========================================================
     */

    public function obtenerRespuestas(int $parametroId): array
    {
        $sql = "
            SELECT
                id_tipo_resultado,
                nombre,
                parametroId

            FROM tipo_resultados

            WHERE parametroId = :parametroId

            ORDER BY
                id_tipo_resultado ASC
        ";

        $stmt =
            $this->db->prepare($sql);

        $stmt->bindValue(
            ':parametroId',
            $parametroId,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /*
     * =========================================================
     * OBTENER PROCEDIMIENTO POR CUPS
     * =========================================================
     */

    public function obtenerProcedimientoPorCups(
        int $cupsId
    ): ?array {

        $sql = "
            SELECT
                pr.id_procedimiento,
                pr.estado AS procedimiento_estado,
                pr.cupsId,
                pr.servicioId,
                pr.finalidadId,
                pr.areaId,
                pr.resultado_laboratorio,
                pr.tecnica,
                pr.precio,

                c.id_cups,
                c.codigo AS cups_codigo,
                c.nombre AS cups_nombre,

                a.nombre AS area_nombre

            FROM procedimientos pr

            INNER JOIN cups c
                ON c.id_cups = pr.cupsId

            LEFT JOIN areas a
                ON a.id_area = pr.areaId

            WHERE pr.cupsId = :cupsId

            ORDER BY
                CASE
                    WHEN pr.estado = 'Activo'
                    THEN 0
                    ELSE 1
                END,

                pr.id_procedimiento DESC

            LIMIT 1
        ";


        $stmt =
            $this->db->prepare($sql);

        $stmt->bindValue(
            ':cupsId',
            $cupsId,
            PDO::PARAM_INT
        );

        $stmt->execute();

        $resultado =
            $stmt->fetch(PDO::FETCH_ASSOC);

        return $resultado ?: null;
    }


    /*
     * =========================================================
     * OBTENER PROCEDIMIENTO
     * =========================================================
     */

    public function obtenerProcedimiento(
        int $procedimientoId
    ): ?array {

        $sql = "
            SELECT
                pr.id_procedimiento,
                pr.estado AS procedimiento_estado,
                pr.cupsId,
                pr.servicioId,
                pr.finalidadId,
                pr.areaId,
                pr.resultado_laboratorio,
                pr.tecnica,
                pr.precio,

                c.id_cups,
                c.codigo AS cups_codigo,
                c.nombre AS cups_nombre,

                a.nombre AS area_nombre

            FROM procedimientos pr

            LEFT JOIN cups c
                ON c.id_cups = pr.cupsId

            LEFT JOIN areas a
                ON a.id_area = pr.areaId

            WHERE pr.id_procedimiento = :id

            LIMIT 1
        ";


        $stmt =
            $this->db->prepare($sql);

        $stmt->bindValue(
            ':id',
            $procedimientoId,
            PDO::PARAM_INT
        );

        $stmt->execute();

        $resultado =
            $stmt->fetch(PDO::FETCH_ASSOC);

        return $resultado ?: null;
    }


    /*
     * =========================================================
     * LISTAR PARÁMETROS DE UN PROCEDIMIENTO
     * =========================================================
     */

    public function listarPorProcedimiento(
        int $procedimientoId
    ): array {

        $sql = "
            SELECT
                p.id_parametro,
                p.nombre,
                p.metodo,
                p.unidad,
                p.valor_referencia,
                p.procedimientoId,
                p.estado,
                p.tipo_parametroId,
                p.codigo_maquina,

                tp.nombre AS tipo_parametro_nombre

            FROM parametros p

            LEFT JOIN tipo_parametros tp
                ON tp.id_tipo_parametro =
                   p.tipo_parametroId

            WHERE p.procedimientoId =
                  :procedimientoId

            ORDER BY
                p.id_parametro ASC
        ";


        $stmt =
            $this->db->prepare($sql);

        $stmt->bindValue(
            ':procedimientoId',
            $procedimientoId,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /*
     * =========================================================
     * CONTAR PARÁMETROS DE UN PROCEDIMIENTO
     * =========================================================
     */

    public function contarPorProcedimiento(
        int $procedimientoId
    ): int {

        $sql = "
            SELECT
                COUNT(*) AS total

            FROM parametros

            WHERE procedimientoId =
                  :procedimientoId
        ";


        $stmt =
            $this->db->prepare($sql);

        $stmt->bindValue(
            ':procedimientoId',
            $procedimientoId,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return (int)$stmt->fetchColumn();
    }


    /*
     * =========================================================
     * CREAR PARÁMETRO
     * =========================================================
     */

    public function crear(array $datos): bool
    {
        try {

            $this->db->beginTransaction();


            $sql = "
                INSERT INTO parametros (
                    nombre,
                    metodo,
                    unidad,
                    valor_referencia,
                    procedimientoId,
                    estado,
                    tipo_parametroId,
                    codigo_maquina
                )
                VALUES (
                    :nombre,
                    :metodo,
                    :unidad,
                    :valor_referencia,
                    :procedimientoId,
                    :estado,
                    :tipo_parametroId,
                    :codigo_maquina
                )
            ";


            $stmt =
                $this->db->prepare($sql);


            $stmt->bindValue(
                ':nombre',
                trim($datos['nombre'] ?? ''),
                PDO::PARAM_STR
            );


            $stmt->bindValue(
                ':metodo',
                trim($datos['metodo'] ?? ''),
                PDO::PARAM_STR
            );


            $stmt->bindValue(
                ':unidad',
                trim($datos['unidad'] ?? ''),
                PDO::PARAM_STR
            );


            $stmt->bindValue(
                ':valor_referencia',
                trim($datos['valor_referencia'] ?? ''),
                PDO::PARAM_STR
            );


            $stmt->bindValue(
                ':procedimientoId',
                (int)($datos['procedimientoId'] ?? 0),
                PDO::PARAM_INT
            );


            $stmt->bindValue(
                ':estado',
                $datos['estado'] ?? 'Activo',
                PDO::PARAM_STR
            );


            /*
             * GRUPO / TIPO DE PARÁMETRO OPCIONAL
             */

            if (
                !isset($datos['tipo_parametroId']) ||
                $datos['tipo_parametroId'] === null ||
                $datos['tipo_parametroId'] === ''
            ) {

                $stmt->bindValue(
                    ':tipo_parametroId',
                    null,
                    PDO::PARAM_NULL
                );

            } else {

                $stmt->bindValue(
                    ':tipo_parametroId',
                    (int)$datos['tipo_parametroId'],
                    PDO::PARAM_INT
                );
            }


            $stmt->bindValue(
                ':codigo_maquina',
                trim($datos['codigo_maquina'] ?? ''),
                PDO::PARAM_STR
            );


            $stmt->execute();


            /*
             * OBTENER ID
             */

            $parametroId =
                (int)$this->db->lastInsertId();


            if ($parametroId <= 0) {

                throw new RuntimeException(
                    'No fue posible obtener el ID del parámetro creado.'
                );
            }


            /*
             * GUARDAR OPCIONES
             */

            $tipoRespuesta =
                trim(
                    $datos['tipo_respuesta']
                    ?? 'texto'
                );


            $opciones =
                $datos['opciones']
                ?? [];


            if (
                $tipoRespuesta === 'opciones' &&
                is_array($opciones)
            ) {

                $this->insertarOpciones(
                    $parametroId,
                    $opciones
                );
            }


            $this->db->commit();

            return true;

        } catch (
            Throwable $e
        ) {

            if (
                $this->db->inTransaction()
            ) {

                $this->db->rollBack();
            }

            return false;
        }
    }


    /*
     * =========================================================
     * ACTUALIZAR PARÁMETRO
     * =========================================================
     *
     * También permite actualizar el tipo de respuesta.
     *
     * texto:
     *     elimina las opciones existentes.
     *
     * opciones:
     *     reemplaza las opciones existentes.
     *
     * Los registros de resultados NO se modifican.
     *
     * =========================================================
     */

    public function actualizar(
        int $id,
        array $datos
    ): bool {

        try {

            $this->db->beginTransaction();


            /*
             * -------------------------------------------------
             * ACTUALIZAR DATOS DEL PARÁMETRO
             * -------------------------------------------------
             */

            $sql = "
                UPDATE parametros
                SET
                    nombre = :nombre,
                    metodo = :metodo,
                    unidad = :unidad,
                    valor_referencia = :valor_referencia,
                    procedimientoId = :procedimientoId,
                    estado = :estado,
                    tipo_parametroId = :tipo_parametroId,
                    codigo_maquina = :codigo_maquina

                WHERE id_parametro = :id
            ";


            $stmt =
                $this->db->prepare($sql);


            $stmt->bindValue(
                ':nombre',
                trim($datos['nombre'] ?? ''),
                PDO::PARAM_STR
            );


            $stmt->bindValue(
                ':metodo',
                trim($datos['metodo'] ?? ''),
                PDO::PARAM_STR
            );


            $stmt->bindValue(
                ':unidad',
                trim($datos['unidad'] ?? ''),
                PDO::PARAM_STR
            );


            $stmt->bindValue(
                ':valor_referencia',
                trim($datos['valor_referencia'] ?? ''),
                PDO::PARAM_STR
            );


            $stmt->bindValue(
                ':procedimientoId',
                (int)($datos['procedimientoId'] ?? 0),
                PDO::PARAM_INT
            );


            $stmt->bindValue(
                ':estado',
                $datos['estado'] ?? 'Activo',
                PDO::PARAM_STR
            );


            /*
             * GRUPO OPCIONAL
             */

            if (
                !isset($datos['tipo_parametroId']) ||
                $datos['tipo_parametroId'] === null ||
                $datos['tipo_parametroId'] === ''
            ) {

                $stmt->bindValue(
                    ':tipo_parametroId',
                    null,
                    PDO::PARAM_NULL
                );

            } else {

                $stmt->bindValue(
                    ':tipo_parametroId',
                    (int)$datos['tipo_parametroId'],
                    PDO::PARAM_INT
                );
            }


            $stmt->bindValue(
                ':codigo_maquina',
                trim($datos['codigo_maquina'] ?? ''),
                PDO::PARAM_STR
            );


            $stmt->bindValue(
                ':id',
                $id,
                PDO::PARAM_INT
            );


            $stmt->execute();


            /*
             * -------------------------------------------------
             * ACTUALIZAR TIPO DE RESPUESTA
             * -------------------------------------------------
             *
             * Solo se procesa si viene la información.
             * Esto mantiene compatibilidad con formularios
             * antiguos que no envíen tipo_respuesta.
             *
             * -------------------------------------------------
             */

            if (
                array_key_exists(
                    'tipo_respuesta',
                    $datos
                )
            ) {

                $tipoRespuesta =
                    trim(
                        $datos['tipo_respuesta']
                        ?? 'texto'
                    );


                /*
                 * Eliminar opciones actuales.
                 */

                $sqlEliminar = "
                    DELETE FROM tipo_resultados
                    WHERE parametroId = :parametroId
                ";


                $stmtEliminar =
                    $this->db->prepare(
                        $sqlEliminar
                    );


                $stmtEliminar->bindValue(
                    ':parametroId',
                    $id,
                    PDO::PARAM_INT
                );


                $stmtEliminar->execute();


                /*
                 * Si es selección de opciones,
                 * insertar las nuevas.
                 */

                if (
                    $tipoRespuesta === 'opciones'
                ) {

                    $opciones =
                        $datos['opciones']
                        ?? [];


                    if (
                        !is_array($opciones)
                    ) {

                        $opciones = [];
                    }


                    $this->insertarOpciones(
                        $id,
                        $opciones
                    );
                }
            }


            $this->db->commit();

            return true;

        } catch (
            Throwable $e
        ) {

            if (
                $this->db->inTransaction()
            ) {

                $this->db->rollBack();
            }

            return false;
        }
    }


    /*
     * =========================================================
     * INSERTAR OPCIONES
     * =========================================================
     */

    private function insertarOpciones(
        int $parametroId,
        array $opciones
    ): void {

        $sql = "
            INSERT INTO tipo_resultados (
                nombre,
                parametroId
            )
            VALUES (
                :nombre,
                :parametroId
            )
        ";


        $stmt =
            $this->db->prepare(
                $sql
            );


        $opcionesRegistradas = [];


        foreach (
            $opciones as $opcion
        ) {

            $opcion =
                trim(
                    (string)$opcion
                );


            if (
                $opcion === ''
            ) {

                continue;
            }


            /*
             * Evitar duplicados sin importar
             * mayúsculas/minúsculas.
             */

            $clave =
                mb_strtolower(
                    $opcion,
                    'UTF-8'
                );


            if (
                isset(
                    $opcionesRegistradas[$clave]
                )
            ) {

                continue;
            }


            $opcionesRegistradas[$clave] =
                true;


            $stmt->bindValue(
                ':nombre',
                $opcion,
                PDO::PARAM_STR
            );


            $stmt->bindValue(
                ':parametroId',
                $parametroId,
                PDO::PARAM_INT
            );


            $stmt->execute();
        }
    }


    /*
     * =========================================================
     * CAMBIAR ESTADO
     * =========================================================
     */

    public function cambiarEstado(int $id): bool
    {
        $sql = "
            UPDATE parametros

            SET estado =
                CASE
                    WHEN estado = 'Activo'
                    THEN 'Inactivo'

                    ELSE 'Activo'
                END

            WHERE id_parametro = :id
        ";


        $stmt =
            $this->db->prepare($sql);


        $stmt->bindValue(
            ':id',
            $id,
            PDO::PARAM_INT
        );


        return $stmt->execute();
    }


    /*
     * =========================================================
     * LISTAR TIPOS DE PARÁMETRO
     * =========================================================
     */

    public function listarTiposParametro(): array
    {
        $sql = "
            SELECT
                id_tipo_parametro,
                nombre

            FROM tipo_parametros

            ORDER BY nombre ASC
        ";


        $stmt =
            $this->db->prepare($sql);


        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /*
     * =========================================================
     * LISTAR PROCEDIMIENTOS
     * =========================================================
     */

    public function listarProcedimientos(): array
    {
        $sql = "
            SELECT
                pr.id_procedimiento,
                pr.estado AS procedimiento_estado,
                pr.cupsId,

                c.codigo AS cups_codigo,
                c.nombre AS cups_nombre,

                a.nombre AS area_nombre

            FROM procedimientos pr

            LEFT JOIN cups c
                ON c.id_cups = pr.cupsId

            LEFT JOIN areas a
                ON a.id_area = pr.areaId

            ORDER BY
                c.codigo ASC,
                c.nombre ASC
        ";


        $stmt =
            $this->db->prepare($sql);


        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>