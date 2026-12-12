<?php

/*
 * =========================================================
 * CONTROLADOR: PARAMETROS
 * =========================================================
 *
 * Administración de parámetros de laboratorio.
 *
 * Tabla principal:
 * parametros
 *
 * Relaciones:
 * parametros.procedimientoId
 *     -> procedimientos.id_procedimiento
 *
 * parametros.tipo_parametroId
 *     -> tipo_parametros.id_tipo_parametro
 *
 * =========================================================
 */


require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/ParametroModel.php';


class ParametroController
{

    /*
     * =====================================================
     * MODELO
     * =====================================================
     */

    private ParametroModel $model;


    /*
     * =====================================================
     * CONSTRUCTOR
     * =====================================================
     */

    public function __construct()
    {
        $this->model = new ParametroModel();
    }


    /*
     * =====================================================
     * LISTAR PARAMETROS
     * =====================================================
     */

    public function index()
    {

        $buscar = trim(
            $_GET['buscar'] ?? ''
        );


        $pagina = max(
            1,
            (int)($_GET['pagina'] ?? 1)
        );


        $porPagina = (int)(
            $_GET['por_pagina']
            ?? 20
        );


        $opcionesPagina = [
            10,
            20,
            50,
            100
        ];


        if (
            !in_array(
                $porPagina,
                $opcionesPagina,
                true
            )
        ) {

            $porPagina = 20;
        }


        /*
         * =================================================
         * CONTAR REGISTROS
         * =================================================
         */

        $total = $this->model->contar(
            $buscar
        );


        /*
         * =================================================
         * CALCULAR PAGINAS
         * =================================================
         */

        $totalPaginas = max(
            1,
            (int)ceil(
                $total / $porPagina
            )
        );


        if (
            $pagina > $totalPaginas
        ) {

            $pagina = $totalPaginas;
        }


        /*
         * =================================================
         * CALCULAR OFFSET
         * =================================================
         */

        $offset = (
            $pagina - 1
        ) * $porPagina;


        /*
         * =================================================
         * LISTAR PARAMETROS
         * =================================================
         */

        $parametros = $this->model->listar(
            $buscar,
            $porPagina,
            $offset
        );


        /*
         * =================================================
         * RANGO DE REGISTROS MOSTRADOS
         * =================================================
         */

        if ($total > 0) {

            $desde = $offset + 1;

            $hasta = min(
                $offset + $porPagina,
                $total
            );

        } else {

            $desde = 0;

            $hasta = 0;
        }


        /*
         * =================================================
         * VARIABLES PARA LA VISTA
         * =================================================
         */

        $limite = $porPagina;


        $titulo = 'Parámetros';


        /*
         * =================================================
         * DATOS PARA MODAL NUEVO PARAMETRO
         * =================================================
         */

        $procedimientos =
            $this->model->listarProcedimientos();


        $tiposParametro =
            $this->model->listarTiposParametro();


        /*
         * =================================================
         * CARGAR VISTA
         * =================================================
         */

        require_once __DIR__
            . '/../views/parametros/index.php';
    }


    /*
     * =====================================================
     * FORMULARIO CREAR
     * =====================================================
     */

    public function crear()
    {

        header(
            'Location: index.php?controller=parametro&action=index'
        );

        exit;
    }


    /*
     * =====================================================
     * GUARDAR PARAMETRO
     * =====================================================
     */

    public function guardar()
    {

        /*
         * Solo permitir POST
         */

        if (
            $_SERVER['REQUEST_METHOD']
            !== 'POST'
        ) {

            header(
                'Location: index.php?controller=parametro&action=index'
            );

            exit;
        }


        /*
         * =================================================
         * DATOS DEL FORMULARIO
         * =================================================
         */

        $tipoRespuesta =
            trim(
                $_POST['tipo_respuesta']
                ?? 'texto'
            );


        if (
            !in_array(
                $tipoRespuesta,
                [
                    'texto',
                    'opciones'
                ],
                true
            )
        ) {

            $tipoRespuesta =
                'texto';
        }


        $opciones =
            isset($_POST['opciones']) &&
            is_array($_POST['opciones'])
                ? $_POST['opciones']
                : [];


        $datos = [

            'nombre' =>
                trim(
                    $_POST['nombre']
                    ?? ''
                ),

            'metodo' =>
                trim(
                    $_POST['metodo']
                    ?? ''
                ),

            'unidad' =>
                trim(
                    $_POST['unidad']
                    ?? ''
                ),

            'valor_referencia' =>
                trim(
                    $_POST['valor_referencia']
                    ?? ''
                ),

            'procedimientoId' =>
                (int)(
                    $_POST['procedimientoId']
                    ?? 0
                ),

            'estado' =>
                trim(
                    $_POST['estado']
                    ?? 'Activo'
                ),

            'tipo_parametroId' =>
                (
                    trim(
                        $_POST['tipo_parametroId']
                        ?? ''
                    ) === ''
                )
                    ? null
                    : (int)$_POST['tipo_parametroId'],

            'codigo_maquina' =>
                trim(
                    $_POST['codigo_maquina']
                    ?? ''
                ),

            'tipo_respuesta' =>
                $tipoRespuesta,

            'opciones' =>
                $opciones
        ];


        /*
         * =================================================
         * VALIDACIONES
         * =================================================
         */

        // El nombre del parámetro es opcional al crear el registro.


        if (
            $datos['metodo'] === ''
        ) {

            $_SESSION['error'] =
                'El método es obligatorio.';

            header(
                'Location: index.php?controller=parametro&action=index'
            );

            exit;
        }


        if (
            $datos['procedimientoId'] <= 0
        ) {

            $_SESSION['error'] =
                'Debe seleccionar un procedimiento.';

            header(
                'Location: index.php?controller=parametro&action=index'
            );

            exit;
        }


        /*
         * =================================================
         * VALIDAR OPCIONES
         * =================================================
         */

        if (
            $datos['tipo_respuesta']
            === 'opciones'
        ) {

            $opcionesValidas = [];


            foreach (
                $datos['opciones']
                as $opcion
            ) {

                $opcion =
                    trim(
                        (string)$opcion
                    );


                if (
                    $opcion !== ''
                ) {

                    $opcionesValidas[] =
                        $opcion;
                }
            }


            if (
                empty($opcionesValidas)
            ) {

                $_SESSION['error'] =
                    'Debe registrar al menos una opción de respuesta.';

                header(
                    'Location: index.php?controller=parametro&action=index'
                );

                exit;
            }


            $datos['opciones'] =
                $opcionesValidas;
        }


        /*
         * =================================================
         * GUARDAR
         * =================================================
         */

        $resultado =
            $this->model->crear(
                $datos
            );


        /*
         * =================================================
         * RESPUESTA
         * =================================================
         */

        if ($resultado) {

            $_SESSION['success'] =
                'Parámetro creado correctamente.';

        } else {

            $_SESSION['error'] =
                'No fue posible crear el parámetro.';
        }


        /*
         * =================================================
         * REGRESAR
         * =================================================
         */

        $cupsId =
            (int)(
                $_POST['cupsId']
                ?? 0
            );


        if (
            $cupsId > 0
        ) {

            $_SESSION['abrirParametrosCupsId'] =
                $cupsId;


            header(
                'Location: index.php?controller=Cups&action=index'
            );

        } else {

            header(
                'Location: index.php?controller=parametro&action=index'
            );
        }

        exit;
    }


    /*
     * =====================================================
     * FORMULARIO EDITAR
     * =====================================================
     */

    public function editar()
    {

        $id = (int)(
            $_GET['id']
            ?? 0
        );


        if (
            $id <= 0
        ) {

            $_SESSION['error'] =
                'Parámetro no válido.';

            header(
                'Location: index.php?controller=parametro&action=index'
            );

            exit;
        }


        $parametro =
            $this->model->obtenerPorId(
                $id
            );


        if (
            !$parametro
        ) {

            $_SESSION['error'] =
                'El parámetro solicitado no existe.';

            header(
                'Location: index.php?controller=parametro&action=index'
            );

            exit;
        }


        $procedimientos =
            $this->model->listarProcedimientos();


        $tiposParametro =
            $this->model->listarTiposParametro();


        /*
         * Respuestas existentes.
         *
         * Esto queda disponible para cualquier formulario
         * de edición que posteriormente las muestre.
         */

        $respuestas =
            $this->model->obtenerRespuestas(
                $id
            );


        $titulo =
            'Editar parámetro';


        require_once __DIR__
            . '/../views/parametros/editar.php';
    }


    /*
     * =====================================================
     * ACTUALIZAR PARAMETRO
     * =====================================================
     */

    public function actualizar()
    {

        if (
            $_SERVER['REQUEST_METHOD']
            !== 'POST'
        ) {

            header(
                'Location: index.php?controller=parametro&action=index'
            );

            exit;
        }


        $id = (int)(
            $_POST['id_parametro']
            ?? 0
        );


        if (
            $id <= 0
        ) {

            $_SESSION['error'] =
                'Parámetro no válido.';

            header(
                'Location: index.php?controller=parametro&action=index'
            );

            exit;
        }


        /*
         * =================================================
         * TIPO DE RESPUESTA
         * =================================================
         */

        $tipoRespuesta =
            trim(
                $_POST['tipo_respuesta']
                ?? 'texto'
            );


        if (
            !in_array(
                $tipoRespuesta,
                [
                    'texto',
                    'opciones'
                ],
                true
            )
        ) {

            $tipoRespuesta =
                'texto';
        }


        /*
         * =================================================
         * OPCIONES
         * =================================================
         */

        $opciones =
            isset($_POST['opciones']) &&
            is_array($_POST['opciones'])
                ? $_POST['opciones']
                : [];


        /*
         * =================================================
         * NORMALIZAR OPCIONES
         * =================================================
         */

        $opcionesValidas = [];


        foreach (
            $opciones
            as $opcion
        ) {

            $opcion =
                trim(
                    (string)$opcion
                );


            if (
                $opcion === ''
            ) {

                continue;
            }


            $opcionesValidas[] =
                $opcion;
        }


        /*
         * =================================================
         * VALIDAR OPCIONES
         * =================================================
         */

        if (
            $tipoRespuesta === 'opciones' &&
            empty($opcionesValidas)
        ) {

            $_SESSION['error'] =
                'Debe registrar al menos una opción de respuesta.';

            header(
                'Location: index.php?controller=parametro&action=editar&id='
                . $id
            );

            exit;
        }


        $datos = [

            'nombre' =>
                trim(
                    $_POST['nombre']
                    ?? ''
                ),

            'metodo' =>
                trim(
                    $_POST['metodo']
                    ?? ''
                ),

            'unidad' =>
                trim(
                    $_POST['unidad']
                    ?? ''
                ),

            'valor_referencia' =>
                trim(
                    $_POST['valor_referencia']
                    ?? ''
                ),

            'procedimientoId' =>
                (int)(
                    $_POST['procedimientoId']
                    ?? 0
                ),

            'estado' =>
                trim(
                    $_POST['estado']
                    ?? 'Activo'
                ),

            'tipo_parametroId' =>
                (
                    trim(
                        $_POST['tipo_parametroId']
                        ?? ''
                    ) === ''
                )
                    ? null
                    : (int)$_POST['tipo_parametroId'],

            'codigo_maquina' =>
                trim(
                    $_POST['codigo_maquina']
                    ?? ''
                ),

            /*
             * NUEVO
             */

            'tipo_respuesta' =>
                $tipoRespuesta,

            'opciones' =>
                $opcionesValidas
        ];


        /*
         * =================================================
         * VALIDACIONES
         * =================================================
         */

        if (
            $datos['nombre'] === ''
        ) {

            $_SESSION['error'] =
                'El nombre del parámetro es obligatorio.';

            header(
                'Location: index.php?controller=parametro&action=editar&id='
                . $id
            );

            exit;
        }


        if (
            $datos['metodo'] === ''
        ) {

            $_SESSION['error'] =
                'El método es obligatorio.';

            header(
                'Location: index.php?controller=parametro&action=editar&id='
                . $id
            );

            exit;
        }


        if (
            $datos['procedimientoId'] <= 0
        ) {

            $_SESSION['error'] =
                'Debe seleccionar un procedimiento.';

            header(
                'Location: index.php?controller=parametro&action=editar&id='
                . $id
            );

            exit;
        }


        /*
         * =================================================
         * ACTUALIZAR
         * =================================================
         */

        $resultado =
            $this->model->actualizar(
                $id,
                $datos
            );


        /*
         * =================================================
         * RESPUESTA
         * =================================================
         */

        if ($resultado) {

            $_SESSION['success'] =
                'Parámetro actualizado correctamente.';

        } else {

            $_SESSION['error'] =
                'No fue posible actualizar el parámetro.';
        }


        /*
         * =================================================
         * REGRESAR
         * =================================================
         *
         * Si viene desde CUPS, conservar el CUPS.
         * =================================================
         */

        $cupsId =
            (int)(
                $_POST['cupsId']
                ?? 0
            );


        if (
            $cupsId > 0
        ) {

            $_SESSION['abrirParametrosCupsId'] =
                $cupsId;


            header(
                'Location: index.php?controller=Cups&action=index'
            );

        } else {

            header(
                'Location: index.php?controller=parametro&action=index'
            );
        }

        exit;
    }


    /*
     * =====================================================
     * CAMBIAR ESTADO
     * =====================================================
     */

    public function cambiarEstado()
    {

        $id = (int)(
            $_GET['id']
            ?? 0
        );


        if (
            $id <= 0
        ) {

            $_SESSION['error'] =
                'Parámetro no válido.';

            header(
                'Location: index.php?controller=parametro&action=index'
            );

            exit;
        }


        $parametro =
            $this->model->obtenerPorId(
                $id
            );


        if (
            !$parametro
        ) {

            $_SESSION['error'] =
                'El parámetro no existe.';

            header(
                'Location: index.php?controller=parametro&action=index'
            );

            exit;
        }


        $resultado =
            $this->model->cambiarEstado(
                $id
            );


        if ($resultado) {

            $_SESSION['success'] =
                'Estado del parámetro actualizado correctamente.';

        } else {

            $_SESSION['error'] =
                'No fue posible cambiar el estado del parámetro.';
        }


        /*
         * Si el cambio se solicitó desde el modal de CUPS,
         * regresar a esa vista y volver a abrir el mismo modal.
         */
        $cupsId = (int)($_GET['cupsId'] ?? 0);

        if ($cupsId > 0) {
            $_SESSION['abrirParametrosCupsId'] = $cupsId;

            header(
                'Location: index.php?controller=Cups&action=index'
            );

        } else {
            header(
                'Location: index.php?controller=parametro&action=index'
            );
        }

        exit;
    }
}
?>