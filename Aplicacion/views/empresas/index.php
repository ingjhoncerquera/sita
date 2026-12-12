<?php
require_once __DIR__ . '/../layout/header.php';
?>

<div class="container-fluid py-4">

    <!-- ============================================================
         ENCABEZADO
         ============================================================ -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">

        <div class="mb-3 mb-md-0">

            <div class="d-flex align-items-center">

                <div
                    class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3"
                    style="width: 48px; height: 48px;"
                >
                    <i class="bi bi-building fs-4"></i>
                </div>

                <div>

                    <h2 class="mb-1 fw-semibold">
                        Empresas
                    </h2>

                    <p class="text-muted mb-0">
                        Administración y consulta de empresas registradas.
                    </p>

                </div>

            </div>

        </div>


        <!-- BOTÓN NUEVA EMPRESA -->

        <div>

            <button
                type="button"
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#modalNuevaEmpresa"
            >
                <i class="bi bi-plus-lg me-1"></i>
                Nueva empresa
            </button>

        </div>

    </div>


    <!-- ============================================================
         MENSAJES
         ============================================================ -->

    <?php if (!empty($_SESSION['success'])): ?>

        <div
            class="alert alert-success alert-dismissible fade show"
            role="alert"
        >

            <i class="bi bi-check-circle me-2"></i>

            <?= e($_SESSION['success']) ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Cerrar"
            ></button>

        </div>

        <?php unset($_SESSION['success']); ?>

    <?php endif; ?>


    <?php if (!empty($_SESSION['error'])): ?>

        <div
            class="alert alert-danger alert-dismissible fade show"
            role="alert"
        >

            <i class="bi bi-exclamation-triangle me-2"></i>

            <?= e($_SESSION['error']) ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Cerrar"
            ></button>

        </div>

        <?php unset($_SESSION['error']); ?>

    <?php endif; ?>


    <!-- ============================================================
         PREPARAR BUSCADOR Y PAGINACIÓN
         ============================================================ -->

    <?php

    $buscar = trim($_GET['buscar'] ?? '');

    $porPagina = (int)($_GET['por_pagina'] ?? 10);

    $opcionesPagina = [10, 20, 50, 100];

    if (!in_array($porPagina, $opcionesPagina, true)) {
        $porPagina = 10;
    }

    $empresasFiltradas = $empresas ?? [];


    /*
     * Filtrar empresas por búsqueda.
     */
    if ($buscar !== '') {

        $empresasFiltradas = array_filter(
            $empresasFiltradas,
            function ($empresa) use ($buscar) {

                $texto = implode(' ', [
                    $empresa['nit'] ?? '',
                    $empresa['codigo'] ?? '',
                    $empresa['nombre'] ?? '',
                    $empresa['sigla'] ?? '',
                    $empresa['tipo'] ?? '',
                    $empresa['municipio'] ?? '',
                    $empresa['estado'] ?? ''
                ]);

                return stripos($texto, $buscar) !== false;
            }
        );

        $empresasFiltradas = array_values($empresasFiltradas);
    }


    /*
     * Totales.
     */
    $totalRegistros = count($empresasFiltradas);


    /*
     * Página actual.
     */
    $paginaActual = (int)($_GET['pagina'] ?? 1);

    if ($paginaActual < 1) {
        $paginaActual = 1;
    }


    /*
     * Total de páginas.
     */
    $totalPaginas = max(
        1,
        (int)ceil($totalRegistros / $porPagina)
    );


    /*
     * Evitar páginas superiores al total.
     */
    if ($paginaActual > $totalPaginas) {
        $paginaActual = $totalPaginas;
    }


    /*
     * Registro inicial.
     */
    $inicio = ($paginaActual - 1) * $porPagina;


    /*
     * Empresas de la página actual.
     */
    $empresasPagina = array_slice(
        $empresasFiltradas,
        $inicio,
        $porPagina
    );


    /*
     * Rango mostrado.
     */
    $desde = $totalRegistros > 0
        ? $inicio + 1
        : 0;

    $hasta = min(
        $inicio + $porPagina,
        $totalRegistros
    );

    ?>


    <!-- ============================================================
         LISTADO
         ============================================================ -->

    <div class="card border-0 shadow-sm">

        <div class="card-body">


            <!-- ======================================================
                 ENCABEZADO DEL LISTADO
                 ====================================================== -->

            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center mb-3">

                <div class="mb-3 mb-lg-0">

                    <h5 class="mb-1 fw-semibold">

                        <i class="bi bi-list-ul me-2"></i>

                        Listado de empresas

                    </h5>

                    <small class="text-muted">

                        Mostrando

                        <strong>
                            <?= $desde ?>
                        </strong>

                        a

                        <strong>
                            <?= $hasta ?>
                        </strong>

                        de

                        <strong>
                            <?= $totalRegistros ?>
                        </strong>

                        empresas

                    </small>

                </div>


                <!-- ==================================================
                     BUSCADOR
                     ================================================== -->

                <form
                    method="GET"
                    action="<?= url('index.php') ?>"
                    class="d-flex align-items-center gap-2"
                >

                    <input
                        type="hidden"
                        name="controller"
                        value="Empresa"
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


                    <?php if ($buscar !== ''): ?>

                        <div class="input-group">

                            <input
                                type="text"
                                name="buscar"
                                value="<?= e($buscar) ?>"
                                class="form-control"
                                placeholder="Buscar empresa..."
                                autocomplete="off"
                            >

                            <a
                                href="<?= url('index.php?controller=Empresa&action=index&por_pagina=' . $porPagina) ?>"
                                class="btn btn-outline-secondary"
                                title="Limpiar búsqueda"
                            >
                                <i class="bi bi-x-lg"></i>
                            </a>

                        </div>

                    <?php else: ?>

                        <div class="input-group">

                            <input
                                type="text"
                                name="buscar"
                                class="form-control"
                                placeholder="Buscar empresa..."
                                autocomplete="off"
                            >

                            <button
                                type="submit"
                                class="btn btn-outline-primary"
                                title="Buscar"
                                aria-label="Buscar"
                            >
                                <i class="bi bi-search"></i>
                            </button>

                        </div>

                    <?php endif; ?>

                </form>

            </div>


            <!-- ======================================================
                 SELECTOR REGISTROS POR PÁGINA
                 ====================================================== -->

            <div class="d-flex justify-content-end align-items-center mb-3">

                <form
                    method="GET"
                    action="<?= url('index.php') ?>"
                    class="d-flex align-items-center gap-2"
                >

                    <input
                        type="hidden"
                        name="controller"
                        value="Empresa"
                    >

                    <input
                        type="hidden"
                        name="action"
                        value="index"
                    >


                    <?php if ($buscar !== ''): ?>

                        <input
                            type="hidden"
                            name="buscar"
                            value="<?= e($buscar) ?>"
                        >

                    <?php endif; ?>


                    <label
                        for="por_pagina"
                        class="text-muted small mb-0"
                    >
                        Mostrar
                    </label>


                    <select
                        name="por_pagina"
                        id="por_pagina"
                        class="form-select form-select-sm"
                        style="width: 80px;"
                        onchange="this.form.submit()"
                    >

                        <?php foreach ($opcionesPagina as $opcion): ?>

                            <option
                                value="<?= $opcion ?>"
                                <?= $porPagina === $opcion ? 'selected' : '' ?>
                            >
                                <?= $opcion ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </form>

            </div>


            <!-- ======================================================
                 TABLA
                 ====================================================== -->

            <?php if (!empty($empresasPagina)): ?>

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">

                            <tr>

                                <th style="width: 60px;">
                                    #
                                </th>

                                <th>
                                    NIT
                                </th>

                                <th>
                                    Código
                                </th>

                                <th>
                                    Empresa
                                </th>

                                <th>
                                    Sigla
                                </th>

                                <th>
                                    Tipo
                                </th>

                                <th>
                                    Municipio
                                </th>

                                <th>
                                    Estado
                                </th>

                                <th
                                    class="text-center"
                                    style="width: 120px;"
                                >
                                    Acciones
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            <?php foreach ($empresasPagina as $indice => $empresa): ?>

                                <?php

                                $numero = $inicio + $indice + 1;

                                $estado = $empresa['estado'] ?? '';

                                $claseEstado = $estado === 'Activo'
                                    ? 'success'
                                    : 'secondary';

                                ?>


                                <tr>

                                    <!-- NÚMERO -->

                                    <td class="text-muted">

                                        <?= $numero ?>

                                    </td>


                                    <!-- NIT -->

                                    <td>

                                        <?= e($empresa['nit'] ?? '') ?>

                                    </td>


                                    <!-- CÓDIGO -->

                                    <td>

                                        <?= e($empresa['codigo'] ?? '') ?>

                                    </td>


                                    <!-- EMPRESA -->

                                    <td>

                                        <div class="fw-semibold">

                                            <?= e($empresa['nombre'] ?? '') ?>

                                        </div>

                                    </td>


                                    <!-- SIGLA -->

                                    <td>

                                        <?= e($empresa['sigla'] ?? '') ?>

                                    </td>


                                    <!-- TIPO -->

                                    <td>

                                        <?= e($empresa['tipo'] ?? '') ?>

                                    </td>


                                    <!-- MUNICIPIO -->

                                    <td>

                                        <?= e($empresa['municipio'] ?? '') ?>

                                    </td>


                                    <!-- ESTADO -->

                                    <td>

                                        <span
                                            class="badge text-bg-<?= $claseEstado ?>"
                                        >
                                            <?= e($estado) ?>
                                        </span>

                                    </td>


                                    <!-- ACCIONES -->

                                    <td class="text-center">


                                        <!-- EDITAR -->

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-primary me-1"
                                            title="Editar empresa"

                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditarEmpresa"

                                            data-id="<?= (int)$empresa['id_empresa'] ?>"
                                            data-nit="<?= e($empresa['nit'] ?? '') ?>"
                                            data-codigo="<?= e($empresa['codigo'] ?? '') ?>"
                                            data-nombre="<?= e($empresa['nombre'] ?? '') ?>"
                                            data-sigla="<?= e($empresa['sigla'] ?? '') ?>"
                                            data-tipo="<?= e($empresa['tipo'] ?? '') ?>"
                                            data-estado="<?= e($empresa['estado'] ?? '') ?>"
                                            data-municipio="<?= (int)($empresa['municipioId'] ?? 0) ?>"
                                        >

                                            <i class="bi bi-pencil"></i>

                                        </button>


                                        <!-- ELIMINAR -->

                                        <a
                                            href="<?= url('index.php?controller=Empresa&action=eliminar&id=' . (int)$empresa['id_empresa']) ?>"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Eliminar empresa"
                                            onclick="return confirm('¿Está seguro de eliminar esta empresa?');"
                                        >

                                            <i class="bi bi-trash"></i>

                                        </a>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>


            <?php else: ?>


                <!-- ==================================================
                     SIN RESULTADOS
                     ================================================== -->

                <div class="text-center py-5">

                    <?php if ($buscar !== ''): ?>

                        <div class="mb-3">

                            <i class="bi bi-search display-5 text-muted"></i>

                        </div>

                        <h5 class="text-muted">
                            No se encontraron empresas
                        </h5>

                        <p class="text-muted mb-3">

                            No existen empresas que coincidan con:

                            <strong>
                                <?= e($buscar) ?>
                            </strong>

                        </p>

                        <a
                            href="<?= url('index.php?controller=Empresa&action=index&por_pagina=' . $porPagina) ?>"
                            class="btn btn-outline-primary"
                        >

                            <i class="bi bi-x-lg me-1"></i>

                            Limpiar búsqueda

                        </a>


                    <?php else: ?>


                        <div class="mb-3">

                            <i class="bi bi-building display-5 text-muted"></i>

                        </div>

                        <h5 class="text-muted">
                            No hay empresas registradas
                        </h5>

                        <p class="text-muted">
                            Comience registrando una nueva empresa.
                        </p>

                        <button
                            type="button"
                            class="btn btn-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#modalNuevaEmpresa"
                        >

                            <i class="bi bi-plus-lg me-1"></i>

                            Nueva empresa

                        </button>


                    <?php endif; ?>

                </div>

            <?php endif; ?>


            <!-- ======================================================
                 PAGINACIÓN
                 ====================================================== -->

            <?php if ($totalPaginas > 1): ?>

                <div class="d-flex justify-content-center mt-4">

                    <nav aria-label="Paginación de empresas">

                        <ul class="pagination mb-0">


                            <!-- PRIMERA PÁGINA -->

                            <li
                                class="page-item <?= $paginaActual <= 1 ? 'disabled' : '' ?>"
                            >

                                <a
                                    class="page-link"
                                    href="<?= $paginaActual > 1
                                        ? url(
                                            'index.php?controller=Empresa&action=index'
                                            . '&pagina=1'
                                            . '&por_pagina=' . $porPagina
                                            . ($buscar !== '' ? '&buscar=' . urlencode($buscar) : '')
                                        )
                                        : '#' ?>"
                                    aria-label="Primera página"
                                >

                                    <i class="bi bi-chevron-double-left"></i>

                                </a>

                            </li>


                            <!-- PÁGINA ANTERIOR -->

                            <li
                                class="page-item <?= $paginaActual <= 1 ? 'disabled' : '' ?>"
                            >

                                <a
                                    class="page-link"
                                    href="<?= $paginaActual > 1
                                        ? url(
                                            'index.php?controller=Empresa&action=index'
                                            . '&pagina=' . ($paginaActual - 1)
                                            . '&por_pagina=' . $porPagina
                                            . ($buscar !== '' ? '&buscar=' . urlencode($buscar) : '')
                                        )
                                        : '#' ?>"
                                    aria-label="Página anterior"
                                >

                                    <i class="bi bi-chevron-left"></i>

                                </a>

                            </li>


                            <?php

                            $rango = 2;

                            $inicioPagina = max(
                                1,
                                $paginaActual - $rango
                            );

                            $finPagina = min(
                                $totalPaginas,
                                $paginaActual + $rango
                            );

                            ?>


                            <!-- NÚMEROS DE PÁGINA -->

                            <?php for ($pagina = $inicioPagina; $pagina <= $finPagina; $pagina++): ?>

                                <li
                                    class="page-item <?= $pagina === $paginaActual ? 'active' : '' ?>"
                                >

                                    <a
                                        class="page-link"
                                        href="<?= url(
                                            'index.php?controller=Empresa&action=index'
                                            . '&pagina=' . $pagina
                                            . '&por_pagina=' . $porPagina
                                            . ($buscar !== '' ? '&buscar=' . urlencode($buscar) : '')
                                        ) ?>"
                                    >

                                        <?= $pagina ?>

                                    </a>

                                </li>

                            <?php endfor; ?>


                            <!-- PÁGINA SIGUIENTE -->

                            <li
                                class="page-item <?= $paginaActual >= $totalPaginas ? 'disabled' : '' ?>"
                            >

                                <a
                                    class="page-link"
                                    href="<?= $paginaActual < $totalPaginas
                                        ? url(
                                            'index.php?controller=Empresa&action=index'
                                            . '&pagina=' . ($paginaActual + 1)
                                            . '&por_pagina=' . $porPagina
                                            . ($buscar !== '' ? '&buscar=' . urlencode($buscar) : '')
                                        )
                                        : '#' ?>"
                                    aria-label="Página siguiente"
                                >

                                    <i class="bi bi-chevron-right"></i>

                                </a>

                            </li>


                            <!-- ÚLTIMA PÁGINA -->

                            <li
                                class="page-item <?= $paginaActual >= $totalPaginas ? 'disabled' : '' ?>"
                            >

                                <a
                                    class="page-link"
                                    href="<?= $paginaActual < $totalPaginas
                                        ? url(
                                            'index.php?controller=Empresa&action=index'
                                            . '&pagina=' . $totalPaginas
                                            . '&por_pagina=' . $porPagina
                                            . ($buscar !== '' ? '&buscar=' . urlencode($buscar) : '')
                                        )
                                        : '#' ?>"
                                    aria-label="Última página"
                                >

                                    <i class="bi bi-chevron-double-right"></i>

                                </a>

                            </li>

                        </ul>

                    </nav>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>


<!-- =================================================================
     MODAL NUEVA EMPRESA
     ================================================================= -->

<div
    class="modal fade"
    id="modalNuevaEmpresa"
    tabindex="-1"
    aria-labelledby="modalNuevaEmpresaLabel"
    aria-hidden="true"
>

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">


            <!-- ENCABEZADO -->

            <div class="modal-header">

                <h5
                    class="modal-title"
                    id="modalNuevaEmpresaLabel"
                >

                    <i class="bi bi-building-add me-2"></i>

                    Nueva empresa

                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Cerrar"
                ></button>

            </div>


            <!-- FORMULARIO -->

            <form
                method="POST"
                action="<?= url('index.php?controller=Empresa&action=guardar') ?>"
            >

                <div class="modal-body">

                    <div class="row g-3">


                        <!-- ==================================================
                             COLUMNA 1 - NIT
                             ================================================== -->

                        <div class="col-md-6">

                            <label
                                for="nit"
                                class="form-label"
                            >
                                NIT
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="nit"
                                name="nit"
                                maxlength="530"
                                required
                            >

                        </div>


                        <!-- ==================================================
                             COLUMNA 2 - CÓDIGO
                             ================================================== -->

                        <div class="col-md-6">

                            <label
                                for="codigo"
                                class="form-label"
                            >
                                Código
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="codigo"
                                name="codigo"
                                maxlength="20"
                                required
                            >

                        </div>


                        <!-- ==================================================
                             COLUMNA 1 - NOMBRE
                             ================================================== -->

                        <div class="col-md-6">

                            <label
                                for="nombre"
                                class="form-label"
                            >
                                Nombre de la empresa
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="nombre"
                                name="nombre"
                                maxlength="50"
                                required
                            >

                        </div>


                        <!-- ==================================================
                             COLUMNA 2 - SIGLA
                             ================================================== -->

                        <div class="col-md-6">

                            <label
                                for="sigla"
                                class="form-label"
                            >
                                Sigla
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="sigla"
                                name="sigla"
                                maxlength="50"
                                required
                            >

                        </div>


                        <!-- ==================================================
                             COLUMNA 1 - TIPO
                             ================================================== -->

                        <div class="col-md-6">

                            <label
                                for="tipo"
                                class="form-label"
                            >
                                Tipo
                                <span class="text-danger">*</span>
                            </label>

                            <select
                                class="form-select"
                                id="tipo"
                                name="tipo"
                                required
                            >

                                <option value="">
                                    Seleccione...
                                </option>

                                <option value="Particular">
                                    Particular
                                </option>

                                <option value="Empresa">
                                    Empresa
                                </option>

                                <option value="Eps">
                                    EPS
                                </option>

                                <option value="Ese">
                                    ESE
                                </option>

                            </select>

                        </div>


                        <!-- ==================================================
                             COLUMNA 2 - ESTADO
                             ================================================== -->

                        <div class="col-md-6">

                            <label
                                for="estado"
                                class="form-label"
                            >
                                Estado
                            </label>

                            <select
                                class="form-select"
                                id="estado"
                                name="estado"
                            >

                                <option
                                    value="Activo"
                                    selected
                                >
                                    Activo
                                </option>

                                <option value="Inactivo">
                                    Inactivo
                                </option>

                            </select>

                        </div>


                        <!-- ==================================================
                             COLUMNA 1 - MUNICIPIO
                             ================================================== -->

                        <div class="col-md-6">

                            <label
                                for="municipioId"
                                class="form-label"
                            >
                                Municipio
                                <span class="text-danger">*</span>
                            </label>

                            <select
                                class="form-select"
                                id="municipioId"
                                name="municipioId"
                                required
                            >

                                <option value="">
                                    Seleccione un municipio...
                                </option>

                                <?php foreach (($municipios ?? []) as $municipio): ?>

                                    <option
                                        value="<?= (int)$municipio['id_municipio'] ?>"
                                    >

                                        <?= e($municipio['nombre']) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <!-- COLUMNA 2 VACÍA -->

                        <div class="col-md-6">
                        </div>


                    </div>

                </div>


                <!-- PIE DEL MODAL -->

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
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

                        Guardar empresa

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- =================================================================
     MODAL EDITAR EMPRESA
     ================================================================= -->

<div
    class="modal fade"
    id="modalEditarEmpresa"
    tabindex="-1"
    aria-labelledby="modalEditarEmpresaLabel"
    aria-hidden="true"
>

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">


            <!-- ENCABEZADO -->

            <div class="modal-header">

                <h5
                    class="modal-title"
                    id="modalEditarEmpresaLabel"
                >

                    <i class="bi bi-pencil-square me-2"></i>

                    Editar empresa

                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Cerrar"
                ></button>

            </div>


            <!-- FORMULARIO -->

            <form
                method="POST"
                id="formEditarEmpresa"
                action=""
            >

                <div class="modal-body">

                    <div class="row g-3">


                        <!-- ==================================================
                             COLUMNA 1 - NIT
                             ================================================== -->

                        <div class="col-md-6">

                            <label
                                for="editar_nit"
                                class="form-label"
                            >
                                NIT
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="editar_nit"
                                name="nit"
                                maxlength="530"
                                required
                            >

                        </div>


                        <!-- ==================================================
                             COLUMNA 2 - CÓDIGO
                             ================================================== -->

                        <div class="col-md-6">

                            <label
                                for="editar_codigo"
                                class="form-label"
                            >
                                Código
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="editar_codigo"
                                name="codigo"
                                maxlength="20"
                                required
                            >

                        </div>


                        <!-- ==================================================
                             COLUMNA 1 - NOMBRE
                             ================================================== -->

                        <div class="col-md-6">

                            <label
                                for="editar_nombre"
                                class="form-label"
                            >
                                Nombre de la empresa
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="editar_nombre"
                                name="nombre"
                                maxlength="50"
                                required
                            >

                        </div>


                        <!-- ==================================================
                             COLUMNA 2 - SIGLA
                             ================================================== -->

                        <div class="col-md-6">

                            <label
                                for="editar_sigla"
                                class="form-label"
                            >
                                Sigla
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="editar_sigla"
                                name="sigla"
                                maxlength="50"
                                required
                            >

                        </div>


                        <!-- ==================================================
                             COLUMNA 1 - TIPO
                             ================================================== -->

                        <div class="col-md-6">

                            <label
                                for="editar_tipo"
                                class="form-label"
                            >
                                Tipo
                                <span class="text-danger">*</span>
                            </label>

                            <select
                                class="form-select"
                                id="editar_tipo"
                                name="tipo"
                                required
                            >

                                <option value="">
                                    Seleccione...
                                </option>

                                <option value="Particular">
                                    Particular
                                </option>

                                <option value="Empresa">
                                    Empresa
                                </option>

                                <option value="Eps">
                                    EPS
                                </option>

                                <option value="Ese">
                                    ESE
                                </option>

                            </select>

                        </div>


                        <!-- ==================================================
                             COLUMNA 2 - ESTADO
                             ================================================== -->

                        <div class="col-md-6">

                            <label
                                for="editar_estado"
                                class="form-label"
                            >
                                Estado
                            </label>

                            <select
                                class="form-select"
                                id="editar_estado"
                                name="estado"
                            >

                                <option value="Activo">
                                    Activo
                                </option>

                                <option value="Inactivo">
                                    Inactivo
                                </option>

                            </select>

                        </div>


                        <!-- ==================================================
                             COLUMNA 1 - MUNICIPIO
                             ================================================== -->

                        <div class="col-md-6">

                            <label
                                for="editar_municipioId"
                                class="form-label"
                            >
                                Municipio
                                <span class="text-danger">*</span>
                            </label>

                            <select
                                class="form-select"
                                id="editar_municipioId"
                                name="municipioId"
                                required
                            >

                                <option value="">
                                    Seleccione un municipio...
                                </option>

                                <?php foreach (($municipios ?? []) as $municipio): ?>

                                    <option
                                        value="<?= (int)$municipio['id_municipio'] ?>"
                                    >

                                        <?= e($municipio['nombre']) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <!-- COLUMNA 2 VACÍA -->

                        <div class="col-md-6">
                        </div>


                    </div>

                </div>


                <!-- PIE DEL MODAL -->

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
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

                        Actualizar empresa

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- =================================================================
     JAVASCRIPT MODAL EDITAR
     ================================================================= -->

<script>

document.addEventListener('DOMContentLoaded', function () {

    const modalEditar = document.getElementById('modalEditarEmpresa');

    if (!modalEditar) {
        return;
    }


    modalEditar.addEventListener('show.bs.modal', function (event) {

        const boton = event.relatedTarget;

        if (!boton) {
            return;
        }


        const id = boton.getAttribute('data-id');

        const nit = boton.getAttribute('data-nit');

        const codigo = boton.getAttribute('data-codigo');

        const nombre = boton.getAttribute('data-nombre');

        const sigla = boton.getAttribute('data-sigla');

        const tipo = boton.getAttribute('data-tipo');

        const estado = boton.getAttribute('data-estado');

        const municipio = boton.getAttribute('data-municipio');


        /*
         * Cargar información de la empresa
         * en los campos del modal.
         */

        document.getElementById('editar_nit').value =
            nit || '';

        document.getElementById('editar_codigo').value =
            codigo || '';

        document.getElementById('editar_nombre').value =
            nombre || '';

        document.getElementById('editar_sigla').value =
            sigla || '';

        document.getElementById('editar_tipo').value =
            tipo || '';

        document.getElementById('editar_estado').value =
            estado || '';

        document.getElementById('editar_municipioId').value =
            municipio || '';


        /*
         * Construir la URL de actualización.
         */

        const formulario =
            document.getElementById('formEditarEmpresa');

        formulario.action =
            '<?= url('index.php?controller=Empresa&action=actualizar&id=') ?>'
            + id;

    });

});


/* ================================================================
   LIMPIAR MODAL NUEVA EMPRESA
   ================================================================ */

document.addEventListener('DOMContentLoaded', function () {

    const modalNueva =
        document.getElementById('modalNuevaEmpresa');

    if (!modalNueva) {
        return;
    }


    modalNueva.addEventListener(
        'hidden.bs.modal',
        function () {

            const formulario =
                modalNueva.querySelector('form');

            if (formulario) {
                formulario.reset();
            }

        }
    );

});

</script>


<?php
require_once __DIR__ . '/../layout/footer.php';
?>