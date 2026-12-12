<?php

require_once __DIR__ . '/../models/FacturaModel.php';
require_once __DIR__ . '/../models/PacienteModel.php';
require_once __DIR__ . '/../core/Auth.php';

class FacturaController
{
    private $model;

    public function __construct()
    {
        $this->model = new FacturaModel();
    }


    /*
    |--------------------------------------------------------------------------
    | OBTENER SEDE DEL USUARIO AUTENTICADO
    |--------------------------------------------------------------------------
    |
    | La sede se obtiene de la sesión del usuario.
    | Ya no se asigna automáticamente la sede 1.
    |
    */

    private function sedeActual(): ?int
    {
        $sedeId = Auth::sedeId();

        if (
            $sedeId === null ||
            $sedeId <= 0
        ) {
            return null;
        }

        return $sedeId;
    }


    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index(): void
    {
        $titulo = 'Facturación';

        $pagina = max(
            1,
            (int)($_GET['pagina'] ?? 1)
        );

        $porPagina = (int)(
            $_GET['por_pagina'] ??
            20
        );

        $cantidadesPermitidas = [
            10,
            20,
            50,
            100
        ];

        if (
            !in_array(
                $porPagina,
                $cantidadesPermitidas,
                true
            )
        ) {
            $porPagina = 20;
        }

        $buscar = trim(
            (string)(
                $_GET['buscar'] ??
                ''
            )
        );

        $facturas =
            $this->model->listar(
                $pagina,
                $porPagina,
                $buscar
            );

        $totalRegistros =
            $this->model->contar(
                $buscar
            );

        require_once __DIR__ .
            '/../views/facturas/index.php';
    }


    /*
    |--------------------------------------------------------------------------
    | CREAR FACTURA
    |--------------------------------------------------------------------------
    */

    public function crear(): void
    {
        $titulo = 'Nueva factura';

        $contratos =
            $this->model->obtenerContratosDisponibles();

        require_once __DIR__ .
            '/../views/facturas/crear.php';
    }


    /*
    |--------------------------------------------------------------------------
    | BUSCAR PACIENTES
    |--------------------------------------------------------------------------
    */

    public function buscarPacientes(): void
    {
        header(
            'Content-Type: application/json; charset=utf-8'
        );

        $buscar = trim(
            $_GET['buscar'] ?? ''
        );

        try {

            $pacientes =
                $this->model->buscarPacientes(
                    $buscar,
                    20
                );

            echo json_encode(
                [
                    'ok' => true,
                    'pacientes' => $pacientes
                ],
                JSON_UNESCAPED_UNICODE
            );

        } catch (Throwable $e) {

            http_response_code(500);

            echo json_encode(
                [
                    'ok' => false,
                    'mensaje' =>
                        'No fue posible buscar los pacientes.'
                ],
                JSON_UNESCAPED_UNICODE
            );
        }

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | CREAR PACIENTE DESDE FACTURACIÓN
    |--------------------------------------------------------------------------
    */

    public function crearPaciente(): void
    {
        header(
            'Content-Type: application/json; charset=utf-8'
        );

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            http_response_code(405);

            echo json_encode(
                [
                    'ok' => false,
                    'mensaje' =>
                        'Método de solicitud no permitido.'
                ],
                JSON_UNESCAPED_UNICODE
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | DATOS RECIBIDOS
        |--------------------------------------------------------------------------
        */

        $identificacion = trim(
            (string)(
                $_POST['identificacion'] ??
                $_POST['documento'] ??
                ''
            )
        );

        $nombres = trim(
            (string)(
                $_POST['nombres'] ??
                $_POST['nombre'] ??
                ''
            )
        );

        $telefono = trim(
            (string)(
                $_POST['telefono'] ??
                ''
            )
        );


        /*
        |--------------------------------------------------------------------------
        | VALIDAR DOCUMENTO
        |--------------------------------------------------------------------------
        */

        if ($identificacion === '') {

            echo json_encode(
                [
                    'ok' => false,
                    'mensaje' =>
                        'Debe ingresar el documento del paciente.'
                ],
                JSON_UNESCAPED_UNICODE
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDAR NOMBRE
        |--------------------------------------------------------------------------
        */

        if ($nombres === '') {

            echo json_encode(
                [
                    'ok' => false,
                    'mensaje' =>
                        'Debe ingresar el nombre completo del paciente.'
                ],
                JSON_UNESCAPED_UNICODE
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDAR TELÉFONO
        |--------------------------------------------------------------------------
        */

        if ($telefono === '') {

            echo json_encode(
                [
                    'ok' => false,
                    'mensaje' =>
                        'Debe ingresar el teléfono del paciente.'
                ],
                JSON_UNESCAPED_UNICODE
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | CREAR MODELO DE PACIENTE
        |--------------------------------------------------------------------------
        */

        try {

            $pacienteModel =
                new PacienteModel();


            /*
            |--------------------------------------------------------------------------
            | VERIFICAR DOCUMENTO EXISTENTE
            |--------------------------------------------------------------------------
            */

            if (
                $pacienteModel->existeIdentificacion(
                    $identificacion
                )
            ) {

                echo json_encode(
                    [
                        'ok' => false,
                        'mensaje' =>
                            'Ya existe un paciente registrado con ese documento.'
                    ],
                    JSON_UNESCAPED_UNICODE
                );

                exit;
            }


            /*
            |--------------------------------------------------------------------------
            | DATOS DEL PACIENTE
            |--------------------------------------------------------------------------
            */

            $datosPaciente = [

                'tipo_identificacion' =>
                    'CC',

                'identificacion' =>
                    $identificacion,

                'nombres' =>
                    $nombres,

                'fecha_nacimiento' =>
                    '',

                'sexo' =>
                    '',

                'email' =>
                    '',

                'telefono' =>
                    $telefono,

                'direccion' =>
                    '',

                'estado' =>
                    'Activo',

                'tipo_paciente' =>
                    'Particular',

                'incapacidad' =>
                    'No',

                'zona' =>
                    '',

                'paisId' =>
                    '',

                'municipioId' =>
                    '',

                'epsId' =>
                    ''
            ];


            /*
            |--------------------------------------------------------------------------
            | INSERTAR PACIENTE
            |--------------------------------------------------------------------------
            */

            $resultado =
                $pacienteModel->crear(
                    $datosPaciente
                );


            if (!$resultado) {

                http_response_code(500);

                echo json_encode(
                    [
                        'ok' => false,
                        'mensaje' =>
                            'No fue posible registrar el paciente.'
                    ],
                    JSON_UNESCAPED_UNICODE
                );

                exit;
            }


            /*
            |--------------------------------------------------------------------------
            | OBTENER PACIENTE CREADO
            |--------------------------------------------------------------------------
            */

            $pacientes =
                $this->model->buscarPacientes(
                    $identificacion,
                    20
                );

            $pacienteCreado = null;

            foreach ($pacientes as $paciente) {

                if (
                    (string)($paciente['identificacion'] ?? '') ===
                    $identificacion
                ) {

                    $pacienteCreado = $paciente;

                    break;
                }
            }


            if (!$pacienteCreado) {

                echo json_encode(
                    [
                        'ok' => false,
                        'mensaje' =>
                            'El paciente fue registrado, pero no fue posible recuperarlo.'
                    ],
                    JSON_UNESCAPED_UNICODE
                );

                exit;
            }


            /*
            |--------------------------------------------------------------------------
            | RESPUESTA
            |--------------------------------------------------------------------------
            */

            echo json_encode(
                [
                    'ok' => true,

                    'mensaje' =>
                        'Paciente registrado correctamente.',

                    'paciente' => [

                        'id_paciente' =>
                            $pacienteCreado['id_paciente'],

                        'nombres' =>
                            $pacienteCreado['nombres'],

                        'identificacion' =>
                            $pacienteCreado['identificacion'],

                        'telefono' =>
                            $pacienteCreado['telefono'] ?? $telefono
                    ]
                ],
                JSON_UNESCAPED_UNICODE
            );

        } catch (Throwable $e) {

            http_response_code(500);

            echo json_encode(
                [
                    'ok' => false,
                    'mensaje' =>
                        'No fue posible registrar el paciente.'
                ],
                JSON_UNESCAPED_UNICODE
            );
        }

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | OBTENER PACIENTE
    |--------------------------------------------------------------------------
    */

    public function paciente(): void
    {
        header(
            'Content-Type: application/json; charset=utf-8'
        );

        $idPaciente = (int)(
            $_GET['id'] ??
            $_GET['id_paciente'] ??
            0
        );

        if ($idPaciente <= 0) {

            echo json_encode(
                [
                    'ok' => false,
                    'mensaje' => 'Paciente no válido.'
                ],
                JSON_UNESCAPED_UNICODE
            );

            exit;
        }

        try {

            $paciente =
                $this->model->obtenerPaciente(
                    $idPaciente
                );

            if (!$paciente) {

                echo json_encode(
                    [
                        'ok' => false,
                        'mensaje' =>
                            'El paciente no existe.'
                    ],
                    JSON_UNESCAPED_UNICODE
                );

                exit;
            }

            echo json_encode(
                [
                    'ok' => true,
                    'paciente' => $paciente
                ],
                JSON_UNESCAPED_UNICODE
            );

        } catch (Throwable $e) {

            http_response_code(500);

            echo json_encode(
                [
                    'ok' => false,
                    'mensaje' =>
                        'No fue posible consultar el paciente.'
                ],
                JSON_UNESCAPED_UNICODE
            );
        }

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | PROCEDIMIENTOS DEL CONTRATO
    |--------------------------------------------------------------------------
    */

    public function procedimientos(): void
    {
        header(
            'Content-Type: application/json; charset=utf-8'
        );

        $idContrato = (int)(
            $_GET['id_contrato'] ??
            $_GET['contratoId'] ??
            0
        );

        $buscar = trim(
            $_GET['buscar'] ?? ''
        );

        if ($idContrato <= 0) {

            echo json_encode(
                [
                    'ok' => false,
                    'mensaje' => 'Contrato no válido.'
                ],
                JSON_UNESCAPED_UNICODE
            );

            exit;
        }

        try {

            $contrato =
                $this->model->obtenerContrato(
                    $idContrato
                );

            if (!$contrato) {

                echo json_encode(
                    [
                        'ok' => false,
                        'mensaje' =>
                            'El contrato no existe o no está disponible.'
                    ],
                    JSON_UNESCAPED_UNICODE
                );

                exit;
            }

            $procedimientos =
                $this->model->obtenerProcedimientosContrato(
                    $idContrato,
                    $buscar,
                    100
                );

            echo json_encode(
                [
                    'ok' => true,
                    'procedimientos' => $procedimientos
                ],
                JSON_UNESCAPED_UNICODE
            );

        } catch (Throwable $e) {

            http_response_code(500);

            echo json_encode(
                [
                    'ok' => false,
                    'mensaje' =>
                        'No fue posible consultar los procedimientos.'
                ],
                JSON_UNESCAPED_UNICODE
            );
        }

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | GUARDAR FACTURA
    |--------------------------------------------------------------------------
    */

    public function guardar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            header(
                'Location: index.php?controller=factura&action=crear'
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDAR SEDE DEL USUARIO AUTENTICADO
        |--------------------------------------------------------------------------
        |
        | La sede se obtiene de la sesión.
        | Si no está asignada, no se crea la factura.
        |
        */

        $sedeId = $this->sedeActual();

        if ($sedeId === null) {

            $_SESSION['mensaje'] =
                'No puede crear la factura porque su usuario no tiene una sede asignada. Comuníquese con el administrador.';

            $_SESSION['tipo_mensaje'] =
                'danger';

            header(
                'Location: index.php?controller=factura&action=crear'
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | PACIENTE
        |--------------------------------------------------------------------------
        */

        $idPaciente = (int)(
            $_POST['pacienteId'] ??
            $_POST['id_paciente'] ??
            0
        );


        /*
        |--------------------------------------------------------------------------
        | CONTRATO
        |--------------------------------------------------------------------------
        */

        $idContrato = (int)(
            $_POST['contratoId'] ??
            $_POST['id_contrato'] ??
            0
        );


        /*
        |--------------------------------------------------------------------------
        | VALIDAR CONTRATO
        |--------------------------------------------------------------------------
        */

        if ($idContrato <= 0) {

            $_SESSION['mensaje'] =
                'Debe seleccionar un contrato.';

            $_SESSION['tipo_mensaje'] =
                'danger';

            header(
                'Location: index.php?controller=factura&action=crear'
            );

            exit;
        }


        $contrato =
            $this->model->obtenerContrato(
                $idContrato
            );


        if (!$contrato) {

            $_SESSION['mensaje'] =
                'El contrato seleccionado no existe o no está disponible.';

            $_SESSION['tipo_mensaje'] =
                'danger';

            header(
                'Location: index.php?controller=factura&action=crear'
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDAR PACIENTE
        |--------------------------------------------------------------------------
        */

        if ($idPaciente <= 0) {

            $_SESSION['mensaje'] =
                'Debe seleccionar un paciente.';

            $_SESSION['tipo_mensaje'] =
                'danger';

            header(
                'Location: index.php?controller=factura&action=crear'
            );

            exit;
        }


        $paciente =
            $this->model->obtenerPaciente(
                $idPaciente
            );


        if (!$paciente) {

            $_SESSION['mensaje'] =
                'El paciente seleccionado no existe.';

            $_SESSION['tipo_mensaje'] =
                'danger';

            header(
                'Location: index.php?controller=factura&action=crear'
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | EXÁMENES SELECCIONADOS
        |--------------------------------------------------------------------------
        */

        $examenesRecibidos =
            $_POST['examenes'] ??
            [];


        if (
            !is_array($examenesRecibidos) ||
            empty($examenesRecibidos)
        ) {

            $_SESSION['mensaje'] =
                'Debe seleccionar al menos un examen para generar la factura.';

            $_SESSION['tipo_mensaje'] =
                'warning';

            header(
                'Location: index.php?controller=factura&action=crear'
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | NORMALIZAR EXÁMENES
        |--------------------------------------------------------------------------
        */

        $examenesValidos = [];

        foreach ($examenesRecibidos as $examen) {

            if (!is_array($examen)) {
                continue;
            }

            $idProcedimiento = (int)(
                $examen['procedimientoId'] ??
                $examen['id_procedimiento'] ??
                0
            );

            $cantidad = (int)(
                $examen['cantidad'] ??
                1
            );

            if ($idProcedimiento <= 0) {
                continue;
            }

            if ($cantidad <= 0) {
                $cantidad = 1;
            }

            $examenesValidos[] = [
                'procedimientoId' =>
                    $idProcedimiento,

                'cantidad' =>
                    $cantidad
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDAR QUE EXISTAN EXÁMENES VÁLIDOS
        |--------------------------------------------------------------------------
        */

        if (empty($examenesValidos)) {

            $_SESSION['mensaje'] =
                'Debe seleccionar al menos un examen válido.';

            $_SESSION['tipo_mensaje'] =
                'warning';

            header(
                'Location: index.php?controller=factura&action=crear'
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | DATOS DE LA FACTURA
        |--------------------------------------------------------------------------
        */

        $datos = [

            'via_ingreso' =>
                '01',

            'fecha' =>
                date('Y-m-d H:i:s'),

            'total' =>
                0,

            'estado' =>
                'Pendiente_Emision',

            'contratoId' =>
                $idContrato,

            'pacienteId' =>
                $idPaciente,

            'sedeId' =>
                $sedeId
        ];


        /*
        |--------------------------------------------------------------------------
        | CREAR FACTURA + EXÁMENES
        |--------------------------------------------------------------------------
        */

        try {

            $idFactura =
                $this->model->crearFacturaConExamenes(
                    $datos,
                    $examenesValidos
                );

            if (!$idFactura) {

                $_SESSION['mensaje'] =
                    'No fue posible crear la factura.';

                $_SESSION['tipo_mensaje'] =
                    'danger';

                header(
                    'Location: index.php?controller=factura&action=crear'
                );

                exit;
            }


            /*
            |--------------------------------------------------------------------------
            | FACTURA CREADA CORRECTAMENTE
            |--------------------------------------------------------------------------
            */

            $_SESSION['mensaje'] =
                'Factura #' .
                $idFactura .
                ' creada correctamente con los exámenes seleccionados.';

            $_SESSION['tipo_mensaje'] =
                'success';


            header(
                'Location: index.php?controller=factura&action=index'
            );

            exit;

        } catch (Throwable $e) {

            $_SESSION['mensaje'] =
                $e->getMessage();

            $_SESSION['tipo_mensaje'] =
                'danger';

            header(
                'Location: index.php?controller=factura&action=crear'
            );

            exit;
        }
    }


    /*
    |--------------------------------------------------------------------------
    | EDITAR / GENERAR FACTURA
    |--------------------------------------------------------------------------
    */

    public function editar(): void
    {
        $idFactura = (int)(
            $_GET['id'] ??
            $_GET['id_factura'] ??
            0
        );

        if ($idFactura <= 0) {

            $_SESSION['mensaje'] =
                'Factura no válida.';

            $_SESSION['tipo_mensaje'] =
                'danger';

            header(
                'Location: index.php?controller=factura&action=index'
            );

            exit;
        }

        $factura =
            $this->model->obtenerFactura(
                $idFactura
            );

        if (!$factura) {

            $_SESSION['mensaje'] =
                'La factura no existe.';

            $_SESSION['tipo_mensaje'] =
                'danger';

            header(
                'Location: index.php?controller=factura&action=index'
            );

            exit;
        }

        $examenes =
            $this->model->obtenerExamenesFactura(
                $idFactura
            );

        $procedimientos =
            $this->model->obtenerProcedimientosContrato(
                $factura['contratoId'],
                '',
                100
            );

        $titulo =
            'Generar Factura #' .
            $factura['id_factura'];

        require_once __DIR__ .
            '/../views/facturas/editar.php';
    }


    /*
    |--------------------------------------------------------------------------
    | AGREGAR EXAMEN
    |--------------------------------------------------------------------------
    */

    public function agregarExamen(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            header(
                'Location: index.php?controller=factura&action=index'
            );

            exit;
        }

        $idFactura = (int)(
            $_POST['id_factura'] ??
            $_POST['facturaId'] ??
            0
        );

        $idProcedimiento = (int)(
            $_POST['id_procedimiento'] ??
            $_POST['procedimientoId'] ??
            0
        );

        $cantidad = max(
            1,
            (int)(
                $_POST['cantidad'] ??
                1
            )
        );

        if (
            $idFactura <= 0 ||
            $idProcedimiento <= 0
        ) {

            $_SESSION['mensaje'] =
                'Los datos del examen no son válidos.';

            $_SESSION['tipo_mensaje'] =
                'danger';

            header(
                'Location: index.php?controller=factura&action=editar&id='
                . $idFactura
            );

            exit;
        }

        $factura =
            $this->model->obtenerFactura(
                $idFactura
            );

        if (!$factura) {

            $_SESSION['mensaje'] =
                'La factura no existe.';

            $_SESSION['tipo_mensaje'] =
                'danger';

            header(
                'Location: index.php?controller=factura&action=index'
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | NO MODIFICAR FACTURA PAGADA
        |--------------------------------------------------------------------------
        */

        if (
            ($factura['estado'] ?? '') ===
            'Pagado'
        ) {

            $_SESSION['mensaje'] =
                'La factura está pagada y cerrada. No se pueden agregar más exámenes.';

            $_SESSION['tipo_mensaje'] =
                'warning';

            header(
                'Location: index.php?controller=factura&action=editar&id='
                . $idFactura
            );

            exit;
        }


        try {

            $procedimiento =
                $this->model->obtenerProcedimientoContrato(
                    $factura['contratoId'],
                    $idProcedimiento
                );

            if (!$procedimiento) {

                $_SESSION['mensaje'] =
                    'El procedimiento no pertenece al contrato seleccionado.';

                $_SESSION['tipo_mensaje'] =
                    'danger';

                header(
                    'Location: index.php?controller=factura&action=editar&id='
                    . $idFactura
                );

                exit;
            }

            $resultado =
                $this->model->agregarExamen(
                    $idFactura,
                    $idProcedimiento,
                    $cantidad
                );

            if ($resultado === false) {

                $_SESSION['mensaje'] =
                    'No fue posible agregar el examen.';

                $_SESSION['tipo_mensaje'] =
                    'danger';

            } else {

                $_SESSION['mensaje'] =
                    'Examen agregado correctamente a la factura.';

                $_SESSION['tipo_mensaje'] =
                    'success';
            }

        } catch (Throwable $e) {

            $_SESSION['mensaje'] =
                'No fue posible agregar el examen.';

            $_SESSION['tipo_mensaje'] =
                'danger';
        }

        header(
            'Location: index.php?controller=factura&action=editar&id='
            . $idFactura
        );

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | CAMBIAR ESTADO DEL EXAMEN
    |--------------------------------------------------------------------------
    */

    public function cambiarEstadoExamen(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            header(
                'Location: index.php?controller=factura&action=index'
            );

            exit;
        }

        $idFactura = (int)(
            $_POST['facturaId'] ??
            $_POST['id_factura'] ??
            0
        );

        $idExamen = (int)(
            $_POST['examenId'] ??
            $_POST['id_examen'] ??
            0
        );

        $estado = trim(
            (string)(
                $_POST['estado'] ??
                ''
            )
        );


        /*
        |--------------------------------------------------------------------------
        | ESTADOS PERMITIDOS
        |--------------------------------------------------------------------------
        */

        $estadosPermitidos = [
            'Solicitado',
            'En Toma de Muestra',
            'En Proceso de Analisis'
        ];

        if (
            $idFactura <= 0 ||
            $idExamen <= 0 ||
            !in_array(
                $estado,
                $estadosPermitidos,
                true
            )
        ) {

            $_SESSION['mensaje'] =
                'Los datos para cambiar el estado no son válidos.';

            $_SESSION['tipo_mensaje'] =
                'danger';

            header(
                'Location: index.php?controller=factura&action=editar&id='
                . $idFactura
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDAR FACTURA
        |--------------------------------------------------------------------------
        */

        $factura =
            $this->model->obtenerFactura(
                $idFactura
            );

        if (!$factura) {

            $_SESSION['mensaje'] =
                'La factura no existe.';

            $_SESSION['tipo_mensaje'] =
                'danger';

            header(
                'Location: index.php?controller=factura&action=index'
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | NO MODIFICAR FACTURA PAGADA
        |--------------------------------------------------------------------------
        */

        if (
            ($factura['estado'] ?? '') ===
            'Pagado'
        ) {

            $_SESSION['mensaje'] =
                'La factura está pagada y cerrada. No se puede modificar el estado del examen.';

            $_SESSION['tipo_mensaje'] =
                'warning';

            header(
                'Location: index.php?controller=factura&action=editar&id='
                . $idFactura
            );

            exit;
        }


        try {

            $resultado =
                $this->model->actualizarEstadoExamen(
                    $idExamen,
                    $idFactura,
                    $estado
                );

            if ($resultado) {

                $_SESSION['mensaje'] =
                    'Estado del examen actualizado correctamente.';

                $_SESSION['tipo_mensaje'] =
                    'success';

            } else {

                $_SESSION['mensaje'] =
                    'No fue posible actualizar el estado del examen.';

                $_SESSION['tipo_mensaje'] =
                    'danger';
            }

        } catch (Throwable $e) {

            $_SESSION['mensaje'] =
                'No fue posible actualizar el estado del examen.';

            $_SESSION['tipo_mensaje'] =
                'danger';
        }

        header(
            'Location: index.php?controller=factura&action=editar&id='
            . $idFactura
        );

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | TERMINAR FACTURA
    |--------------------------------------------------------------------------
    */

    public function terminar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            header(
                'Location: index.php?controller=factura&action=index'
            );

            exit;
        }


        $idFactura = (int)(
            $_POST['facturaId'] ??
            $_POST['id_factura'] ??
            0
        );


        if ($idFactura <= 0) {

            $_SESSION['mensaje'] =
                'Factura no válida.';

            $_SESSION['tipo_mensaje'] =
                'danger';

            header(
                'Location: index.php?controller=factura&action=index'
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | LIMPIAR MENSAJES ANTERIORES
        |--------------------------------------------------------------------------
        */

        unset(
            $_SESSION['mensaje'],
            $_SESSION['tipo_mensaje']
        );


        $factura =
            $this->model->obtenerFactura(
                $idFactura
            );


        if (!$factura) {

            $_SESSION['mensaje'] =
                'La factura no existe.';

            $_SESSION['tipo_mensaje'] =
                'danger';

            header(
                'Location: index.php?controller=factura&action=index'
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | YA ESTÁ PAGADA
        |--------------------------------------------------------------------------
        */

        if (
            ($factura['estado'] ?? '') ===
            'Pagado'
        ) {

            $_SESSION['mensaje'] =
                'La factura ya se encuentra pagada y cerrada.';

            $_SESSION['tipo_mensaje'] =
                'info';

            header(
                'Location: index.php?controller=factura&action=index'
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDAR QUE TENGA EXÁMENES
        |--------------------------------------------------------------------------
        */

        $examenes =
            $this->model->obtenerExamenesFactura(
                $idFactura
            );


        if (empty($examenes)) {

            $_SESSION['mensaje'] =
                'No se puede terminar la factura porque no tiene procedimientos agregados.';

            $_SESSION['tipo_mensaje'] =
                'warning';

            header(
                'Location: index.php?controller=factura&action=editar&id='
                . $idFactura
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | TERMINAR
        |--------------------------------------------------------------------------
        */

        try {

            $resultado =
                $this->model->terminarFactura(
                    $idFactura
                );


            if ($resultado) {

                $_SESSION['mensaje'] =
                    'Factura #' .
                    $idFactura .
                    ' terminada correctamente y marcada como Pagado.';

                $_SESSION['tipo_mensaje'] =
                    'success';

                header(
                    'Location: index.php?controller=factura&action=index'
                );

                exit;
            }


            $_SESSION['mensaje'] =
                'No fue posible terminar la factura.';

            $_SESSION['tipo_mensaje'] =
                'danger';

        } catch (Throwable $e) {

            $_SESSION['mensaje'] =
                'No fue posible terminar la factura.';

            $_SESSION['tipo_mensaje'] =
                'danger';
        }


        header(
            'Location: index.php?controller=factura&action=editar&id='
            . $idFactura
        );

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | ELIMINAR EXAMEN
    |--------------------------------------------------------------------------
    */

    public function eliminarExamen(): void
    {
        /*
        |--------------------------------------------------------------------------
        | ACEPTAR POST Y GET
        |--------------------------------------------------------------------------
        */

        $idFactura = (int)(
            $_POST['facturaId'] ??
            $_POST['id_factura'] ??
            $_GET['facturaId'] ??
            $_GET['id_factura'] ??
            0
        );

        $idExamen = (int)(
            $_POST['examenId'] ??
            $_POST['id_examen'] ??
            $_GET['id'] ??
            $_GET['id_examen'] ??
            0
        );


        if (
            $idFactura <= 0 ||
            $idExamen <= 0
        ) {

            $_SESSION['mensaje'] =
                'Datos no válidos para eliminar el examen.';

            $_SESSION['tipo_mensaje'] =
                'danger';

            header(
                'Location: index.php?controller=factura&action=index'
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDAR FACTURA
        |--------------------------------------------------------------------------
        */

        $factura =
            $this->model->obtenerFactura(
                $idFactura
            );


        if (!$factura) {

            $_SESSION['mensaje'] =
                'La factura no existe.';

            $_SESSION['tipo_mensaje'] =
                'danger';

            header(
                'Location: index.php?controller=factura&action=index'
            );

            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | NO ELIMINAR DE FACTURA PAGADA
        |--------------------------------------------------------------------------
        */

        if (
            ($factura['estado'] ?? '') ===
            'Pagado'
        ) {

            $_SESSION['mensaje'] =
                'La factura está pagada y cerrada. No se pueden eliminar procedimientos.';

            $_SESSION['tipo_mensaje'] =
                'warning';

            header(
                'Location: index.php?controller=factura&action=editar&id='
                . $idFactura
            );

            exit;
        }


        try {

            $resultado =
                $this->model->eliminarExamen(
                    $idExamen,
                    $idFactura
                );


            if ($resultado) {

                $_SESSION['mensaje'] =
                    'Examen eliminado de la factura.';

                $_SESSION['tipo_mensaje'] =
                    'success';

            } else {

                $_SESSION['mensaje'] =
                    'No fue posible eliminar el examen.';

                $_SESSION['tipo_mensaje'] =
                    'danger';
            }

        } catch (Throwable $e) {

            $_SESSION['mensaje'] =
                'No fue posible eliminar el examen.';

            $_SESSION['tipo_mensaje'] =
                'danger';
        }


        header(
            'Location: index.php?controller=factura&action=editar&id='
            . $idFactura
        );

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | VER FACTURA
    |--------------------------------------------------------------------------
    */

    public function ver(): void
    {
        $idFactura = (int)(
            $_GET['id'] ??
            $_GET['id_factura'] ??
            0
        );

        if ($idFactura <= 0) {

            $_SESSION['mensaje'] =
                'Factura no válida.';

            $_SESSION['tipo_mensaje'] =
                'danger';

            header(
                'Location: index.php?controller=factura&action=index'
            );

            exit;
        }

        $factura =
            $this->model->obtenerFactura(
                $idFactura
            );

        if (!$factura) {

            $_SESSION['mensaje'] =
                'La factura no existe.';

            $_SESSION['tipo_mensaje'] =
                'danger';

            header(
                'Location: index.php?controller=factura&action=index'
            );

            exit;
        }

        $examenes =
            $this->model->obtenerExamenesFactura(
                $idFactura
            );

        $titulo =
            'Factura #' .
            $factura['id_factura'];

        require_once __DIR__ .
            '/../views/facturas/ver.php';
    }


    /*
    |--------------------------------------------------------------------------
    | RECIBO DE FACTURA
    |--------------------------------------------------------------------------
    */

    public function recibo(): void
    {
        $idFactura = (int)(
            $_GET['id'] ??
            $_GET['id_factura'] ??
            0
        );

        if ($idFactura <= 0) {

            $_SESSION['mensaje'] =
                'Factura no válida.';

            $_SESSION['tipo_mensaje'] =
                'danger';

            header(
                'Location: index.php?controller=factura&action=index'
            );

            exit;
        }

        $recibo =
            $this->model->obtenerReciboFactura(
                $idFactura
            );

        if (!$recibo) {

            $_SESSION['mensaje'] =
                'La factura no existe.';

            $_SESSION['tipo_mensaje'] =
                'danger';

            header(
                'Location: index.php?controller=factura&action=index'
            );

            exit;
        }

        $titulo =
            'Recibo #' .
            $recibo['id_factura'];

        require_once __DIR__ .
            '/../views/facturas/recibo.php';
    }
}
