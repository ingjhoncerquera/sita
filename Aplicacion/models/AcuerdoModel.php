<?php

require_once __DIR__ . '/../config/Database.php';

class AcuerdoModel
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->conectar();
    }


    /**
     * Lista las vigencias disponibles según los contratos.
     */
    public function listarVigencias()
    {
        $sql = "
            SELECT DISTINCT
                YEAR(fecha_inicio) AS vigencia
            FROM contratos
            WHERE fecha_inicio IS NOT NULL
            ORDER BY vigencia DESC
        ";

        $resultado = $this->db->query($sql);

        return $resultado->fetchAll(PDO::FETCH_COLUMN);
    }


    /**
     * Cuenta los acuerdos según búsqueda y vigencia.
     */
    public function contar($buscar = '', $vigencia = null)
    {
        $sql = "
            SELECT COUNT(*)
            FROM acuerdos a

            INNER JOIN contratos c
                ON c.id_contrato = a.contratoId

            INNER JOIN empresas e
                ON e.id_empresa = c.empresaId

            INNER JOIN procedimientos p
                ON p.id_procedimiento = a.procedimientoId

            INNER JOIN cups cu
                ON cu.id_cups = p.cupsId

            WHERE 1 = 1
        ";

        if ($vigencia !== null) {

            $sql .= "
                AND YEAR(c.fecha_inicio) = :vigencia
            ";
        }

        if ($buscar !== '') {

            $sql .= "
                AND (
                    e.nombre LIKE :buscar1
                    OR e.nit LIKE :buscar2
                    OR c.nombre LIKE :buscar3
                    OR cu.codigo LIKE :buscar4
                    OR cu.nombre LIKE :buscar5
                    OR a.estado LIKE :buscar6
                )
            ";
        }

        $stmt = $this->db->prepare($sql);

        if ($vigencia !== null) {

            $stmt->bindValue(
                ':vigencia',
                (int)$vigencia,
                PDO::PARAM_INT
            );
        }

        if ($buscar !== '') {

            $valorBuscar =
                '%' . $buscar . '%';

            $stmt->bindValue(
                ':buscar1',
                $valorBuscar,
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':buscar2',
                $valorBuscar,
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':buscar3',
                $valorBuscar,
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':buscar4',
                $valorBuscar,
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':buscar5',
                $valorBuscar,
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':buscar6',
                $valorBuscar,
                PDO::PARAM_STR
            );
        }

        $stmt->execute();

        return (int)$stmt->fetchColumn();
    }


    /**
     * Lista los acuerdos con búsqueda,
     * vigencia y paginación.
     */
    public function listar(
        $buscar = '',
        $vigencia = null,
        $limite = 10,
        $offset = 0
    ) {
        $sql = "
            SELECT
                a.id_acuerdo,
                a.estado,
                a.precio,
                a.iva,
                a.procedimientoId,
                a.contratoId,

                c.nombre AS contrato,
                c.fecha_inicio,
                c.fecha_fin,

                e.id_empresa,
                e.nombre AS empresa,
                e.nit,

                p.id_procedimiento,
                p.estado AS procedimiento_estado,
                p.resultado_laboratorio,
                p.tecnica,

                cu.id_cups,
                cu.codigo AS cups_codigo,
                cu.nombre AS cups_nombre,
                cu.descripcion AS cups_descripcion

            FROM acuerdos a

            INNER JOIN contratos c
                ON c.id_contrato = a.contratoId

            INNER JOIN empresas e
                ON e.id_empresa = c.empresaId

            INNER JOIN procedimientos p
                ON p.id_procedimiento = a.procedimientoId

            INNER JOIN cups cu
                ON cu.id_cups = p.cupsId

            WHERE 1 = 1
        ";

        if ($vigencia !== null) {

            $sql .= "
                AND YEAR(c.fecha_inicio) = :vigencia
            ";
        }

        if ($buscar !== '') {

            $sql .= "
                AND (
                    e.nombre LIKE :buscar1
                    OR e.nit LIKE :buscar2
                    OR c.nombre LIKE :buscar3
                    OR cu.codigo LIKE :buscar4
                    OR cu.nombre LIKE :buscar5
                    OR a.estado LIKE :buscar6
                )
            ";
        }

        $sql .= "
            ORDER BY
                e.nombre ASC,
                c.fecha_inicio DESC,
                cu.codigo ASC

            LIMIT :limite
            OFFSET :offset
        ";

        $stmt =
            $this->db->prepare($sql);

        if ($vigencia !== null) {

            $stmt->bindValue(
                ':vigencia',
                (int)$vigencia,
                PDO::PARAM_INT
            );
        }

        if ($buscar !== '') {

            $valorBuscar =
                '%' . $buscar . '%';

            $stmt->bindValue(
                ':buscar1',
                $valorBuscar,
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':buscar2',
                $valorBuscar,
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':buscar3',
                $valorBuscar,
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':buscar4',
                $valorBuscar,
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':buscar5',
                $valorBuscar,
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':buscar6',
                $valorBuscar,
                PDO::PARAM_STR
            );
        }

        $stmt->bindValue(
            ':limite',
            (int)$limite,
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':offset',
            (int)$offset,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }


    /**
     * Obtiene un acuerdo por su ID.
     */
    public function obtener($id)
    {
        $sql = "
            SELECT
                a.id_acuerdo,
                a.estado,
                a.precio,
                a.iva,
                a.procedimientoId,
                a.contratoId,

                c.nombre AS contrato,
                c.fecha_inicio,
                c.fecha_fin,

                e.id_empresa,
                e.nombre AS empresa,
                e.nit,

                p.id_procedimiento,
                p.estado AS procedimiento_estado,
                p.resultado_laboratorio,
                p.tecnica,

                cu.id_cups,
                cu.codigo AS cups_codigo,
                cu.nombre AS cups_nombre,
                cu.descripcion AS cups_descripcion

            FROM acuerdos a

            INNER JOIN contratos c
                ON c.id_contrato = a.contratoId

            INNER JOIN empresas e
                ON e.id_empresa = c.empresaId

            INNER JOIN procedimientos p
                ON p.id_procedimiento = a.procedimientoId

            INNER JOIN cups cu
                ON cu.id_cups = p.cupsId

            WHERE a.id_acuerdo = :id

            LIMIT 1
        ";

        $stmt =
            $this->db->prepare($sql);

        $stmt->execute([
            ':id' => (int)$id
        ]);

        return $stmt->fetch(
            PDO::FETCH_ASSOC
        );
    }


    /**
     * Lista los contratos disponibles.
     *
     * Si se recibe una vigencia, solamente muestra
     * los contratos correspondientes a dicha vigencia.
     */
    public function listarContratos($vigencia = null)
    {
        $sql = "
            SELECT
                c.id_contrato,
                c.nombre,
                c.fecha_inicio,
                c.fecha_fin,
                c.estado,
                c.empresaId,

                e.nombre AS empresa,
                e.nit

            FROM contratos c

            INNER JOIN empresas e
                ON e.id_empresa = c.empresaId

            WHERE 1 = 1
        ";

        if ($vigencia !== null) {

            $sql .= "
                AND YEAR(c.fecha_inicio) = :vigencia
            ";
        }

        $sql .= "
            ORDER BY
                e.nombre ASC,
                c.fecha_inicio DESC,
                c.nombre ASC
        ";

        $stmt =
            $this->db->prepare($sql);

        if ($vigencia !== null) {

            $stmt->bindValue(
                ':vigencia',
                (int)$vigencia,
                PDO::PARAM_INT
            );
        }

        $stmt->execute();

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }


    /**
     * Lista los procedimientos activos.
     *
     * Este método se mantiene para que la vista
     * pueda disponer del catálogo inicial.
     */
    public function listarProcedimientos()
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
                p.precio,

                cu.codigo AS cups_codigo,
                cu.nombre AS cups_nombre,
                cu.descripcion AS cups_descripcion

            FROM procedimientos p

            INNER JOIN cups cu
                ON cu.id_cups = p.cupsId

            WHERE p.estado = 'Activo'

            ORDER BY
                cu.codigo ASC,
                cu.nombre ASC
        ";

        $resultado =
            $this->db->query($sql);

        return $resultado->fetchAll(
            PDO::FETCH_ASSOC
        );
    }


    /**
     * Lista únicamente los procedimientos activos
     * que todavía NO tienen acuerdo para el contrato.
     *
     * Esta es la consulta utilizada por
     * Nuevo acuerdo.
     */
    public function listarProcedimientosDisponibles(
        $contratoId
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

                cu.codigo AS cups_codigo,
                cu.nombre AS cups_nombre,
                cu.descripcion AS cups_descripcion

            FROM procedimientos p

            INNER JOIN cups cu
                ON cu.id_cups = p.cupsId

            LEFT JOIN acuerdos a
                ON a.procedimientoId =
                   p.id_procedimiento

                AND a.contratoId =
                   :contratoId

            WHERE p.estado = 'Activo'

            AND a.id_acuerdo IS NULL

            ORDER BY
                cu.codigo ASC,
                cu.nombre ASC
        ";

        $stmt =
            $this->db->prepare($sql);

        $stmt->bindValue(
            ':contratoId',
            (int)$contratoId,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }


    /**
     * Determina si un procedimiento existe
     * y está activo.
     */
    public function procedimientoEstaActivo(
        $procedimientoId
    ) {
        $sql = "
            SELECT id_procedimiento
            FROM procedimientos
            WHERE id_procedimiento = :id
            AND estado = 'Activo'
            LIMIT 1
        ";

        $stmt =
            $this->db->prepare($sql);

        $stmt->execute([
            ':id' =>
                (int)$procedimientoId
        ]);

        return (bool)$stmt->fetchColumn();
    }


    /**
     * Determina si ya existe un acuerdo
     * para la combinación:
     *
     * contratoId + procedimientoId
     */
    public function existeAcuerdo(
        $contratoId,
        $procedimientoId
    ) {
        $sql = "
            SELECT id_acuerdo
            FROM acuerdos
            WHERE contratoId = :contratoId
            AND procedimientoId = :procedimientoId
            LIMIT 1
        ";

        $stmt =
            $this->db->prepare($sql);

        $stmt->execute([
            ':contratoId' =>
                (int)$contratoId,

            ':procedimientoId' =>
                (int)$procedimientoId
        ]);

        return (bool)$stmt->fetchColumn();
    }


    /**
     * Determina si existe otro acuerdo con
     * la misma combinación:
     *
     * contratoId + procedimientoId
     *
     * excluyendo el acuerdo que se está editando.
     */
    public function existeAcuerdoExcepto(
        $contratoId,
        $procedimientoId,
        $idAcuerdo
    ) {
        $sql = "
            SELECT id_acuerdo
            FROM acuerdos

            WHERE contratoId =
                  :contratoId

            AND procedimientoId =
                :procedimientoId

            AND id_acuerdo <>
                :idAcuerdo

            LIMIT 1
        ";

        $stmt =
            $this->db->prepare($sql);

        $stmt->execute([
            ':contratoId' =>
                (int)$contratoId,

            ':procedimientoId' =>
                (int)$procedimientoId,

            ':idAcuerdo' =>
                (int)$idAcuerdo
        ]);

        return (bool)$stmt->fetchColumn();
    }


    /**
     * Crea un nuevo acuerdo.
     */
    public function crear($datos)
    {
        /*
         * Segunda protección contra duplicados.
         *
         * Aunque el Controller ya realiza esta
         * validación, el Model también la verifica.
         */
        if (
            $this->existeAcuerdo(
                $datos['contratoId'],
                $datos['procedimientoId']
            )
        ) {

            return false;
        }

        $sql = "
            INSERT INTO acuerdos
            (
                estado,
                precio,
                iva,
                procedimientoId,
                contratoId
            )

            VALUES
            (
                :estado,
                :precio,
                :iva,
                :procedimientoId,
                :contratoId
            )
        ";

        $stmt =
            $this->db->prepare($sql);

        return $stmt->execute([
            ':estado' =>
                $datos['estado'],

            ':precio' =>
                $datos['precio'],

            ':iva' =>
                $datos['iva'],

            ':procedimientoId' =>
                $datos['procedimientoId'],

            ':contratoId' =>
                $datos['contratoId']
        ]);
    }


    /**
     * Actualiza un acuerdo existente.
     */
    public function actualizar(
        $id,
        $datos
    ) {
        $sql = "
            UPDATE acuerdos

            SET
                estado = :estado,
                precio = :precio,
                iva = :iva,
                procedimientoId = :procedimientoId,
                contratoId = :contratoId

            WHERE id_acuerdo = :id
        ";

        $stmt =
            $this->db->prepare($sql);

        return $stmt->execute([
            ':estado' =>
                $datos['estado'],

            ':precio' =>
                $datos['precio'],

            ':iva' =>
                $datos['iva'],

            ':procedimientoId' =>
                $datos['procedimientoId'],

            ':contratoId' =>
                $datos['contratoId'],

            ':id' =>
                (int)$id
        ]);
    }


    /**
     * Elimina un acuerdo.
     */
    public function eliminar($id)
    {
        $sql = "
            DELETE FROM acuerdos
            WHERE id_acuerdo = :id
        ";

        $stmt =
            $this->db->prepare($sql);

        return $stmt->execute([
            ':id' =>
                (int)$id
        ]);
    }


    /**
     * Obtiene un contrato por su ID.
     */
    public function obtenerContrato($id)
    {
        $sql = "
            SELECT
                c.id_contrato,
                c.nombre,
                c.fecha_inicio,
                c.fecha_fin,
                c.estado,
                c.empresaId,

                e.nombre AS empresa,
                e.nit

            FROM contratos c

            INNER JOIN empresas e
                ON e.id_empresa = c.empresaId

            WHERE c.id_contrato = :id

            LIMIT 1
        ";

        $stmt =
            $this->db->prepare($sql);

        $stmt->execute([
            ':id' =>
                (int)$id
        ]);

        return $stmt->fetch(
            PDO::FETCH_ASSOC
        );
    }


    /**
     * Lista los procedimientos activos para
     * la carga masiva.
     *
     * También indica si el procedimiento ya tiene
     * un acuerdo registrado para el contrato seleccionado.
     */
    public function listarProcedimientosCargaMasiva(
        $contratoId
    ) {
        $sql = "
            SELECT
                p.id_procedimiento,
                p.estado,
                p.precio AS precio_base,
                p.resultado_laboratorio,
                p.tecnica,
                p.cupsId,

                cu.codigo AS cups_codigo,
                cu.nombre AS cups_nombre,
                cu.descripcion AS cups_descripcion,

                a.id_acuerdo,
                a.precio AS precio_acuerdo,
                a.iva AS iva_acuerdo,
                a.estado AS acuerdo_estado

            FROM procedimientos p

            INNER JOIN cups cu
                ON cu.id_cups = p.cupsId

            LEFT JOIN acuerdos a
                ON a.procedimientoId =
                   p.id_procedimiento

                AND a.contratoId =
                    :contratoId

            WHERE p.estado = 'Activo'

            ORDER BY
                cu.codigo ASC,
                cu.nombre ASC
        ";

        $stmt =
            $this->db->prepare($sql);

        $stmt->bindValue(
            ':contratoId',
            (int)$contratoId,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }


    /**
     * Carga masivamente acuerdos para un contrato.
     *
     * No permite duplicar la combinación:
     *
     * contratoId + procedimientoId
     *
     * La operación completa se realiza dentro
     * de una transacción.
     */
    public function crearAcuerdosMasivos(
        $contratoId,
        $items
    ) {
        if (empty($items)) {

            return [
                'insertados' => 0,
                'omitidos' => 0
            ];
        }

        try {

            $this->db->beginTransaction();

            /*
             * Verificar que el contrato exista.
             */
            $stmtContrato =
                $this->db->prepare("
                    SELECT id_contrato
                    FROM contratos
                    WHERE id_contrato = :id
                    LIMIT 1
                ");

            $stmtContrato->execute([
                ':id' =>
                    (int)$contratoId
            ]);

            if (!$stmtContrato->fetchColumn()) {

                throw new Exception(
                    'El contrato seleccionado no existe.'
                );
            }


            /*
             * Consulta para verificar si ya existe
             * el acuerdo.
             */
            $stmtExiste =
                $this->db->prepare("
                    SELECT id_acuerdo
                    FROM acuerdos
                    WHERE contratoId = :contratoId
                    AND procedimientoId = :procedimientoId
                    LIMIT 1
                ");


            /*
             * Consulta para verificar que el procedimiento
             * exista y esté activo.
             */
            $stmtProcedimiento =
                $this->db->prepare("
                    SELECT
                        id_procedimiento
                    FROM procedimientos
                    WHERE id_procedimiento = :id
                    AND estado = 'Activo'
                    LIMIT 1
                ");


            /*
             * Insertar acuerdo.
             */
            $stmtInsertar =
                $this->db->prepare("
                    INSERT INTO acuerdos
                    (
                        estado,
                        precio,
                        iva,
                        procedimientoId,
                        contratoId
                    )

                    VALUES
                    (
                        :estado,
                        :precio,
                        :iva,
                        :procedimientoId,
                        :contratoId
                    )
                ");


            $insertados = 0;
            $omitidos = 0;


            foreach ($items as $item) {

                $procedimientoId =
                    (int)(
                        $item['procedimientoId']
                        ?? 0
                    );

                $precio =
                    $item['precio'] ?? '';

                $iva =
                    $item['iva'] ?? '';


                /*
                 * Validar ID.
                 */
                if ($procedimientoId <= 0) {

                    throw new Exception(
                        'Se recibió un procedimiento no válido.'
                    );
                }


                /*
                 * Validar precio.
                 */
                if (
                    $precio === '' ||
                    !is_numeric($precio) ||
                    (float)$precio < 0
                ) {

                    throw new Exception(
                        'Uno de los precios no es válido.'
                    );
                }


                /*
                 * Validar IVA.
                 */
                if (
                    $iva === '' ||
                    !is_numeric($iva) ||
                    (float)$iva < 0
                ) {

                    throw new Exception(
                        'Uno de los valores de IVA no es válido.'
                    );
                }


                /*
                 * Confirmar que el procedimiento
                 * exista y esté activo.
                 */
                $stmtProcedimiento->execute([
                    ':id' =>
                        $procedimientoId
                ]);

                if (
                    !$stmtProcedimiento->fetchColumn()
                ) {

                    throw new Exception(
                        'Uno de los procedimientos seleccionados '
                        . 'no existe o está inactivo.'
                    );
                }


                /*
                 * Evitar duplicados.
                 */
                $stmtExiste->execute([
                    ':contratoId' =>
                        (int)$contratoId,

                    ':procedimientoId' =>
                        $procedimientoId
                ]);

                if (
                    $stmtExiste->fetchColumn()
                ) {

                    $omitidos++;

                    continue;
                }


                /*
                 * Insertar.
                 */
                $stmtInsertar->execute([
                    ':estado' =>
                        'Activo',

                    ':precio' =>
                        number_format(
                            (float)$precio,
                            2,
                            '.',
                            ''
                        ),

                    ':iva' =>
                        number_format(
                            (float)$iva,
                            2,
                            '.',
                            ''
                        ),

                    ':procedimientoId' =>
                        $procedimientoId,

                    ':contratoId' =>
                        (int)$contratoId
                ]);

                $insertados++;
            }


            $this->db->commit();


            return [
                'insertados' =>
                    $insertados,

                'omitidos' =>
                    $omitidos
            ];


        } catch (Throwable $e) {

            if (
                $this->db->inTransaction()
            ) {

                $this->db->rollBack();
            }

            throw $e;
        }
    }


    /**
     * Determina si un contrato está vigente actualmente.
     */
    public function contratoEstaVigente(
        $contratoId
    ) {
        $sql = "
            SELECT
                id_contrato,
                fecha_inicio,
                fecha_fin

            FROM contratos

            WHERE id_contrato = :id

            LIMIT 1
        ";

        $stmt =
            $this->db->prepare($sql);

        $stmt->execute([
            ':id' =>
                (int)$contratoId
        ]);

        $contrato =
            $stmt->fetch(
                PDO::FETCH_ASSOC
            );

        if (!$contrato) {

            return false;
        }

        if (
            empty($contrato['fecha_inicio']) ||
            empty($contrato['fecha_fin'])
        ) {

            return false;
        }

        $hoy =
            date('Y-m-d');

        return (
            $hoy >= $contrato['fecha_inicio'] &&
            $hoy <= $contrato['fecha_fin']
        );
    }


    /**
     * Determina si un acuerdo pertenece a un contrato
     * que está vigente actualmente.
     */
    public function acuerdoEstaVigente(
        $id
    ) {
        $sql = "
            SELECT
                a.id_acuerdo,
                a.contratoId,
                c.fecha_inicio,
                c.fecha_fin

            FROM acuerdos a

            INNER JOIN contratos c
                ON c.id_contrato = a.contratoId

            WHERE a.id_acuerdo = :id

            LIMIT 1
        ";

        $stmt =
            $this->db->prepare($sql);

        $stmt->execute([
            ':id' =>
                (int)$id
        ]);

        $acuerdo =
            $stmt->fetch(
                PDO::FETCH_ASSOC
            );

        if (!$acuerdo) {

            return false;
        }

        if (
            empty($acuerdo['fecha_inicio']) ||
            empty($acuerdo['fecha_fin'])
        ) {

            return false;
        }

        $hoy =
            date('Y-m-d');

        return (
            $hoy >= $acuerdo['fecha_inicio'] &&
            $hoy <= $acuerdo['fecha_fin']
        );
    }
}
?>