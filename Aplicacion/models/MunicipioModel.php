<?php

require_once __DIR__ . '/../core/Model.php';

class MunicipioModel extends Model
{
    public function listarPorDepartamento($departamentoId)
    {
        $sql = "SELECT
                    id_municipio,
                    codigo,
                    nombre,
                    departamentoId
                FROM municipios
                WHERE departamentoId = :departamentoId
                ORDER BY nombre ASC";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':departamentoId',
            $departamentoId,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function obtenerPorId($id)
    {
        $sql = "SELECT
                    id_municipio,
                    codigo,
                    nombre,
                    departamentoId
                FROM municipios
                WHERE id_municipio = :id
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