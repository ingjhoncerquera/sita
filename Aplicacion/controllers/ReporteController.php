<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/ReporteModel.php';

class ReporteController
{
    private ReporteModel $model;

    public function __construct()
    {
        $database = new Database();
        $db = $database->conectar();
        $this->model = new ReporteModel($db);
    }

    public function index(): void
    {
        $seccion = trim($_GET['seccion'] ?? 'resultados');

        if (!in_array($seccion, ['resultados', 'facturacion'], true)) {
            $seccion = 'resultados';
        }

        $desde = trim($_GET['desde'] ?? date('Y-m-01'));
        $hasta = trim($_GET['hasta'] ?? date('Y-m-d'));

        if ($desde === '') {
            $desde = date('Y-m-01');
        }

        if ($hasta === '') {
            $hasta = date('Y-m-d');
        }

        $empresa = (int)($_GET['empresa'] ?? 0);
        $contrato = (int)($_GET['contrato'] ?? 0);

        $empresas = $this->model->listarEmpresas();
        $contratos = $this->model->listarContratos($empresa > 0 ? $empresa : null);

        $filtros = [
            'desde' => $desde,
            'hasta' => $hasta,
            'empresa' => $empresa,
            'contrato' => $contrato,
            'paciente' => trim($_GET['paciente'] ?? ''),
            'autorizacion' => trim($_GET['autorizacion'] ?? ''),
            'cups' => trim($_GET['cups'] ?? ''),
            'estado_resultado' => trim($_GET['estado_resultado'] ?? ''),
            'estado_factura' => trim($_GET['estado_factura'] ?? ''),
            'factura' => trim($_GET['factura'] ?? '')
        ];

        $resumenGeneral = $this->model->obtenerResumenGeneral(
            $desde,
            $hasta,
            $empresa > 0 ? $empresa : null,
            $contrato > 0 ? $contrato : null
        );

        $resultados = [];
        $facturas = [];
        $resumenEmpresas = [];

        if ($seccion === 'resultados') {
            $resultados = $this->model->obtenerResultados($filtros);
        } else {
            $facturas = $this->model->obtenerFacturacion($filtros);
            $resumenEmpresas = $this->model->obtenerResumenPorEmpresa($filtros);
        }

        $titulo = 'Reportes';

        require_once __DIR__ . '/../views/reportes/index.php';
    }

    public function exportarResultados(): void
    {
        $filtros = $this->leerFiltros();
        $filas = $this->model->obtenerResultados($filtros);

        $columnas = [
            'ID Resultado' => 'id_resultado',
            'Estado Resultado' => 'estado_resultado',
            'Resultado' => 'resultado',
            'Parámetro' => 'parametro_nombre',
            'Método' => 'parametro_metodo',
            'Unidad' => 'parametro_unidad',
            'Valor Referencia' => 'valor_referencia',
            'Código Máquina' => 'codigo_maquina',
            'ID Examen' => 'id_examen',
            'Cantidad' => 'cantidad',
            'Precio Examen' => 'precio_examen',
            'Fecha Muestra' => 'fecha_muestra',
            'Fecha Análisis' => 'fecha_analisis',
            'Fecha Resultado' => 'fecha_resultado',
            'Profesional' => 'profesional',
            'Estado Examen' => 'estado_examen',
            'Observación Examen' => 'observacion_examen',
            'Factura' => 'id_factura',
            'Autorización' => 'autorizacion',
            'Fecha Factura' => 'fecha_factura',
            'Total Factura' => 'total_factura',
            'Estado Factura' => 'estado_factura',
            'Tipo Identificación' => 'tipo_identificacion',
            'Identificación Paciente' => 'identificacion',
            'Paciente' => 'paciente_nombres',
            'Fecha Nacimiento' => 'fecha_nacimiento',
            'Edad' => 'edad',
            'Sexo' => 'sexo',
            'Correo' => 'paciente_email',
            'Teléfono' => 'paciente_telefono',
            'Dirección' => 'paciente_direccion',
            'Tipo Paciente' => 'tipo_paciente',
            'Incapacidad' => 'incapacidad',
            'Zona' => 'zona',
            'Código EPS' => 'eps_codigo',
            'EPS' => 'eps_nombre',
            'Contrato' => 'contrato_nombre',
            'Inicio Contrato' => 'contrato_fecha_inicio',
            'Fin Contrato' => 'contrato_fecha_fin',
            'NIT Empresa' => 'empresa_nit',
            'Código Empresa' => 'empresa_codigo',
            'Empresa' => 'empresa_nombre',
            'Sigla Empresa' => 'empresa_sigla',
            'Tipo Empresa' => 'empresa_tipo',
            'CUPS' => 'cups_codigo',
            'Examen / Procedimiento' => 'cups_nombre',
            'Descripción CUPS' => 'cups_descripcion',
            'Servicio' => 'servicio_nombre',
            'Área' => 'area_nombre',
            'Técnica' => 'tecnica',
            'Vía Ingreso' => 'via_ingreso',
            'Sede' => 'sede_nombre'
        ];

        $this->enviarExcel('reporte_resultados_' . date('Ymd_His') . '.xls', $columnas, $filas);
    }

    public function exportarFacturacion(): void
    {
        $filtros = $this->leerFiltros();
        $filas = $this->model->obtenerFacturacion($filtros);

        $columnas = [
            'Factura' => 'id_factura',
            'Autorización' => 'autorizacion',
            'Fecha' => 'fecha',
            'Estado' => 'estado',
            'Vía Ingreso' => 'via_ingreso',
            'Cantidad Exámenes' => 'cantidad_examenes',
            'Unidades' => 'cantidad_unidades',
            'Total Factura' => 'total',
            'Tipo Identificación' => 'tipo_identificacion',
            'Identificación Paciente' => 'identificacion',
            'Paciente' => 'paciente_nombres',
            'Teléfono Paciente' => 'paciente_telefono',
            'Contrato' => 'contrato_nombre',
            'Inicio Contrato' => 'contrato_fecha_inicio',
            'Fin Contrato' => 'contrato_fecha_fin',
            'NIT Empresa' => 'empresa_nit',
            'Código Empresa' => 'empresa_codigo',
            'Empresa' => 'empresa_nombre',
            'Sigla Empresa' => 'empresa_sigla',
            'Tipo Empresa' => 'empresa_tipo',
            'Sede' => 'sede_nombre'
        ];

        $this->enviarExcel('reporte_facturacion_' . date('Ymd_His') . '.xls', $columnas, $filas);
    }

    private function leerFiltros(): array
    {
        return [
            'desde' => trim($_GET['desde'] ?? date('Y-m-01')),
            'hasta' => trim($_GET['hasta'] ?? date('Y-m-d')),
            'empresa' => (int)($_GET['empresa'] ?? 0),
            'contrato' => (int)($_GET['contrato'] ?? 0),
            'paciente' => trim($_GET['paciente'] ?? ''),
            'autorizacion' => trim($_GET['autorizacion'] ?? ''),
            'cups' => trim($_GET['cups'] ?? ''),
            'estado_resultado' => trim($_GET['estado_resultado'] ?? ''),
            'estado_factura' => trim($_GET['estado_factura'] ?? ''),
            'factura' => trim($_GET['factura'] ?? '')
        ];
    }

    private function enviarExcel(string $nombreArchivo, array $columnas, array $filas): void
    {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $nombreArchivo . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        echo "\xEF\xBB\xBF";
        echo '<html><head><meta charset="UTF-8"></head><body>';
        echo '<table border="1">';
        echo '<thead><tr>';

        foreach (array_keys($columnas) as $titulo) {
            echo '<th>' . htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') . '</th>';
        }

        echo '</tr></thead><tbody>';

        foreach ($filas as $fila) {
            echo '<tr>';

            foreach ($columnas as $campo) {
                $valor = $fila[$campo] ?? '';

                if (is_numeric($valor) && in_array($campo, ['total', 'total_factura', 'precio_examen'], true)) {
                    $valor = number_format((float)$valor, 2, '.', '');
                }

                echo '<td>' . htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8') . '</td>';
            }

            echo '</tr>';
        }

        echo '</tbody></table></body></html>';
        exit;
    }
}