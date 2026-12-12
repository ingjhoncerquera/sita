<?php

require_once __DIR__ . '/../core/Model.php';

class CupsModel extends Model
{
    public function listar($buscar = '', $porPagina = 20, $offset = 0)
    {
        $porPagina = max(1, (int)$porPagina);
        $offset = max(0, (int)$offset);

        $sql = "
            SELECT
                id_cups,
                codigo,
                nombre,
                descripcion
            FROM cups
            WHERE 1=1
        ";

        $parametros = [];

        if ($buscar !== '') {
            $sql .= "
                AND (
                    codigo LIKE :buscar_codigo
                    OR nombre LIKE :buscar_nombre
                    OR descripcion LIKE :buscar_descripcion
                )
            ";

            $textoBusqueda = '%' . $buscar . '%';

            $parametros[':buscar_codigo'] = $textoBusqueda;
            $parametros[':buscar_nombre'] = $textoBusqueda;
            $parametros[':buscar_descripcion'] = $textoBusqueda;
        }

        $sql .= "
            ORDER BY codigo ASC
            LIMIT :offset, :porPagina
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

        return $stmt->fetchAll();
    }


    public function contar($buscar = '')
    {
        $sql = "
            SELECT COUNT(*)
            FROM cups
            WHERE 1=1
        ";

        $parametros = [];

        if ($buscar !== '') {
            $sql .= "
                AND (
                    codigo LIKE :buscar_codigo
                    OR nombre LIKE :buscar_nombre
                    OR descripcion LIKE :buscar_descripcion
                )
            ";

            $textoBusqueda = '%' . $buscar . '%';

            $parametros[':buscar_codigo'] = $textoBusqueda;
            $parametros[':buscar_nombre'] = $textoBusqueda;
            $parametros[':buscar_descripcion'] = $textoBusqueda;
        }

        $stmt = $this->db->prepare($sql);

        foreach ($parametros as $parametro => $valor) {
            $stmt->bindValue(
                $parametro,
                $valor,
                PDO::PARAM_STR
            );
        }

        $stmt->execute();

        return (int)$stmt->fetchColumn();
    }


    public function obtenerPorId($id)
    {
        $sql = "
            SELECT
                id_cups,
                codigo,
                nombre,
                descripcion
            FROM cups
            WHERE id_cups = :id
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':id',
            $id,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetch();
    }


    /**
     * =========================================================
     * OBTENER PROCEDIMIENTO DE UN CUPS
     * =========================================================
     */
    public function obtenerProcedimientoPorCups($idCups)
    {
        $sql = "
            SELECT
                pr.id_procedimiento,
                pr.cupsId,
                pr.areaId,
                pr.estado AS procedimiento_estado,

                c.codigo AS cups_codigo,
                c.nombre AS cups_nombre,
                c.descripcion AS cups_descripcion,

                a.nombre AS area_nombre

            FROM procedimientos pr

            INNER JOIN cups c
                ON c.id_cups = pr.cupsId

            LEFT JOIN areas a
                ON a.id_area = pr.areaId

            WHERE pr.cupsId = :cupsId

            ORDER BY
                CASE
                    WHEN pr.estado = 'Activo' THEN 0
                    ELSE 1
                END,
                pr.id_procedimiento DESC

            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':cupsId',
            $idCups,
            PDO::PARAM_INT
        );

        $stmt->execute();

        $resultado = $stmt->fetch();

        return $resultado ?: null;
    }


    public function existeCodigo($codigo, $id = null)
    {
        $sql = "
            SELECT COUNT(*)
            FROM cups
            WHERE codigo = :codigo
        ";

        if ($id !== null) {
            $sql .= "
                AND id_cups <> :id
            ";
        }

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':codigo',
            $codigo,
            PDO::PARAM_STR
        );

        if ($id !== null) {
            $stmt->bindValue(
                ':id',
                $id,
                PDO::PARAM_INT
            );
        }

        $stmt->execute();

        return (int)$stmt->fetchColumn() > 0;
    }


    public function crear($datos)
    {
        $sql = "
            INSERT INTO cups (
                codigo,
                nombre,
                descripcion
            )
            VALUES (
                :codigo,
                :nombre,
                :descripcion
            )
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':codigo',
            $datos['codigo'],
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':nombre',
            $datos['nombre'],
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':descripcion',
            $datos['descripcion'] !== ''
                ? $datos['descripcion']
                : null,
            $datos['descripcion'] !== ''
                ? PDO::PARAM_STR
                : PDO::PARAM_NULL
        );

        return $stmt->execute();
    }


    public function actualizar($id, $datos)
    {
        $sql = "
            UPDATE cups
            SET
                codigo = :codigo,
                nombre = :nombre,
                descripcion = :descripcion
            WHERE id_cups = :id
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':codigo',
            $datos['codigo'],
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':nombre',
            $datos['nombre'],
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':descripcion',
            $datos['descripcion'] !== ''
                ? $datos['descripcion']
                : null,
            $datos['descripcion'] !== ''
                ? PDO::PARAM_STR
                : PDO::PARAM_NULL
        );

        $stmt->bindValue(
            ':id',
            $id,
            PDO::PARAM_INT
        );

        return $stmt->execute();
    }


    public function eliminar($id)
    {
        $sql = "
            DELETE FROM cups
            WHERE id_cups = :id
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':id',
            $id,
            PDO::PARAM_INT
        );

        return $stmt->execute();
    }
}
?>