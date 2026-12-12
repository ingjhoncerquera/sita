<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/ResultadoModel.php';


class ResultadoPacientePDFController
{
    private $modelo;
    private $db;


    /**
     * =========================================================
     * CONSTRUCTOR
     * =========================================================
     */
    public function __construct()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $this->modelo = new ResultadoModel();

        $database = new Database();

        /*
         * IMPORTANTE:
         *
         * En este proyecto la conexión se obtiene
         * mediante conectar().
         */
        $this->db = $database->conectar();
    }


    /**
     * =========================================================
     * INDEX
     * =========================================================
     */
    public function index()
    {
        return $this->generar();
    }


    /**
     * =========================================================
     * IMPRIMIR
     * =========================================================
     */
    public function imprimir()
    {
        return $this->generar();
    }


    /**
     * =========================================================
     * GENERAR PDF
     * =========================================================
     */
    public function generar()
    {
        /*
         * =====================================================
         * AUTORIZACIÓN
         * =====================================================
         */
        $autorizacion = trim(
            (string)(
                $_GET['autorizacion']
                ?? ''
            )
        );


        /*
         * =====================================================
         * VALIDAR AUTORIZACIÓN
         * =====================================================
         */
        if ($autorizacion === '') {

            http_response_code(400);

            exit(
                'No se recibió la autorización.'
            );
        }


        /*
         * =====================================================
         * OBTENER PACIENTE DE LA SESIÓN
         * =====================================================
         *
         * Se soportan las siguientes posibilidades:
         *
         * 1. $_SESSION['portal_paciente_id']
         *
         * 2. $_SESSION['usuario']['id_paciente']
         *
         * 3. $_SESSION['usuario']['identificacion']
         *
         * Esto permite trabajar tanto con el portal actual
         * como con la sesión normal del usuario Invitado.
         */
        $valorPaciente = '';


        /*
         * -----------------------------------------------------
         * OPCIÓN 1:
         * portal_paciente_id
         * -----------------------------------------------------
         */
        if (
            isset(
                $_SESSION['portal_paciente_id']
            )
            &&
            trim(
                (string)(
                    $_SESSION['portal_paciente_id']
                )
            ) !== ''
        ) {

            $valorPaciente =
                trim(
                    (string)(
                        $_SESSION['portal_paciente_id']
                    )
                );
        }


        /*
         * -----------------------------------------------------
         * OPCIÓN 2:
         * usuario.id_paciente
         * -----------------------------------------------------
         */
        if (
            $valorPaciente === ''
            &&
            isset(
                $_SESSION['usuario']['id_paciente']
            )
            &&
            trim(
                (string)(
                    $_SESSION['usuario']['id_paciente']
                )
            ) !== ''
        ) {

            $valorPaciente =
                trim(
                    (string)(
                        $_SESSION['usuario']['id_paciente']
                    )
                );
        }


        /*
         * -----------------------------------------------------
         * OPCIÓN 3:
         * usuario.identificacion
         * -----------------------------------------------------
         */
        if (
            $valorPaciente === ''
            &&
            isset(
                $_SESSION['usuario']['identificacion']
            )
            &&
            trim(
                (string)(
                    $_SESSION['usuario']['identificacion']
                )
            ) !== ''
        ) {

            $valorPaciente =
                trim(
                    (string)(
                        $_SESSION['usuario']['identificacion']
                    )
                );
        }


        /*
         * =====================================================
         * VALIDAR PACIENTE AUTENTICADO
         * =====================================================
         */
        if ($valorPaciente === '') {

            http_response_code(403);

            exit(
                'No se encontró el paciente autenticado.'
            );
        }


        /*
         * =====================================================
         * RESOLVER ID INTERNO DEL PACIENTE
         * =====================================================
         *
         * La sesión puede contener:
         *
         *     id_paciente
         *
         * o:
         *
         *     identificación
         *
         * Se soportan ambos casos.
         */
        $idPaciente =
            $this->obtenerIdPaciente(
                $valorPaciente
            );


        if ($idPaciente <= 0) {

            http_response_code(403);

            exit(
                'No fue posible identificar el paciente autenticado.'
            );
        }


        /*
         * =====================================================
         * OBTENER EXÁMENES DE LA AUTORIZACIÓN
         * =====================================================
         */
        $examenes =
            $this->modelo
                ->obtenerExamenesParaImprimirPorAutorizacionPaciente(
                    $autorizacion,
                    $idPaciente
                );


        /*
         * =====================================================
         * COMPROBAR ERROR REAL DEL MODELO
         * =====================================================
         *
         * Los métodos del ResultadoModel capturan las
         * excepciones PDO y las almacenan en $ultimoError.
         *
         * Si existe un error SQL, no debemos mostrar
         * simplemente "No se encontraron resultados".
         */
        $errorModelo = '';


        if (
            method_exists(
                $this->modelo,
                'obtenerUltimoError'
            )
        ) {

            $errorModelo =
                trim(
                    (string)(
                        $this->modelo
                            ->obtenerUltimoError()
                    )
                );
        }


        if ($errorModelo !== '') {

            http_response_code(500);

            exit(
                'Error al consultar los resultados: ' .
                htmlspecialchars(
                    $errorModelo,
                    ENT_QUOTES,
                    'UTF-8'
                )
            );
        }


        /*
         * =====================================================
         * VALIDAR EXÁMENES
         * =====================================================
         */
        if (
            !is_array($examenes)
            ||
            empty($examenes)
        ) {

            http_response_code(404);

            exit(
                'No se encontraron resultados para esta autorización.'
            );
        }


        /*
         * =====================================================
         * OBTENER RESULTADOS
         * =====================================================
         */
        $resultados =
            $this->modelo
                ->obtenerResultadosParaImprimirPorAutorizacionPaciente(
                    $autorizacion,
                    $idPaciente
                );


        /*
         * =====================================================
         * COMPROBAR ERROR REAL DEL MODELO
         * =====================================================
         */
        $errorModelo = '';


        if (
            method_exists(
                $this->modelo,
                'obtenerUltimoError'
            )
        ) {

            $errorModelo =
                trim(
                    (string)(
                        $this->modelo
                            ->obtenerUltimoError()
                    )
                );
        }


        if ($errorModelo !== '') {

            http_response_code(500);

            exit(
                'Error al consultar los resultados del examen: ' .
                htmlspecialchars(
                    $errorModelo,
                    ENT_QUOTES,
                    'UTF-8'
                )
            );
        }


        if (!is_array($resultados)) {

            $resultados = [];
        }


        /*
         * =====================================================
         * NORMALIZAR EXÁMENES
         * =====================================================
         */
        foreach (
            $examenes
            as &$examenItem
        ) {

            $idExamen = (int)(
                $examenItem['id_examen']
                ??
                $examenItem['examenId']
                ??
                $examenItem['examen_id']
                ??
                $examenItem['idExamen']
                ??
                0
            );


            $examenItem['id_examen'] =
                $idExamen;

            $examenItem['examenId'] =
                $idExamen;

            $examenItem['examen_id'] =
                $idExamen;

            $examenItem['idExamen'] =
                $idExamen;


            if (
                !isset(
                    $examenItem['autorizacion']
                )
                ||
                trim(
                    (string)(
                        $examenItem['autorizacion']
                        ?? ''
                    )
                ) === ''
            ) {

                $examenItem['autorizacion'] =
                    $autorizacion;
            }
        }

        unset($examenItem);


        /*
         * =====================================================
         * NORMALIZAR RESULTADOS
         * =====================================================
         */
        foreach (
            $resultados
            as &$resultadoItem
        ) {

            $idExamen = (int)(
                $resultadoItem['id_examen']
                ??
                $resultadoItem['examenId']
                ??
                $resultadoItem['examen_id']
                ??
                $resultadoItem['idExamen']
                ??
                0
            );


            $resultadoItem['id_examen'] =
                $idExamen;

            $resultadoItem['examenId'] =
                $idExamen;

            $resultadoItem['examen_id'] =
                $idExamen;

            $resultadoItem['idExamen'] =
                $idExamen;


            if (
                !isset(
                    $resultadoItem['autorizacion']
                )
                ||
                trim(
                    (string)(
                        $resultadoItem['autorizacion']
                        ?? ''
                    )
                ) === ''
            ) {

                $resultadoItem['autorizacion'] =
                    $autorizacion;
            }
        }

        unset($resultadoItem);


        /*
         * =====================================================
         * EXAMEN PRINCIPAL
         * =====================================================
         */
        $examen =
            $examenes[0];


        /*
         * =====================================================
         * VARIABLES PARA LA VISTA
         * =====================================================
         */
        $porAutorizacion =
            true;


        $autorizacionInforme =
            $autorizacion;


        /*
         * =====================================================
         * AGRUPAR RESULTADOS POR ÁREA
         * =====================================================
         */
        $resultadosPorArea = [];


        foreach (
            $resultados
            as $resultado
        ) {

            $area = trim(
                (string)(
                    $resultado['area_nombre']
                    ??
                    $resultado['area']
                    ??
                    ''
                )
            );


            if ($area === '') {

                $area =
                    'OTROS RESULTADOS';
            }


            if (
                !isset(
                    $resultadosPorArea[$area]
                )
            ) {

                $resultadosPorArea[$area] = [];
            }


            $resultadosPorArea[$area][] =
                $resultado;
        }


        /*
         * =====================================================
         * AGRUPAR RESULTADOS POR TIPO
         * =====================================================
         */
        $resultadosPorTipo = [];


        foreach (
            $resultados
            as $resultado
        ) {

            $tipoId = (int)(
                $resultado['tipo_parametroId']
                ??
                $resultado['tipo_parametro_id']
                ??
                $resultado['id_tipo_parametro']
                ??
                $resultado['tipoId']
                ??
                $resultado['tipo_id']
                ??
                0
            );


            $tipoNombre = trim(
                (string)(
                    $resultado['tipo_parametro_nombre']
                    ??
                    $resultado['tipo_nombre']
                    ??
                    ''
                )
            );


            /*
             * -------------------------------------------------
             * MICROSCOPIA
             * -------------------------------------------------
             */
            if (
                $tipoId === 1
                &&
                $tipoNombre === ''
            ) {

                $tipoNombre =
                    'Microscopia';
            }


            /*
             * -------------------------------------------------
             * SI NO EXISTE TIPO, UTILIZAR ÁREA
             * -------------------------------------------------
             */
            if ($tipoNombre === '') {

                $tipoNombre =
                    trim(
                        (string)(
                            $resultado['area_nombre']
                            ??
                            ''
                        )
                    );
            }


            /*
             * -------------------------------------------------
             * ÚLTIMO RECURSO
             * -------------------------------------------------
             */
            if ($tipoNombre === '') {

                $tipoNombre =
                    $tipoId > 0
                    ? 'Tipo ' . $tipoId
                    : 'OTROS RESULTADOS';
            }


            /*
             * -------------------------------------------------
             * CLAVE DEL GRUPO
             * -------------------------------------------------
             */
            $claveTipo =
                $tipoId > 0
                ? (string)$tipoId
                : md5(
                    strtoupper(
                        $tipoNombre
                    )
                );


            if (
                !isset(
                    $resultadosPorTipo[$claveTipo]
                )
            ) {

                $resultadosPorTipo[$claveTipo] = [

                    'nombre' =>
                        $tipoNombre,

                    'resultados' =>
                        []
                ];
            }


            $resultadosPorTipo[
                $claveTipo
            ]['resultados'][] =
                $resultado;
        }


        /*
         * =====================================================
         * INDICADOR PARA LA VISTA
         * =====================================================
         */
        $usarResultadosPorTipo =
            !empty(
                $resultadosPorTipo
            );


        /*
         * =====================================================
         * GERENTE
         * =====================================================
         */
        $gerente = null;


        try {

            $gerente =
                $this->modelo
                    ->obtenerGerenteActiva();

        } catch (
            Throwable $e
        ) {

            $gerente = null;
        }


        /*
         * =====================================================
         * GENERAR HTML DEL PDF
         * =====================================================
         */
        ob_start();


        require __DIR__ .
            '/../views/resultados/imprimirPacientePDF.php';


        $html =
            ob_get_clean();


        /*
         * =====================================================
         * VALIDAR HTML
         * =====================================================
         */
        if (
            trim(
                (string)$html
            ) === ''
        ) {

            http_response_code(500);

            exit(
                'No fue posible generar el contenido del PDF.'
            );
        }


        /*
         * =====================================================
         * NOMBRE DEL ARCHIVO
         * =====================================================
         */
        $nombreAutorizacion =
            preg_replace(
                '/[^A-Za-z0-9_-]/',
                '_',
                $autorizacion
            );


        if (
            $nombreAutorizacion === ''
        ) {

            $nombreAutorizacion =
                'autorizacion';
        }


        $nombreArchivo =
            'resultado-' .
            $nombreAutorizacion .
            '.pdf';


        /*
         * =====================================================
         * RENDERIZAR PDF
         * =====================================================
         */
        return $this->renderizarPdf(
            $html,
            $nombreArchivo
        );
    }


    /**
     * =========================================================
     * OBTENER ID DEL PACIENTE
     * =========================================================
     */
    private function obtenerIdPaciente(
        $valorPaciente
    ) {

        $valorPaciente =
            trim(
                (string)$valorPaciente
            );


        if (
            $valorPaciente === ''
        ) {

            return 0;
        }


        /*
         * =====================================================
         * BUSCAR POR ID_PACIENTE
         * =====================================================
         */
        $sql = "
            SELECT
                id_paciente

            FROM pacientes

            WHERE id_paciente = :valor

            LIMIT 1
        ";


        $stmt =
            $this->db->prepare(
                $sql
            );


        $stmt->execute([
            ':valor' =>
                $valorPaciente
        ]);


        $paciente =
            $stmt->fetch(
                PDO::FETCH_ASSOC
            );


        if (
            is_array($paciente)
            &&
            isset(
                $paciente['id_paciente']
            )
        ) {

            return (int)(
                $paciente['id_paciente']
            );
        }


        /*
         * =====================================================
         * BUSCAR POR IDENTIFICACIÓN
         * =====================================================
         */
        $sql = "
            SELECT
                id_paciente

            FROM pacientes

            WHERE TRIM(
                identificacion
            ) = TRIM(
                :identificacion
            )

            LIMIT 1
        ";


        $stmt =
            $this->db->prepare(
                $sql
            );


        $stmt->execute([
            ':identificacion' =>
                $valorPaciente
        ]);


        $paciente =
            $stmt->fetch(
                PDO::FETCH_ASSOC
            );


        if (
            is_array($paciente)
            &&
            isset(
                $paciente['id_paciente']
            )
        ) {

            return (int)(
                $paciente['id_paciente']
            );
        }


        return 0;
    }


    /**
     * =========================================================
     * RENDERIZAR PDF
     * =========================================================
     */
    private function renderizarPdf(
        $html,
        $nombreArchivo
    ) {

        $autoload =
            __DIR__ .
            '/../vendor/autoload.php';


        /*
         * =====================================================
         * VALIDAR DOMPDF
         * =====================================================
         */
        if (
            !file_exists(
                $autoload
            )
        ) {

            http_response_code(500);

            exit(
                'No se encontró Dompdf.'
            );
        }


        require_once $autoload;


        /*
         * =====================================================
         * CREAR DOMPDF
         * =====================================================
         */
        $dompdf =
            new \Dompdf\Dompdf();


        /*
         * =====================================================
         * OPCIONES DOMPDF
         * =====================================================
         */
        $dompdf->set_option(
            'isRemoteEnabled',
            true
        );


        $dompdf->set_option(
            'isHtml5ParserEnabled',
            true
        );


        $dompdf->set_option(
            'defaultFont',
            'DejaVu Sans'
        );


        /*
         * =====================================================
         * CARGAR HTML
         * =====================================================
         */
        $dompdf->loadHtml(
            $html,
            'UTF-8'
        );


        /*
         * =====================================================
         * TAMAÑO Y ORIENTACIÓN
         * =====================================================
         */
        $dompdf->setPaper(
            'letter',
            'portrait'
        );


        /*
         * =====================================================
         * RENDERIZAR
         * =====================================================
         */
        $dompdf->render();


        /*
         * =====================================================
         * DESCARGAR
         * =====================================================
         */
        $dompdf->stream(
            $nombreArchivo,
            [
                'Attachment' => true
            ]
        );


        exit;
    }
}

?>