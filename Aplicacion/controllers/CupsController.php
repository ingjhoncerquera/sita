<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/CupsModel.php';
require_once __DIR__ . '/../models/ParametroModel.php';

class CupsController extends Controller
{
    private CupsModel $cupsModel;
    private ParametroModel $parametroModel;

    public function __construct()
    {
        $this->cupsModel = new CupsModel();
        $this->parametroModel = new ParametroModel();
    }


    /*
     * =========================================================
     * LISTADO DE CUPS
     * =========================================================
     */

    public function index()
    {
        /*
         * ---------------------------------------------------------
         * BUSCADOR
         * ---------------------------------------------------------
         */

        $buscar = trim($_GET['buscar'] ?? '');

        /*
         * ---------------------------------------------------------
         * PAGINACIÓN
         * ---------------------------------------------------------
         */

        $pagina = max(
            1,
            (int)($_GET['pagina'] ?? 1)
        );

        $porPagina = (int)($_GET['porPagina'] ?? 20);

        $opcionesPorPagina = [10, 20, 50, 100];

        if (!in_array(
            $porPagina,
            $opcionesPorPagina,
            true
        )) {
            $porPagina = 20;
        }

        $offset =
            ($pagina - 1) * $porPagina;


        /*
         * ---------------------------------------------------------
         * TOTAL DE REGISTROS
         * ---------------------------------------------------------
         */

        $total =
            $this->cupsModel->contar($buscar);


        $totalPaginas =
            max(
                1,
                (int)ceil(
                    $total / $porPagina
                )
            );


        if ($pagina > $totalPaginas) {
            $pagina = $totalPaginas;

            $offset =
                ($pagina - 1) * $porPagina;
        }


        /*
         * ---------------------------------------------------------
         * LISTAR CUPS
         * ---------------------------------------------------------
         */

        $cups =
            $this->cupsModel->listar(
                $buscar,
                $porPagina,
                $offset
            );


        /*
         * ---------------------------------------------------------
         * PROCEDIMIENTOS Y PARÁMETROS POR CUPS
         * ---------------------------------------------------------
         *
         * Cada CUPS puede tener un procedimiento asociado.
         *
         * El modelo prioriza el procedimiento ACTIVO.
         *
         * Después se obtienen TODOS los parámetros
         * correspondientes a ese procedimiento.
         * ---------------------------------------------------------
         */

        $procedimientosPorCups = [];
        $parametrosPorCups = [];

        foreach ($cups as $item) {

            $idCups =
                (int)$item['id_cups'];


            /*
             * Obtener el procedimiento asociado al CUPS.
             *
             * Si existen varios procedimientos para el mismo CUPS,
             * ParametroModel prioriza el ACTIVO.
             */

            $procedimiento =
                $this->parametroModel
                    ->obtenerProcedimientoPorCups(
                        $idCups
                    );


            if ($procedimiento) {

                $procedimientosPorCups[$idCups] =
                    $procedimiento;


                $procedimientoId =
                    (int)$procedimiento[
                        'id_procedimiento'
                    ];


                /*
                 * Obtener todos los parámetros
                 * del procedimiento.
                 */

                $parametros =
                    $this->parametroModel
                        ->listarPorProcedimiento(
                            $procedimientoId
                        );


                /*
                 * -------------------------------------------------
                 * RESPUESTAS CONFIGURADAS
                 * -------------------------------------------------
                 *
                 * Cada parámetro puede tener:
                 *
                 * - Cero respuestas:
                 *   Texto libre.
                 *
                 * - Una o varias respuestas:
                 *   Selección de opciones.
                 *
                 * Las respuestas se cargan desde
                 * tipo_resultados.
                 *
                 * IMPORTANTE:
                 * Esto solamente consulta la configuración.
                 * No modifica resultados registrados.
                 * -------------------------------------------------
                 */

                foreach ($parametros as &$parametro) {

                    $parametroId =
                        (int)($parametro['id_parametro'] ?? 0);


                    if ($parametroId > 0) {

                        $parametro['respuestas'] =
                            $this->parametroModel
                                ->obtenerRespuestas(
                                    $parametroId
                                );

                    } else {

                        $parametro['respuestas'] = [];

                    }
                }

                unset($parametro);


                $parametrosPorCups[$idCups] =
                    $parametros;

            } else {

                $procedimientosPorCups[$idCups] =
                    null;

                $parametrosPorCups[$idCups] =
                    [];
            }
        }


        /*
         * ---------------------------------------------------------
         * TIPOS DE PARÁMETRO
         * ---------------------------------------------------------
         *
         * Se utilizan en el formulario de Nuevo Parámetro
         * dentro del modal del CUPS.
         *
         * Ejemplo:
         *
         * Análisis Químico
         * Sedimento Urinario
         * Aspecto Fisico
         * Examen Microscópico
         * Morfología
         * Celularidad
         * ---------------------------------------------------------
         */

        $tiposParametro =
            $this->parametroModel
                ->listarTiposParametro();


        /*
         * ---------------------------------------------------------
         * CUPS CUYO MODAL DEBE ABRIRSE AUTOMÁTICAMENTE
         * ---------------------------------------------------------
         *
         * Este valor será utilizado después de guardar un parámetro
         * para regresar al mismo CUPS y abrir nuevamente su modal.
         * ---------------------------------------------------------
         */

        $abrirParametrosCupsId =
            (int)($_GET['abrirParametrosCupsId'] ?? 0);


        /*
         * ---------------------------------------------------------
         * VARIABLES PARA LA VISTA
         * ---------------------------------------------------------
         */

        $this->view(
            'cups/index',
            [
                'cups' =>
                    $cups,

                'pagina' =>
                    $pagina,

                'porPagina' =>
                    $porPagina,

                'total' =>
                    $total,

                'totalPaginas' =>
                    $totalPaginas,

                'offset' =>
                    $offset,

                'buscar' =>
                    $buscar,

                /*
                 * Alias utilizado por la vista.
                 */

                'busqueda' =>
                    $buscar,

                'opcionesPorPagina' =>
                    $opcionesPorPagina,

                /*
                 * Procedimientos asociados a cada CUPS.
                 */

                'procedimientosPorCups' =>
                    $procedimientosPorCups,

                /*
                 * Parámetros asociados al procedimiento
                 * de cada CUPS.
                 *
                 * Cada parámetro incluye ahora:
                 *
                 * $parametro['respuestas']
                 *
                 */

                'parametrosPorCups' =>
                    $parametrosPorCups,

                /*
                 * Tipos/grupos de parámetros.
                 */

                'tiposParametro' =>
                    $tiposParametro,

                /*
                 * CUPS que debe abrir automáticamente
                 * después de guardar un parámetro.
                 */

                'abrirParametrosCupsId' =>
                    $abrirParametrosCupsId
            ]
        );
    }


    /*
     * =========================================================
     * GUARDAR CUPS
     * =========================================================
     */

    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(
                'index.php?controller=cups&action=index'
            );
            return;
        }


        $codigo =
            trim($_POST['codigo'] ?? '');

        $nombre =
            trim($_POST['nombre'] ?? '');

        $descripcion =
            trim($_POST['descripcion'] ?? '');


        /*
         * ---------------------------------------------------------
         * VALIDACIONES
         * ---------------------------------------------------------
         */

        if ($codigo === '') {

            $_SESSION['error'] =
                'El código CUPS es obligatorio.';

            redirect(
                'index.php?controller=cups&action=index'
            );

            return;
        }


        if ($nombre === '') {

            $_SESSION['error'] =
                'El nombre del CUPS es obligatorio.';

            redirect(
                'index.php?controller=cups&action=index'
            );

            return;
        }


        /*
         * ---------------------------------------------------------
         * CREAR
         * ---------------------------------------------------------
         */

        $resultado =
            $this->cupsModel->crear(
                [
                    'codigo' =>
                        $codigo,

                    'nombre' =>
                        $nombre,

                    'descripcion' =>
                        $descripcion
                ]
            );


        if ($resultado) {

            $_SESSION['success'] =
                'CUPS creado correctamente.';

        } else {

            $_SESSION['error'] =
                'No fue posible crear el CUPS.';
        }


        redirect(
            'index.php?controller=cups&action=index'
        );
    }


    /*
     * =========================================================
     * ACTUALIZAR CUPS
     * =========================================================
     */

    public function actualizar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            redirect(
                'index.php?controller=cups&action=index'
            );

            return;
        }


        $id =
            (int)($_POST['id_cups'] ?? 0);

        $codigo =
            trim($_POST['codigo'] ?? '');

        $nombre =
            trim($_POST['nombre'] ?? '');

        $descripcion =
            trim($_POST['descripcion'] ?? '');


        /*
         * ---------------------------------------------------------
         * VALIDACIONES
         * ---------------------------------------------------------
         */

        if ($id <= 0) {

            $_SESSION['error'] =
                'CUPS no válido.';

            redirect(
                'index.php?controller=cups&action=index'
            );

            return;
        }


        if ($codigo === '') {

            $_SESSION['error'] =
                'El código CUPS es obligatorio.';

            redirect(
                'index.php?controller=cups&action=index'
            );

            return;
        }


        if ($nombre === '') {

            $_SESSION['error'] =
                'El nombre del CUPS es obligatorio.';

            redirect(
                'index.php?controller=cups&action=index'
            );

            return;
        }


        /*
         * ---------------------------------------------------------
         * ACTUALIZAR
         * ---------------------------------------------------------
         */

        $resultado =
            $this->cupsModel->actualizar(
                $id,
                [
                    'codigo' =>
                        $codigo,

                    'nombre' =>
                        $nombre,

                    'descripcion' =>
                        $descripcion
                ]
            );


        if ($resultado) {

            $_SESSION['success'] =
                'CUPS actualizado correctamente.';

        } else {

            $_SESSION['error'] =
                'No fue posible actualizar el CUPS.';
        }


        redirect(
            'index.php?controller=cups&action=index'
        );
    }


    /*
     * =========================================================
     * ELIMINAR CUPS
     * =========================================================
     */

    public function eliminar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            redirect(
                'index.php?controller=cups&action=index'
            );

            return;
        }


        $id =
            (int)($_POST['id_cups'] ?? 0);


        if ($id <= 0) {

            $_SESSION['error'] =
                'CUPS no válido.';

            redirect(
                'index.php?controller=cups&action=index'
            );

            return;
        }


        /*
         * ---------------------------------------------------------
         * ELIMINAR
         * ---------------------------------------------------------
         */

        $resultado =
            $this->cupsModel->eliminar($id);


        if ($resultado) {

            $_SESSION['success'] =
                'CUPS eliminado correctamente.';

        } else {

            $_SESSION['error'] =
                'No fue posible eliminar el CUPS.';
        }


        redirect(
            'index.php?controller=cups&action=index'
        );
    }
}
?>