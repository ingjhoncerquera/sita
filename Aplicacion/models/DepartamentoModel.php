<?php

require_once __DIR__ . '/../core/Model.php';

class DepartamentoModel extends Model
{
    public function listarPorPais($paisId)
    {
        $sql = "SELECT
                    id_departamento,
                    codigo,
                    nombre,
                    paisId
                FROM departamentos
                WHERE paisId = :paisId
                ORDER BY nombre ASC";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':paisId',
            $paisId,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function obtenerPorId($id)
    {
        $sql = "SELECT
                    id_departamento,
                    codigo,
                    nombre,
                    paisId
                FROM departamentos
                WHERE id_departamento = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':id',
            $id,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetch();
    }
}
?>