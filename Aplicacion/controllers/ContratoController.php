<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/ContratoModel.php';

class ContratoController extends Controller
{
    private $contratoModel;

    public function __construct()
    {
        $this->contratoModel = new ContratoModel();
    }

    public function index()
    {
        $buscar = trim($_GET['buscar'] ?? '');
        $vigencias = $this->contratoModel->listarVigencias();
        $vigencia = (int)($_GET['vigencia'] ?? 0);

        if ($vigencia <= 0) {
            $vigencia = !empty($vigencias)
                ? (int)$vigencias[0]['vigencia']
                : (int)date('Y');
        }

        if (!empty($vigencias)) {
            $vigenciasNumericas = [];
            foreach ($vigencias as $item) {
                $vigenciasNumericas[] = (int)$item['vigencia'];
            }
            if (!in_array($vigencia, $vigenciasNumericas, true)) {
                $vigencia = (int)$vigencias[0]['vigencia'];
            }
        }

        $opcionesPorPagina = [10, 20, 50, 100];
        $porPagina = (int)($_GET['porPagina'] ?? 10);
        if (!in_array($porPagina, $opcionesPorPagina, true)) {
            $porPagina = 10;
        }

        $pagina = (int)($_GET['pagina'] ?? 1);
        if ($pagina < 1) {
            $pagina = 1;
        }

        $total = $this->contratoModel->contar($buscar, $vigencia);
        $totalPaginas = max(1, (int)ceil($total / $porPagina));

        if ($pagina > $totalPaginas) {
            $pagina = $totalPaginas;
        }

        $offset = ($pagina - 1) * $porPagina;

        $contratos = $this->contratoModel->listar(
            $buscar,
            $vigencia,
            $porPagina,
            $offset
        );

        $empresas = $this->contratoModel->listarEmpresas();

        $datos = [
            'titulo' => 'Contratos',
            'contratos' => $contratos,
            'empresas' => $empresas,
            'vigencias' => $vigencias,
            'vigencia' => $vigencia,
            'buscar' => $buscar,
            'porPagina' => $porPagina,
            'pagina' => $pagina,
            'total' => $total,
            'totalPaginas' => $totalPaginas
        ];

        $this->view('contratos/index', $datos);
    }

    /**
     * Pantalla independiente para crear una nueva vigencia en masa.
     */
    public function nuevaVigenciaMasiva()
    {
        $vigencia = (int)($_GET['vigencia'] ?? date('Y'));

        if ($vigencia < 2000 || $vigencia > 2100) {
            $vigencia = (int)date('Y');
        }

        $fechaInicio = trim($_GET['fecha_inicio'] ?? ($vigencia . '-01-01'));
        $fechaFin = trim($_GET['fecha_fin'] ?? ($vigencia . '-12-31'));

        if ($fechaInicio === '') {
            $fechaInicio = $vigencia . '-01-01';
        }

        if ($fechaFin === '') {
            $fechaFin = $vigencia . '-12-31';
        }

        $empresas = $this->contratoModel->listarEmpresasPendientesVigencia($vigencia);

        foreach ($empresas as &$empresa) {
            $empresa['nombre_contrato_sugerido'] =
                $this->contratoModel->sugerirNombreContrato(
                    (string)$empresa['nombre'],
                    $vigencia
                );
            $empresa['fecha_inicio'] = $fechaInicio;
            $empresa['fecha_fin'] = $fechaFin;
        }
        unset($empresa);

        $this->view(
            'contratos/nuevaVigenciaMasiva',
            [
                'titulo' => 'Nueva vigencia masiva',
                'vigencia' => $vigencia,
                'fechaInicio' => $fechaInicio,
                'fechaFin' => $fechaFin,
                'empresas' => $empresas
            ]
        );
    }

    /**
     * Guarda los contratos seleccionados de una nueva vigencia.
     */
    public function guardarVigenciaMasiva()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?controller=Contrato&action=index');
        }

        $vigencia = (int)($_POST['vigencia'] ?? 0);
        $seleccionados = $_POST['seleccionados'] ?? [];
        $nombres = $_POST['nombre'] ?? [];
        $fechasInicio = $_POST['fecha_inicio'] ?? [];
        $fechasFin = $_POST['fecha_fin'] ?? [];

        if ($vigencia < 2000 || $vigencia > 2100) {
            $_SESSION['error'] = 'La vigencia seleccionada no es válida.';
            redirect('index.php?controller=Contrato&action=nuevaVigenciaMasiva');
        }

        if (!is_array($seleccionados) || empty($seleccionados)) {
            $_SESSION['error'] = 'Debe seleccionar al menos una empresa.';
            redirect(
                'index.php?controller=Contrato&action=nuevaVigenciaMasiva&vigencia=' .
                $vigencia
            );
        }

        $contratos = [];
        $empresasProcesadas = [];

        foreach ($seleccionados as $empresaId) {
            $empresaId = (int)$empresaId;

            if ($empresaId <= 0 || isset($empresasProcesadas[$empresaId])) {
                continue;
            }

            $empresasProcesadas[$empresaId] = true;

            $nombre = trim((string)($nombres[$empresaId] ?? ''));
            $fechaInicio = trim((string)($fechasInicio[$empresaId] ?? ''));
            $fechaFin = trim((string)($fechasFin[$empresaId] ?? ''));

            if ($nombre === '' || $fechaInicio === '' || $fechaFin === '') {
                $_SESSION['error'] =
                    'Todas las empresas seleccionadas deben tener nombre y fechas completas.';

                redirect(
                    'index.php?controller=Contrato&action=nuevaVigenciaMasiva&vigencia=' .
                    $vigencia
                );
            }

            if (mb_strlen($nombre, 'UTF-8') > 50) {
                $_SESSION['error'] =
                    'El nombre del contrato "' . $nombre . '" supera los 50 caracteres permitidos.';

                redirect(
                    'index.php?controller=Contrato&action=nuevaVigenciaMasiva&vigencia=' .
                    $vigencia
                );
            }

            if ($fechaFin < $fechaInicio) {
                $_SESSION['error'] =
                    'La fecha de finalización no puede ser anterior a la fecha de inicio.';

                redirect(
                    'index.php?controller=Contrato&action=nuevaVigenciaMasiva&vigencia=' .
                    $vigencia
                );
            }

            if ((int)date('Y', strtotime($fechaInicio)) !== $vigencia) {
                $_SESSION['error'] =
                    'La fecha de inicio de cada contrato debe pertenecer a la vigencia ' .
                    $vigencia . '.';

                redirect(
                    'index.php?controller=Contrato&action=nuevaVigenciaMasiva&vigencia=' .
                    $vigencia
                );
            }

            $contratos[] = [
                'empresaId' => $empresaId,
                'nombre' => $nombre,
                'fecha_inicio' => $fechaInicio,
                'fecha_fin' => $fechaFin,
                'estado' => 'Activo'
            ];
        }

        if (empty($contratos)) {
            $_SESSION['error'] = 'No se encontraron contratos válidos para crear.';
            redirect(
                'index.php?controller=Contrato&action=nuevaVigenciaMasiva&vigencia=' .
                $vigencia
            );
        }

        try {
            $resultado = $this->contratoModel->crearMasivoVigencia(
                $contratos,
                $vigencia
            );

            $_SESSION['mensaje'] =
                'Se crearon correctamente ' .
                $resultado['creados'] .
                ' contrato(s) para la vigencia ' .
                $vigencia . '.';

            if (!empty($resultado['accesos_creados'])) {
                $_SESSION['mensaje'] .=
                    ' Se crearon ' .
                    $resultado['accesos_creados'] .
                    ' acceso(s) empresarial(es) nuevo(s).';
            }
        } catch (Throwable $e) {
            error_log(
                'Error crear contratos masivos vigencia ' .
                $vigencia . ': ' .
                $e->getMessage()
            );

            $_SESSION['error'] =
                'No fue posible crear la nueva vigencia. ' .
                'No se realizó ningún cambio en el lote.';
        }

        redirect(
            'index.php?controller=Contrato&action=index&vigencia=' .
            $vigencia
        );
    }

    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?controller=Contrato&action=index');
        }

        $vigencia = (int)($_POST['vigencia'] ?? date('Y'));

        $datos = [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'fecha_inicio' => trim($_POST['fecha_inicio'] ?? ''),
            'fecha_fin' => trim($_POST['fecha_fin'] ?? ''),
            'estado' => trim($_POST['estado'] ?? 'Activo'),
            'empresaId' => (int)($_POST['empresaId'] ?? 0)
        ];

        if (
            $datos['nombre'] === '' ||
            $datos['fecha_inicio'] === '' ||
            $datos['fecha_fin'] === '' ||
            $datos['empresaId'] <= 0
        ) {
            $_SESSION['error'] = 'Todos los campos obligatorios deben ser completados.';
            redirect('index.php?controller=Contrato&action=index&vigencia=' . $vigencia);
        }

        if ($datos['fecha_fin'] < $datos['fecha_inicio']) {
            $_SESSION['error'] = 'La fecha de finalización no puede ser anterior a la fecha de inicio.';
            redirect('index.php?controller=Contrato&action=index&vigencia=' . $vigencia);
        }

        if (!in_array($datos['estado'], ['Activo', 'Inactivo'], true)) {
            $datos['estado'] = 'Activo';
        }

        try {
            $resultado = $this->contratoModel->crear($datos);

            if (!empty($resultado['acceso_creado'])) {
                $_SESSION['mensaje'] =
                    'Contrato creado correctamente. También se creó el acceso empresarial. ' .
                    'Usuario: ' . $resultado['usuario'] .
                    ' | Contraseña inicial: ' . $resultado['password_inicial'];
            } else {
                $_SESSION['mensaje'] =
                    'Contrato creado correctamente. La empresa ya tenía un usuario empresarial, ' .
                    'por lo tanto no se creó uno nuevo.';
            }
        } catch (Throwable $e) {
            error_log(
                'Error crear contrato/acceso empresarial: ' .
                $e->getMessage()
            );

            $_SESSION['error'] =
                'No fue posible crear el contrato. No se realizó ningún cambio.';
        }

        redirect('index.php?controller=Contrato&action=index&vigencia=' . $vigencia);
    }

    public function actualizar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?controller=Contrato&action=index');
        }

        $id = (int)($_GET['id'] ?? 0);
        $vigencia = (int)($_POST['vigencia'] ?? date('Y'));

        if ($id <= 0) {
            $_SESSION['error'] = 'Contrato no válido.';
            redirect('index.php?controller=Contrato&action=index&vigencia=' . $vigencia);
        }

        $contrato = $this->contratoModel->obtener($id);

        if (!$contrato) {
            $_SESSION['error'] = 'El contrato no existe.';
            redirect('index.php?controller=Contrato&action=index&vigencia=' . $vigencia);
        }

        $datos = [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'fecha_inicio' => trim($_POST['fecha_inicio'] ?? ''),
            'fecha_fin' => trim($_POST['fecha_fin'] ?? ''),
            'estado' => trim($_POST['estado'] ?? 'Activo'),
            'empresaId' => (int)($_POST['empresaId'] ?? 0)
        ];

        if (
            $datos['nombre'] === '' ||
            $datos['fecha_inicio'] === '' ||
            $datos['fecha_fin'] === '' ||
            $datos['empresaId'] <= 0
        ) {
            $_SESSION['error'] = 'Todos los campos obligatorios deben ser completados.';
            redirect('index.php?controller=Contrato&action=index&vigencia=' . $vigencia);
        }

        if ($datos['fecha_fin'] < $datos['fecha_inicio']) {
            $_SESSION['error'] = 'La fecha de finalización no puede ser anterior a la fecha de inicio.';
            redirect('index.php?controller=Contrato&action=index&vigencia=' . $vigencia);
        }

        if (!in_array($datos['estado'], ['Activo', 'Inactivo'], true)) {
            $datos['estado'] = 'Activo';
        }

        try {
            $this->contratoModel->actualizar($id, $datos);
            $_SESSION['mensaje'] = 'Contrato actualizado correctamente.';
        } catch (Throwable $e) {
            $_SESSION['error'] = 'No fue posible actualizar el contrato.';
        }

        redirect('index.php?controller=Contrato&action=index&vigencia=' . $vigencia);
    }

    public function eliminar()
    {
        $id = (int)($_GET['id'] ?? 0);
        $vigencia = (int)($_GET['vigencia'] ?? date('Y'));

        if ($id <= 0) {
            $_SESSION['error'] = 'Contrato no válido.';
            redirect('index.php?controller=Contrato&action=index&vigencia=' . $vigencia);
        }

        $contrato = $this->contratoModel->obtener($id);

        if (!$contrato) {
            $_SESSION['error'] = 'El contrato no existe.';
            redirect('index.php?controller=Contrato&action=index&vigencia=' . $vigencia);
        }

        try {
            $this->contratoModel->eliminar($id);
            $_SESSION['mensaje'] = 'Contrato eliminado correctamente.';
        } catch (Throwable $e) {
            $_SESSION['error'] = 'No fue posible eliminar el contrato.';
        }

        redirect('index.php?controller=Contrato&action=index&vigencia=' . $vigencia);
    }
}
?>
