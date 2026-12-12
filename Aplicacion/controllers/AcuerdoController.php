<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/AcuerdoModel.php';

class AcuerdoController extends Controller
{
    private $acuerdoModel;

    public function __construct()
    {
        $this->acuerdoModel = new AcuerdoModel();
    }

    /**
     * Redirecciona al listado de acuerdos.
     */
    private function volverAlListado($vigencia = null)
    {
        $url =
            'index.php?controller=Acuerdo&action=index';

        if ($vigencia !== null && $vigencia !== '') {

            $url .=
                '&vigencia=' . urlencode($vigencia);
        }

        header('Location: ' . $url);

        exit;
    }

    /**
     * Listado de acuerdos.
     */
    public function index()
    {
        $buscar = trim(
            $_GET['buscar'] ?? ''
        );

        /*
         * Obtener las vigencias existentes
         * según los contratos registrados.
         */
        $vigencias =
            $this->acuerdoModel->listarVigencias();

        $listaVigencias = [];

        foreach ($vigencias as $item) {

            if ($item !== null && $item !== '') {

                $listaVigencias[] =
                    (int)$item;
            }
        }

        /*
         * Vigencia seleccionada.
         */
        $vigenciaSolicitada =
            (int)($_GET['vigencia'] ?? 0);

        /*
         * Determinar la vigencia que se utilizará.
         *
         * Prioridad:
         *
         * 1. Vigencia enviada por el usuario.
         * 2. Año actual, si existe.
         * 3. Primera vigencia disponible.
         * 4. Año actual si no existen contratos.
         */
        if (
            $vigenciaSolicitada > 0 &&
            in_array(
                $vigenciaSolicitada,
                $listaVigencias,
                true
            )
        ) {

            $vigencia =
                $vigenciaSolicitada;

        } elseif (
            in_array(
                (int)date('Y'),
                $listaVigencias,
                true
            )
        ) {

            $vigencia =
                (int)date('Y');

        } elseif (
            !empty($listaVigencias)
        ) {

            $vigencia =
                $listaVigencias[0];

        } else {

            $vigencia =
                (int)date('Y');
        }

        /*
         * Registros por página.
         */
        $porPagina =
            (int)($_GET['por_pagina'] ?? 10);

        $opcionesPagina =
            [10, 20, 50, 100];

        if (
            !in_array(
                $porPagina,
                $opcionesPagina,
                true
            )
        ) {

            $porPagina = 10;
        }

        /*
         * Página actual.
         */
        $pagina =
            (int)($_GET['pagina'] ?? 1);

        if ($pagina < 1) {

            $pagina = 1;
        }

        /*
         * Total de acuerdos
         * de la vigencia seleccionada.
         */
        $total =
            $this->acuerdoModel->contar(
                $buscar,
                $vigencia
            );

        /*
         * Total de páginas.
         */
        $totalPaginas =
            $total > 0
                ? (int)ceil(
                    $total / $porPagina
                )
                : 1;

        if ($pagina > $totalPaginas) {

            $pagina = $totalPaginas;
        }

        /*
         * Desplazamiento.
         */
        $offset =
            ($pagina - 1) * $porPagina;

        /*
         * Acuerdos de la vigencia seleccionada.
         */
        $acuerdos =
            $this->acuerdoModel->listar(
                $buscar,
                $vigencia,
                $porPagina,
                $offset
            );

        /*
         * Contratos solamente de la vigencia
         * seleccionada.
         */
        $contratos =
            $this->acuerdoModel->listarContratos(
                $vigencia
            );

        /*
         * Procedimientos activos.
         *
         * Se mantienen disponibles para la carga
         * inicial de la vista.
         *
         * Para Nuevo acuerdo, la vista puede utilizar
         * la acción procedimientosDisponibles()
         * para filtrar según el contrato seleccionado.
         */
        $procedimientos =
            $this->acuerdoModel->listarProcedimientos();

        /*
         * Datos enviados a la vista.
         */
        $datos = [

            'titulo' =>
                'Acuerdos',

            'acuerdos' =>
                $acuerdos,

            'contratos' =>
                $contratos,

            'procedimientos' =>
                $procedimientos,

            'vigencias' =>
                $listaVigencias,

            'vigencia' =>
                $vigencia,

            'buscar' =>
                $buscar,

            'porPagina' =>
                $porPagina,

            'pagina' =>
                $pagina,

            'total' =>
                $total,

            'totalPaginas' =>
                $totalPaginas
        ];

        $this->view(
            'acuerdos/index',
            $datos
        );
    }


    /**
     * Devuelve mediante JSON los procedimientos disponibles
     * para un contrato determinado.
     *
     * Se utilizan únicamente procedimientos activos
     * que todavía no tienen un acuerdo para el contrato.
     *
     * Esta acción es utilizada por el formulario
     * Nuevo acuerdo.
     */
    public function procedimientosDisponibles()
    {
        header('Content-Type: application/json; charset=utf-8');

        $contratoId =
            (int)($_GET['contratoId'] ?? 0);

        if ($contratoId <= 0) {

            echo json_encode([
                'success' => false,
                'message' =>
                    'Debe seleccionar un contrato válido.',
                'procedimientos' => []
            ], JSON_UNESCAPED_UNICODE);

            exit;
        }

        /*
         * Confirmar que el contrato exista.
         */
        $contrato =
            $this->acuerdoModel->obtenerContrato(
                $contratoId
            );

        if (!$contrato) {

            echo json_encode([
                'success' => false,
                'message' =>
                    'El contrato seleccionado no existe.',
                'procedimientos' => []
            ], JSON_UNESCAPED_UNICODE);

            exit;
        }

        /*
         * Obtener solamente procedimientos activos
         * que todavía no tienen acuerdo para este contrato.
         */
        $procedimientos =
            $this->acuerdoModel
                ->listarProcedimientosDisponibles(
                    $contratoId
                );

        echo json_encode([
            'success' => true,
            'message' => '',
            'procedimientos' => $procedimientos
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }


    /**
     * Muestra la pantalla de carga masiva de acuerdos.
     */
    public function cargaMasiva()
    {
        $contratoId =
            (int)($_GET['contratoId'] ?? 0);

        if ($contratoId <= 0) {

            $_SESSION['error'] =
                'Debe seleccionar un contrato válido.';

            $this->volverAlListado();
        }

        $contrato =
            $this->acuerdoModel->obtenerContrato(
                $contratoId
            );

        if (!$contrato) {

            $_SESSION['error'] =
                'El contrato seleccionado no existe.';

            $this->volverAlListado();
        }

        $vigencia =
            !empty($contrato['fecha_inicio'])
                ? (int)date(
                    'Y',
                    strtotime(
                        $contrato['fecha_inicio']
                    )
                )
                : (int)date('Y');

        $procedimientos =
            $this->acuerdoModel
                ->listarProcedimientosCargaMasiva(
                    $contratoId
                );

        $datos = [

            'titulo' =>
                'Carga masiva de acuerdos',

            'contrato' =>
                $contrato,

            'procedimientos' =>
                $procedimientos,

            'vigencia' =>
                $vigencia
        ];

        $this->view(
            'acuerdos/carga_masiva',
            $datos
        );
    }


    /**
     * Guarda masivamente los acuerdos seleccionados.
     */
    public function guardarMasivo()
    {
        if (
            $_SERVER['REQUEST_METHOD'] !== 'POST'
        ) {

            $this->volverAlListado();
        }

        $contratoId =
            (int)(
                $_POST['contratoId'] ?? 0
            );

        $vigencia =
            (int)(
                $_POST['vigencia'] ?? 0
            );

        if ($contratoId <= 0) {

            $_SESSION['error'] =
                'El contrato seleccionado no es válido.';

            $this->volverAlListado(
                $vigencia
            );
        }

        $procedimientos =
            $_POST['procedimientoId'] ?? [];

        $precios =
            $_POST['precio'] ?? [];

        $ivas =
            $_POST['iva'] ?? [];

        if (
            !is_array($procedimientos) ||
            empty($procedimientos)
        ) {

            $_SESSION['error'] =
                'Debe seleccionar al menos un procedimiento.';

            header(
                'Location: index.php?controller=Acuerdo'
                . '&action=cargaMasiva'
                . '&contratoId='
                . urlencode($contratoId)
            );

            exit;
        }

        $items = [];

        foreach ($procedimientos as $procedimientoId) {

            $procedimientoId =
                (int)$procedimientoId;

            if ($procedimientoId <= 0) {
                continue;
            }

            $precio =
                $precios[$procedimientoId] ?? '';

            $iva =
                $ivas[$procedimientoId] ?? '';

            $items[] = [

                'procedimientoId' =>
                    $procedimientoId,

                'precio' =>
                    trim($precio),

                'iva' =>
                    trim($iva)
            ];
        }

        if (empty($items)) {

            $_SESSION['error'] =
                'No se encontraron procedimientos válidos para cargar.';

            header(
                'Location: index.php?controller=Acuerdo'
                . '&action=cargaMasiva'
                . '&contratoId='
                . urlencode($contratoId)
            );

            exit;
        }

        try {

            $resultado =
                $this->acuerdoModel
                    ->crearAcuerdosMasivos(
                        $contratoId,
                        $items
                    );

            if (
                $resultado['insertados'] > 0
            ) {

                $_SESSION['success'] =
                    'Carga masiva completada correctamente. '
                    . 'Se crearon '
                    . $resultado['insertados']
                    . ' acuerdo(s).';

                if (
                    $resultado['omitidos'] > 0
                ) {

                    $_SESSION['success'] .=
                        ' Se omitieron '
                        . $resultado['omitidos']
                        . ' acuerdo(s) que ya existían.';
                }

            } else {

                if (
                    $resultado['omitidos'] > 0
                ) {

                    $_SESSION['error'] =
                        'Los procedimientos seleccionados '
                        . 'ya tenían acuerdos registrados '
                        . 'para este contrato.';

                } else {

                    $_SESSION['error'] =
                        'No se creó ningún acuerdo.';
                }
            }

        } catch (Throwable $e) {

            error_log(
                'Error AcuerdoController::guardarMasivo(): '
                . $e->getMessage()
            );

            $_SESSION['error'] =
                'No fue posible completar la carga masiva. '
                . 'No se realizaron cambios.';
        }

        $this->volverAlListado(
            $vigencia
        );
    }


    /**
     * Guarda un nuevo acuerdo.
     */
    public function guardar()
    {
        if (
            $_SERVER['REQUEST_METHOD'] !== 'POST'
        ) {

            $this->volverAlListado();
        }

        $vigencia =
            (int)($_POST['vigencia'] ?? 0);

        $datos = [

            'estado' => trim(
                $_POST['estado'] ?? 'Activo'
            ),

            'precio' => trim(
                $_POST['precio'] ?? ''
            ),

            'iva' => trim(
                $_POST['iva'] ?? ''
            ),

            'procedimientoId' => (int)(
                $_POST['procedimientoId'] ?? 0
            ),

            'contratoId' => (int)(
                $_POST['contratoId'] ?? 0
            )
        ];

        if (
            $datos['precio'] === '' ||
            $datos['iva'] === '' ||
            $datos['procedimientoId'] <= 0 ||
            $datos['contratoId'] <= 0
        ) {

            $_SESSION['error'] =
                'Todos los campos obligatorios deben ser diligenciados.';

            $this->volverAlListado(
                $vigencia
            );
        }

        if (
            !is_numeric(
                $datos['precio']
            )
        ) {

            $_SESSION['error'] =
                'El precio debe ser un valor numérico.';

            $this->volverAlListado(
                $vigencia
            );
        }

        if (
            !is_numeric(
                $datos['iva']
            )
        ) {

            $_SESSION['error'] =
                'El IVA debe ser un valor numérico.';

            $this->volverAlListado(
                $vigencia
            );
        }

        if (
            !in_array(
                $datos['estado'],
                ['Activo', 'Inactivo'],
                true
            )
        ) {

            $datos['estado'] = 'Activo';
        }

        /*
         * Confirmar que el contrato exista.
         */
        $contrato =
            $this->acuerdoModel->obtenerContrato(
                $datos['contratoId']
            );

        if (!$contrato) {

            $_SESSION['error'] =
                'El contrato seleccionado no existe.';

            $this->volverAlListado(
                $vigencia
            );
        }

        /*
         * Confirmar que el procedimiento exista
         * y esté activo.
         */
        if (
            !$this->acuerdoModel
                ->procedimientoEstaActivo(
                    $datos['procedimientoId']
                )
        ) {

            $_SESSION['error'] =
                'El procedimiento seleccionado no existe o está inactivo.';

            $this->volverAlListado(
                $vigencia
            );
        }

        /*
         * Evitar duplicar contrato + procedimiento.
         */
        if (
            $this->acuerdoModel
                ->existeAcuerdo(
                    $datos['contratoId'],
                    $datos['procedimientoId']
                )
        ) {

            $_SESSION['error'] =
                'El procedimiento seleccionado ya tiene un acuerdo registrado para este contrato.';

            $this->volverAlListado(
                $vigencia
            );
        }

        $datos['precio'] =
            number_format(
                (float)$datos['precio'],
                2,
                '.',
                ''
            );

        $datos['iva'] =
            number_format(
                (float)$datos['iva'],
                2,
                '.',
                ''
            );

        try {

            $resultado =
                $this->acuerdoModel->crear(
                    $datos
                );

            if ($resultado) {

                $_SESSION['success'] =
                    'El acuerdo fue registrado correctamente.';

            } else {

                $_SESSION['error'] =
                    'No fue posible registrar el acuerdo.';
            }

        } catch (PDOException $e) {

            error_log(
                'Error AcuerdoController::guardar(): '
                . $e->getMessage()
            );

            $_SESSION['error'] =
                'No fue posible registrar el acuerdo.';
        }

        $this->volverAlListado(
            $vigencia
        );
    }


    /**
     * Actualiza un acuerdo.
     */
    public function actualizar()
    {
        if (
            $_SERVER['REQUEST_METHOD'] !== 'POST'
        ) {

            $this->volverAlListado();
        }

        /*
         * El Router no pasa parámetros al método.
         * El ID puede llegar mediante POST desde el formulario
         * de edición o mediante GET como respaldo.
         */
        $id =
            (int)($_POST['id'] ?? $_GET['id'] ?? 0);

        $vigencia =
            (int)($_POST['vigencia'] ?? 0);

        if ($id <= 0) {

            $_SESSION['error'] =
                'El acuerdo no es válido.';

            $this->volverAlListado(
                $vigencia
            );
        }

        $acuerdo =
            $this->acuerdoModel->obtener(
                $id
            );

        if (!$acuerdo) {

            $_SESSION['error'] =
                'El acuerdo no existe.';

            $this->volverAlListado(
                $vigencia
            );
        }

        /*
         * PROTECCIÓN DE VIGENCIAS HISTÓRICAS.
         *
         * Un acuerdo solamente puede modificarse
         * cuando pertenece al año actual del sistema.
         */
        $vigenciaAcuerdo = 0;

        if (
            !empty($acuerdo['fecha_inicio'])
        ) {

            $fechaInicioAcuerdo =
                (string)$acuerdo['fecha_inicio'];

            if (
                preg_match(
                    '/^\d{4}/',
                    $fechaInicioAcuerdo,
                    $coincidencia
                )
            ) {

                $vigenciaAcuerdo =
                    (int)$coincidencia[0];

            } else {

                $vigenciaAcuerdo =
                    (int)date(
                        'Y',
                        strtotime(
                            $fechaInicioAcuerdo
                        )
                    );
            }
        }

        $vigenciaActual =
            (int)date('Y');

        if (
            $vigenciaAcuerdo <= 0 ||
            $vigenciaAcuerdo !== $vigenciaActual
        ) {

            $_SESSION['error'] =
                'Este acuerdo pertenece a una vigencia histórica y no puede modificarse.';

            $this->volverAlListado(
                $vigencia
            );
        }

        $datos = [

            'estado' => trim(
                $_POST['estado'] ?? 'Activo'
            ),

            'precio' => trim(
                $_POST['precio'] ?? ''
            ),

            'iva' => trim(
                $_POST['iva'] ?? ''
            ),

            'procedimientoId' => (int)(
                $_POST['procedimientoId'] ?? 0
            ),

            'contratoId' => (int)(
                $_POST['contratoId'] ?? 0
            )
        ];

        if (
            $datos['precio'] === '' ||
            $datos['iva'] === '' ||
            $datos['procedimientoId'] <= 0 ||
            $datos['contratoId'] <= 0
        ) {

            $_SESSION['error'] =
                'Todos los campos obligatorios deben ser diligenciados.';

            $this->volverAlListado(
                $vigencia
            );
        }

        if (
            !is_numeric(
                $datos['precio']
            )
        ) {

            $_SESSION['error'] =
                'El precio debe ser un valor numérico.';

            $this->volverAlListado(
                $vigencia
            );
        }

        if (
            !is_numeric(
                $datos['iva']
            )
        ) {

            $_SESSION['error'] =
                'El IVA debe ser un valor numérico.';

            $this->volverAlListado(
                $vigencia
            );
        }

        if (
            !in_array(
                $datos['estado'],
                ['Activo', 'Inactivo'],
                true
            )
        ) {

            $datos['estado'] = 'Activo';
        }

        /*
         * Confirmar que el procedimiento esté activo.
         */
        if (
            !$this->acuerdoModel
                ->procedimientoEstaActivo(
                    $datos['procedimientoId']
                )
        ) {

            $_SESSION['error'] =
                'El procedimiento seleccionado no existe o está inactivo.';

            $this->volverAlListado(
                $vigencia
            );
        }

        /*
         * Evitar duplicados al cambiar el procedimiento
         * o el contrato durante la edición.
         *
         * Se excluye el acuerdo que estamos editando.
         */
        if (
            $this->acuerdoModel
                ->existeAcuerdoExcepto(
                    $datos['contratoId'],
                    $datos['procedimientoId'],
                    $id
                )
        ) {

            $_SESSION['error'] =
                'El procedimiento seleccionado ya tiene un acuerdo registrado para este contrato.';

            $this->volverAlListado(
                $vigencia
            );
        }

        $datos['precio'] =
            number_format(
                (float)$datos['precio'],
                2,
                '.',
                ''
            );

        $datos['iva'] =
            number_format(
                (float)$datos['iva'],
                2,
                '.',
                ''
            );

        try {

            $resultado =
                $this->acuerdoModel->actualizar(
                    $id,
                    $datos
                );

            if ($resultado) {

                $_SESSION['success'] =
                    'El acuerdo fue actualizado correctamente.';

            } else {

                $_SESSION['error'] =
                    'No fue posible actualizar el acuerdo.';
            }

        } catch (PDOException $e) {

            error_log(
                'Error AcuerdoController::actualizar(): '
                . $e->getMessage()
            );

            $_SESSION['error'] =
                'No fue posible actualizar el acuerdo.';
        }

        $this->volverAlListado(
            $vigencia
        );
    }


    /**
     * Elimina un acuerdo.
     */
    public function eliminar()
    {
        $id =
            (int)($_GET['id'] ?? 0);

        $vigencia =
            (int)($_GET['vigencia'] ?? 0);

        if ($id <= 0) {

            $_SESSION['error'] =
                'El acuerdo no es válido.';

            $this->volverAlListado(
                $vigencia
            );
        }

        $acuerdo =
            $this->acuerdoModel->obtener(
                $id
            );

        if (!$acuerdo) {

            $_SESSION['error'] =
                'El acuerdo no existe.';

            $this->volverAlListado(
                $vigencia
            );
        }

        try {

            $resultado =
                $this->acuerdoModel->eliminar(
                    $id
                );

            if ($resultado) {

                $_SESSION['success'] =
                    'El acuerdo fue eliminado correctamente.';

            } else {

                $_SESSION['error'] =
                    'No fue posible eliminar el acuerdo.';
            }

        } catch (PDOException $e) {

            error_log(
                'Error AcuerdoController::eliminar(): '
                . $e->getMessage()
            );

            $_SESSION['error'] =
                'No se puede eliminar el acuerdo porque tiene información relacionada.';
        }

        $this->volverAlListado(
            $vigencia
        );
    }
}
?>