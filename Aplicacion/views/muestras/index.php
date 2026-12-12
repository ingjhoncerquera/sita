<?php

require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/navbar.php';

$muestras = $muestras ?? [];

$muestrasAnteriores = $muestrasAnteriores ?? [];

$totalMuestras = count($muestras);

$totalMuestrasAnteriores = count($muestrasAnteriores);

?>

<style>

    /*
    |--------------------------------------------------------------------------
    | MODAL DE PENDIENTES ANTERIORES
    |--------------------------------------------------------------------------
    */

    #modalPendientesAnteriores .modal-header {
        background: linear-gradient(
            135deg,
            #0d6efd,
            #0a58ca
        );

        color: white;
    }


    #modalPendientesAnteriores .modal-title {
        font-weight: 600;
    }


    #modalPendientesAnteriores .table {
        font-size: 14px;
    }


    #modalPendientesAnteriores .modal-body {
        max-height: 70vh;
        overflow-y: auto;
    }


    /*
    |--------------------------------------------------------------------------
    | BOTÓN PENDIENTES ANTERIORES
    |--------------------------------------------------------------------------
    */

    .btn-pendientes-anteriores {
        border-radius: 10px;
        font-weight: 500;
    }


    /*
    |--------------------------------------------------------------------------
    | FILAS
    |--------------------------------------------------------------------------
    */

    .fila-muestra-anterior {
        transition: background-color 0.2s ease;
    }


    .fila-muestra-anterior:hover {
        background-color: #f8f9fa;
    }


    /*
    |--------------------------------------------------------------------------
    | BUSCADOR DEL MODAL
    |--------------------------------------------------------------------------
    */

    #buscarMuestrasAnteriores {
        border-radius: 0 8px 8px 0;
    }


    #limpiarBusquedaAnteriores {
        border-radius: 0 8px 8px 0;
    }


    /*
    |--------------------------------------------------------------------------
    | PAGINACIÓN DEL MODAL
    |--------------------------------------------------------------------------
    */

    #paginacionMuestrasAnteriores .page-link {
        cursor: pointer;
    }


    /*
    |--------------------------------------------------------------------------
    | MENSAJE DE CONFIRMACIÓN
    |--------------------------------------------------------------------------
    */

    #mensajeConfirmacionMuestra {
        min-width: 280px;
        max-width: 420px;
    }


    #mensajeConfirmacionMuestra .alert {
        border-radius: 10px;
        font-size: 14px;
    }


    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    @media (max-width: 767px) {

        #modalPendientesAnteriores .modal-body {
            padding: 10px;
        }


        #modalPendientesAnteriores .table {
            font-size: 12px;
        }


        #mensajeConfirmacionMuestra {
            left: 10px;
            right: 10px;
            min-width: auto;
            max-width: none;
        }

    }

</style>


<div class="container-fluid py-4">


    <!-- =========================================================
         ENCABEZADO
    ========================================================== -->

    <div
        class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4"
    >

        <div>

            <h2 class="fw-bold mb-1">

                <i class="bi bi-droplet-half me-2"></i>

                Toma de Muestras

            </h2>


            <p class="text-muted mb-0">

                Gestión de exámenes pendientes de toma de muestra.

            </p>

        </div>


        <!-- =====================================================
             BOTÓN PENDIENTES ANTERIORES
        ====================================================== -->

        <?php if ($totalMuestrasAnteriores > 0): ?>

            <div class="mt-3 mt-md-0">

                <button
                    type="button"
                    class="btn btn-outline-warning btn-pendientes-anteriores"
                    data-bs-toggle="modal"
                    data-bs-target="#modalPendientesAnteriores"
                >

                    <i class="bi bi-clock-history me-1"></i>

                    Pendientes de días anteriores

                    <span
                        class="badge bg-warning text-dark ms-1"
                        id="contadorMuestrasAnteriores"
                    >
                        <?= $totalMuestrasAnteriores ?>
                    </span>

                </button>

            </div>

        <?php endif; ?>


    </div>


    <!-- =========================================================
         INFORMACIÓN
    ========================================================== -->

    <div class="alert alert-info d-flex align-items-center mb-4">

        <i class="bi bi-info-circle-fill me-2"></i>

        <div>

            Esta pantalla muestra únicamente los exámenes pendientes
            de toma de muestra correspondientes al día de hoy.

        </div>

    </div>


    <!-- =========================================================
         TARJETA PRINCIPAL
    ========================================================== -->

    <div class="card border-0 shadow-sm">


        <!-- =====================================================
             CABECERA
        ====================================================== -->

        <div class="card-header bg-white border-0 py-3">

            <div class="row align-items-center g-3">


                <!-- =================================================
                     TÍTULO
                ================================================== -->

                <div class="col-md-5">

                    <h5 class="mb-1 fw-semibold">

                        <i class="bi bi-list-ul me-2"></i>

                        Exámenes pendientes de hoy

                    </h5>


                    <small class="text-muted">

                        Mostrando

                        <strong id="contadorMuestras">
                            <?= $totalMuestras ?>
                        </strong>

                        examen(es)

                    </small>

                </div>


                <!-- =================================================
                     BUSCADOR
                ================================================== -->

                <div class="col-md-7">

                    <div class="input-group">

                        <span class="input-group-text bg-white">

                            <i class="bi bi-search"></i>

                        </span>


                        <input
                            type="text"
                            id="buscarMuestras"
                            class="form-control"
                            placeholder="Buscar por examen, paciente, identificación, contrato, autorización..."
                            autocomplete="off"
                        >


                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            id="limpiarBusqueda"
                            title="Limpiar búsqueda"
                        >

                            <i class="bi bi-x-lg"></i>

                        </button>

                    </div>

                </div>


            </div>

        </div>


        <!-- =====================================================
             CUERPO
        ====================================================== -->

        <div class="card-body p-0">


            <?php if (!empty($muestras)): ?>


                <!-- =================================================
                     TABLA
                ================================================== -->

                <div class="table-responsive">

                    <table
                        class="table table-hover align-middle mb-0"
                        id="tablaMuestras"
                    >


                        <thead class="table-light">

                            <tr>

                                <th class="px-3">
                                    Examen
                                </th>

                                <th>
                                    Paciente
                                </th>

                                <th>
                                    Identificación
                                </th>

                                <th>
                                    Fecha
                                </th>

                                <th>
                                    Contrato
                                </th>

                                <th>
                                    Autorización
                                </th>

                                <th>
                                    Área
                                </th>

                                <th>
                                    Sede
                                </th>

                                <th>
                                    Estado
                                </th>

                                <th class="text-center">
                                    Acción
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                            <?php foreach ($muestras as $muestra): ?>

                                <?php
                                $idExamen = (int)$muestra['id_examen'];
                                ?>


                                <tr
                                    id="muestra-<?= $idExamen ?>"
                                    class="fila-muestra"
                                >


                                    <!-- =================================
                                         EXAMEN
                                    ================================== -->

                                    <td class="px-3">

                                        <div class="fw-semibold">

                                            #<?= e($idExamen) ?>

                                        </div>


                                        <?php if (!empty($muestra['codigo_cups'])): ?>

                                            <small class="text-muted">

                                                <?= e($muestra['codigo_cups']) ?>

                                            </small>

                                        <?php endif; ?>


                                        <?php if (!empty($muestra['nombre_cups'])): ?>

                                            <div>

                                                <small class="text-muted">

                                                    <?= e($muestra['nombre_cups']) ?>

                                                </small>

                                            </div>

                                        <?php endif; ?>

                                    </td>


                                    <!-- =================================
                                         PACIENTE
                                    ================================== -->

                                    <td>

                                        <div class="fw-semibold">

                                            <?= e(
                                                $muestra['paciente_nombre']
                                            ) ?>

                                        </div>


                                        <?php if (!empty($muestra['telefono'])): ?>

                                            <small class="text-muted">

                                                <i class="bi bi-telephone me-1"></i>

                                                <?= e(
                                                    $muestra['telefono']
                                                ) ?>

                                            </small>

                                        <?php endif; ?>

                                    </td>


                                    <!-- =================================
                                         IDENTIFICACIÓN
                                    ================================== -->

                                    <td>

                                        <div class="fw-semibold">

                                            <?= e(
                                                $muestra['tipo_identificacion']
                                            ) ?>

                                            -

                                            <?= e(
                                                $muestra['identificacion']
                                            ) ?>

                                        </div>

                                    </td>


                                    <!-- =================================
                                         FECHA
                                    ================================== -->

                                    <td>

                                        <?php if (!empty($muestra['fecha_examen'])): ?>

                                            <?php
                                            $fechaExamen = strtotime(
                                                $muestra['fecha_examen']
                                            );
                                            ?>


                                            <div class="fw-semibold">

                                                <?= e(
                                                    date(
                                                        'd/m/Y',
                                                        $fechaExamen
                                                    )
                                                ) ?>

                                            </div>


                                            <small class="text-muted">

                                                <?= e(
                                                    date(
                                                        'H:i',
                                                        $fechaExamen
                                                    )
                                                ) ?>

                                            </small>

                                        <?php else: ?>

                                            <span class="text-muted">
                                                —
                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- =================================
                                         CONTRATO
                                    ================================== -->

                                    <td>

                                        <?php if (!empty($muestra['contrato_nombre'])): ?>

                                            <?= e(
                                                $muestra['contrato_nombre']
                                            ) ?>

                                        <?php else: ?>

                                            <span class="text-muted">
                                                —
                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- =================================
                                         AUTORIZACIÓN
                                    ================================== -->

                                    <td>

                                        <?php if (!empty($muestra['autorizacion'])): ?>

                                            <?= e(
                                                $muestra['autorizacion']
                                            ) ?>

                                        <?php else: ?>

                                            <span class="text-muted">
                                                —
                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- =================================
                                         ÁREA
                                    ================================== -->

                                    <td>

                                        <?php if (!empty($muestra['nombre_cups'])): ?>

                                            <?= e(
                                                $muestra['nombre_cups']
                                            ) ?>

                                        <?php else: ?>

                                            <span class="text-muted">
                                                —
                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- =================================
                                         SEDE
                                    ================================== -->

                                    <td>

                                        <?php if (!empty($muestra['sede_nombre'])): ?>

                                            <?= e(
                                                $muestra['sede_nombre']
                                            ) ?>

                                        <?php else: ?>

                                            <span class="text-muted">
                                                —
                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- =================================
                                         ESTADO
                                    ================================== -->

                                    <td>

                                        <span class="badge bg-warning text-dark">

                                            <i class="bi bi-droplet me-1"></i>

                                            En Toma de Muestra

                                        </span>

                                    </td>


                                    <!-- =================================
                                         ACCIÓN
                                    ================================== -->

                                    <td class="text-center">

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-success"
                                            onclick="confirmarMuestra(<?= $idExamen ?>)"
                                            title="Confirmar toma de muestra"
                                        >

                                            <i class="bi bi-check-circle me-1"></i>

                                            Confirmar

                                        </button>

                                    </td>


                                </tr>


                            <?php endforeach; ?>


                        </tbody>


                    </table>

                </div>


                <!-- =================================================
                     SIN RESULTADOS DE BÚSQUEDA
                ================================================== -->

                <div
                    id="sinResultados"
                    class="text-center py-5 px-3 d-none"
                >

                    <div class="mb-3">

                        <i
                            class="bi bi-search"
                            style="font-size: 3rem;"
                        ></i>

                    </div>


                    <h5 class="fw-semibold">

                        No se encontraron exámenes

                    </h5>


                    <p class="text-muted mb-0">

                        No existen exámenes que coincidan con la búsqueda.

                    </p>

                </div>


                <!-- =================================================
                     PAGINACIÓN
                ================================================== -->

                <div
                    class="d-flex flex-column flex-md-row justify-content-between align-items-center p-3 border-top"
                >

                    <div class="mb-2 mb-md-0">

                        <label
                            for="registrosPorPagina"
                            class="form-label mb-0 me-2"
                        >
                            Mostrar:
                        </label>


                        <select
                            id="registrosPorPagina"
                            class="form-select d-inline-block"
                            style="width:auto;"
                        >

                            <option value="10">
                                10
                            </option>

                            <option value="20">
                                20
                            </option>

                            <option value="50">
                                50
                            </option>

                            <option value="100">
                                100
                            </option>

                            <option value="todos">
                                Todos
                            </option>

                        </select>

                    </div>


                    <div>

                        <nav aria-label="Paginación">

                            <ul
                                class="pagination mb-0"
                                id="paginacionMuestras"
                            ></ul>

                        </nav>

                    </div>

                </div>


            <?php else: ?>


                <!-- =================================================
                     SIN MUESTRAS DE HOY
                ================================================== -->

                <div
                    id="sinMuestras"
                    class="text-center py-5 px-3"
                >

                    <div class="mb-3">

                        <i
                            class="bi bi-check2-circle text-success"
                            style="font-size: 4rem;"
                        ></i>

                    </div>


                    <h5 class="fw-semibold">

                        No hay muestras pendientes para hoy

                    </h5>


                    <p class="text-muted mb-0">

                        No existen exámenes pendientes de toma de muestra
                        correspondientes al día de hoy.

                    </p>

                </div>


            <?php endif; ?>


        </div>

    </div>

</div>



<!-- =================================================================
     MODAL - PENDIENTES DE DÍAS ANTERIORES
================================================================== -->

<?php if ($totalMuestrasAnteriores > 0): ?>

<div
    class="modal fade"
    id="modalPendientesAnteriores"
    tabindex="-1"
    aria-labelledby="modalPendientesAnterioresLabel"
    aria-hidden="true"
>

    <div
        class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable"
    >

        <div class="modal-content border-0 shadow">


            <!-- =====================================================
                 CABECERA DEL MODAL
            ====================================================== -->

            <div class="modal-header">

                <div>

                    <h5
                        class="modal-title mb-1"
                        id="modalPendientesAnterioresLabel"
                    >

                        <i class="bi bi-clock-history me-2"></i>

                        Pendientes de días anteriores

                    </h5>


                    <small class="opacity-75">

                        Exámenes que continúan pendientes de toma de muestra.

                    </small>

                </div>


                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal"
                    aria-label="Cerrar"
                ></button>

            </div>


            <!-- =====================================================
                 CUERPO DEL MODAL
            ====================================================== -->

            <div class="modal-body">


                <div
                    class="alert alert-warning d-flex align-items-center"
                >

                    <i class="bi bi-exclamation-circle-fill me-2"></i>

                    <div>

                        Estos exámenes corresponden a días anteriores
                        y permanecen pendientes porque todavía están
                        en <strong>En Toma de Muestra</strong>.

                    </div>

                </div>


                <!-- =================================================
                     BUSCADOR DEL MODAL
                ================================================== -->

                <div class="row align-items-center g-3 mb-3">

                    <div class="col-md-7">

                        <div class="input-group">

                            <span class="input-group-text bg-white">

                                <i class="bi bi-search"></i>

                            </span>


                            <input
                                type="text"
                                id="buscarMuestrasAnteriores"
                                class="form-control"
                                placeholder="Buscar por examen, paciente, identificación, CUPS, contrato, autorización..."
                                autocomplete="off"
                            >


                            <button
                                type="button"
                                class="btn btn-outline-secondary"
                                id="limpiarBusquedaAnteriores"
                                title="Limpiar búsqueda"
                            >

                                <i class="bi bi-x-lg"></i>

                            </button>

                        </div>

                    </div>


                    <div class="col-md-5 text-md-end">

                        <span class="fw-semibold">

                            Pendientes:

                        </span>


                        <span
                            class="badge bg-warning text-dark"
                            id="contadorModalAnteriores"
                        >
                            <?= $totalMuestrasAnteriores ?>
                        </span>

                    </div>

                </div>


                <!-- =================================================
                     TABLA DEL MODAL
                ================================================== -->

                <div class="table-responsive">

                    <table
                        class="table table-hover align-middle mb-0"
                        id="tablaMuestrasAnteriores"
                    >

                        <thead class="table-light">

                            <tr>

                                <th>
                                    Examen
                                </th>

                                <th>
                                    Paciente
                                </th>

                                <th>
                                    Identificación
                                </th>

                                <th>
                                    Fecha
                                </th>

                                <th>
                                    CUPS
                                </th>

                                <th>
                                    Contrato
                                </th>

                                <th>
                                    Autorización
                                </th>

                                <th class="text-center">
                                    Acción
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                            <?php foreach ($muestrasAnteriores as $muestraAnterior): ?>

                                <?php
                                $idExamenAnterior =
                                    (int)$muestraAnterior['id_examen'];
                                ?>


                                <tr
                                    id="muestraAnterior-<?= $idExamenAnterior ?>"
                                    class="fila-muestra-anterior"
                                >


                                    <!-- =================================
                                         EXAMEN
                                    ================================== -->

                                    <td>

                                        <div class="fw-semibold">

                                            #<?= e(
                                                $idExamenAnterior
                                            ) ?>

                                        </div>


                                        <?php if (!empty($muestraAnterior['codigo_cups'])): ?>

                                            <small class="text-muted">

                                                <?= e(
                                                    $muestraAnterior['codigo_cups']
                                                ) ?>

                                            </small>

                                        <?php endif; ?>

                                    </td>


                                    <!-- =================================
                                         PACIENTE
                                    ================================== -->

                                    <td>

                                        <div class="fw-semibold">

                                            <?= e(
                                                $muestraAnterior['paciente_nombre']
                                            ) ?>

                                        </div>

                                    </td>


                                    <!-- =================================
                                         IDENTIFICACIÓN
                                    ================================== -->

                                    <td>

                                        <?= e(
                                            $muestraAnterior['tipo_identificacion']
                                        ) ?>

                                        -

                                        <?= e(
                                            $muestraAnterior['identificacion']
                                        ) ?>

                                    </td>


                                    <!-- =================================
                                         FECHA
                                    ================================== -->

                                    <td>

                                        <?php if (!empty($muestraAnterior['fecha_examen'])): ?>

                                            <?php
                                            $fechaAnterior = strtotime(
                                                $muestraAnterior['fecha_examen']
                                            );
                                            ?>


                                            <div class="fw-semibold">

                                                <?= e(
                                                    date(
                                                        'd/m/Y',
                                                        $fechaAnterior
                                                    )
                                                ) ?>

                                            </div>


                                            <small class="text-muted">

                                                <?= e(
                                                    date(
                                                        'H:i',
                                                        $fechaAnterior
                                                    )
                                                ) ?>

                                            </small>

                                        <?php else: ?>

                                            <span class="text-muted">
                                                —
                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- =================================
                                         CUPS
                                    ================================== -->

                                    <td>

                                        <?php if (!empty($muestraAnterior['codigo_cups'])): ?>

                                            <div class="fw-semibold">

                                                <?= e(
                                                    $muestraAnterior['codigo_cups']
                                                ) ?>

                                            </div>

                                        <?php endif; ?>


                                        <?php if (!empty($muestraAnterior['nombre_cups'])): ?>

                                            <small class="text-muted">

                                                <?= e(
                                                    $muestraAnterior['nombre_cups']
                                                ) ?>

                                            </small>

                                        <?php endif; ?>

                                    </td>


                                    <!-- =================================
                                         CONTRATO
                                    ================================== -->

                                    <td>

                                        <?php if (!empty($muestraAnterior['contrato_nombre'])): ?>

                                            <?= e(
                                                $muestraAnterior['contrato_nombre']
                                            ) ?>

                                        <?php else: ?>

                                            <span class="text-muted">
                                                —
                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- =================================
                                         AUTORIZACIÓN
                                    ================================== -->

                                    <td>

                                        <?php if (!empty($muestraAnterior['autorizacion'])): ?>

                                            <?= e(
                                                $muestraAnterior['autorizacion']
                                            ) ?>

                                        <?php else: ?>

                                            <span class="text-muted">
                                                —
                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- =================================
                                         ACCIÓN
                                    ================================== -->

                                    <td class="text-center">

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-success"
                                            onclick="confirmarMuestra(<?= $idExamenAnterior ?>)"
                                            title="Confirmar toma de muestra"
                                        >

                                            <i class="bi bi-check-circle me-1"></i>

                                            Confirmar

                                        </button>

                                    </td>


                                </tr>


                            <?php endforeach; ?>


                        </tbody>

                    </table>

                </div>


                <!-- =================================================
                     SIN RESULTADOS DE BÚSQUEDA DEL MODAL
                ================================================== -->

                <div
                    id="sinResultadosAnteriores"
                    class="text-center py-5 px-3 d-none"
                >

                    <div class="mb-3">

                        <i
                            class="bi bi-search"
                            style="font-size: 3rem;"
                        ></i>

                    </div>


                    <h5 class="fw-semibold">

                        No se encontraron exámenes

                    </h5>


                    <p class="text-muted mb-0">

                        No existen pendientes que coincidan con la búsqueda.

                    </p>

                </div>


                <!-- =================================================
                     MENSAJE CUANDO SE TERMINEN LOS ANTERIORES
                ================================================== -->

                <div
                    id="sinMuestrasAnteriores"
                    class="text-center py-5 d-none"
                >

                    <div class="mb-3">

                        <i
                            class="bi bi-check-circle text-success"
                            style="font-size: 3rem;"
                        ></i>

                    </div>


                    <h5 class="fw-semibold">

                        No hay pendientes de días anteriores

                    </h5>


                    <p class="text-muted mb-0">

                        Todas las muestras anteriores han sido procesadas.

                    </p>

                </div>


                <!-- =================================================
                     PAGINACIÓN DEL MODAL
                ================================================== -->

                <div
                    class="d-flex flex-column flex-md-row justify-content-between align-items-center p-3 border-top mt-3"
                    id="contenedorPaginacionAnteriores"
                >

                    <div class="mb-2 mb-md-0">

                        <label
                            for="registrosPorPaginaAnteriores"
                            class="form-label mb-0 me-2"
                        >
                            Mostrar:
                        </label>


                        <select
                            id="registrosPorPaginaAnteriores"
                            class="form-select d-inline-block"
                            style="width:auto;"
                        >

                            <option value="10">
                                10
                            </option>

                            <option value="20">
                                20
                            </option>

                            <option value="40" selected>
                                40
                            </option>

                            <option value="80">
                                80
                            </option>

                            <option value="todos">
                                Todos
                            </option>

                        </select>

                    </div>


                    <div>

                        <nav aria-label="Paginación de pendientes anteriores">

                            <ul
                                class="pagination mb-0"
                                id="paginacionMuestrasAnteriores"
                            ></ul>

                        </nav>

                    </div>

                </div>


            </div>


            <!-- =====================================================
                 PIE DEL MODAL
            ====================================================== -->

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal"
                >

                    <i class="bi bi-x-lg me-1"></i>

                    Cerrar

                </button>

            </div>


        </div>

    </div>

</div>

<?php endif; ?>



<!-- =================================================================
     JAVASCRIPT
================================================================== -->

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {


        /*
        |--------------------------------------------------------------------------
        | ELEMENTOS PRINCIPALES
        |--------------------------------------------------------------------------
        */

        const buscador =
            document.getElementById(
                'buscarMuestras'
            );


        const limpiar =
            document.getElementById(
                'limpiarBusqueda'
            );


        const tabla =
            document.getElementById(
                'tablaMuestras'
            );


        const contador =
            document.getElementById(
                'contadorMuestras'
            );


        const sinResultados =
            document.getElementById(
                'sinResultados'
            );


        const registrosPorPagina =
            document.getElementById(
                'registrosPorPagina'
            );


        const paginacion =
            document.getElementById(
                'paginacionMuestras'
            );


        /*
        |--------------------------------------------------------------------------
        | VARIABLES DE PAGINACIÓN
        |--------------------------------------------------------------------------
        */

        let paginaActual = 1;

        let registrosPagina = 10;


        /*
        |--------------------------------------------------------------------------
        | FUNCIÓN PARA OBTENER FILAS PRINCIPALES
        |--------------------------------------------------------------------------
        */

        function obtenerFilasPrincipales() {

            if (!tabla) {
                return [];
            }


            return Array.from(
                tabla.querySelectorAll(
                    'tbody tr.fila-muestra'
                )
            );

        }


        /*
        |--------------------------------------------------------------------------
        | NORMALIZAR TEXTO
        |--------------------------------------------------------------------------
        */

        function normalizarTexto(texto) {

            return texto
                .toLowerCase()
                .normalize('NFD')
                .replace(
                    /[\u0300-\u036f]/g,
                    ''
                );

        }


        /*
        |--------------------------------------------------------------------------
        | ACTUALIZAR CONTADOR
        |--------------------------------------------------------------------------
        */

        function actualizarContador(cantidad) {

            if (contador) {

                contador.textContent =
                    cantidad;

            }

        }


        /*
        |--------------------------------------------------------------------------
        | APLICAR BÚSQUEDA Y PAGINACIÓN
        |--------------------------------------------------------------------------
        */

        function actualizarTabla() {

            const filas =
                obtenerFilasPrincipales();


            if (filas.length === 0) {

                if (paginacion) {
                    paginacion.innerHTML = '';
                }

                return;

            }


            const texto =
                buscador
                    ? normalizarTexto(
                        buscador.value.trim()
                    )
                    : '';


            const filasFiltradas =
                filas.filter(
                    function (fila) {

                        const contenido =
                            normalizarTexto(
                                fila.textContent
                            );


                        return contenido.includes(
                            texto
                        );

                    }
                );


            actualizarContador(
                filasFiltradas.length
            );


            if (sinResultados) {

                if (
                    filasFiltradas.length === 0 &&
                    texto !== ''
                ) {

                    sinResultados.classList.remove(
                        'd-none'
                    );

                } else {

                    sinResultados.classList.add(
                        'd-none'
                    );

                }

            }


            filas.forEach(
                function (fila) {

                    fila.style.display =
                        'none';

                }
            );


            if (filasFiltradas.length === 0) {

                if (paginacion) {
                    paginacion.innerHTML = '';
                }

                return;

            }


            let totalPaginas = 1;


            if (registrosPagina !== 'todos') {

                totalPaginas =
                    Math.ceil(
                        filasFiltradas.length /
                        parseInt(registrosPagina)
                    );


                if (paginaActual > totalPaginas) {

                    paginaActual =
                        totalPaginas;

                }

            }


            let inicio = 0;

            let fin =
                filasFiltradas.length;


            if (registrosPagina !== 'todos') {

                inicio =
                    (
                        paginaActual - 1
                    ) *
                    parseInt(
                        registrosPagina
                    );


                fin =
                    inicio +
                    parseInt(
                        registrosPagina
                    );

            }


            filasFiltradas
                .slice(
                    inicio,
                    fin
                )
                .forEach(
                    function (fila) {

                        fila.style.display =
                            '';

                    }
                );


            construirPaginacion(
                totalPaginas
            );

        }


        /*
        |--------------------------------------------------------------------------
        | CONSTRUIR PAGINACIÓN
        |--------------------------------------------------------------------------
        */

        function construirPaginacion(
            totalPaginas
        ) {

            if (!paginacion) {
                return;
            }


            paginacion.innerHTML = '';


            if (
                registrosPagina === 'todos' ||
                totalPaginas <= 1
            ) {

                return;

            }


            const liAnterior =
                document.createElement(
                    'li'
                );


            liAnterior.className =
                'page-item' +
                (
                    paginaActual === 1
                        ? ' disabled'
                        : ''
                );


            liAnterior.innerHTML =
                `
                    <button
                        type="button"
                        class="page-link"
                        ${paginaActual === 1 ? 'disabled' : ''}
                    >
                        <i class="bi bi-chevron-left"></i>
                    </button>
                `;


            liAnterior
                .querySelector('button')
                .addEventListener(
                    'click',
                    function () {

                        if (
                            paginaActual > 1
                        ) {

                            paginaActual--;

                            actualizarTabla();

                        }

                    }
                );


            paginacion.appendChild(
                liAnterior
            );


            for (
                let i = 1;
                i <= totalPaginas;
                i++
            ) {

                const li =
                    document.createElement(
                        'li'
                    );


                li.className =
                    'page-item' +
                    (
                        i === paginaActual
                            ? ' active'
                            : ''
                    );


                li.innerHTML =
                    `
                        <button
                            type="button"
                            class="page-link"
                        >
                            ${i}
                        </button>
                    `;


                li
                    .querySelector('button')
                    .addEventListener(
                        'click',
                        function () {

                            paginaActual =
                                i;

                            actualizarTabla();

                        }
                    );


                paginacion.appendChild(
                    li
                );

            }


            const liSiguiente =
                document.createElement(
                    'li'
                );


            liSiguiente.className =
                'page-item' +
                (
                    paginaActual === totalPaginas
                        ? ' disabled'
                        : ''
                );


            liSiguiente.innerHTML =
                `
                    <button
                        type="button"
                        class="page-link"
                        ${paginaActual === totalPaginas ? 'disabled' : ''}
                    >
                        <i class="bi bi-chevron-right"></i>
                    </button>
                `;


            liSiguiente
                .querySelector('button')
                .addEventListener(
                    'click',
                    function () {

                        if (
                            paginaActual <
                            totalPaginas
                        ) {

                            paginaActual++;

                            actualizarTabla();

                        }

                    }
                );


            paginacion.appendChild(
                liSiguiente
            );

        }


        /*
        |--------------------------------------------------------------------------
        | BUSCAR
        |--------------------------------------------------------------------------
        */

        if (buscador) {

            buscador.addEventListener(
                'input',
                function () {

                    paginaActual = 1;

                    actualizarTabla();

                }
            );

        }


        /*
        |--------------------------------------------------------------------------
        | LIMPIAR BÚSQUEDA
        |--------------------------------------------------------------------------
        */

        if (limpiar) {

            limpiar.addEventListener(
                'click',
                function () {

                    if (buscador) {

                        buscador.value = '';

                        paginaActual = 1;

                        actualizarTabla();

                        buscador.focus();

                    }

                }
            );

        }


        /*
        |--------------------------------------------------------------------------
        | CAMBIAR REGISTROS POR PÁGINA
        |--------------------------------------------------------------------------
        */

        if (registrosPorPagina) {

            registrosPorPagina.addEventListener(
                'change',
                function () {

                    registrosPagina =
                        this.value;

                    paginaActual = 1;

                    actualizarTabla();

                }
            );

        }


        /*
        |--------------------------------------------------------------------------
        | ELEMENTOS DEL MODAL
        |--------------------------------------------------------------------------
        */

        const buscadorAnteriores =
            document.getElementById(
                'buscarMuestrasAnteriores'
            );


        const limpiarAnteriores =
            document.getElementById(
                'limpiarBusquedaAnteriores'
            );


        const tablaAnteriores =
            document.getElementById(
                'tablaMuestrasAnteriores'
            );


        const registrosPorPaginaAnteriores =
            document.getElementById(
                'registrosPorPaginaAnteriores'
            );


        const paginacionAnteriores =
            document.getElementById(
                'paginacionMuestrasAnteriores'
            );


        const sinResultadosAnteriores =
            document.getElementById(
                'sinResultadosAnteriores'
            );


        const contenedorPaginacionAnteriores =
            document.getElementById(
                'contenedorPaginacionAnteriores'
            );


        /*
        |--------------------------------------------------------------------------
        | VARIABLES DE PAGINACIÓN DEL MODAL
        |--------------------------------------------------------------------------
        */

        let paginaActualAnteriores = 1;

        let registrosPaginaAnteriores = '40';


        /*
        |--------------------------------------------------------------------------
        | OBTENER FILAS DEL MODAL
        |--------------------------------------------------------------------------
        */

        function obtenerFilasAnteriores() {

            if (!tablaAnteriores) {

                return [];

            }


            return Array.from(
                tablaAnteriores.querySelectorAll(
                    'tbody tr.fila-muestra-anterior'
                )
            );

        }


        /*
        |--------------------------------------------------------------------------
        | ACTUALIZAR TABLA DEL MODAL
        |--------------------------------------------------------------------------
        */

        function actualizarTablaAnteriores() {

            const filas =
                obtenerFilasAnteriores();


            if (filas.length === 0) {

                if (paginacionAnteriores) {

                    paginacionAnteriores.innerHTML =
                        '';

                }


                if (contenedorPaginacionAnteriores) {

                    contenedorPaginacionAnteriores
                        .classList
                        .add('d-none');

                }


                if (sinResultadosAnteriores) {

                    sinResultadosAnteriores
                        .classList
                        .add('d-none');

                }


                return;

            }


            if (contenedorPaginacionAnteriores) {

                contenedorPaginacionAnteriores
                    .classList
                    .remove('d-none');

            }


            const texto =
                buscadorAnteriores
                    ? normalizarTexto(
                        buscadorAnteriores.value.trim()
                    )
                    : '';


            const filasFiltradas =
                filas.filter(
                    function (fila) {

                        const contenido =
                            normalizarTexto(
                                fila.textContent
                            );


                        return contenido.includes(
                            texto
                        );

                    }
                );


            filas.forEach(
                function (fila) {

                    fila.style.display =
                        'none';

                }
            );


            if (
                filasFiltradas.length === 0
            ) {

                if (sinResultadosAnteriores) {

                    sinResultadosAnteriores
                        .classList
                        .remove('d-none');

                }


                if (paginacionAnteriores) {

                    paginacionAnteriores.innerHTML =
                        '';

                }


                return;

            }


            if (sinResultadosAnteriores) {

                sinResultadosAnteriores
                    .classList
                    .add('d-none');

            }


            let totalPaginas = 1;


            if (
                registrosPaginaAnteriores !== 'todos'
            ) {

                totalPaginas =
                    Math.ceil(
                        filasFiltradas.length /
                        parseInt(
                            registrosPaginaAnteriores
                        )
                    );


                if (
                    paginaActualAnteriores >
                    totalPaginas
                ) {

                    paginaActualAnteriores =
                        totalPaginas;

                }

            }


            let inicio = 0;

            let fin =
                filasFiltradas.length;


            if (
                registrosPaginaAnteriores !== 'todos'
            ) {

                inicio =
                    (
                        paginaActualAnteriores - 1
                    ) *
                    parseInt(
                        registrosPaginaAnteriores
                    );


                fin =
                    inicio +
                    parseInt(
                        registrosPaginaAnteriores
                    );

            }


            filasFiltradas
                .slice(
                    inicio,
                    fin
                )
                .forEach(
                    function (fila) {

                        fila.style.display =
                            '';

                    }
                );


            construirPaginacionAnteriores(
                totalPaginas
            );

        }


        /*
        |--------------------------------------------------------------------------
        | CONSTRUIR PAGINACIÓN DEL MODAL
        |--------------------------------------------------------------------------
        */

        function construirPaginacionAnteriores(
            totalPaginas
        ) {

            if (!paginacionAnteriores) {

                return;

            }


            paginacionAnteriores.innerHTML =
                '';


            if (
                registrosPaginaAnteriores ===
                'todos' ||
                totalPaginas <= 1
            ) {

                return;

            }


            const liAnterior =
                document.createElement(
                    'li'
                );


            liAnterior.className =
                'page-item' +
                (
                    paginaActualAnteriores === 1
                        ? ' disabled'
                        : ''
                );


            liAnterior.innerHTML =
                `
                    <button
                        type="button"
                        class="page-link"
                        ${paginaActualAnteriores === 1 ? 'disabled' : ''}
                    >
                        <i class="bi bi-chevron-left"></i>
                    </button>
                `;


            liAnterior
                .querySelector('button')
                .addEventListener(
                    'click',
                    function () {

                        if (
                            paginaActualAnteriores > 1
                        ) {

                            paginaActualAnteriores--;

                            actualizarTablaAnteriores();

                        }

                    }
                );


            paginacionAnteriores.appendChild(
                liAnterior
            );


            for (
                let i = 1;
                i <= totalPaginas;
                i++
            ) {

                const li =
                    document.createElement(
                        'li'
                    );


                li.className =
                    'page-item' +
                    (
                        i === paginaActualAnteriores
                            ? ' active'
                            : ''
                    );


                li.innerHTML =
                    `
                        <button
                            type="button"
                            class="page-link"
                        >
                            ${i}
                        </button>
                    `;


                li
                    .querySelector('button')
                    .addEventListener(
                        'click',
                        function () {

                            paginaActualAnteriores =
                                i;

                            actualizarTablaAnteriores();

                        }
                    );


                paginacionAnteriores.appendChild(
                    li
                );

            }


            const liSiguiente =
                document.createElement(
                    'li'
                );


            liSiguiente.className =
                'page-item' +
                (
                    paginaActualAnteriores ===
                    totalPaginas
                        ? ' disabled'
                        : ''
                );


            liSiguiente.innerHTML =
                `
                    <button
                        type="button"
                        class="page-link"
                        ${
                            paginaActualAnteriores ===
                            totalPaginas
                                ? 'disabled'
                                : ''
                        }
                    >
                        <i class="bi bi-chevron-right"></i>
                    </button>
                `;


            liSiguiente
                .querySelector('button')
                .addEventListener(
                    'click',
                    function () {

                        if (
                            paginaActualAnteriores <
                            totalPaginas
                        ) {

                            paginaActualAnteriores++;

                            actualizarTablaAnteriores();

                        }

                    }
                );


            paginacionAnteriores.appendChild(
                liSiguiente
            );

        }


        /*
        |--------------------------------------------------------------------------
        | BUSCAR EN PENDIENTES ANTERIORES
        |--------------------------------------------------------------------------
        */

        if (buscadorAnteriores) {

            buscadorAnteriores.addEventListener(
                'input',
                function () {

                    paginaActualAnteriores =
                        1;

                    actualizarTablaAnteriores();

                }
            );

        }


        /*
        |--------------------------------------------------------------------------
        | LIMPIAR BÚSQUEDA DE ANTERIORES
        |--------------------------------------------------------------------------
        */

        if (limpiarAnteriores) {

            limpiarAnteriores.addEventListener(
                'click',
                function () {

                    if (buscadorAnteriores) {

                        buscadorAnteriores.value =
                            '';

                        paginaActualAnteriores =
                            1;

                        actualizarTablaAnteriores();

                        buscadorAnteriores.focus();

                    }

                }
            );

        }


        /*
        |--------------------------------------------------------------------------
        | CAMBIAR REGISTROS POR PÁGINA DEL MODAL
        |--------------------------------------------------------------------------
        */

        if (registrosPorPaginaAnteriores) {

            registrosPorPaginaAnteriores.addEventListener(
                'change',
                function () {

                    registrosPaginaAnteriores =
                        this.value;

                    paginaActualAnteriores =
                        1;

                    actualizarTablaAnteriores();

                }
            );

        }


        /*
        |--------------------------------------------------------------------------
        | CONTADOR DE ANTERIORES
        |--------------------------------------------------------------------------
        */

        function actualizarContadorAnteriores() {

            const filas =
                document.querySelectorAll(
                    '#tablaMuestrasAnteriores tbody tr.fila-muestra-anterior'
                );


            const cantidad =
                filas.length;


            const contadorModal =
                document.getElementById(
                    'contadorModalAnteriores'
                );


            if (contadorModal) {

                contadorModal.textContent =
                    cantidad;

            }


            const contadorBoton =
                document.getElementById(
                    'contadorMuestrasAnteriores'
                );


            if (contadorBoton) {

                contadorBoton.textContent =
                    cantidad;

            }


            const sinAnteriores =
                document.getElementById(
                    'sinMuestrasAnteriores'
                );


            const tablaAnterioresElemento =
                document.getElementById(
                    'tablaMuestrasAnteriores'
                );


            if (cantidad === 0) {

                if (tablaAnterioresElemento) {

                    tablaAnterioresElemento
                        .classList
                        .add('d-none');

                }


                if (sinAnteriores) {

                    sinAnteriores
                        .classList
                        .remove('d-none');

                }


                const boton =
                    document.querySelector(
                        '.btn-pendientes-anteriores'
                    );


                if (boton) {

                    boton.classList.add(
                        'd-none'
                    );

                }


                if (contenedorPaginacionAnteriores) {

                    contenedorPaginacionAnteriores
                        .classList
                        .add('d-none');

                }

            } else {

                if (tablaAnterioresElemento) {

                    tablaAnterioresElemento
                        .classList
                        .remove('d-none');

                }


                if (sinAnteriores) {

                    sinAnteriores
                        .classList
                        .add('d-none');

                }


                if (contenedorPaginacionAnteriores) {

                    contenedorPaginacionAnteriores
                        .classList
                        .remove('d-none');

                }

            }


            actualizarTablaAnteriores();

        }


        /*
        |--------------------------------------------------------------------------
        | MENSAJE NO INTRUSIVO
        |--------------------------------------------------------------------------
        |
        | Sustituye confirm() y alert().
        |
        | El usuario no tiene que hacer un segundo clic.
        |--------------------------------------------------------------------------
        */

        function mostrarMensajeMuestra(
            mensaje,
            tipo
        ) {


            let contenedor =
                document.getElementById(
                    'mensajeConfirmacionMuestra'
                );


            if (!contenedor) {


                contenedor =
                    document.createElement(
                        'div'
                    );


                contenedor.id =
                    'mensajeConfirmacionMuestra';


                contenedor.className =
                    'position-fixed top-0 end-0 p-3';


                contenedor.style.zIndex =
                    '9999';


                document.body.appendChild(
                    contenedor
                );

            }


            const icono =
                tipo === 'success'
                    ? 'bi-check-circle-fill'
                    : 'bi-exclamation-triangle-fill';


            contenedor.innerHTML =
                `
                    <div
                        class="alert alert-${tipo} shadow-sm mb-0"
                        role="alert"
                    >

                        <i
                            class="
                                bi
                                ${icono}
                                me-1
                            "
                        ></i>

                        ${mensaje}

                    </div>
                `;


            /*
            |--------------------------------------------------------------------------
            | DESAPARECER AUTOMÁTICAMENTE
            |--------------------------------------------------------------------------
            */

            setTimeout(
                function () {

                    if (contenedor) {

                        contenedor.innerHTML =
                            '';

                    }

                },
                1800
            );

        }


        /*
        |--------------------------------------------------------------------------
        | CONFIRMAR TOMA DE MUESTRA
        |--------------------------------------------------------------------------
        |
        | IMPORTANTE:
        |
        | Ya NO utilizamos:
        |
        | window.confirm()
        |
        | ni:
        |
        | alert()
        |
        | Por lo tanto:
        |
        | UN SOLO CLIC
        |       ↓
        | PROCESAR
        |       ↓
        | DESAPARECER
        |--------------------------------------------------------------------------
        */

        window.confirmarMuestra =
            function (idExamen) {


                if (!idExamen) {

                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | BUSCAR BOTONES DEL EXAMEN
                |--------------------------------------------------------------------------
                |
                | Puede existir un botón en la tabla principal y otro
                | en el modal de pendientes anteriores.
                |--------------------------------------------------------------------------
                */

                const botones =
                    document.querySelectorAll(
                        'button[onclick="confirmarMuestra(' +
                        idExamen +
                        ')"]'
                    );


                /*
                |--------------------------------------------------------------------------
                | EVITAR DOBLE CLIC
                |--------------------------------------------------------------------------
                */

                botones.forEach(
                    function (boton) {

                        boton.disabled =
                            true;


                        boton.dataset.textoOriginal =
                            boton.innerHTML;


                        boton.innerHTML =
                            `
                                <span
                                    class="spinner-border spinner-border-sm me-1"
                                    role="status"
                                    aria-hidden="true"
                                ></span>

                                Procesando...
                            `;

                    }
                );


                /*
                |--------------------------------------------------------------------------
                | DATOS
                |--------------------------------------------------------------------------
                */

                const datos =
                    new FormData();


                datos.append(
                    'id_examen',
                    idExamen
                );


                /*
                |--------------------------------------------------------------------------
                | ENVIAR AJAX
                |--------------------------------------------------------------------------
                */

                fetch(
                    'index.php?controller=Muestra&action=confirmar',
                    {
                        method: 'POST',
                        body: datos
                    }
                )
                .then(
                    function (respuesta) {

                        if (!respuesta.ok) {

                            throw new Error(
                                'HTTP ' +
                                respuesta.status
                            );

                        }


                        return respuesta.json();

                    }
                )
                .then(
                    function (resultado) {


                        /*
                        |--------------------------------------------------------------------------
                        | VALIDAR RESPUESTA DEL SERVIDOR
                        |--------------------------------------------------------------------------
                        */

                        if (!resultado.success) {


                            /*
                            |------------------------------------------------------------------
                            | RESTAURAR BOTONES
                            |------------------------------------------------------------------
                            */

                            botones.forEach(
                                function (boton) {

                                    boton.disabled =
                                        false;

                                    boton.innerHTML =
                                        boton.dataset
                                            .textoOriginal;

                                }
                            );


                            /*
                            |------------------------------------------------------------------
                            | MOSTRAR ERROR SIN ALERT
                            |------------------------------------------------------------------
                            */

                            mostrarMensajeMuestra(
                                resultado.message ||
                                'No fue posible confirmar la toma de muestra.',
                                'danger'
                            );


                            return;

                        }


                        /*
                        |--------------------------------------------------------------------------
                        | BUSCAR FILA PRINCIPAL
                        |--------------------------------------------------------------------------
                        */

                        const filaPrincipal =
                            document.getElementById(
                                'muestra-' +
                                idExamen
                            );


                        /*
                        |--------------------------------------------------------------------------
                        | BUSCAR FILA DEL MODAL
                        |--------------------------------------------------------------------------
                        */

                        const filaAnterior =
                            document.getElementById(
                                'muestraAnterior-' +
                                idExamen
                            );


                        /*
                        |--------------------------------------------------------------------------
                        | ELIMINAR FILA PRINCIPAL
                        |--------------------------------------------------------------------------
                        */

                        if (filaPrincipal) {

                            filaPrincipal.remove();

                        }


                        /*
                        |--------------------------------------------------------------------------
                        | ELIMINAR FILA DEL MODAL
                        |--------------------------------------------------------------------------
                        */

                        if (filaAnterior) {

                            filaAnterior.remove();

                        }


                        /*
                        |--------------------------------------------------------------------------
                        | ACTUALIZAR TABLA PRINCIPAL
                        |--------------------------------------------------------------------------
                        */

                        actualizarTabla();


                        /*
                        |--------------------------------------------------------------------------
                        | ACTUALIZAR CONTADOR DE ANTERIORES
                        |--------------------------------------------------------------------------
                        */

                        actualizarContadorAnteriores();


                        /*
                        |--------------------------------------------------------------------------
                        | VERIFICAR SI QUEDAN MUESTRAS PRINCIPALES
                        |--------------------------------------------------------------------------
                        */

                        const filasRestantes =
                            obtenerFilasPrincipales();


                        if (
                            filasRestantes.length === 0
                        ) {

                            const tarjeta =
                                document.getElementById(
                                    'sinMuestras'
                                );


                            if (tarjeta) {

                                tarjeta.classList.remove(
                                    'd-none'
                                );

                            }

                        }


                        /*
                        |--------------------------------------------------------------------------
                        | MENSAJE DE ÉXITO
                        |--------------------------------------------------------------------------
                        |
                        | No se utiliza alert().
                        |
                        | El mensaje aparece brevemente arriba a la derecha
                        | y desaparece automáticamente.
                        |--------------------------------------------------------------------------
                        */

                        mostrarMensajeMuestra(
                            resultado.message ||
                            'La toma de muestra fue confirmada correctamente.',
                            'success'
                        );

                    }
                )
                .catch(
                    function (error) {


                        console.error(
                            error
                        );


                        /*
                        |--------------------------------------------------------------------------
                        | RESTAURAR BOTONES
                        |--------------------------------------------------------------------------
                        */

                        botones.forEach(
                            function (boton) {

                                boton.disabled =
                                    false;

                                boton.innerHTML =
                                    boton.dataset
                                        .textoOriginal;

                            }
                        );


                        /*
                        |--------------------------------------------------------------------------
                        | ERROR SIN ALERT
                        |--------------------------------------------------------------------------
                        */

                        mostrarMensajeMuestra(
                            'Ocurrió un error al confirmar la toma de muestra.',
                            'danger'
                        );

                    }
                );

            };


        /*
        |--------------------------------------------------------------------------
        | INICIALIZAR
        |--------------------------------------------------------------------------
        */

        actualizarTabla();

        actualizarContadorAnteriores();

    }
);

</script>


<?php

require_once __DIR__ . '/../layout/footer.php';

?>