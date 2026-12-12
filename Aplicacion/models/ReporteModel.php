<?php

require_once __DIR__ . '/../config/Database.php';

class ReporteModel
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        if ($db instanceof PDO) {
            $this->db = $db;
            return;
        }

        $database = new Database();
        $this->db = $database->conectar();
    }

    public function listarEmpresas(): array
    {
        $sql = "
            SELECT
                id_empresa,
                nit,
                codigo,
                nombre,
                sigla,
                tipo,
                estado
            FROM empresas
            WHERE estado = 'Activo'
            ORDER BY nombre ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarContratos(?int $empresaId = null): array
    {
        $sql = "
            SELECT
                c.id_contrato,
                c.nombre,
                c.fecha_inicio,
                c.fecha_fin,
                c.estado,
                c.empresaId,
                e.nombre AS empresa_nombre,
                e.nit AS empresa_nit
            FROM contratos c
            INNER JOIN empresas e
                ON e.id_empresa = c.empresaId
            WHERE 1 = 1
        ";

        $params = [];

        if ($empresaId !== null && $empresaId > 0) {
            $sql .= " AND c.empresaId = :empresaId ";
            $params[':empresaId'] = $empresaId;
        }

        $sql .= "
            ORDER BY
                e.nombre ASC,
                c.fecha_inicio DESC,
                c.nombre ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerResumenGeneral(string $desde, string $hasta, ?int $empresaId = null, ?int $contratoId = null): array
    {
        $where = " WHERE f.fecha >= :desde AND f.fecha < DATE_ADD(:hasta, INTERVAL 1 DAY) ";
        $params = [
            ':desde' => $desde . ' 00:00:00',
            ':hasta' => $hasta . ' 00:00:00'
        ];

        if ($empresaId !== null && $empresaId > 0) {
            $where .= " AND c.empresaId = :empresaId ";
            $params[':empresaId'] = $empresaId;
        }

        if ($contratoId !== null && $contratoId > 0) {
            $where .= " AND f.contratoId = :contratoId ";
            $params[':contratoId'] = $contratoId;
        }

        $sql = "
            SELECT
                COUNT(DISTINCT f.id_factura) AS total_facturas,
                COUNT(DISTINCT f.pacienteId) AS total_pacientes,
                COUNT(DISTINCT e.id_examen) AS total_examenes,
                COUNT(DISTINCT c.empresaId) AS total_empresas,
                COALESCE(SUM(f.total), 0) AS total_facturado,
                COALESCE(SUM(CASE WHEN f.estado = 'Pagado' THEN f.total ELSE 0 END), 0) AS total_pagado,
                COALESCE(SUM(CASE WHEN f.estado <> 'Pagado' AND f.estado <> 'Anulado' THEN f.total ELSE 0 END), 0) AS total_pendiente
            FROM facturas f
            LEFT JOIN contratos c
                ON c.id_contrato = f.contratoId
            LEFT JOIN examenes e
                ON e.facturaId = f.id_factura
            {$where}
              AND f.estado <> 'Anulado'
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    public function obtenerResultados(array $filtros = []): array
    {
        $where = [
            "f.fecha >= :desde",
            "f.fecha < DATE_ADD(:hasta, INTERVAL 1 DAY)",
            "f.estado <> 'Anulado'"
        ];

        $params = [
            ':desde' => ($filtros['desde'] ?: date('Y-m-01')) . ' 00:00:00',
            ':hasta' => ($filtros['hasta'] ?: date('Y-m-d')) . ' 00:00:00'
        ];

        if (!empty($filtros['empresa'])) {
            $where[] = 'c.empresaId = :empresa';
            $params[':empresa'] = (int)$filtros['empresa'];
        }

        if (!empty($filtros['contrato'])) {
            $where[] = 'f.contratoId = :contrato';
            $params[':contrato'] = (int)$filtros['contrato'];
        }

        if (!empty($filtros['paciente'])) {
            $where[] = '(
                p.identificacion LIKE :paciente
                OR p.nombres LIKE :paciente
            )';
            $params[':paciente'] = '%' . trim($filtros['paciente']) . '%';
        }

        if (!empty($filtros['autorizacion'])) {
            $where[] = 'f.autorizacion LIKE :autorizacion';
            $params[':autorizacion'] = '%' . trim($filtros['autorizacion']) . '%';
        }

        if (!empty($filtros['cups'])) {
            $where[] = '(
                cu.codigo LIKE :cups
                OR cu.nombre LIKE :cups
            )';
            $params[':cups'] = '%' . trim($filtros['cups']) . '%';
        }

        if (!empty($filtros['estado_resultado'])) {
            $where[] = 'r.estado = :estado_resultado';
            $params[':estado_resultado'] = $filtros['estado_resultado'];
        }

        $sql = "
            SELECT
                r.id_resultado,
                r.resultado,
                r.estado AS estado_resultado,
                r.autorizacion AS autorizacion_resultado,
                r.codigo_maquina,

                pa.id_parametro,
                pa.nombre AS parametro_nombre,
                pa.metodo AS parametro_metodo,
                pa.unidad AS parametro_unidad,
                pa.valor_referencia,

                e.id_examen,
                e.cantidad,
                e.precio AS precio_examen,
                e.fecha_muestra,
                e.fecha_analisis,
                e.fecha_resultado,
                e.profesional,
                e.estado AS estado_examen,
                e.estado_pago,
                e.observacion AS observacion_examen,

                f.id_factura,
                f.autorizacion,
                f.via_ingreso,
                f.fecha AS fecha_factura,
                f.total AS total_factura,
                f.estado AS estado_factura,

                p.id_paciente,
                p.tipo_identificacion,
                p.identificacion,
                p.nombres AS paciente_nombres,
                p.fecha_nacimiento,
                TIMESTAMPDIFF(YEAR, p.fecha_nacimiento, CURDATE()) AS edad,
                p.sexo,
                p.email AS paciente_email,
                p.telefono AS paciente_telefono,
                p.direccion AS paciente_direccion,
                p.tipo_paciente,
                p.incapacidad,
                p.zona,
                eps.codigo AS eps_codigo,
                eps.nombre AS eps_nombre,

                c.id_contrato,
                c.nombre AS contrato_nombre,
                c.fecha_inicio AS contrato_fecha_inicio,
                c.fecha_fin AS contrato_fecha_fin,

                emp.id_empresa,
                emp.nit AS empresa_nit,
                emp.codigo AS empresa_codigo,
                emp.nombre AS empresa_nombre,
                emp.sigla AS empresa_sigla,
                emp.tipo AS empresa_tipo,

                pr.id_procedimiento,
                pr.tecnica,
                pr.servicioId,
                pr.finalidadId,
                pr.cupsId,
                pr.areaId,

                cu.codigo AS cups_codigo,
                cu.nombre AS cups_nombre,
                cu.descripcion AS cups_descripcion,

                sv.nombre AS servicio_nombre,
                a.nombre AS area_nombre,
                s.nombre AS sede_nombre,

                f.sedeId

            FROM resultados r

            INNER JOIN examenes e
                ON e.id_examen = r.examenId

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

            LEFT JOIN servicios sv
                ON sv.id_servicio = pr.servicioId

            LEFT JOIN areas a
                ON a.id_area = pr.areaId

            LEFT JOIN parametros pa
                ON pa.id_parametro = r.parametroId

            LEFT JOIN sedes s
                ON s.id_sede = f.sedeId

            WHERE " . implode(" AND ", $where) . "

            ORDER BY
                f.fecha DESC,
                f.id_factura DESC,
                e.id_examen DESC,
                r.id_resultado ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerFacturacion(array $filtros = []): array
    {
        $where = [
            "f.fecha >= :desde",
            "f.fecha < DATE_ADD(:hasta, INTERVAL 1 DAY)",
            "f.estado <> 'Anulado'"
        ];

        $params = [
            ':desde' => ($filtros['desde'] ?: date('Y-m-01')) . ' 00:00:00',
            ':hasta' => ($filtros['hasta'] ?: date('Y-m-d')) . ' 00:00:00'
        ];

        if (!empty($filtros['empresa'])) {
            $where[] = 'c.empresaId = :empresa';
            $params[':empresa'] = (int)$filtros['empresa'];
        }

        if (!empty($filtros['contrato'])) {
            $where[] = 'f.contratoId = :contrato';
            $params[':contrato'] = (int)$filtros['contrato'];
        }

        if (!empty($filtros['estado_factura'])) {
            $where[] = 'f.estado = :estado_factura';
            $params[':estado_factura'] = $filtros['estado_factura'];
        }

        if (!empty($filtros['factura'])) {
            $where[] = '(
                CAST(f.id_factura AS CHAR) LIKE :factura
                OR f.autorizacion LIKE :factura
            )';
            $params[':factura'] = '%' . trim($filtros['factura']) . '%';
        }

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

                COUNT(DISTINCT ex.id_examen) AS cantidad_examenes,
                COALESCE(SUM(ex.cantidad), 0) AS cantidad_unidades,

                p.tipo_identificacion,
                p.identificacion,
                p.nombres AS paciente_nombres,
                p.telefono AS paciente_telefono,

                c.nombre AS contrato_nombre,
                c.fecha_inicio AS contrato_fecha_inicio,
                c.fecha_fin AS contrato_fecha_fin,

                emp.id_empresa,
                emp.nit AS empresa_nit,
                emp.codigo AS empresa_codigo,
                emp.nombre AS empresa_nombre,
                emp.sigla AS empresa_sigla,
                emp.tipo AS empresa_tipo,

                s.nombre AS sede_nombre

            FROM facturas f

            LEFT JOIN examenes ex
                ON ex.facturaId = f.id_factura

            LEFT JOIN pacientes p
                ON p.id_paciente = f.pacienteId

            LEFT JOIN contratos c
                ON c.id_contrato = f.contratoId

            LEFT JOIN empresas emp
                ON emp.id_empresa = c.empresaId

            LEFT JOIN sedes s
                ON s.id_sede = f.sedeId

            WHERE " . implode(" AND ", $where) . "

            GROUP BY
                f.id_factura,
                f.autorizacion,
                f.via_ingreso,
                f.fecha,
                f.total,
                f.estado,
                f.contratoId,
                f.pacienteId,
                f.sedeId,
                p.tipo_identificacion,
                p.identificacion,
                p.nombres,
                p.telefono,
                c.nombre,
                c.fecha_inicio,
                c.fecha_fin,
                emp.id_empresa,
                emp.nit,
                emp.codigo,
                emp.nombre,
                emp.sigla,
                emp.tipo,
                s.nombre

            ORDER BY
                f.fecha DESC,
                f.id_factura DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerResumenPorEmpresa(array $filtros = []): array
    {
        $where = [
            "f.fecha >= :desde",
            "f.fecha < DATE_ADD(:hasta, INTERVAL 1 DAY)",
            "f.estado <> 'Anulado'"
        ];

        $params = [
            ':desde' => ($filtros['desde'] ?: date('Y-m-01')) . ' 00:00:00',
            ':hasta' => ($filtros['hasta'] ?: date('Y-m-d')) . ' 00:00:00'
        ];

        if (!empty($filtros['empresa'])) {
            $where[] = 'c.empresaId = :empresa';
            $params[':empresa'] = (int)$filtros['empresa'];
        }

        if (!empty($filtros['contrato'])) {
            $where[] = 'f.contratoId = :contrato';
            $params[':contrato'] = (int)$filtros['contrato'];
        }

        $sql = "
            SELECT
                COALESCE(emp.id_empresa, 0) AS id_empresa,
                COALESCE(emp.nit, '') AS empresa_nit,
                COALESCE(emp.codigo, '') AS empresa_codigo,
                COALESCE(emp.nombre, 'SIN EMPRESA') AS empresa_nombre,
                COALESCE(emp.sigla, '') AS empresa_sigla,
                COALESCE(emp.tipo, '') AS empresa_tipo,
                COUNT(DISTINCT f.id_factura) AS total_facturas,
                COUNT(DISTINCT f.pacienteId) AS total_pacientes,
                COUNT(DISTINCT ex.id_examen) AS total_examenes,
                COALESCE(SUM(f.total), 0) AS total_facturado,
                COALESCE(SUM(CASE WHEN f.estado = 'Pagado' THEN f.total ELSE 0 END), 0) AS total_pagado,
                COALESCE(SUM(CASE WHEN f.estado <> 'Pagado' AND f.estado <> 'Anulado' THEN f.total ELSE 0 END), 0) AS total_pendiente
            FROM facturas f
            LEFT JOIN contratos c
                ON c.id_contrato = f.contratoId
            LEFT JOIN empresas emp
                ON emp.id_empresa = c.empresaId
            LEFT JOIN examenes ex
                ON ex.facturaId = f.id_factura
            WHERE " . implode(" AND ", $where) . "
            GROUP BY
                emp.id_empresa,
                emp.nit,
                emp.codigo,
                emp.nombre,
                emp.sigla,
                emp.tipo
            ORDER BY
                total_facturado DESC,
                empresa_nombre ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
