<?php

require_once __DIR__ . '/../models/ProcedimientoModel.php';

class ProcedimientoController
{
    private $procedimientoModel;

    public function __construct()
    {
        $this->procedimientoModel =
            new ProcedimientoModel();

        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $servicios =
            $this->procedimientoModel
                ->listarServicios();

        $idServicio =
            isset($_GET['servicioId'])
                ? (int)$_GET['servicioId']
                : 0;

        if (
            $idServicio <= 0 &&
            !empty($servicios)
        ) {
            $idServicio =
                (int)$servicios[0]['id_servicio'];
        }

        $servicioSeleccionado = null;

        if ($idServicio > 0) {
            $servicioSeleccionado =
                $this->procedimientoModel
                    ->obtenerServicio($idServicio);

            if (!$servicioSeleccionado) {
                $idServicio = 0;
            }
        }

        /**
         * ========================================================
         * BUSCADOR
         * ========================================================
         *
         * La vista actualmente utiliza "buscar".
         *
         * Se aceptan ambos nombres:
         *
         * buscar
         * busqueda
         *
         * Esto evita problemas con formularios o enlaces
         * anteriores que todavía utilicen "busqueda".
         */

        if (isset($_GET['buscar'])) {

            $busqueda =
                trim($_GET['buscar']);

        } else {

            $busqueda =
                trim($_GET['busqueda'] ?? '');
        }

        /**
         * ========================================================
         * PAGINACIÓN
         * ========================================================
         */

        $pagina =
            max(
                1,
                (int)($_GET['pagina'] ?? 1)
            );

        $porPagina =
            (int)($_GET['porPagina'] ?? 10);

        $opcionesPorPagina = [
            10,
            20,
            50,
            100
        ];

        if (
            !in_array(
                $porPagina,
                $opcionesPorPagina,
                true
            )
        ) {
            $porPagina = 10;
        }

        $total = 0;
        $procedimientos = [];

        /**
         * ========================================================
         * PROCEDIMIENTOS
         * ========================================================
         */

        if ($idServicio > 0) {

            /**
             * ----------------------------------------------------
             * TOTAL
             * ----------------------------------------------------
             */

            $total =
                $this->procedimientoModel
                    ->contarProcedimientos(
                        $idServicio,
                        $busqueda
                    );

            /**
             * ----------------------------------------------------
             * TOTAL DE PÁGINAS
             * ----------------------------------------------------
             */

            $totalPaginas =
                max(
                    1,
                    (int)ceil(
                        $total / $porPagina
                    )
                );

            /**
             * ----------------------------------------------------
             * VALIDAR PÁGINA ACTUAL
             * ----------------------------------------------------
             */

            if ($pagina > $totalPaginas) {
                $pagina = $totalPaginas;
            }

            /**
             * ----------------------------------------------------
             * OFFSET
             * ----------------------------------------------------
             */

            $offset =
                ($pagina - 1) * $porPagina;

            /**
             * ----------------------------------------------------
             * LISTADO
             * ----------------------------------------------------
             */

            $procedimientos =
                $this->procedimientoModel
                    ->listarProcedimientos(
                        $idServicio,
                        $busqueda,
                        $porPagina,
                        $offset
                    );

        } else {

            $totalPaginas = 1;
        }

        /**
         * ========================================================
         * DATOS PARA LOS FORMULARIOS
         * ========================================================
         */

        $cups =
            $this->procedimientoModel
                ->listarCups();

        $finalidades =
            $this->procedimientoModel
                ->listarFinalidades();

        $areas =
            $this->procedimientoModel
                ->listarAreas();

        /**
         * ========================================================
         * MENSAJES
         * ========================================================
         */

        $error =
            $_SESSION['procedimiento_error']
            ?? '';

        $exito =
            $_SESSION['procedimiento_exito']
            ?? '';

        unset(
            $_SESSION['procedimiento_error']
        );

        unset(
            $_SESSION['procedimiento_exito']
        );

        /**
         * ========================================================
         * VISTA
         * ========================================================
         */

        require __DIR__
            . '/../views/procedimientos/index.php';
    }

    /*
    |--------------------------------------------------------------------------
    | GUARDAR
    |--------------------------------------------------------------------------
    */

    public function guardar()
    {
        $servicioId =
            (int)($_POST['servicioId'] ?? 0);

        $cupsId =
            (int)($_POST['cupsId'] ?? 0);

        $finalidadId =
            (int)($_POST['finalidadId'] ?? 0);

        $areaId =
            (int)($_POST['areaId'] ?? 0);

        $tecnica =
            trim($_POST['tecnica'] ?? '');

        $resultadoLaboratorio =
            trim(
                $_POST['resultado_laboratorio']
                ?? ''
            );

        $precio =
            trim($_POST['precio'] ?? '');

        $estado =
            trim(
                $_POST['estado']
                ?? 'Activo'
            );

        if ($servicioId <= 0) {
            return $this->error(
                'Debe seleccionar un servicio.'
            );
        }

        if ($cupsId <= 0) {
            return $this->error(
                'Debe seleccionar un CUPS.',
                $servicioId
            );
        }

        if ($finalidadId <= 0) {
            return $this->error(
                'Debe seleccionar una finalidad.',
                $servicioId
            );
        }

        if ($resultadoLaboratorio === '') {
            return $this->error(
                'Debe seleccionar el resultado del laboratorio.',
                $servicioId
            );
        }

        if (
            !in_array(
                $resultadoLaboratorio,
                [
                    'Automatico',
                    'Manual'
                ],
                true
            )
        ) {
            return $this->error(
                'El resultado del laboratorio seleccionado no es válido.',
                $servicioId
            );
        }

        if (
            !in_array(
                $estado,
                [
                    'Activo',
                    'Inactivo'
                ],
                true
            )
        ) {
            $estado = 'Activo';
        }

        if ($precio === '') {
            $precio = 0;
        }

        if (!is_numeric($precio)) {
            return $this->error(
                'El precio debe ser un valor numérico.',
                $servicioId
            );
        }

        if ((float)$precio < 0) {
            return $this->error(
                'El precio no puede ser negativo.',
                $servicioId
            );
        }

        $servicio =
            $this->procedimientoModel
                ->obtenerServicio($servicioId);

        if (!$servicio) {
            return $this->error(
                'El servicio seleccionado no existe.'
            );
        }

        $duplicado =
            $this->procedimientoModel
                ->existeProcedimiento(
                    $servicioId,
                    $cupsId
                );

        if ($duplicado) {
            return $this->error(
                'El CUPS seleccionado ya está registrado como procedimiento para este servicio.',
                $servicioId
            );
        }

        $datos = [
            'estado' =>
                $estado,

            'resultado_laboratorio' =>
                $resultadoLaboratorio,

            'tecnica' =>
                $tecnica,

            'servicioId' =>
                $servicioId,

            'finalidadId' =>
                $finalidadId,

            'cupsId' =>
                $cupsId,

            'areaId' =>
                $areaId,

            'precio' =>
                (float)$precio
        ];

        try {

            $guardado =
                $this->procedimientoModel
                    ->crear($datos);

            if (!$guardado) {
                return $this->error(
                    'No fue posible registrar el procedimiento.',
                    $servicioId
                );
            }

            $_SESSION[
                'procedimiento_exito'
            ] =
                'Procedimiento registrado correctamente.';

            $this->redirigir($servicioId);

        } catch (PDOException $e) {

            $_SESSION[
                'procedimiento_error'
            ] =
                'No fue posible registrar el procedimiento.';

            $this->redirigir($servicioId);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ACTUALIZAR
    |--------------------------------------------------------------------------
    */

    public function actualizar()
    {
        $id =
            (int)($_POST['id_procedimiento'] ?? 0);

        $servicioId =
            (int)($_POST['servicioId'] ?? 0);

        $cupsId =
            (int)($_POST['cupsId'] ?? 0);

        $finalidadId =
            (int)($_POST['finalidadId'] ?? 0);

        $areaId =
            (int)($_POST['areaId'] ?? 0);

        $tecnica =
            trim($_POST['tecnica'] ?? '');

        $resultadoLaboratorio =
            trim(
                $_POST['resultado_laboratorio']
                ?? ''
            );

        $precio =
            trim($_POST['precio'] ?? '');

        $estado =
            trim(
                $_POST['estado']
                ?? 'Activo'
            );

        if ($id <= 0) {
            return $this->error(
                'Procedimiento no válido.'
            );
        }

        if ($servicioId <= 0) {
            return $this->error(
                'Debe seleccionar un servicio.'
            );
        }

        if ($cupsId <= 0) {
            return $this->error(
                'Debe seleccionar un CUPS.',
                $servicioId
            );
        }

        if ($finalidadId <= 0) {
            return $this->error(
                'Debe seleccionar una finalidad.',
                $servicioId
            );
        }

        if ($resultadoLaboratorio === '') {
            return $this->error(
                'Debe seleccionar el resultado del laboratorio.',
                $servicioId
            );
        }

        if (
            !in_array(
                $resultadoLaboratorio,
                [
                    'Automatico',
                    'Manual'
                ],
                true
            )
        ) {
            return $this->error(
                'El resultado del laboratorio no es válido.',
                $servicioId
            );
        }

        if (
            !in_array(
                $estado,
                [
                    'Activo',
                    'Inactivo'
                ],
                true
            )
        ) {
            $estado = 'Activo';
        }

        if ($precio === '') {
            $precio = 0;
        }

        if (!is_numeric($precio)) {
            return $this->error(
                'El precio debe ser un valor numérico.',
                $servicioId
            );
        }

        if ((float)$precio < 0) {
            return $this->error(
                'El precio no puede ser negativo.',
                $servicioId
            );
        }

        $procedimiento =
            $this->procedimientoModel
                ->obtenerPorId($id);

        if (!$procedimiento) {
            return $this->error(
                'El procedimiento no existe.'
            );
        }

        $duplicado =
            $this->procedimientoModel
                ->existeProcedimiento(
                    $servicioId,
                    $cupsId,
                    $id
                );

        if ($duplicado) {
            return $this->error(
                'El CUPS seleccionado ya está registrado para este servicio.',
                $servicioId
            );
        }

        $datos = [
            'estado' =>
                $estado,

            'resultado_laboratorio' =>
                $resultadoLaboratorio,

            'tecnica' =>
                $tecnica,

            'servicioId' =>
                $servicioId,

            'finalidadId' =>
                $finalidadId,

            'cupsId' =>
                $cupsId,

            'areaId' =>
                $areaId,

            'precio' =>
                (float)$precio
        ];

        try {

            $actualizado =
                $this->procedimientoModel
                    ->actualizar(
                        $id,
                        $datos
                    );

            if (!$actualizado) {
                return $this->error(
                    'No fue posible actualizar el procedimiento.',
                    $servicioId
                );
            }

            $_SESSION[
                'procedimiento_exito'
            ] =
                'Procedimiento actualizado correctamente.';

            $this->redirigir($servicioId);

        } catch (PDOException $e) {

            $_SESSION[
                'procedimiento_error'
            ] =
                'No fue posible actualizar el procedimiento.';

            $this->redirigir($servicioId);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | CAMBIAR ESTADO
    |--------------------------------------------------------------------------
    */

    public function cambiarEstado()
    {
        $id =
            (int)($_POST['id_procedimiento'] ?? 0);

        $estado =
            trim($_POST['estado'] ?? '');

        $servicioId =
            (int)($_POST['servicioId'] ?? 0);

        if ($id <= 0) {
            return $this->error(
                'Procedimiento no válido.',
                $servicioId
            );
        }

        if (
            !in_array(
                $estado,
                [
                    'Activo',
                    'Inactivo'
                ],
                true
            )
        ) {
            return $this->error(
                'Estado no válido.',
                $servicioId
            );
        }

        try {

            $actualizado =
                $this->procedimientoModel
                    ->cambiarEstado(
                        $id,
                        $estado
                    );

            if (!$actualizado) {
                return $this->error(
                    'No fue posible cambiar el estado.',
                    $servicioId
                );
            }

            $_SESSION[
                'procedimiento_exito'
            ] =
                $estado === 'Activo'
                    ? 'Procedimiento activado correctamente.'
                    : 'Procedimiento desactivado correctamente.';

            $this->redirigir($servicioId);

        } catch (PDOException $e) {

            return $this->error(
                'No fue posible cambiar el estado.',
                $servicioId
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ERROR
    |--------------------------------------------------------------------------
    */

    private function error(
        $mensaje,
        $servicioId = 0
    ) {
        $_SESSION[
            'procedimiento_error'
        ] = $mensaje;

        $this->redirigir($servicioId);
    }

    /*
    |--------------------------------------------------------------------------
    | REDIRECCIONAR
    |--------------------------------------------------------------------------
    */

    private function redirigir($servicioId = 0)
    {
        $url =
            'index.php?controller=Procedimiento&action=index';

        if ((int)$servicioId > 0) {
            $url .=
                '&servicioId='
                . (int)$servicioId;
        }

        header(
            'Location: ' . $url
        );

        exit;
    }
}