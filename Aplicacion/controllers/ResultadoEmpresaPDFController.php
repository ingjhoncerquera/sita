<?php

require_once __DIR__ . '/../models/ResultadoModel.php';

class ResultadoEmpresaPDFController
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new ResultadoModel();
    }

    public function index()
    {
        return $this->generar();
    }

    public function imprimir()
    {
        return $this->generar();
    }

    public function generar()
    {
        $autorizacion = trim((string)($_GET['autorizacion'] ?? ''));

        if ($autorizacion === '') {
            http_response_code(400);
            exit('No se recibió la autorización.');
        }

        $examenes = $this->modelo->obtenerExamenesParaImprimirPorAutorizacion($autorizacion);

        if (empty($examenes)) {
            http_response_code(404);
            exit('No se encontraron exámenes para esta autorización.');
        }

        $resultados = $this->modelo->obtenerResultadosParaImprimirPorAutorizacion($autorizacion);
        $examen = $examenes[0];
        $porAutorizacion = true;
        $autorizacionInforme = $autorizacion;

        $this->prepararDatos($examenes, $resultados);

        ob_start();
        require __DIR__ . '/../views/resultados/imprimirEmpresaPDF.php';
        $html = ob_get_clean();

        return $this->renderizarPdf($html, 'resultado-empresa-' . preg_replace('/[^A-Za-z0-9_-]/', '_', $autorizacion) . '.pdf');
    }

    private function prepararDatos(&$examenes, &$resultados)
    {
        $resultadosPorArea = [];
        $resultadosPorTipo = [];

        foreach ($resultados as $resultado) {
            $area = trim((string)($resultado['area_nombre'] ?? ''));
            if ($area === '') {
                $area = 'OTROS RESULTADOS';
            }

            $resultadosPorArea[$area][] = $resultado;

            $tipoId = (int)(
                $resultado['tipo_parametroId']
                ?? $resultado['tipo_parametro_id']
                ?? $resultado['id_tipo_parametro']
                ?? 0
            );

            $tipoNombre = trim((string)($resultado['tipo_parametro_nombre'] ?? ''));
            if ($tipoId === 1 && $tipoNombre === '') {
                $tipoNombre = 'Microscopia';
            }
            if ($tipoNombre === '') {
                $tipoNombre = $tipoId > 0 ? 'Tipo ' . $tipoId : $area;
            }

            $clave = $tipoId > 0 ? $tipoId : md5($tipoNombre);
            if (!isset($resultadosPorTipo[$clave])) {
                $resultadosPorTipo[$clave] = [
                    'nombre' => $tipoNombre,
                    'resultados' => []
                ];
            }
            $resultadosPorTipo[$clave]['resultados'][] = $resultado;
        }

        foreach ($examenes as &$item) {
            $id = (int)($item['id_examen'] ?? 0);
            $item['id_examen'] = $id;
            $item['examenId'] = $id;
            $item['examen_id'] = $id;
            $item['idExamen'] = $id;
        }
        unset($item);

        foreach ($resultados as &$resultado) {
            $id = (int)($resultado['id_examen'] ?? $resultado['examenId'] ?? 0);
            $resultado['id_examen'] = $id;
            $resultado['examenId'] = $id;
            $resultado['examen_id'] = $id;
            $resultado['idExamen'] = $id;
        }
        unset($resultado);

        $GLOBALS['resultadosPorArea'] = $resultadosPorArea;
        $GLOBALS['resultadosPorTipo'] = $resultadosPorTipo;
        $GLOBALS['usarResultadosPorTipo'] = !empty($resultadosPorTipo);
    }

    private function renderizarPdf($html, $nombreArchivo)
    {
        $autoload = __DIR__ . '/../vendor/autoload.php';

        if (!file_exists($autoload)) {
            http_response_code(500);
            exit('No se encontró Dompdf.');
        }

        require_once $autoload;

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->set_option('isRemoteEnabled', true);
        $dompdf->set_option('isHtml5ParserEnabled', true);
        $dompdf->set_option('defaultFont', 'DejaVu Sans');
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('letter', 'portrait');
        $dompdf->render();
        $dompdf->stream($nombreArchivo, ['Attachment' => true]);
        exit;
    }
}
