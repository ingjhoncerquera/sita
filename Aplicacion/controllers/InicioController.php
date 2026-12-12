<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/InicioModel.php';

class InicioController extends Controller
{
    private $inicioModel;

    public function __construct()
    {
        $this->inicioModel = new InicioModel();
    }

    public function index()
    {
        $datos = [
            'titulo' => 'Inicio',
            'estadisticas' => $this->inicioModel->obtenerEstadisticas(),
            'examenesPorEstado' => $this->inicioModel->obtenerExamenesPorEstado(),
            'facturasPorEstado' => $this->inicioModel->obtenerFacturasPorEstado(),
            'resumenEconomico' => $this->inicioModel->obtenerResumenEconomico()
        ];

        $this->view('inicio/index', $datos);
    }
}
?>