<?php

require_once __DIR__ . '/../core/Model.php';

class EpsModel extends Model
{
    public function listar()
    {
        $sql = "SELECT
                    id_eps,
                    codigo,
                    nombre,
                    estado
                FROM eps
                ORDER BY nombre ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function listarActivas()
    {
        $sql = "SELECT
                    id_eps,
                    codigo,
                    nombre,
                    estado
                FROM eps
                WHERE estado = 'Activo'
                ORDER BY nombre ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function obtenerPorId($id)
    {
        $sql = "SELECT
                    id_eps,
                    codigo,
                    nombre,
                    estado
                FROM eps
                WHERE id_eps = :id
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