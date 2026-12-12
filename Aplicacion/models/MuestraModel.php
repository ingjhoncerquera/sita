<?php

require_once __DIR__ . '/../core/Model.php';

class MuestraModel extends Model
{
    /**
     * Obtiene únicamente las muestras pendientes correspondientes
     * a facturas del día indicado.
     */
    public function obtenerMuestrasPendientesHoy($fechaHoy)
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

                f.id_factura,
                f.autorizacion,
                f.fecha AS fecha_examen,
                f.via_ingreso,
                f.total AS factura_total,
                f.estado AS estado_factura,

                p.id_paciente,
                p.tipo_identificacion,
                p.identificacion,
                p.nombres AS paciente_nombre,
                p.telefono,
                p.email,

                c.id_contrato,
                c.nombre AS contrato_nombre,
                c.empresaId,

                cups.id_cups,
                cups.codigo AS codigo_cups,
                cups.nombre AS nombre_cups,

                s.id_sede,
                s.nombre AS sede_nombre,

                pr.id_prestador,
                pr.razon_social AS prestador_nombre

            FROM examenes e

            INNER JOIN facturas f
                ON f.id_factura = e.facturaId

            INNER JOIN pacientes p
                ON p.id_paciente = f.pacienteId

            INNER JOIN contratos c
                ON c.id_contrato = f.contratoId

            INNER JOIN procedimientos proc
                ON proc.id_procedimiento = e.procedimientoId

            INNER JOIN cups
                ON cups.id_cups = proc.cupsId

            LEFT JOIN sedes s
                ON s.id_sede = f.sedeId

            LEFT JOIN prestadores pr
                ON pr.id_prestador = s.prestadorId

            WHERE e.estado = 'En_Toma_de_Muestra'
              AND DATE(f.fecha) = :fecha_hoy

            ORDER BY
                f.fecha ASC,
                e.id_examen ASC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':fecha_hoy',
            $fechaHoy,
            PDO::PARAM_STR
        );

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /**
     * Obtiene las muestras que siguen pendientes pero cuya
     * factura corresponde a días anteriores.
     *
     * Estas se muestran en el modal de muestras anteriores.
     */
    public function obtenerMuestrasPendientesAnteriores($fechaHoy)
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

                f.id_factura,
                f.autorizacion,
                f.fecha AS fecha_examen,
                f.via_ingreso,
                f.total AS factura_total,
                f.estado AS estado_factura,

                p.id_paciente,
                p.tipo_identificacion,
                p.identificacion,
                p.nombres AS paciente_nombre,
                p.telefono,
                p.email,

                c.id_contrato,
                c.nombre AS contrato_nombre,
                c.empresaId,

                cups.id_cups,
                cups.codigo AS codigo_cups,
                cups.nombre AS nombre_cups,

                s.id_sede,
                s.nombre AS sede_nombre,

                pr.id_prestador,
                pr.razon_social AS prestador_nombre

            FROM examenes e

            INNER JOIN facturas f
                ON f.id_factura = e.facturaId

            INNER JOIN pacientes p
                ON p.id_paciente = f.pacienteId

            INNER JOIN contratos c
                ON c.id_contrato = f.contratoId

            INNER JOIN procedimientos proc
                ON proc.id_procedimiento = e.procedimientoId

            INNER JOIN cups
                ON cups.id_cups = proc.cupsId

            LEFT JOIN sedes s
                ON s.id_sede = f.sedeId

            LEFT JOIN prestadores pr
                ON pr.id_prestador = s.prestadorId

            WHERE e.estado = 'En_Toma_de_Muestra'
              AND DATE(f.fecha) < :fecha_hoy

            ORDER BY
                f.fecha ASC,
                e.id_examen ASC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':fecha_hoy',
            $fechaHoy,
            PDO::PARAM_STR
        );

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /**
     * Método de compatibilidad.
     *
     * Obtiene todas las muestras que todavía están
     * en estado En_Toma_de_Muestra.
     */
    public function obtenerMuestrasPendientes()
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

                f.id_factura,
                f.autorizacion,
                f.fecha AS fecha_examen,
                f.via_ingreso,
                f.total AS factura_total,
                f.estado AS estado_factura,

                p.id_paciente,
                p.tipo_identificacion,
                p.identificacion,
                p.nombres AS paciente_nombre,
                p.telefono,
                p.email,

                c.id_contrato,
                c.nombre AS contrato_nombre,
                c.empresaId,

                cups.id_cups,
                cups.codigo AS codigo_cups,
                cups.nombre AS nombre_cups,

                s.id_sede,
                s.nombre AS sede_nombre,

                pr.id_prestador,
                pr.razon_social AS prestador_nombre

            FROM examenes e

            INNER JOIN facturas f
                ON f.id_factura = e.facturaId

            INNER JOIN pacientes p
                ON p.id_paciente = f.pacienteId

            INNER JOIN contratos c
                ON c.id_contrato = f.contratoId

            INNER JOIN procedimientos proc
                ON proc.id_procedimiento = e.procedimientoId

            INNER JOIN cups
                ON cups.id_cups = proc.cupsId

            LEFT JOIN sedes s
                ON s.id_sede = f.sedeId

            LEFT JOIN prestadores pr
                ON pr.id_prestador = s.prestadorId

            WHERE e.estado = 'En_Toma_de_Muestra'

            ORDER BY
                f.fecha ASC,
                e.id_examen ASC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /**
     * Confirma que la muestra fue tomada.
     *
     * Al confirmar:
     *
     * 1. Se guarda la fecha y hora real de la toma.
     * 2. El examen pasa directamente a En_Proceso_de_Analisis.
     *
     * No se modifica la factura.
     */
    public function confirmarMuestra($idExamen, $fechaMuestra)
    {
        $sql = "
            UPDATE examenes
            SET
                estado = 'En_Proceso_de_Analisis',
                fecha_muestra = :fecha_muestra
            WHERE id_examen = :id_examen
              AND estado = 'En_Toma_de_Muestra'
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':fecha_muestra',
            $fechaMuestra,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':id_examen',
            (int)$idExamen,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
}

