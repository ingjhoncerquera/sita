<?php

require_once __DIR__ . '/../config/Database.php';

class InicioModel
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->conectar();
    }

    /**
     * Obtener estadísticas generales del sistema
     */
    public function obtenerEstadisticas()
    {
        $estadisticas = [];

        // Pacientes
        $sql = "SELECT COUNT(*) AS total FROM pacientes";
        $resultado = $this->db->query($sql);
        $estadisticas['pacientes'] = (int)$resultado->fetchColumn();

        // Empresas
        $sql = "SELECT COUNT(*) AS total FROM empresas";
        $resultado = $this->db->query($sql);
        $estadisticas['empresas'] = (int)$resultado->fetchColumn();

        // Contratos
        $sql = "SELECT COUNT(*) AS total FROM contratos";
        $resultado = $this->db->query($sql);
        $estadisticas['contratos'] = (int)$resultado->fetchColumn();

        // Facturas
        $sql = "SELECT COUNT(*) AS total FROM facturas";
        $resultado = $this->db->query($sql);
        $estadisticas['facturas'] = (int)$resultado->fetchColumn();

        // Exámenes
        $sql = "SELECT COUNT(*) AS total FROM examenes";
        $resultado = $this->db->query($sql);
        $estadisticas['examenes'] = (int)$resultado->fetchColumn();

        // Procedimientos
        $sql = "SELECT COUNT(*) AS total FROM procedimientos";
        $resultado = $this->db->query($sql);
        $estadisticas['procedimientos'] = (int)$resultado->fetchColumn();

        // Parámetros
        $sql = "SELECT COUNT(*) AS total FROM parametros";
        $resultado = $this->db->query($sql);
        $estadisticas['parametros'] = (int)$resultado->fetchColumn();

        // Sedes
        $sql = "SELECT COUNT(*) AS total FROM sedes";
        $resultado = $this->db->query($sql);
        $estadisticas['sedes'] = (int)$resultado->fetchColumn();

        // Resultados
        $sql = "SELECT COUNT(*) AS total FROM resultados";
        $resultado = $this->db->query($sql);
        $estadisticas['resultados'] = (int)$resultado->fetchColumn();

        return $estadisticas;
    }

    /**
     * Obtener cantidad de exámenes por estado
     */
    public function obtenerExamenesPorEstado()
    {
        $sql = "
            SELECT
                estado,
                COUNT(*) AS total
            FROM examenes
            GROUP BY estado
            ORDER BY total DESC
        ";

        $resultado = $this->db->query($sql);

        return $resultado->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener cantidad de facturas por estado
     */
    public function obtenerFacturasPorEstado()
    {
        $sql = "
            SELECT
                estado,
                COUNT(*) AS total
            FROM facturas
            GROUP BY estado
            ORDER BY total DESC
        ";

        $resultado = $this->db->query($sql);

        return $resultado->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener resumen económico
     */
    public function obtenerResumenEconomico()
    {
        $sql = "
            SELECT
                COALESCE(SUM(total), 0) AS total_facturado,
                COALESCE(SUM(
                    CASE
                        WHEN estado = 'Pagado' THEN total
                        ELSE 0
                    END
                ), 0) AS total_pagado,
                COALESCE(SUM(
                    CASE
                        WHEN estado IN ('Pendiente_Pago', 'Cobro') THEN total
                        ELSE 0
                    END
                ), 0) AS total_pendiente
            FROM facturas
            WHERE estado <> 'Anulado'
        ";

        $resultado = $this->db->query($sql);

        return $resultado->fetch(PDO::FETCH_ASSOC);
    }
}
?>