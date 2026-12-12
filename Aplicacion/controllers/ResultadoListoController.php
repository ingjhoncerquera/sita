<?php

require_once __DIR__ . '/../models/ResultadoListoModel.php';

class ResultadoListoController
{
    private $model;


    public function __construct()
    {
        $this->model =
            new ResultadoListoModel();
    }


    /*
     * =========================================================
     * LISTADO DE RESULTADOS LISTOS
     * =========================================================
     */
    public function index()
    {
        /*
         * Recibir búsqueda
         */
        $buscar =
            isset($_GET['buscar'])
                ? trim($_GET['buscar'])
                : '';


        /*
         * Obtener resultados
         */
        $examenes =
            $this->model->obtenerResultadosListos(
                $buscar
            );


        /*
         * =====================================================
         * OBTENER RESULTADOS REGISTRADOS POR CADA EXAMEN
         * =====================================================
         *
         * Se utiliza para permitir la actualización
         * de resultados ya registrados.
         *
         * No modifica ningún dato.
         */
        $resultadosPorExamen = [];


        foreach ($examenes as $examen) {

            $idExamen =
                (int)(
                    $examen['id_examen']
                    ?? 0
                );


            if ($idExamen > 0) {

                $resultadosPorExamen[$idExamen] =
                    $this->model->obtenerResultadosPorExamen(
                        $idExamen
                    );

            }
        }


        /*
         * =====================================================
         * CARGAR VISTA
         * =====================================================
         */
        require __DIR__ .
            '/../views/resultados_listos/index.php';
    }


    /*
     * =========================================================
     * VER RESULTADO
     * =========================================================
     */
    public function ver()
    {
        $idExamen =
            isset($_GET['id_examen'])
                ? (int)$_GET['id_examen']
                : 0;


        if (
            $idExamen <= 0
        ) {

            die(
                'Examen no válido.'
            );
        }


        /*
         * Buscar examen
         */
        $examen =
            $this->model->obtenerResultadoListo(
                $idExamen
            );


        if (!$examen) {

            die(
                'No se encontró el resultado solicitado.'
            );
        }


        /*
         * =====================================================
         * SI TIENE PDF
         * =====================================================
         */
        if (
            !empty(
                $examen['resultado_pdf']
            )
        ) {

            $archivo =
                basename(
                    $examen['resultado_pdf']
                );


            $rutaFisica =
                __DIR__ .
                '/../uploads/resultados/' .
                $archivo;


            if (
                !file_exists(
                    $rutaFisica
                )
            ) {

                die(
                    'El archivo PDF del resultado no existe en el servidor.'
                );
            }


            /*
             * Ruta web
             */
            $rutaWeb =
                'uploads/resultados/' .
                rawurlencode(
                    $archivo
                );


            header(
                'Location: ' .
                $rutaWeb
            );

            exit;
        }


        /*
         * =====================================================
         * RESULTADO POR PARÁMETROS
         * =====================================================
         */
        header(
            'Location: index.php?controller=resultado&action=imprimir&id_examen=' .
            $idExamen
        );

        exit;
    }


    /*
     * =========================================================
     * ACTUALIZAR RESULTADO YA REGISTRADO
     * =========================================================
     *
     * Actualiza únicamente el registro existente en
     * la tabla resultados.
     *
     * NO crea un nuevo resultado.
     *
     */
    public function actualizar()
    {
        if (
            $_SERVER['REQUEST_METHOD'] !== 'POST'
        ) {

            header(
                'Location: index.php?controller=resultadoListo&action=index'
            );

            exit;
        }


        $esAjax =
            isset($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower((string)$_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';


        $responderAjax = static function (bool $exito, string $mensaje): void {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(
                ['success' => $exito, 'message' => $mensaje],
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            );
            exit;
        };


        $idResultado =
            isset($_POST['id_resultado'])
                ? (int)$_POST['id_resultado']
                : 0;


        $idExamen =
            isset($_POST['id_examen'])
                ? (int)$_POST['id_examen']
                : 0;


        $idParametro =
            isset($_POST['id_parametro'])
                ? (int)$_POST['id_parametro']
                : 0;


        $resultado =
            isset($_POST['resultado'])
                ? trim((string)$_POST['resultado'])
                : '';


        $buscar =
            isset($_POST['buscar'])
                ? trim((string)$_POST['buscar'])
                : '';


        /*
         * =====================================================
         * VALIDACIONES
         * =====================================================
         */
        if (
            $idParametro <= 0
        ) {

            $_SESSION['error'] =
                'Parámetro no válido.';

            if ($esAjax) {
                $responderAjax(false, 'Parámetro no válido.');
            }

            $this->redirigirListado(
                $buscar
            );
        }


        if (
            $idExamen <= 0
        ) {

            $_SESSION['error'] =
                'Examen no válido.';

            if ($esAjax) {
                $responderAjax(false, 'Examen no válido.');
            }

            $this->redirigirListado(
                $buscar
            );
        }


        if (
            $resultado === ''
        ) {

            $_SESSION['error'] =
                'El resultado no puede quedar vacío.';

            if ($esAjax) {
                $responderAjax(false, 'El resultado no puede quedar vacío.');
            }

            $this->redirigirListado(
                $buscar
            );
        }


        /*
         * =====================================================
         * GUARDAR RESULTADO EXISTENTE O PARÁMETRO FALTANTE
         * =====================================================
         */
        $actualizado =
            $this->model->guardarOActualizarResultadoParametro(
                $idExamen,
                $idParametro,
                $resultado
            );


        if ($actualizado) {

            $_SESSION['success'] =
                'Resultado guardado correctamente.';

            if ($esAjax) {
                $responderAjax(true, 'Resultado guardado correctamente.');
            }

        } else {

            $_SESSION['error'] =
                'No fue posible guardar el resultado. Verifique que el parámetro esté activo y pertenezca al examen indicado.';

            if ($esAjax) {
                $responderAjax(false, $_SESSION['error']);
            }
        }


        /*
         * Regresar al mismo listado cuando no se utiliza AJAX.
         */
        $this->redirigirListado(
            $buscar
        );
    }


    /*
     * =========================================================
     * REEMPLAZAR PDF DE UN EXAMEN EXISTENTE
     * =========================================================
     *
     * Reemplaza únicamente el archivo PDF asociado al examen.
     * No crea exámenes ni modifica resultados digitados.
     * El archivo PDF anterior se conserva en disco como respaldo.
     */
    public function reemplazarPdf()
    {
        if (
            $_SERVER['REQUEST_METHOD'] !== 'POST'
        ) {
            header(
                'Location: index.php?controller=resultadoListo&action=index'
            );
            exit;
        }

        $idExamen =
            isset($_POST['id_examen'])
                ? (int)$_POST['id_examen']
                : 0;

        $buscar =
            isset($_POST['buscar'])
                ? trim((string)$_POST['buscar'])
                : '';

        if ($idExamen <= 0) {
            $_SESSION['error'] = 'Examen no válido para reemplazar el PDF.';
            $this->redirigirListado($buscar);
        }

        $examen = $this->model->obtenerResultadoListo($idExamen);
        if (!$examen) {
            $_SESSION['error'] = 'No se encontró el examen solicitado.';
            $this->redirigirListado($buscar);
        }

        $pdfAnterior = trim((string)($examen['resultado_pdf'] ?? ''));
        if ($pdfAnterior === '') {
            $_SESSION['error'] = 'Este examen no tiene un PDF adjunto para reemplazar.';
            $this->redirigirListado($buscar);
        }

        if (!isset($_FILES['archivo_pdf']) || !is_array($_FILES['archivo_pdf'])) {
            $_SESSION['error'] = 'Seleccione el nuevo archivo PDF.';
            $this->redirigirListado($buscar);
        }

        $archivo = $_FILES['archivo_pdf'];
        $errorCarga = (int)($archivo['error'] ?? UPLOAD_ERR_NO_FILE);

        if ($errorCarga !== UPLOAD_ERR_OK) {
            $mensajesCarga = [
                UPLOAD_ERR_INI_SIZE   => 'El archivo supera el tamaño máximo permitido por PHP.',
                UPLOAD_ERR_FORM_SIZE  => 'El archivo supera el tamaño máximo permitido por el formulario.',
                UPLOAD_ERR_PARTIAL    => 'El archivo se cargó parcialmente. Intente nuevamente.',
                UPLOAD_ERR_NO_FILE    => 'Seleccione el nuevo archivo PDF.',
                UPLOAD_ERR_NO_TMP_DIR => 'El servidor no tiene disponible la carpeta temporal.',
                UPLOAD_ERR_CANT_WRITE => 'El servidor no pudo guardar el archivo cargado.',
                UPLOAD_ERR_EXTENSION  => 'Una extensión de PHP impidió la carga del archivo.'
            ];

            $_SESSION['error'] =
                $mensajesCarga[$errorCarga]
                ?? 'Ocurrió un error al cargar el archivo.';

            $this->redirigirListado($buscar);
        }

        $temporal = (string)($archivo['tmp_name'] ?? '');
        $nombreOriginal = (string)($archivo['name'] ?? '');
        $tamano = (int)($archivo['size'] ?? 0);

        if ($tamano <= 0 || $tamano > 20 * 1024 * 1024) {
            $_SESSION['error'] = 'El PDF debe tener un tamaño mayor que cero y no superar 20 MB.';
            $this->redirigirListado($buscar);
        }

        if ($temporal === '' || !is_uploaded_file($temporal)) {
            $_SESSION['error'] = 'La carga del archivo no es válida.';
            $this->redirigirListado($buscar);
        }

        if (strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION)) !== 'pdf') {
            $_SESSION['error'] = 'Solo se permiten archivos con extensión .pdf.';
            $this->redirigirListado($buscar);
        }

        if (!class_exists('finfo')) {
            $_SESSION['error'] = 'El servidor no permite validar el tipo de archivo. Contacte al administrador.';
            $this->redirigirListado($buscar);
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($temporal);
        $firmaPdf = file_get_contents($temporal, false, null, 0, 5);

        if ($mime !== 'application/pdf' || $firmaPdf !== '%PDF-') {
            $_SESSION['error'] = 'El archivo seleccionado no es un PDF válido.';
            $this->redirigirListado($buscar);
        }

        $directorio = __DIR__ . '/../uploads/resultados';

        if (
            !is_dir($directorio)
            && !mkdir($directorio, 0755, true)
            && !is_dir($directorio)
        ) {
            $_SESSION['error'] = 'No fue posible preparar la carpeta para guardar el PDF.';
            $this->redirigirListado($buscar);
        }

        if (!is_writable($directorio)) {
            $_SESSION['error'] = 'La carpeta de resultados no tiene permisos de escritura.';
            $this->redirigirListado($buscar);
        }

        try {
            $nombreNuevo = 'resultado_' . $idExamen . '_' . bin2hex(random_bytes(16)) . '.pdf';
        } catch (Throwable $e) {
            $_SESSION['error'] = 'No fue posible generar un nombre seguro para el archivo.';
            $this->redirigirListado($buscar);
        }

        $rutaNueva = $directorio . DIRECTORY_SEPARATOR . $nombreNuevo;

        if (!move_uploaded_file($temporal, $rutaNueva)) {
            $_SESSION['error'] = 'No fue posible guardar el nuevo PDF.';
            $this->redirigirListado($buscar);
        }

        /*
         * Este método del modelo debe actualizar solamente
         * examenes.resultado_pdf para el id_examen recibido.
         */
        $actualizado = $this->model->actualizarPdfExamen($idExamen, $nombreNuevo);

        if (!$actualizado) {
            if (is_file($rutaNueva)) {
                @unlink($rutaNueva);
            }

            $_SESSION['error'] = 'No fue posible actualizar el PDF en la base de datos. El archivo anterior se conserva.';
            $this->redirigirListado($buscar);
        }

        $_SESSION['success'] =
            'PDF reemplazado correctamente para el examen #' . $idExamen . '. El PDF anterior se conservó como respaldo.';

        $this->redirigirListado($buscar);
    }


    /*
     * =========================================================
     * REDIRECCIÓN AL LISTADO
     * =========================================================
     */
    private function redirigirListado(
        string $buscar = ''
    ): void {

        $url =
            'index.php?controller=resultadoListo&action=index';


        if ($buscar !== '') {

            $url .=
                '&buscar=' .
                rawurlencode(
                    $buscar
                );
        }


        header(
            'Location: ' .
            $url
        );

        exit;
    }


    /*
     * =========================================================
     * IMPRIMIR RESULTADOS POR AUTORIZACIÓN
     * =========================================================
     *
     * Obtiene todos los exámenes que pertenecen a una misma
     * autorización y que ya tienen el análisis completado.
     *
     */
    public function imprimirAutorizacion()
    {
        /*
         * Recibir autorización
         */
        $autorizacion =
            isset($_GET['autorizacion'])
                ? trim($_GET['autorizacion'])
                : '';


        /*
         * Validar autorización
         */
        if (
            $autorizacion === ''
        ) {

            die(
                'Autorización no válida.'
            );
        }


        /*
         * =====================================================
         * OBTENER TODOS LOS EXÁMENES DE LA AUTORIZACIÓN
         * =====================================================
         */
        $examenes =
            $this->model->obtenerResultadosPorAutorizacion(
                $autorizacion
            );


        /*
         * Validar resultados
         */
        if (
            empty($examenes)
        ) {

            die(
                'No se encontraron resultados listos para esta autorización.'
            );
        }


        /*
         * =====================================================
         * CARGAR VISTA DE IMPRESIÓN
         * =====================================================
         */
        require __DIR__ .
            '/../views/resultados_listos/imprimir_autorizacion.php';
    }
}

?>
