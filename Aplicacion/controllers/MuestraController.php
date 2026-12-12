<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/MuestraModel.php';

class MuestraController extends Controller
{
    private $model;

    public function __construct()
    {
        $this->model = new MuestraModel();
    }

    /**
     * Página principal de Toma de Muestras.
     *
     * Muestra:
     * - Las muestras pendientes del día actual.
     * - Las muestras pendientes de días anteriores para consultarlas
     *   desde el modal de muestras anteriores.
     */
    public function index()
    {
        $fechaHoy = date('Y-m-d');

        /*
         * Muestras correspondientes a facturas del día actual.
         */
        $muestras = $this->model->obtenerMuestrasPendientesHoy(
            $fechaHoy
        );

        /*
         * Muestras pendientes correspondientes a días anteriores.
         */
        $muestrasAnteriores = $this->model->obtenerMuestrasPendientesAnteriores(
            $fechaHoy
        );

        require __DIR__ . '/../views/muestras/index.php';
    }


    /**
     * Confirma la toma de una muestra.
     *
     * Al confirmar:
     *
     * 1. Se guarda la fecha y hora real de la toma de muestra.
     * 2. El examen pasa de:
     *
     *    En_Toma_de_Muestra
     *
     *    a:
     *
     *    En_Proceso_de_Analisis
     *
     * No se modifica la factura.
     */
    public function confirmar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);

            echo json_encode([
                'success' => false,
                'message' => 'Método no permitido.'
            ]);

            return;
        }

        $idExamen = isset($_POST['id_examen'])
            ? (int)$_POST['id_examen']
            : 0;

        if ($idExamen <= 0) {
            echo json_encode([
                'success' => false,
                'message' => 'El examen seleccionado no es válido.'
            ]);

            return;
        }

        /*
         * Se utiliza la fecha/hora de PHP para evitar diferencias
         * de zona horaria con MariaDB.
         *
         * Incluye milisegundos porque fecha_muestra es DATETIME(3).
         */
        $fechaMuestra = date('Y-m-d H:i:s.v');

        $resultado = $this->model->confirmarMuestra(
            $idExamen,
            $fechaMuestra
        );

        header('Content-Type: application/json; charset=utf-8');

        if ($resultado) {
            echo json_encode([
                'success' => true,
                'message' => 'La toma de muestra fue confirmada correctamente.'
            ]);

            return;
        }

        echo json_encode([
            'success' => false,
            'message' => 'No fue posible confirmar la toma de muestra. El examen puede haber sido procesado anteriormente.'
        ]);
    }
}

