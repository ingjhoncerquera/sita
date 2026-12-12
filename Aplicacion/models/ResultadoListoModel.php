<?php

require_once __DIR__ . '/../core/Model.php';

class ResultadoListoModel extends Model
{
    /*
     * =========================================================
     * OBTENER RESULTADOS LISTOS
     * =========================================================
     */
    public function obtenerResultadosListos($buscar = '')
    {
        $sql = "
            SELECT
                e.id_examen,
                e.cantidad,
                e.precio,
                e.fecha_muestra,
                e.fecha_analisis,
                e.fecha_resultado,
                e.profesional,
                e.firma,
                e.estado,
                e.estado_pago,
                e.fecha_cobro,
                e.fecha_pago,
                e.observacion,
                e.resultado_pdf,
                e.procedimientoId,
                e.facturaId,

                f.autorizacion,
                f.via_ingreso,
                f.fecha AS fecha_factura,
                f.total AS total_factura,
                f.estado AS estado_factura,

                p.id_paciente,
                p.identificacion,
                p.tipo_identificacion,
                p.nombres AS paciente_nombre,

                c.id_contrato,
                c.nombre AS contrato_nombre,

                pr.id_procedimiento,
                pr.estado AS estado_procedimiento,
                pr.resultado_laboratorio,
                pr.tecnica,
                pr.servicioId,
                pr.finalidadId,
                pr.cupsId,
                pr.areaId,

                cu.codigo AS codigo_cups,
                cu.nombre AS nombre_cups,

                a.nombre AS area_nombre,

                s.nombre AS sede_nombre

            FROM examenes e

            INNER JOIN facturas f
                ON f.id_factura = e.facturaId

            INNER JOIN pacientes p
                ON p.id_paciente = f.pacienteId

            LEFT JOIN contratos c
                ON c.id_contrato = f.contratoId

            INNER JOIN procedimientos pr
                ON pr.id_procedimiento = e.procedimientoId

            LEFT JOIN cups cu
                ON cu.id_cups = pr.cupsId

            LEFT JOIN areas a
                ON a.id_area = pr.areaId

            LEFT JOIN sedes s
                ON s.id_sede = f.sedeId

            WHERE e.estado = 'Analisis_Completo'
        ";

        /*
         * =====================================================
         * BUSCADOR
         * =====================================================
         */
        $parametros = [];

        $buscar = trim((string)$buscar);

        if ($buscar !== '') {
            $sql .= "
                AND (
                    p.nombres LIKE :buscar_nombre
                    OR p.identificacion LIKE :buscar_identificacion
                    OR f.autorizacion LIKE :buscar_autorizacion
                    OR cu.codigo LIKE :buscar_cups
                    OR cu.nombre LIKE :buscar_procedimiento
                    OR c.nombre LIKE :buscar_contrato
                    OR CAST(e.id_examen AS CHAR) LIKE :buscar_examen
                )
            ";

            $textoBuscar = '%' . $buscar . '%';

            $parametros = [
                ':buscar_nombre' => $textoBuscar,
                ':buscar_identificacion' => $textoBuscar,
                ':buscar_autorizacion' => $textoBuscar,
                ':buscar_cups' => $textoBuscar,
                ':buscar_procedimiento' => $textoBuscar,
                ':buscar_contrato' => $textoBuscar,
                ':buscar_examen' => $textoBuscar
            ];
        }

        /*
         * =====================================================
         * ORDEN
         * =====================================================
         */
        $sql .= "
            ORDER BY
                p.nombres ASC,
                p.identificacion ASC,
                e.id_examen DESC
        ";

        /*
         * =====================================================
         * EJECUTAR
         * =====================================================
         */
        $stmt = $this->db->prepare($sql);
        $stmt->execute($parametros);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /*
     * =========================================================
     * OBTENER UN RESULTADO LISTO
     * =========================================================
     */
    public function obtenerResultadoListo($idExamen)
    {
        $sql = "
            SELECT
                e.id_examen,
                e.cantidad,
                e.precio,
                e.fecha_muestra,
                e.fecha_analisis,
                e.fecha_resultado,
                e.profesional,
                e.firma,
                e.estado,
                e.estado_pago,
                e.fecha_cobro,
                e.fecha_pago,
                e.observacion,
                e.resultado_pdf,
                e.procedimientoId,
                e.facturaId,

                f.autorizacion,
                f.via_ingreso,
                f.fecha AS fecha_factura,
                f.total AS total_factura,
                f.estado AS estado_factura,

                p.id_paciente,
                p.identificacion,
                p.tipo_identificacion,
                p.nombres AS paciente_nombre,

                c.id_contrato,
                c.nombre AS contrato_nombre,

                pr.id_procedimiento,
                pr.estado AS estado_procedimiento,
                pr.resultado_laboratorio,
                pr.tecnica,
                pr.servicioId,
                pr.finalidadId,
                pr.cupsId,
                pr.areaId,

                cu.codigo AS codigo_cups,
                cu.nombre AS nombre_cups,

                a.nombre AS area_nombre,

                s.nombre AS sede_nombre

            FROM examenes e

            INNER JOIN facturas f
                ON f.id_factura = e.facturaId

            INNER JOIN pacientes p
                ON p.id_paciente = f.pacienteId

            LEFT JOIN contratos c
                ON c.id_contrato = f.contratoId

            INNER JOIN procedimientos pr
                ON pr.id_procedimiento = e.procedimientoId

            LEFT JOIN cups cu
                ON cu.id_cups = pr.cupsId

            LEFT JOIN areas a
                ON a.id_area = pr.areaId

            LEFT JOIN sedes s
                ON s.id_sede = f.sedeId

            WHERE e.id_examen = :id_examen
              AND e.estado = 'Analisis_Completo'
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_examen' => (int)$idExamen
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /*
     * =========================================================
     * OBTENER RESULTADOS POR EXAMEN
     * =========================================================
     *
     * Obtiene los resultados que YA existen para un examen.
     * No crea ni modifica información.
     *
     */
    public function obtenerResultadosPorExamen(int $idExamen): array
    {
        /*
         * Devuelve TODOS los parámetros activos configurados para
         * el procedimiento del examen, aunque todavía no tengan un
         * registro en resultados. El LEFT JOIN conserva los parámetros
         * faltantes y permite distinguirlos por id_resultado vacío.
         */
        $sql = "
            SELECT
                r.id_resultado,
                COALESCE(r.resultado, '') AS resultado,
                r.estado,
                e.id_examen AS examenId,
                pa.id_parametro AS parametroId,
                COALESCE(r.autorizacion, f.autorizacion) AS autorizacion,
                r.codigo_maquina,

                pa.nombre AS parametro_nombre,
                pa.unidad,
                pa.metodo,
                pa.valor_referencia,
                pa.codigo_maquina AS parametro_codigo_maquina

            FROM examenes e

            INNER JOIN parametros pa
                ON pa.procedimientoId = e.procedimientoId
               AND pa.estado = 'Activo'

            LEFT JOIN resultados r
                ON r.examenId = e.id_examen
               AND r.parametroId = pa.id_parametro

            LEFT JOIN facturas f
                ON f.id_factura = e.facturaId

            WHERE e.id_examen = :id_examen

            ORDER BY pa.id_parametro ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_examen' => $idExamen
        ]);

        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

        /*
         * Recupera las opciones configuradas en tipo_resultados.
         * Cuando un parámetro tiene opciones, la vista debe mostrar
         * un SELECT; si no tiene opciones, mostrará una caja de texto.
         */
        $sqlRespuestas = "
            SELECT
                tr.id_tipo_resultado,
                tr.nombre,
                tr.parametroId
            FROM tipo_resultados tr
            WHERE tr.parametroId = :parametroId
            ORDER BY tr.id_tipo_resultado ASC
        ";

        $stmtRespuestas = $this->db->prepare($sqlRespuestas);

        foreach ($resultados as &$resultadoItem) {
            $resultadoItem['respuestas'] = [];
            $stmtRespuestas->execute([
                ':parametroId' => (int)($resultadoItem['parametroId'] ?? 0)
            ]);
            $resultadoItem['respuestas'] = $stmtRespuestas->fetchAll(PDO::FETCH_ASSOC);
        }
        unset($resultadoItem);

        return $resultados;
    }

    /*
     * =========================================================
     * ACTUALIZAR UN RESULTADO EXISTENTE
     * =========================================================
     *
     * IMPORTANTE:
     * UPDATE sobre el mismo id_resultado. No hace INSERT.
     * No modifica examen, autorización, parámetro, estado ni
     * código de máquina.
     *
     */
    public function actualizarResultado(
        int $idResultado,
        int $idExamen,
        string $resultado
    ): bool {
        $sql = "
            UPDATE resultados
            SET resultado = :resultado
            WHERE id_resultado = :id_resultado
              AND examenId = :examen_id
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':resultado' => $resultado,
            ':id_resultado' => $idResultado,
            ':examen_id' => $idExamen
        ]);

        return $stmt->rowCount() > 0;
    }

    /*
     * =========================================================
     * REGISTRAR O ACTUALIZAR RESULTADO DE UN PARÁMETRO
     * =========================================================
     *
     * Si ya existe el resultado para ese examen y parámetro, lo
     * actualiza. Si no existe, crea el registro faltante.
     * Antes de guardar verifica que el parámetro esté activo y
     * pertenezca al procedimiento del examen indicado.
     */
    public function guardarOActualizarResultadoParametro(
        int $idExamen,
        int $idParametro,
        string $resultado
    ): bool {
        try {
            $sqlParametro = "
                SELECT
                    pa.id_parametro,
                    f.autorizacion
                FROM examenes e
                INNER JOIN parametros pa
                    ON pa.procedimientoId = e.procedimientoId
                INNER JOIN facturas f
                    ON f.id_factura = e.facturaId
                WHERE e.id_examen = :id_examen
                  AND pa.id_parametro = :id_parametro
                  AND pa.estado = 'Activo'
                LIMIT 1
            ";

            $stmtParametro = $this->db->prepare($sqlParametro);
            $stmtParametro->execute([
                ':id_examen' => $idExamen,
                ':id_parametro' => $idParametro
            ]);
            $parametro = $stmtParametro->fetch(PDO::FETCH_ASSOC);

            if (!$parametro) {
                return false;
            }

            $sqlExistente = "
                SELECT id_resultado
                FROM resultados
                WHERE examenId = :id_examen
                  AND parametroId = :id_parametro
                ORDER BY id_resultado ASC
                LIMIT 1
            ";
            $stmtExistente = $this->db->prepare($sqlExistente);
            $stmtExistente->execute([
                ':id_examen' => $idExamen,
                ':id_parametro' => $idParametro
            ]);
            $existente = $stmtExistente->fetch(PDO::FETCH_ASSOC);

            if ($existente) {
                $sqlActualizar = "
                    UPDATE resultados
                    SET resultado = :resultado,
                        estado = 'Finalizado',
                        autorizacion = :autorizacion
                    WHERE id_resultado = :id_resultado
                      AND examenId = :id_examen
                    LIMIT 1
                ";
                $stmtActualizar = $this->db->prepare($sqlActualizar);
                return $stmtActualizar->execute([
                    ':resultado' => $resultado,
                    ':autorizacion' => $parametro['autorizacion'],
                    ':id_resultado' => (int)$existente['id_resultado'],
                    ':id_examen' => $idExamen
                ]);
            }

            $sqlInsertar = "
                INSERT INTO resultados
                (
                    resultado,
                    estado,
                    examenId,
                    parametroId,
                    autorizacion
                )
                VALUES
                (
                    :resultado,
                    'Finalizado',
                    :id_examen,
                    :id_parametro,
                    :autorizacion
                )
            ";
            $stmtInsertar = $this->db->prepare($sqlInsertar);
            return $stmtInsertar->execute([
                ':resultado' => $resultado,
                ':id_examen' => $idExamen,
                ':id_parametro' => $idParametro,
                ':autorizacion' => $parametro['autorizacion']
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }


    /*
     * =========================================================
     * ACTUALIZAR PDF DE UN EXAMEN EXISTENTE
     * =========================================================
     *
     * Actualiza únicamente examenes.resultado_pdf del examen
     * indicado. No crea exámenes ni modifica los resultados.
     * Solo permite actualizar un examen que ya tenga PDF.
     */
    public function actualizarPdfExamen(
        int $idExamen,
        string $nombrePdf
    ): bool {
        if ($idExamen <= 0 || trim($nombrePdf) === '') {
            return false;
        }

        $sql = "
            UPDATE examenes
            SET resultado_pdf = :resultado_pdf
            WHERE id_examen = :id_examen
              AND estado = 'Analisis_Completo'
              AND resultado_pdf IS NOT NULL
              AND TRIM(resultado_pdf) <> ''
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':resultado_pdf' => $nombrePdf,
            ':id_examen' => $idExamen
        ]);

        return $stmt->rowCount() > 0;
    }

    /*
     * =========================================================
     * OBTENER RESULTADOS POR AUTORIZACIÓN
     * =========================================================
     */
    public function obtenerResultadosPorAutorizacion($autorizacion)
    {
        $sql = "
            SELECT
                e.id_examen,
                e.cantidad,
                e.precio,
                e.fecha_muestra,
                e.fecha_analisis,
                e.fecha_resultado,
                e.profesional,
                e.firma,
                e.estado,
                e.estado_pago,
                e.fecha_cobro,
                e.fecha_pago,
                e.observacion,
                e.resultado_pdf,
                e.procedimientoId,
                e.facturaId,

                f.autorizacion,
                f.via_ingreso,
                f.fecha AS fecha_factura,
                f.total AS total_factura,
                f.estado AS estado_factura,

                p.id_paciente,
                p.identificacion,
                p.tipo_identificacion,
                p.nombres AS paciente_nombre,

                c.id_contrato,
                c.nombre AS contrato_nombre,

                pr.id_procedimiento,
                pr.estado AS estado_procedimiento,
                pr.resultado_laboratorio,
                pr.tecnica,
                pr.servicioId,
                pr.finalidadId,
                pr.cupsId,
                pr.areaId,

                cu.codigo AS codigo_cups,
                cu.nombre AS nombre_cups,

                a.nombre AS area_nombre,

                s.nombre AS sede_nombre

            FROM examenes e

            INNER JOIN facturas f
                ON f.id_factura = e.facturaId

            INNER JOIN pacientes p
                ON p.id_paciente = f.pacienteId

            LEFT JOIN contratos c
                ON c.id_contrato = f.contratoId

            INNER JOIN procedimientos pr
                ON pr.id_procedimiento = e.procedimientoId

            LEFT JOIN cups cu
                ON cu.id_cups = pr.cupsId

            LEFT JOIN areas a
                ON a.id_area = pr.areaId

            LEFT JOIN sedes s
                ON s.id_sede = f.sedeId

            WHERE f.autorizacion = :autorizacion
              AND e.estado = 'Analisis_Completo'

            ORDER BY e.id_examen DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':autorizacion' => trim((string)$autorizacion)
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>
