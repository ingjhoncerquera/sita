<?php

require_once __DIR__ . '/../config/Database.php';

class ContratoModel
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->conectar();
    }

    public function listarVigencias()
    {
        $sql = "
            SELECT DISTINCT YEAR(fecha_inicio) AS vigencia
            FROM contratos
            WHERE fecha_inicio IS NOT NULL
              AND fecha_inicio <> '0000-00-00'
            ORDER BY vigencia DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function contar($buscar = '', $vigencia = null)
    {
        $sql = "
            SELECT COUNT(*)
            FROM contratos c
            LEFT JOIN empresas e ON e.id_empresa = c.empresaId
            WHERE 1 = 1
        ";

        if ($vigencia !== null && (int)$vigencia > 0) {
            $sql .= " AND YEAR(c.fecha_inicio) = :vigencia ";
        }

        if ($buscar !== '') {
            $sql .= "
                AND (
                    c.nombre LIKE :buscar1
                    OR e.nombre LIKE :buscar2
                    OR e.nit LIKE :buscar3
                    OR c.fecha_inicio LIKE :buscar4
                    OR c.fecha_fin LIKE :buscar5
                    OR c.estado LIKE :buscar6
                )
            ";
        }

        $stmt = $this->db->prepare($sql);

        if ($vigencia !== null && (int)$vigencia > 0) {
            $stmt->bindValue(':vigencia', (int)$vigencia, PDO::PARAM_INT);
        }

        if ($buscar !== '') {
            $valorBuscar = '%' . $buscar . '%';
            foreach ([':buscar1', ':buscar2', ':buscar3', ':buscar4', ':buscar5', ':buscar6'] as $param) {
                $stmt->bindValue($param, $valorBuscar, PDO::PARAM_STR);
            }
        }

        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    public function listar($buscar = '', $vigencia = null, $limite = 10, $offset = 0)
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
                e.nombre AS empresa,
                e.nit
            FROM contratos c
            LEFT JOIN empresas e ON e.id_empresa = c.empresaId
            WHERE 1 = 1
        ";

        if ($vigencia !== null && (int)$vigencia > 0) {
            $sql .= " AND YEAR(c.fecha_inicio) = :vigencia ";
        }

        if ($buscar !== '') {
            $sql .= "
                AND (
                    c.nombre LIKE :buscar1
                    OR e.nombre LIKE :buscar2
                    OR e.nit LIKE :buscar3
                    OR c.fecha_inicio LIKE :buscar4
                    OR c.fecha_fin LIKE :buscar5
                    OR c.estado LIKE :buscar6
                )
            ";
        }

        $sql .= "
            ORDER BY c.fecha_inicio DESC, e.nombre ASC, c.nombre ASC
            LIMIT :limite OFFSET :offset
        ";

        $stmt = $this->db->prepare($sql);

        if ($vigencia !== null && (int)$vigencia > 0) {
            $stmt->bindValue(':vigencia', (int)$vigencia, PDO::PARAM_INT);
        }

        if ($buscar !== '') {
            $valorBuscar = '%' . $buscar . '%';
            foreach ([':buscar1', ':buscar2', ':buscar3', ':buscar4', ':buscar5', ':buscar6'] as $param) {
                $stmt->bindValue($param, $valorBuscar, PDO::PARAM_STR);
            }
        }

        $stmt->bindValue(':limite', (int)$limite, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtener($id)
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
                e.nombre AS empresa,
                e.nit
            FROM contratos c
            LEFT JOIN empresas e ON e.id_empresa = c.empresaId
            WHERE c.id_contrato = :id
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function listarEmpresas()
    {
        $sql = "
            SELECT
                id_empresa,
                nit,
                codigo,
                nombre,
                sigla,
                tipo,
                estado,
                municipioId
            FROM empresas
            WHERE estado = 'Activo'
            ORDER BY nombre ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Empresas activas que todavía NO tienen contrato cuya vigencia
     * corresponde al año indicado según YEAR(fecha_inicio).
     */
    public function listarEmpresasPendientesVigencia(int $vigencia): array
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
                e.municipioId
            FROM empresas e
            WHERE e.estado = 'Activo'
              AND NOT EXISTS (
                    SELECT 1
                    FROM contratos c
                    WHERE c.empresaId = e.id_empresa
                      AND YEAR(c.fecha_inicio) = :vigencia
              )
            ORDER BY e.nombre ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':vigencia' => $vigencia]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Verifica si una empresa ya tiene contrato para una vigencia.
     */
    public function existeContratoVigencia(int $empresaId, int $vigencia, ?int $excluirId = null): bool
    {
        $sql = "
            SELECT COUNT(*)
            FROM contratos
            WHERE empresaId = :empresaId
              AND YEAR(fecha_inicio) = :vigencia
        ";

        if ($excluirId !== null && $excluirId > 0) {
            $sql .= " AND id_contrato <> :excluirId ";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':empresaId', $empresaId, PDO::PARAM_INT);
        $stmt->bindValue(':vigencia', $vigencia, PDO::PARAM_INT);

        if ($excluirId !== null && $excluirId > 0) {
            $stmt->bindValue(':excluirId', $excluirId, PDO::PARAM_INT);
        }

        $stmt->execute();
        return (int)$stmt->fetchColumn() > 0;
    }

    /**
     * Verifica si el nombre ya existe para la empresa.
     */
    public function existeNombreContratoEmpresa(string $nombre, int $empresaId, ?int $excluirId = null): bool
    {
        $sql = "
            SELECT COUNT(*)
            FROM contratos
            WHERE empresaId = :empresaId
              AND LOWER(TRIM(nombre)) = LOWER(TRIM(:nombre))
        ";

        if ($excluirId !== null && $excluirId > 0) {
            $sql .= " AND id_contrato <> :excluirId ";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':empresaId', $empresaId, PDO::PARAM_INT);
        $stmt->bindValue(':nombre', $nombre, PDO::PARAM_STR);

        if ($excluirId !== null && $excluirId > 0) {
            $stmt->bindValue(':excluirId', $excluirId, PDO::PARAM_INT);
        }

        $stmt->execute();
        return (int)$stmt->fetchColumn() > 0;
    }

    /**
     * Simplifica el nombre de una empresa para sugerir el nombre del contrato.
     * No modifica el nombre real almacenado en empresas.
     */
    public function sugerirNombreContrato(string $nombreEmpresa, int $vigencia): string
    {
        $nombre = trim(preg_replace('/\s+/', ' ', $nombreEmpresa));

        $nombre = preg_replace('/\b(S\.A\.S?|SAS|S\.A\.|SA|E\.S\.E\.|ESE|I\.P\.S\.|IPS|LTDA\.?|S\.C\.S\.?|S\.C\.A\.?)\b/iu', ' ', $nombre);
        $nombre = preg_replace('/\b(SOCIEDAD|COMERCIAL|ANONIMA|LIMITADA)\b/iu', ' ', $nombre);
        $nombre = trim(preg_replace('/\s+/', ' ', $nombre));

        $reemplazos = [
            '/\bEMPRESA SOCIAL DEL ESTADO\b/iu' => '',
            '/\bEMPRESA\b/iu' => '',
            '/\bCOOPERATIVA\b/iu' => '',
            '/\bCORPORACION\b/iu' => '',
            '/\bCORPORACIÓN\b/iu' => '',
        ];

        $nombre = preg_replace(array_keys($reemplazos), array_values($reemplazos), $nombre);
        $nombre = trim(preg_replace('/\s+/', ' ', $nombre));

        if ($nombre === '') {
            $nombre = trim($nombreEmpresa);
        }

        // El campo contratos.nombre es VARCHAR(50). Intentamos conservar
        // palabras completas antes de aplicar un límite estricto.
        $base = $nombre;
        $maxBase = 45;

        if (mb_strlen($base, 'UTF-8') > $maxBase) {
            $corte = mb_substr($base, 0, $maxBase, 'UTF-8');
            $ultimoEspacio = mb_strrpos($corte, ' ', 0, 'UTF-8');

            if ($ultimoEspacio !== false && $ultimoEspacio >= 20) {
                $base = mb_substr($corte, 0, $ultimoEspacio, 'UTF-8');
            } else {
                $base = rtrim($corte);
            }
        }

        return trim($base) . ' ' . $vigencia;
    }

    public function crear($datos)
    {
        try {
            $this->db->beginTransaction();

            $empresaId = (int)$datos['empresaId'];
            $nombreContrato = trim((string)$datos['nombre']);
            $vigencia = (int)date('Y', strtotime($datos['fecha_inicio']));

            $stmtDuplicadoVigencia = $this->db->prepare("
                SELECT COUNT(*)
                FROM contratos
                WHERE empresaId = :empresaId
                  AND YEAR(fecha_inicio) = :vigencia
            ");
            $stmtDuplicadoVigencia->execute([
                ':empresaId' => $empresaId,
                ':vigencia' => $vigencia
            ]);

            if ((int)$stmtDuplicadoVigencia->fetchColumn() > 0) {
                throw new RuntimeException(
                    'La empresa ya tiene un contrato para la vigencia ' . $vigencia . '.'
                );
            }

            $stmtDuplicadoNombre = $this->db->prepare("
                SELECT COUNT(*)
                FROM contratos
                WHERE empresaId = :empresaId
                  AND LOWER(TRIM(nombre)) = LOWER(TRIM(:nombre))
            ");
            $stmtDuplicadoNombre->execute([
                ':empresaId' => $empresaId,
                ':nombre' => $nombreContrato
            ]);

            if ((int)$stmtDuplicadoNombre->fetchColumn() > 0) {
                throw new RuntimeException(
                    'La empresa ya tiene un contrato con ese nombre.'
                );
            }

            $sqlContrato = "
                INSERT INTO contratos
                (nombre, fecha_inicio, fecha_fin, estado, empresaId)
                VALUES (:nombre, :fecha_inicio, :fecha_fin, :estado, :empresaId)
            ";

            $stmtContrato = $this->db->prepare($sqlContrato);
            $stmtContrato->execute([
                ':nombre' => $datos['nombre'],
                ':fecha_inicio' => $datos['fecha_inicio'],
                ':fecha_fin' => $datos['fecha_fin'],
                ':estado' => $datos['estado'],
                ':empresaId' => $datos['empresaId']
            ]);

            $sqlEmpresa = "
                SELECT id_empresa, nit, nombre, estado
                FROM empresas
                WHERE id_empresa = :empresaId
                LIMIT 1
            ";

            $stmtEmpresa = $this->db->prepare($sqlEmpresa);
            $stmtEmpresa->execute([':empresaId' => (int)$datos['empresaId']]);
            $empresa = $stmtEmpresa->fetch(PDO::FETCH_ASSOC);

            if (!$empresa) {
                throw new RuntimeException('La empresa asociada al contrato no existe.');
            }

            $nitEmpresa = trim((string)$empresa['nit']);

            if ($nitEmpresa === '') {
                throw new RuntimeException('La empresa no tiene NIT registrado.');
            }

            $sqlUsuario = "
                SELECT id_usuario, identificacion, nombre, rol, estado, email
                FROM usuarios
                WHERE identificacion = :identificacion
                LIMIT 1
            ";

            $stmtUsuario = $this->db->prepare($sqlUsuario);
            $stmtUsuario->execute([':identificacion' => $nitEmpresa]);
            $usuarioExistente = $stmtUsuario->fetch(PDO::FETCH_ASSOC);

            $accesoCreado = false;
            $idUsuario = null;
            $passwordInicial = null;

            if (!$usuarioExistente) {
                $passwordInicial = $nitEmpresa;
                $passwordHash = password_hash($passwordInicial, PASSWORD_DEFAULT);

                if (!$passwordHash) {
                    throw new RuntimeException('No fue posible generar la contraseña del usuario empresarial.');
                }

                $nombreUsuario = mb_substr((string)$empresa['nombre'], 0, 30, 'UTF-8');
                $emailEmpresa = 'empresa_' . $nitEmpresa . '@portal.local';

                $sqlInsertar = "
                    INSERT INTO usuarios
                    (tipo_identificacion, identificacion, nombre, cargo, firma, autoriza,
                     rol, email, password, estado, token, sedeId)
                    VALUES
                    (:tipo_identificacion, :identificacion, :nombre, :cargo, :firma, :autoriza,
                     :rol, :email, :password, :estado, :token, :sedeId)
                ";

                $stmtInsertar = $this->db->prepare($sqlInsertar);
                $stmtInsertar->execute([
                    ':tipo_identificacion' => 'CC',
                    ':identificacion' => $nitEmpresa,
                    ':nombre' => $nombreUsuario,
                    ':cargo' => 'Invitado',
                    ':firma' => null,
                    ':autoriza' => 'No',
                    ':rol' => 'Invitado',
                    ':email' => $emailEmpresa,
                    ':password' => $passwordHash,
                    ':estado' => 'Activo',
                    ':token' => null,
                    ':sedeId' => null
                ]);

                $idUsuario = $this->db->lastInsertId();
                $accesoCreado = true;
            }

            $this->db->commit();

            return [
                'contrato_creado' => true,
                'acceso_creado' => $accesoCreado,
                'id_usuario' => $idUsuario,
                'usuario' => $nitEmpresa,
                'password_inicial' => $passwordInicial,
                'empresa' => $empresa['nombre'],
                'nit' => $nitEmpresa
            ];
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Crea masivamente contratos para una nueva vigencia.
     *
     * Cada elemento debe contener:
     * empresaId, nombre, fecha_inicio, fecha_fin, estado.
     *
     * Todo se guarda en una única transacción. Si una empresa falla,
     * se revierte el lote completo para evitar una vigencia incompleta.
     */
    public function crearMasivoVigencia(array $contratos, int $vigencia): array
    {
        if (empty($contratos)) {
            throw new RuntimeException('No se seleccionaron empresas para crear contratos.');
        }

        $this->db->beginTransaction();

        try {
            $creados = 0;
            $accesosCreados = 0;

            $sqlEmpresa = "
                SELECT id_empresa, nit, nombre, estado
                FROM empresas
                WHERE id_empresa = :empresaId
                LIMIT 1
            ";
            $stmtEmpresa = $this->db->prepare($sqlEmpresa);

            $sqlExisteVigencia = "
                SELECT COUNT(*)
                FROM contratos
                WHERE empresaId = :empresaId
                  AND YEAR(fecha_inicio) = :vigencia
            ";
            $stmtExisteVigencia = $this->db->prepare($sqlExisteVigencia);

            $sqlExisteNombre = "
                SELECT COUNT(*)
                FROM contratos
                WHERE empresaId = :empresaId
                  AND LOWER(TRIM(nombre)) = LOWER(TRIM(:nombre))
            ";
            $stmtExisteNombre = $this->db->prepare($sqlExisteNombre);

            $sqlInsertContrato = "
                INSERT INTO contratos
                (nombre, fecha_inicio, fecha_fin, estado, empresaId)
                VALUES (:nombre, :fecha_inicio, :fecha_fin, :estado, :empresaId)
            ";
            $stmtInsertContrato = $this->db->prepare($sqlInsertContrato);

            $sqlUsuario = "
                SELECT id_usuario
                FROM usuarios
                WHERE identificacion = :identificacion
                LIMIT 1
            ";
            $stmtUsuario = $this->db->prepare($sqlUsuario);

            $sqlInsertUsuario = "
                INSERT INTO usuarios
                (tipo_identificacion, identificacion, nombre, cargo, firma, autoriza,
                 rol, email, password, estado, token, sedeId)
                VALUES
                (:tipo_identificacion, :identificacion, :nombre, :cargo, :firma, :autoriza,
                 :rol, :email, :password, :estado, :token, :sedeId)
            ";
            $stmtInsertUsuario = $this->db->prepare($sqlInsertUsuario);

            foreach ($contratos as $datos) {
                $empresaId = (int)($datos['empresaId'] ?? 0);
                $nombre = trim((string)($datos['nombre'] ?? ''));
                $fechaInicio = trim((string)($datos['fecha_inicio'] ?? ''));
                $fechaFin = trim((string)($datos['fecha_fin'] ?? ''));
                $estado = trim((string)($datos['estado'] ?? 'Activo'));

                if ($empresaId <= 0 || $nombre === '' || $fechaInicio === '' || $fechaFin === '') {
                    throw new RuntimeException('Hay un contrato con información incompleta.');
                }

                if ($fechaFin < $fechaInicio) {
                    throw new RuntimeException('La fecha de finalización no puede ser anterior a la fecha de inicio.');
                }

                if ((int)date('Y', strtotime($fechaInicio)) !== $vigencia) {
                    throw new RuntimeException('La fecha de inicio de uno de los contratos no corresponde a la vigencia seleccionada.');
                }

                if (!in_array($estado, ['Activo', 'Inactivo'], true)) {
                    $estado = 'Activo';
                }

                $stmtEmpresa->execute([':empresaId' => $empresaId]);
                $empresa = $stmtEmpresa->fetch(PDO::FETCH_ASSOC);

                if (!$empresa || $empresa['estado'] !== 'Activo') {
                    throw new RuntimeException('Una de las empresas seleccionadas no está disponible.');
                }

                $stmtExisteVigencia->execute([
                    ':empresaId' => $empresaId,
                    ':vigencia' => $vigencia
                ]);

                if ((int)$stmtExisteVigencia->fetchColumn() > 0) {
                    throw new RuntimeException(
                        'La empresa "' . $empresa['nombre'] . '" ya tiene un contrato para la vigencia ' . $vigencia . '.'
                    );
                }

                $stmtExisteNombre->execute([
                    ':empresaId' => $empresaId,
                    ':nombre' => $nombre
                ]);

                if ((int)$stmtExisteNombre->fetchColumn() > 0) {
                    throw new RuntimeException(
                        'La empresa "' . $empresa['nombre'] . '" ya tiene un contrato con el nombre "' . $nombre . '".'
                    );
                }

                $stmtInsertContrato->execute([
                    ':nombre' => $nombre,
                    ':fecha_inicio' => $fechaInicio,
                    ':fecha_fin' => $fechaFin,
                    ':estado' => $estado,
                    ':empresaId' => $empresaId
                ]);
                $creados++;

                $nitEmpresa = trim((string)$empresa['nit']);
                if ($nitEmpresa === '') {
                    throw new RuntimeException('La empresa "' . $empresa['nombre'] . '" no tiene NIT registrado.');
                }

                $stmtUsuario->execute([':identificacion' => $nitEmpresa]);
                $usuarioExistente = $stmtUsuario->fetch(PDO::FETCH_ASSOC);

                if (!$usuarioExistente) {
                    $passwordHash = password_hash($nitEmpresa, PASSWORD_DEFAULT);
                    if (!$passwordHash) {
                        throw new RuntimeException('No fue posible crear el acceso empresarial.');
                    }

                    $nombreUsuario = mb_substr((string)$empresa['nombre'], 0, 30, 'UTF-8');
                    $emailEmpresa = 'empresa_' . $nitEmpresa . '@portal.local';

                    $stmtInsertUsuario->execute([
                        ':tipo_identificacion' => 'CC',
                        ':identificacion' => $nitEmpresa,
                        ':nombre' => $nombreUsuario,
                        ':cargo' => 'Invitado',
                        ':firma' => null,
                        ':autoriza' => 'No',
                        ':rol' => 'Invitado',
                        ':email' => $emailEmpresa,
                        ':password' => $passwordHash,
                        ':estado' => 'Activo',
                        ':token' => null,
                        ':sedeId' => null
                    ]);

                    $accesosCreados++;
                }
            }

            $this->db->commit();

            return [
                'creados' => $creados,
                'accesos_creados' => $accesosCreados
            ];
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function actualizar($id, $datos)
    {
        $vigencia = (int)date('Y', strtotime($datos['fecha_inicio']));
        $empresaId = (int)$datos['empresaId'];
        $nombreContrato = trim((string)$datos['nombre']);

        if ($this->existeContratoVigencia($empresaId, $vigencia, (int)$id)) {
            throw new RuntimeException(
                'La empresa ya tiene otro contrato para la vigencia ' . $vigencia . '.'
            );
        }

        if ($this->existeNombreContratoEmpresa($nombreContrato, $empresaId, (int)$id)) {
            throw new RuntimeException(
                'La empresa ya tiene otro contrato con ese nombre.'
            );
        }

        $sql = "
            UPDATE contratos
            SET
                nombre = :nombre,
                fecha_inicio = :fecha_inicio,
                fecha_fin = :fecha_fin,
                estado = :estado,
                empresaId = :empresaId
            WHERE id_contrato = :id
        ";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre' => $datos['nombre'],
            ':fecha_inicio' => $datos['fecha_inicio'],
            ':fecha_fin' => $datos['fecha_fin'],
            ':estado' => $datos['estado'],
            ':empresaId' => $datos['empresaId'],
            ':id' => $id
        ]);
    }

    public function eliminar($id)
    {
        $sql = "DELETE FROM contratos WHERE id_contrato = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
?>
