<?php

require_once __DIR__ . '/../config/Database.php';

class EmpresaModel
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->conectar();
    }

    /**
     * Listar todas las empresas
     */
    public function listar()
    {
        $sql = "
            SELECT
                e.id_empresa,
                e.nit,
                e.codigo,
                e.nombre,
                e.sigla,
                e.tipo,
                e.estado,
                e.municipioId,
                m.nombre AS municipio
            FROM empresas e
            LEFT JOIN municipios m
                ON m.id_municipio = e.municipioId
            ORDER BY e.nombre ASC
        ";

        $resultado = $this->db->query($sql);

        return $resultado->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener una empresa por ID
     */
    public function obtener($id)
    {
        $sql = "
            SELECT
                e.id_empresa,
                e.nit,
                e.codigo,
                e.nombre,
                e.sigla,
                e.tipo,
                e.estado,
                e.municipioId,
                m.nombre AS municipio
            FROM empresas e
            LEFT JOIN municipios m
                ON m.id_municipio = e.municipioId
            WHERE e.id_empresa = :id
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Listar municipios
     */
    public function listarMunicipios()
    {
        $sql = "
            SELECT
                id_municipio,
                codigo,
                nombre,
                departamentoId
            FROM municipios
            ORDER BY nombre ASC
        ";

        $resultado = $this->db->query($sql);

        return $resultado->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Crear empresa
     */
    public function crear($datos)
    {
        $sql = "
            INSERT INTO empresas
            (
                nit,
                codigo,
                nombre,
                sigla,
                tipo,
                estado,
                municipioId
            )
            VALUES
            (
                :nit,
                :codigo,
                :nombre,
                :sigla,
                :tipo,
                :estado,
                :municipioId
            )
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':nit' => $datos['nit'],
            ':codigo' => $datos['codigo'],
            ':nombre' => $datos['nombre'],
            ':sigla' => $datos['sigla'],
            ':tipo' => $datos['tipo'],
            ':estado' => $datos['estado'],
            ':municipioId' => $datos['municipioId']
        ]);
    }

    /**
     * Actualizar empresa
     */
    public function actualizar($id, $datos)
    {
        $sql = "
            UPDATE empresas
            SET
                nit = :nit,
                codigo = :codigo,
                nombre = :nombre,
                sigla = :sigla,
                tipo = :tipo,
                estado = :estado,
                municipioId = :municipioId
            WHERE id_empresa = :id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':nit' => $datos['nit'],
            ':codigo' => $datos['codigo'],
            ':nombre' => $datos['nombre'],
            ':sigla' => $datos['sigla'],
            ':tipo' => $datos['tipo'],
            ':estado' => $datos['estado'],
            ':municipioId' => $datos['municipioId'],
            ':id' => $id
        ]);
    }

    /**
     * Eliminar empresa
     */
    public function eliminar($id)
    {
        $sql = "
            DELETE FROM empresas
            WHERE id_empresa = :id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id' => $id
        ]);
    }

    /**
     * =========================================================
     * PORTAL EMPRESARIAL
     * =========================================================
     */

    /**
     * Obtener empresa para el portal.
     *
     * Solamente permite empresas activas.
     */
    public function obtenerPortalEmpresa($idEmpresa)
    {
        $sql = "
            SELECT
                e.id_empresa,
                e.nit,
                e.codigo,
                e.nombre,
                e.sigla,
                e.tipo,
                e.estado,
                e.municipioId,
                m.nombre AS municipio
            FROM empresas e
            LEFT JOIN municipios m
                ON m.id_municipio = e.municipioId
            WHERE e.id_empresa = :id_empresa
              AND e.estado = 'Activo'
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':id_empresa' => (int)$idEmpresa
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Listar contratos de la empresa.
     *
     * Se muestran tanto contratos vigentes como históricos,
     * para conservar la trazabilidad de la información.
     */
    public function listarContratosPortal($idEmpresa)
    {
        $sql = "
            SELECT
                c.id_contrato,
                c.nombre,
                c.fecha_inicio,
                c.fecha_fin,
                c.estado
            FROM contratos c
            WHERE c.empresaId = :empresaId
            ORDER BY
                c.fecha_inicio DESC,
                c.id_contrato DESC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':empresaId' => (int)$idEmpresa
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener el contrato actualmente vigente.
     *
     * La vigencia depende de:
     *
     * - contrato activo
     * - fecha de inicio <= hoy
     * - fecha de finalización >= hoy
     *
     * Si existen varios contratos coincidentes,
     * se toma el que tenga la fecha de inicio más reciente.
     */
    public function obtenerContratoVigentePortal($idEmpresa)
    {
        $sql = "
            SELECT
                c.id_contrato,
                c.nombre,
                c.fecha_inicio,
                c.fecha_fin,
                c.estado
            FROM contratos c
            WHERE c.empresaId = :empresaId
              AND c.estado = 'Activo'
              AND c.fecha_inicio <= CURDATE()
              AND c.fecha_fin >= CURDATE()
            ORDER BY
                c.fecha_inicio DESC,
                c.id_contrato DESC
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':empresaId' => (int)$idEmpresa
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Listar facturas y exámenes de una empresa.
     *
     * Este método conserva la consulta general de la empresa.
     *
     * Se utiliza principalmente para consultas históricas
     * y para validar autorizaciones pertenecientes a la empresa.
     */
    public function listarFacturasPortal($idEmpresa)
    {
        $sql = "
            SELECT
                f.id_factura,
                f.autorizacion,
                f.fecha,
                f.total,
                f.estado AS estado_factura,

                c.id_contrato,
                c.nombre AS contrato,
                c.fecha_inicio,
                c.fecha_fin,

                p.id_paciente AS pacienteId,
                p.identificacion AS paciente_identificacion,
                p.nombres AS paciente_nombre,

                ex.id_examen,
                ex.cantidad,
                ex.precio,
                ex.fecha_muestra,
                ex.fecha_analisis,
                ex.fecha_resultado,
                ex.profesional,
                ex.estado,
                ex.estado_pago,
                ex.resultado_pdf,
                ex.procedimientoId,

                cups.codigo AS procedimiento_codigo,
                cups.nombre AS procedimiento

            FROM facturas f

            INNER JOIN contratos c
                ON c.id_contrato = f.contratoId

            INNER JOIN empresas e
                ON e.id_empresa = c.empresaId

            INNER JOIN pacientes p
                ON p.id_paciente = f.pacienteId

            LEFT JOIN examenes ex
                ON ex.facturaId = f.id_factura

            LEFT JOIN procedimientos pr
                ON pr.id_procedimiento = ex.procedimientoId

            LEFT JOIN cups
                ON cups.id_cups = pr.cupsId

            WHERE e.id_empresa = :idEmpresa

            ORDER BY
                f.fecha DESC,
                f.id_factura DESC,
                ex.id_examen ASC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':idEmpresa' => (int)$idEmpresa
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * =========================================================
     * FACTURAS POR CONTRATO
     * =========================================================
     *
     * Este método es el encargado de separar la información
     * por vigencia contractual.
     *
     * De esta manera:
     *
     * contrato 2026
     *      -> autorizaciones 2026
     *
     * contrato 2025
     *      -> autorizaciones 2025
     *
     * etc.
     */
    public function listarFacturasPortalPorContrato(
        $idEmpresa,
        $idContrato
    ) {
        $sql = "
            SELECT
                f.id_factura,
                f.autorizacion,
                f.fecha,
                f.total,
                f.estado AS estado_factura,

                c.id_contrato,
                c.nombre AS contrato,
                c.fecha_inicio,
                c.fecha_fin,

                p.id_paciente AS pacienteId,
                p.identificacion AS paciente_identificacion,
                p.nombres AS paciente_nombre,

                ex.id_examen,
                ex.cantidad,
                ex.precio,
                ex.fecha_muestra,
                ex.fecha_analisis,
                ex.fecha_resultado,
                ex.profesional,
                ex.estado,
                ex.estado_pago,
                ex.resultado_pdf,
                ex.procedimientoId,

                cups.codigo AS procedimiento_codigo,
                cups.nombre AS procedimiento

            FROM facturas f

            INNER JOIN contratos c
                ON c.id_contrato = f.contratoId

            INNER JOIN empresas e
                ON e.id_empresa = c.empresaId

            INNER JOIN pacientes p
                ON p.id_paciente = f.pacienteId

            LEFT JOIN examenes ex
                ON ex.facturaId = f.id_factura

            LEFT JOIN procedimientos pr
                ON pr.id_procedimiento = ex.procedimientoId

            LEFT JOIN cups
                ON cups.id_cups = pr.cupsId

            WHERE e.id_empresa = :idEmpresa
              AND c.id_contrato = :idContrato

            ORDER BY
                f.fecha DESC,
                f.id_factura DESC,
                ex.id_examen ASC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':idEmpresa' => (int)$idEmpresa,
            ':idContrato' => (int)$idContrato
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>