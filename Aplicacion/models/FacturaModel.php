<?php

require_once __DIR__ . '/../core/Model.php';

class FacturaModel extends Model
{
    /*
    |--------------------------------------------------------------------------
    | BUSCAR PACIENTES
    |--------------------------------------------------------------------------
    */

    public function buscarPacientes($buscar = '', $limite = 20)
    {
        $sql = "
            SELECT
                p.id_paciente,
                p.tipo_identificacion,
                p.identificacion,
                p.identificacion AS documento,
                p.nombres,
                p.nombres AS paciente_nombre,
                p.telefono,
                p.estado
            FROM pacientes p
            WHERE p.estado = 'Activo'
        ";

        $parametros = [];

        if (trim($buscar) !== '') {

            $sql .= "
                AND (
                    p.identificacion LIKE :identificacion
                    OR p.nombres LIKE :nombres
                    OR p.telefono LIKE :telefono
                )
            ";

            $texto = '%' . trim($buscar) . '%';

            $parametros[':identificacion'] = $texto;
            $parametros[':nombres'] = $texto;
            $parametros[':telefono'] = $texto;
        }

        $sql .= "
            ORDER BY p.nombres ASC
            LIMIT :limite
        ";

        $stmt = $this->db->prepare($sql);

        foreach ($parametros as $parametro => $valor) {
            $stmt->bindValue(
                $parametro,
                $valor,
                PDO::PARAM_STR
            );
        }

        $stmt->bindValue(
            ':limite',
            (int)$limite,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /*
    |--------------------------------------------------------------------------
    | OBTENER PACIENTE POR ID
    |--------------------------------------------------------------------------
    */

    public function obtenerPaciente($idPaciente)
    {
        $sql = "
            SELECT
                p.id_paciente,
                p.tipo_identificacion,
                p.identificacion,
                p.identificacion AS documento,
                p.nombres,
                p.nombres AS paciente_nombre,
                p.telefono,
                p.email,
                p.estado
            FROM pacientes p
            WHERE p.id_paciente = :id_paciente
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':id_paciente',
            (int)$idPaciente,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    /*
    |--------------------------------------------------------------------------
    | OBTENER CONTRATOS DISPONIBLES PARA FACTURAR
    |--------------------------------------------------------------------------
    */

    public function obtenerContratosDisponibles($buscar = '')
    {
        $sql = "
            SELECT
                c.id_contrato,
                c.nombre,
                c.fecha_inicio,
                c.fecha_fin,
                c.estado,
                c.empresaId,

                e.id_empresa,
                e.nombre AS empresa_nombre,
                e.codigo AS empresa_codigo,
                e.sigla AS empresa_sigla

            FROM contratos c

            INNER JOIN empresas e
                ON e.id_empresa = c.empresaId

            WHERE c.estado = 'Activo'

              AND c.fecha_inicio <= '2026-12-31'

              AND c.fecha_fin >= '2026-01-01'
        ";

        $parametros = [];

        if (trim($buscar) !== '') {

            $sql .= "
                AND (
                    c.nombre LIKE :buscar_nombre
                    OR e.nombre LIKE :buscar_empresa
                    OR e.sigla LIKE :buscar_sigla
                )
            ";

            $texto = '%' . trim($buscar) . '%';

            $parametros[':buscar_nombre'] = $texto;
            $parametros[':buscar_empresa'] = $texto;
            $parametros[':buscar_sigla'] = $texto;
        }

        $sql .= "
            ORDER BY c.nombre ASC
        ";

        $stmt = $this->db->prepare($sql);

        foreach ($parametros as $parametro => $valor) {

            $stmt->bindValue(
                $parametro,
                $valor,
                PDO::PARAM_STR
            );
        }

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /*
    |--------------------------------------------------------------------------
    | OBTENER CONTRATO POR ID
    |--------------------------------------------------------------------------
    */

    public function obtenerContrato($idContrato)
    {
        $sql = "
            SELECT
                c.id_contrato,
                c.nombre,
                c.fecha_inicio,
                c.fecha_fin,
                c.estado,
                c.empresaId,

                e.id_empresa,
                e.nombre AS empresa_nombre,
                e.codigo AS empresa_codigo,
                e.sigla AS empresa_sigla

            FROM contratos c

            INNER JOIN empresas e
                ON e.id_empresa = c.empresaId

            WHERE c.id_contrato = :id_contrato

            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':id_contrato',
            (int)$idContrato,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    /*
    |--------------------------------------------------------------------------
    | PROCEDIMIENTOS DISPONIBLES SEGÚN EL CONTRATO
    |--------------------------------------------------------------------------
    */

    public function obtenerProcedimientosContrato(
        $idContrato,
        $buscar = '',
        $limite = 100
    ) {

        $sql = "
            SELECT
                a.id_acuerdo,
                a.contratoId,
                a.procedimientoId,
                a.precio AS precio_contrato,
                a.iva,

                p.id_procedimiento,
                p.estado AS estado_procedimiento,
                p.resultado_laboratorio,
                p.tecnica,
                p.precio AS precio_procedimiento,

                c.id_cups,
                c.codigo AS codigo_cups,
                c.nombre AS nombre_cups,
                c.nombre AS nombre,
                c.nombre AS procedimiento_nombre,
                c.descripcion AS descripcion_cups,

                co.id_contrato,
                co.nombre AS contrato_nombre

            FROM acuerdos a

            INNER JOIN procedimientos p
                ON p.id_procedimiento = a.procedimientoId

            INNER JOIN cups c
                ON c.id_cups = p.cupsId

            INNER JOIN contratos co
                ON co.id_contrato = a.contratoId

            WHERE a.contratoId = :contratoId
              AND a.estado = 'Activo'
              AND p.estado = 'Activo'
        ";

        $parametros = [
            ':contratoId' => (int)$idContrato
        ];

        if (trim($buscar) !== '') {

            $sql .= "
                AND (
                    c.codigo LIKE :buscar_codigo
                    OR c.nombre LIKE :buscar_nombre
                    OR c.descripcion LIKE :buscar_descripcion
                    OR CAST(p.id_procedimiento AS CHAR) LIKE :buscar_procedimiento
                )
            ";

            $texto = '%' . trim($buscar) . '%';

            $parametros[':buscar_codigo'] = $texto;
            $parametros[':buscar_nombre'] = $texto;
            $parametros[':buscar_descripcion'] = $texto;
            $parametros[':buscar_procedimiento'] = $texto;
        }

        $sql .= "
            ORDER BY c.nombre ASC
            LIMIT :limite
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':contratoId',
            (int)$idContrato,
            PDO::PARAM_INT
        );

        if (isset($parametros[':buscar_codigo'])) {

            $stmt->bindValue(
                ':buscar_codigo',
                $parametros[':buscar_codigo'],
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':buscar_nombre',
                $parametros[':buscar_nombre'],
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':buscar_descripcion',
                $parametros[':buscar_descripcion'],
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':buscar_procedimiento',
                $parametros[':buscar_procedimiento'],
                PDO::PARAM_STR
            );
        }

        $stmt->bindValue(
            ':limite',
            (int)$limite,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /*
    |--------------------------------------------------------------------------
    | OBTENER UN PROCEDIMIENTO DE UN CONTRATO
    |--------------------------------------------------------------------------
    */

    public function obtenerProcedimientoContrato(
        $idContrato,
        $idProcedimiento
    ) {

        $sql = "
            SELECT
                a.id_acuerdo,
                a.contratoId,
                a.procedimientoId,
                a.precio AS precio_contrato,
                a.iva,

                p.id_procedimiento,
                p.estado AS estado_procedimiento,
                p.resultado_laboratorio,
                p.tecnica,

                c.id_cups,
                c.codigo AS codigo_cups,
                c.nombre AS nombre_cups,
                c.nombre AS nombre,
                c.nombre AS procedimiento_nombre,
                c.descripcion AS descripcion_cups,

                co.id_contrato,
                co.nombre AS contrato_nombre

            FROM acuerdos a

            INNER JOIN procedimientos p
                ON p.id_procedimiento = a.procedimientoId

            INNER JOIN cups c
                ON c.id_cups = p.cupsId

            INNER JOIN contratos co
                ON co.id_contrato = a.contratoId

            WHERE a.contratoId = :contratoId
              AND a.procedimientoId = :procedimientoId
              AND a.estado = 'Activo'
              AND p.estado = 'Activo'

            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':contratoId',
            (int)$idContrato,
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':procedimientoId',
            (int)$idProcedimiento,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    /*
    |--------------------------------------------------------------------------
    | CREAR FACTURA
    |--------------------------------------------------------------------------
    */

    public function crearFactura($datos)
    {
        try {

            $this->db->beginTransaction();

            $contrato = $this->obtenerContrato(
                (int)$datos['contratoId']
            );

            if (!$contrato) {
                throw new Exception(
                    'El contrato seleccionado no existe.'
                );
            }

            if (
                empty($contrato['id_empresa']) ||
                (int)$contrato['id_empresa'] <= 0
            ) {
                throw new Exception(
                    'El contrato no tiene una empresa asociada válida.'
                );
            }

            $idEmpresa = (int)$contrato['id_empresa'];

            $sql = "
                INSERT INTO facturas (
                    autorizacion,
                    via_ingreso,
                    fecha,
                    total,
                    estado,
                    contratoId,
                    pacienteId,
                    sedeId
                ) VALUES (
                    NULL,
                    :via_ingreso,
                    :fecha,
                    :total,
                    :estado,
                    :contratoId,
                    :pacienteId,
                    :sedeId
                )
            ";

            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(
                ':via_ingreso',
                $datos['via_ingreso']
            );

            $stmt->bindValue(
                ':fecha',
                $datos['fecha']
            );

            $stmt->bindValue(
                ':total',
                $datos['total']
            );

            $stmt->bindValue(
                ':estado',
                $datos['estado']
            );

            $stmt->bindValue(
                ':contratoId',
                (int)$datos['contratoId'],
                PDO::PARAM_INT
            );

            $stmt->bindValue(
                ':pacienteId',
                (int)$datos['pacienteId'],
                PDO::PARAM_INT
            );

            $stmt->bindValue(
                ':sedeId',
                (int)$datos['sedeId'],
                PDO::PARAM_INT
            );

            if (!$stmt->execute()) {
                throw new Exception(
                    'No fue posible crear la factura.'
                );
            }

            $idFactura = (int)$this->db->lastInsertId();

            if ($idFactura <= 0) {
                throw new Exception(
                    'No fue posible obtener el número de factura generado.'
                );
            }

            $autorizacion =
                (string)$idEmpresa .
                (string)$idFactura;

            $sqlAutorizacion = "
                UPDATE facturas
                SET autorizacion = :autorizacion
                WHERE id_factura = :id_factura
            ";

            $stmtAutorizacion =
                $this->db->prepare(
                    $sqlAutorizacion
                );

            $stmtAutorizacion->bindValue(
                ':autorizacion',
                $autorizacion,
                PDO::PARAM_STR
            );

            $stmtAutorizacion->bindValue(
                ':id_factura',
                $idFactura,
                PDO::PARAM_INT
            );

            if (!$stmtAutorizacion->execute()) {
                throw new Exception(
                    'No fue posible generar la autorización de la factura.'
                );
            }

            $this->db->commit();

            return $idFactura;

        } catch (Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }


    /*
    |--------------------------------------------------------------------------
    | CREAR FACTURA CON EXÁMENES
    |--------------------------------------------------------------------------
    |
    | Nuevo flujo:
    |
    | - Crea la factura.
    | - Obtiene el consecutivo id_factura.
    | - Genera autorización con:
    |
    |       id_empresa + id_factura
    |
    | - Valida cada procedimiento contra el contrato.
    | - Obtiene el precio real desde acuerdos.precio.
    | - Inserta los exámenes.
    | - Actualiza el total.
    |
    | Todo se ejecuta dentro de una sola transacción.
    |
    */

    public function crearFacturaConExamenes(
        $datos,
        $examenes
    ) {

        try {

            /*
            |--------------------------------------------------------------------------
            | INICIAR TRANSACCIÓN
            |--------------------------------------------------------------------------
            */

            $this->db->beginTransaction();


            /*
            |--------------------------------------------------------------------------
            | VALIDAR CONTRATO
            |--------------------------------------------------------------------------
            */

            $contrato = $this->obtenerContrato(
                (int)$datos['contratoId']
            );


            if (!$contrato) {

                throw new Exception(
                    'El contrato seleccionado no existe.'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | VALIDAR EMPRESA
            |--------------------------------------------------------------------------
            */

            if (
                empty($contrato['id_empresa']) ||
                (int)$contrato['id_empresa'] <= 0
            ) {

                throw new Exception(
                    'El contrato no tiene una empresa asociada válida.'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | ID DE LA EMPRESA
            |--------------------------------------------------------------------------
            |
            | IMPORTANTE:
            |
            | La autorización existente utiliza el ID de la empresa,
            | NO el código de la empresa.
            |
            */

            $idEmpresa =
                (int)$contrato['id_empresa'];


            /*
            |--------------------------------------------------------------------------
            | VALIDAR PACIENTE
            |--------------------------------------------------------------------------
            */

            $paciente = $this->obtenerPaciente(
                (int)$datos['pacienteId']
            );


            if (!$paciente) {

                throw new Exception(
                    'El paciente seleccionado no existe.'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | VALIDAR EXÁMENES
            |--------------------------------------------------------------------------
            */

            if (
                !is_array($examenes) ||
                empty($examenes)
            ) {

                throw new Exception(
                    'Debe seleccionar al menos un examen.'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | CREAR FACTURA
            |--------------------------------------------------------------------------
            |
            | La autorización inicialmente queda NULL porque
            | todavía no conocemos el id_factura.
            |
            */

            $sqlFactura = "
                INSERT INTO facturas (
                    autorizacion,
                    via_ingreso,
                    fecha,
                    total,
                    estado,
                    contratoId,
                    pacienteId,
                    sedeId
                ) VALUES (
                    NULL,
                    :via_ingreso,
                    :fecha,
                    :total,
                    :estado,
                    :contratoId,
                    :pacienteId,
                    :sedeId
                )
            ";


            $stmtFactura =
                $this->db->prepare(
                    $sqlFactura
                );


            $stmtFactura->bindValue(
                ':via_ingreso',
                $datos['via_ingreso']
            );


            $stmtFactura->bindValue(
                ':fecha',
                $datos['fecha']
            );


            $stmtFactura->bindValue(
                ':total',
                0
            );


            $stmtFactura->bindValue(
                ':estado',
                $datos['estado']
            );


            $stmtFactura->bindValue(
                ':contratoId',
                (int)$datos['contratoId'],
                PDO::PARAM_INT
            );


            $stmtFactura->bindValue(
                ':pacienteId',
                (int)$datos['pacienteId'],
                PDO::PARAM_INT
            );


            $stmtFactura->bindValue(
                ':sedeId',
                (int)$datos['sedeId'],
                PDO::PARAM_INT
            );


            if (!$stmtFactura->execute()) {

                throw new Exception(
                    'No fue posible crear la factura.'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | OBTENER CONSECUTIVO DE FACTURA
            |--------------------------------------------------------------------------
            */

            $idFactura =
                (int)$this->db->lastInsertId();


            if ($idFactura <= 0) {

                throw new Exception(
                    'No fue posible obtener el número de factura generado.'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | GENERAR AUTORIZACIÓN
            |--------------------------------------------------------------------------
            |
            | ESTA ES LA LÓGICA EXISTENTE:
            |
            | id_empresa + consecutivo de factura
            |
            | Ejemplo:
            |
            | id_empresa = 7
            | id_factura = 154
            |
            | autorización = 7154
            |
            */

            $autorizacion =
                (string)$idEmpresa .
                (string)$idFactura;


            $sqlAutorizacion = "
                UPDATE facturas
                SET autorizacion = :autorizacion
                WHERE id_factura = :id_factura
            ";


            $stmtAutorizacion =
                $this->db->prepare(
                    $sqlAutorizacion
                );


            $stmtAutorizacion->bindValue(
                ':autorizacion',
                $autorizacion,
                PDO::PARAM_STR
            );


            $stmtAutorizacion->bindValue(
                ':id_factura',
                $idFactura,
                PDO::PARAM_INT
            );


            if (!$stmtAutorizacion->execute()) {

                throw new Exception(
                    'No fue posible generar la autorización de la factura.'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | INSERTAR EXÁMENES
            |--------------------------------------------------------------------------
            |
            | IMPORTANTE:
            |
            | El precio enviado por el navegador NO se utiliza.
            |
            | El precio real se obtiene directamente desde:
            |
            | acuerdos.precio
            |
            |--------------------------------------------------------------------------
            */

            $sqlProcedimiento = "
                SELECT
                    a.id_acuerdo,
                    a.contratoId,
                    a.procedimientoId,
                    a.precio AS precio_contrato,
                    a.iva,

                    p.id_procedimiento,
                    p.estado AS estado_procedimiento

                FROM acuerdos a

                INNER JOIN procedimientos p
                    ON p.id_procedimiento = a.procedimientoId

                WHERE a.contratoId = :contratoId
                  AND a.procedimientoId = :procedimientoId
                  AND a.estado = 'Activo'
                  AND p.estado = 'Activo'

                LIMIT 1
            ";


            $stmtProcedimiento =
                $this->db->prepare(
                    $sqlProcedimiento
                );


            $sqlExamen = "
                INSERT INTO examenes (
                    cantidad,
                    precio,
                    estado,
                    estado_pago,
                    procedimientoId,
                    facturaId
                ) VALUES (
                    :cantidad,
                    :precio,
                    'En_Toma_de_Muestra',
                    'Pendiente_Pago',
                    :procedimientoId,
                    :facturaId
                )
            ";


            $stmtExamen =
                $this->db->prepare(
                    $sqlExamen
                );


            foreach ($examenes as $examen) {

                if (!is_array($examen)) {
                    continue;
                }


                $idProcedimiento =
                    (int)(
                        $examen['procedimientoId'] ??
                        $examen['id_procedimiento'] ??
                        0
                    );


                $cantidad =
                    (int)(
                        $examen['cantidad'] ??
                        1
                    );


                if ($idProcedimiento <= 0) {

                    throw new Exception(
                        'Uno de los procedimientos seleccionados no es válido.'
                    );
                }


                if ($cantidad <= 0) {
                    $cantidad = 1;
                }


                /*
                |--------------------------------------------------------------------------
                | OBTENER PRECIO REAL DEL ACUERDO
                |--------------------------------------------------------------------------
                */

                $stmtProcedimiento->bindValue(
                    ':contratoId',
                    (int)$datos['contratoId'],
                    PDO::PARAM_INT
                );


                $stmtProcedimiento->bindValue(
                    ':procedimientoId',
                    $idProcedimiento,
                    PDO::PARAM_INT
                );


                $stmtProcedimiento->execute();


                $procedimiento =
                    $stmtProcedimiento->fetch(
                        PDO::FETCH_ASSOC
                    );


                if (!$procedimiento) {

                    throw new Exception(
                        'El procedimiento seleccionado no pertenece al contrato o no está activo.'
                    );
                }


                /*
                |--------------------------------------------------------------------------
                | PRECIO DEL CONTRATO
                |--------------------------------------------------------------------------
                |
                | Se utiliza acuerdos.precio.
                |
                */

                $precio =
                    (float)$procedimiento['precio_contrato'];


                /*
                |--------------------------------------------------------------------------
                | INSERTAR EXAMEN
                |--------------------------------------------------------------------------
                */

                $stmtExamen->bindValue(
                    ':cantidad',
                    $cantidad,
                    PDO::PARAM_INT
                );


                $stmtExamen->bindValue(
                    ':precio',
                    $precio
                );


                $stmtExamen->bindValue(
                    ':procedimientoId',
                    $idProcedimiento,
                    PDO::PARAM_INT
                );


                $stmtExamen->bindValue(
                    ':facturaId',
                    $idFactura,
                    PDO::PARAM_INT
                );


                if (!$stmtExamen->execute()) {

                    throw new Exception(
                        'No fue posible agregar uno de los exámenes a la factura.'
                    );
                }
            }


            /*
            |--------------------------------------------------------------------------
            | VERIFICAR QUE SE HAYA INSERTADO AL MENOS UN EXAMEN
            |--------------------------------------------------------------------------
            */

            $sqlCantidadExamenes = "
                SELECT COUNT(*)
                FROM examenes
                WHERE facturaId = :facturaId
            ";


            $stmtCantidadExamenes =
                $this->db->prepare(
                    $sqlCantidadExamenes
                );


            $stmtCantidadExamenes->bindValue(
                ':facturaId',
                $idFactura,
                PDO::PARAM_INT
            );


            $stmtCantidadExamenes->execute();


            $cantidadExamenes =
                (int)$stmtCantidadExamenes->fetchColumn();


            if ($cantidadExamenes <= 0) {

                throw new Exception(
                    'No se pudo agregar ningún examen a la factura.'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | ACTUALIZAR TOTAL
            |--------------------------------------------------------------------------
            */

            $sqlTotal = "
                SELECT
                    COALESCE(
                        SUM(cantidad * precio),
                        0
                    ) AS total
                FROM examenes
                WHERE facturaId = :facturaId
            ";


            $stmtTotal =
                $this->db->prepare(
                    $sqlTotal
                );


            $stmtTotal->bindValue(
                ':facturaId',
                $idFactura,
                PDO::PARAM_INT
            );


            $stmtTotal->execute();


            $total =
                $stmtTotal->fetchColumn();


            /*
            |--------------------------------------------------------------------------
            | ACTUALIZAR FACTURA
            |--------------------------------------------------------------------------
            */

            $sqlActualizarTotal = "
                UPDATE facturas
                SET total = :total
                WHERE id_factura = :id_factura
            ";


            $stmtActualizarTotal =
                $this->db->prepare(
                    $sqlActualizarTotal
                );


            $stmtActualizarTotal->bindValue(
                ':total',
                $total
            );


            $stmtActualizarTotal->bindValue(
                ':id_factura',
                $idFactura,
                PDO::PARAM_INT
            );


            if (!$stmtActualizarTotal->execute()) {

                throw new Exception(
                    'No fue posible actualizar el total de la factura.'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | CONFIRMAR TRANSACCIÓN
            |--------------------------------------------------------------------------
            */

            $this->db->commit();


            return $idFactura;


        } catch (Throwable $e) {

            /*
            |--------------------------------------------------------------------------
            | DESHACER TODO SI OCURRE CUALQUIER ERROR
            |--------------------------------------------------------------------------
            */

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }


    /*
    |--------------------------------------------------------------------------
    | AGREGAR EXAMEN A LA FACTURA
    |--------------------------------------------------------------------------
    */

    public function agregarExamen(
        $idFactura,
        $idProcedimiento,
        $cantidad = 1
    ) {

        $sqlFactura = "
            SELECT
                id_factura,
                contratoId,
                estado
            FROM facturas
            WHERE id_factura = :id_factura
            LIMIT 1
        ";

        $stmtFactura =
            $this->db->prepare(
                $sqlFactura
            );

        $stmtFactura->bindValue(
            ':id_factura',
            (int)$idFactura,
            PDO::PARAM_INT
        );

        $stmtFactura->execute();

        $factura =
            $stmtFactura->fetch(
                PDO::FETCH_ASSOC
            );

        if (!$factura) {
            return false;
        }


        /*
        |--------------------------------------------------------------------------
        | SOLO SE PUEDE MODIFICAR UNA FACTURA PENDIENTE
        |--------------------------------------------------------------------------
        */

        if (
            ($factura['estado'] ?? '') !==
            'Pendiente_Emision'
        ) {
            return false;
        }


        $procedimiento =
            $this->obtenerProcedimientoContrato(
                $factura['contratoId'],
                $idProcedimiento
            );

        if (!$procedimiento) {
            return false;
        }

        $cantidad =
            max(
                1,
                (int)$cantidad
            );

        $precio =
            (float)$procedimiento['precio_contrato'];

        $sql = "
            INSERT INTO examenes (
                cantidad,
                precio,
                estado,
                estado_pago,
                procedimientoId,
                facturaId
            ) VALUES (
                :cantidad,
                :precio,
                'En_Toma_de_Muestra',
                'Pendiente_Pago',
                :procedimientoId,
                :facturaId
            )
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->bindValue(
            ':cantidad',
            $cantidad,
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':precio',
            $precio
        );

        $stmt->bindValue(
            ':procedimientoId',
            (int)$idProcedimiento,
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':facturaId',
            (int)$idFactura,
            PDO::PARAM_INT
        );

        if (!$stmt->execute()) {
            return false;
        }

        $this->actualizarTotalFactura(
            $idFactura
        );

        return (int)$this->db->lastInsertId();
    }


    /*
    |--------------------------------------------------------------------------
    | OBTENER EXÁMENES DE UNA FACTURA
    |--------------------------------------------------------------------------
    */

    public function obtenerExamenesFactura($idFactura)
    {
        $sql = "
            SELECT
                e.id_examen,
                e.cantidad,
                e.precio,
                e.estado,
                e.estado_pago,

                e.procedimientoId,

                p.id_procedimiento,

                c.id_cups,
                c.codigo AS codigo_cups,
                c.nombre AS nombre_cups,

                c.nombre AS procedimiento_nombre,

                co.id_contrato,
                co.nombre AS contrato_nombre

            FROM examenes e

            INNER JOIN procedimientos p
                ON p.id_procedimiento = e.procedimientoId

            INNER JOIN cups c
                ON c.id_cups = p.cupsId

            INNER JOIN facturas f
                ON f.id_factura = e.facturaId

            INNER JOIN contratos co
                ON co.id_contrato = f.contratoId

            WHERE e.facturaId = :facturaId

            ORDER BY e.id_examen ASC
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->bindValue(
            ':facturaId',
            (int)$idFactura,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }


    /*
    |--------------------------------------------------------------------------
    | ACTUALIZAR ESTADO DEL EXAMEN
    |--------------------------------------------------------------------------
    |
    | Estados permitidos:
    |
    | - Solicitado
    | - En_Toma_de_Muestra
    | - En_Proceso_de_Analisis
    |
    */

    public function actualizarEstadoExamen(
        $idExamen,
        $idFactura,
        $estado
    ) {

        $estadosPermitidos = [
            'Solicitado',
            'En_Toma_de_Muestra',
            'En_Proceso_de_Analisis'
        ];

        if (
            !in_array(
                $estado,
                $estadosPermitidos,
                true
            )
        ) {
            return false;
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDAR FACTURA
        |--------------------------------------------------------------------------
        */

        $sqlFactura = "
            SELECT
                id_factura,
                estado
            FROM facturas
            WHERE id_factura = :id_factura
            LIMIT 1
        ";

        $stmtFactura =
            $this->db->prepare(
                $sqlFactura
            );

        $stmtFactura->bindValue(
            ':id_factura',
            (int)$idFactura,
            PDO::PARAM_INT
        );

        $stmtFactura->execute();

        $factura =
            $stmtFactura->fetch(
                PDO::FETCH_ASSOC
            );

        if (!$factura) {
            return false;
        }


        /*
        |--------------------------------------------------------------------------
        | SOLO FACTURAS PENDIENTE_EMISION PUEDEN MODIFICARSE
        |--------------------------------------------------------------------------
        */

        if (
            ($factura['estado'] ?? '') !==
            'Pendiente_Emision'
        ) {
            return false;
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDAR EXAMEN
        |--------------------------------------------------------------------------
        */

        $sqlExamen = "
            SELECT
                id_examen
            FROM examenes
            WHERE id_examen = :id_examen
              AND facturaId = :facturaId
            LIMIT 1
        ";

        $stmtExamen =
            $this->db->prepare(
                $sqlExamen
            );

        $stmtExamen->bindValue(
            ':id_examen',
            (int)$idExamen,
            PDO::PARAM_INT
        );

        $stmtExamen->bindValue(
            ':facturaId',
            (int)$idFactura,
            PDO::PARAM_INT
        );

        $stmtExamen->execute();

        $examen =
            $stmtExamen->fetch(
                PDO::FETCH_ASSOC
            );

        if (!$examen) {
            return false;
        }


        /*
        |--------------------------------------------------------------------------
        | ACTUALIZAR
        |--------------------------------------------------------------------------
        */

        $sql = "
            UPDATE examenes
            SET estado = :estado
            WHERE id_examen = :id_examen
              AND facturaId = :facturaId
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->bindValue(
            ':estado',
            $estado,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':id_examen',
            (int)$idExamen,
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':facturaId',
            (int)$idFactura,
            PDO::PARAM_INT
        );

        return $stmt->execute();
    }


    /*
    |--------------------------------------------------------------------------
    | ELIMINAR EXAMEN DE FACTURA
    |--------------------------------------------------------------------------
    */

    public function eliminarExamen(
        $idExamen,
        $idFactura
    ) {

        /*
        |--------------------------------------------------------------------------
        | VALIDAR ESTADO DE LA FACTURA
        |--------------------------------------------------------------------------
        */

        $sqlFactura = "
            SELECT
                estado
            FROM facturas
            WHERE id_factura = :id_factura
            LIMIT 1
        ";

        $stmtFactura =
            $this->db->prepare(
                $sqlFactura
            );

        $stmtFactura->bindValue(
            ':id_factura',
            (int)$idFactura,
            PDO::PARAM_INT
        );

        $stmtFactura->execute();

        $estadoFactura =
            $stmtFactura->fetchColumn();


        /*
        |--------------------------------------------------------------------------
        | SOLO SE PUEDE ELIMINAR EN PENDIENTE_EMISION
        |--------------------------------------------------------------------------
        */

        if (
            $estadoFactura !==
            'Pendiente_Emision'
        ) {
            return false;
        }


        $sql = "
            DELETE FROM examenes
            WHERE id_examen = :id_examen
              AND facturaId = :facturaId
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->bindValue(
            ':id_examen',
            (int)$idExamen,
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':facturaId',
            (int)$idFactura,
            PDO::PARAM_INT
        );

        if (!$stmt->execute()) {
            return false;
        }


        /*
        |--------------------------------------------------------------------------
        | VERIFICAR QUE REALMENTE SE HAYA ELIMINADO
        |--------------------------------------------------------------------------
        */

        if ($stmt->rowCount() <= 0) {
            return false;
        }


        $this->actualizarTotalFactura(
            $idFactura
        );

        return true;
    }


    /*
    |--------------------------------------------------------------------------
    | TERMINAR FACTURA
    |--------------------------------------------------------------------------
    |
    | Solo permite:
    |
    | Pendiente_Emision -> Pagado
    |
    | La factura debe tener al menos un examen.
    |
    */

    public function terminarFactura($idFactura)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDAR FACTURA
        |--------------------------------------------------------------------------
        */

        $sqlFactura = "
            SELECT
                id_factura,
                estado
            FROM facturas
            WHERE id_factura = :id_factura
            LIMIT 1
        ";

        $stmtFactura =
            $this->db->prepare(
                $sqlFactura
            );

        $stmtFactura->bindValue(
            ':id_factura',
            (int)$idFactura,
            PDO::PARAM_INT
        );

        $stmtFactura->execute();

        $factura =
            $stmtFactura->fetch(
                PDO::FETCH_ASSOC
            );

        if (!$factura) {
            return false;
        }


        /*
        |--------------------------------------------------------------------------
        | SOLO FACTURAS PENDIENTE_EMISION
        |--------------------------------------------------------------------------
        */

        if (
            ($factura['estado'] ?? '') !==
            'Pendiente_Emision'
        ) {
            return false;
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDAR QUE TENGA EXÁMENES
        |--------------------------------------------------------------------------
        */

        $sqlExamenes = "
            SELECT COUNT(*)
            FROM examenes
            WHERE facturaId = :facturaId
        ";

        $stmtExamenes =
            $this->db->prepare(
                $sqlExamenes
            );

        $stmtExamenes->bindValue(
            ':facturaId',
            (int)$idFactura,
            PDO::PARAM_INT
        );

        $stmtExamenes->execute();

        $cantidadExamenes =
            (int)$stmtExamenes->fetchColumn();

        if ($cantidadExamenes <= 0) {
            return false;
        }


        /*
        |--------------------------------------------------------------------------
        | PASAR A PAGADO
        |--------------------------------------------------------------------------
        */

        $sql = "
            UPDATE facturas
            SET estado = 'Pagado'
            WHERE id_factura = :id_factura
              AND estado = 'Pendiente_Emision'
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->bindValue(
            ':id_factura',
            (int)$idFactura,
            PDO::PARAM_INT
        );

        if (!$stmt->execute()) {
            return false;
        }


        /*
        |--------------------------------------------------------------------------
        | VERIFICAR QUE REALMENTE SE HAYA TERMINADO
        |--------------------------------------------------------------------------
        */

        return $stmt->rowCount() > 0;
    }


    /*
    |--------------------------------------------------------------------------
    | ACTUALIZAR TOTAL DE LA FACTURA
    |--------------------------------------------------------------------------
    */

    public function actualizarTotalFactura($idFactura)
    {
        $sql = "
            SELECT
                COALESCE(
                    SUM(cantidad * precio),
                    0
                ) AS total
            FROM examenes
            WHERE facturaId = :facturaId
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->bindValue(
            ':facturaId',
            (int)$idFactura,
            PDO::PARAM_INT
        );

        $stmt->execute();

        $total =
            $stmt->fetchColumn();

        $sqlUpdate = "
            UPDATE facturas
            SET total = :total
            WHERE id_factura = :id_factura
        ";

        $stmtUpdate =
            $this->db->prepare(
                $sqlUpdate
            );

        $stmtUpdate->bindValue(
            ':total',
            $total
        );

        $stmtUpdate->bindValue(
            ':id_factura',
            (int)$idFactura,
            PDO::PARAM_INT
        );

        return $stmtUpdate->execute();
    }


    /*
    |--------------------------------------------------------------------------
    | OBTENER FACTURA COMPLETA
    |--------------------------------------------------------------------------
    */

    public function obtenerFactura($idFactura)
    {
        $sql = "
            SELECT
                f.id_factura,
                f.autorizacion,
                f.via_ingreso,
                f.fecha,
                f.total,
                f.estado,

                f.contratoId,
                f.pacienteId,
                f.sedeId,

                c.nombre AS contrato_nombre,
                c.nombre AS nombre_contrato,
                c.empresaId,

                e.id_empresa,
                e.nombre AS empresa_nombre,
                e.codigo AS empresa_codigo,
                e.sigla AS empresa_sigla,

                p.tipo_identificacion,
                p.identificacion,
                p.identificacion AS documento,
                p.nombres,
                p.nombres AS paciente_nombre,
                p.telefono,
                p.email

            FROM facturas f

            INNER JOIN contratos c
                ON c.id_contrato = f.contratoId

            INNER JOIN empresas e
                ON e.id_empresa = c.empresaId

            INNER JOIN pacientes p
                ON p.id_paciente = f.pacienteId

            WHERE f.id_factura = :id_factura

            LIMIT 1
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->bindValue(
            ':id_factura',
            (int)$idFactura,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetch(
            PDO::FETCH_ASSOC
        );
    }


    /*
    |--------------------------------------------------------------------------
    | LISTAR FACTURAS
    |--------------------------------------------------------------------------
    */


    /*
    |--------------------------------------------------------------------------
    | OBTENER INFORMACIÓN COMPLETA PARA RECIBO
    |--------------------------------------------------------------------------
    */

    public function obtenerReciboFactura($idFactura)
    {
        $sql = "
            SELECT
                f.id_factura,
                f.autorizacion,
                f.via_ingreso,
                f.fecha,
                f.total,
                f.estado,

                f.contratoId,
                f.pacienteId,
                f.sedeId,

                c.nombre AS contrato_nombre,
                c.fecha_inicio AS contrato_fecha_inicio,
                c.fecha_fin AS contrato_fecha_fin,

                e.id_empresa,
                e.codigo AS empresa_codigo,
                e.sigla AS empresa_sigla,

                pr.id_prestador,
                pr.codigo AS prestador_codigo,
                pr.nit AS empresa_nit,
                pr.razon_social AS empresa_nombre,

                p.tipo_identificacion,
                p.identificacion,
                p.nombres,
                p.telefono,
                p.direccion,
                p.tipo_paciente,

                ep.id_eps,
                ep.codigo AS eps_codigo,
                ep.nombre AS eps_nombre

            FROM facturas f

            INNER JOIN contratos c
                ON c.id_contrato = f.contratoId

            INNER JOIN empresas e
                ON e.id_empresa = c.empresaId

            LEFT JOIN sedes s
                ON s.id_sede = f.sedeId

            LEFT JOIN prestadores pr
                ON pr.id_prestador = s.prestadorId

            INNER JOIN pacientes p
                ON p.id_paciente = f.pacienteId

            LEFT JOIN eps ep
                ON ep.id_eps = p.epsId

            WHERE f.id_factura = :id_factura

            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':id_factura' => $idFactura
        ]);

        $factura = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$factura) {
            return false;
        }

        $examenes = $this->obtenerExamenesFactura(
            $idFactura
        );

        $factura['examenes'] = $examenes;

        return $factura;
    }


    /*
    |--------------------------------------------------------------------------
    | LISTAR FACTURAS
    |--------------------------------------------------------------------------
    */

    public function listar(
        $pagina = 1,
        $porPagina = 20,
        $buscar = ''
    ) {

        $pagina =
            max(
                1,
                (int)$pagina
            );

        $porPagina =
            max(
                1,
                (int)$porPagina
            );

        $offset =
            ($pagina - 1) *
            $porPagina;

        $sql = "
            SELECT
                f.id_factura,
                f.autorizacion,
                f.via_ingreso,
                f.fecha,
                f.total,
                f.estado,

                f.contratoId,
                f.pacienteId,
                f.sedeId,

                s.nombre AS sede_nombre,

                c.nombre AS contrato_nombre,

                e.id_empresa,
                e.nombre AS empresa_nombre,

                p.tipo_identificacion,
                p.identificacion,
                p.nombres,
                p.telefono

            FROM facturas f

            INNER JOIN contratos c
                ON c.id_contrato = f.contratoId

            LEFT JOIN empresas e
                ON e.id_empresa = c.empresaId

            LEFT JOIN sedes s
                ON s.id_sede = f.sedeId

            INNER JOIN pacientes p
                ON p.id_paciente = f.pacienteId

            WHERE 1 = 1
        ";

        $parametros = [];

        if (trim($buscar) !== '') {

            $sql .= "
                AND (
                    CAST(f.id_factura AS CHAR) LIKE :buscar_factura
                    OR f.autorizacion LIKE :buscar_autorizacion
                    OR p.identificacion LIKE :buscar_identificacion
                    OR p.nombres LIKE :buscar_nombres
                    OR c.nombre LIKE :buscar_contrato
                    OR e.nombre LIKE :buscar_empresa
                    OR s.nombre LIKE :buscar_sede
                )
            ";

            $texto =
                '%' .
                trim($buscar) .
                '%';

            $parametros[':buscar_factura'] =
                $texto;

            $parametros[':buscar_autorizacion'] =
                $texto;

            $parametros[':buscar_identificacion'] =
                $texto;

            $parametros[':buscar_nombres'] =
                $texto;

            $parametros[':buscar_contrato'] =
                $texto;

            $parametros[':buscar_empresa'] =
                $texto;

            $parametros[':buscar_sede'] =
                $texto;
        }

        $sql .= "
            ORDER BY f.id_factura DESC

            LIMIT :offset, :porPagina
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        foreach (
            $parametros
            as $parametro => $valor
        ) {

            $stmt->bindValue(
                $parametro,
                $valor,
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

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }


    /*
    |--------------------------------------------------------------------------
    | CONTAR FACTURAS
    |--------------------------------------------------------------------------
    */

    public function contar($buscar = '')
    {
        $sql = "
            SELECT COUNT(*)

            FROM facturas f

            INNER JOIN contratos c
                ON c.id_contrato = f.contratoId

            LEFT JOIN empresas e
                ON e.id_empresa = c.empresaId

            LEFT JOIN sedes s
                ON s.id_sede = f.sedeId

            INNER JOIN pacientes p
                ON p.id_paciente = f.pacienteId

            WHERE 1 = 1
        ";

        $parametros = [];

        if (trim($buscar) !== '') {

            $sql .= "
                AND (
                    CAST(f.id_factura AS CHAR) LIKE :buscar_factura
                    OR f.autorizacion LIKE :buscar_autorizacion
                    OR p.identificacion LIKE :buscar_identificacion
                    OR p.nombres LIKE :buscar_nombres
                    OR c.nombre LIKE :buscar_contrato
                    OR e.nombre LIKE :buscar_empresa
                    OR s.nombre LIKE :buscar_sede
                )
            ";

            $texto =
                '%' .
                trim($buscar) .
                '%';

            $parametros[':buscar_factura'] =
                $texto;

            $parametros[':buscar_autorizacion'] =
                $texto;

            $parametros[':buscar_identificacion'] =
                $texto;

            $parametros[':buscar_nombres'] =
                $texto;

            $parametros[':buscar_contrato'] =
                $texto;

            $parametros[':buscar_empresa'] =
                $texto;

            $parametros[':buscar_sede'] =
                $texto;
        }

        $stmt =
            $this->db->prepare(
                $sql
            );

        foreach (
            $parametros
            as $parametro => $valor
        ) {

            $stmt->bindValue(
                $parametro,
                $valor,
                PDO::PARAM_STR
            );
        }

        $stmt->execute();

        return (int)$stmt->fetchColumn();
    }
}