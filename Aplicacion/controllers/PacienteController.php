<?php

require_once __DIR__ . '/../core/Controller.php';

require_once __DIR__ . '/../models/PacienteModel.php';
require_once __DIR__ . '/../models/PaisModel.php';
require_once __DIR__ . '/../models/DepartamentoModel.php';
require_once __DIR__ . '/../models/MunicipioModel.php';
require_once __DIR__ . '/../models/EpsModel.php';
require_once __DIR__ . '/../models/ResultadoModel.php';

class PacienteController extends Controller
{
    private $pacienteModel;
    private $paisModel;
    private $departamentoModel;
    private $municipioModel;
    private $epsModel;
    private $resultadoModel;


    /*
    |--------------------------------------------------------------------------
    | CONSTRUCTOR
    |--------------------------------------------------------------------------
    */

    public function __construct()
    {
        $this->pacienteModel = new PacienteModel();
        $this->paisModel = new PaisModel();
        $this->departamentoModel = new DepartamentoModel();
        $this->municipioModel = new MunicipioModel();
        $this->epsModel = new EpsModel();
        $this->resultadoModel = new ResultadoModel();
    }


    /*
    |--------------------------------------------------------------------------
    | LISTAR PACIENTES
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $pagina = isset($_GET['pagina'])
            ? (int)$_GET['pagina']
            : 1;

        $porPagina = isset($_GET['por_pagina'])
            ? (int)$_GET['por_pagina']
            : 20;

        $buscar = isset($_GET['buscar'])
            ? trim($_GET['buscar'])
            : '';


        /*
        |--------------------------------------------------------------------------
        | OPCIONES PERMITIDAS
        |--------------------------------------------------------------------------
        */

        $opcionesPorPagina = [10, 20, 50, 100];

        if (!in_array($porPagina, $opcionesPorPagina, true)) {

            $porPagina = 20;

        }


        /*
        |--------------------------------------------------------------------------
        | EVITAR PÁGINA MENOR A 1
        |--------------------------------------------------------------------------
        */

        if ($pagina < 1) {

            $pagina = 1;

        }


        /*
        |--------------------------------------------------------------------------
        | TOTAL DE PACIENTES
        |--------------------------------------------------------------------------
        */

        $total =
            $this->pacienteModel->contar(
                $buscar
            );


        /*
        |--------------------------------------------------------------------------
        | TOTAL DE PÁGINAS
        |--------------------------------------------------------------------------
        */

        $totalPaginas =
            $total > 0
                ? (int)ceil(
                    $total / $porPagina
                )
                : 1;


        /*
        |--------------------------------------------------------------------------
        | CORREGIR SI LA PÁGINA SUPERA EL TOTAL
        |--------------------------------------------------------------------------
        */

        if ($pagina > $totalPaginas) {

            $pagina = $totalPaginas;

        }


        /*
        |--------------------------------------------------------------------------
        | PACIENTES DE LA PÁGINA ACTUAL
        |--------------------------------------------------------------------------
        */

        $pacientes =
            $this->pacienteModel->listar(
                $pagina,
                $porPagina,
                $buscar
            );


        /*
        |--------------------------------------------------------------------------
        | CARGAR PAÍSES
        |--------------------------------------------------------------------------
        */

        $paises =
            $this->paisModel->listar();


        /*
        |--------------------------------------------------------------------------
        | CARGAR EPS
        |--------------------------------------------------------------------------
        */

        $eps =
            $this->epsModel->listar();


        /*
        |--------------------------------------------------------------------------
        | DETERMINAR DEPARTAMENTO DE CADA PACIENTE
        |--------------------------------------------------------------------------
        */

        $departamentosPaciente = [];


        foreach ($pacientes as $paciente) {

            $pacienteId =
                (int)$paciente['id_paciente'];


            $departamentosPaciente[$pacienteId] = '';


            if (!empty($paciente['municipioId'])) {

                $municipioActual =
                    $this->municipioModel->obtenerPorId(
                        $paciente['municipioId']
                    );


                if ($municipioActual) {

                    $departamentosPaciente[$pacienteId] =
                        $municipioActual['departamentoId'];

                }

            }

        }


        /*
        |--------------------------------------------------------------------------
        | REGISTRO INICIAL
        |--------------------------------------------------------------------------
        */

        $desde =
            $total > 0
                ? (($pagina - 1) * $porPagina) + 1
                : 0;


        /*
        |--------------------------------------------------------------------------
        | REGISTRO FINAL
        |--------------------------------------------------------------------------
        */

        $hasta =
            min(
                $pagina * $porPagina,
                $total
            );


        /*
        |--------------------------------------------------------------------------
        | MOSTRAR VISTA
        |--------------------------------------------------------------------------
        */

        $this->view(
            'pacientes/index',
            [
                'pacientes' =>
                    $pacientes,

                'pagina' =>
                    $pagina,

                'porPagina' =>
                    $porPagina,

                'buscar' =>
                    $buscar,

                'total' =>
                    $total,

                'totalPaginas' =>
                    $totalPaginas,

                'desde' =>
                    $desde,

                'hasta' =>
                    $hasta,

                'opcionesPorPagina' =>
                    $opcionesPorPagina,

                'paises' =>
                    $paises,

                'eps' =>
                    $eps,

                'departamentosPaciente' =>
                    $departamentosPaciente
            ]
        );
    }


    /*
    |--------------------------------------------------------------------------
    | FORMULARIO NUEVO PACIENTE
    |--------------------------------------------------------------------------
    */

    public function crear()
    {
        $paises =
            $this->paisModel->listar();

        $eps =
            $this->epsModel->listar();

        $this->view(
            'pacientes/crear',
            [
                'paises' => $paises,
                'eps' => $eps
            ]
        );
    }


    /*
    |--------------------------------------------------------------------------
    | GUARDAR PACIENTE
    |--------------------------------------------------------------------------
    */

    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            redirect(
                'index.php?controller=Paciente&action=crear'
            );
        }


        $datos = [

            'tipo_identificacion' => trim(
                post(
                    'tipo_identificacion',
                    'CC'
                )
            ),

            'identificacion' => trim(
                post(
                    'identificacion',
                    ''
                )
            ),

            'nombres' => trim(
                post(
                    'nombres',
                    ''
                )
            ),

            'fecha_nacimiento' => trim(
                post(
                    'fecha_nacimiento',
                    ''
                )
            ),

            'sexo' => trim(
                post(
                    'sexo',
                    ''
                )
            ),

            'email' => trim(
                post(
                    'email',
                    ''
                )
            ),

            'telefono' => trim(
                post(
                    'telefono',
                    ''
                )
            ),

            'direccion' => trim(
                post(
                    'direccion',
                    ''
                )
            ),

            'estado' => trim(
                post(
                    'estado',
                    'Activo'
                )
            ),

            'tipo_paciente' => trim(
                post(
                    'tipo_paciente',
                    '01'
                )
            ),

            'incapacidad' => trim(
                post(
                    'incapacidad',
                    'NO'
                )
            ),

            'zona' => trim(
                post(
                    'zona',
                    ''
                )
            ),

            'paisId' => trim(
                post(
                    'paisId',
                    ''
                )
            ),

            'municipioId' => trim(
                post(
                    'municipioId',
                    ''
                )
            ),

            'epsId' => trim(
                post(
                    'epsId',
                    ''
                )
            )
        ];


        if ($datos['identificacion'] === '') {

            $_SESSION['error_paciente'] =
                'La identificación es obligatoria.';

            redirect(
                'index.php?controller=Paciente&action=crear'
            );
        }


        if ($datos['nombres'] === '') {

            $_SESSION['error_paciente'] =
                'El nombre del paciente es obligatorio.';

            redirect(
                'index.php?controller=Paciente&action=crear'
            );
        }


        if (
            $this->pacienteModel->existeIdentificacion(
                $datos['identificacion']
            )
        ) {

            $_SESSION['error_paciente'] =
                'Ya existe un paciente con esa identificación.';

            redirect(
                'index.php?controller=Paciente&action=crear'
            );
        }


        if (
            $datos['email'] !== '' &&
            $this->pacienteModel->existeEmail(
                $datos['email']
            )
        ) {

            $_SESSION['error_paciente'] =
                'Ya existe un paciente con ese correo electrónico.';

            redirect(
                'index.php?controller=Paciente&action=crear'
            );
        }


        try {

            $resultado =
                $this->pacienteModel->crear(
                    $datos
                );


            if ($resultado) {

                $_SESSION['mensaje_paciente'] =
                    'Paciente creado correctamente.';

            } else {

                $_SESSION['error_paciente'] =
                    'No fue posible crear el paciente.';
            }

        } catch (Throwable $e) {

            $_SESSION['error_paciente'] =
                'Ocurrió un error al guardar el paciente: ' .
                $e->getMessage();
        }


        redirect(
            'index.php?controller=Paciente&action=index'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | FORMULARIO EDITAR PACIENTE
    |--------------------------------------------------------------------------
    */

    public function editar()
    {
        $id = (int)get(
            'id',
            0
        );


        if ($id <= 0) {

            $_SESSION['error_paciente'] =
                'Paciente no válido.';

            redirect(
                'index.php?controller=Paciente&action=index'
            );
        }


        $paciente =
            $this->pacienteModel->obtenerPorId(
                $id
            );


        if (!$paciente) {

            $_SESSION['error_paciente'] =
                'El paciente no existe.';

            redirect(
                'index.php?controller=Paciente&action=index'
            );
        }


        $paises =
            $this->paisModel->listar();


        $eps =
            $this->epsModel->listar();


        $departamentos = [];

        if (!empty($paciente['paisId'])) {

            $departamentos =
                $this->departamentoModel->listarPorPais(
                    $paciente['paisId']
                );
        }


        $departamentoActual = null;

        if (!empty($paciente['municipioId'])) {

            $municipioActual =
                $this->municipioModel->obtenerPorId(
                    $paciente['municipioId']
                );


            if ($municipioActual) {

                $departamentoActual =
                    $municipioActual['departamentoId'];
            }
        }


        $this->view(
            'pacientes/editar',
            [
                'paciente' =>
                    $paciente,

                'paises' =>
                    $paises,

                'eps' =>
                    $eps,

                'departamentos' =>
                    $departamentos,

                'departamentoActual' =>
                    $departamentoActual
            ]
        );
    }


    /*
    |--------------------------------------------------------------------------
    | ACTUALIZAR PACIENTE
    |--------------------------------------------------------------------------
    */

    public function actualizar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            redirect(
                'index.php?controller=Paciente&action=index'
            );
        }


        $id = (int)post(
            'id_paciente',
            0
        );


        if ($id <= 0) {

            $_SESSION['error_paciente'] =
                'Paciente no válido.';

            redirect(
                'index.php?controller=Paciente&action=index'
            );
        }


        $datos = [

            'tipo_identificacion' => trim(
                post(
                    'tipo_identificacion',
                    'CC'
                )
            ),

            'identificacion' => trim(
                post(
                    'identificacion',
                    ''
                )
            ),

            'nombres' => trim(
                post(
                    'nombres',
                    ''
                )
            ),

            'fecha_nacimiento' => trim(
                post(
                    'fecha_nacimiento',
                    ''
                )
            ),

            'sexo' => trim(
                post(
                    'sexo',
                    ''
                )
            ),

            'email' => trim(
                post(
                    'email',
                    ''
                )
            ),

            'telefono' => trim(
                post(
                    'telefono',
                    ''
                )
            ),

            'direccion' => trim(
                post(
                    'direccion',
                    ''
                )
            ),

            'estado' => trim(
                post(
                    'estado',
                    'Activo'
                )
            ),

            'tipo_paciente' => trim(
                post(
                    'tipo_paciente',
                    '01'
                )
            ),

            'incapacidad' => trim(
                post(
                    'incapacidad',
                    'NO'
                )
            ),

            'zona' => trim(
                post(
                    'zona',
                    ''
                )
            ),

            'paisId' => trim(
                post(
                    'paisId',
                    ''
                )
            ),

            'municipioId' => trim(
                post(
                    'municipioId',
                    ''
                )
            ),

            'epsId' => trim(
                post(
                    'epsId',
                    ''
                )
            )
        ];


        if ($datos['identificacion'] === '') {

            $_SESSION['error_paciente'] =
                'La identificación es obligatoria.';

            redirect(
                'index.php?controller=Paciente&action=editar&id=' . $id
            );
        }


        if ($datos['nombres'] === '') {

            $_SESSION['error_paciente'] =
                'El nombre del paciente es obligatorio.';

            redirect(
                'index.php?controller=Paciente&action=editar&id=' . $id
            );
        }


        if (
            $this->pacienteModel->existeIdentificacion(
                $datos['identificacion'],
                $id
            )
        ) {

            $_SESSION['error_paciente'] =
                'Ya existe otro paciente con esa identificación.';

            redirect(
                'index.php?controller=Paciente&action=editar&id=' . $id
            );
        }


        if (
            $datos['email'] !== '' &&
            $this->pacienteModel->existeEmail(
                $datos['email'],
                $id
            )
        ) {

            $_SESSION['error_paciente'] =
                'Ya existe otro paciente con ese correo electrónico.';

            redirect(
                'index.php?controller=Paciente&action=editar&id=' . $id
            );
        }


        try {

            $resultado =
                $this->pacienteModel->actualizar(
                    $id,
                    $datos
                );


            if ($resultado) {

                $_SESSION['mensaje_paciente'] =
                    'Paciente actualizado correctamente.';

            } else {

                $_SESSION['error_paciente'] =
                    'No fue posible actualizar el paciente.';
            }

        } catch (Throwable $e) {

            $_SESSION['error_paciente'] =
                'Ocurrió un error al actualizar el paciente: ' .
                $e->getMessage();
        }


        redirect(
            'index.php?controller=Paciente&action=index'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | CAMBIAR ESTADO DEL PACIENTE
    |--------------------------------------------------------------------------
    */

    public function cambiarEstado()
    {
        $id = (int)get(
            'id',
            0
        );


        if ($id <= 0) {

            $_SESSION['error_paciente'] =
                'Paciente no válido.';

            redirect(
                'index.php?controller=Paciente&action=index'
            );
        }


        $paciente =
            $this->pacienteModel->obtenerPorId(
                $id
            );


        if (!$paciente) {

            $_SESSION['error_paciente'] =
                'El paciente no existe.';

            redirect(
                'index.php?controller=Paciente&action=index'
            );
        }


        if ($paciente['estado'] === 'Activo') {

            $nuevoEstado = 'Inactivo';

        } else {

            $nuevoEstado = 'Activo';
        }


        try {

            $resultado =
                $this->pacienteModel->cambiarEstado(
                    $id,
                    $nuevoEstado
                );


            if ($resultado) {

                $_SESSION['mensaje_paciente'] =
                    'Estado del paciente actualizado correctamente.';

            } else {

                $_SESSION['error_paciente'] =
                    'No fue posible cambiar el estado.';
            }

        } catch (Throwable $e) {

            $_SESSION['error_paciente'] =
                'Ocurrió un error al cambiar el estado: ' .
                $e->getMessage();
        }


        redirect(
            'index.php?controller=Paciente&action=index'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | AJAX - DEPARTAMENTOS POR PAÍS
    |--------------------------------------------------------------------------
    */

    public function departamentos()
    {
        header(
            'Content-Type: application/json; charset=utf-8'
        );


        $paisId = isset($_GET['paisId'])
            ? (int)$_GET['paisId']
            : 0;


        if ($paisId <= 0) {

            echo json_encode(
                [
                    'error' =>
                        'No se recibió un país válido.'
                ],
                JSON_UNESCAPED_UNICODE
            );

            exit;
        }


        try {

            $departamentos =
                $this->departamentoModel->listarPorPais(
                    $paisId
                );


            echo json_encode(
                $departamentos,
                JSON_UNESCAPED_UNICODE
            );

        } catch (Throwable $e) {

            http_response_code(500);

            echo json_encode(
                [
                    'error' =>
                        $e->getMessage()
                ],
                JSON_UNESCAPED_UNICODE
            );
        }


        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | AJAX - MUNICIPIOS POR DEPARTAMENTO
    |--------------------------------------------------------------------------
    */

    public function municipios()
    {
        header(
            'Content-Type: application/json; charset=utf-8'
        );


        $departamentoId =
            isset($_GET['departamentoId'])
                ? (int)$_GET['departamentoId']
                : 0;


        if ($departamentoId <= 0) {

            echo json_encode(
                [
                    'error' =>
                        'No se recibió un departamento válido.'
                ],
                JSON_UNESCAPED_UNICODE
            );

            exit;
        }


        try {

            $municipios =
                $this->municipioModel->listarPorDepartamento(
                    $departamentoId
                );


            echo json_encode(
                $municipios,
                JSON_UNESCAPED_UNICODE
            );

        } catch (Throwable $e) {

            http_response_code(500);

            echo json_encode(
                [
                    'error' =>
                        $e->getMessage()
                ],
                JSON_UNESCAPED_UNICODE
            );
        }


        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | PORTAL DEL PACIENTE
    |--------------------------------------------------------------------------
    */

    public function portal()
    {
        if (
            !isset($_SESSION['portal_paciente_id']) ||
            (int)$_SESSION['portal_paciente_id'] <= 0
        ) {

            redirect(
                'index.php?controller=auth&action=index'
            );

            exit;
        }


        $idPaciente =
            (int)$_SESSION['portal_paciente_id'];


        $paciente =
            $this->pacienteModel->obtenerPorId(
                $idPaciente
            );


        if (
            !$paciente ||
            !is_array($paciente)
        ) {

            Auth::cerrarSesion();

            $_SESSION['login_error'] =
                'No fue posible identificar al paciente.';

            redirect(
                'index.php?controller=auth&action=index'
            );

            exit;
        }


        if (
            ($paciente['estado'] ?? '') !== 'Activo'
        ) {

            Auth::cerrarSesion();

            $_SESSION['login_error'] =
                'El acceso del paciente se encuentra inactivo.';

            redirect(
                'index.php?controller=auth&action=index'
            );

            exit;
        }


        try {

            $examenes =
                $this->resultadoModel->obtenerExamenesPaciente(
                    $idPaciente
                );

        } catch (Throwable $e) {

            $_SESSION['error_paciente_portal'] =
                'No fue posible consultar los resultados.';

            $examenes = [];
        }


        $this->view(
            'pacientes/portal',
            [
                'paciente' =>
                    $paciente,

                'examenes' =>
                    $examenes
            ]
        );
    }


    /*
    |--------------------------------------------------------------------------
    | VER RESULTADO DEL PACIENTE
    |--------------------------------------------------------------------------
    */

    public function verResultado()
    {
        if (
            !isset($_SESSION['portal_paciente_id']) ||
            (int)$_SESSION['portal_paciente_id'] <= 0
        ) {

            redirect(
                'index.php?controller=auth&action=index'
            );

            exit;
        }


        $idPaciente =
            (int)$_SESSION['portal_paciente_id'];


        $idExamen =
            isset($_GET['id_examen'])
                ? (int)$_GET['id_examen']
                : 0;


        if ($idExamen <= 0) {

            $_SESSION['error_paciente_portal'] =
                'El examen solicitado no es válido.';

            redirect(
                'index.php?controller=Paciente&action=portal'
            );

            exit;
        }


        try {

            $examen =
                $this->resultadoModel->obtenerExamenPaciente(
                    $idExamen,
                    $idPaciente
                );

        } catch (Throwable $e) {

            $examen = false;
        }


        if (
            !$examen ||
            !is_array($examen)
        ) {

            $_SESSION['error_paciente_portal'] =
                'El resultado solicitado no existe o no pertenece a su cuenta.';

            redirect(
                'index.php?controller=Paciente&action=portal'
            );

            exit;
        }


        try {

            $resultados =
                $this->resultadoModel->obtenerResultadosPaciente(
                    $idExamen,
                    $idPaciente
                );

        } catch (Throwable $e) {

            $resultados = [];
        }


        $this->view(
            'pacientes/resultado',
            [
                'examen' =>
                    $examen,

                'resultados' =>
                    $resultados
            ]
        );
    }


    /*
    |--------------------------------------------------------------------------
    | DESCARGAR RESULTADO PDF DEL PACIENTE
    |--------------------------------------------------------------------------
    |
    | CAMBIO REALIZADO:
    |
    | resultado_pdf contiene el NOMBRE del archivo PDF, no el
    | contenido binario del PDF.
    |
    | Ejemplo:
    |
    | resultado_pdf =
    | resultado_1247_20260927_071849_eddb9a35.pdf
    |
    | El archivo físico está en:
    |
    | /uploads/resultados/
    |
    */

    public function descargarResultado()
    {
        /*
        |--------------------------------------------------------------------------
        | VERIFICAR SESIÓN DEL PACIENTE
        |--------------------------------------------------------------------------
        */

        if (
            !isset($_SESSION['portal_paciente_id']) ||
            (int)$_SESSION['portal_paciente_id'] <= 0
        ) {

            redirect(
                'index.php?controller=auth&action=index'
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | OBTENER PACIENTE DESDE SESIÓN
        |--------------------------------------------------------------------------
        */

        $idPaciente =
            (int)$_SESSION['portal_paciente_id'];


        /*
        |--------------------------------------------------------------------------
        | OBTENER EXAMEN
        |--------------------------------------------------------------------------
        */

        $idExamen =
            isset($_GET['id_examen'])
                ? (int)$_GET['id_examen']
                : 0;


        /*
        |--------------------------------------------------------------------------
        | VALIDAR EXAMEN
        |--------------------------------------------------------------------------
        */

        if ($idExamen <= 0) {

            $_SESSION['error_paciente_portal'] =
                'El examen solicitado no es válido.';

            redirect(
                'index.php?controller=Paciente&action=portal'
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | CONSULTAR PDF VERIFICANDO EXAMEN Y PACIENTE
        |--------------------------------------------------------------------------
        */

        try {

            $resultadoPdf =
                $this->resultadoModel->obtenerResultadoPdfPaciente(
                    $idExamen,
                    $idPaciente
                );

        } catch (Throwable $e) {

            $resultadoPdf = false;
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDAR RESULTADO
        |--------------------------------------------------------------------------
        */

        if (
            !$resultadoPdf ||
            !is_array($resultadoPdf)
        ) {

            $_SESSION['error_paciente_portal'] =
                'El resultado PDF no está disponible o no pertenece a su cuenta.';

            redirect(
                'index.php?controller=Paciente&action=portal'
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | OBTENER NOMBRE DEL ARCHIVO
        |--------------------------------------------------------------------------
        */

        $nombreArchivoPdf =
            isset($resultadoPdf['resultado_pdf'])
                ? trim(
                    (string)$resultadoPdf['resultado_pdf']
                )
                : '';


        /*
        |--------------------------------------------------------------------------
        | VALIDAR NOMBRE DEL ARCHIVO
        |--------------------------------------------------------------------------
        */

        if ($nombreArchivoPdf === '') {

            $_SESSION['error_paciente_portal'] =
                'El archivo PDF del resultado no está disponible.';

            redirect(
                'index.php?controller=Paciente&action=portal'
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | SEGURIDAD
        |--------------------------------------------------------------------------
        |
        | Solo permitimos un nombre de archivo.
        | No permitimos rutas enviadas desde la base de datos.
        |
        */

        $nombreArchivoPdf =
            basename(
                $nombreArchivoPdf
            );


        /*
        |--------------------------------------------------------------------------
        | VALIDAR EXTENSIÓN
        |--------------------------------------------------------------------------
        */

        if (
            strtolower(
                pathinfo(
                    $nombreArchivoPdf,
                    PATHINFO_EXTENSION
                )
            ) !== 'pdf'
        ) {

            $_SESSION['error_paciente_portal'] =
                'El archivo PDF del resultado no es válido.';

            redirect(
                'index.php?controller=Paciente&action=portal'
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | RUTA FÍSICA DEL PDF
        |--------------------------------------------------------------------------
        |
        | C:\xampp2\htdocs\mi_proyecto\uploads\resultados\
        |
        */

        $rutaPdf =
            __DIR__ .
            '/../uploads/resultados/' .
            $nombreArchivoPdf;


        /*
        |--------------------------------------------------------------------------
        | VALIDAR QUE EL ARCHIVO EXISTA
        |--------------------------------------------------------------------------
        */

        if (
            !is_file($rutaPdf) ||
            !is_readable($rutaPdf)
        ) {

            $_SESSION['error_paciente_portal'] =
                'El archivo PDF del resultado no se encuentra disponible en el servidor.';

            redirect(
                'index.php?controller=Paciente&action=portal'
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDAR QUE REALMENTE SEA PDF
        |--------------------------------------------------------------------------
        |
        | Se lee únicamente el encabezado del archivo.
        |
        */

        $handle =
            @fopen(
                $rutaPdf,
                'rb'
            );


        if (!$handle) {

            $_SESSION['error_paciente_portal'] =
                'No fue posible abrir el archivo PDF del resultado.';

            redirect(
                'index.php?controller=Paciente&action=portal'
            );

            exit;
        }


        $encabezado =
            fread(
                $handle,
                5
            );


        fclose(
            $handle
        );


        /*
        |--------------------------------------------------------------------------
        | VALIDAR ENCABEZADO PDF
        |--------------------------------------------------------------------------
        */

        if (
            $encabezado !== '%PDF-'
        ) {

            $_SESSION['error_paciente_portal'] =
                'El archivo PDF del resultado no tiene un formato válido.';

            redirect(
                'index.php?controller=Paciente&action=portal'
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | OBTENER TAMAÑO DEL ARCHIVO
        |--------------------------------------------------------------------------
        */

        $tamanoArchivo =
            filesize(
                $rutaPdf
            );


        if (
            $tamanoArchivo === false ||
            $tamanoArchivo <= 0
        ) {

            $_SESSION['error_paciente_portal'] =
                'El archivo PDF del resultado está vacío.';

            redirect(
                'index.php?controller=Paciente&action=portal'
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | LIMPIAR CUALQUIER SALIDA PENDIENTE
        |--------------------------------------------------------------------------
        */

        while (ob_get_level() > 0) {

            ob_end_clean();
        }


        /*
        |--------------------------------------------------------------------------
        | CABECERAS PDF
        |--------------------------------------------------------------------------
        */

        header(
            'Content-Type: application/pdf'
        );

        header(
            'Content-Disposition: inline; filename="' .
            $nombreArchivoPdf .
            '"'
        );

        header(
            'Content-Length: ' .
            $tamanoArchivo
        );

        header(
            'Cache-Control: private, no-store, no-cache, must-revalidate'
        );

        header(
            'Pragma: no-cache'
        );

        header(
            'Expires: 0'
        );


        /*
        |--------------------------------------------------------------------------
        | ENTREGAR ARCHIVO PDF
        |--------------------------------------------------------------------------
        */

        readfile(
            $rutaPdf
        );

        exit;
    }


    /*
     * =========================================================
     * DESCARGAR PDF COMPLETO DE UNA AUTORIZACIÓN
     * =========================================================
     */

    public function descargarAutorizacionPdf()
    {
        /*
         * =====================================================
         * VERIFICAR SESIÓN DEL PORTAL
         * =====================================================
         */

        if (
            !isset($_SESSION['portal_paciente_id']) ||
            (int)$_SESSION['portal_paciente_id'] <= 0
        ) {

            die(
                'Sesión del paciente no válida.'
            );
        }


        /*
         * =====================================================
         * PACIENTE DE LA SESIÓN
         * =====================================================
         */

        $idPaciente =
            (int)$_SESSION['portal_paciente_id'];


        /*
         * =====================================================
         * OBTENER AUTORIZACIÓN
         * =====================================================
         */

        $autorizacion =
            trim(
                (string)(
                    $_GET['autorizacion']
                    ?? ''
                )
            );


        if (
            $autorizacion === ''
        ) {

            die(
                'Autorización no válida.'
            );
        }


        /*
         * =====================================================
         * VERIFICAR PACIENTE
         * =====================================================
         */

        $paciente =
            $this->pacienteModel->obtenerPorId(
                $idPaciente
            );


        if (
            !$paciente
        ) {

            unset(
                $_SESSION['portal_paciente_id']
            );

            die(
                'No fue posible validar el paciente.'
            );
        }


        /*
         * =====================================================
         * VERIFICAR ESTADO
         * =====================================================
         */

        if (
            isset($paciente['estado'])
            &&
            strtolower(
                trim(
                    (string)$paciente['estado']
                )
            ) !== 'activo'
        ) {

            unset(
                $_SESSION['portal_paciente_id']
            );

            die(
                'El paciente no se encuentra activo.'
            );
        }


        /*
         * =====================================================
         * OBTENER LOS EXÁMENES DEL PACIENTE
         * =====================================================
         */

        try {

            $examenesPaciente =
                $this->resultadoModel->obtenerExamenesPaciente(
                    $idPaciente
                );

        } catch (Throwable $e) {

            die(
                'No fue posible consultar los exámenes del paciente.'
            );
        }


        if (
            !is_array($examenesPaciente) ||
            empty($examenesPaciente)
        ) {

            die(
                'No se encontraron exámenes para el paciente.'
            );
        }


        /*
         * =====================================================
         * FILTRAR EXÁMENES POR AUTORIZACIÓN
         * =====================================================
         */

        $examenes = [];


        foreach (
            $examenesPaciente as $examenPaciente
        ) {

            $autorizacionExamen =
                trim(
                    (string)(
                        $examenPaciente['autorizacion']
                        ?? ''
                    )
                );


            if (
                $autorizacionExamen === ''
            ) {

                continue;
            }


            if (
                $autorizacionExamen !== $autorizacion
            ) {

                continue;
            }


            $examenes[] =
                $examenPaciente;
        }


        /*
         * =====================================================
         * VALIDAR EXÁMENES DE LA AUTORIZACIÓN
         * =====================================================
         */

        if (
            empty($examenes)
        ) {

            die(
                'No se encontraron resultados para la autorización solicitada.'
            );
        }


        /*
         * =====================================================
         * EXAMEN PRINCIPAL
         * =====================================================
         */

        $examen =
            $examenes[0];


        /*
         * =====================================================
         * OBTENER TODOS LOS RESULTADOS
         * =====================================================
         */

        $resultados = [];


        foreach (
            $examenes as $examenAutorizacion
        ) {

            $idExamenAutorizacion =
                (int)(
                    $examenAutorizacion['id_examen']
                    ??
                    $examenAutorizacion['examenId']
                    ??
                    $examenAutorizacion['examen_id']
                    ??
                    $examenAutorizacion['idExamen']
                    ??
                    0
                );


            if (
                $idExamenAutorizacion <= 0
            ) {

                continue;
            }


            try {

                $resultadosExamen =
                    $this->resultadoModel
                        ->obtenerResultadosParaImprimir(
                            $idExamenAutorizacion
                        );

            } catch (Throwable $e) {

                $resultadosExamen = [];
            }


            if (
                !is_array($resultadosExamen) ||
                empty($resultadosExamen)
            ) {

                continue;
            }


            foreach (
                $resultadosExamen as $resultado
            ) {

                $resultado['id_examen'] =
                    $idExamenAutorizacion;

                $resultado['examenId'] =
                    $idExamenAutorizacion;

                $resultado['examen_id'] =
                    $idExamenAutorizacion;

                $resultado['idExamen'] =
                    $idExamenAutorizacion;


                if (
                    !isset($resultado['procedimientoId'])
                    &&
                    isset(
                        $examenAutorizacion['procedimientoId']
                    )
                ) {

                    $resultado['procedimientoId'] =
                        $examenAutorizacion['procedimientoId'];
                }


                if (
                    !isset($resultado['procedimiento_id'])
                    &&
                    isset(
                        $examenAutorizacion['procedimiento_id']
                    )
                ) {

                    $resultado['procedimiento_id'] =
                        $examenAutorizacion['procedimiento_id'];
                }


                if (
                    !isset($resultado['procedimientoNombre'])
                    &&
                    isset(
                        $examenAutorizacion['procedimientoNombre']
                    )
                ) {

                    $resultado['procedimientoNombre'] =
                        $examenAutorizacion['procedimientoNombre'];
                }


                if (
                    !isset($resultado['procedimiento_nombre'])
                    &&
                    isset(
                        $examenAutorizacion['procedimiento_nombre']
                    )
                ) {

                    $resultado['procedimiento_nombre'] =
                        $examenAutorizacion['procedimiento_nombre'];
                }


                if (
                    !isset($resultado['cups'])
                    &&
                    isset(
                        $examenAutorizacion['cups']
                    )
                ) {

                    $resultado['cups'] =
                        $examenAutorizacion['cups'];
                }


                if (
                    !isset($resultado['CUPS'])
                    &&
                    isset(
                        $examenAutorizacion['CUPS']
                    )
                ) {

                    $resultado['CUPS'] =
                        $examenAutorizacion['CUPS'];
                }


                if (
                    !isset($resultado['area_nombre'])
                    &&
                    isset(
                        $examenAutorizacion['area_nombre']
                    )
                ) {

                    $resultado['area_nombre'] =
                        $examenAutorizacion['area_nombre'];
                }


                if (
                    !isset($resultado['areaNombre'])
                    &&
                    isset(
                        $examenAutorizacion['areaNombre']
                    )
                ) {

                    $resultado['areaNombre'] =
                        $examenAutorizacion['areaNombre'];
                }


                $resultados[] =
                    $resultado;
            }
        }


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
                        ??
                        $resultado['areaNombre']
                        ??
                        ''
                    )
                );


            if (
                $area === ''
            ) {

                $area =
                    'OTROS RESULTADOS';
            }


            if (
                !isset(
                    $resultadosPorArea[$area]
                )
            ) {

                $resultadosPorArea[$area] =
                    [];
            }


            $resultadosPorArea[$area][] =
                $resultado;
        }


        /*
         * =====================================================
         * AGRUPAR RESULTADOS POR TIPO DE PARÁMETRO
         * =====================================================
         */

        $resultadosPorTipo = [];


        foreach (
            $resultados as $resultado
        ) {

            $tipoId =
                (int)(
                    $resultado['tipo_parametroId']
                    ??
                    $resultado['tipo_parametro_id']
                    ??
                    0
                );


            if (
                $tipoId <= 0
            ) {

                continue;
            }


            $tipoNombre =
                trim(
                    (string)(
                        $resultado['tipo_parametro_nombre']
                        ??
                        $resultado['tipo_parametroNombre']
                        ??
                        ''
                    )
                );


            if (
                $tipoNombre === ''
                &&
                $tipoId === 1
            ) {

                $tipoNombre =
                    'Microscopia';
            }


            if (
                $tipoNombre === ''
            ) {

                $tipoNombre =
                    'OTROS RESULTADOS';
            }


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


            $resultadosPorTipo[$tipoId]['resultados'][] =
                $resultado;
        }


        /*
         * =====================================================
         * DETERMINAR AGRUPACIÓN POR TIPO
         * =====================================================
         */

        $resultadosConTipo = 0;


        foreach (
            $resultados as $resultado
        ) {

            $tipoId =
                (int)(
                    $resultado['tipo_parametroId']
                    ??
                    $resultado['tipo_parametro_id']
                    ??
                    0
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
            $resultadosConTipo ===
            count($resultados);


        /*
         * =====================================================
         * ORDENAR TIPOS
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
         * =====================================================
         * VARIABLES PARA ImprimirPDF.php
         * =====================================================
         */

        $porAutorizacion =
            true;


        $autorizacionInforme =
            $autorizacion;


        $titulo =
            'Resultados de laboratorio';


        /*
         * =====================================================
         * OBTENER GERENTE
         * =====================================================
         */

        $gerente =
            $this->resultadoModel->obtenerGerenteActiva();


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


        require_once $autoload;


        /*
         * =====================================================
         * CONFIGURACIÓN DOMPDF
         * =====================================================
         */

        $options =
            new \Dompdf\Options();


        $options->set(
            'isRemoteEnabled',
            true
        );


        $options->set(
            'isHtml5ParserEnabled',
            true
        );


        $options->set(
            'defaultFont',
            'DejaVu Sans'
        );


        /*
         * =====================================================
         * CREAR DOMPDF
         * =====================================================
         */

        $dompdf =
            new \Dompdf\Dompdf(
                $options
            );


        /*
         * =====================================================
         * GENERAR HTML
         * =====================================================
         */

        ob_start();


        require __DIR__ .
            '/../views/resultados/ImprimirPDF.php';


        $html =
            ob_get_clean();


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
         * CARGAR HTML
         * =====================================================
         */

        $dompdf->loadHtml(
            $html,
            'UTF-8'
        );


        /*
         * =====================================================
         * CONFIGURAR PAPEL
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
         * NOMBRE DEL ARCHIVO
         * =====================================================
         */

        $nombrePdf =
            'resultados_autorizacion_' .
            preg_replace(
                '/[^A-Za-z0-9_-]/',
                '_',
                $autorizacion
            ) .
            '.pdf';


        /*
         * =====================================================
         * ENTREGAR PDF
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
}
?>