<?php
require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/navbar.php';

$facturaCerrada =
    (($factura['estado'] ?? '') === 'Pagado');
?>

<style>
    /* =========================================================
       PANEL DE FACTURACIÓN
       ========================================================= */

    .factura-page {
        font-size: 0.88rem;
    }

    .factura-header {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border: 1px solid #e9ecef;
        border-radius: 12px;
    }

    .factura-dato {
        border: 1px solid #e9ecef;
        border-radius: 9px;
        padding: 8px 10px;
        height: 100%;
        background: #fff;
    }

    .factura-dato small {
        font-size: 0.67rem;
        color: #6c757d;
        display: block;
        margin-bottom: 2px;
    }

    .factura-dato .valor {
        font-weight: 600;
        color: #212529;
        font-size: 0.76rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .factura-total {
        background: #f8f9fa;
        border-radius: 9px;
        padding: 7px 13px;
        border: 1px solid #e9ecef;
        min-width: 135px;
    }

    .factura-total small {
        font-size: 0.67rem;
    }

    .factura-total .total-valor {
        font-size: 1rem !important;
    }

    /* =========================================================
       PANEL PRINCIPAL
       ========================================================= */

    .panel-facturacion {
        height: 500px;
        min-height: 500px;
        max-height: 500px;
    }

    .panel-card {
        height: 100%;
        border: 0;
        border-radius: 12px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .panel-card .card-header {
        flex: 0 0 auto;
        background: #fff;
        border-bottom: 1px solid #edf0f2;
        padding: 10px 13px;
    }

    .panel-card .card-header .fw-bold {
        font-size: 0.82rem;
    }

    .panel-card .card-header small {
        font-size: 0.68rem;
    }

    /* =========================================================
       CUERPOS CON SCROLL INTERNO
       ========================================================= */

    .procedimientos-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        overflow-x: hidden;
        background: #fff;
    }

    .busqueda-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        overflow-x: hidden;
        background: #fff;
    }

    /* =========================================================
       BUSCADOR
       ========================================================= */

    .buscador-principal {
        border-radius: 8px;
        padding: 8px 10px;
        font-size: 0.78rem;
        border: 1px solid #ced4da;
        height: 36px;
    }

    .buscador-principal:focus {
        box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.10);
        border-color: #86b7fe;
    }

    .busqueda-contenido {
        padding: 10px;
    }

    #estadoBusqueda {
        font-size: 0.68rem;
        margin-bottom: 8px !important;
    }

    /* =========================================================
       RESULTADOS
       ========================================================= */

    .resultado-procedimiento {
        border: 1px solid #edf0f2;
        border-radius: 8px;
        padding: 8px 9px;
        margin-bottom: 6px;
        transition: all 0.15s ease;
        background: #fff;
    }

    .resultado-procedimiento:hover {
        border-color: #b6d4fe;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }

    .resultado-cups {
        font-size: 0.64rem;
        font-weight: 600;
        color: #6c757d;
    }

    .resultado-nombre {
        font-size: 0.74rem;
        font-weight: 600;
        line-height: 1.25;
        margin-top: 2px;
    }

    .resultado-precio {
        font-size: 0.76rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .resultado-procedimiento small {
        font-size: 0.62rem;
    }

    .btn-agregar {
        min-width: 78px;
        border-radius: 6px;
        font-size: 0.68rem;
        padding: 5px 8px;
    }

    /* =========================================================
       PROCEDIMIENTOS AGREGADOS
       ========================================================= */

    .procedimiento-fila {
        border-bottom: 1px solid #edf0f2;
        padding: 9px 12px;
        transition: background 0.15s ease;
    }

    .procedimiento-fila:hover {
        background: #fafbfc;
    }

    .procedimiento-fila:last-child {
        border-bottom: 0;
    }

    .procedimiento-id {
        font-size: 0.64rem;
        color: #6c757d;
    }

    .procedimiento-nombre {
        font-size: 0.75rem;
        font-weight: 600;
        line-height: 1.25;
    }

    .procedimiento-precio {
        font-size: 0.75rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .estado-procedimiento {
        font-size: 0.62rem;
    }

    .btn-cambiar-estado {
        font-size: 0.65rem;
        padding: 4px 8px;
        border-radius: 6px;
        white-space: nowrap;
    }

    .procedimiento-fila small {
        font-size: 0.63rem;
    }

    /* =========================================================
       FACTURA CERRADA
       ========================================================= */

    .factura-cerrada {
        opacity: 0.78;
    }

    .aviso-factura-cerrada {
        font-size: 0.65rem;
    }

    /* =========================================================
       VACÍO
       ========================================================= */

    .vacio-panel {
        min-height: 220px;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    .vacio-panel i {
        font-size: 2.2rem !important;
    }

    .vacio-panel .fw-semibold {
        font-size: 0.78rem;
    }

    .vacio-panel small {
        font-size: 0.68rem;
    }

    /* =========================================================
       TOTAL
       ========================================================= */

    .total-footer {
        flex: 0 0 auto;
        border-top: 1px solid #e9ecef;
        background: #fff;
        padding: 8px 13px;
    }

    .total-footer .fw-semibold {
        font-size: 0.74rem;
    }

    .total-footer .fs-5 {
        font-size: 1rem !important;
    }

    .contador-procedimientos {
        font-size: 0.64rem;
        font-weight: 600;
        background: #f1f3f5;
        color: #495057;
        padding: 4px 8px;
        border-radius: 20px;
    }

    /* =========================================================
       MENSAJES
       ========================================================= */

    .mensaje-busqueda {
        padding: 25px 12px;
        text-align: center;
        color: #6c757d;
        font-size: 0.72rem;
    }

    .mensaje-busqueda i {
        font-size: 1.8rem !important;
    }

    .mensaje-busqueda .fw-semibold {
        font-size: 0.76rem;
    }

    .mensaje-busqueda small {
        font-size: 0.67rem;
    }

    .spinner-busqueda {
        width: 0.75rem;
        height: 0.75rem;
    }

    /* =========================================================
       BOTONES SUPERIORES
       ========================================================= */

    .acciones-factura .btn {
        font-size: 0.72rem;
        padding: 6px 9px;
    }

    .encabezado-factura h1 {
        font-size: 1rem;
    }

    .encabezado-factura small {
        font-size: 0.68rem;
    }

    /* =========================================================
       MODAL CAMBIAR ESTADO
       ========================================================= */

    .modal-estado-examen .modal-title {
        font-size: 0.9rem;
    }

    .modal-estado-examen .modal-body {
        font-size: 0.78rem;
    }

    .modal-estado-examen .form-label {
        font-size: 0.72rem;
        font-weight: 600;
    }

    .modal-estado-examen .form-select {
        font-size: 0.76rem;
    }

    .modal-estado-examen .modal-footer .btn {
        font-size: 0.72rem;
    }

    /* =========================================================
       SCROLLBARS
       ========================================================= */

    .procedimientos-body::-webkit-scrollbar,
    .busqueda-body::-webkit-scrollbar {
        width: 6px;
    }

    .procedimientos-body::-webkit-scrollbar-track,
    .busqueda-body::-webkit-scrollbar-track {
        background: #f8f9fa;
    }

    .procedimientos-body::-webkit-scrollbar-thumb,
    .busqueda-body::-webkit-scrollbar-thumb {
        background: #ced4da;
        border-radius: 10px;
    }

    /* =========================================================
       RESPONSIVE
       ========================================================= */

    @media (max-width: 991.98px) {

        .panel-facturacion {
            height: auto;
            max-height: none;
            min-height: 0;
        }

        .panel-card {
            height: 430px;
            margin-bottom: 12px;
        }

        .procedimientos-body,
        .busqueda-body {
            min-height: 0;
            max-height: none;
        }
    }

    @media (max-width: 767.98px) {

        .factura-total {
            margin-top: 5px;
        }

        .panel-facturacion {
            min-height: auto;
        }

        .resultado-procedimiento {
            padding: 8px;
        }

        .btn-agregar {
            min-width: 75px;
        }

        .acciones-factura {
            width: 100%;
        }

        .acciones-factura .btn {
            flex: 1;
        }

        .btn-cambiar-estado {
            font-size: 0.62rem;
            padding: 4px 6px;
        }
    }
</style>


<div class="container-fluid py-2 factura-page">

    <!-- =========================================================
         ENCABEZADO
         ========================================================= -->

    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-2 mb-2 encabezado-factura">

        <div>

            <div class="d-flex align-items-center gap-2">

                <h1 class="h4 mb-0 fw-bold">

                    <i class="bi bi-receipt-cutoff me-1"></i>

                    Generar Factura

                </h1>

                <span
                    class="badge bg-primary-subtle text-primary"
                    style="font-size: .65rem;"
                >
                    #<?= e($factura['id_factura']) ?>
                </span>

            </div>

            <small class="text-muted">

                <?php if ($facturaCerrada): ?>

                    Factura pagada y cerrada.

                <?php else: ?>

                    Agregue los procedimientos asociados al contrato.

                <?php endif; ?>

            </small>

        </div>


        <div class="d-flex align-items-center gap-2 acciones-factura">

            <div class="factura-total">

                <small class="text-muted d-block">

                    Total factura

                </small>

                <span
                    id="totalFactura"
                    class="total-valor fw-bold text-primary"
                >

                    $<?= number_format(
                        (float)($factura['total'] ?? 0),
                        0,
                        ',',
                        '.'
                    ) ?>

                </span>

            </div>


            <!-- =================================================
                 TERMINAR FACTURA
                 ================================================= -->

            <?php if (!$facturaCerrada): ?>

                <form
                    method="POST"
                    action="<?= url(
                        'index.php?controller=Factura&action=terminar'
                    ) ?>"
                    class="d-inline"
                    onsubmit="return confirmarTerminarFactura();"
                >

                    <input
                        type="hidden"
                        name="facturaId"
                        value="<?= e(
                            $factura['id_factura']
                        ) ?>"
                    >

                    <button
                        type="submit"
                        class="btn btn-success"
                        title="Terminar factura"
                    >

                        <i class="bi bi-check2-circle me-1"></i>

                        Terminar factura

                    </button>

                </form>

            <?php else: ?>

                <button
                    type="button"
                    class="btn btn-success"
                    disabled
                    title="Factura pagada y cerrada"
                >

                    <i class="bi bi-check2-circle me-1"></i>

                    Pagado

                </button>

            <?php endif; ?>


            <a
                href="<?= url('index.php?controller=Factura&action=index') ?>"
                class="btn btn-outline-secondary"
            >

                <i class="bi bi-arrow-left me-1"></i>

                Volver

            </a>

        </div>

    </div>


    <!-- =========================================================
         INFORMACIÓN COMPACTA
         ========================================================= -->

    <div class="factura-header p-2 mb-2">

        <div class="row g-1">

            <!-- FACTURA -->

            <div class="col-6 col-md-2">

                <div class="factura-dato">

                    <small>
                        Factura
                    </small>

                    <div class="valor">
                        #<?= e($factura['id_factura']) ?>
                    </div>

                </div>

            </div>


            <!-- AUTORIZACIÓN -->

            <div class="col-6 col-md-2">

                <div class="factura-dato">

                    <small>
                        Autorización
                    </small>

                    <div class="valor">
                        <?= e($factura['autorizacion'] ?? '') ?>
                    </div>

                </div>

            </div>


            <!-- IDENTIFICACIÓN -->

            <div class="col-6 col-md-2">

                <div class="factura-dato">

                    <small>
                        Identificación
                    </small>

                    <div class="valor">
                        <?= e($factura['documento'] ?? '') ?>
                    </div>

                </div>

            </div>


            <!-- PACIENTE -->

            <div class="col-6 col-md-3">

                <div class="factura-dato">

                    <small>
                        Paciente
                    </small>

                    <div class="valor">
                        <?= e($factura['paciente_nombre'] ?? '') ?>
                    </div>

                </div>

            </div>


            <!-- CONTRATO -->

            <div class="col-8 col-md-2">

                <div class="factura-dato">

                    <small>
                        Contrato
                    </small>

                    <div class="valor text-truncate">
                        <?= e($factura['nombre_contrato'] ?? '') ?>
                    </div>

                </div>

            </div>


            <!-- ESTADO -->

            <div class="col-4 col-md-1">

                <div class="factura-dato text-center">

                    <small>
                        Estado
                    </small>

                    <?php

                    $estado =
                        $factura['estado'] ??
                        '';

                    $claseEstado = match ($estado) {

                        'Pagado'
                            => 'bg-success',

                        'Anulado'
                            => 'bg-danger',

                        'Factura_Emitida'
                            => 'bg-primary',

                        'Pendiente_Pago'
                            => 'bg-warning text-dark',

                        'Cobro'
                            => 'bg-info text-dark',

                        default
                            => 'bg-secondary'

                    };

                    ?>

                    <span
                        class="badge <?= $claseEstado ?>"
                        style="font-size: .62rem;"
                    >

                        <?= e(
                            str_replace(
                                '_',
                                ' ',
                                $estado
                            )
                        ) ?>

                    </span>

                </div>

            </div>

        </div>

    </div>


    <!-- =========================================================
         PANEL PRINCIPAL
         ========================================================= -->

    <div class="row g-2 panel-facturacion">

        <!-- =====================================================
             COLUMNA IZQUIERDA
             ===================================================== -->

        <div class="col-lg-7 h-100">

            <div class="card shadow-sm panel-card">

                <div class="card-header">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <div class="fw-bold">

                                <i class="bi bi-list-check me-1"></i>

                                Procedimientos de la Factura

                            </div>

                            <small class="text-muted">

                                <?php if ($facturaCerrada): ?>

                                    Procedimientos registrados en la factura.

                                <?php else: ?>

                                    Procedimientos agregados

                                <?php endif; ?>

                            </small>

                        </div>


                        <span
                            class="contador-procedimientos"
                            id="contadorProcedimientos"
                        >

                            <?= count($examenes ?? []) ?>

                            <?= count($examenes ?? []) === 1
                                ? 'procedimiento'
                                : 'procedimientos'
                            ?>

                        </span>

                    </div>

                </div>


                <div class="procedimientos-body">

                    <?php if (!empty($examenes)): ?>

                        <?php foreach ($examenes as $examen): ?>

                            <div
                                class="procedimiento-fila <?= $facturaCerrada ? 'factura-cerrada' : '' ?>"
                                data-procedimiento-id="<?= e(
                                    $examen['procedimientoId'] ?? ''
                                ) ?>"
                            >

                                <div class="row align-items-center g-1">

                                    <!-- INFORMACIÓN -->

                                    <div class="col-12 col-md-6">

                                        <div class="procedimiento-id">

                                            ID:
                                            <?= e(
                                                $examen['procedimientoId'] ?? ''
                                            ) ?>

                                            <?php if (!empty($examen['codigo_cups'])): ?>

                                                <span class="ms-2">

                                                    CUPS:
                                                    <?= e(
                                                        $examen['codigo_cups']
                                                    ) ?>

                                                </span>

                                            <?php endif; ?>

                                        </div>


                                        <div class="procedimiento-nombre">

                                            <?= e(
                                                $examen['procedimiento_nombre']
                                                ?? $examen['nombre']
                                                ?? ''
                                            ) ?>

                                        </div>

                                    </div>


                                    <!-- CANTIDAD -->

                                    <div class="col-4 col-md-2 text-center">

                                        <small class="text-muted d-block">

                                            Cant.

                                        </small>

                                        <span
                                            class="fw-semibold"
                                            style="font-size:.73rem;"
                                        >

                                            <?= e(
                                                $examen['cantidad'] ?? 1
                                            ) ?>

                                        </span>

                                    </div>


                                    <!-- PRECIO -->

                                    <div class="col-5 col-md-2 text-md-end">

                                        <small class="text-muted d-block">

                                            Precio

                                        </small>

                                        <span class="procedimiento-precio">

                                            $<?= number_format(
                                                (float)(
                                                    $examen['precio_contrato']
                                                    ?? $examen['precio']
                                                    ?? 0
                                                ),
                                                0,
                                                ',',
                                                '.'
                                            ) ?>

                                        </span>

                                    </div>


                                    <!-- ELIMINAR -->

                                    <div class="col-3 col-md-2 text-end">

                                        <?php if (!$facturaCerrada): ?>

                                            <form
                                                method="POST"
                                                action="<?= url(
                                                    'index.php?controller=Factura&action=eliminarExamen'
                                                ) ?>"
                                                class="d-inline"
                                                onsubmit="return confirm('¿Está seguro de eliminar este procedimiento de la factura?');"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="facturaId"
                                                    value="<?= e(
                                                        $factura['id_factura']
                                                    ) ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="examenId"
                                                    value="<?= e(
                                                        $examen['id_examen']
                                                    ) ?>"
                                                >

                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Eliminar procedimiento"
                                                >

                                                    <i class="bi bi-trash"></i>

                                                </button>

                                            </form>

                                        <?php else: ?>

                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-secondary"
                                                disabled
                                                title="Factura pagada y cerrada"
                                            >

                                                <i class="bi bi-lock"></i>

                                            </button>

                                        <?php endif; ?>

                                    </div>

                                </div>


                                <!-- ESTADO DEL EXAMEN -->

                                <div class="mt-2 d-flex align-items-center justify-content-between gap-2">

                                    <small class="text-muted">

                                        Estado del examen

                                    </small>


                                    <?php

                                    /*
                                     * ESTADO AUTOMÁTICO DEL EXAMEN
                                     *
                                     * El modelo ya guarda:
                                     * En Toma de Muestra
                                     *
                                     * Si por alguna razón el valor llega vacío
                                     * a esta vista, se muestra igualmente el
                                     * estado inicial correcto.
                                     */

                                    $estadoExamen =
                                        trim(
                                            $examen['estado'] ?? ''
                                        );

                                    if ($estadoExamen === '') {

                                        $estadoExamen =
                                            'En Toma de Muestra';

                                    }

                                    $claseEstadoExamen = match (
                                        $estadoExamen
                                    ) {

                                        'Solicitado'
                                            => 'bg-secondary',

                                        'En Toma de Muestra'
                                            => 'bg-info text-dark',

                                        'En Proceso de Analisis'
                                            => 'bg-warning text-dark',

                                        default
                                            => 'bg-secondary'

                                    };

                                    ?>


                                    <div class="d-flex align-items-center gap-2">

                                        <span
                                            class="badge estado-procedimiento <?= $claseEstadoExamen ?>"
                                        >

                                            <?= e(
                                                $estadoExamen
                                            ) ?>

                                        </span>


                                        <?php if (!$facturaCerrada): ?>

                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-primary btn-cambiar-estado"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalCambiarEstado"
                                                data-id-examen="<?= e(
                                                    $examen['id_examen']
                                                ) ?>"
                                                data-nombre="<?= e(
                                                    $examen['procedimiento_nombre']
                                                    ?? $examen['nombre']
                                                    ?? ''
                                                ) ?>"
                                                data-estado="<?= e(
                                                    $estadoExamen
                                                ) ?>"
                                                title="Cambiar estado del examen"
                                            >

                                                <i class="bi bi-pencil-square me-1"></i>

                                                Cambiar estado

                                            </button>

                                        <?php else: ?>

                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-secondary btn-cambiar-estado"
                                                disabled
                                                title="Factura pagada y cerrada"
                                            >

                                                <i class="bi bi-lock me-1"></i>

                                                Bloqueado

                                            </button>

                                        <?php endif; ?>

                                    </div>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="vacio-panel">

                            <div class="text-muted px-4">

                                <i class="bi bi-clipboard-x"></i>

                                <div class="fw-semibold mt-2 mb-1">

                                    No hay procedimientos agregados

                                </div>

                                <small>

                                    Busque un procedimiento en el panel derecho
                                    y haga clic en <strong>Agregar</strong>.

                                </small>

                            </div>

                        </div>

                    <?php endif; ?>

                </div>


                <!-- TOTAL -->

                <div class="total-footer">

                    <div class="d-flex justify-content-between align-items-center">

                        <span class="text-muted fw-semibold">

                            Total factura

                        </span>

                        <span
                            class="fs-5 fw-bold text-primary"
                            id="totalFacturaInferior"
                        >

                            $<?= number_format(
                                (float)($factura['total'] ?? 0),
                                0,
                                ',',
                                '.'
                            ) ?>

                        </span>

                    </div>

                </div>

            </div>

        </div>


        <!-- =====================================================
             COLUMNA DERECHA
             ===================================================== -->

        <div class="col-lg-5 h-100">

            <div class="card shadow-sm panel-card">

                <div class="card-header">

                    <div class="fw-bold">

                        <i class="bi bi-search me-1"></i>

                        Buscar procedimiento

                    </div>

                    <small class="text-muted">

                        <?php if ($facturaCerrada): ?>

                            Factura pagada y cerrada.

                        <?php else: ?>

                            Busque por código CUPS o nombre.

                        <?php endif; ?>

                    </small>

                </div>


                <div class="busqueda-body">

                    <div class="busqueda-contenido">

                        <?php if ($facturaCerrada): ?>

                            <div class="mensaje-busqueda">

                                <i class="bi bi-lock"></i>

                                <div class="fw-semibold mt-2">

                                    Factura cerrada

                                </div>

                                <small>

                                    Esta factura se encuentra pagada.
                                    Para agregar nuevos exámenes se debe
                                    generar una nueva factura.

                                </small>

                            </div>

                        <?php else: ?>

                            <!-- BUSCADOR -->

                            <div class="input-group mb-1">

                                <span
                                    class="input-group-text bg-white"
                                    style="font-size:.75rem;"
                                >

                                    <i class="bi bi-search"></i>

                                </span>

                                <input
                                    type="text"
                                    id="buscarProcedimiento"
                                    class="form-control buscador-principal"
                                    placeholder="Escriba CUPS o nombre..."
                                    autocomplete="off"
                                    autofocus
                                >

                            </div>


                            <div
                                id="estadoBusqueda"
                                class="small text-muted"
                            >

                                Escriba para buscar.

                            </div>


                            <!-- RESULTADOS -->

                            <div id="resultadosProcedimientos">

                                <div class="mensaje-busqueda">

                                    <i class="bi bi-search"></i>

                                    <div class="fw-semibold mt-2">

                                        Buscar procedimiento

                                    </div>

                                    <small>

                                        Los resultados aparecerán aquí.

                                    </small>

                                </div>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- =============================================================
     MODAL CAMBIAR ESTADO DEL EXAMEN
     ============================================================= -->

<div
    class="modal fade modal-estado-examen"
    id="modalCambiarEstado"
    tabindex="-1"
    aria-labelledby="modalCambiarEstadoLabel"
    aria-hidden="true"
>

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <form
                method="POST"
                action="<?= url(
                    'index.php?controller=Factura&action=cambiarEstadoExamen'
                ) ?>"
            >

                <div class="modal-header">

                    <h5
                        class="modal-title"
                        id="modalCambiarEstadoLabel"
                    >

                        <i class="bi bi-arrow-repeat me-1"></i>

                        Cambiar estado del procedimiento

                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar"
                    ></button>

                </div>


                <div class="modal-body">

                    <input
                        type="hidden"
                        name="facturaId"
                        value="<?= e(
                            $factura['id_factura']
                        ) ?>"
                    >

                    <input
                        type="hidden"
                        name="examenId"
                        id="modalExamenId"
                        value=""
                    >


                    <div class="mb-3">

                        <label
                            class="form-label"
                            for="modalEstado"
                        >

                            Procedimiento

                        </label>

                        <div
                            id="modalNombreProcedimiento"
                            class="form-control bg-light"
                            style="font-size:.76rem;"
                        >

                            -

                        </div>

                    </div>


                    <div class="mb-2">

                        <label
                            class="form-label"
                            for="modalEstado"
                        >

                            Nuevo estado

                        </label>

                        <select
                            name="estado"
                            id="modalEstado"
                            class="form-select"
                            required
                        >

                            <option value="Solicitado">
                                Solicitado
                            </option>

                            <option value="En Toma de Muestra">
                                En Toma de Muestra
                            </option>

                            <option value="En Proceso de Analisis">
                                En Proceso de Analisis
                            </option>

                        </select>

                    </div>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-outline-secondary"
                        data-bs-dismiss="modal"
                    >

                        <i class="bi bi-x-lg me-1"></i>

                        Cancelar

                    </button>

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >

                        <i class="bi bi-check-lg me-1"></i>

                        Guardar cambio

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

    const facturaCerrada =
        <?= $facturaCerrada ? 'true' : 'false' ?>;


    /* =========================================================
       CONFIRMAR TERMINAR FACTURA
       ========================================================= */

    window.confirmarTerminarFactura = function () {

        return confirm(
            '¿Está seguro de terminar esta factura?\n\n' +
            'La factura pasará a estado Pagado y quedará cerrada. ' +
            'Después no podrá agregar ni eliminar procedimientos.'
        );

    };


    /* =========================================================
       MODAL CAMBIAR ESTADO
       ========================================================= */

    const botonesCambiarEstado =
        document.querySelectorAll(
            '.btn-cambiar-estado:not([disabled])'
        );


    const modalExamenId =
        document.getElementById(
            'modalExamenId'
        );


    const modalNombreProcedimiento =
        document.getElementById(
            'modalNombreProcedimiento'
        );


    const modalEstado =
        document.getElementById(
            'modalEstado'
        );


    botonesCambiarEstado.forEach(
        function (boton) {

            boton.addEventListener(
                'click',
                function () {

                    const idExamen =
                        this.dataset.idExamen || '';


                    const nombre =
                        this.dataset.nombre || '';


                    const estado =
                        this.dataset.estado ||
                        'En Toma de Muestra';


                    if (modalExamenId) {

                        modalExamenId.value =
                            idExamen;

                    }


                    if (modalNombreProcedimiento) {

                        modalNombreProcedimiento.textContent =
                            nombre || 'Procedimiento';

                    }


                    if (modalEstado) {

                        modalEstado.value =
                            estado;

                    }

                }
            );

        }
    );


    /*
    |--------------------------------------------------------------------------
    | SI ESTÁ PAGADA NO NECESITAMOS INICIALIZAR EL BUSCADOR
    |--------------------------------------------------------------------------
    */

    if (facturaCerrada) {
        return;
    }


    /* =========================================================
       ELEMENTOS
       ========================================================= */

    const buscarProcedimiento =
        document.getElementById(
            'buscarProcedimiento'
        );

    const resultadosProcedimientos =
        document.getElementById(
            'resultadosProcedimientos'
        );

    const estadoBusqueda =
        document.getElementById(
            'estadoBusqueda'
        );


    if (
        !buscarProcedimiento ||
        !resultadosProcedimientos ||
        !estadoBusqueda
    ) {
        return;
    }


    let temporizador = null;


    /* =========================================================
       BUSCAR PROCEDIMIENTOS
       ========================================================= */

    buscarProcedimiento.addEventListener(
        'input',
        function () {

            clearTimeout(
                temporizador
            );


            const buscar =
                this.value.trim();


            if (buscar.length === 0) {

                estadoBusqueda.textContent =
                    'Escriba para buscar.';


                resultadosProcedimientos.innerHTML = `

                    <div class="mensaje-busqueda">

                        <i class="bi bi-search"></i>

                        <div class="fw-semibold mt-2">

                            Buscar procedimiento

                        </div>

                        <small>

                            Los resultados aparecerán aquí.

                        </small>

                    </div>

                `;

                return;

            }


            if (buscar.length < 2) {

                estadoBusqueda.textContent =
                    'Escriba al menos 2 caracteres.';

                return;

            }


            temporizador =
                setTimeout(
                    function () {

                        estadoBusqueda.innerHTML = `

                            <span
                                class="spinner-border spinner-border-sm spinner-busqueda me-1"
                            ></span>

                            Buscando...

                        `;


                        resultadosProcedimientos.innerHTML = `

                            <div class="mensaje-busqueda">

                                <div
                                    class="spinner-border spinner-border-sm text-primary mb-2"
                                ></div>

                                <div>

                                    Buscando procedimientos...

                                </div>

                            </div>

                        `;


                        const url =

                            'index.php?controller=Factura' +

                            '&action=procedimientos' +

                            '&contratoId=<?= e(
                                $factura['contratoId']
                            ) ?>' +

                            '&buscar=' +

                            encodeURIComponent(
                                buscar
                            );


                        fetch(url)

                            .then(
                                response => {

                                    if (!response.ok) {

                                        throw new Error(
                                            'Error HTTP ' +
                                            response.status
                                        );

                                    }

                                    return response.json();

                                }
                            )


                            .then(
                                data => {

                                    resultadosProcedimientos.innerHTML =
                                        '';


                                    if (
                                        !data ||
                                        data.ok !== true ||
                                        !Array.isArray(
                                            data.procedimientos
                                        ) ||
                                        data.procedimientos.length === 0
                                    ) {

                                        estadoBusqueda.textContent =
                                            'No se encontraron resultados.';


                                        resultadosProcedimientos.innerHTML = `

                                            <div class="mensaje-busqueda">

                                                <i class="bi bi-search"></i>

                                                <div class="fw-semibold mt-2">

                                                    No se encontraron procedimientos

                                                </div>

                                                <small>

                                                    Intente con otro código CUPS o nombre.

                                                </small>

                                            </div>

                                        `;

                                        return;

                                    }


                                    estadoBusqueda.textContent =

                                        data.procedimientos.length +
                                        ' procedimiento(s) encontrado(s).';


                                    data.procedimientos.forEach(
                                        function (
                                            procedimiento
                                        ) {

                                            const id =

                                                procedimiento.id_procedimiento ??
                                                '';


                                            const cups =

                                                procedimiento.codigo_cups ??
                                                procedimiento.cups_codigo ??
                                                '';


                                            const nombre =

                                                procedimiento.nombre ??
                                                procedimiento.procedimiento_nombre ??
                                                procedimiento.nombre_cups ??
                                                procedimiento.descripcion ??
                                                '';


                                            const precio =

                                                parseFloat(

                                                    procedimiento.precio_contrato ??
                                                    procedimiento.precio ??
                                                    0

                                                );


                                            const precioFormateado =

                                                new Intl.NumberFormat(
                                                    'es-CO'
                                                ).format(
                                                    precio
                                                );


                                            const resultado =
                                                document.createElement(
                                                    'div'
                                                );


                                            resultado.className =
                                                'resultado-procedimiento';


                                            resultado.dataset.id =
                                                id;


                                            resultado.innerHTML = `

                                                <div class="row align-items-center g-1">

                                                    <div class="col-12">

                                                        <div class="resultado-cups">

                                                            CUPS:
                                                            ${escapeHtml(cups)}

                                                        </div>

                                                        <div class="resultado-nombre">

                                                            ${escapeHtml(nombre)}

                                                        </div>

                                                    </div>


                                                    <div class="col-6">

                                                        <div class="resultado-precio">

                                                            $${precioFormateado}

                                                        </div>

                                                        <small class="text-muted">

                                                            Precio contrato

                                                        </small>

                                                    </div>


                                                    <div class="col-6 text-end">

                                                        <button
                                                            type="button"
                                                            class="btn btn-primary btn-sm btn-agregar"
                                                        >

                                                            <i class="bi bi-plus-lg me-1"></i>

                                                            Agregar

                                                        </button>

                                                    </div>

                                                </div>

                                            `;


                                            const boton =
                                                resultado.querySelector(
                                                    '.btn-agregar'
                                                );


                                            boton.addEventListener(
                                                'click',
                                                function () {

                                                    agregarProcedimiento(

                                                        id,

                                                        nombre,

                                                        precio,

                                                        boton,

                                                        resultado

                                                    );

                                                }
                                            );


                                            resultadosProcedimientos.appendChild(
                                                resultado
                                            );

                                        }
                                    );

                                }
                            )


                            .catch(
                                error => {

                                    console.error(
                                        error
                                    );


                                    estadoBusqueda.textContent =
                                        'Error al consultar.';


                                    resultadosProcedimientos.innerHTML = `

                                        <div class="mensaje-busqueda text-danger">

                                            <i class="bi bi-exclamation-triangle"></i>

                                            <div class="fw-semibold mt-2">

                                                No fue posible consultar los procedimientos.

                                            </div>

                                        </div>

                                    `;

                                }
                            );

                    },
                    300
                );

        }
    );


    /* =========================================================
       AGREGAR PROCEDIMIENTO
       UN SOLO CLIC
       ========================================================= */

    function agregarProcedimiento(
        id,
        nombre,
        valor,
        boton,
        elemento
    ) {

        if (facturaCerrada) {

            alert(
                'La factura está pagada y cerrada. Debe generar una nueva factura para agregar otro examen.'
            );

            return;
        }


        if (!id) {

            alert(
                'No fue posible identificar el procedimiento.'
            );

            return;
        }


        /* Evitar doble clic */

        boton.disabled = true;


        boton.innerHTML = `

            <span
                class="spinner-border spinner-border-sm me-1"
            ></span>

            Agregando...

        `;


        /* =====================================================
           FORMULARIO OCULTO
           ===================================================== */

        const formulario =
            document.createElement(
                'form'
            );


        formulario.method =
            'POST';


        formulario.action =
            'index.php?controller=Factura&action=agregarExamen';


        formulario.style.display =
            'none';


        formulario.innerHTML = `

            <input
                type="hidden"
                name="facturaId"
                value="<?= e(
                    $factura['id_factura']
                ) ?>"
            >

            <input
                type="hidden"
                name="procedimientoId"
                value="${escapeHtml(id)}"
            >

            <input
                type="hidden"
                name="cantidad"
                value="1"
            >

        `;


        document.body.appendChild(
            formulario
        );


        formulario.submit();

    }


    /* =========================================================
       ESCAPAR HTML
       ========================================================= */

    function escapeHtml(text) {

        const div =
            document.createElement(
                'div'
            );


        div.textContent =
            text ?? '';


        return div.innerHTML;

    }


    /* =========================================================
       BUSCADOR LISTO
       ========================================================= */

    buscarProcedimiento.focus();

});

</script>


<?php
require_once __DIR__ . '/../layout/footer.php';
?>