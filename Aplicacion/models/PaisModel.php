<?php

require_once __DIR__ . '/../core/Model.php';

class PaisModel extends Model
{
    public function listar()
    {
        $sql = "SELECT
                    id_pais,
                    codigo,
                    nombre
                FROM paises
                ORDER BY nombre ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function obtenerPorId($id)
    {
        $sql = "SELECT
                    id_pais,
                    codigo,
                    nombre
                FROM paises
                WHERE id_pais = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch();
    }
}
?>