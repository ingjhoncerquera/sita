<?php

/*
 * =========================================================
 * VISTA: RESULTADOS LISTOS
 * =========================================================
 */

$examenes =
    $examenes
    ?? [];

$buscar =
    $buscar
    ?? '';

$resultadosPorExamen =
    $resultadosPorExamen
    ?? [];


/*
 * =========================================================
 * MENSAJES
 * =========================================================
 */

$mensajeSuccess =
    $_SESSION['success']
    ?? '';

$mensajeError =
    $_SESSION['error']
    ?? '';


unset(
    $_SESSION['success'],
    $_SESSION['error']
);


/*
 * =========================================================
 * AGRUPAR EXÁMENES POR PACIENTE
 * =========================================================
 */

$pacientesAgrupados = [];


foreach ($examenes as $examen) {

    $idPaciente =
        (string)(
            $examen['id_paciente']
            ?? $examen['pacienteId']
            ?? $examen['identificacion']
            ?? '0'
        );


    if (!isset($pacientesAgrupados[$idPaciente])) {

        $pacientesAgrupados[$idPaciente] = [

            'paciente' => $examen,

            'examenes' => []

        ];
    }


    $pacientesAgrupados[$idPaciente]['examenes'][] =
        $examen;
}


/*
 * =========================================================
 * PAGINACIÓN
 * =========================================================
 */

$porPagina = 10;

$totalPacientes =
    count($pacientesAgrupados);

$paginaActual =
    isset($_GET['pagina'])
        ? max(
            1,
            (int)$_GET['pagina']
        )
        : 1;

$totalPaginas =
    max(
        1,
        (int)ceil(
            $totalPacientes / $porPagina
        )
    );


if ($paginaActual > $totalPaginas) {

    $paginaActual =
        $totalPaginas;
}


$inicio =
    ($paginaActual - 1)
    * $porPagina;


$pacientesPagina =
    array_slice(
        $pacientesAgrupados,
        $inicio,
        $porPagina,
        true
    );


$desde =
    $totalPacientes > 0
        ? $inicio + 1
        : 0;


$hasta =
    min(
        $inicio + $porPagina,
        $totalPacientes
    );


/*
 * =========================================================
 * URL PAGINACIÓN
 * =========================================================
 */

$urlPagina = function ($pagina) use ($buscar) {

    $parametros = [
        'controller' => 'resultadoListo',
        'action'     => 'index',
        'pagina'     => $pagina
    ];


    if (trim((string)$buscar) !== '') {

        $parametros['buscar'] =
            $buscar;
    }


    return 'index.php?' .
        http_build_query($parametros);
};


/*
 * =========================================================
 * LAYOUT
 * =========================================================
 */

require_once __DIR__ .
    '/../layout/header.php';

require_once __DIR__ .
    '/../layout/navbar.php';

?>

<style>

/*
 * =========================================================
 * ACCIONES DE AUTORIZACIÓN
 * =========================================================
 */

.acciones-autorizacion {

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    flex-wrap: wrap;

}


/*
 * =========================================================
 * SELECTOR TIPO SELECT
 * =========================================================
 */

.selector-autorizacion-wrapper {

    position: relative;

    min-width: 270px;

    max-width: 380px;

}


.selector-autorizacion-boton {

    width: 100%;

    min-width: 270px;

    max-width: 380px;

    border-radius: 7px;

    font-size: 0.84rem;

    text-align: left;

    position: relative;

    padding-right: 2.5rem;

}


.selector-autorizacion-boton::after {

    position: absolute;

    right: 0.9rem;

    top: 50%;

    transform:
        translateY(-50%);

}


.selector-autorizacion-boton:focus {

    border-color: #86b7fe;

    box-shadow:
        0 0 0 0.2rem
        rgba(13, 110, 253, 0.15);

}


/*
 * =========================================================
 * MENÚ DE AUTORIZACIONES
 * =========================================================
 */

.selector-autorizacion-menu {

    width: 100%;

    min-width: 270px;

    max-width: 380px;

    max-height: 360px;

    overflow: hidden;

    padding: 0;

    border-radius: 8px;

    border: 1px solid #dee2e6;

    box-shadow:
        0 8px 25px
        rgba(0, 0, 0, 0.12);

    z-index: 1080;

}


/*
 * =========================================================
 * MENÚ FLOTANTE
 *
 * Evita que .table-responsive recorte
 * el selector de autorizaciones.
 * =========================================================
 */

.selector-autorizacion-menu.selector-menu-flotante {

    position: fixed !important;

    margin: 0 !important;

    transform: none !important;

    z-index: 1090;

}


.selector-autorizacion-menu.selector-menu-arriba {

    transform:
        translateY(-100%) !important;

}


.selector-autorizacion-menu.selector-menu-abajo {

    transform: none !important;

}


/*
 * =========================================================
 * BUSCADOR INTERNO
 * =========================================================
 */

.selector-autorizacion-busqueda {

    padding: 10px;

    background: #ffffff;

    border-bottom:
        1px solid #dee2e6;

    position: sticky;

    top: 0;

    z-index: 2;

}


.selector-autorizacion-busqueda .input-group-text {

    background: #ffffff;

    border-right: 0;

    color: #6c757d;

}


.selector-autorizacion-busqueda input {

    border-left: 0;

    font-size: 0.84rem;

}


.selector-autorizacion-busqueda input:focus {

    box-shadow: none;

    border-color: #ced4da;

}


/*
 * =========================================================
 * LISTA AUTORIZACIONES
 * =========================================================
 */

.lista-autorizaciones {

    max-height: 285px;

    overflow-y: auto;

    padding: 5px;

}


.opcion-autorizacion {

    width: 100%;

    border: 0;

    background: transparent;

    text-align: left;

    padding: 8px 10px;

    border-radius: 6px;

    font-size: 0.84rem;

    color: #212529;

    cursor: pointer;

    display: block;

}


.opcion-autorizacion:hover {

    background: #f0f6ff;

}


.opcion-autorizacion.activa {

    background: #0d6efd;

    color: #ffffff;

}


.opcion-autorizacion i {

    margin-right: 6px;

}


.sin-autorizaciones-encontradas {

    padding: 12px;

    text-align: center;

    color: #6c757d;

    font-size: 0.8rem;

}


/*
 * =========================================================
 * BOTONES IMPRIMIR / PDF
 * =========================================================
 */

.btn-accion-autorizacion {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    min-width: 100px;

    border-radius: 7px;

    font-weight: 500;

    transition:
        all 0.2s ease;

}


.btn-accion-autorizacion:hover {

    transform:
        translateY(-1px);

}


.btn-accion-autorizacion i {

    font-size: 0.95rem;

}


/*
 * =========================================================
 * CONTENEDOR DE ACCIONES DEL PACIENTE
 * =========================================================
 */

.contenedor-acciones-paciente {

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    flex-wrap: wrap;

}


/*
 * =========================================================
 * MENSAJE AUTORIZACIONES
 * =========================================================
 */

.texto-seleccionar-autorizacion {

    font-size: 0.75rem;

    color: #6c757d;

    width: 100%;

    margin-bottom: 2px;

}


/*
 * =========================================================
 * BOTONES EXAMEN
 * =========================================================
 */

.accion-examen {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 5px;

}


.accion-examen .btn {

    width: 36px;

    height: 34px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    border-radius: 7px;

}


.accion-examen .btn i {

    font-size: 1rem;

}


/*
 * =========================================================
 * INDICADOR AUTORIZACIÓN
 * =========================================================
 */

.autorizacion-badge {

    font-size: 0.78rem;

    padding:
        5px 8px;

    border-radius: 6px;

}


/*
 * =========================================================
 * ACCIONES DETALLE
 * =========================================================
 */

.autorizaciones-detalle {

    display: flex;

    align-items: center;

    justify-content: flex-end;

    gap: 8px;

    flex-wrap: wrap;

}


/*
 * =========================================================
 * MODAL ACTUALIZAR RESULTADO
 * =========================================================
 */

.modal-actualizar-resultado
.modal-content {

    border: none;

    border-radius: 16px;

    overflow: hidden;

    box-shadow:
        0 20px 50px
        rgba(0, 0, 0, 0.18);

}


.modal-actualizar-resultado
.modal-header {

    background:
        linear-gradient(
            135deg,
            #0d6efd,
            #0b5ed7
        );

    color: #ffffff;

    border-bottom: none;

}


.modal-actualizar-resultado
.modal-body {

    max-height:
        calc(100vh - 220px);

    overflow-y: auto;

}


.resultado-actual {

    background: #f8f9fa;

    border-radius: 8px;

    padding: 10px 12px;

}


.resultado-actual small {

    display: block;

    color: #6c757d;

}


.resultado-actual strong {

    font-size: 1rem;

}


@media (max-width: 768px) {

    .selector-autorizacion-wrapper {

        min-width: 100%;

        max-width: 100%;

    }


    .selector-autorizacion-boton {

        min-width: 100%;

        max-width: 100%;

    }


    .selector-autorizacion-menu {

        min-width: 100%;

        max-width: calc(100vw - 30px);

    }


    .btn-accion-autorizacion {

        flex: 1;

    }


    .contenedor-acciones-paciente {

        width: 100%;

    }

}

</style>


<div class="container-fluid py-4">


<!-- =====================================================
     ENCABEZADO
     ===================================================== -->

<div
    class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4"
>


    <div>

        <h2 class="fw-bold mb-1">

            <i class="bi bi-file-earmark-check text-primary"></i>

            Resultados listos

        </h2>


        <p class="text-muted mb-0">

            Consulta e impresión de resultados de laboratorio
            finalizados.

        </p>

    </div>


</div>


<!-- =====================================================
     MENSAJES
     ===================================================== -->

<?php if ($mensajeSuccess !== ''): ?>

    <div
        class="alert alert-success alert-dismissible fade show"
        role="alert"
    >

        <i class="bi bi-check-circle me-1"></i>

        <?= e($mensajeSuccess) ?>

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
            aria-label="Cerrar"
        ></button>

    </div>

<?php endif; ?>


<?php if ($mensajeError !== ''): ?>

    <div
        class="alert alert-danger alert-dismissible fade show"
        role="alert"
    >

        <i class="bi bi-exclamation-triangle me-1"></i>

        <?= e($mensajeError) ?>

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
            aria-label="Cerrar"
        ></button>

    </div>

<?php endif; ?>


<!-- =====================================================
     TARJETA PRINCIPAL
     ===================================================== -->

<div class="card border-0 shadow-sm">


    <!-- =================================================
         CABECERA
         ================================================= -->

    <div class="card-header bg-white border-0 pt-4 px-4">


        <div
            class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3"
        >


            <div>

                <h5 class="fw-semibold mb-1">

                    Listado de resultados

                </h5>


                <small class="text-muted">

                    Mostrando

                    <strong>

                        <?= e($desde) ?>

                    </strong>

                    a

                    <strong>

                        <?= e($hasta) ?>

                    </strong>

                    de

                    <strong>

                        <?= e($totalPacientes) ?>

                    </strong>

                    pacientes

                </small>

            </div>


            <!-- =============================================
                 BUSCADOR
                 ============================================= -->

            <form
                method="GET"
                action="index.php"
                class="d-flex gap-2"
            >


                <input
                    type="hidden"
                    name="controller"
                    value="resultadoListo"
                >


                <input
                    type="hidden"
                    name="action"
                    value="index"
                >


                <input
                    type="search"
                    name="buscar"
                    class="form-control"
                    placeholder="Buscar paciente, documento, autorización..."
                    value="<?= e($buscar) ?>"
                >


                <button
                    type="submit"
                    class="btn btn-primary"
                >

                    <i class="bi bi-search"></i>

                    Buscar

                </button>


                <?php if (
                    trim((string)$buscar) !== ''
                ): ?>


                    <a
                        href="index.php?controller=resultadoListo&action=index"
                        class="btn btn-outline-secondary"
                        title="Limpiar búsqueda"
                    >

                        <i class="bi bi-x-lg"></i>

                    </a>


                <?php endif; ?>


            </form>


        </div>


    </div>


    <!-- =================================================
         CUERPO
         ================================================= -->

    <div class="card-body px-4">


        <?php if (empty($pacientesPagina)): ?>


            <!-- =============================================
                 SIN RESULTADOS
                 ============================================= -->

            <div class="text-center py-5">


                <div class="mb-3">

                    <i
                        class="bi bi-file-earmark-x text-muted"
                        style="font-size: 3rem;"
                    ></i>

                </div>


                <h5 class="text-muted">

                    No se encontraron resultados

                </h5>


                <p class="text-muted mb-0">

                    No existen resultados listos
                    que coincidan con la búsqueda.

                </p>


            </div>


        <?php else: ?>


            <!-- =============================================
                 TABLA
                 ============================================= -->

            <div class="table-responsive">


                <table class="table table-hover align-middle mb-0">


                    <thead class="table-light">


                        <tr>


                            <th style="width: 35px;"></th>


                            <th>

                                Paciente

                            </th>


                            <th>

                                Identificación

                            </th>


                            <th class="text-center">

                                Resultados

                            </th>


                            <th class="text-center">

                                Autorización / Acción

                            </th>


                        </tr>


                    </thead>


                    <tbody>


                        <?php foreach (
                            $pacientesPagina
                            as $indicePaciente =>
                            $grupoPaciente
                        ): ?>


                            <?php

                            $paciente =
                                $grupoPaciente['paciente']
                                ?? [];

                            $examenesPaciente =
                                $grupoPaciente['examenes']
                                ?? [];


                            $nombrePaciente =
                                trim(
                                    (string)(
                                        $paciente[
                                            'paciente_nombre'
                                        ]
                                        ??
                                        $paciente[
                                            'nombre_paciente'
                                        ]
                                        ??
                                        $paciente[
                                            'nombre'
                                        ]
                                        ??
                                        ''
                                    )
                                );


                            $identificacionPaciente =
                                trim(
                                    (string)(
                                        $paciente[
                                            'identificacion'
                                        ]
                                        ??
                                        $paciente[
                                            'documento'
                                        ]
                                        ??
                                        ''
                                    )
                                );


                            $tipoIdentificacionPaciente =
                                trim(
                                    (string)(
                                        $paciente[
                                            'tipo_identificacion'
                                        ]
                                        ??
                                        ''
                                    )
                                );


                            $collapseId =
                                'paciente_' .
                                preg_replace(
                                    '/[^a-zA-Z0-9_-]/',
                                    '_',
                                    (string)$indicePaciente
                                );


                            /*
                             * =================================================
                             * AUTORIZACIONES
                             * =================================================
                             */

                            $autorizacionesPaciente = [];


                            foreach (
                                $examenesPaciente
                                as $examenPaciente
                            ) {

                                $autorizacionPaciente =
                                    trim(
                                        (string)(
                                            $examenPaciente[
                                                'autorizacion'
                                            ]
                                            ?? ''
                                        )
                                    );


                                if (
                                    $autorizacionPaciente !== ''
                                    &&
                                    !in_array(
                                        $autorizacionPaciente,
                                        $autorizacionesPaciente,
                                        true
                                    )
                                ) {

                                    $autorizacionesPaciente[] =
                                        $autorizacionPaciente;
                                }
                            }


                            sort(
                                $autorizacionesPaciente,
                                SORT_NATURAL
                            );

                            ?>


                            <!-- =================================
                                 FILA PACIENTE
                                 ================================= -->

                            <tr>


                                <td>


                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary btn-toggle-paciente"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#<?= e($collapseId) ?>"
                                        aria-expanded="false"
                                        title="Ver resultados"
                                    >

                                        <i class="bi bi-chevron-down"></i>

                                    </button>


                                </td>


                                <td>


                                    <div class="fw-semibold">

                                        <?= e(
                                            $nombrePaciente !== ''
                                                ? $nombrePaciente
                                                : 'Paciente sin nombre'
                                        ) ?>

                                    </div>


                                </td>


                                <td>


                                    <?php if (
                                        $tipoIdentificacionPaciente !== ''
                                    ): ?>

                                        <span class="text-muted">

                                            <?= e(
                                                $tipoIdentificacionPaciente
                                            ) ?>

                                        </span>

                                    <?php endif; ?>


                                    <?= e(
                                        $identificacionPaciente !== ''
                                            ? $identificacionPaciente
                                            : 'No registrada'
                                    ) ?>


                                </td>


                                <td class="text-center">


                                    <span
                                        class="badge bg-primary-subtle text-primary"
                                    >

                                        <?= e(
                                            count($examenesPaciente)
                                        ) ?>

                                        <?= 
                                            count($examenesPaciente) === 1
                                                ? ' resultado'
                                                : ' resultados'
                                        ?>

                                    </span>


                                </td>


                                <td class="text-center">


                                    <?php if (
                                        !empty(
                                            $autorizacionesPaciente
                                        )
                                    ): ?>


                                        <div
                                            class="contenedor-acciones-paciente"
                                            data-paciente="<?= e($collapseId) ?>"
                                        >


                                            <?php if (
                                                count(
                                                    $autorizacionesPaciente
                                                ) > 1
                                            ): ?>

                                                <div
                                                    class="texto-seleccionar-autorizacion"
                                                >

                                                    <i class="bi bi-card-list"></i>

                                                    Seleccione una autorización para imprimir o descargar

                                                </div>

                                            <?php endif; ?>


                                            <!-- =================================
                                                 SELECTOR CON BUSCADOR INTERNO
                                                 ================================= -->

                                            <div
                                                class="dropdown selector-autorizacion-wrapper"
                                            >


                                                <button
                                                    type="button"
                                                    class="btn btn-outline-secondary selector-autorizacion-boton dropdown-toggle"
                                                    data-bs-toggle="dropdown"
                                                    data-bs-auto-close="outside"
                                                    data-bs-display="static"
                                                    aria-expanded="false"
                                                    data-autorizacion-boton
                                                >

                                                    <span data-autorizacion-texto>

                                                        Seleccionar autorización...

                                                    </span>

                                                </button>


                                                <div
                                                    class="dropdown-menu selector-autorizacion-menu"
                                                >


                                                    <div
                                                        class="selector-autorizacion-busqueda"
                                                    >

                                                        <div
                                                            class="input-group input-group-sm"
                                                        >

                                                            <span
                                                                class="input-group-text"
                                                            >

                                                                <i class="bi bi-search"></i>

                                                            </span>


                                                            <input
                                                                type="search"
                                                                class="form-control"
                                                                placeholder="Buscar autorización..."
                                                                data-autorizacion-busqueda
                                                                autocomplete="off"
                                                            >

                                                        </div>

                                                    </div>


                                                    <div
                                                        class="lista-autorizaciones"
                                                        data-lista-autorizaciones
                                                    >


                                                        <?php foreach (
                                                            $autorizacionesPaciente
                                                            as $autorizacion
                                                        ): ?>


                                                            <button
                                                                type="button"
                                                                class="opcion-autorizacion"
                                                                data-autorizacion="<?= e($autorizacion) ?>"
                                                                aria-selected="false"
                                                            >

                                                                <i class="bi bi-file-earmark-text"></i>

                                                                <?= e($autorizacion) ?>

                                                            </button>


                                                        <?php endforeach; ?>


                                                        <div
                                                            class="sin-autorizaciones-encontradas d-none"
                                                            data-sin-autorizaciones
                                                        >

                                                            <i class="bi bi-search me-1"></i>

                                                            No se encontró ninguna autorización.

                                                        </div>


                                                    </div>


                                                </div>


                                                <!--
                                                 * Este campo oculto conserva
                                                 * la autorización seleccionada.
                                                 -->

                                                <input
                                                    type="hidden"
                                                    value=""
                                                    data-autorizacion-select
                                                >


                                            </div>


                                            <!-- =================================
                                                 IMPRIMIR AUTORIZACIÓN
                                                 ================================= -->

                                            <a
                                                href="#"
                                                class="btn btn-sm btn-primary btn-accion-autorizacion disabled"
                                                data-accion="imprimir"
                                                data-base-url="index.php?controller=resultado&action=imprimir&autorizacion="
                                                target="_blank"
                                                title="Seleccione una autorización"
                                                aria-disabled="true"
                                            >

                                                <i class="bi bi-printer"></i>

                                                Imprimir

                                            </a>


                                            <!-- =================================
                                                 DESCARGAR PDF
                                                 ================================= -->

                                            <a
                                                href="#"
                                                class="btn btn-sm btn-danger btn-accion-autorizacion disabled"
                                                data-accion="pdf"
                                                data-base-url="index.php?controller=resultado&action=generarPdf&autorizacion="
                                                title="Seleccione una autorización"
                                                aria-disabled="true"
                                            >

                                                <i class="bi bi-file-earmark-pdf"></i>

                                                PDF

                                            </a>


                                        </div>


                                    <?php else: ?>


                                        <span class="text-muted small">

                                            Sin autorización

                                        </span>


                                    <?php endif; ?>


                                </td>


                            </tr>


                            <!-- =================================
                                 RESULTADOS DEL PACIENTE
                                 ================================= -->

                            <tr
                                class="collapse"
                                id="<?= e($collapseId) ?>"
                            >


                                <td
                                    colspan="5"
                                    class="p-0 border-0"
                                >


                                    <div
                                        class="p-3 bg-light border-top border-bottom"
                                    >


                                        <div class="table-responsive">


                                            <table
                                                class="table table-sm table-bordered align-middle mb-0 bg-white"
                                            >


                                                <thead
                                                    class="table-secondary"
                                                >


                                                    <tr>


                                                        <th>

                                                            Examen

                                                        </th>


                                                        <th>

                                                            Autorización

                                                        </th>


                                                        <th>

                                                            CUPS

                                                        </th>


                                                        <th>

                                                            Procedimiento

                                                        </th>


                                                        <th>

                                                            Fecha resultado

                                                        </th>


                                                        <th class="text-center">

                                                            Tipo

                                                        </th>


                                                        <th
                                                            class="text-center"
                                                            style="width: 155px;"
                                                        >

                                                            Acción

                                                        </th>


                                                    </tr>


                                                </thead>


                                                <tbody>


                                                    <?php foreach (
                                                        $examenesPaciente
                                                        as $examen
                                                    ): ?>


                                                        <?php

                                                        $idExamen =
                                                            (int)(
                                                                $examen[
                                                                    'id_examen'
                                                                ]
                                                                ??
                                                                $examen[
                                                                    'id'
                                                                ]
                                                                ??
                                                                0
                                                            );


                                                        $autorizacion =
                                                            trim(
                                                                (string)(
                                                                    $examen[
                                                                        'autorizacion'
                                                                    ]
                                                                    ?? ''
                                                                )
                                                            );


                                                        $codigoCups =
                                                            trim(
                                                                (string)(
                                                                    $examen[
                                                                        'codigo_cups'
                                                                    ]
                                                                    ??
                                                                    $examen[
                                                                        'cups_codigo'
                                                                    ]
                                                                    ??
                                                                    ''
                                                                )
                                                            );


                                                        $nombreCups =
                                                            trim(
                                                                (string)(
                                                                    $examen[
                                                                        'nombre_cups'
                                                                    ]
                                                                    ??
                                                                    $examen[
                                                                        'cups_nombre'
                                                                    ]
                                                                    ??
                                                                    ''
                                                                )
                                                            );


                                                        $procedimiento =
                                                            trim(
                                                                (string)(
                                                                    $examen[
                                                                        'procedimiento_nombre'
                                                                    ]
                                                                    ??
                                                                    $examen[
                                                                        'nombre_procedimiento'
                                                                    ]
                                                                    ??
                                                                    ''
                                                                )
                                                            );


                                                        if (
                                                            $procedimiento === ''
                                                        ) {

                                                            $procedimiento =
                                                                $nombreCups;
                                                        }


                                                        $fechaResultado =
                                                            trim(
                                                                (string)(
                                                                    $examen[
                                                                        'fecha_resultado'
                                                                    ]
                                                                    ??
                                                                    $examen[
                                                                        'fecha_muestra'
                                                                    ]
                                                                    ??
                                                                    ''
                                                                )
                                                            );


                                                        $tipoResultado =
                                                            trim(
                                                                (string)(
                                                                    $examen[
                                                                        'tipo_resultado'
                                                                    ]
                                                                    ??
                                                                    $examen[
                                                                        'tipo'
                                                                    ]
                                                                    ??
                                                                    ''
                                                                )
                                                            );


                                                        $resultadoPdf =
                                                            trim(
                                                                (string)(
                                                                    $examen[
                                                                        'resultado_pdf'
                                                                    ]
                                                                    ?? ''
                                                                )
                                                            );


                                                        $resultadosExamen =
                                                            $resultadosPorExamen[
                                                                $idExamen
                                                            ]
                                                            ?? [];

                                                        ?>


                                                        <tr
                                                            data-examen-autorizacion="<?= e($autorizacion) ?>"
                                                            data-examen-id="<?= e((string)$idExamen) ?>"
                                                        >


                                                            <td>

                                                                <strong>

                                                                    #<?= e(
                                                                        (string)$idExamen
                                                                    ) ?>

                                                                </strong>


                                                            </td>


                                                            <td>


                                                                <?php if (
                                                                    $autorizacion !== ''
                                                                ): ?>

                                                                    <span
                                                                        class="badge bg-light text-dark border autorizacion-badge"
                                                                    >

                                                                        <?= e(
                                                                            $autorizacion
                                                                        ) ?>

                                                                    </span>

                                                                <?php else: ?>

                                                                    <span class="text-muted">

                                                                        No registrada

                                                                    </span>

                                                                <?php endif; ?>


                                                            </td>


                                                            <td>


                                                                <?php if (
                                                                    $codigoCups !== ''
                                                                ): ?>

                                                                    <strong>

                                                                        <?= e(
                                                                            $codigoCups
                                                                        ) ?>

                                                                    </strong>


                                                                    <?php if (
                                                                        $nombreCups !== ''
                                                                    ): ?>

                                                                        <br>

                                                                        <small class="text-muted">

                                                                            <?= e(
                                                                                $nombreCups
                                                                            ) ?>

                                                                        </small>

                                                                    <?php endif; ?>


                                                                <?php else: ?>

                                                                    <span class="text-muted">

                                                                        No registrado

                                                                    </span>

                                                                <?php endif; ?>


                                                            </td>


                                                            <td>

                                                                <?= e(
                                                                    $procedimiento !== ''
                                                                        ? $procedimiento
                                                                        : 'No registrado'
                                                                ) ?>


                                                            </td>


                                                            <td>


                                                                <?php if (
                                                                    $fechaResultado !== ''
                                                                ): ?>

                                                                    <?= e(
                                                                        $fechaResultado
                                                                    ) ?>

                                                                <?php else: ?>

                                                                    <span class="text-muted">

                                                                        No registrada

                                                                    </span>

                                                                <?php endif; ?>


                                                            </td>


                                                            <td class="text-center">


                                                                <?php if (
                                                                    $resultadoPdf !== ''
                                                                ): ?>

                                                                    <span
                                                                        class="badge bg-danger"
                                                                    >

                                                                        PDF

                                                                    </span>

                                                                <?php else: ?>

                                                                    <span
                                                                        class="badge bg-success"
                                                                    >

                                                                        Resultado

                                                                    </span>

                                                                <?php endif; ?>


                                                            </td>


                                                            <td class="text-center">


                                                                <div class="accion-examen">


                                                                    <!-- =================================
                                                                         ABRIR PDF ADJUNTO
                                                                         La impresión individual se omite:
                                                                         la impresión se realiza por autorización.
                                                                         ================================= -->

                                                                    <?php if ($resultadoPdf !== ''): ?>

                                                                        <a
                                                                            href="index.php?controller=resultadoListo&action=ver&id_examen=<?= e((string)$idExamen) ?>"
                                                                            target="_blank"
                                                                            class="btn btn-sm btn-danger"
                                                                            title="Abrir resultado PDF"
                                                                            aria-label="Abrir PDF del examen <?= e((string)$idExamen) ?>"
                                                                        >
                                                                            <i class="bi bi-file-earmark-pdf"></i>
                                                                        </a>

                                                                    <?php endif; ?>


                                                                    <!-- =================================
                                                                         REEMPLAZAR PDF ADJUNTO
                                                                         ================================= -->

                                                                    <?php if ($resultadoPdf !== ''): ?>

                                                                        <button
                                                                            type="button"
                                                                            class="btn btn-sm btn-outline-danger"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#modalReemplazarPdf<?= e((string)$idExamen) ?>"
                                                                            title="Reemplazar PDF adjunto"
                                                                            aria-label="Reemplazar PDF del examen <?= e((string)$idExamen) ?>"
                                                                        >
                                                                            <i class="bi bi-arrow-repeat"></i>
                                                                        </button>

                                                                    <?php endif; ?>


                                                                    <!-- =================================
                                                                         ACTUALIZAR
                                                                         ================================= -->

                                                                    <?php if (
                                                                        !empty(
                                                                            $resultadosExamen
                                                                        )
                                                                        &&
                                                                        $resultadoPdf === ''
                                                                    ): ?>


                                                                        <button
                                                                            type="button"
                                                                            class="btn btn-sm btn-warning"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#modalActualizarResultado<?= e((string)$idExamen) ?>"
                                                                            title="Actualizar resultado"
                                                                        >

                                                                            <i class="bi bi-pencil-square"></i>

                                                                        </button>


                                                                    <?php endif; ?>


                                                                </div>


                                                            </td>


                                                        </tr>


                                                    <?php endforeach; ?>


                                                </tbody>


                                            </table>


                                        </div>


                                    </div>


                                </td>


                            </tr>


                        <?php endforeach; ?>


                    </tbody>


                </table>


            </div>


        <?php endif; ?>


    </div>


    <!-- =================================================
         PIE DE TARJETA
         ================================================= -->

    <?php if (
        $totalPacientes > 0
    ): ?>


        <div class="card-footer bg-white border-0 px-4 pb-4">


            <div
                class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3"
            >


                <div class="text-muted small">

                    Página

                    <strong>

                        <?= e($paginaActual) ?>

                    </strong>

                    de

                    <strong>

                        <?= e($totalPaginas) ?>

                    </strong>

                </div>


                <nav
                    aria-label="Paginación de resultados"
                >


                    <ul class="pagination pagination-sm mb-0">


                        <!-- =====================================
                             ANTERIOR
                             ===================================== -->

                        <li
                            class="page-item <?= $paginaActual <= 1 ? 'disabled' : '' ?>"
                        >


                            <?php if (
                                $paginaActual > 1
                            ): ?>


                                <a
                                    class="page-link"
                                    href="<?= e(
                                        $urlPagina(
                                            $paginaActual - 1
                                        )
                                    ) ?>"
                                >

                                    <i class="bi bi-chevron-left"></i>

                                </a>


                            <?php else: ?>


                                <span class="page-link">

                                    <i class="bi bi-chevron-left"></i>

                                </span>


                            <?php endif; ?>


                        </li>


                        <!-- =====================================
                             NÚMEROS
                             ===================================== -->

                        <?php

                        $rangoInicio =
                            max(
                                1,
                                $paginaActual - 2
                            );


                        $rangoFin =
                            min(
                                $totalPaginas,
                                $paginaActual + 2
                            );

                        ?>


                        <?php if (
                            $rangoInicio > 1
                        ): ?>


                            <li class="page-item">


                                <a
                                    class="page-link"
                                    href="<?= e(
                                        $urlPagina(1)
                                    ) ?>"
                                >

                                    1

                                </a>


                            </li>


                            <?php if (
                                $rangoInicio > 2
                            ): ?>


                                <li class="page-item disabled">


                                    <span class="page-link">

                                        ...

                                    </span>


                                </li>


                            <?php endif; ?>


                        <?php endif; ?>


                        <?php for (
                            $pagina = $rangoInicio;
                            $pagina <= $rangoFin;
                            $pagina++
                        ): ?>


                            <li
                                class="page-item <?= $pagina === $paginaActual ? 'active' : '' ?>"
                            >


                                <a
                                    class="page-link"
                                    href="<?= e(
                                        $urlPagina($pagina)
                                    ) ?>"
                                >

                                    <?= e($pagina) ?>


                                </a>


                            </li>


                        <?php endfor; ?>


                        <?php if (
                            $rangoFin < $totalPaginas
                        ): ?>


                            <?php if (
                                $rangoFin < $totalPaginas - 1
                            ): ?>


                                <li class="page-item disabled">


                                    <span class="page-link">

                                        ...

                                    </span>


                                </li>


                            <?php endif; ?>


                            <li class="page-item">


                                <a
                                    class="page-link"
                                    href="<?= e(
                                        $urlPagina(
                                            $totalPaginas
                                        )
                                    ) ?>"
                                >

                                    <?= e($totalPaginas) ?>


                                </a>


                            </li>


                        <?php endif; ?>


                        <!-- =====================================
                             SIGUIENTE
                             ===================================== -->

                        <li
                            class="page-item <?= $paginaActual >= $totalPaginas ? 'disabled' : '' ?>"
                        >


                            <?php if (
                                $paginaActual < $totalPaginas
                            ): ?>


                                <a
                                    class="page-link"
                                    href="<?= e(
                                        $urlPagina(
                                            $paginaActual + 1
                                        )
                                    ) ?>"
                                >

                                    <i class="bi bi-chevron-right"></i>

                                </a>


                            <?php else: ?>


                                <span class="page-link">

                                    <i class="bi bi-chevron-right"></i>

                                </span>


                            <?php endif; ?>


                        </li>


                    </ul>


                </nav>


            </div>


        </div>


    <?php endif; ?>


</div>


</div>


<!-- =========================================================
     MODALES DE ACTUALIZACIÓN
     ========================================================= -->

<?php foreach (
    $pacientesPagina
    as $grupoPaciente
): ?>


    <?php

    $examenesPaciente =
        $grupoPaciente['examenes']
        ?? [];

    ?>


    <?php foreach (
        $examenesPaciente
        as $examen
    ): ?>


        <?php

        $idExamen =
            (int)(
                $examen['id_examen']
                ?? 0
            );


        $resultadosExamen =
            $resultadosPorExamen[
                $idExamen
            ]
            ?? [];


        if (
            $idExamen <= 0
        ) {

            continue;
        }


        $nombreCups =
            trim(
                (string)(
                    $examen[
                        'nombre_cups'
                    ]
                    ?? ''
                )
            );


        $codigoCups =
            trim(
                (string)(
                    $examen[
                        'codigo_cups'
                    ]
                    ?? ''
                )
            );


        $autorizacion =
            trim(
                (string)(
                    $examen[
                        'autorizacion'
                    ]
                    ?? ''
                )
            );

        ?>


        <div
            class="modal fade modal-actualizar-resultado"
            id="modalActualizarResultado<?= e((string)$idExamen) ?>"
            tabindex="-1"
            aria-labelledby="modalActualizarResultadoLabel<?= e((string)$idExamen) ?>"
            aria-hidden="true"
        >


            <div
                class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable"
            >


                <div class="modal-content">


                    <div class="modal-header">


                        <div>


                            <h5
                                class="modal-title mb-1"
                                id="modalActualizarResultadoLabel<?= e((string)$idExamen) ?>"
                            >

                                <i class="bi bi-pencil-square me-1"></i>

                                Actualizar resultado

                            </h5>


                            <small class="opacity-75">

                                Examen #<?= e((string)$idExamen) ?>

                                <?php if ($codigoCups !== ''): ?>

                                    · CUPS <?= e($codigoCups) ?>

                                <?php endif; ?>

                            </small>


                        </div>


                        <button
                            type="button"
                            class="btn-close btn-close-white"
                            data-bs-dismiss="modal"
                            aria-label="Cerrar"
                        ></button>


                    </div>


                    <div class="modal-body">


                        <div class="mb-4">


                            <div class="fw-semibold">

                                <?= e(
                                    $nombreCups !== ''
                                        ? $nombreCups
                                        : 'Examen de laboratorio'
                                ) ?>

                            </div>


                            <?php if (
                                $autorizacion !== ''
                            ): ?>

                                <small class="text-muted">

                                    Autorización:
                                    <strong>
                                        <?= e($autorizacion) ?>
                                    </strong>

                                </small>

                            <?php endif; ?>


                        </div>


                        <div class="alert alert-warning">


                            <i class="bi bi-exclamation-triangle me-1"></i>

                            Puede corregir un resultado existente o registrar uno que falte.
                            Solo se guardará el parámetro de este formulario.

                        </div>


                        <?php foreach (
                            $resultadosExamen
                            as $resultadoItem
                        ): ?>


                            <?php

                            $idResultado =
                                (int)(
                                    $resultadoItem[
                                        'id_resultado'
                                    ]
                                    ?? 0
                                );


                            $idParametro =
                                (int)(
                                    $resultadoItem[
                                        'parametroId'
                                    ]
                                    ?? 0
                                );


                            $valorResultado =
                                (string)(
                                    $resultadoItem[
                                        'resultado'
                                    ]
                                    ?? ''
                                );


                            $nombreParametro =
                                trim(
                                    (string)(
                                        $resultadoItem[
                                            'parametro_nombre'
                                        ]
                                        ?? ''
                                    )
                                );


                            $unidad =
                                trim(
                                    (string)(
                                        $resultadoItem[
                                            'unidad'
                                        ]
                                        ?? ''
                                    )
                                );


                            $metodo =
                                trim(
                                    (string)(
                                        $resultadoItem[
                                            'metodo'
                                        ]
                                        ?? ''
                                    )
                                );


                            $referencia =
                                trim(
                                    (string)(
                                        $resultadoItem[
                                            'valor_referencia'
                                        ]
                                        ?? ''
                                    )
                                );

                            $respuestasParametro =
                                $resultadoItem['respuestas'] ?? [];

                            $tieneRespuestas =
                                is_array($respuestasParametro)
                                && count($respuestasParametro) > 0;

                            ?>


                            <form
                                method="POST"
                                action="index.php?controller=resultadoListo&action=actualizar"
                                class="border rounded-3 p-3 mb-3 formulario-resultado-ajax"
                                data-examen="<?= e((string)$idExamen) ?>"
                            >


                                <input
                                    type="hidden"
                                    name="id_resultado"
                                    value="<?= e((string)$idResultado) ?>"
                                >


                                <input
                                    type="hidden"
                                    name="id_examen"
                                    value="<?= e((string)$idExamen) ?>"
                                >


                                <input
                                    type="hidden"
                                    name="id_parametro"
                                    value="<?= e((string)$idParametro) ?>"
                                >


                                <input
                                    type="hidden"
                                    name="buscar"
                                    value="<?= e($buscar) ?>"
                                >


                                <div
                                    class="row g-3 align-items-end"
                                >


                                    <div class="col-md-5">


                                        <label
                                            class="form-label fw-semibold"
                                        >

                                            Parámetro

                                        </label>


                                        <div class="resultado-actual">


                                            <strong>

                                                <?= e(
                                                    $nombreParametro !== ''
                                                        ? $nombreParametro
                                                        : 'Parámetro'
                                                ) ?>


                                            </strong>


                                            <?php if (
                                                $unidad !== ''
                                            ): ?>

                                                <small>

                                                    Unidad:
                                                    <?= e($unidad) ?>

                                                </small>

                                            <?php endif; ?>


                                            <?php if (
                                                $metodo !== ''
                                            ): ?>

                                                <small>

                                                    Método:
                                                    <?= e($metodo) ?>

                                                </small>

                                            <?php endif; ?>


                                        </div>


                                    </div>


                                    <div class="col-md-4">


                                        <label
                                            class="form-label fw-semibold"
                                            for="resultado_<?= e((string)$idExamen) ?>_<?= e((string)$idParametro) ?>"
                                        >

                                            Resultado

                                        </label>


                                        <?php if ($tieneRespuestas): ?>

                                            <select
                                                class="form-select"
                                                id="resultado_<?= e((string)$idExamen) ?>_<?= e((string)$idParametro) ?>"
                                                name="resultado"
                                                required
                                            >
                                                <option value="">Seleccione un resultado...</option>

                                                <?php foreach ($respuestasParametro as $respuestaParametro): ?>
                                                    <?php
                                                    $opcionResultado = (string)($respuestaParametro['nombre'] ?? '');
                                                    if ($opcionResultado === '') {
                                                        continue;
                                                    }
                                                    ?>
                                                    <option
                                                        value="<?= e($opcionResultado) ?>"
                                                        <?= $valorResultado === $opcionResultado ? 'selected' : '' ?>
                                                    >
                                                        <?= e($opcionResultado) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>

                                        <?php else: ?>

                                            <input
                                                type="text"
                                                class="form-control"
                                                id="resultado_<?= e((string)$idExamen) ?>_<?= e((string)$idParametro) ?>"
                                                name="resultado"
                                                value="<?= e($valorResultado) ?>"
                                                autocomplete="off"
                                                required
                                            >

                                        <?php endif; ?>


                                        <?php if (
                                            $referencia !== ''
                                        ): ?>

                                            <small class="text-muted">

                                                Referencia:
                                                <?= e($referencia) ?>

                                            </small>

                                        <?php endif; ?>


                                    </div>


                                    <div class="col-md-3">


                                        <button
                                            type="submit"
                                            class="btn btn-primary w-100"
                                        >

                                            <i class="bi bi-check-lg me-1"></i>

                                            <?= $idResultado > 0 ? 'Actualizar' : 'Registrar' ?>

                                        </button>


                                    </div>


                                </div>


                            </form>


                        <?php endforeach; ?>


                    </div>


                    <div class="modal-footer">


                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            data-bs-dismiss="modal"
                        >

                            Cerrar

                        </button>


                    </div>


                </div>


            </div>


        </div>


    <?php endforeach; ?>


<?php endforeach; ?>


<!-- =========================================================
     MODALES PARA REEMPLAZAR PDF ADJUNTO
     Solo se generan para exámenes que ya tienen un PDF.
     ========================================================= -->

<?php foreach ($pacientesPagina as $grupoPacientePdf): ?>

    <?php foreach (($grupoPacientePdf['examenes'] ?? []) as $examenPdf): ?>

        <?php
        $idExamenPdf = (int)($examenPdf['id_examen'] ?? 0);
        $rutaPdfActual = trim((string)($examenPdf['resultado_pdf'] ?? ''));
        $codigoCupsPdf = trim((string)($examenPdf['codigo_cups'] ?? $examenPdf['cups_codigo'] ?? ''));
        $nombreCupsPdf = trim((string)($examenPdf['nombre_cups'] ?? $examenPdf['cups_nombre'] ?? ''));
        $autorizacionPdf = trim((string)($examenPdf['autorizacion'] ?? ''));

        if ($idExamenPdf <= 0 || $rutaPdfActual === '') {
            continue;
        }
        ?>

        <div
            class="modal fade"
            id="modalReemplazarPdf<?= e((string)$idExamenPdf) ?>"
            tabindex="-1"
            aria-labelledby="modalReemplazarPdfLabel<?= e((string)$idExamenPdf) ?>"
            aria-hidden="true"
        >
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">

                    <div class="modal-header bg-danger text-white">
                        <div>
                            <h5 class="modal-title mb-1" id="modalReemplazarPdfLabel<?= e((string)$idExamenPdf) ?>">
                                <i class="bi bi-file-earmark-pdf me-1"></i>
                                Reemplazar PDF adjunto
                            </h5>
                            <small class="opacity-75">
                                Examen #<?= e((string)$idExamenPdf) ?>
                                <?php if ($codigoCupsPdf !== ''): ?>
                                    · CUPS <?= e($codigoCupsPdf) ?>
                                <?php endif; ?>
                            </small>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>

                    <form
                        method="POST"
                        action="index.php?controller=resultadoListo&action=reemplazarPdf"
                        enctype="multipart/form-data"
                    >
                        <div class="modal-body">
                            <input type="hidden" name="id_examen" value="<?= e((string)$idExamenPdf) ?>">
                            <input type="hidden" name="buscar" value="<?= e($buscar) ?>">

                            <?php if ($autorizacionPdf !== ''): ?>
                                <p class="mb-1"><strong>Autorización:</strong> <?= e($autorizacionPdf) ?></p>
                            <?php endif; ?>

                            <?php if ($nombreCupsPdf !== ''): ?>
                                <p class="mb-3"><strong>Procedimiento:</strong> <?= e($nombreCupsPdf) ?></p>
                            <?php endif; ?>

                            <div class="alert alert-warning small">
                                El nuevo archivo se asociará únicamente a este examen. No se modificarán los resultados digitados ni los datos del examen.
                            </div>

                            <label class="form-label fw-semibold" for="archivoPdf<?= e((string)$idExamenPdf) ?>">
                                Seleccionar nuevo archivo PDF
                            </label>
                            <input
                                class="form-control"
                                type="file"
                                id="archivoPdf<?= e((string)$idExamenPdf) ?>"
                                name="archivo_pdf"
                                accept=".pdf,application/pdf"
                                required
                            >
                            <div class="form-text">Solo archivos PDF. Máximo 20 MB.</div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-arrow-repeat me-1"></i>
                                Reemplazar PDF
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

    <?php endforeach; ?>

<?php endforeach; ?>


<!-- =========================================================
     JAVASCRIPT
     ========================================================= -->

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {


        /*
         * =====================================================
         * GUARDAR RESULTADO SIN CERRAR EL MODAL
         * =====================================================
         */

        document.querySelectorAll('.formulario-resultado-ajax').forEach(function (formulario) {
            formulario.addEventListener('submit', async function (evento) {
                evento.preventDefault();

                const botonGuardar = formulario.querySelector('button[type="submit"]');
                const textoOriginal = botonGuardar ? botonGuardar.innerHTML : '';
                let aviso = formulario.querySelector('.aviso-guardado-ajax');

                if (!aviso) {
                    aviso = document.createElement('div');
                    aviso.className = 'aviso-guardado-ajax alert d-none mb-3';
                    formulario.prepend(aviso);
                }

                if (botonGuardar) {
                    botonGuardar.disabled = true;
                    botonGuardar.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Guardando...';
                }

                try {
                    const respuesta = await fetch(formulario.action, {
                        method: 'POST',
                        body: new FormData(formulario),
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        credentials: 'same-origin'
                    });

                    const datos = await respuesta.json();

                    aviso.className = 'aviso-guardado-ajax alert mb-3 ' + (datos.success ? 'alert-success' : 'alert-danger');
                    aviso.textContent = datos.message || (datos.success ? 'Resultado guardado correctamente.' : 'No fue posible guardar el resultado.');

                    if (datos.success) {
                        const campoResultado = formulario.querySelector('[name="resultado"]');
                        const botonModal = document.querySelector('[data-bs-target="#modalActualizarResultado' + formulario.dataset.examen + '"]');

                        if (campoResultado) {
                            campoResultado.dataset.valorGuardado = campoResultado.value;
                        }

                        // Si se acaba de registrar un parámetro nuevo, cambiar el botón a Actualizar.
                        const idResultado = formulario.querySelector('[name="id_resultado"]');
                        if (idResultado && parseInt(idResultado.value || '0', 10) === 0) {
                            idResultado.value = '-1';
                            if (botonGuardar) {
                                botonGuardar.innerHTML = '<i class="bi bi-check-lg me-1"></i>Actualizar';
                            }
                        }

                        // Mantener visible el modal y mostrar el aviso; no se recarga la página.
                    }
                } catch (error) {
                    aviso.className = 'aviso-guardado-ajax alert alert-danger mb-3';
                    aviso.textContent = 'Ocurrió un error al guardar. Verifique su conexión e inténtelo nuevamente.';
                } finally {
                    if (botonGuardar) {
                        botonGuardar.disabled = false;
                        if (botonGuardar.innerHTML.includes('Guardando...')) {
                            botonGuardar.innerHTML = textoOriginal;
                        }
                    }
                }
            });
        });


        /*
         * =====================================================
         * CAMBIAR ICONO AL EXPANDIR / CONTRAER PACIENTE
         * =====================================================
         */

        const botones =
            document.querySelectorAll(
                '.btn-toggle-paciente'
            );


        botones.forEach(
            function (boton) {


                const objetivo =
                    document.querySelector(
                        boton.getAttribute(
                            'data-bs-target'
                        )
                    );


                if (!objetivo) {

                    return;
                }


                objetivo.addEventListener(
                    'show.bs.collapse',
                    function () {


                        const icono =
                            boton.querySelector(
                                'i'
                            );


                        if (icono) {

                            icono.className =
                                'bi bi-chevron-up';

                        }


                        boton.setAttribute(
                            'aria-expanded',
                            'true'
                        );


                    }
                );


                objetivo.addEventListener(
                    'hide.bs.collapse',
                    function () {


                        const icono =
                            boton.querySelector(
                                'i'
                            );


                        if (icono) {

                            icono.className =
                                'bi bi-chevron-down';

                        }


                        boton.setAttribute(
                            'aria-expanded',
                            'false'
                        );


                    }
                );


            }
        );


        /*
         * =====================================================
         * SELECTOR DE AUTORIZACIÓN CON BUSCADOR INTERNO
         * =====================================================
         *
         * El buscador permanece dentro del selector.
         *
         * El menú se posiciona de forma flotante para evitar
         * que .table-responsive lo recorte.
         */

        const contenedoresAutorizacion =
            document.querySelectorAll(
                '.contenedor-acciones-paciente'
            );


        contenedoresAutorizacion.forEach(
            function (contenedor) {


                const botonSelector =
                    contenedor.querySelector(
                        '[data-autorizacion-boton]'
                    );


                const textoSelector =
                    contenedor.querySelector(
                        '[data-autorizacion-texto]'
                    );


                const buscador =
                    contenedor.querySelector(
                        '[data-autorizacion-busqueda]'
                    );


                const opciones =
                    contenedor.querySelectorAll(
                        '[data-autorizacion]'
                    );


                const selectorOculto =
                    contenedor.querySelector(
                        '[data-autorizacion-select]'
                    );


                const mensajeSinResultados =
                    contenedor.querySelector(
                        '[data-sin-autorizaciones]'
                    );


                const botonesAccion =
                    contenedor.querySelectorAll(
                        '.btn-accion-autorizacion'
                    );


                const menu =
                    contenedor.querySelector(
                        '.selector-autorizacion-menu'
                    );


                if (
                    !botonSelector
                    ||
                    !textoSelector
                    ||
                    !buscador
                    ||
                    !selectorOculto
                    ||
                    !menu
                ) {

                    return;
                }


                /*
                 * =================================================
                 * POSICIONAR MENÚ DE AUTORIZACIÓN
                 * =================================================
                 */

                function posicionarMenuAutorizacion() {


                    const rect =
                        botonSelector.getBoundingClientRect();


                    const espacioArriba =
                        rect.top;


                    const espacioAbajo =
                        window.innerHeight -
                        rect.bottom;


                    const ancho =
                        rect.width;


                    /*
                     * Convertir el menú en flotante.
                     */

                    menu.classList.add(
                        'selector-menu-flotante'
                    );


                    menu.style.width =
                        ancho + 'px';


                    menu.style.maxWidth =
                        ancho + 'px';


                    menu.style.left =
                        rect.left + 'px';


                    /*
                     * Altura máxima disponible.
                     */

                    const alturaDisponibleAbajo =
                        Math.max(
                            180,
                            espacioAbajo - 20
                        );


                    const alturaDisponibleArriba =
                        Math.max(
                            180,
                            espacioArriba - 20
                        );


                    /*
                     * Si hay poco espacio debajo y
                     * suficiente espacio arriba,
                     * abrir hacia arriba.
                     */

                    if (
                        espacioAbajo < 300
                        &&
                        espacioArriba > espacioAbajo
                    ) {


                        menu.classList.remove(
                            'selector-menu-abajo'
                        );


                        menu.classList.add(
                            'selector-menu-arriba'
                        );


                        menu.style.top =
                            rect.top + 'px';


                        menu.style.maxHeight =
                            Math.min(
                                370,
                                alturaDisponibleArriba
                            ) + 'px';


                    } else {


                        menu.classList.remove(
                            'selector-menu-arriba'
                        );


                        menu.classList.add(
                            'selector-menu-abajo'
                        );


                        menu.style.top =
                            rect.bottom + 'px';


                        menu.style.maxHeight =
                            Math.min(
                                370,
                                alturaDisponibleAbajo
                            ) + 'px';

                    }


                    /*
                     * Ajustar la altura interna de la lista.
                     */

                    const buscadorAltura =
                        62;


                    const alturaMenu =
                        parseFloat(
                            menu.style.maxHeight
                        ) || 370;


                    const lista =
                        contenedor.querySelector(
                            '[data-lista-autorizaciones]'
                        );


                    if (lista) {

                        lista.style.maxHeight =
                            Math.max(
                                100,
                                alturaMenu -
                                buscadorAltura
                            ) + 'px';

                    }

                }


                /*
                 * =================================================
                 * ACTUALIZAR BOTONES IMPRIMIR / PDF
                 * =================================================
                 *
                 * Esta parte conserva la dinámica anterior:
                 *
                 * Imprimir:
                 * resultado&action=imprimir
                 *
                 * PDF:
                 * resultado&action=generarPdf
                 *
                 * La autorización seleccionada se agrega
                 * únicamente al enlace correspondiente.
                 */

                function actualizarAcciones(
                    autorizacion
                ) {


                    autorizacion =
                        String(
                            autorizacion || ''
                        ).trim();


                    selectorOculto.value =
                        autorizacion;


                    /*
                     * Filtrar los exámenes del paciente según la
                     * autorización seleccionada.
                     *
                     * El selector pertenece a la fila principal del
                     * paciente y data-paciente contiene el id del
                     * collapse donde están sus exámenes.
                     */
                    const idCollapsePaciente =
                        contenedor.getAttribute(
                            'data-paciente'
                        );

                    const detallePaciente =
                        idCollapsePaciente
                            ? document.getElementById(
                                idCollapsePaciente
                            )
                            : null;

                    if (detallePaciente) {

                        const filasExamen =
                            detallePaciente.querySelectorAll(
                                'tr[data-examen-autorizacion]'
                            );

                        let cantidadExamenesVisibles = 0;

                        filasExamen.forEach(
                            function (filaExamen) {

                                const autorizacionExamen =
                                    String(
                                        filaExamen.getAttribute(
                                            'data-examen-autorizacion'
                                        ) || ''
                                    ).trim();

                                const mostrar =
                                    autorizacion === '' ||
                                    autorizacionExamen === autorizacion;

                                filaExamen.style.display =
                                    mostrar
                                        ? ''
                                        : 'none';

                                if (mostrar) {
                                    cantidadExamenesVisibles++;
                                }
                            }
                        );

                        /*
                         * Mensaje informativo cuando, por alguna razón,
                         * la autorización seleccionada no tiene exámenes
                         * visibles dentro del paciente.
                         */
                        let mensajeSinExamenes =
                            detallePaciente.querySelector(
                                '[data-sin-examenes-autorizacion]'
                            );

                        if (cantidadExamenesVisibles === 0) {

                            if (!mensajeSinExamenes) {

                                mensajeSinExamenes =
                                    document.createElement('div');

                                mensajeSinExamenes.setAttribute(
                                    'data-sin-examenes-autorizacion',
                                    'true'
                                );

                                mensajeSinExamenes.className =
                                    'alert alert-light border text-muted small m-3';

                                mensajeSinExamenes.innerHTML =
                                    '<i class="bi bi-info-circle me-1"></i>' +
                                    ' No existen exámenes registrados para la autorización seleccionada.';

                                const contenedorDetalle =
                                    detallePaciente.querySelector(
                                        '.p-3.bg-light.border-top.border-bottom'
                                    );

                                if (contenedorDetalle) {
                                    contenedorDetalle.appendChild(
                                        mensajeSinExamenes
                                    );
                                }

                            }

                            mensajeSinExamenes.classList.remove(
                                'd-none'
                            );

                        } else if (mensajeSinExamenes) {

                            mensajeSinExamenes.classList.add(
                                'd-none'
                            );

                        }
                    }


                    botonesAccion.forEach(
                        function (botonAccion) {


                            const baseUrl =
                                botonAccion.getAttribute(
                                    'data-base-url'
                                );


                            if (
                                autorizacion === ''
                            ) {


                                botonAccion.href =
                                    '#';


                                botonAccion.classList.add(
                                    'disabled'
                                );


                                botonAccion.setAttribute(
                                    'aria-disabled',
                                    'true'
                                );


                                botonAccion.setAttribute(
                                    'title',
                                    'Seleccione una autorización'
                                );


                            } else {


                                botonAccion.href =
                                    baseUrl +
                                    encodeURIComponent(
                                        autorizacion
                                    );


                                botonAccion.classList.remove(
                                    'disabled'
                                );


                                botonAccion.setAttribute(
                                    'aria-disabled',
                                    'false'
                                );


                                if (
                                    botonAccion.getAttribute(
                                        'data-accion'
                                    ) === 'imprimir'
                                ) {


                                    botonAccion.setAttribute(
                                        'title',
                                        'Imprimir autorización ' +
                                        autorizacion
                                    );


                                } else {


                                    botonAccion.setAttribute(
                                        'title',
                                        'Descargar PDF de la autorización ' +
                                        autorizacion
                                    );

                                }

                            }

                        }
                    );

                }


                /*
                 * =================================================
                 * SELECCIONAR AUTORIZACIÓN
                 * =================================================
                 */

                opciones.forEach(
                    function (opcion) {


                        opcion.addEventListener(
                            'click',
                            function (evento) {


                                evento.preventDefault();


                                const autorizacion =
                                    String(
                                        opcion.getAttribute(
                                            'data-autorizacion'
                                        ) || ''
                                    ).trim();


                                if (
                                    autorizacion === ''
                                ) {

                                    return;
                                }


                                /*
                                 * Mostrar autorización seleccionada
                                 * en el botón.
                                 */

                                textoSelector.textContent =
                                    autorizacion;


                                /*
                                 * Marcar opción seleccionada.
                                 */

                                opciones.forEach(
                                    function (otraOpcion) {


                                        const valorOtraOpcion =
                                            String(
                                                otraOpcion.getAttribute(
                                                    'data-autorizacion'
                                                ) || ''
                                            ).trim();


                                        const seleccionada =
                                            valorOtraOpcion ===
                                            autorizacion;


                                        otraOpcion.classList.toggle(
                                            'activa',
                                            seleccionada
                                        );


                                        otraOpcion.setAttribute(
                                            'aria-selected',
                                            seleccionada
                                                ? 'true'
                                                : 'false'
                                        );

                                    }
                                );


                                /*
                                 * Actualizar Imprimir y PDF.
                                 */

                                actualizarAcciones(
                                    autorizacion
                                );


                                /*
                                 * Limpiar búsqueda.
                                 */

                                buscador.value =
                                    '';


                                opciones.forEach(
                                    function (otraOpcion) {

                                        otraOpcion.style.display =
                                            '';

                                    }
                                );


                                if (
                                    mensajeSinResultados
                                ) {

                                    mensajeSinResultados.classList.add(
                                        'd-none'
                                    );

                                }


                                /*
                                 * Cerrar el selector.
                                 */

                                const instanciaDropdown =
                                    bootstrap.Dropdown.getOrCreateInstance(
                                        botonSelector
                                    );


                                instanciaDropdown.hide();

                            }
                        );

                    }
                );


                /*
                 * =================================================
                 * BUSCAR DENTRO DEL DESPLEGABLE
                 * =================================================
                 */

                buscador.addEventListener(
                    'input',
                    function () {


                        const texto =
                            buscador.value
                                .trim()
                                .toLowerCase();


                        let cantidadVisibles =
                            0;


                        opciones.forEach(
                            function (opcion) {


                                const autorizacion =
                                    String(
                                        opcion.getAttribute(
                                            'data-autorizacion'
                                        ) || ''
                                    )
                                    .toLowerCase();


                                const coincide =
                                    autorizacion.includes(
                                        texto
                                    );


                                if (coincide) {


                                    opcion.style.display =
                                        'block';


                                    cantidadVisibles++;


                                } else {


                                    opcion.style.display =
                                        'none';

                                }

                            }
                        );


                        if (
                            mensajeSinResultados
                        ) {


                            if (
                                cantidadVisibles === 0
                            ) {

                                mensajeSinResultados.classList.remove(
                                    'd-none'
                                );


                            } else {

                                mensajeSinResultados.classList.add(
                                    'd-none'
                                );

                            }

                        }


                    }
                );


                /*
                 * =================================================
                 * CUANDO SE ABRE EL SELECTOR
                 * =================================================
                 */

                botonSelector.addEventListener(
                    'shown.bs.dropdown',
                    function () {


                        /*
                         * Mostrar todas las opciones
                         * antes de realizar una nueva búsqueda.
                         */

                        opciones.forEach(
                            function (opcion) {

                                opcion.style.display =
                                    'block';

                            }
                        );


                        if (
                            mensajeSinResultados
                        ) {

                            mensajeSinResultados.classList.add(
                                'd-none'
                            );

                        }


                        /*
                         * Posicionar el menú fuera del
                         * área que puede recortarlo.
                         */

                        posicionarMenuAutorizacion();


                        /*
                         * Dar foco al buscador.
                         */

                        setTimeout(
                            function () {

                                buscador.focus();

                            },
                            50
                        );


                    }
                );


                /*
                 * =================================================
                 * REPOSICIONAR AL HACER SCROLL
                 * =================================================
                 */

                window.addEventListener(
                    'scroll',
                    function () {


                        if (
                            menu.classList.contains(
                                'show'
                            )
                        ) {

                            posicionarMenuAutorizacion();

                        }

                    },
                    true
                );


                /*
                 * =================================================
                 * REPOSICIONAR AL CAMBIAR TAMAÑO
                 * =================================================
                 */

                window.addEventListener(
                    'resize',
                    function () {


                        if (
                            menu.classList.contains(
                                'show'
                            )
                        ) {

                            posicionarMenuAutorizacion();

                        }

                    }
                );


                /*
                 * =================================================
                 * AL CERRAR
                 * =================================================
                 */

                botonSelector.addEventListener(
                    'hidden.bs.dropdown',
                    function () {


                        /*
                         * Limpiar búsqueda.
                         */

                        buscador.value =
                            '';


                        /*
                         * Mostrar nuevamente todas
                         * las autorizaciones.
                         */

                        opciones.forEach(
                            function (opcion) {

                                opcion.style.display =
                                    'block';

                            }
                        );


                        if (
                            mensajeSinResultados
                        ) {

                            mensajeSinResultados.classList.add(
                                'd-none'
                            );

                        }


                        /*
                         * Quitar posicionamiento flotante.
                         */

                        menu.classList.remove(
                            'selector-menu-flotante',
                            'selector-menu-arriba',
                            'selector-menu-abajo'
                        );


                        menu.style.width =
                            '';


                        menu.style.maxWidth =
                            '';


                        menu.style.left =
                            '';


                        menu.style.top =
                            '';


                        menu.style.maxHeight =
                            '';


                        /*
                         * Restaurar altura normal
                         * de la lista.
                         */

                        const lista =
                            contenedor.querySelector(
                                '[data-lista-autorizaciones]'
                            );


                        if (lista) {

                            lista.style.maxHeight =
                                '';

                        }


                        /*
                         * Mantener marcada la autorización
                         * actualmente seleccionada.
                         */

                        const autorizacionActual =
                            String(
                                selectorOculto.value || ''
                            ).trim();


                        opciones.forEach(
                            function (opcion) {


                                const valor =
                                    String(
                                        opcion.getAttribute(
                                            'data-autorizacion'
                                        ) || ''
                                    ).trim();


                                const seleccionada =
                                    valor ===
                                    autorizacionActual;


                                opcion.classList.toggle(
                                    'activa',
                                    seleccionada
                                );


                                opcion.setAttribute(
                                    'aria-selected',
                                    seleccionada
                                        ? 'true'
                                        : 'false'
                                );

                            }
                        );


                    }
                );


                /*
                 * =================================================
                 * UNA SOLA AUTORIZACIÓN
                 * =================================================
                 *
                 * Se mantiene el comportamiento anterior:
                 * si el paciente tiene una sola autorización,
                 * se selecciona automáticamente y los botones
                 * quedan disponibles.
                 */

                if (
                    opciones.length === 1
                ) {


                    const unicaOpcion =
                        opciones[0];


                    const autorizacion =
                        String(
                            unicaOpcion.getAttribute(
                                'data-autorizacion'
                            ) || ''
                        ).trim();


                    if (
                        autorizacion !== ''
                    ) {


                        textoSelector.textContent =
                            autorizacion;


                        unicaOpcion.classList.add(
                            'activa'
                        );


                        unicaOpcion.setAttribute(
                            'aria-selected',
                            'true'
                        );


                        actualizarAcciones(
                            autorizacion
                        );

                    }

                }


            }
        );


        /*
         * =====================================================
         * EVITAR BOTÓN DESHABILITADO
         * =====================================================
         */

        const botonesAutorizacion =
            document.querySelectorAll(
                '.btn-accion-autorizacion'
            );


        botonesAutorizacion.forEach(
            function (boton) {


                boton.addEventListener(
                    'click',
                    function (evento) {


                        if (
                            boton.classList.contains(
                                'disabled'
                            )
                        ) {

                            evento.preventDefault();

                        }


                    }
                );


            }
        );


    }
);

</script>


<?php

/*
 * =========================================================
 * FOOTER
 * =========================================================
 */

require_once __DIR__ .
    '/../layout/footer.php';

?>