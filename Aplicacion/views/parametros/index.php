<?php

require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/navbar.php';

/**
 * Vista: Parámetros
 * Administración y consulta de parámetros de laboratorio.
 */

$parametros = $parametros ?? [];

$buscar = isset($buscar)
    ? trim($buscar)
    : '';

$totalParametros = isset($total)
    ? (int)$total
    : count($parametros);

$paginaActual = isset($pagina)
    ? (int)$pagina
    : 1;

$porPagina = isset($limite)
    ? (int)$limite
    : 20;

if ($porPagina <= 0) {
    $porPagina = 20;
}

$totalPaginas = isset($totalPaginas)
    ? (int)$totalPaginas
    : 1;

?>


<style>

/* =========================================================
   CONTENEDOR PRINCIPAL
   ========================================================= */

.parametros-container {
    width: 100%;
    max-width: none;
    padding: 20px;
    margin: 0;
}


/* =========================================================
   ENCABEZADO
   ========================================================= */

.parametros-page-header {
    margin-bottom: 24px;
    width: 100%;
}

.parametros-page-header-left {
    display: flex;
    align-items: center;
}

.parametros-page-icon {
    font-size: 2.5rem;
    margin-right: 14px;
    line-height: 1;
}

.parametros-page-title {
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0 0 3px 0;
    color: #212529;
    line-height: 1.2;
}

.parametros-page-subtitle {
    font-size: 0.82rem;
    color: #6c757d;
    margin: 0;
}

.parametros-page-count {
    font-size: 0.78rem;
    font-weight: 600;
    padding: 8px 12px;
    border-radius: 7px;
}


/* =========================================================
   TARJETA PRINCIPAL
   ========================================================= */

.parametros-card {
    width: 100%;
    max-width: none;
    border: none;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    overflow: hidden;
}

.parametros-card-header {
    width: 100%;
    background-color: #ffffff;
    border-bottom: 1px solid #eeeeee;
    padding: 15px 18px;
}

.parametros-card-header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    width: 100%;
}

.parametros-card-header-title {
    margin: 0 0 3px 0;
    font-size: 0.92rem;
    font-weight: 600;
    color: #343a40;
}

.parametros-card-header-subtitle {
    font-size: 0.72rem;
    color: #6c757d;
    margin: 0;
}


/* =========================================================
   FILTROS
   ========================================================= */

.parametros-filtros {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}


/* =========================================================
   BUSCADOR
   ========================================================= */

.parametros-buscador {
    width: 320px;
    flex-shrink: 0;
}

.parametros-buscador .input-group-text {
    background-color: #ffffff;
    border-right: 0;
    color: #6c757d;
    font-size: 0.76rem;
}

.parametros-buscador .form-control {
    border-left: 0;
    font-size: 0.76rem;
    min-height: 34px;
}

.parametros-buscador .form-control:focus {
    border-color: #dee2e6;
    box-shadow: none;
}

.parametros-buscador .input-group:focus-within .input-group-text {
    border-color: #86b7fe;
}


/* =========================================================
   BOTÓN NUEVO
   ========================================================= */

.parametros-btn-nuevo {
    min-height: 34px;
    font-size: 0.76rem;
    border-radius: 6px;
    white-space: nowrap;
}


/* =========================================================
   CUERPO
   ========================================================= */

.parametros-card-body {
    width: 100%;
    padding: 18px;
}


/* =========================================================
   CONTROLES
   ========================================================= */

.parametros-controles {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
    width: 100%;
}

.parametros-info {
    font-size: 0.72rem;
    color: #6c757d;
}

.parametros-info strong {
    font-weight: 600;
    color: #495057;
}

.parametros-mostrar {
    display: flex;
    align-items: center;
    gap: 7px;
}

.parametros-mostrar-label {
    font-size: 0.72rem;
    color: #6c757d;
    margin: 0;
}

.parametros-form-select {
    width: 82px;
    min-height: 32px;
    border-radius: 6px;
    font-size: 0.72rem;
    padding-top: 4px;
    padding-bottom: 4px;
}

.parametros-form-select:focus {
    box-shadow: none;
    border-color: #86b7fe;
}


/* =========================================================
   TABLA
   ========================================================= */

.parametros-table-responsive {
    width: 100%;
    max-width: 100%;
    border-radius: 7px;
    overflow-x: auto;
    overflow-y: hidden;
}

.parametros-table {
    width: 100% !important;
    min-width: 1250px;
    font-size: 0.70rem;
    margin-bottom: 0;
    table-layout: fixed;
}

.parametros-table thead th {
    font-size: 0.68rem;
    font-weight: 600;
    white-space: nowrap;
    vertical-align: middle;
    padding: 8px 6px;
    color: #495057;
}

.parametros-table tbody td {
    vertical-align: middle;
    padding: 7px 6px;
    white-space: normal !important;
    overflow-wrap: anywhere;
    word-break: break-word;
}

.parametros-table tbody tr:hover {
    background-color: #f8f9fa;
}

.parametros-table strong {
    font-weight: 600;
}

.parametros-table .text-muted.small {
    font-size: 0.62rem;
}


/* =========================================================
   ANCHO DE COLUMNAS
   ========================================================= */

.parametros-table th:nth-child(1),
.parametros-table td:nth-child(1) {
    width: 210px;
    min-width: 210px;
}

.parametros-table th:nth-child(2),
.parametros-table td:nth-child(2) {
    width: 125px;
    min-width: 125px;
}

.parametros-table th:nth-child(3),
.parametros-table td:nth-child(3) {
    width: 85px;
    min-width: 85px;
}

.parametros-table th:nth-child(4),
.parametros-table td:nth-child(4) {
    width: 260px;
    min-width: 260px;
}

.parametros-table th:nth-child(5),
.parametros-table td:nth-child(5) {
    width: 180px;
    min-width: 180px;
}

.parametros-table th:nth-child(6),
.parametros-table td:nth-child(6) {
    width: 150px;
    min-width: 150px;
}

.parametros-table th:nth-child(7),
.parametros-table td:nth-child(7) {
    width: 150px;
    min-width: 150px;
}

.parametros-table th:nth-child(8),
.parametros-table td:nth-child(8) {
    width: 110px;
    min-width: 110px;
}

.parametros-table th:nth-child(9),
.parametros-table td:nth-child(9) {
    width: 90px;
    min-width: 90px;
}

.parametros-table th:nth-child(10),
.parametros-table td:nth-child(10) {
    width: 80px;
    min-width: 80px;
    text-align: center;
    white-space: nowrap !important;
}


/* =========================================================
   BADGES
   ========================================================= */

.parametros-badge {
    font-size: 0.60rem;
    font-weight: 500;
    padding: 4px 6px;
    border-radius: 5px;
    white-space: normal;
    overflow-wrap: anywhere;
}


/* =========================================================
   BOTONES / ICONOS DE ACCIÓN
   ========================================================= */

.parametros-btn {
    width: 30px;
    height: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    font-size: 0.78rem;
    padding: 0;
    white-space: nowrap;
}

.parametros-btn i {
    margin: 0 !important;
    font-size: 14px;
}


/* =========================================================
   VACÍO
   ========================================================= */

.parametros-empty-message {
    padding: 35px 20px !important;
    text-align: center;
    color: #6c757d;
    white-space: normal;
}

.parametros-empty-message i {
    font-size: 2rem;
    margin-bottom: 8px;
    display: block;
}

.parametros-empty-message div {
    font-size: 0.78rem;
}


/* =========================================================
   PAGINACIÓN
   ========================================================= */

.parametros-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 15px;
    gap: 10px;
    width: 100%;
}

.parametros-pagination {
    margin-bottom: 0;
}

.parametros-pagination .page-link {
    font-size: 0.70rem;
    border-radius: 5px;
    margin: 0 1px;
    padding: 5px 9px;
}


/* =========================================================
   RESPONSIVE
   ========================================================= */

@media (max-width: 1200px) {

    .parametros-filtros {
        width: 100%;
        flex-direction: column;
        align-items: stretch;
    }

    .parametros-buscador {
        width: 100%;
    }

    .parametros-btn-nuevo {
        width: 100%;
    }

}


@media (max-width: 992px) {

    .parametros-card-header-content {
        align-items: flex-start;
        flex-direction: column;
    }

    .parametros-filtros {
        width: 100%;
    }

}


@media (max-width: 768px) {

    .parametros-container {
        width: 100%;
        padding: 12px;
    }

    .parametros-page-header {
        margin-bottom: 18px;
    }

    .parametros-page-icon {
        font-size: 2rem;
        margin-right: 10px;
    }

    .parametros-page-title {
        font-size: 1.25rem;
    }

    .parametros-page-subtitle {
        font-size: 0.74rem;
    }

    .parametros-page-count {
        font-size: 0.70rem;
        padding: 6px 9px;
    }

    .parametros-card-header {
        padding: 12px 14px;
    }

    .parametros-card-header-title {
        font-size: 0.84rem;
    }

    .parametros-card-header-subtitle {
        font-size: 0.68rem;
    }

    .parametros-card-body {
        padding: 12px;
    }

    .parametros-controles {
        align-items: flex-start;
        gap: 10px;
    }

    .parametros-table {
        min-width: 1250px;
        font-size: 0.66rem;
    }

    .parametros-table thead th {
        font-size: 0.64rem;
    }

    .parametros-table tbody td {
        padding: 6px 5px;
    }

    .parametros-footer {
        align-items: flex-start;
        flex-direction: column;
    }

}


</style>


<div class="parametros-container">


    <!-- =====================================================
         ENCABEZADO
         ===================================================== -->

    <div class="parametros-page-header">

        <div class="d-flex justify-content-between align-items-center">

            <div class="parametros-page-header-left">

                <div class="parametros-page-icon">

                    <i class="bi bi-sliders text-primary"></i>

                </div>


                <div>

                    <h4 class="parametros-page-title">

                        Parámetros

                    </h4>


                    <div class="parametros-page-subtitle">

                        Administración y consulta de parámetros de laboratorio.

                    </div>

                </div>

            </div>


            <span class="badge bg-primary parametros-page-count">

                <?= $totalParametros ?>

                <?= $totalParametros === 1
                    ? 'parámetro'
                    : 'parámetros'
                ?>

            </span>

        </div>

    </div>



    <!-- =====================================================
         TARJETA PRINCIPAL
         ===================================================== -->

    <div class="card parametros-card">


        <!-- CABECERA -->

        <div class="parametros-card-header">

            <div class="parametros-card-header-content">


                <div>

                    <h6 class="parametros-card-header-title">

                        Parámetros registrados

                    </h6>


                    <div class="parametros-card-header-subtitle">

                        Consulte, edite o cambie el estado de los parámetros
                        configurados para los procedimientos del laboratorio.

                    </div>

                </div>


                <!-- =================================================
                     FILTROS
                     ================================================= -->

                <div class="parametros-filtros">


                    <!-- BUSCADOR -->

                    <div class="parametros-buscador">

                        <form
                            method="GET"
                            action="index.php"
                        >

                            <input
                                type="hidden"
                                name="controller"
                                value="parametro"
                            >

                            <input
                                type="hidden"
                                name="action"
                                value="index"
                            >

                            <input
                                type="hidden"
                                name="por_pagina"
                                value="<?= $porPagina ?>"
                            >


                            <div class="input-group input-group-sm">

                                <span class="input-group-text">

                                    <i class="bi bi-search"></i>

                                </span>


                                <input
                                    type="text"
                                    name="buscar"
                                    class="form-control"
                                    placeholder="Buscar parámetro, CUPS, área o código..."
                                    autocomplete="off"
                                    value="<?= htmlspecialchars(
                                        $buscar,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>"
                                >

                            </div>

                        </form>

                    </div>



                    <!-- NUEVO PARÁMETRO -->

                    <button
                        type="button"
                        class="btn btn-primary parametros-btn-nuevo"
                        data-bs-toggle="modal"
                        data-bs-target="#modalNuevoParametro"
                    >

                        <i class="bi bi-plus-circle me-1"></i>

                        Nuevo parámetro

                    </button>


                </div>


            </div>

        </div>



        <!-- =====================================================
             CUERPO
             ===================================================== -->

        <div class="parametros-card-body">


            <!-- =================================================
                 CONTROLES
                 ================================================= -->

            <div class="parametros-controles">


                <div class="parametros-info">

                    <span>

                        Mostrando

                        <strong>

                            <?=
                            $totalParametros > 0
                                ? (($paginaActual - 1) * $porPagina) + 1
                                : 0
                            ?>

                        </strong>

                        a

                        <strong>

                            <?=
                            $totalParametros > 0
                                ? min(
                                    $paginaActual * $porPagina,
                                    $totalParametros
                                )
                                : 0
                            ?>

                        </strong>

                        de

                        <strong>
                            <?= $totalParametros ?>
                        </strong>

                        parámetros

                    </span>

                </div>



                <div class="parametros-mostrar">

                    <label
                        for="registrosPorPagina"
                        class="parametros-mostrar-label"
                    >

                        Mostrar

                    </label>


                    <form
                        method="GET"
                        action="index.php"
                        class="m-0"
                    >

                        <input
                            type="hidden"
                            name="controller"
                            value="parametro"
                        >

                        <input
                            type="hidden"
                            name="action"
                            value="index"
                        >

                        <input
                            type="hidden"
                            name="buscar"
                            value="<?= htmlspecialchars(
                                $buscar,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                        >


                        <select
                            id="registrosPorPagina"
                            name="por_pagina"
                            class="form-select form-select-sm parametros-form-select"
                            onchange="this.form.submit()"
                        >

                            <option
                                value="10"
                                <?= $porPagina === 10 ? 'selected' : '' ?>
                            >
                                10
                            </option>


                            <option
                                value="20"
                                <?= $porPagina === 20 ? 'selected' : '' ?>
                            >
                                20
                            </option>


                            <option
                                value="50"
                                <?= $porPagina === 50 ? 'selected' : '' ?>
                            >
                                50
                            </option>


                            <option
                                value="100"
                                <?= $porPagina === 100 ? 'selected' : '' ?>
                            >
                                100
                            </option>

                        </select>

                    </form>

                </div>


            </div>



            <!-- =================================================
                 TABLA
                 ================================================= -->

            <div class="parametros-table-responsive">

                <table
                    class="table table-hover align-middle parametros-table"
                    id="tablaParametros"
                >

                    <thead class="table-light">

                        <tr>

                            <th>
                                Parámetro
                            </th>

                            <th>
                                Método
                            </th>

                            <th>
                                Unidad
                            </th>

                            <th>
                                Valor de referencia
                            </th>

                            <th>
                                CUPS
                            </th>

                            <th>
                                Área
                            </th>

                            <th>
                                Tipo
                            </th>

                            <th>
                                Código máquina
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


                    <?php if (!empty($parametros)): ?>


                        <?php foreach ($parametros as $parametro): ?>


                            <?php

                            $idParametro =
                                (int)(
                                    $parametro['id_parametro']
                                    ?? 0
                                );


                            $nombre =
                                $parametro['nombre']
                                ?? '';


                            $metodo =
                                $parametro['metodo']
                                ?? '';


                            $unidad =
                                $parametro['unidad']
                                ?? '';


                            $valorReferencia =
                                $parametro['valor_referencia']
                                ?? '';


                            $cupsCodigo =
                                $parametro['cups_codigo']
                                ?? '';


                            $cupsNombre =
                                $parametro['cups_nombre']
                                ?? '';


                            $areaNombre =
                                $parametro['area_nombre']
                                ?? '';


                            $tipoParametro =
                                $parametro['tipo_parametro_nombre']
                                ?? '';


                            $codigoMaquina =
                                $parametro['codigo_maquina']
                                ?? '';


                            $estado =
                                $parametro['estado']
                                ?? '';


                            ?>


                            <tr
                                id="parametro-<?= $idParametro ?>"
                            >


                                <!-- =================================================
                                     PARÁMETRO
                                     ================================================= -->

                                <td>

                                    <strong
                                        title="<?= htmlspecialchars(
                                            $nombre,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>"
                                    >

                                        <?= htmlspecialchars(
                                            $nombre,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </strong>


                                    <div class="text-muted small">

                                        Parámetro #<?= $idParametro ?>

                                    </div>

                                </td>



                                <!-- =================================================
                                     MÉTODO
                                     ================================================= -->

                                <td>

                                    <?php if ($metodo !== ''): ?>

                                        <?= htmlspecialchars(
                                            $metodo,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    <?php else: ?>

                                        <span class="text-muted">
                                            —
                                        </span>

                                    <?php endif; ?>

                                </td>



                                <!-- =================================================
                                     UNIDAD
                                     ================================================= -->

                                <td>

                                    <?php if ($unidad !== ''): ?>

                                        <?= htmlspecialchars(
                                            $unidad,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    <?php else: ?>

                                        <span class="text-muted">
                                            —
                                        </span>

                                    <?php endif; ?>

                                </td>



                                <!-- =================================================
                                     VALOR DE REFERENCIA
                                     ================================================= -->

                                <td>

                                    <?php if ($valorReferencia !== ''): ?>

                                        <div
                                            title="<?= htmlspecialchars(
                                                $valorReferencia,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>"
                                        >

                                            <?= htmlspecialchars(
                                                $valorReferencia,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>

                                        </div>

                                    <?php else: ?>

                                        <span class="text-muted">
                                            —
                                        </span>

                                    <?php endif; ?>

                                </td>



                                <!-- =================================================
                                     CUPS
                                     ================================================= -->

                                <td>

                                    <?php if ($cupsCodigo !== ''): ?>

                                        <strong>

                                            <?= htmlspecialchars(
                                                $cupsCodigo,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>

                                        </strong>

                                    <?php else: ?>

                                        <span class="text-muted">
                                            —
                                        </span>

                                    <?php endif; ?>


                                    <?php if ($cupsNombre !== ''): ?>

                                        <div
                                            class="text-muted small"
                                            title="<?= htmlspecialchars(
                                                $cupsNombre,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>"
                                        >

                                            <?= htmlspecialchars(
                                                $cupsNombre,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>

                                        </div>

                                    <?php endif; ?>

                                </td>



                                <!-- =================================================
                                     ÁREA
                                     ================================================= -->

                                <td>

                                    <?php if ($areaNombre !== ''): ?>

                                        <?= htmlspecialchars(
                                            $areaNombre,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    <?php else: ?>

                                        <span class="text-muted">
                                            —
                                        </span>

                                    <?php endif; ?>

                                </td>



                                <!-- =================================================
                                     TIPO
                                     ================================================= -->

                                <td>

                                    <?php if ($tipoParametro !== ''): ?>

                                        <span
                                            class="badge bg-secondary parametros-badge"
                                        >

                                            <?= htmlspecialchars(
                                                $tipoParametro,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>

                                        </span>

                                    <?php else: ?>

                                        <span class="text-muted">
                                            —
                                        </span>

                                    <?php endif; ?>

                                </td>



                                <!-- =================================================
                                     CÓDIGO MÁQUINA
                                     ================================================= -->

                                <td>

                                    <?php if ($codigoMaquina !== ''): ?>

                                        <span
                                            class="badge bg-light text-dark border parametros-badge"
                                        >

                                            <?= htmlspecialchars(
                                                $codigoMaquina,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>

                                        </span>

                                    <?php else: ?>

                                        <span class="text-muted">
                                            —
                                        </span>

                                    <?php endif; ?>

                                </td>



                                <!-- =================================================
                                     ESTADO
                                     ================================================= -->

                                <td>

                                    <?php if ($estado === 'Activo'): ?>

                                        <span
                                            class="badge bg-success parametros-badge"
                                        >

                                            Activo

                                        </span>

                                    <?php else: ?>

                                        <span
                                            class="badge bg-secondary parametros-badge"
                                        >

                                            Inactivo

                                        </span>

                                    <?php endif; ?>

                                </td>



                                <!-- =================================================
                                     ACCIÓN
                                     ================================================= -->

                                <td class="text-center">

                                    <div
                                        class="d-flex justify-content-center gap-1"
                                    >


                                        <!-- EDITAR -->

                                        <a
                                            href="index.php?controller=parametro&action=editar&id=<?= $idParametro ?>"
                                            class="btn btn-primary parametros-btn"
                                            title="Editar parámetro"
                                            data-bs-toggle="tooltip"
                                            aria-label="Editar parámetro"
                                        >

                                            <i class="bi bi-pencil-square"></i>

                                        </a>



                                        <!-- ACTIVAR / INACTIVAR DIRECTAMENTE -->

                                        <?php if ($estado === 'Activo'): ?>

                                            <a
                                                href="index.php?controller=parametro&action=cambiarEstado&id=<?= $idParametro ?>"
                                                class="btn btn-outline-danger parametros-btn"
                                                title="Inactivar parámetro"
                                                aria-label="Inactivar parámetro"
                                                onclick="return confirm('¿Está seguro de inactivar este parámetro?');"
                                            >

                                                <i class="bi bi-toggle-on"></i>
                                                Inactivar

                                            </a>

                                        <?php else: ?>

                                            <a
                                                href="index.php?controller=parametro&action=cambiarEstado&id=<?= $idParametro ?>"
                                                class="btn btn-outline-success parametros-btn"
                                                title="Activar parámetro"
                                                aria-label="Activar parámetro"
                                                onclick="return confirm('¿Está seguro de activar este parámetro?');"
                                            >

                                                <i class="bi bi-toggle-off"></i>
                                                Activar

                                            </a>

                                        <?php endif; ?>


                                    </div>

                                </td>


                            </tr>


                        <?php endforeach; ?>


                    <?php else: ?>


                        <tr>

                            <td
                                colspan="10"
                                class="parametros-empty-message"
                            >

                                <i class="bi bi-sliders"></i>

                                <div>

                                    <?php if ($buscar !== ''): ?>

                                        No se encontraron parámetros
                                        que coincidan con la búsqueda.

                                    <?php else: ?>

                                        No hay parámetros registrados.

                                    <?php endif; ?>

                                </div>

                            </td>

                        </tr>


                    <?php endif; ?>


                    </tbody>

                </table>

            </div>



            <!-- =================================================
                 PIE / PAGINACIÓN
                 ================================================= -->

            <div class="parametros-footer">


                <div class="parametros-info">

                    Mostrando

                    <strong>

                        <?= $totalParametros > 0
                            ? (($paginaActual - 1) * $porPagina) + 1
                            : 0
                        ?>

                    </strong>

                    a

                    <strong>

                        <?= $totalParametros > 0
                            ? min(
                                $paginaActual * $porPagina,
                                $totalParametros
                            )
                            : 0
                        ?>

                    </strong>

                    de

                    <strong>
                        <?= $totalParametros ?>
                    </strong>

                    parámetros

                </div>



                <?php if ($totalPaginas > 1): ?>

                    <nav aria-label="Paginación de parámetros">

                        <ul class="pagination pagination-sm parametros-pagination">


                            <!-- ANTERIOR -->

                            <li
                                class="page-item <?= $paginaActual <= 1
                                    ? 'disabled'
                                    : '' ?>"
                            >

                                <?php if ($paginaActual > 1): ?>

                                    <a
                                        class="page-link"
                                        href="index.php?controller=parametro&action=index&buscar=<?= urlencode($buscar) ?>&por_pagina=<?= $porPagina ?>&pagina=<?= $paginaActual - 1 ?>"
                                        aria-label="Anterior"
                                    >

                                        &laquo;

                                    </a>

                                <?php else: ?>

                                    <span class="page-link">

                                        &laquo;

                                    </span>

                                <?php endif; ?>

                            </li>



                            <!-- PÁGINAS -->

                            <?php for (
                                $i = 1;
                                $i <= $totalPaginas;
                                $i++
                            ): ?>

                                <li
                                    class="page-item <?= $i === $paginaActual
                                        ? 'active'
                                        : '' ?>"
                                >

                                    <a
                                        class="page-link"
                                        href="index.php?controller=parametro&action=index&buscar=<?= urlencode($buscar) ?>&por_pagina=<?= $porPagina ?>&pagina=<?= $i ?>"
                                    >

                                        <?= $i ?>

                                    </a>

                                </li>

                            <?php endfor; ?>



                            <!-- SIGUIENTE -->

                            <li
                                class="page-item <?= $paginaActual >= $totalPaginas
                                    ? 'disabled'
                                    : '' ?>"
                            >

                                <?php if ($paginaActual < $totalPaginas): ?>

                                    <a
                                        class="page-link"
                                        href="index.php?controller=parametro&action=index&buscar=<?= urlencode($buscar) ?>&por_pagina=<?= $porPagina ?>&pagina=<?= $paginaActual + 1 ?>"
                                        aria-label="Siguiente"
                                    >

                                        &raquo;

                                    </a>

                                <?php else: ?>

                                    <span class="page-link">

                                        &raquo;

                                    </span>

                                <?php endif; ?>

                            </li>


                        </ul>

                    </nav>

                <?php endif; ?>


            </div>


        </div>

    </div>

</div>




<!-- =====================================================
     MODAL: NUEVO PARAMETRO
     ===================================================== -->

<div
    class="modal fade"
    id="modalNuevoParametro"
    tabindex="-1"
    aria-labelledby="modalNuevoParametroLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5
                    class="modal-title"
                    id="modalNuevoParametroLabel"
                >
                    <i class="bi bi-plus-circle text-primary me-2"></i>
                    Nuevo parámetro
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Cerrar"
                ></button>

            </div>


            <form
                method="POST"
                action="index.php?controller=parametro&action=guardar"
            >

                <div class="modal-body">

                    <div class="row g-3">


                        <div class="col-md-8">

                            <label
                                for="modalParametroNombre"
                                class="form-label"
                            >
                                Nombre del parámetro
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="modalParametroNombre"
                                name="nombre"
                                maxlength="255"
                            >

                        </div>


                        <div class="col-md-4">

                            <label
                                for="modalParametroEstado"
                                class="form-label"
                            >
                                Estado
                            </label>

                            <select
                                class="form-select"
                                id="modalParametroEstado"
                                name="estado"
                            >

                                <option value="Activo" selected>
                                    Activo
                                </option>

                                <option value="Inactivo">
                                    Inactivo
                                </option>

                            </select>

                        </div>


                        <div class="col-md-6">

                            <label
                                for="modalParametroMetodo"
                                class="form-label"
                            >
                                Método
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="modalParametroMetodo"
                                name="metodo"
                                maxlength="255"
                                required
                            >

                        </div>


                        <div class="col-md-6">

                            <label
                                for="modalParametroUnidad"
                                class="form-label"
                            >
                                Unidad
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="modalParametroUnidad"
                                name="unidad"
                                maxlength="100"
                            >

                        </div>


                        <div class="col-md-6">

                            <label
                                for="modalParametroReferencia"
                                class="form-label"
                            >
                                Valor de referencia
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="modalParametroReferencia"
                                name="valor_referencia"
                                maxlength="255"
                            >

                        </div>


                        <div class="col-md-6">

                            <label
                                for="modalParametroCodigoMaquina"
                                class="form-label"
                            >
                                Código máquina
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="modalParametroCodigoMaquina"
                                name="codigo_maquina"
                                maxlength="100"
                            >

                        </div>


                        <div class="col-md-6">

                            <label
                                for="modalParametroProcedimiento"
                                class="form-label"
                            >
                                Procedimiento
                                <span class="text-danger">*</span>
                            </label>

                            <select
                                class="form-select"
                                id="modalParametroProcedimiento"
                                name="procedimientoId"
                                required
                            >

                                <option value="">
                                    Seleccione un procedimiento
                                </option>

                                <?php if (!empty($procedimientos)): ?>

                                    <?php foreach ($procedimientos as $procedimiento): ?>

                                        <option
                                            value="<?= (int)($procedimiento['id_procedimiento'] ?? 0) ?>"
                                        >
                                            <?= e($procedimiento['nombre'] ?? '') ?>
                                        </option>

                                    <?php endforeach; ?>

                                <?php endif; ?>

                            </select>

                        </div>


                        <div class="col-md-6">

                            <label
                                for="modalParametroTipo"
                                class="form-label"
                            >
                                Tipo de parámetro
                            </label>

                            <select
                                class="form-select"
                                id="modalParametroTipo"
                                name="tipo_parametroId"
                            >

                                <option value="">
                                    Seleccione un grupo (opcional)
                                </option>

                                <?php if (!empty($tiposParametro)): ?>

                                    <?php foreach ($tiposParametro as $tipo): ?>

                                        <option
                                            value="<?= (int)($tipo['id_tipo_parametro'] ?? 0) ?>"
                                        >
                                            <?= e($tipo['nombre'] ?? '') ?>
                                        </option>

                                    <?php endforeach; ?>

                                <?php endif; ?>

                            </select>

                        </div>


                    </div>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                    >
                        Cancelar
                    </button>

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        <i class="bi bi-check-circle me-1"></i>
                        Guardar parámetro
                    </button>

                </div>

            </form>

        </div>

    </div>
</div>


<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {


        /* =====================================================
           TOOLTIPS
           ===================================================== */

        if (
            typeof bootstrap !== 'undefined'
        ) {


            const elementosTooltip =
                document.querySelectorAll(
                    '[data-bs-toggle="tooltip"]'
                );


            elementosTooltip.forEach(
                function (elemento) {

                    new bootstrap.Tooltip(
                        elemento
                    );

                }
            );

        }


        /* =====================================================
           BUSCADOR
           ===================================================== */

        const buscador =
            document.querySelector(
                '.parametros-buscador input[name="buscar"]'
            );


        if (buscador) {

            buscador.addEventListener(
                'keydown',
                function (evento) {

                    if (
                        evento.key === 'Enter'
                    ) {

                        evento.preventDefault();

                        buscador
                            .closest('form')
                            .submit();

                    }

                }
            );

        }


    }
);

</script>



<?php

require_once __DIR__ . '/../layout/footer.php';

?>