<?php 
 
require_once __DIR__ . '/../models/ResultadoModel.php'; 
 
class ResultadoController 
{ 
    private $model; 
 
 
    /* 
     * ========================================================= 
     * CONSTRUCTOR 
     * ========================================================= 
     */ 
    public function __construct() 
    { 
        $this->model = new ResultadoModel(); 
    } 
 
 
    /* 
     * ========================================================= 
     * LISTADO DE EXÁMENES EN PROCESO DE ANÁLISIS 
     * ========================================================= 
     */ 
    public function index() 
    { 
        $areaId = isset($_GET['area_id']) 
            ? (int)$_GET['area_id'] 
            : 0; 
 
        $buscar = isset($_GET['buscar']) 
            ? trim($_GET['buscar']) 
            : ''; 
 
        /* 
         * Obtener las áreas que actualmente 
         * tienen exámenes en proceso de análisis. 
         */ 
        $areas = 
            $this->model->obtenerAreasEnProceso(); 
 
        /* 
         * Si se seleccionó un área, 
         * mostrar solamente sus exámenes. 
         * 
         * Si no se seleccionó área, 
         * mantener el listado original. 
         */ 
        if ($areaId > 0) { 
 
            $examenes = 
                $this->model->obtenerExamenesEnProcesoPorArea( 
                    $areaId 
                ); 
 
        } else { 
 
            $examenes = 
                $this->model->obtenerExamenesEnProceso(); 
        } 
 
        /* 
         * Variables utilizadas por la vista 
         * para conservar el contexto de trabajo. 
         */ 
        $areaSeleccionada = 
            $areaId; 
 
        $buscarActual = 
            $buscar; 
 
        require __DIR__ . 
            '/../views/resultados/index.php'; 
    } 
 
 
    /* 
     * ========================================================= 
     * FORMULARIO PARA DIGITAR INDIVIDUALMENTE 
     * UN RESULTADO AUTOMÁTICO 
     * ========================================================= 
     * 
     * Este flujo permite digitar manualmente un resultado 
     * automático para UN SOLO examen. 
     * 
     * NO modifica el flujo normal de máquina. 
     * 
     * Solamente se utiliza cuando se selecciona 
     * expresamente un examen individual. 
     * ========================================================= 
     */ 
    public function manualIndividual() 
    { 
        $idExamen = isset($_GET['id_examen']) 
            ? (int)$_GET['id_examen'] 
            : 0; 
 
 
        if ($idExamen <= 0) { 
 
            $this->responder( 
                false, 
                'Examen no válido.' 
            ); 
 
            return; 
        } 
 
 
        /* 
         * Obtener información completa del examen. 
         */ 
        $examen = 
            $this->model->obtenerExamen( 
                $idExamen 
            ); 
 
 
        if (!$examen) { 
 
            $this->responder( 
                false, 
                'El examen no existe.' 
            ); 
 
            return; 
        } 
 
 
        /* 
         * El examen debe estar en proceso de análisis. 
         */ 
        if ( 
            $examen['estado'] !== 
            'En_Proceso_de_Analisis' 
        ) { 
 
            $this->responder( 
                false, 
                'El examen ya no se encuentra en proceso de análisis.' 
            ); 
 
            return; 
        } 
 
 
        /* 
         * Obtener parámetros automáticos activos. 
         * 
         * Solamente se cargan parámetros: 
         * 
         *   - Activos 
         *   - Automáticos 
         *   - Con código de máquina 
         * 
         * Esto permite realizar una digitación individual 
         * sin modificar el flujo normal de máquina. 
         */ 
        $parametros = 
            $this->model->obtenerParametrosAutomaticos( 
                $examen['procedimientoId'] 
            ); 
 
 
        if (empty($parametros)) { 
 
            $this->responder( 
                false, 
                'Este examen no tiene parámetros automáticos configurados.' 
            ); 
 
            return; 
        } 
 
 
        /* 
         * Obtener resultados que ya estén registrados 
         * para este examen. 
         */ 
        $resultados = 
            $this->model->obtenerResultadosExamen( 
                $idExamen 
            ); 
 
 
        /* 
         * Este flujo NO corresponde a PDF. 
         */ 
        $esResultadoPdf = false; 
 
 
        /* 
         * ===================================================== 
         * CONSERVAR ÁREA DE TRABAJO 
         * ===================================================== 
         */ 
        $areaTrabajoId = 
            isset($_GET['area_id']) 
                ? (int)$_GET['area_id'] 
                : 0; 
 
 
        $buscarTrabajo = 
            isset($_GET['buscar']) 
                ? trim($_GET['buscar']) 
                : ''; 
 
 
        /* 
         * Cargar la misma vista utilizada para 
         * el registro de resultados. 
         */ 
        require __DIR__ . 
            '/../views/resultados/manual.php'; 
    } 
 
 
    /* 
     * ========================================================= 
     * GUARDAR RESULTADO AUTOMÁTICO INDIVIDUAL 
     * ========================================================= 
     * 
     * Este flujo permite digitar manualmente un resultado 
     * automático para UN SOLO examen. 
     * 
     * NO modifica el flujo normal de máquina. 
     * 
     * Solamente guarda el resultado del examen seleccionado 
     * y posteriormente completa ese mismo examen. 
     * ========================================================= 
     */ 
    public function guardarIndividual() 
    { 
        $idExamen = isset($_POST['id_examen']) 
            ? (int)$_POST['id_examen'] 
            : 0; 
 
 
        /* 
         * ===================================================== 
         * CONSERVAR CONTEXTO DE ÁREA DE TRABAJO 
         * ===================================================== 
         */ 
        $contexto = [ 
            'area_id' => 
                (int)($_POST['area_id'] ?? 0), 
 
            'buscar' => 
                trim($_POST['buscar'] ?? '') 
        ]; 
 
 
        if ($idExamen <= 0) { 
 
            $this->responder( 
                false, 
                'Examen no válido.' 
            ); 
 
            return; 
        } 
 
 
        /* 
         * Obtener información completa del examen. 
         */ 
        $examen = 
            $this->model->obtenerExamen( 
                $idExamen 
            ); 
 
 
        if (!$examen) { 
 
            $this->responder( 
                false, 
                'El examen no existe.' 
            ); 
 
            return; 
        } 
 
 
        /* 
         * Verificar que el examen todavía 
         * esté en proceso de análisis. 
         */ 
        if ( 
            $examen['estado'] !== 
            'En_Proceso_de_Analisis' 
        ) { 
 
            $this->responder( 
                false, 
                'El examen ya no se encuentra en proceso de análisis.' 
            ); 
 
            return; 
        } 
 
 
        /* 
         * Obtener solamente los parámetros automáticos 
         * activos y configurados para máquina. 
         */ 
        $parametros = 
            $this->model->obtenerParametrosAutomaticos( 
                $examen['procedimientoId'] 
            ); 
 
 
        if (empty($parametros)) { 
 
            $this->responder( 
                false, 
                'Este examen no tiene parámetros automáticos configurados.' 
            ); 
 
            return; 
        } 
 
 
        /* 
         * Autorización de la factura. 
         */ 
        $autorizacion = 
            $examen['autorizacion'] ?? ''; 
 
 
        /* 
         * Resultados enviados desde el formulario. 
         */ 
        $resultadosPost = 
            isset($_POST['resultado']) 
                ? $_POST['resultado'] 
                : []; 
 
 
        /* 
         * Contador para saber si realmente 
         * se recibió algún resultado. 
         */ 
        $guardados = 0; 
 
 
        /* 
         * Guardar solamente los parámetros automáticos 
         * pertenecientes a ESTE examen. 
         */ 
        foreach ( 
            $parametros as $parametro 
        ) { 
 
            $idParametro = 
                (int)( 
                    $parametro['id_parametro'] 
                    ?? 0 
                ); 
 
 
            if ($idParametro <= 0) { 
                continue; 
            } 
 
 
            $valor = 
                isset( 
                    $resultadosPost[$idParametro] 
                ) 
                    ? trim( 
                        $resultadosPost[$idParametro] 
                    ) 
                    : ''; 
 
 
            /* 
             * Si está vacío, no hacemos nada. 
             */ 
            if ($valor === '') { 
                continue; 
            } 
 
 
            /* 
             * Guardar resultado individual. 
             * 
             * Se utiliza guardarResultado() 
             * porque esta digitación es manual, 
             * aunque el parámetro originalmente 
             * sea automático. 
             */ 
            $guardado = 
                $this->model->guardarResultado( 
                    $idExamen, 
                    $idParametro, 
                    $valor, 
                    $autorizacion 
                ); 
 
 
            if (!$guardado) { 
 
                $this->responder( 
                    false, 
                    'No fue posible guardar el resultado individual.' 
                ); 
 
                return; 
            } 
 
 
            $guardados++; 
        } 
 
 
        /* 
         * Verificar que se haya digitado por lo menos 
         * un resultado. 
         */ 
        if ($guardados <= 0) { 
 
            $this->responder( 
                false, 
                'Debe ingresar al menos un resultado.' 
            ); 
 
            return; 
        } 
 
 
        /* 
         * ===================================================== 
         * COMPLETAR EXAMEN 
         * ===================================================== 
         * 
         * Aquí NO verificamos todos los parámetros automáticos 
         * como en el flujo de máquina. 
         * 
         * La finalidad de esta acción es permitir que el usuario 
         * complete manualmente ESTE examen individual. 
         */ 
        $marcado = 
            $this->model->marcarAnalisisCompleto( 
                $idExamen 
            ); 
 
 
        if (!$marcado) { 
 
            $this->responder( 
                false, 
                'El resultado fue guardado, pero no fue posible completar el análisis.' 
            ); 
 
            return; 
        } 
 
 
        /* 
         * Todo correcto. 
         */ 
        $this->responder( 
            true, 
            'Resultado individual guardado correctamente. El análisis fue completado.', 
            true, 
            $contexto 
        ); 
    } 
 
 
    /* 
     * ========================================================= 
     * FORMULARIO PARA REGISTRAR RESULTADOS 
     * ========================================================= 
     * 
     * Si tiene parámetros: 
     *      formulario manual 
     * 
     * Si NO tiene parámetros: 
     *      formulario PDF 
     * ========================================================= 
     */ 
    public function manual() 
    { 
        $idExamen = isset($_GET['id_examen']) 
            ? (int)$_GET['id_examen'] 
            : 0; 
 
 
        if ($idExamen <= 0) { 
 
            $this->responder( 
                false, 
                'Examen no válido.' 
            ); 
 
            return; 
        } 
 
 
        /* 
         * Obtener información completa del examen. 
         */ 
        $examen = 
            $this->model->obtenerExamen( 
                $idExamen 
            ); 
 
 
        if (!$examen) { 
 
            $this->responder( 
                false, 
                'El examen no existe.' 
            ); 
 
            return; 
        } 
 
 
        /* 
         * El examen debe estar en proceso de análisis. 
         */ 
        if ( 
            $examen['estado'] !== 
            'En_Proceso_de_Analisis' 
        ) { 
 
            $this->responder( 
                false, 
                'El examen no se encuentra en proceso de análisis.' 
            ); 
 
            return; 
        } 
 
 
        /* 
         * Obtener parámetros manuales. 
         * 
         * ESTA ES LA REGLA PARA DETERMINAR EL TIPO 
         * DE RESULTADO. 
         */ 
        $parametros = 
            $this->model->obtenerParametrosManuales( 
                $examen['procedimientoId'] 
            ); 
 
 
        /* 
         * Obtener resultados ya registrados. 
         * 
         * Para PDF simplemente quedará vacío, 
         * pero lo mantenemos para no alterar 
         * el flujo existente. 
         */ 
        $resultados = 
            $this->model->obtenerResultadosExamen( 
                $idExamen 
            ); 
 
 
        /* 
         * Si no existen parámetros activos, 
         * el resultado se manejará mediante PDF. 
         */ 
        $esResultadoPdf = 
            empty($parametros); 
 
 
        /* 
         * ===================================================== 
         * CONSERVAR ÁREA DE TRABAJO 
         * ===================================================== 
         */ 
        $areaTrabajoId = 
            isset($_GET['area_id']) 
                ? (int)$_GET['area_id'] 
                : 0; 
 
 
        $buscarTrabajo = 
            isset($_GET['buscar']) 
                ? trim($_GET['buscar']) 
                : ''; 
 
 
        /* 
         * Cargar la vista. 
         */ 
        require __DIR__ . 
            '/../views/resultados/manual.php'; 
    } 
 
 
    /* 
     * ========================================================= 
     * GUARDAR RESULTADOS 
     * ========================================================= 
     */ 
    public function guardar() 
    { 
        $idExamen = isset($_POST['id_examen']) 
            ? (int)$_POST['id_examen'] 
            : 0; 
 
 
        /* 
         * ===================================================== 
         * CONSERVAR CONTEXTO DE ÁREA DE TRABAJO 
         * ===================================================== 
         */ 
        $contexto = [ 
            'area_id' => 
                (int)($_POST['area_id'] ?? 0), 
 
            'buscar' => 
                trim($_POST['buscar'] ?? '') 
        ]; 
 
 
        if ($idExamen <= 0) { 
 
            $this->responder( 
                false, 
                'Examen no válido.' 
            ); 
 
            return; 
        } 
 
 
        /* 
         * Verificar que el examen exista. 
         */ 
        $examen = 
            $this->model->obtenerExamen( 
                $idExamen 
            ); 
 
 
        if (!$examen) { 
 
            $this->responder( 
                false, 
                'El examen no existe.' 
            ); 
 
            return; 
        } 
 
 
        /* 
         * Verificar estado. 
         */ 
        if ( 
            $examen['estado'] !== 
            'En_Proceso_de_Analisis' 
        ) { 
 
            $this->responder( 
                false, 
                'El examen ya no se encuentra en proceso de análisis.' 
            ); 
 
            return; 
        } 
 
 
        /* 
         * ===================================================== 
         * OBTENER PARÁMETROS 
         * ===================================================== 
         */ 
        $parametros = 
            $this->model->obtenerParametrosManuales( 
                $examen['procedimientoId'] 
            ); 
 
 
        /* 
         * ===================================================== 
         * FLUJO PDF 
         * ===================================================== 
         * 
         * Si el procedimiento NO tiene parámetros 
         * manuales activos, el resultado debe ser PDF. 
         */ 
        if (empty($parametros)) { 
 
            $this->guardarPdf( 
                $idExamen, 
                $examen 
            ); 
 
            return; 
        } 
 
 
        /* 
         * ===================================================== 
         * FLUJO MANUAL EXISTENTE 
         * ===================================================== 
         */ 
 
        /* 
         * Autorización de la factura. 
         */ 
        $autorizacion = 
            $examen['autorizacion'] ?? ''; 
 
 
        /* 
         * Resultados enviados desde el formulario. 
         */ 
        $resultadosPost = 
            isset($_POST['resultado']) 
                ? $_POST['resultado'] 
                : []; 
 
 
        /*
         * Contador para verificar que se haya digitado
         * por lo menos un resultado.
         *
         * Los demás parámetros pueden quedar vacíos.
         */
        $guardados = 0;


        /*
         * Guardamos solamente los parámetros
         * que tengan un valor.
         *
         * Esto permite guardar parcialmente.
         */
        foreach (
            $parametros as $parametro
        ) {

            $idParametro =
                (int)(
                    $parametro['id_parametro']
                    ?? 0
                );


            if ($idParametro <= 0) {
                continue;
            }


            $valor =
                isset(
                    $resultadosPost[$idParametro]
                )
                    ? trim(
                        $resultadosPost[$idParametro]
                    )
                    : '';


            /*
             * Si está vacío, no hacemos nada.
             */
            if ($valor === '') {
                continue;
            }


            $guardado =
                $this->model->guardarResultado(
                    $idExamen,
                    $idParametro,
                    $valor,
                    $autorizacion
                );


            if (!$guardado) {

                $this->responder(
                    false,
                    'No fue posible guardar uno de los resultados.'
                );

                return;
            }


            $guardados++;
        }


        /*
         * Debe existir al menos un resultado para poder cerrar
         * el análisis. Los demás parámetros pueden quedar vacíos.
         */
        if ($guardados <= 0) {

            $this->responder(
                false,
                'Debe ingresar al menos un resultado.'
            );

            return;
        }


        /*
         * Una vez guardado al menos un resultado, el examen se
         * considera procesado y sale de la lista de pendientes.
         *
         * NO se exige que todos los parámetros tengan información,
         * porque algunos pueden no ser necesarios para el examen.
         */
        $marcado =
            $this->model->marcarAnalisisCompleto(
                $idExamen
            );


        if (!$marcado) {

            $this->responder(
                false,
                'Los resultados fueron guardados, pero no fue posible completar el análisis.'
            );

            return;
        }


        $this->responder(
            true,
            'Resultados guardados correctamente.',
            true,
            $contexto
        );
    }


    /* 
     * ========================================================= 
     * GUARDAR PDF 
     * ========================================================= 
     */ 
    private function guardarPdf( 
        $idExamen, 
        $examen 
    ) { 
 
        /* 
         * ===================================================== 
         * CONSERVAR CONTEXTO DE ÁREA DE TRABAJO 
         * ===================================================== 
         */ 
        $contexto = [ 
            'area_id' => 
                (int)($_POST['area_id'] ?? 0), 
 
            'buscar' => 
                trim($_POST['buscar'] ?? '') 
        ]; 
 
 
        /* 
         * Verificar que exista el archivo. 
         */ 
        if ( 
            !isset($_FILES['resultado_pdf']) 
        ) { 
 
            $this->responder( 
                false, 
                'Debe seleccionar un archivo PDF.' 
            ); 
 
            return; 
        } 
 
 
        $archivo = 
            $_FILES['resultado_pdf']; 
 
 
        /* 
         * Verificar errores de PHP. 
         */ 
        if ( 
            $archivo['error'] !== 
            UPLOAD_ERR_OK 
        ) { 
 
            $mensaje = 'No fue posible cargar el archivo PDF.'; 
 
 
            if ( 
                $archivo['error'] === 
                UPLOAD_ERR_INI_SIZE 
                || 
                $archivo['error'] === 
                UPLOAD_ERR_FORM_SIZE 
            ) { 
 
                $mensaje = 
                    'El archivo PDF supera el tamaño máximo permitido.'; 
            } 
 
 
            $this->responder( 
                false, 
                $mensaje 
            ); 
 
            return; 
        } 
 
 
        /* 
         * Verificar tamaño. 
         * 
         * Máximo: 10 MB. 
         */ 
        $maximoBytes = 
            10 * 1024 * 1024; 
 
 
        if ( 
            $archivo['size'] <= 0 
            || 
            $archivo['size'] > 
            $maximoBytes 
        ) { 
 
            $this->responder( 
                false, 
                'El PDF debe tener un tamaño válido y no superar los 10 MB.' 
            ); 
 
            return; 
        } 
 
 
        /* 
         * Verificar extensión. 
         */ 
        $extension = 
            strtolower( 
                pathinfo( 
                    $archivo['name'], 
                    PATHINFO_EXTENSION 
                ) 
            ); 
 
 
        if ($extension !== 'pdf') { 
 
            $this->responder( 
                false, 
                'El archivo seleccionado no tiene extensión PDF.' 
            ); 
 
            return; 
        } 
 
 
        /* 
         * Verificar MIME real. 
         */ 
        $mime = ''; 
 
        if ( 
            function_exists('finfo_open') 
        ) { 
 
            $finfo = 
                finfo_open( 
                    FILEINFO_MIME_TYPE 
                ); 
 
            if ($finfo) { 
 
                $mime = 
                    finfo_file( 
                        $finfo, 
                        $archivo['tmp_name'] 
                    ); 
 
                finfo_close($finfo); 
            } 
        } 
 
 
        if ( 
            $mime !== '' 
            && 
            $mime !== 'application/pdf' 
        ) { 
 
            $this->responder( 
                false, 
                'El archivo seleccionado no es un PDF válido.' 
            ); 
 
            return; 
        } 
 
 
        /* 
         * Directorio físico donde se almacenan 
         * los resultados PDF. 
         */ 
        $directorio = 
            __DIR__ . 
            '/../uploads/resultados/'; 
 
 
        /* 
         * Crear directorio si no existe. 
         */ 
        if ( 
            !is_dir($directorio) 
        ) { 
 
            if ( 
                !mkdir( 
                    $directorio, 
                    0755, 
                    true 
                ) 
            ) { 
 
                $this->responder( 
                    false, 
                    'No fue posible crear el directorio para almacenar el PDF.' 
                ); 
 
                return; 
            } 
        } 
 
 
        /* 
         * Nombre seguro y único. 
         */ 
        $nombreArchivo = 
            'resultado_' . 
            $idExamen . 
            '_' . 
            date('Ymd_His') . 
            '_' . 
            bin2hex( 
                random_bytes(4) 
            ) . 
            '.pdf'; 
 
 
        $rutaCompleta = 
            $directorio . 
            $nombreArchivo; 
 
 
        /* 
         * Mover archivo. 
         */ 
        if ( 
            !move_uploaded_file( 
                $archivo['tmp_name'], 
                $rutaCompleta 
            ) 
        ) { 
 
            $this->responder( 
                false, 
                'No fue posible guardar el archivo PDF en el servidor.' 
            ); 
 
            return; 
        } 
 
 
        /* 
         * Guardar nombre del archivo en la BD. 
         */ 
        $guardado = 
            $this->model->guardarResultadoPdf( 
                $idExamen, 
                $nombreArchivo 
            ); 
 
 
        if (!$guardado) { 
 
            /* 
             * Si la BD falla, eliminamos el archivo 
             * recién cargado para no dejar archivos huérfanos. 
             */ 
            if ( 
                file_exists( 
                    $rutaCompleta 
                ) 
            ) { 
 
                unlink( 
                    $rutaCompleta 
                ); 
            } 
 
 
            $detalle = 
                $this->model->obtenerUltimoError(); 
 
 
            $mensaje = 
                'El PDF fue recibido, pero no fue posible registrarlo en el examen.'; 
 
 
            /* 
             * No mostramos detalles SQL al usuario. 
             */ 
            if ( 
                $detalle !== '' 
            ) { 
 
                error_log( 
                    'Error guardando resultado PDF examen ' . 
                    $idExamen . 
                    ': ' . 
                    $detalle 
                ); 
            } 
 
 
            $this->responder( 
                false, 
                $mensaje 
            ); 
 
            return; 
        } 
 
 
        /* 
         * ===================================================== 
         * COMPLETAR ANÁLISIS 
         * ===================================================== 
         */ 
        $marcado = 
            $this->model->marcarAnalisisCompleto( 
                $idExamen 
            ); 
 
 
        if (!$marcado) { 
 
            $this->responder( 
                false, 
                'El PDF fue guardado correctamente, pero no fue posible completar el análisis.' 
            ); 
 
            return; 
        } 
 
 
        /* 
         * Todo correcto. 
         */ 
        $this->responder( 
            true, 
            'El resultado PDF fue cargado correctamente. El análisis fue completado.', 
            true, 
            $contexto 
        ); 
    } 
 
 
    /* 
     * ========================================================= 
     * FORMULARIO PARA CARGAR RESULTADOS DE MÁQUINA 
     * ========================================================= 
     * 
     * Este flujo es independiente de: 
     * 
     *   - Resultados manuales 
     *   - Resultados PDF 
     * 
     */ 
    public function maquina() 
    { 
        require __DIR__ . 
            '/../views/resultados/maquina.php'; 
    } 
 
 
    /* 
     * ========================================================= 
     * CARGAR ARCHIVO TXT DE LA MÁQUINA 
     * ========================================================= 
     * 
     * Formato: 
     * 
     * AUTORIZACION 
     * CODIGO_MAQUINA 
     * MUESTRA 
     * RESULTADO 
     * UNIDAD 
     * FECHA/HORA 
     * 
     * Ejemplo: 
     * 
     * 1378    URIC ACID    SER    6,19    mg/dL    22/09/2026 06:31:56 
     * 
     * La autorización es el dato principal. 
     */ 
    public function cargarMaquina() 
    { 
        /* 
         * ===================================================== 
         * VERIFICAR ARCHIVO 
         * ===================================================== 
         */ 
        if ( 
            !isset($_FILES['archivo_maquina']) 
        ) { 
 
            $this->responder( 
                false, 
                'Debe seleccionar el archivo TXT de la máquina.' 
            ); 
 
            return; 
        } 
 
 
        $archivo = 
            $_FILES['archivo_maquina']; 
 
 
        /* 
         * ===================================================== 
         * ERROR DE CARGA 
         * ===================================================== 
         */ 
        if ( 
            $archivo['error'] !== 
            UPLOAD_ERR_OK 
        ) { 
 
            $mensaje = 
                'No fue posible cargar el archivo de la máquina.'; 
 
 
            if ( 
                $archivo['error'] === 
                UPLOAD_ERR_INI_SIZE 
                || 
                $archivo['error'] === 
                UPLOAD_ERR_FORM_SIZE 
            ) { 
 
                $mensaje = 
                    'El archivo de la máquina supera el tamaño máximo permitido.'; 
            } 
 
 
            $this->responder( 
                false, 
                $mensaje 
            ); 
 
            return; 
        } 
 
 
        /* 
         * ===================================================== 
         * VERIFICAR TAMAÑO 
         * ===================================================== 
         * 
         * Máximo: 10 MB. 
         */ 
        $maximoBytes = 
            10 * 1024 * 1024; 
 
 
        if ( 
            $archivo['size'] <= 0 
            || 
            $archivo['size'] > 
            $maximoBytes 
        ) { 
 
            $this->responder( 
                false, 
                'El archivo debe tener un tamaño válido y no superar los 10 MB.' 
            ); 
 
            return; 
        } 
 
 
        /* 
         * ===================================================== 
         * VERIFICAR EXTENSIÓN 
         * ===================================================== 
         */ 
        $extension = 
            strtolower( 
                pathinfo( 
                    $archivo['name'], 
                    PATHINFO_EXTENSION 
                ) 
            ); 
 
 
        if ( 
            $extension !== 
            'txt' 
        ) { 
 
            $this->responder( 
                false, 
                'El archivo de la máquina debe tener extensión TXT.' 
            ); 
 
            return; 
        } 
 
 
        /* 
         * ===================================================== 
         * ABRIR ARCHIVO 
         * ===================================================== 
         */ 
        $rutaTemporal = 
            $archivo['tmp_name']; 
 
 
        $handle = 
            fopen( 
                $rutaTemporal, 
                'r' 
            ); 
 
 
        if ( 
            $handle === false 
        ) { 
 
            $this->responder( 
                false, 
                'No fue posible leer el archivo TXT de la máquina.' 
            ); 
 
            return; 
        } 
 
 
        /* 
         * ===================================================== 
         * CONTADORES 
         * ===================================================== 
         */ 
        $lineasProcesadas = 0; 
 
        $resultadosGuardados = 0; 
 
        $lineasOmitidas = 0; 
 
        $errores = []; 
 
        $detalleCarga = []; 
 
        $noEncontrados = 0; 
 
        $erroresGuardado = 0; 
 
        $yaCargados = 0; 
 
 
        /* 
         * ===================================================== 
         * LEER CADA LÍNEA 
         * ===================================================== 
         */ 
        while ( 
            ($linea = fgets($handle)) !== false 
        ) { 
 
            $lineasProcesadas++; 
 
 
            /* 
             * Eliminar espacios y saltos de línea. 
             */ 
            $linea = 
                trim( 
                    $linea 
                ); 
 
 
            /* 
             * Ignorar líneas vacías. 
             */ 
            if ( 
                $linea === '' 
            ) { 
 
                $lineasOmitidas++; 
 
                continue; 
            } 
 
 
            /* 
             * ================================================= 
             * SEPARAR COLUMNAS 
             * ================================================= 
             * 
             * El archivo utiliza TAB. 
             */ 
            $columnas = 
                preg_split( 
                    "/\t+/", 
                    $linea 
                ); 
 
 
            /* 
             * Mínimo: 
             * 
             * 0 = autorización 
             * 1 = código máquina 
             * 2 = muestra 
             * 3 = resultado 
             * 4 = unidad 
             * 5 = fecha/hora 
             */ 
            if ( 
                count($columnas) < 4 
            ) { 
 
                $mensajeError = 
                    'Formato inválido. Se requieren al menos 4 columnas.'; 
 
 
                $errores[] = 
                    'Línea ' . 
                    $lineasProcesadas . 
                    ': ' . 
                    $mensajeError; 
 
 
                $detalleCarga[] = 
                    [ 
                        'tipo' => 'error', 
                        'linea' => $lineasProcesadas, 
                        'autorizacion' => '', 
                        'codigo_maquina' => '', 
                        'resultado' => '', 
                        'examen' => '', 
                        'mensaje' => $mensajeError 
                    ]; 
 
 
                $erroresGuardado++; 
 
                continue; 
            } 
 
 
            /* 
             * ================================================= 
             * DATOS DE LA MÁQUINA 
             * ================================================= 
             */ 
            $autorizacion = 
                trim( 
                    (string)( 
                        $columnas[0] 
                        ?? '' 
                    ) 
                ); 
 
 
            $codigoMaquina = 
                trim( 
                    (string)( 
                        $columnas[1] 
                        ?? '' 
                    ) 
                ); 
 
 
            $resultado = 
                trim( 
                    (string)( 
                        $columnas[3] 
                        ?? '' 
                    ) 
                ); 
 
 
            /* 
             * ================================================= 
             * VALIDAR DATOS MÍNIMOS 
             * ================================================= 
             */ 
            if ( 
                $autorizacion === '' 
            ) { 
 
                $mensajeError = 
                    'Autorización vacía.'; 
 
 
                $errores[] = 
                    'Línea ' . 
                    $lineasProcesadas . 
                    ': ' . 
                    $mensajeError; 
 
 
                $detalleCarga[] = 
                    [ 
                        'tipo' => 'error', 
                        'linea' => $lineasProcesadas, 
                        'autorizacion' => '', 
                        'codigo_maquina' => $codigoMaquina, 
                        'resultado' => $resultado, 
                        'examen' => '', 
                        'mensaje' => $mensajeError 
                    ]; 
 
 
                $erroresGuardado++; 
 
                continue; 
            } 
 
 
            if ( 
                $codigoMaquina === '' 
            ) { 
 
                $mensajeError = 
                    'Código de máquina vacío.'; 
 
 
                $errores[] = 
                    'Línea ' . 
                    $lineasProcesadas . 
                    ': ' . 
                    $mensajeError; 
 
 
                $detalleCarga[] = 
                    [ 
                        'tipo' => 'error', 
                        'linea' => $lineasProcesadas, 
                        'autorizacion' => $autorizacion, 
                        'codigo_maquina' => '', 
                        'resultado' => $resultado, 
                        'examen' => '', 
                        'mensaje' => $mensajeError 
                    ]; 
 
 
                $erroresGuardado++; 
 
                continue; 
            } 
 
 
            if ( 
                $resultado === '' 
            ) { 
 
                $mensajeError = 
                    'Resultado vacío.'; 
 
 
                $errores[] = 
                    'Línea ' . 
                    $lineasProcesadas . 
                    ': ' . 
                    $mensajeError; 
 
 
                $detalleCarga[] = 
                    [ 
                        'tipo' => 'error', 
                        'linea' => $lineasProcesadas, 
                        'autorizacion' => $autorizacion, 
                        'codigo_maquina' => $codigoMaquina, 
                        'resultado' => '', 
                        'examen' => '', 
                        'mensaje' => $mensajeError 
                    ]; 
 
 
                $erroresGuardado++; 
 
                continue; 
            } 
 
 
            /* 
             * ================================================= 
             * BUSCAR EXAMEN 
             * ================================================= 
             * 
             * La autorización es el dato principal. 
             * 
             * El código de máquina confirma que el parámetro 
             * corresponde realmente al examen. 
             */ 
            $examen = 
                $this->model->obtenerExamenPorAutorizacionYCodigoMaquina( 
                    $autorizacion, 
                    $codigoMaquina 
                ); 
 
 
            if (!$examen) { 
 
                /* 
                 * ================================================= 
                 * VERIFICAR SI YA FUE CARGADO 
                 * ================================================= 
                 * 
                 * Si no existe un examen actualmente en proceso, 
                 * buscamos si el resultado ya fue registrado 
                 * anteriormente. 
                 * 
                 * Esto evita que una segunda carga del mismo TXT 
                 * aparezca como "No encontrado". 
                 */ 
                $resultadoYaCargado = 
                    $this->model->obtenerResultadoMaquinaYaCargado( 
                        $autorizacion, 
                        $codigoMaquina 
                    ); 
 
 
                if ($resultadoYaCargado) { 
 
                    $yaCargados++; 
 
 
                    $mensajeYaCargado = 
                        'El resultado ya fue cargado anteriormente.'; 
 
 
                    $detalleCarga[] = 
                        [ 
                            'tipo' => 'ya_cargado', 
                            'linea' => $lineasProcesadas, 
                            'autorizacion' => $autorizacion, 
                            'codigo_maquina' => $codigoMaquina, 
                            'resultado' => 
                                $resultadoYaCargado['resultado'] 
                                ?? $resultado, 
                            'examen' => 
                                $resultadoYaCargado['id_examen'] 
                                ?? '', 
                            'parametro' => 
                                $resultadoYaCargado['id_parametro'] 
                                ?? '', 
                            'parametro_nombre' => 
                                $resultadoYaCargado['parametro'] 
                                ?? '', 
                            'estado_examen' => 
                                $resultadoYaCargado['estado_examen'] 
                                ?? '', 
                            'estado_resultado' => 
                                $resultadoYaCargado['estado_resultado'] 
                                ?? '', 
                            'mensaje' => 
                                $mensajeYaCargado 
                        ]; 
 
 
                    continue; 
                } 
 
 
                /* 
                 * ================================================= 
                 * REALMENTE NO ENCONTRADO 
                 * ================================================= 
                 */ 
                $mensajeError = 
                    'No se encontró un examen en proceso de análisis para esta autorización y código de máquina.'; 
 
 
                $errores[] = 
                    'Línea ' . 
                    $lineasProcesadas . 
                    ': ' . 
                    $mensajeError . 
                    ' Autorización "' . 
                    $autorizacion . 
                    '", código "' . 
                    $codigoMaquina . 
                    '".'; 
 
 
                $detalleCarga[] = 
                    [ 
                        'tipo' => 'no_encontrado', 
                        'linea' => $lineasProcesadas, 
                        'autorizacion' => $autorizacion, 
                        'codigo_maquina' => $codigoMaquina, 
                        'resultado' => $resultado, 
                        'examen' => '', 
                        'mensaje' => $mensajeError 
                    ]; 
 
 
                $noEncontrados++; 
 
                continue; 
            } 
 
 
            /* 
             * ================================================= 
             * GUARDAR RESULTADO 
             * ================================================= 
             */ 
            $guardado = 
                $this->model->guardarResultadoMaquina( 
                    $examen['id_examen'], 
                    $examen['id_parametro'], 
                    $resultado, 
                    $autorizacion, 
                    $codigoMaquina 
                ); 
 
 
            if (!$guardado) { 
 
                $detalle = 
                    $this->model->obtenerUltimoError(); 
 
                $mensajeError = 
                    'No fue posible guardar el resultado en la base de datos.'; 
 
 
                $errores[] = 
                    'Línea ' . 
                    $lineasProcesadas . 
                    ': ' . 
                    $mensajeError; 
 
 
                $detalleCarga[] = 
                    [ 
                        'tipo' => 'error', 
                        'linea' => $lineasProcesadas, 
                        'autorizacion' => $autorizacion, 
                        'codigo_maquina' => $codigoMaquina, 
                        'resultado' => $resultado, 
                        'examen' => $examen['id_examen'], 
                        'mensaje' => $mensajeError 
                    ]; 
 
 
                $erroresGuardado++; 
 
 
                if ( 
                    $detalle !== '' 
                ) { 
 
                    error_log( 
                        'Error guardando resultado de máquina. ' . 
                        'Autorización: ' . 
                        $autorizacion . 
                        ' Código: ' . 
                        $codigoMaquina . 
                        ' Examen: ' . 
                        $examen['id_examen'] . 
                        ' Detalle: ' . 
                        $detalle 
                    ); 
                } 
 
 
                continue; 
            } 
 
 
            $resultadosGuardados++; 
 
 
            /* 
             * ================================================= 
             * VERIFICAR SI EL EXAMEN YA ESTÁ COMPLETO 
             * ================================================= 
             */ 
            $completo = 
                $this->model->verificarResultadosAutomaticosCompletos( 
                    $examen['id_examen'], 
                    $examen['procedimientoId'] 
                ); 
 
 
            $estadoCarga = 
                'Resultado guardado correctamente.'; 
 
 
            if ( 
                $completo 
            ) { 
 
                $marcado = 
                    $this->model->marcarAnalisisCompleto( 
                        $examen['id_examen'] 
                    ); 
 
 
                if (!$marcado) { 
 
                    $estadoCarga = 
                        'Resultado guardado, pero no fue posible completar el análisis.'; 
 
 
                    $errores[] = 
                        'Línea ' . 
                        $lineasProcesadas . 
                        ': ' . 
                        $estadoCarga . 
                        ' Examen #' . 
                        $examen['id_examen'] . 
                        '.'; 
 
 
                    $erroresGuardado++; 
                } 
                else { 
 
                    $estadoCarga = 
                        'Resultado guardado y análisis completado.'; 
                } 
            } 
            else { 
 
                $estadoCarga = 
                    'Resultado guardado. El examen aún tiene parámetros automáticos pendientes.'; 
            } 
 
 
            /* 
             * ================================================= 
             * REGISTRAR DETALLE EXITOSO 
             * ================================================= 
             */ 
            $detalleCarga[] = 
                [ 
                    'tipo' => 'cargado', 
                    'linea' => $lineasProcesadas, 
                    'autorizacion' => $autorizacion, 
                    'codigo_maquina' => $codigoMaquina, 
                    'resultado' => $resultado, 
                    'examen' => $examen['id_examen'], 
                    'parametro' => $examen['id_parametro'], 
                    'mensaje' => $estadoCarga 
                ]; 
        } 
 
 
        /* 
         * ===================================================== 
         * CERRAR ARCHIVO 
         * ===================================================== 
         */ 
        fclose( 
            $handle 
        ); 
 
 
        /* 
         * ===================================================== 
         * RESPUESTA 
         * ===================================================== 
         */ 
        $mensaje = 
            'Archivo procesado correctamente.'; 
 
 
        if ( 
            $resultadosGuardados > 0 
        ) { 
 
            $mensaje = 
                'Archivo procesado. Se guardaron ' . 
                $resultadosGuardados . 
                ' resultado(s) de máquina.'; 
        } 
 
 
        if ( 
            $yaCargados > 0 
        ) { 
 
            $mensaje .= 
                ' Ya cargados: ' . 
                $yaCargados . 
                '.'; 
        } 
 
 
        if ( 
            $noEncontrados > 0 
        ) { 
 
            $mensaje .= 
                ' No encontrados: ' . 
                $noEncontrados . 
                '.'; 
        } 
 
 
        if ( 
            $erroresGuardado > 0 
        ) { 
 
            $mensaje .= 
                ' Errores: ' . 
                $erroresGuardado . 
                '.'; 
        } 
 
 
        /* 
         * ===================================================== 
         * DEVOLVER RESUMEN Y DETALLE 
         * ===================================================== 
         */ 
        $this->responder( 
            true, 
            $mensaje, 
            false, 
            [ 
                'archivo' => 
                    $archivo['name'] ?? '', 
 
                'lineas_procesadas' => 
                    $lineasProcesadas, 
 
                'resultados_guardados' => 
                    $resultadosGuardados, 
 
                'ya_cargados' => 
                    $yaCargados, 
 
                'no_encontrados' => 
                    $noEncontrados, 
 
                'errores' => 
                    $erroresGuardado, 
 
                'lineas_omitidas' => 
                    $lineasOmitidas, 
 
                'detalle' => 
                    $detalleCarga 
            ] 
        ); 
    } 
 
 
 
     /*
     * =========================================================
     * CARGAR ARCHIVO CSV DE HEMATOLOGÍA
     * =========================================================
     *
     * Procedimiento:
     *
     *   257 = HEMOGRAMA IV AUTOMATIZADO
     *
     * El ID Muestra del CSV corresponde a la autorización.
     *
     * Este flujo es independiente del TXT de Química.
     *
     * NO modifica:
     *
     *   - cargarMaquina()
     *   - Resultados manuales
     *   - Resultados PDF
     *
     * =========================================================
     */
	
	 
	 
    public function cargarHematologiaCsv()
    {
        /*
         * =====================================================
         * PROCEDIMIENTO DE HEMATOLOGÍA
         * =====================================================
         */
		  
	 ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
		 
		 
        $procedimientoId = 257;


        /*
         * =====================================================
         * VERIFICAR ARCHIVO
         * =====================================================
         */
        if (
            !isset($_FILES['archivo_maquina'])
        ) {

            $this->responder(
                false,
                'Debe seleccionar el archivo CSV de hematología.'
            );

            return;
        }


        $archivo =
            $_FILES['archivo_maquina'];


        /*
         * =====================================================
         * ERROR DE CARGA
         * =====================================================
         */
        if (
            $archivo['error'] !==
            UPLOAD_ERR_OK
        ) {

            $mensaje =
                'No fue posible cargar el archivo CSV de hematología.';


            if (
                $archivo['error'] ===
                UPLOAD_ERR_INI_SIZE
                ||
                $archivo['error'] ===
                UPLOAD_ERR_FORM_SIZE
            ) {

                $mensaje =
                    'El archivo CSV de hematología supera el tamaño máximo permitido.';
            }


            $this->responder(
                false,
                $mensaje
            );

            return;
        }


        /*
         * =====================================================
         * VERIFICAR TAMAÑO
         * =====================================================
         *
         * Máximo: 10 MB.
         */
        $maximoBytes =
            10 * 1024 * 1024;


        if (
            $archivo['size'] <= 0
            ||
            $archivo['size'] >
            $maximoBytes
        ) {

            $this->responder(
                false,
                'El archivo CSV debe tener un tamaño válido y no superar los 10 MB.'
            );

            return;
        }


        /*
         * =====================================================
         * VERIFICAR EXTENSIÓN
         * =====================================================
         */
        $extension =
            strtolower(
                pathinfo(
                    $archivo['name'],
                    PATHINFO_EXTENSION
                )
            );


        if (
            $extension !==
            'csv'
        ) {

            $this->responder(
                false,
                'El archivo de hematología debe tener extensión CSV.'
            );

            return;
        }


        /*
         * =====================================================
         * ABRIR ARCHIVO
         * =====================================================
         */
        $rutaTemporal =
            $archivo['tmp_name'];


        $handle =
            fopen(
                $rutaTemporal,
                'r'
            );


        if (
            $handle === false
        ) {

            $this->responder(
                false,
                'No fue posible leer el archivo CSV de hematología.'
            );

            return;
        }


        /*
         * =====================================================
         * OBTENER PARÁMETROS DE HEMATOLOGÍA
         * =====================================================
         *
         * Se utilizan exclusivamente los parámetros automáticos
         * configurados para el procedimiento 257.
         */
        $parametros =
            $this->model->obtenerParametrosAutomaticos(
                $procedimientoId
            );


        if (
            empty($parametros)
        ) {

            fclose(
                $handle
            );


            $this->responder(
                false,
                'El procedimiento de hematología no tiene parámetros automáticos configurados.'
            );

            return;
        }


        /*
         * =====================================================
         * MAPEAR PARÁMETROS POR CÓDIGO DE MÁQUINA
         * =====================================================
         */
        $parametrosPorCodigo = [];


        foreach (
            $parametros as $parametro
        ) {

            $codigo =
                trim(
                    (string)(
                        $parametro['codigo_maquina']
                        ?? ''
                    )
                );


            if (
                $codigo === ''
            ) {

                continue;
            }


            $parametrosPorCodigo[
                strtoupper($codigo)
            ] =
                $parametro;
        }


        /*
         * =====================================================
         * CONTADORES
         * =====================================================
         */
        $lineasProcesadas = 0;

        $resultadosGuardados = 0;

        $lineasOmitidas = 0;

        $errores = [];

        $detalleCarga = [];

        $noEncontrados = 0;

        $erroresGuardado = 0;

        $yaCargados = 0;

        $examenesCompletados = 0;


        /*
         * =====================================================
         * CÓDIGOS DE HEMATOLOGÍA ESPERADOS
         * =====================================================
         */
        $codigosEsperados = [
            'WBC',
            'Lym%',
            'Gran%',
            'Mid%',
            'Lym#',
            'Gran#',
            'Mid#',
            'RBC',
            'HGB',
            'HCT',
            'MCV',
            'MCH',
            'MCHC',
            'RDW-CV',
            'RDW-SD',
            'PLT',
            'MPV',
            'PDW',
            'PCT',
            'P-LCR',
            'P-LCC'
        ];


        /*
         * =====================================================
         * LEER ENCABEZADO
         * =====================================================
         */
        $encabezado =
            fgetcsv(
                $handle,
                0,
                ','
            );


        if (
            $encabezado === false
        ) {

            fclose(
                $handle
            );


            $this->responder(
                false,
                'El archivo CSV está vacío o no contiene encabezado.'
            );

            return;
        }


        /*
         * =====================================================
         * LIMPIAR BOM DEL PRIMER ENCABEZADO
         * =====================================================
         */
        if (
            isset($encabezado[0])
        ) {

            $encabezado[0] =
                preg_replace(
                    '/^\xEF\xBB\xBF/',
                    '',
                    $encabezado[0]
                );
        }


        /*
         * =====================================================
         * CREAR MAPA DE COLUMNAS
         * =====================================================
         */
        $columnas = [];


        foreach (
            $encabezado as $indice => $nombre
        ) {

            $nombre =
                trim(
                    (string)$nombre
                );


            if (
                $nombre === ''
            ) {

                continue;
            }


            $columnas[
                $nombre
            ] =
                $indice;
        }


        /*
         * =====================================================
         * VERIFICAR ID MUESTRA
         * =====================================================
         */
        if (
            !isset(
                $columnas['ID Muestra']
            )
        ) {

            fclose(
                $handle
            );


            $this->responder(
                false,
                'El archivo CSV no contiene la columna "ID Muestra".'
            );

            return;
        }


        /*
         * =====================================================
         * VERIFICAR COLUMNAS DE RESULTADOS
         * =====================================================
         */
        $codigosFaltantes = [];


        foreach (
            $codigosEsperados as $codigo
        ) {

            if (
                !isset(
                    $columnas[$codigo]
                )
            ) {

                $codigosFaltantes[] =
                    $codigo;
            }
        }


        if (
            !empty($codigosFaltantes)
        ) {

            fclose(
                $handle
            );


            $this->responder(
                false,
                'El archivo CSV no contiene todas las columnas de hematología requeridas: ' .
                implode(
                    ', ',
                    $codigosFaltantes
                ) . '.'
            );

            return;
        }


        /*
         * =====================================================
         * LEER CADA REGISTRO
         * =====================================================
         */
        while (
            ($fila = fgetcsv(
                $handle,
                0,
                ','
            )) !== false
        ) {

            $lineasProcesadas++;


            /*
             * Ignorar filas completamente vacías.
             */
            $filaTieneDatos = false;


            foreach (
                $fila as $valorFila
            ) {

                if (
                    trim(
                        (string)$valorFila
                    ) !== ''
                ) {

                    $filaTieneDatos = true;

                    break;
                }
            }


            if (
                !$filaTieneDatos
            ) {

                $lineasOmitidas++;

                continue;
            }


            /*
             * =================================================
             * OBTENER ID MUESTRA
             * =================================================
             */
            $indiceMuestra =
                $columnas['ID Muestra'];


            $autorizacion =
                trim(
                    (string)(
                        $fila[$indiceMuestra]
                        ?? ''
                    )
                );


            /*
             * =================================================
             * VALIDAR ID MUESTRA
             * =================================================
             */
            if (
                $autorizacion === ''
            ) {

                $mensajeError =
                    'ID Muestra vacío.';


                $errores[] =
                    'Línea ' .
                    ($lineasProcesadas + 1) .
                    ': ' .
                    $mensajeError;


                $detalleCarga[] =
                    [
                        'tipo' => 'error',
                        'linea' => $lineasProcesadas + 1,
                        'autorizacion' => '',
                        'codigo_maquina' => '',
                        'resultado' => '',
                        'examen' => '',
                        'mensaje' => $mensajeError
                    ];


                $erroresGuardado++;

                continue;
            }


            /*
             * =================================================
             * BUSCAR EXAMEN ESPECÍFICO DE HEMATOLOGÍA
             * =================================================
             *
             * IMPORTANTE:
             *
             * No se utiliza la búsqueda general de máquina,
             * porque una misma autorización puede tener varios
             * exámenes.
             *
             * Se limita exclusivamente al procedimiento 257.
             */
            $examen =
                $this->model->obtenerExamenHematologia(
                    $autorizacion,
                    $procedimientoId
                );


            /*
             * =================================================
             * SI NO EXISTE EXAMEN EN PROCESO
             * =================================================
             */
            if (
                !$examen
            ) {

                /*
                 * Verificar si ya fue cargado anteriormente.
                 */
                $resultadoYaCargado =
                    $this->model->obtenerResultadoHematologiaYaCargado(
                        $autorizacion,
                        $procedimientoId
                    );


                if (
                    $resultadoYaCargado
                ) {

                    $yaCargados++;


                    $detalleCarga[] =
                        [
                            'tipo' => 'ya_cargado',
                            'linea' => $lineasProcesadas + 1,
                            'autorizacion' => $autorizacion,
                            'codigo_maquina' => '',
                            'resultado' =>
                                $resultadoYaCargado['resultado']
                                ?? '',
                            'examen' =>
                                $resultadoYaCargado['id_examen']
                                ?? '',
                            'parametro' =>
                                $resultadoYaCargado['id_parametro']
                                ?? '',
                            'parametro_nombre' =>
                                $resultadoYaCargado['parametro']
                                ?? '',
                            'estado_examen' =>
                                $resultadoYaCargado['estado_examen']
                                ?? '',
                            'estado_resultado' =>
                                $resultadoYaCargado['estado_resultado']
                                ?? '',
                            'mensaje' =>
                                'La muestra de hematología ya tiene resultados cargados.'
                        ];


                    continue;
                }


                /*
                 * No encontrado.
                 */
                $mensajeError =
                    'No se encontró un examen de hematología en proceso de análisis para el ID Muestra indicado.';


                $errores[] =
                    'Línea ' .
                    ($lineasProcesadas + 1) .
                    ': ' .
                    $mensajeError .
                    ' ID Muestra "' .
                    $autorizacion .
                    '".';


                $detalleCarga[] =
                    [
                        'tipo' => 'no_encontrado',
                        'linea' => $lineasProcesadas + 1,
                        'autorizacion' => $autorizacion,
                        'codigo_maquina' => '',
                        'resultado' => '',
                        'examen' => '',
                        'mensaje' => $mensajeError
                    ];


                $noEncontrados++;

                continue;
            }


            /*
             * =================================================
             * VERIFICAR ESTADO DEL EXAMEN
             * =================================================
             */
            if (
                (
                    $examen['estado_examen']
                    ??
                    $examen['estado']
                    ??
                    ''
                )
                !==
                'En_Proceso_de_Analisis'
            ) {

                $yaCargados++;


                $detalleCarga[] =
                    [
                        'tipo' => 'ya_cargado',
                        'linea' => $lineasProcesadas + 1,
                        'autorizacion' => $autorizacion,
                        'codigo_maquina' => '',
                        'resultado' => '',
                        'examen' =>
                            $examen['id_examen']
                            ?? '',
                        'mensaje' =>
                            'El examen de hematología ya no está en proceso de análisis.'
                    ];


                continue;
            }


            /*
             * =================================================
             * OBTENER RESULTADOS YA EXISTENTES
             * =================================================
             *
             * Esto evita sobrescribir resultados que ya fueron
             * cargados previamente.
             */
            $resultadosExistentes =
                $this->model->obtenerResultadosExamen(
                    $examen['id_examen']
                );


            $existentesPorParametro = [];


            foreach (
                $resultadosExistentes as $resultadoExistente
            ) {

                $idParametroExistente =
                    (int)(
                        $resultadoExistente['parametroId']
                        ??
                        $resultadoExistente['id_parametro']
                        ??
                        0
                    );


                if (
                    $idParametroExistente > 0
                ) {

                    $existentesPorParametro[
                        $idParametroExistente
                    ] =
                        $resultadoExistente;
                }
            }


            /*
             * =================================================
             * PROCESAR LOS 21 PARÁMETROS
             * =================================================
             */
            foreach (
                $codigosEsperados as $codigoMaquina
            ) {

                /*
                 * Buscar columna.
                 */
                if (
                    !isset(
                        $columnas[$codigoMaquina]
                    )
                ) {

                    continue;
                }


                $indiceResultado =
                    $columnas[$codigoMaquina];


                $resultado =
                    trim(
                        (string)(
                            $fila[$indiceResultado]
                            ?? ''
                        )
                    );


                /*
                 * =================================================
                 * RESULTADO VACÍO
                 * =================================================
                 *
                 * No se guarda y no genera error.
                 */
                if (
                    $resultado === ''
                ) {

                    continue;
                }


                /*
                 * Normalizar decimal.
                 *
                 * Se cambia únicamente coma decimal por punto
                 * cuando el valor corresponde a un número.
                 */
                $resultadoNormalizado =
                    str_replace(
                        ',',
                        '.',
                        $resultado
                    );


                /*
                 * Obtener parámetro configurado.
                 */
                $codigoClave =
                    strtoupper(
                        $codigoMaquina
                    );


                $parametro =
                    $parametrosPorCodigo[
                        $codigoClave
                    ]
                    ??
                    null;


                if (
                    !$parametro
                ) {

                    $mensajeError =
                        'El código de máquina "' .
                        $codigoMaquina .
                        '" no está configurado en el procedimiento de hematología 257.';


                    $errores[] =
                        'Línea ' .
                        ($lineasProcesadas + 1) .
                        ': ' .
                        $mensajeError;


                    $detalleCarga[] =
                        [
                            'tipo' => 'error',
                            'linea' => $lineasProcesadas + 1,
                            'autorizacion' => $autorizacion,
                            'codigo_maquina' => $codigoMaquina,
                            'resultado' => $resultado,
                            'examen' =>
                                $examen['id_examen'],
                            'mensaje' => $mensajeError
                        ];


                    $erroresGuardado++;

                    continue;
                }


                $idParametro =
                    (int)(
                        $parametro['id_parametro']
                        ?? 0
                    );


                if (
                    $idParametro <= 0
                ) {

                    continue;
                }


                /*
                 * =================================================
                 * NO SOBRESCRIBIR RESULTADO EXISTENTE
                 * =================================================
                 */
                if (
                    isset(
                        $existentesPorParametro[
                            $idParametro
                        ]
                    )
                ) {

                    $resultadoExistente =
                        $existentesPorParametro[
                            $idParametro
                        ];


                    $valorExistente =
                        trim(
                            (string)(
                                $resultadoExistente['resultado']
                                ?? ''
                            )
                        );


                    if (
                        $valorExistente !== ''
                    ) {

                        $yaCargados++;


                        $detalleCarga[] =
                            [
                                'tipo' => 'ya_cargado',
                                'linea' =>
                                    $lineasProcesadas + 1,
                                'autorizacion' =>
                                    $autorizacion,
                                'codigo_maquina' =>
                                    $codigoMaquina,
                                'resultado' =>
                                    $valorExistente,
                                'resultado_nuevo' =>
                                    $resultado,
                                'examen' =>
                                    $examen['id_examen'],
                                'parametro' =>
                                    $idParametro,
                                'parametro_nombre' =>
                                    $parametro['nombre']
                                    ?? '',
                                'mensaje' =>
                                    'El resultado ya estaba cargado. No fue sobrescrito.'
                            ];


                        continue;
                    }
                }


                /*
                 * =================================================
                 * GUARDAR RESULTADO
                 * =================================================
                 */
                $guardado =
                    $this->model->guardarResultadoMaquina(
                        $examen['id_examen'],
                        $idParametro,
                        $resultadoNormalizado,
                        $autorizacion,
                        $codigoMaquina
                    );


                if (
                    !$guardado
                ) {

                    $detalle =
                        $this->model->obtenerUltimoError();


                    $mensajeError =
                        'No fue posible guardar el resultado en la base de datos.';


                    $errores[] =
                        'Línea ' .
                        ($lineasProcesadas + 1) .
                        ': ' .
                        $mensajeError;


                    $detalleCarga[] =
                        [
                            'tipo' => 'error',
                            'linea' =>
                                $lineasProcesadas + 1,
                            'autorizacion' =>
                                $autorizacion,
                            'codigo_maquina' =>
                                $codigoMaquina,
                            'resultado' =>
                                $resultado,
                            'examen' =>
                                $examen['id_examen'],
                            'parametro' =>
                                $idParametro,
                            'mensaje' =>
                                $mensajeError
                        ];


                    $erroresGuardado++;


                    if (
                        $detalle !== ''
                    ) {

                        error_log(
                            'Error guardando resultado de hematología. ' .
                            'ID Muestra: ' .
                            $autorizacion .
                            ' Código: ' .
                            $codigoMaquina .
                            ' Examen: ' .
                            $examen['id_examen'] .
                            ' Parámetro: ' .
                            $idParametro .
                            ' Detalle: ' .
                            $detalle
                        );
                    }


                    continue;
                }


                /*
                 * =================================================
                 * RESULTADO GUARDADO
                 * =================================================
                 */
                $resultadosGuardados++;


                /*
                 * Actualizar memoria local para que si el CSV
                 * contiene nuevamente el mismo parámetro en una
                 * fila posterior no se sobrescriba.
                 */
                $existentesPorParametro[
                    $idParametro
                ] =
                    [
                        'parametroId' =>
                            $idParametro,
                        'resultado' =>
                            $resultadoNormalizado
                    ];


                /*
                 * =================================================
                 * DETALLE
                 * =================================================
                 */
                $detalleCarga[] =
                    [
                        'tipo' => 'cargado',
                        'linea' =>
                            $lineasProcesadas + 1,
                        'autorizacion' =>
                            $autorizacion,
                        'codigo_maquina' =>
                            $codigoMaquina,
                        'resultado' =>
                            $resultadoNormalizado,
                        'examen' =>
                            $examen['id_examen'],
                        'parametro' =>
                            $idParametro,
                        'parametro_nombre' =>
                            $parametro['nombre']
                            ?? '',
                        'mensaje' =>
                            'Resultado de hematología guardado correctamente.'
                    ];
            }


            /*
             * =================================================
             * VERIFICAR SI EL EXAMEN ESTÁ COMPLETO
             * =================================================
             */
            $completo =
                $this->model->verificarResultadosAutomaticosCompletos(
                    $examen['id_examen'],
                    $procedimientoId
                );


            if (
                $completo
            ) {

                $marcado =
                    $this->model->marcarAnalisisCompleto(
                        $examen['id_examen']
                    );


                if (
                    $marcado
                ) {

                    $examenesCompletados++;


                    $detalleCarga[] =
                        [
                            'tipo' => 'cargado',
                            'linea' =>
                                $lineasProcesadas + 1,
                            'autorizacion' =>
                                $autorizacion,
                            'codigo_maquina' =>
                                '',
                            'resultado' =>
                                '',
                            'examen' =>
                                $examen['id_examen'],
                            'mensaje' =>
                                'El examen de hematología tiene todos los parámetros y el análisis fue completado.'
                        ];

                } else {

                    $erroresGuardado++;


                    $mensajeError =
                        'Los resultados fueron cargados, pero no fue posible completar el análisis.';


                    $errores[] =
                        'Línea ' .
                        ($lineasProcesadas + 1) .
                        ': ' .
                        $mensajeError;


                    $detalleCarga[] =
                        [
                            'tipo' => 'error',
                            'linea' =>
                                $lineasProcesadas + 1,
                            'autorizacion' =>
                                $autorizacion,
                            'codigo_maquina' =>
                                '',
                            'resultado' =>
                                '',
                            'examen' =>
                                $examen['id_examen'],
                            'mensaje' =>
                                $mensajeError
                        ];
                }
            }
        }


        /*
         * =====================================================
         * CERRAR ARCHIVO
         * =====================================================
         */
        fclose(
            $handle
        );


        /*
         * =====================================================
         * RESPUESTA
         * =====================================================
         */
        $mensaje =
            'Archivo CSV de hematología procesado correctamente.';


        if (
            $resultadosGuardados > 0
        ) {

            $mensaje =
                'Archivo procesado. Se guardaron ' .
                $resultadosGuardados .
                ' resultado(s) de hematología.';
        }


        if (
            $yaCargados > 0
        ) {

            $mensaje .=
                ' Ya cargados/no sobrescritos: ' .
                $yaCargados .
                '.';
        }


        if (
            $noEncontrados > 0
        ) {

            $mensaje .=
                ' No encontrados: ' .
                $noEncontrados .
                '.';
        }


        if (
            $erroresGuardado > 0
        ) {

            $mensaje .=
                ' Errores: ' .
                $erroresGuardado .
                '.';
        }


        if (
            $examenesCompletados > 0
        ) {

            $mensaje .=
                ' Exámenes completados: ' .
                $examenesCompletados .
                '.';
        }


        /*
         * =====================================================
         * DEVOLVER RESUMEN Y DETALLE
         * =====================================================
         */
        $this->responder(
            true,
            $mensaje,
            false,
            [
                'archivo' =>
                    $archivo['name'] ?? '',

                'lineas_procesadas' =>
                    $lineasProcesadas,

                'resultados_guardados' =>
                    $resultadosGuardados,

                'ya_cargados' =>
                    $yaCargados,

                'no_encontrados' =>
                    $noEncontrados,

                'errores' =>
                    $erroresGuardado,

                'lineas_omitidas' =>
                    $lineasOmitidas,

                'examenes_completados' =>
                    $examenesCompletados,

                'detalle' =>
                    $detalleCarga
            ]
        );
    }
 
 
 
 
 
    /* 
     * ========================================================= 
     * IMPRIMIR RESULTADOS DE LABORATORIO 
     * ========================================================= 
     * 
     * Esta función prepara la información para la plantilla 
     * formal de resultados de laboratorio. 
     * 
     * Mantiene dos formas de impresión: 
     * 
     *   1. Por id_examen 
     *      -> comportamiento existente 
     * 
     *   2. Por autorizacion 
     *      -> todos los exámenes completos de la autorización 
     * 
     * NO modifica ningún flujo existente de: 
     * 
     *   - Resultados manuales 
     *   - Resultados PDF 
     *   - Resultados de máquina 
     * 
     * ========================================================= 
     */ 
    public function imprimir() 
    { 
        /* 
         * ===================================================== 
         * NUEVO FLUJO: IMPRIMIR POR AUTORIZACIÓN 
         * ===================================================== 
         */ 
		 
		  $gerente = $this->model->obtenerGerenteActiva();
		 
        $autorizacion = 
            isset($_GET['autorizacion']) 
                ? trim((string)$_GET['autorizacion']) 
                : ''; 
 
 
        if ($autorizacion !== '') { 
 
            /* 
             * Obtener todos los exámenes completos 
             * pertenecientes a la autorización. 
             */ 
            $examenes = 
                $this->model->obtenerExamenesParaImprimirPorAutorizacion( 
                    $autorizacion 
                ); 
 
 
            if (empty($examenes)) {

                if (
                    $this->model->tieneExamenesPorAutorizacion(
                        $autorizacion
                    )
                ) {

                    die(
                        '<div style="max-width:760px;margin:60px auto;padding:35px;border:1px solid #dee2e6;border-radius:16px;background:#fff;text-align:center;font-family:Arial,sans-serif;color:#212529;box-shadow:0 8px 25px rgba(0,0,0,.06)">' .
                        '<div style="font-size:48px;margin-bottom:12px">🧪</div>' .
                        '<h2 style="margin:0 0 15px;font-size:28px;color:#0d6efd">Resultados en proceso</h2>' .
                        '<p style="font-size:17px;line-height:1.6;margin:0 0 10px">Los exámenes asociados a esta autorización todavía se encuentran en proceso de análisis.</p>' .
                        '<p style="font-size:16px;line-height:1.6;margin:0;color:#6c757d">Aún no hay resultados disponibles para consulta. El sistema mostrará los resultados aquí una vez finalizado el proceso.</p>' .
                        '</div>'
                    );
                }

                die(
                    'No se encontraron exámenes completos para la autorización solicitada.'
                );
            }
 
 
            /* 
             * El primer examen contiene la información general 
             * del paciente, factura, contrato, sede, etc. 
             * 
             * Se utiliza como información principal de la plantilla. 
             */ 
            $examen = 
                $examenes[0]; 
 
 
            /* 
             * ===================================================== 
             * OBTENER TODOS LOS RESULTADOS DE LA AUTORIZACIÓN 
             * ===================================================== 
             * 
             * Cada examen se consulta individualmente para 
             * conservar exactamente la misma lógica utilizada 
             * en la impresión individual. 
             */ 
            $resultados = []; 
 
 
            foreach ( 
                $examenes as $examenAutorizacion 
            ) { 
 
                /* 
                 * Obtener el ID real del examen. 
                 * 
                 * Se aceptan diferentes nombres por seguridad. 
                 */ 
                $idExamenAutorizacion = 
                    (int)( 
                        $examenAutorizacion['id_examen'] 
                        ?? $examenAutorizacion['examenId'] 
                        ?? $examenAutorizacion['examen_id'] 
                        ?? $examenAutorizacion['idExamen'] 
                        ?? 0 
                    ); 
 
 
                /* 
                 * Si no existe un ID válido, 
                 * no podemos relacionar los resultados. 
                 */ 
                if ( 
                    $idExamenAutorizacion <= 0 
                ) { 
 
                    continue; 
                } 
 
 
                /* 
                 * Utilizar exactamente el mismo método 
                 * que funciona para la impresión individual. 
                 */ 
                $resultadosExamen = 
                    $this->model->obtenerResultadosParaImprimir( 
                        $idExamenAutorizacion 
                    ); 
 
 
                /* 
                 * Agregar los resultados encontrados 
                 * al arreglo general. 
                 */ 
                if ( 
                    !empty($resultadosExamen) 
                ) { 
 
                    foreach ( 
                        $resultadosExamen as $resultadoExamen 
                    ) { 
 
                        /* 
                         * ================================================= 
                         * RELACIÓN RESULTADO -> EXAMEN 
                         * ================================================= 
                         * 
                         * El resultado individual puede no traer 
                         * explícitamente el ID del examen padre. 
                         * 
                         * En la impresión por autorización sí 
                         * necesitamos conservar esta relación. 
                         * 
                         * Por eso agregamos varios alias del mismo 
                         * identificador. 
                         * 
                         * Esto solamente modifica el arreglo en memoria. 
                         * 
                         * NO modifica la base de datos. 
                         */ 
 
                        $resultadoExamen['id_examen'] = 
                            $idExamenAutorizacion; 
 
 
                        $resultadoExamen['examenId'] = 
                            $idExamenAutorizacion; 
 
 
                        $resultadoExamen['examen_id'] = 
                            $idExamenAutorizacion; 
 
 
                        $resultadoExamen['idExamen'] = 
                            $idExamenAutorizacion; 
 
 
                        /* 
                         * También conservamos, cuando sea posible, 
                         * información del examen padre. 
                         * 
                         * Esto ayuda a que la plantilla pueda 
                         * identificar correctamente: 
                         * 
                         * - procedimiento 
                         * - CUPS 
                         * - área 
                         * - examen 
                         */ 
                        if ( 
                            isset( 
                                $examenAutorizacion['procedimientoId'] 
                            ) 
                        ) { 
 
                            $resultadoExamen['procedimientoId'] = 
                                $examenAutorizacion['procedimientoId']; 
                        } 
 
 
                        if ( 
                            isset( 
                                $examenAutorizacion['procedimiento_id'] 
                            ) 
                        ) { 
 
                            $resultadoExamen['procedimiento_id'] = 
                                $examenAutorizacion['procedimiento_id']; 
                        } 
 
 
                        if ( 
                            isset( 
                                $examenAutorizacion['procedimientoNombre'] 
                            ) 
                        ) { 
 
                            $resultadoExamen['procedimientoNombre'] = 
                                $examenAutorizacion['procedimientoNombre']; 
                        } 
 
 
                        if ( 
                            isset( 
                                $examenAutorizacion['procedimiento_nombre'] 
                            ) 
                        ) { 
 
                            $resultadoExamen['procedimiento_nombre'] = 
                                $examenAutorizacion['procedimiento_nombre']; 
                        } 
 
 
                        if ( 
                            isset( 
                                $examenAutorizacion['cups'] 
                            ) 
                        ) { 
 
                            $resultadoExamen['cups'] = 
                                $examenAutorizacion['cups']; 
                        } 
 
 
                        if ( 
                            isset( 
                                $examenAutorizacion['CUPS'] 
                            ) 
                        ) { 
 
                            $resultadoExamen['CUPS'] = 
                                $examenAutorizacion['CUPS']; 
                        } 
 
 
                        if ( 
                            isset( 
                                $examenAutorizacion['area_nombre'] 
                            ) 
                        ) { 
 
                            $resultadoExamen['area_nombre'] = 
                                $examenAutorizacion['area_nombre']; 
                        } 
 
 
                        if ( 
                            isset( 
                                $examenAutorizacion['areaNombre'] 
                            ) 
                        ) { 
 
                            $resultadoExamen['areaNombre'] = 
                                $examenAutorizacion['areaNombre']; 
                        } 
 
 
                        /* 
                         * Agregar al conjunto general. 
                         */ 
                        $resultados[] = 
                            $resultadoExamen; 
                    } 
                } 
            } 
 
 
            /* 
             * ================================================= 
             * AGRUPAR RESULTADOS POR ÁREA 
             * ================================================= 
             */ 
            $resultadosPorArea = []; 
 
 
            foreach ( 
                $resultados as $resultado 
            ) { 
 
                $area = 
                    trim( 
                        (string)( 
                            $resultado['area_nombre'] 
                            ?? '' 
                        ) 
                    ); 
 
 
                /* 
                 * Si el procedimiento no tiene área, 
                 * lo enviamos a OTROS RESULTADOS. 
                 */ 
                if ( 
                    $area === '' 
                ) { 
 
                    $area = 
                        'OTROS RESULTADOS'; 
                } 
 
 
                /* 
                 * Crear grupo si todavía no existe. 
                 */ 
                if ( 
                    !isset( 
                        $resultadosPorArea[$area] 
                    ) 
                ) { 
 
                    $resultadosPorArea[$area] = []; 
                } 
 
 
                /* 
                 * Agregar resultado al área. 
                 */ 
                $resultadosPorArea[$area][] = 
                    $resultado; 
            } 
 
 
            /* 
             * ================================================= 
             * AGRUPAR RESULTADOS POR TIPO DE PARÁMETRO 
             * ================================================= 
             */ 
            $resultadosPorTipo = []; 
 
 
            foreach ( 
                $resultados as $resultado 
            ) { 
 
                /* 
                 * ================================================= 
                 * ID DEL TIPO 
                 * ================================================= 
                 */ 
                $tipoId = 
                    (int)( 
                        $resultado['tipo_parametroId'] 
                        ?? 0 
                    ); 
 
 
                /* 
                 * Si el parámetro no tiene tipo, 
                 * no participa en esta agrupación. 
                 */ 
                if ( 
                    $tipoId <= 0 
                ) { 
 
                    continue; 
                } 
 
 
                /* 
                 * ================================================= 
                 * NOMBRE DEL TIPO 
                 * ================================================= 
                 */ 
                $tipoNombre = 
                    trim( 
                        (string)( 
                            $resultado['tipo_parametro_nombre'] 
                            ?? '' 
                        ) 
                    ); 
 
 
                /* 
                 * ================================================= 
                 * TIPO 1 
                 * ================================================= 
                 * 
                 * El tipo 1 corresponde a MICROSCOPIA. 
                 * 
                 * Su nombre permanece vacío en la BD. 
                 * 
                 * Por eso solamente para la presentación 
                 * utilizamos este nombre. 
                 */ 
                if ( 
                    $tipoNombre === '' 
                    && 
                    $tipoId === 1 
                ) { 
 
                    $tipoNombre = 
                        'Microscopia'; 
                } 
 
 
                /* 
                 * Si después de la validación no existe nombre, 
                 * utilizamos un título genérico. 
                 */ 
                if ( 
                    $tipoNombre === '' 
                ) { 
 
                    $tipoNombre = 
                        'OTROS RESULTADOS'; 
                } 
 
 
                /* 
                 * ================================================= 
                 * CREAR GRUPO 
                 * ================================================= 
                 */ 
                if ( 
                    !isset( 
                        $resultadosPorTipo[$tipoId] 
                    ) 
                ) { 
 
                    $resultadosPorTipo[$tipoId] = 
                        [ 
                            'nombre' => 
                                $tipoNombre, 
 
                            'resultados' => 
                                [] 
                        ]; 
                } 
 
 
                /* 
                 * ================================================= 
                 * AGREGAR RESULTADO AL GRUPO 
                 * ================================================= 
                 */ 
                $resultadosPorTipo[$tipoId]['resultados'][] = 
                    $resultado; 
            } 
 
 
            /* 
             * ================================================= 
             * DETERMINAR SI SE UTILIZA AGRUPACIÓN POR TIPO 
             * ================================================= 
             */ 
            $resultadosConTipo = 0; 
 
 
            foreach ( 
                $resultados as $resultado 
            ) { 
 
                $tipoId = 
                    (int)( 
                        $resultado['tipo_parametroId'] 
                        ?? 0 
                    ); 
 
 
                if ( 
                    $tipoId > 0 
                ) { 
 
                    $resultadosConTipo++; 
                } 
            } 
 
 
            $usarResultadosPorTipo = 
                !empty($resultadosPorTipo) 
                && 
                $resultadosConTipo === count($resultados); 
 
 
            /* 
             * ================================================= 
             * ORDENAR LOS TIPOS POR ID 
             * ================================================= 
             */ 
            if ( 
                !empty($resultadosPorTipo) 
            ) { 
 
                ksort( 
                    $resultadosPorTipo 
                ); 
            } 
 
 
            /* 
             * Indicar a la vista que se trata de una 
             * impresión agrupada por autorización. 
             */ 
            $porAutorizacion = true; 
 
 
            /* 
             * Guardar la autorización para la plantilla. 
             */ 
            $autorizacionInforme = 
                $autorizacion; 
 
 
            /* 
             * Título de la página. 
             */ 
            $titulo = 
                'Resultados de laboratorio'; 
 
 
            /* 
             * ===================================================== 
             * CARGAR PLANTILLA CORRESPONDIENTE 
             * ===================================================== 
             * 
             * Si generarPdf() indicó que estamos generando PDF, 
             * utilizamos exclusivamente ImprimirPDF.php. 
             * 
             * De lo contrario se mantiene la impresión normal. 
             */ 
            if ( 
                isset($_GET['generar_pdf']) 
                && 
                $_GET['generar_pdf'] === '1' 
            ) { 
 
                require __DIR__ . 
                    '/../views/resultados/ImprimirPDF.php'; 
 
            } else { 
 
                require __DIR__ . 
                    '/../views/resultados/imprimir.php'; 
            } 
 
            return; 
        } 
 
 
        /* 
         * ===================================================== 
         * FLUJO EXISTENTE: IMPRIMIR POR EXAMEN 
         * ===================================================== 
         */ 
        $idExamen = isset($_GET['id_examen']) 
            ? (int)$_GET['id_examen'] 
            : 0; 
 
 
        if ($idExamen <= 0) { 
            die('Examen no válido.'); 
        } 
 
 
        /* 
         * Obtener información general del examen: 
         * 
         * - Paciente 
         * - Identificación 
         * - Factura 
         * - Autorización 
         * - Contrato 
         * - Procedimiento 
         * - CUPS 
         * - Área 
         * - Sede 
         * - Resultado PDF 
         */ 
        $examen = 
            $this->model->obtenerResultadoParaImprimir( 
                $idExamen 
            ); 
 
 
        if (!$examen) { 
            die('No se encontró el examen solicitado.'); 
        } 
 
 
        /* 
         * Obtener los resultados registrados. 
         */ 
        $resultados = 
            $this->model->obtenerResultadosParaImprimir( 
                $idExamen 
            ); 
 
 
        /* 
         * ===================================================== 
         * AGRUPAR RESULTADOS POR ÁREA 
         * ===================================================== 
         */ 
        $resultadosPorArea = []; 
 
 
        foreach ( 
            $resultados as $resultado 
        ) { 
 
            $area = 
                trim( 
                    (string)( 
                        $resultado['area_nombre'] 
                        ?? '' 
                    ) 
                ); 
 
 
            /* 
             * Si el procedimiento no tiene área, 
             * lo enviamos a OTROS RESULTADOS. 
             */ 
            if ( 
                $area === '' 
            ) { 
 
                $area = 
                    'OTROS RESULTADOS'; 
            } 
 
 
            /* 
             * Crear grupo si todavía no existe. 
             */ 
            if ( 
                !isset( 
                    $resultadosPorArea[$area] 
                ) 
            ) { 
 
                $resultadosPorArea[$area] = []; 
            } 
 
 
            /* 
             * Agregar resultado al área. 
             */ 
            $resultadosPorArea[$area][] = 
                $resultado; 
        } 
 
 
        /* 
         * ===================================================== 
         * AGRUPAR RESULTADOS POR TIPO DE PARÁMETRO 
         * ===================================================== 
         * 
         * Esta agrupación permite mostrar procedimientos 
         * como PARCIAL DE ORINA organizados dinámicamente: 
         * 
         * MICROSCOPIA 
         * ANÁLISIS QUÍMICO 
         * SEDIMENTO URINARIO 
         * 
         * El tipo se identifica mediante 
         * tipo_parametroId. 
         * 
         * IMPORTANTE: 
         * 
         * El nombre de tipo_parametros puede estar vacío. 
         * 
         * Esto es válido para el tipo 1 de su base de datos. 
         * 
         * En ese caso se utiliza "Microscopia" solamente 
         * para la presentación. 
         * 
         * NO se modifica la base de datos. 
         * ===================================================== 
         */ 
        $resultadosPorTipo = []; 
 
 
        foreach ( 
            $resultados as $resultado 
        ) { 
 
            /* 
             * ================================================= 
             * ID DEL TIPO 
             * ================================================= 
             */ 
            $tipoId = 
                (int)( 
                    $resultado['tipo_parametroId'] 
                    ?? 0 
                ); 
 
 
            /* 
             * Si el parámetro no tiene tipo, 
             * no participa en esta agrupación. 
             */ 
            if ( 
                $tipoId <= 0 
            ) { 
 
                continue; 
            } 
 
 
            /* 
             * ================================================= 
             * NOMBRE DEL TIPO 
             * ================================================= 
             */ 
            $tipoNombre = 
                trim( 
                    (string)( 
                        $resultado['tipo_parametro_nombre'] 
                        ?? '' 
                    ) 
                ); 
 
 
            /* 
             * ================================================= 
             * TIPO 1 
             * ================================================= 
             */ 
            if ( 
                $tipoNombre === '' 
                && 
                $tipoId === 1 
            ) { 
 
                $tipoNombre = 
                    'Microscopia'; 
            } 
 
 
            /* 
             * Si después de la validación no existe nombre, 
             * utilizamos un título genérico. 
             */ 
            if ( 
                $tipoNombre === '' 
            ) { 
 
                $tipoNombre = 
                    'OTROS RESULTADOS'; 
            } 
 
 
            /* 
             * ================================================= 
             * CREAR GRUPO 
             * ================================================= 
             */ 
            if ( 
                !isset( 
                    $resultadosPorTipo[$tipoId] 
                ) 
            ) { 
 
                $resultadosPorTipo[$tipoId] = 
                    [ 
                        'nombre' => 
                            $tipoNombre, 
 
                        'resultados' => 
                            [] 
                    ]; 
            } 
 
 
            /* 
             * ================================================= 
             * AGREGAR RESULTADO AL GRUPO 
             * ================================================= 
             */ 
            $resultadosPorTipo[$tipoId]['resultados'][] = 
                $resultado; 
        } 
 
 
        /* 
         * ===================================================== 
         * DETERMINAR SI SE UTILIZA AGRUPACIÓN POR TIPO 
         * ===================================================== 
         */ 
        $resultadosConTipo = 0; 
 
 
        foreach ( 
            $resultados as $resultado 
        ) { 
 
            $tipoId = 
                (int)( 
                    $resultado['tipo_parametroId'] 
                    ?? 0 
                ); 
 
 
            if ( 
                $tipoId > 0 
            ) { 
 
                $resultadosConTipo++; 
            } 
        } 
 
 
        $usarResultadosPorTipo = 
            !empty($resultadosPorTipo) 
            && 
            $resultadosConTipo === count($resultados); 
 
 
        /* 
         * ===================================================== 
         * ORDENAR LOS TIPOS POR ID 
         * ===================================================== 
         */ 
        if ( 
            !empty($resultadosPorTipo) 
        ) { 
 
            ksort( 
                $resultadosPorTipo 
            ); 
        } 
 
 
        /* 
         * Título de la página. 
         */ 
        $titulo = 
            'Resultados de laboratorio'; 
 
 
        /* 
         * ===================================================== 
         * CARGAR PLANTILLA 
         * ===================================================== 
         */ 
        if ( 
            isset($_GET['generar_pdf']) 
            && 
            $_GET['generar_pdf'] === '1' 
        ) { 
 
            require __DIR__ . 
                '/../views/resultados/ImprimirPDF.php'; 
 
        } else { 
 
            require __DIR__ . 
                '/../views/resultados/imprimir.php'; 
        } 
    } 
 
 
    /* 
     * ========================================================= 
     * GENERAR PDF DE RESULTADOS 
     * ========================================================= 
     * 
     * Esta función es independiente de la impresión normal. 
     * 
     * Utiliza Dompdf para convertir en PDF la plantilla 
     * exclusiva ImprimirPDF.php. 
     * 
     * Permite: 
     * 
     *   1. Generar PDF por id_examen. 
     * 
     *   2. Generar PDF por autorizacion. 
     * 
     * No modifica: 
     * 
     *   - La base de datos. 
     *   - ResultadoModel. 
     *   - imprimir(). 
     *   - Resultados. 
     *   - Resultados de máquina. 
     *   - Resultados manuales. 
     *   - Resultados PDF. 
     * 
     * ========================================================= 
     */ 
    public function generarPdf() 
    { 
        /* 
         * ===================================================== 
         * VERIFICAR DOMPDF 
         * ===================================================== 
         */ 
        $autoload = 
            __DIR__ . 
            '/../vendor/autoload.php'; 
 
 
        if ( 
            !file_exists($autoload) 
        ) { 
 
            die( 
                'No se encontró la instalación de Dompdf.' 
            ); 
        } 
 
 
        /* 
         * Cargar Composer. 
         */ 
        require_once $autoload; 
 
 
        /* 
         * ===================================================== 
         * CONFIGURACIÓN DOMPDF 
         * ===================================================== 
         */ 
        $options = 
            new \Dompdf\Options(); 
 
 
        /* 
         * Permitir recursos externos. 
         */ 
        $options->set( 
            'isRemoteEnabled', 
            true 
        ); 
 
 
        /* 
         * Utilizar el analizador HTML5. 
         */ 
        $options->set( 
            'isHtml5ParserEnabled', 
            true 
        ); 
 
 
        /* 
         * Fuente de respaldo. 
         */ 
        $options->set( 
            'defaultFont', 
            'DejaVu Sans' 
        ); 
 
 
        /* 
         * Crear instancia Dompdf. 
         */ 
        $dompdf = 
            new \Dompdf\Dompdf( 
                $options 
            ); 
 
 
        /* 
         * ===================================================== 
         * GENERAR EL HTML DE LA PLANTILLA PDF 
         * ===================================================== 
         * 
         * Se utiliza la misma preparación de datos de imprimir(), 
         * pero se activa la bandera generar_pdf para que 
         * imprimir() cargue exclusivamente: 
         * 
         * views/resultados/ImprimirPDF.php 
         * 
         * De esta forma NO se utiliza imprimir.php. 
         */ 
        $generarPdfAnterior = 
            $_GET['generar_pdf'] ?? null; 
 
 
        $_GET['generar_pdf'] = 
            '1'; 
 
 
        ob_start(); 
 
 
        $this->imprimir(); 
 
 
        $html = 
            ob_get_clean(); 
 
 
        /* 
         * ===================================================== 
         * RESTAURAR VALOR ORIGINAL 
         * ===================================================== 
         */ 
        if ( 
            $generarPdfAnterior === null 
        ) { 
 
            unset( 
                $_GET['generar_pdf'] 
            ); 
 
        } else { 
 
            $_GET['generar_pdf'] = 
                $generarPdfAnterior; 
        } 
 
 
        /* 
         * ===================================================== 
         * VALIDAR HTML 
         * ===================================================== 
         */ 
        if ( 
            trim($html) === '' 
        ) { 
 
            die( 
                'No fue posible generar el contenido del resultado.' 
            ); 
        } 
 
 
        /* 
         * ===================================================== 
         * CARGAR HTML EN DOMPDF 
         * ===================================================== 
         */ 
        $dompdf->loadHtml( 
            $html, 
            'UTF-8' 
        ); 
 
 
        /* 
         * ===================================================== 
         * TAMAÑO DE PAPEL 
         * ===================================================== 
         */ 
        $dompdf->setPaper( 
            'letter', 
            'portrait' 
        ); 
 
 
        /* 
         * ===================================================== 
         * GENERAR PDF 
         * ===================================================== 
         */ 
        $dompdf->render(); 
 
 
        /* 
         * ===================================================== 
         * OBTENER DATOS PARA NOMBRE DEL PDF 
         * ===================================================== 
         */ 
        $autorizacion = 
            isset($_GET['autorizacion']) 
                ? trim( 
                    (string)$_GET['autorizacion'] 
                ) 
                : ''; 
 
 
        $idExamen = 
            isset($_GET['id_examen']) 
                ? (int)$_GET['id_examen'] 
                : 0; 
 
 
        /* 
         * ===================================================== 
         * NOMBRE DEL ARCHIVO 
         * ===================================================== 
         */ 
        if ( 
            $autorizacion !== '' 
        ) { 
 
            $nombrePdf = 
                'resultados_autorizacion_' . 
                preg_replace( 
                    '/[^A-Za-z0-9_-]/', 
                    '_', 
                    $autorizacion 
                ) . 
                '.pdf'; 
 
        } 
        else { 
 
            $nombrePdf = 
                'resultado_' . 
                $idExamen . 
                '.pdf'; 
        } 
 
 
        /* 
         * ===================================================== 
         * ENTREGAR PDF AL NAVEGADOR 
         * ===================================================== 
         */ 
        $dompdf->stream( 
            $nombrePdf, 
            [ 
                'Attachment' => true 
            ] 
        ); 
 
 
        exit; 
    } 
 
 
    /* 
     * ========================================================= 
     * RESPUESTA JSON 
     * ========================================================= 
     */ 
    private function responder( 
        $ok, 
        $mensaje, 
        $completo = false, 
        $datos = [] 
    ) { 
 
        header( 
            'Content-Type: application/json; charset=utf-8' 
        ); 
 
 
        echo json_encode( 
            [ 
                'ok' => $ok, 
                'mensaje' => $mensaje, 
                'completo' => $completo, 
                'datos' => $datos 
            ], 
            JSON_UNESCAPED_UNICODE 
        ); 
 
 
        exit; 
    } 
} 