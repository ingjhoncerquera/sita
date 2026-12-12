<?php

require_once __DIR__ . '/../core/Model.php';

class ResultadoModel extends Model
{
    /*
     * =========================================================
     * ÚLTIMO ERROR
     * =========================================================
     */
    private $ultimoError = '';


    public function obtenerUltimoError()
    {
        return $this->ultimoError;
    }


    /*
     * =========================================================
     * LISTADO DE EXÁMENES EN PROCESO DE ANÁLISIS
     * =========================================================
     */
    public function obtenerExamenesEnProceso()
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

                s.nombre AS sede_nombre,

                (
                    SELECT COUNT(*)
                    FROM parametros pa
                    WHERE pa.procedimientoId = e.procedimientoId
                      AND pa.estado = 'Activo'
                      AND pa.metodo = 'Manual'
                ) AS total_parametros_manuales,

                (
                    SELECT COUNT(*)
                    FROM parametros pa2
                    WHERE pa2.procedimientoId = e.procedimientoId
                      AND pa2.estado = 'Activo'
                      AND pa2.metodo = 'Automatico'
                      AND pa2.codigo_maquina IS NOT NULL
                      AND TRIM(pa2.codigo_maquina) <> ''
                ) AS total_parametros_automaticos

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

            WHERE e.estado = 'En_Proceso_de_Analisis'

            ORDER BY
                e.id_examen DESC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /*
     * =========================================================
     * OBTENER ÁREAS CON EXÁMENES EN PROCESO DE ANÁLISIS
     * =========================================================
     */
    public function obtenerAreasEnProceso()
    {
        $sql = "
            SELECT DISTINCT
                pr.areaId AS area_id,
                a.nombre AS area_nombre

            FROM examenes e

            INNER JOIN procedimientos pr
                ON pr.id_procedimiento =
                   e.procedimientoId

            INNER JOIN areas a
                ON a.id_area =
                   pr.areaId

            WHERE e.estado =
                  'En_Proceso_de_Analisis'

              AND pr.areaId IS NOT NULL

            ORDER BY
                a.nombre ASC
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute();

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }


    /* 
     * =========================================================
     * OBTENER ÁREAS VINCULADAS A UN USUARIO
     * =========================================================
     * 
     * Se utiliza principalmente para los bacteriólogos.
     * 
     * El usuario solamente podrá trabajar con las áreas que
     * estén registradas en la tabla vinculaciones.
     * 
     * Si el usuario no tiene vinculaciones, el resultado será
     * un arreglo vacío.
     * 
     * =========================================================
     */
    public function obtenerAreasVinculadasUsuario(
        $usuarioId
    ) {
        $sql = "
            SELECT DISTINCT
                a.id_area AS area_id,
                a.nombre AS area_nombre

            FROM vinculaciones v

            INNER JOIN areas a
                ON a.id_area = v.areaId

            WHERE v.usuarioId = :usuarioId

            ORDER BY
                a.nombre ASC
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            ':usuarioId' =>
                (int)$usuarioId
        ]);

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }


    /* 
     * =========================================================
     * LISTADO DE EXÁMENES EN PROCESO POR VARIAS ÁREAS
     * =========================================================
     * 
     * Se utiliza cuando un bacteriólogo tiene varias áreas
     * vinculadas pero todavía no ha seleccionado una específica.
     * 
     * IMPORTANTE:
     * 
     * NO muestra todos los exámenes.
     * Solamente muestra los pertenecientes a las áreas que
     * fueron asignadas al usuario.
     * 
     * =========================================================
     */
    public function obtenerExamenesEnProcesoPorAreas(
        $areaIds
    ) {
        if (
            !is_array($areaIds) ||
            empty($areaIds)
        ) {
            return [];
        }

        $areaIdsLimpios = [];

        foreach ($areaIds as $areaId) {

            $areaId = (int)$areaId;

            if ($areaId > 0) {
                $areaIdsLimpios[$areaId] = $areaId;
            }
        }

        if (empty($areaIdsLimpios)) {
            return [];
        }

        $placeholders = [];

        $parametros = [];

        $indice = 0;

        foreach ($areaIdsLimpios as $areaId) {

            $nombreParametro =
                ':area_' . $indice;

            $placeholders[] =
                $nombreParametro;

            $parametros[$nombreParametro] =
                $areaId;

            $indice++;
        }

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

                s.nombre AS sede_nombre, 

                (
                    SELECT COUNT(*) 
                    FROM parametros pa 
                    WHERE pa.procedimientoId = 
                          e.procedimientoId 

                      AND pa.estado = 
                          'Activo' 

                      AND pa.metodo = 
                          'Manual'
                ) AS total_parametros_manuales, 

                (
                    SELECT COUNT(*) 
                    FROM parametros pa2 
                    WHERE pa2.procedimientoId = 
                          e.procedimientoId 

                      AND pa2.estado = 
                          'Activo' 

                      AND pa2.metodo = 
                          'Automatico' 

                      AND pa2.codigo_maquina IS NOT NULL 

                      AND TRIM(
                            pa2.codigo_maquina
                          ) <> ''
                ) AS total_parametros_automaticos 

            FROM examenes e 

            INNER JOIN facturas f 
                ON f.id_factura = 
                   e.facturaId 

            INNER JOIN pacientes p 
                ON p.id_paciente = 
                   f.pacienteId 

            LEFT JOIN contratos c 
                ON c.id_contrato = 
                   f.contratoId 

            INNER JOIN procedimientos pr 
                ON pr.id_procedimiento = 
                   e.procedimientoId 

            LEFT JOIN cups cu 
                ON cu.id_cups = 
                   pr.cupsId 

            LEFT JOIN areas a 
                ON a.id_area = 
                   pr.areaId 

            LEFT JOIN sedes s 
                ON s.id_sede = 
                   f.sedeId 

            WHERE e.estado = 
                  'En_Proceso_de_Analisis'

              AND pr.areaId IN (
                  " . implode(
                      ', ',
                      $placeholders
                  ) . "
              )

            ORDER BY 
                e.id_examen DESC
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        foreach ($parametros as $nombreParametro => $areaId) {

            $stmt->bindValue(
                $nombreParametro,
                $areaId,
                PDO::PARAM_INT
            );
        }

        $stmt->execute();

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }


    /*
     * =========================================================
     * LISTADO DE EXÁMENES EN PROCESO POR ÁREA
     * =========================================================
     */
    public function obtenerExamenesEnProcesoPorArea(
        $areaId
    ) {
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

                s.nombre AS sede_nombre,

                (
                    SELECT COUNT(*)
                    FROM parametros pa
                    WHERE pa.procedimientoId =
                          e.procedimientoId

                      AND pa.estado =
                          'Activo'

                      AND pa.metodo =
                          'Manual'
                ) AS total_parametros_manuales,

                (
                    SELECT COUNT(*)
                    FROM parametros pa2
                    WHERE pa2.procedimientoId =
                          e.procedimientoId

                      AND pa2.estado =
                          'Activo'

                      AND pa2.metodo =
                          'Automatico'

                      AND pa2.codigo_maquina IS NOT NULL

                      AND TRIM(
                            pa2.codigo_maquina
                          ) <> ''
                ) AS total_parametros_automaticos

            FROM examenes e

            INNER JOIN facturas f
                ON f.id_factura =
                   e.facturaId

            INNER JOIN pacientes p
                ON p.id_paciente =
                   f.pacienteId

            LEFT JOIN contratos c
                ON c.id_contrato =
                   f.contratoId

            INNER JOIN procedimientos pr
                ON pr.id_procedimiento =
                   e.procedimientoId

            LEFT JOIN cups cu
                ON cu.id_cups =
                   pr.cupsId

            LEFT JOIN areas a
                ON a.id_area =
                   pr.areaId

            LEFT JOIN sedes s
                ON s.id_sede =
                   f.sedeId

            WHERE e.estado =
                  'En_Proceso_de_Analisis'

              AND pr.areaId =
                  :area_id

            ORDER BY
                e.id_examen DESC
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            ':area_id' =>
                (int)$areaId
        ]);

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }


    /*
     * =========================================================
     * OBTENER INFORMACIÓN COMPLETA DE UN EXAMEN
     * =========================================================
     */
    public function obtenerExamen($idExamen)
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

            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':id_examen' => $idExamen
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    /*
     * =========================================================
     * OBTENER PARÁMETROS MANUALES
     * =========================================================
     */
    public function obtenerParametrosManuales($procedimientoId)
    {
        $sql = "
            SELECT
                pa.id_parametro,
                pa.nombre,
                pa.metodo,
                pa.unidad,
                pa.valor_referencia,
                pa.estado,
                pa.tipo_parametroId,
                pa.codigo_maquina,
                pa.procedimientoId

            FROM parametros pa

            WHERE pa.procedimientoId = :procedimientoId

              AND pa.estado = 'Activo'

              AND pa.metodo = 'Manual'

            ORDER BY
                pa.id_parametro ASC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':procedimientoId' => $procedimientoId
        ]);

        $parametros = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($parametros as &$parametro) {

            $parametro['respuestas'] = [];

            $sqlRespuestas = "
                SELECT
                    tr.id_tipo_resultado,
                    tr.nombre,
                    tr.parametroId

                FROM tipo_resultados tr

                WHERE tr.parametroId = :parametroId

                ORDER BY
                    tr.id_tipo_resultado ASC
            ";

            $stmtRespuestas =
                $this->db->prepare(
                    $sqlRespuestas
                );

            $stmtRespuestas->execute([
                ':parametroId' =>
                    $parametro['id_parametro']
            ]);

            $parametro['respuestas'] =
                $stmtRespuestas->fetchAll(
                    PDO::FETCH_ASSOC
                );
        }

        unset($parametro);

        return $parametros;
    }


    /*
     * =========================================================
     * OBTENER PARÁMETROS AUTOMÁTICOS
     * =========================================================
     */
    public function obtenerParametrosAutomaticos($procedimientoId)
    {
        $sql = "
            SELECT
                pa.id_parametro,
                pa.nombre,
                pa.metodo,
                pa.unidad,
                pa.valor_referencia,
                pa.estado,
                pa.tipo_parametroId,
                pa.codigo_maquina,
                pa.procedimientoId

            FROM parametros pa

            WHERE pa.procedimientoId = :procedimientoId
              AND pa.estado = 'Activo'
              AND pa.metodo = 'Automatico'
              AND pa.codigo_maquina IS NOT NULL
              AND TRIM(pa.codigo_maquina) <> ''

            ORDER BY
                pa.id_parametro ASC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':procedimientoId' => $procedimientoId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /*
     * =========================================================
     * OBTENER RESULTADOS YA REGISTRADOS
     * =========================================================
     */
    public function obtenerResultadosExamen($idExamen)
    {
        $sql = "
            SELECT
                r.id_resultado,
                r.resultado,
                r.estado,
                r.examenId,
                r.parametroId,
                r.autorizacion,
                r.codigo_maquina,

                pa.nombre AS parametro_nombre,
                pa.unidad,
                pa.valor_referencia

            FROM resultados r

            INNER JOIN parametros pa
                ON pa.id_parametro = r.parametroId

            WHERE r.examenId = :id_examen

            ORDER BY
                r.parametroId ASC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':id_examen' => $idExamen
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /*
     * =========================================================
     * GUARDAR / ACTUALIZAR RESULTADO MANUAL
     * =========================================================
     */
    public function guardarResultado(
        $idExamen,
        $idParametro,
        $resultado,
        $autorizacion
    ) {
        $this->ultimoError = '';

        try {

            $sqlExiste = "
                SELECT
                    id_resultado
                FROM resultados
                WHERE examenId = :examenId
                  AND parametroId = :parametroId
                LIMIT 1
            ";

            $stmtExiste =
                $this->db->prepare(
                    $sqlExiste
                );

            $stmtExiste->execute([
                ':examenId' =>
                    $idExamen,

                ':parametroId' =>
                    $idParametro
            ]);

            $existente =
                $stmtExiste->fetch(
                    PDO::FETCH_ASSOC
                );


            if ($existente) {

                $sql = "
                    UPDATE resultados

                    SET
                        resultado = :resultado,
                        estado = 'Finalizado',
                        autorizacion = :autorizacion

                    WHERE id_resultado = :id_resultado
                ";

                $stmt =
                    $this->db->prepare($sql);

                return $stmt->execute([
                    ':resultado' =>
                        $resultado,

                    ':autorizacion' =>
                        $autorizacion,

                    ':id_resultado' =>
                        $existente['id_resultado']
                ]);
            }


            $sql = "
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
                    :examenId,
                    :parametroId,
                    :autorizacion
                )
            ";

            $stmt =
                $this->db->prepare(
                    $sql
                );

            return $stmt->execute([
                ':resultado' =>
                    $resultado,

                ':examenId' =>
                    $idExamen,

                ':parametroId' =>
                    $idParametro,

                ':autorizacion' =>
                    $autorizacion
            ]);

        } catch (PDOException $e) {

            $this->ultimoError =
                $e->getMessage();

            return false;
        }
    }


    /*
     * =========================================================
     * VERIFICAR SI TODOS LOS PARÁMETROS ESTÁN COMPLETOS
     * =========================================================
     */
    public function verificarResultadosCompletos(
        $idExamen,
        $procedimientoId
    ) {
        $sqlParametros = "
            SELECT COUNT(*)
            FROM parametros
            WHERE procedimientoId = :procedimientoId
              AND estado = 'Activo'
              AND metodo = 'Manual'
        ";

        $stmtParametros =
            $this->db->prepare(
                $sqlParametros
            );

        $stmtParametros->execute([
            ':procedimientoId' =>
                $procedimientoId
        ]);

        $totalParametros =
            (int)$stmtParametros->fetchColumn();


        if ($totalParametros <= 0) {
            return false;
        }


        $sqlResultados = "
            SELECT COUNT(*)
            FROM resultados r

            INNER JOIN parametros pa
                ON pa.id_parametro = r.parametroId

            WHERE r.examenId = :idExamen

              AND pa.procedimientoId =
                  :procedimientoId

              AND pa.estado = 'Activo'

              AND pa.metodo = 'Manual'

              AND r.estado = 'Finalizado'

              AND TRIM(
                    COALESCE(r.resultado, '')
                  ) <> ''
        ";

        $stmtResultados =
            $this->db->prepare(
                $sqlResultados
            );

        $stmtResultados->execute([
            ':idExamen' =>
                $idExamen,

            ':procedimientoId' =>
                $procedimientoId
        ]);

        $totalResultados =
            (int)$stmtResultados->fetchColumn();


        return
            $totalResultados >=
            $totalParametros;
    }


    /*
     * =========================================================
     * MARCAR ANÁLISIS COMO COMPLETO
     * =========================================================
     *
     * CAMBIO:
     *
     * Al completar el análisis se puede registrar:
     *
     *     - profesional
     *     - firma
     *
     * Estos datos vienen del usuario bacteriólogo que está
     * autenticado en el sistema.
     *
     * Si alguno viene vacío, se conserva el valor que ya
     * estuviera almacenado en el examen.
     *
     * =========================================================
     */
    public function marcarAnalisisCompleto(
        $idExamen,
        $profesional = null,
        $firma = null
    ) {

        /*
         * Si el controlador no envía profesional ni firma,
         * tomamos automáticamente los datos del usuario
         * autenticado en la sesión.
         *
         * Esto permite que los flujos existentes que llaman
         * únicamente marcarAnalisisCompleto($idExamen)
         * también guarden correctamente quién realizó el análisis.
         */
        if (
            $profesional === null ||
            trim((string)$profesional) === ''
        ) {
            $profesional =
    $_SESSION['usuario_nombre']
    ?? null;
        }

        if (
            $firma === null ||
            trim((string)$firma) === ''
        ) {
            $firma =
    $_SESSION['usuario_firma']
    ?? null;
        }

        $sql = "
            UPDATE examenes

            SET
                estado = 'Analisis_Completo',

                fecha_resultado = NOW(),

                profesional =
                    COALESCE(
                        :profesional,
                        profesional
                    ),

                firma =
                    COALESCE(
                        :firma,
                        firma
                    )

            WHERE id_examen = :idExamen

              AND estado =
                  'En_Proceso_de_Analisis'
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            ':idExamen' =>
                (int)$idExamen,

            ':profesional' =>
                $profesional !== null &&
                trim((string)$profesional) !== ''
                    ? trim((string)$profesional)
                    : null,

            ':firma' =>
                $firma !== null &&
                trim((string)$firma) !== ''
                    ? trim((string)$firma)
                    : null
        ]);

        return
            $stmt->rowCount() > 0;
    }


    /*
     * =========================================================
     * GUARDAR RESULTADO PDF
     * =========================================================
     */
    public function guardarResultadoPdf(
        $idExamen,
        $nombreArchivo
    ) {
        $this->ultimoError = '';

        try {

            $sql = "
                UPDATE examenes

                SET
                    resultado_pdf = :resultado_pdf

                WHERE id_examen = :idExamen

                  AND estado =
                      'En_Proceso_de_Analisis'
            ";

            $stmt =
                $this->db->prepare(
                    $sql
                );

            $stmt->execute([
                ':resultado_pdf' =>
                    $nombreArchivo,

                ':idExamen' =>
                    $idExamen
            ]);

            return
                $stmt->rowCount() > 0;

        } catch (PDOException $e) {

            $this->ultimoError =
                $e->getMessage();

            return false;
        }
    }


    /*
     * =========================================================
     * VERIFICAR SI EL PROCEDIMIENTO TIENE PARÁMETROS
     * =========================================================
     */
    public function tieneParametrosManuales(
        $procedimientoId
    ) {
        $sql = "
            SELECT COUNT(*)

            FROM parametros

            WHERE procedimientoId = :procedimientoId

              AND estado = 'Activo'

              AND metodo = 'Manual'
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            ':procedimientoId' =>
                $procedimientoId
        ]);

        return
            (int)$stmt->fetchColumn() > 0;
    }


    /*
     * =========================================================
     * OBTENER EXAMEN PARA RESULTADO DE MÁQUINA
     * =========================================================
     */
    public function obtenerExamenPorAutorizacionYCodigoMaquina(
        $autorizacion,
        $codigoMaquina
    ) {
        $sql = "
            SELECT
                e.id_examen,
                e.estado AS estado_examen,
                e.procedimientoId,
                e.facturaId,

                f.autorizacion,

                pa.id_parametro,
                pa.nombre AS parametro_nombre,
                pa.metodo,
                pa.codigo_maquina,
                pa.unidad,
                pa.valor_referencia,
                pa.estado AS estado_parametro,
                pa.procedimientoId AS parametro_procedimientoId

            FROM facturas f

            INNER JOIN examenes e
                ON e.facturaId = f.id_factura

            INNER JOIN parametros pa
                ON pa.procedimientoId = e.procedimientoId

            WHERE f.autorizacion = :autorizacion

              AND e.estado =
                  'En_Proceso_de_Analisis'

              AND pa.estado =
                  'Activo'

              AND pa.metodo =
                  'Automatico'

              AND pa.codigo_maquina IS NOT NULL

              AND TRIM(
                    pa.codigo_maquina
                  ) <> ''

              AND TRIM(
                    pa.codigo_maquina
                  ) =
                  TRIM(
                    :codigo_maquina
                  )

            ORDER BY
                e.id_examen ASC

            LIMIT 1
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            ':autorizacion' =>
                trim((string)$autorizacion),

            ':codigo_maquina' =>
                trim((string)$codigoMaquina)
        ]);

        return $stmt->fetch(
            PDO::FETCH_ASSOC
        );
    }


    /*
     * =========================================================
     * OBTENER EXAMEN DE HEMATOLOGÍA
     * =========================================================
     */
    public function obtenerExamenHematologia(
        $autorizacion,
        $procedimientoId = 257
    ) {
        $sql = "
            SELECT
    e.id_examen,
    e.estado AS estado_examen,
    e.procedimientoId,
    e.facturaId,

    f.autorizacion,

    pr.cupsId,
    cu.codigo AS cups_codigo,
    cu.nombre AS cups_nombre

            FROM facturas f

            INNER JOIN examenes e
                ON e.facturaId = f.id_factura

            INNER JOIN procedimientos pr
                ON pr.id_procedimiento =
                   e.procedimientoId

            LEFT JOIN cups cu
                ON cu.id_cups = pr.cupsId

            WHERE TRIM(
                    f.autorizacion
                  ) =
                  TRIM(
                    :autorizacion
                  )

              AND e.procedimientoId =
                  :procedimientoId

              AND e.estado =
                  'En_Proceso_de_Analisis'

            ORDER BY
                e.id_examen ASC

            LIMIT 1
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            ':autorizacion' =>
                trim((string)$autorizacion),

            ':procedimientoId' =>
                (int)$procedimientoId
        ]);

        return $stmt->fetch(
            PDO::FETCH_ASSOC
        );
    }


    /*
     * =========================================================
     * GUARDAR / ACTUALIZAR RESULTADO DE MÁQUINA
     * =========================================================
     */
    public function guardarResultadoMaquina(
        $idExamen,
        $idParametro,
        $resultado,
        $autorizacion,
        $codigoMaquina
    ) {
        $this->ultimoError = '';

        try {

            $sqlExiste = "
                SELECT
                    id_resultado

                FROM resultados

                WHERE examenId =
                      :examenId

                  AND parametroId =
                      :parametroId

                LIMIT 1
            ";

            $stmtExiste =
                $this->db->prepare(
                    $sqlExiste
                );

            $stmtExiste->execute([
                ':examenId' =>
                    $idExamen,

                ':parametroId' =>
                    $idParametro
            ]);

            $existente =
                $stmtExiste->fetch(
                    PDO::FETCH_ASSOC
                );


            if ($existente) {

                $sql = "
                    UPDATE resultados

                    SET
                        resultado =
                            :resultado,

                        estado =
                            'Finalizado',

                        autorizacion =
                            :autorizacion,

                        codigo_maquina =
                            :codigo_maquina

                    WHERE id_resultado =
                          :id_resultado
                ";

                $stmt =
                    $this->db->prepare($sql);

                return $stmt->execute([
                    ':resultado' =>
                        $resultado,

                    ':autorizacion' =>
                        $autorizacion,

                    ':codigo_maquina' =>
                        $codigoMaquina,

                    ':id_resultado' =>
                        $existente['id_resultado']
                ]);
            }


            $sql = "
                INSERT INTO resultados
                (
                    resultado,
                    estado,
                    examenId,
                    parametroId,
                    autorizacion,
                    codigo_maquina
                )

                VALUES
                (
                    :resultado,
                    'Finalizado',
                    :examenId,
                    :parametroId,
                    :autorizacion,
                    :codigo_maquina
                )
            ";

            $stmt =
                $this->db->prepare(
                    $sql
                );

            return $stmt->execute([
                ':resultado' =>
                    $resultado,

                ':examenId' =>
                    $idExamen,

                ':parametroId' =>
                    $idParametro,

                ':autorizacion' =>
                    $autorizacion,

                ':codigo_maquina' =>
                    $codigoMaquina
            ]);

        } catch (PDOException $e) {

            $this->ultimoError =
                $e->getMessage();

            return false;
        }
    }


    /*
     * =========================================================
     * VERIFICAR RESULTADO DE HEMATOLOGÍA YA CARGADO
     * =========================================================
     */
    public function obtenerResultadoHematologiaYaCargado(
        $autorizacion,
        $procedimientoId = 257
    ) {
        $sql = "
            SELECT
                e.id_examen,
                e.estado AS estado_examen,
                e.procedimientoId,

                p.id_parametro,
                p.nombre AS parametro,
                p.metodo,
                p.codigo_maquina,

                r.id_resultado,
                r.resultado,
                r.estado AS estado_resultado

            FROM facturas f

            INNER JOIN examenes e
                ON e.facturaId = f.id_factura

            INNER JOIN resultados r
                ON r.examenId = e.id_examen

            INNER JOIN parametros p
                ON p.id_parametro = r.parametroId

            WHERE TRIM(
                    f.autorizacion
                  ) =
                  TRIM(
                    :autorizacion
                  )

              AND e.procedimientoId =
                  :procedimientoIdExamen

              AND p.procedimientoId =
                  :procedimientoIdParametro

              AND p.estado =
                  'Activo'

              AND p.metodo =
                  'Automatico'

              AND p.codigo_maquina IS NOT NULL

              AND TRIM(
                    p.codigo_maquina
                  ) <> ''

              AND r.estado =
                  'Finalizado'

              AND TRIM(
                    COALESCE(
                        r.resultado,
                        ''
                    )
                  ) <> ''

            ORDER BY
                r.id_resultado DESC

            LIMIT 1
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            ':autorizacion' =>
                trim((string)$autorizacion),

            ':procedimientoIdExamen' =>
                (int)$procedimientoId,

            ':procedimientoIdParametro' =>
                (int)$procedimientoId
        ]);

        $resultado = $stmt->fetch(
            PDO::FETCH_ASSOC
        );

        return $resultado;
    }


    /*
     * =========================================================
     * VERIFICAR RESULTADOS AUTOMÁTICOS COMPLETOS
     * =========================================================
     */
    public function verificarResultadosAutomaticosCompletos(
        $idExamen,
        $procedimientoId
    ) {

        $sqlParametros = "
            SELECT COUNT(*)

            FROM parametros

            WHERE procedimientoId =
                  :procedimientoId

              AND estado =
                  'Activo'

              AND metodo =
                  'Automatico'

              AND codigo_maquina IS NOT NULL

              AND TRIM(
                    codigo_maquina
                  ) <> ''
        ";

        $stmtParametros =
            $this->db->prepare(
                $sqlParametros
            );

        $stmtParametros->execute([
            ':procedimientoId' =>
                $procedimientoId
        ]);

        $totalParametros =
            (int)$stmtParametros->fetchColumn();


        if ($totalParametros <= 0) {
            return false;
        }


        $sqlResultados = "
            SELECT COUNT(*)

            FROM resultados r

            INNER JOIN parametros pa
                ON pa.id_parametro =
                   r.parametroId

            WHERE r.examenId =
                  :idExamen

              AND pa.procedimientoId =
                  :procedimientoId

              AND pa.estado =
                  'Activo'

              AND pa.metodo =
                  'Automatico'

              AND pa.codigo_maquina IS NOT NULL

              AND TRIM(
                    pa.codigo_maquina
                  ) <> ''

              AND r.estado =
                  'Finalizado'

              AND TRIM(
                    COALESCE(
                        r.resultado,
                        ''
                    )
                  ) <> ''
        ";

        $stmtResultados =
            $this->db->prepare(
                $sqlResultados
            );

        $stmtResultados->execute([
            ':idExamen' =>
                $idExamen,

            ':procedimientoId' =>
                $procedimientoId
        ]);

        $totalResultados =
            (int)$stmtResultados->fetchColumn();


        return
            $totalResultados >=
            $totalParametros;
    }


    /*
     * =========================================================
     * VERIFICAR SI EL RESULTADO DE MÁQUINA YA FUE CARGADO
     * =========================================================
     */
    public function obtenerResultadoMaquinaYaCargado(
        $autorizacion,
        $codigoMaquina
    ) {
        $sql = "
            SELECT
                e.id_examen,
                e.estado AS estado_examen,
                e.procedimientoId,

                p.id_parametro,
                p.nombre AS parametro,
                p.metodo,
                p.codigo_maquina,

                r.id_resultado,
                r.resultado,
                r.estado AS estado_resultado

            FROM facturas f

            INNER JOIN examenes e
                ON e.facturaId = f.id_factura

            INNER JOIN resultados r
                ON r.examenId = e.id_examen

            INNER JOIN parametros p
                ON p.id_parametro = r.parametroId

            WHERE TRIM(
                    f.autorizacion
                  ) =
                  TRIM(
                    :autorizacion
                  )

              AND p.estado =
                  'Activo'

              AND p.metodo =
                  'Automatico'

              AND TRIM(
                    p.codigo_maquina
                  ) =
                  TRIM(
                    :codigo_maquina
                  )

              AND r.estado =
                  'Finalizado'

            ORDER BY
                e.id_examen DESC

            LIMIT 1
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            ':autorizacion' =>
                $autorizacion,

            ':codigo_maquina' =>
                $codigoMaquina
        ]);

        return $stmt->fetch(
            PDO::FETCH_ASSOC
        );
    }


    /*
     * =========================================================
     * OBTENER INFORMACIÓN PARA IMPRIMIR RESULTADO
     * =========================================================
     */
    public function obtenerResultadoParaImprimir(
        $idExamen
    ) {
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

                /*
                 * DATOS ADICIONALES DEL PACIENTE
                 */
                p.fecha_nacimiento,
                p.sexo,
                p.telefono,
                p.direccion,
                p.tipo_paciente,

                /*
                 * EPS DEL PACIENTE
                 */
                p.epsId,
                eps.nombre AS eps_nombre,

                /*
                 * CONTRATO
                 */
                c.id_contrato,
                c.nombre AS contrato_nombre,

                /*
                 * EMPRESA ASOCIADA AL CONTRATO
                 */
                c.empresaId,
                emp.nombre AS empresa_nombre,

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

            LEFT JOIN eps
                ON eps.id_eps = p.epsId

            LEFT JOIN contratos c
                ON c.id_contrato = f.contratoId

            LEFT JOIN empresas emp
                ON emp.id_empresa = c.empresaId

            INNER JOIN procedimientos pr
                ON pr.id_procedimiento = e.procedimientoId

            LEFT JOIN cups cu
                ON cu.id_cups = pr.cupsId

            LEFT JOIN areas a
                ON a.id_area = pr.areaId

            LEFT JOIN sedes s
                ON s.id_sede = f.sedeId

            WHERE e.id_examen = :id_examen

            LIMIT 1
        ";

        $stmt =
            $this->db->prepare($sql);

        $stmt->execute([
            ':id_examen' =>
                $idExamen
        ]);

        return $stmt->fetch(
            PDO::FETCH_ASSOC
        );
    }


    /*
     * =========================================================
     * OBTENER RESULTADOS PARA EL INFORME
     * =========================================================
     */
    public function obtenerResultadosParaImprimir(
        $idExamen
    ) {
        $sql = "
            SELECT
                r.id_resultado,
                r.resultado,
                r.estado,
                r.examenId,
                r.parametroId,
                r.autorizacion,
                r.codigo_maquina,

                pa.nombre AS parametro_nombre,
                pa.metodo,
                pa.unidad,
                pa.valor_referencia,
                pa.procedimientoId,
                pa.tipo_parametroId,

                tp.nombre AS tipo_parametro_nombre,

                pr.areaId,

                a.nombre AS area_nombre,

                pr.tecnica

            FROM resultados r

            INNER JOIN parametros pa
                ON pa.id_parametro = r.parametroId

            INNER JOIN procedimientos pr
                ON pr.id_procedimiento = pa.procedimientoId

            LEFT JOIN tipo_parametros tp
                ON tp.id_tipo_parametro =
                   pa.tipo_parametroId

            LEFT JOIN areas a
                ON a.id_area = pr.areaId

            WHERE r.examenId = :id_examen

              AND r.estado = 'Finalizado'

            ORDER BY
                COALESCE(
                    pa.tipo_parametroId,
                    999999
                ) ASC,

                pa.id_parametro ASC
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            ':id_examen' =>
                $idExamen
        ]);

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }


    /*
     * =========================================================
     * OBTENER EXÁMENES COMPLETOS POR AUTORIZACIÓN
     * =========================================================
     */
    public function obtenerExamenesParaImprimirPorAutorizacion(
        $autorizacion
    ) {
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

                /*
                 * DATOS ADICIONALES DEL PACIENTE
                 */
                p.fecha_nacimiento,
                p.sexo,
                p.telefono,
                p.direccion,
                p.tipo_paciente,

                /*
                 * EPS DEL PACIENTE
                 */
                p.epsId,
                eps.nombre AS eps_nombre,

                /*
                 * CONTRATO
                 */
                c.id_contrato,
                c.nombre AS contrato_nombre,

                /*
                 * EMPRESA ASOCIADA AL CONTRATO
                 */
                c.empresaId,
                emp.nombre AS empresa_nombre,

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
                ON f.id_factura =
                   e.facturaId

            INNER JOIN pacientes p
                ON p.id_paciente =
                   f.pacienteId

            LEFT JOIN eps
                ON eps.id_eps =
                   p.epsId

            LEFT JOIN contratos c
                ON c.id_contrato =
                   f.contratoId

            LEFT JOIN empresas emp
                ON emp.id_empresa =
                   c.empresaId

            INNER JOIN procedimientos pr
                ON pr.id_procedimiento =
                   e.procedimientoId

            LEFT JOIN cups cu
                ON cu.id_cups =
                   pr.cupsId

            LEFT JOIN areas a
                ON a.id_area =
                   pr.areaId

            LEFT JOIN sedes s
                ON s.id_sede =
                   f.sedeId

            WHERE TRIM(
                    f.autorizacion
                  ) =
                  TRIM(
                    :autorizacion
                  )

              AND
              (
                    e.estado =
                    'Analisis_Completo'

                    OR EXISTS
                    (
                        SELECT 1

                        FROM resultados r_examen

                        WHERE r_examen.examenId =
                              e.id_examen

                          AND r_examen.estado =
                              'Finalizado'
                    )
              )

            ORDER BY
                e.id_examen ASC
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            ':autorizacion' =>
                trim((string)$autorizacion)
        ]);

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }


    /*
     * =========================================================
     * OBTENER TODOS LOS RESULTADOS DE UNA AUTORIZACIÓN
     * =========================================================
     */
    public function obtenerResultadosParaImprimirPorAutorizacion(
        $autorizacion
    ) {
        $sql = "
            SELECT
                r.id_resultado,
                r.resultado,
                r.estado,
                r.examenId,
                r.parametroId,
                r.autorizacion,
                r.codigo_maquina,

                pa.nombre AS parametro_nombre,
                pa.metodo,
                pa.unidad,
                pa.valor_referencia,
                pa.procedimientoId,
                pa.tipo_parametroId,

                tp.nombre AS tipo_parametro_nombre,

                pr.areaId,

                a.nombre AS area_nombre,

                pr.tecnica,

                /*
                 * CUPS DEL PROCEDIMIENTO
                 */
                pr.cupsId,

                cu.codigo AS codigo_cups,
                cu.nombre AS nombre_cups

            FROM resultados r

            INNER JOIN examenes e
                ON e.id_examen = r.examenId

            INNER JOIN facturas f
                ON f.id_factura = e.facturaId

            INNER JOIN parametros pa
                ON pa.id_parametro = r.parametroId

            INNER JOIN procedimientos pr
                ON pr.id_procedimiento = pa.procedimientoId

            LEFT JOIN tipo_parametros tp
                ON tp.id_tipo_parametro =
                   pa.tipo_parametroId

            LEFT JOIN areas a
                ON a.id_area = pr.areaId

            LEFT JOIN cups cu
                ON cu.id_cups = pr.cupsId

            WHERE TRIM(f.autorizacion) =
                  TRIM(:autorizacion)

              AND r.estado =
                  'Finalizado'

            ORDER BY
                e.id_examen ASC,

                COALESCE(
                    pa.tipo_parametroId,
                    999999
                ) ASC,

                pa.id_parametro ASC
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            ':autorizacion' =>
                trim((string)$autorizacion)
        ]);

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }


    /*
     * =========================================================
     * OBTENER GERENTE ACTIVA PARA FIRMA DEL INFORME
     * =========================================================
     */
    public function obtenerGerenteActiva()
    {
        $sql = "
            SELECT
                id_usuario,
                tipo_identificacion,
                identificacion,
                nombre,
                cargo,
                firma

            FROM usuarios

            WHERE estado = 'Activo'

              AND LOWER(
                    TRIM(cargo)
                  ) = 'gerente'

            ORDER BY
                id_usuario ASC

            LIMIT 1
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute();

        return $stmt->fetch(
            PDO::FETCH_ASSOC
        );
    }


    /*
     * =========================================================
     * PORTAL DEL PACIENTE
     * OBTENER EXÁMENES DEL PACIENTE AUTENTICADO
     * =========================================================
     *
     * ESTE MÉTODO ES EXCLUSIVO DEL PORTAL DEL PACIENTE.
     *
     * IMPORTANTE:
     *
     * El controlador debe obtener el id_paciente desde:
     *
     *     $_SESSION['portal_paciente_id']
     *
     * Nunca desde un valor enviado libremente por el navegador.
     *
     * La relación de seguridad es:
     *
     *     examenes
     *          ↓
     *     facturas
     *          ↓
     *     pacientes
     *
     * y se valida directamente:
     *
     *     f.pacienteId = :idPaciente
     *
     * =========================================================
     */
    /*
 * =========================================================
 * PORTAL DEL PACIENTE
 * OBTENER EXÁMENES DEL PACIENTE AUTENTICADO
 * =========================================================
 *
 * ESTE MÉTODO ES EXCLUSIVO DEL PORTAL DEL PACIENTE.
 *
 * IMPORTANTE:
 *
 * El controlador debe obtener el id_paciente desde:
 *
 *     $_SESSION['portal_paciente_id']
 *
 * Nunca desde un valor enviado libremente por el navegador.
 *
 * La relación de seguridad es:
 *
 *     examenes
 *          ↓
 *     facturas
 *          ↓
 *     pacientes
 *
 * y se valida directamente:
 *
 *     f.pacienteId = :idPaciente
 *
 * =========================================================
 */
public function obtenerExamenesPaciente(
    $idPaciente
) {
    $sql = "
        SELECT
            e.id_examen,
            e.cantidad,
            e.precio,
            e.fecha_muestra,
            e.fecha_analisis,
            e.fecha_resultado,
            e.estado,
            e.estado_pago,
            e.observacion,
            e.resultado_pdf,
            e.procedimientoId,
            e.facturaId,

            f.autorizacion,
            f.fecha AS fecha_factura,

            p.id_paciente,
            p.identificacion,
            p.tipo_identificacion,
            p.nombres AS paciente_nombre,

            pr.id_procedimiento,
            pr.resultado_laboratorio,
            pr.tecnica,
            pr.areaId,

            cu.codigo AS codigo_cups,
            cu.nombre AS nombre_cups,
            cu.nombre AS examen_nombre,

            a.nombre AS area_nombre,

            CASE
                WHEN e.resultado_pdf IS NOT NULL
                 AND TRIM(e.resultado_pdf) <> ''
                THEN 1
                ELSE 0
            END AS tiene_pdf

        FROM examenes e

        INNER JOIN facturas f
            ON f.id_factura =
               e.facturaId

        INNER JOIN pacientes p
            ON p.id_paciente =
               f.pacienteId

        INNER JOIN procedimientos pr
            ON pr.id_procedimiento =
               e.procedimientoId

        LEFT JOIN cups cu
            ON cu.id_cups =
               pr.cupsId

        LEFT JOIN areas a
            ON a.id_area =
               pr.areaId

        WHERE f.pacienteId =
              :idPaciente

          AND
          (
                e.estado =
                'Analisis_Completo'

                OR EXISTS
                (
                    SELECT 1

                    FROM resultados r

                    WHERE r.examenId =
                          e.id_examen

                      AND r.estado =
                          'Finalizado'

                      AND TRIM(
                            COALESCE(
                                r.resultado,
                                ''
                            )
                          ) <> ''
                )
          )

        ORDER BY
            COALESCE(
                f.fecha,
                e.fecha_resultado,
                e.fecha_analisis,
                e.fecha_muestra
            ) DESC,

            f.id_factura DESC,

            e.id_examen DESC
    ";

    $stmt =
        $this->db->prepare(
            $sql
        );

    $stmt->execute([
        ':idPaciente' =>
            (int)$idPaciente
    ]);

    return $stmt->fetchAll(
        PDO::FETCH_ASSOC
    );
}


    /*
     * =========================================================
     * PORTAL DEL PACIENTE
     * OBTENER UN EXAMEN ESPECÍFICO
     * =========================================================
     *
     * La consulta valida simultáneamente:
     *
     *     id_examen
     *
     * y
     *
     *     pacienteId
     *
     * Por lo tanto, conocer el id_examen de otro paciente
     * no permite acceder a él.
     *
     * =========================================================
     */
    public function obtenerExamenPaciente(
        $idExamen,
        $idPaciente
    ) {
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
                p.fecha_nacimiento,
                p.sexo,
                p.telefono,
                p.direccion,
                p.tipo_paciente,

                p.epsId,
                eps.nombre AS eps_nombre,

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
                ON f.id_factura =
                   e.facturaId

            INNER JOIN pacientes p
                ON p.id_paciente =
                   f.pacienteId

            LEFT JOIN eps
                ON eps.id_eps =
                   p.epsId

            INNER JOIN procedimientos pr
                ON pr.id_procedimiento =
                   e.procedimientoId

            LEFT JOIN cups cu
                ON cu.id_cups =
                   pr.cupsId

            LEFT JOIN areas a
                ON a.id_area =
                   pr.areaId

            LEFT JOIN sedes s
                ON s.id_sede =
                   f.sedeId

            WHERE e.id_examen =
                  :idExamen

              AND f.pacienteId =
                  :idPaciente

              AND
              (
                    e.estado =
                    'Analisis_Completo'

                    OR EXISTS
                    (
                        SELECT 1

                        FROM resultados r

                        WHERE r.examenId =
                              e.id_examen

                          AND r.estado =
                              'Finalizado'

                          AND TRIM(
                                COALESCE(
                                    r.resultado,
                                    ''
                                )
                              ) <> ''
                    )
              )

            LIMIT 1
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            ':idExamen' =>
                (int)$idExamen,

            ':idPaciente' =>
                (int)$idPaciente
        ]);

        return $stmt->fetch(
            PDO::FETCH_ASSOC
        );
    }


    /*
     * =========================================================
     * PORTAL DEL PACIENTE
     * OBTENER RESULTADOS DE UN EXAMEN
     * =========================================================
     *
     * La consulta valida:
     *
     *     examenId
     *
     * y además:
     *
     *     f.pacienteId
     *
     * Esto evita que un paciente pueda consultar resultados
     * pertenecientes a otro paciente.
     *
     * =========================================================
     */
    public function obtenerResultadosPaciente(
        $idExamen,
        $idPaciente
    ) {
        $sql = "
            SELECT
                r.id_resultado,
                r.resultado,
                r.estado,
                r.examenId,
                r.parametroId,
                r.autorizacion,
                r.codigo_maquina,

                pa.nombre AS parametro_nombre,
                pa.metodo,
                pa.unidad,
                pa.valor_referencia,
                pa.procedimientoId,
                pa.tipo_parametroId,

                tp.nombre AS tipo_parametro_nombre,

                pr.areaId,

                a.nombre AS area_nombre,

                pr.tecnica

            FROM resultados r

            INNER JOIN examenes e
                ON e.id_examen =
                   r.examenId

            INNER JOIN facturas f
                ON f.id_factura =
                   e.facturaId

            INNER JOIN parametros pa
                ON pa.id_parametro =
                   r.parametroId

            INNER JOIN procedimientos pr
                ON pr.id_procedimiento =
                   pa.procedimientoId

            LEFT JOIN tipo_parametros tp
                ON tp.id_tipo_parametro =
                   pa.tipo_parametroId

            LEFT JOIN areas a
                ON a.id_area =
                   pr.areaId

            WHERE r.examenId =
                  :idExamen

              AND f.pacienteId =
                  :idPaciente

              AND r.estado =
                  'Finalizado'

              AND TRIM(
                    COALESCE(
                        r.resultado,
                        ''
                    )
                  ) <> ''

            ORDER BY
                COALESCE(
                    pa.tipo_parametroId,
                    999999
                ) ASC,

                pa.id_parametro ASC
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            ':idExamen' =>
                (int)$idExamen,

            ':idPaciente' =>
                (int)$idPaciente
        ]);

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }


    /*
     * =========================================================
     * PORTAL DEL PACIENTE
     * OBTENER INFORMACIÓN DEL PDF
     * =========================================================
     *
     * IMPORTANTE:
     *
     * No se devuelve solamente el nombre del archivo buscando
     * por id_examen.
     *
     * También se verifica que el examen pertenezca al paciente.
     *
     * El controlador podrá utilizar el resultado de este método
     * para entregar el archivo únicamente al paciente autorizado.
     *
     * =========================================================
     */
    public function obtenerResultadoPdfPaciente(
        $idExamen,
        $idPaciente
    ) {
        $sql = "
            SELECT
                e.id_examen,
                e.resultado_pdf,
                e.estado,
                e.fecha_resultado,

                f.autorizacion,

                p.id_paciente,
                p.identificacion,
                p.nombres AS paciente_nombre

            FROM examenes e

            INNER JOIN facturas f
                ON f.id_factura =
                   e.facturaId

            INNER JOIN pacientes p
                ON p.id_paciente =
                   f.pacienteId

            WHERE e.id_examen =
                  :idExamen

              AND f.pacienteId =
                  :idPaciente

              AND
              (
                    e.estado =
                    'Analisis_Completo'

                    OR EXISTS
                    (
                        SELECT 1

                        FROM resultados r

                        WHERE r.examenId =
                              e.id_examen

                          AND r.estado =
                              'Finalizado'

                          AND TRIM(
                                COALESCE(
                                    r.resultado,
                                    ''
                                )
                              ) <> ''
                    )
              )

              AND e.resultado_pdf IS NOT NULL

              AND TRIM(
                    e.resultado_pdf
                  ) <> ''

            LIMIT 1
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            ':idExamen' =>
                (int)$idExamen,

            ':idPaciente' =>
                (int)$idPaciente
        ]);

        return $stmt->fetch(
            PDO::FETCH_ASSOC
        );
    }
	
	    /*
     * =========================================================
     * OBTENER EXÁMENES PARA PDF DE AUTORIZACIÓN DEL PACIENTE
     * =========================================================
     *
     * Igual que obtenerExamenesParaImprimirPorAutorizacion(),
     * pero restringido obligatoriamente al paciente de sesión.
     *
     * Esto evita que un paciente pueda consultar mediante la URL
     * una autorización perteneciente a otro paciente.
     *
     * =========================================================
     */
    public function obtenerExamenesParaImprimirPorAutorizacionPaciente(
        $autorizacion,
        $idPaciente
    ) {
        try {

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
                    e.observacion,
                    e.resultado_pdf,
                    e.procedimientoId,
                    e.facturaId,

                    f.id_factura,
                    f.autorizacion,
                    f.via_ingreso,
                    f.fecha AS fecha_factura,
                    f.total AS total_factura,
                    f.estado AS estado_factura,
                    f.pacienteId,

                    p.id_paciente,
                    p.identificacion,
                    p.tipo_identificacion,
                    p.nombres AS paciente_nombre,
                    p.fecha_nacimiento,
                    p.sexo,
                    p.telefono,
                    p.direccion,
                    p.email,
                    p.tipo_paciente,
                    p.epsId,

                    eps.nombre AS eps_nombre,

                    c.id_contrato,
                    c.nombre AS contrato_nombre,
                    c.empresaId,

                    emp.nombre AS empresa_nombre,

                    pr.id_procedimiento,
                    sv.nombre AS procedimientoNombre,
                    sv.nombre AS procedimiento_nombre,
                    pr.estado AS estado_procedimiento,
                    pr.resultado_laboratorio,
                    pr.tecnica,
                    pr.servicioId,
                    pr.finalidadId,
                    pr.cupsId,
                    pr.areaId,

                    cu.codigo AS cups,
                    cu.codigo AS codigo_cups,
                    cu.nombre AS cups_nombre,
                    cu.nombre AS nombre_cups,
                    cu.nombre AS examen_nombre,

                    a.nombre AS area_nombre,

                    s.nombre AS sede_nombre

                FROM examenes e

                INNER JOIN facturas f
                    ON f.id_factura = e.facturaId

                INNER JOIN pacientes p
                    ON p.id_paciente = f.pacienteId

                LEFT JOIN eps
                    ON eps.id_eps = p.epsId

                LEFT JOIN contratos c
                    ON c.id_contrato = f.contratoId

                LEFT JOIN empresas emp
                    ON emp.id_empresa = c.empresaId

                INNER JOIN procedimientos pr
                    ON pr.id_procedimiento = e.procedimientoId

                LEFT JOIN servicios sv
                    ON sv.id_servicio = pr.servicioId

                LEFT JOIN cups cu
                    ON cu.id_cups = pr.cupsId

                LEFT JOIN areas a
                    ON a.id_area = pr.areaId

                LEFT JOIN sedes s
                    ON s.id_sede = f.sedeId

                WHERE
                    TRIM(f.autorizacion) =
                    TRIM(:autorizacion)

                    AND f.pacienteId =
                    :idPaciente

                    AND
                    (
                        e.estado = 'Analisis_Completo'

                        OR EXISTS (
                            SELECT 1
                            FROM resultados r
                            WHERE r.examenId = e.id_examen
                              AND r.estado = 'Finalizado'
                              AND TRIM(COALESCE(r.resultado, '')) <> ''
                        )
                    )

                ORDER BY
                    e.id_examen ASC
            ";

            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(
                ':autorizacion',
                trim((string)$autorizacion),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':idPaciente',
                (int)$idPaciente,
                PDO::PARAM_INT
            );

            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {

            $this->ultimoError = $e->getMessage();

            error_log(
                'Error obteniendo exámenes para PDF de autorización del paciente: ' .
                $e->getMessage()
            );

            return [];
        }
    }


    /*
     * =========================================================
     * OBTENER RESULTADOS PARA PDF DE AUTORIZACIÓN DEL PACIENTE
     * =========================================================
     *
     * Igual que obtenerResultadosParaImprimirPorAutorizacion(),
     * pero restringido obligatoriamente al paciente.
     *
     * =========================================================
     */
    public function obtenerResultadosParaImprimirPorAutorizacionPaciente(
        $autorizacion,
        $idPaciente
    ) {
        try {

            $sql = "
                SELECT
                    r.*,

                    e.id_examen,
                    e.procedimientoId,

                    f.id_factura,
                    f.autorizacion,
                    f.pacienteId,

                    pa.id_parametro,
                    pa.nombre AS parametro_nombre,
                    pa.unidad,
                    pa.valor_referencia,

                    pr.id_procedimiento,
                    sv.nombre AS procedimiento_nombre,

                    tp.id_tipo_parametro AS tipo_parametroId,
                    tp.nombre AS tipo_parametro_nombre,

                    a.nombre AS area_nombre,

                    cu.codigo AS cups,
                    cu.nombre AS cups_nombre

                FROM resultados r

                INNER JOIN examenes e
                    ON e.id_examen = r.examenId

                INNER JOIN facturas f
                    ON f.id_factura = e.facturaId

                INNER JOIN parametros pa
                    ON pa.id_parametro = r.parametroId

                INNER JOIN procedimientos pr
                    ON pr.id_procedimiento = e.procedimientoId

                LEFT JOIN servicios sv
                    ON sv.id_servicio = pr.servicioId

                LEFT JOIN tipo_parametros tp
                    ON tp.id_tipo_parametro = pa.tipo_parametroId

                LEFT JOIN areas a
                    ON a.id_area = pr.areaId

                LEFT JOIN cups cu
                    ON cu.id_cups = pr.cupsId

                WHERE
                    TRIM(f.autorizacion) =
                    TRIM(:autorizacion)

                    AND f.pacienteId =
                    :idPaciente

                    AND r.estado =
                    'Finalizado'

                ORDER BY
                    e.id_examen ASC,
                    tp.id_tipo_parametro ASC,
                    pa.id_parametro ASC
            ";

            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(
                ':autorizacion',
                trim((string)$autorizacion),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':idPaciente',
                (int)$idPaciente,
                PDO::PARAM_INT
            );

            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {

            $this->ultimoError = $e->getMessage();

            error_log(
                'Error obteniendo resultados para PDF de autorización del paciente: ' .
                $e->getMessage()
            );

            return [];
        }
    }

}