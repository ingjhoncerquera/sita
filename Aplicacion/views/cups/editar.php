<?php

require_once __DIR__ . '/../layout/header.php';

?>

<div class="container-fluid py-4">

    <!-- ENCABEZADO -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

        <div>

            <h2 class="mb-1">
                CUPS
            </h2>

            <p class="text-muted mb-0">
                Administración y consulta de códigos y procedimientos CUPS.
            </p>

        </div>

        <!-- BOTÓN NUEVO CUPS -->
        <button
            type="button"
            class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#modalRegistrarCups"
        >
            <i class="bi bi-plus-circle-fill me-1"></i>
            Nuevo CUPS
        </button>

    </div>


    <!-- MENSAJE DE ÉXITO -->
    <?php if (!empty($_SESSION['mensaje_exito'])): ?>

        <div
            class="alert alert-success alert-dismissible fade show"
            role="alert"
        >

            <i class="bi bi-check-circle-fill me-2"></i>

            <?= e($_SESSION['mensaje_exito']) ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Cerrar"
            ></button>

        </div>

        <?php unset($_SESSION['mensaje_exito']); ?>

    <?php endif; ?>


    <!-- MENSAJE DE ERROR -->
    <?php if (!empty($_SESSION['mensaje_error'])): ?>

        <div
            class="alert alert-danger alert-dismissible fade show"
            role="alert"
        >

            <i class="bi bi-exclamation-triangle-fill me-2"></i>

            <?= e($_SESSION['mensaje_error']) ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Cerrar"
            ></button>

        </div>

        <?php unset($_SESSION['mensaje_error']); ?>

    <?php endif; ?>


    <!-- TARJETA PRINCIPAL -->
    <div class="card shadow-sm border-0">

        <!-- ENCABEZADO DE LA TARJETA -->
        <div class="card-header bg-white border-0 py-3">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                <div>

                    <h5 class="mb-1">

                        <i class="bi bi-file-medical text-primary me-2"></i>

                        Listado de CUPS

                    </h5>

                    <small class="text-muted">

                        Mostrando

                        <strong>
                            <?= e($total) ?>
                        </strong>

                        código<?= $total == 1 ? '' : 's' ?>
                        CUPS registrado<?= $total == 1 ? '' : 's' ?>

                    </small>

                </div>


                <!-- BUSCADOR -->
                <form
                    method="GET"
                    action="<?= e(url('index.php')) ?>"
                    class="d-flex flex-wrap gap-2"
                >

                    <input
                        type="hidden"
                        name="controller"
                        value="Cups"
                    >

                    <input
                        type="hidden"
                        name="action"
                        value="index"
                    >

                    <input
                        type="hidden"
                        name="por_pagina"
                        value="<?= e($porPagina) ?>"
                    >

                    <div class="input-group">

                        <span class="input-group-text bg-white">
                            <i class="bi bi-search"></i>
                        </span>

                        <input
                            type="text"
                            name="buscar"
                            class="form-control"
                            placeholder="Buscar código, nombre o descripción..."
                            value="<?= e($busqueda ?? '') ?>"
                            autocomplete="off"
                        >

                        <?php if (!empty($busqueda)): ?>

                            <a
                                href="<?= e(
                                    url(
                                        'index.php?controller=Cups&action=index&por_pagina=' .
                                        $porPagina
                                    )
                                ) ?>"
                                class="btn btn-outline-secondary"
                                title="Limpiar búsqueda"
                            >
                                <i class="bi bi-x-lg"></i>
                            </a>

                        <?php endif; ?>

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            <i class="bi bi-search me-1"></i>
                            Buscar
                        </button>

                    </div>

                </form>

            </div>

        </div>


        <!-- CONTENIDO DE LA TARJETA -->
        <div class="card-body">


            <!-- BARRA SUPERIOR -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">

                <div>

                    <?php if (!empty($busqueda)): ?>

                        <span class="text-muted">

                            Resultados para:

                            <strong>
                                "<?= e($busqueda) ?>"
                            </strong>

                        </span>

                    <?php endif; ?>

                </div>


                <!-- REGISTROS POR PÁGINA -->
                <form
                    method="GET"
                    action="<?= e(url('index.php')) ?>"
                    class="d-flex align-items-center gap-2"
                >

                    <input
                        type="hidden"
                        name="controller"
                        value="Cups"
                    >

                    <input
                        type="hidden"
                        name="action"
                        value="index"
                    >

                    <?php if (!empty($busqueda)): ?>

                        <input
                            type="hidden"
                            name="buscar"
                            value="<?= e($busqueda) ?>"
                        >

                    <?php endif; ?>

                    <label
                        for="por_pagina"
                        class="text-muted mb-0"
                    >
                        Mostrar
                    </label>

                    <select
                        name="por_pagina"
                        id="por_pagina"
                        class="form-select form-select-sm"
                        onchange="this.form.submit()"
                        style="width: auto;"
                    >

                        <option
                            value="10"
                            <?= $porPagina == 10 ? 'selected' : '' ?>
                        >
                            10
                        </option>

                        <option
                            value="20"
                            <?= $porPagina == 20 ? 'selected' : '' ?>
                        >
                            20
                        </option>

                        <option
                            value="50"
                            <?= $porPagina == 50 ? 'selected' : '' ?>
                        >
                            50
                        </option>

                        <option
                            value="100"
                            <?= $porPagina == 100 ? 'selected' : '' ?>
                        >
                            100
                        </option>

                    </select>

                    <span class="text-muted">
                        registros
                    </span>

                </form>

            </div>


            <?php if (!empty($cups)): ?>

                <!-- TABLA -->
                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">

                            <tr>

                                <th
                                    style="width: 70px;"
                                    class="text-center"
                                >
                                    #
                                </th>

                                <th>
                                    Código
                                </th>

                                <th>
                                    Nombre
                                </th>

                                <th>
                                    Descripción
                                </th>

                                <th
                                    style="width: 150px;"
                                    class="text-center"
                                >
                                    Acciones
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($cups as $index => $item): ?>

                                <tr>

                                    <!-- NÚMERO -->
                                    <td class="text-center text-muted">

                                        <?= e(
                                            (($pagina - 1) * $porPagina) +
                                            $index +
                                            1
                                        ) ?>

                                    </td>


                                    <!-- CÓDIGO -->
                                    <td>

                                        <span class="badge bg-primary-subtle text-primary px-3 py-2">

                                            <?= e($item['codigo']) ?>

                                        </span>

                                    </td>


                                    <!-- NOMBRE -->
                                    <td>

                                        <div class="fw-semibold">

                                            <?= e($item['nombre']) ?>

                                        </div>

                                    </td>


                                    <!-- DESCRIPCIÓN -->
                                    <td>

                                        <?php if (!empty($item['descripcion'])): ?>

                                            <span
                                                class="text-muted"
                                                title="<?= e($item['descripcion']) ?>"
                                            >

                                                <?= e(
                                                    mb_strimwidth(
                                                        $item['descripcion'],
                                                        0,
                                                        100,
                                                        '...'
                                                    )
                                                ) ?>

                                            </span>

                                        <?php else: ?>

                                            <span class="text-muted fst-italic">
                                                Sin descripción
                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- ACCIONES -->
                                    <td class="text-center">

                                        <div class="d-flex justify-content-center gap-1">

                                            <!-- EDITAR -->
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-primary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditarCups"
                                                data-id="<?= e($item['id_cups']) ?>"
                                                data-codigo="<?= e($item['codigo']) ?>"
                                                data-nombre="<?= e($item['nombre']) ?>"
                                                data-descripcion="<?= e($item['descripcion'] ?? '') ?>"
                                                title="Editar CUPS"
                                            >

                                                <i class="bi bi-pencil-square"></i>

                                            </button>


                                            <!-- ELIMINAR -->
                                            <a
                                                href="<?= e(
                                                    url(
                                                        'index.php?controller=Cups&action=eliminar&id=' .
                                                        $item['id_cups']
                                                    )
                                                ) ?>"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Eliminar CUPS"
                                                onclick="return confirm('¿Está seguro de eliminar este CUPS?');"
                                            >

                                                <i class="bi bi-trash"></i>

                                            </a>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>


                <!-- PAGINACIÓN -->
                <?php if ($totalPaginas > 1): ?>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4">

                        <div class="text-muted small">

                            Página
                            <strong>
                                <?= e($pagina) ?>
                            </strong>
                            de
                            <strong>
                                <?= e($totalPaginas) ?>
                            </strong>

                        </div>


                        <nav aria-label="Paginación de CUPS">

                            <ul class="pagination mb-0">

                                <!-- ANTERIOR -->
                                <?php if ($pagina > 1): ?>

                                    <li class="page-item">

                                        <a
                                            class="page-link"
                                            href="<?= e(
                                                url(
                                                    'index.php?controller=Cups&action=index' .
                                                    '&pagina=' . ($pagina - 1) .
                                                    '&por_pagina=' . $porPagina .
                                                    (!empty($busqueda)
                                                        ? '&buscar=' . urlencode($busqueda)
                                                        : '')
                                                )
                                            ) ?>"
                                            aria-label="Anterior"
                                        >

                                            <i class="bi bi-chevron-left"></i>

                                        </a>

                                    </li>

                                <?php else: ?>

                                    <li class="page-item disabled">

                                        <span class="page-link">

                                            <i class="bi bi-chevron-left"></i>

                                        </span>

                                    </li>

                                <?php endif; ?>


                                <!-- NÚMEROS -->
                                <?php

                                $inicio = max(1, $pagina - 2);

                                $fin = min(
                                    $totalPaginas,
                                    $pagina + 2
                                );

                                ?>

                                <?php for ($i = $inicio; $i <= $fin; $i++): ?>

                                    <li
                                        class="page-item <?= $i == $pagina ? 'active' : '' ?>"
                                    >

                                        <a
                                            class="page-link"
                                            href="<?= e(
                                                url(
                                                    'index.php?controller=Cups&action=index' .
                                                    '&pagina=' . $i .
                                                    '&por_pagina=' . $porPagina .
                                                    (!empty($busqueda)
                                                        ? '&buscar=' . urlencode($busqueda)
                                                        : '')
                                                )
                                            ) ?>"
                                        >

                                            <?= e($i) ?>

                                        </a>

                                    </li>

                                <?php endfor; ?>


                                <!-- SIGUIENTE -->
                                <?php if ($pagina < $totalPaginas): ?>

                                    <li class="page-item">

                                        <a
                                            class="page-link"
                                            href="<?= e(
                                                url(
                                                    'index.php?controller=Cups&action=index' .
                                                    '&pagina=' . ($pagina + 1) .
                                                    '&por_pagina=' . $porPagina .
                                                    (!empty($busqueda)
                                                        ? '&buscar=' . urlencode($busqueda)
                                                        : '')
                                                )
                                            ) ?>"
                                            aria-label="Siguiente"
                                        >

                                            <i class="bi bi-chevron-right"></i>

                                        </a>

                                    </li>

                                <?php else: ?>

                                    <li class="page-item disabled">

                                        <span class="page-link">

                                            <i class="bi bi-chevron-right"></i>

                                        </span>

                                    </li>

                                <?php endif; ?>

                            </ul>

                        </nav>

                    </div>

                <?php endif; ?>


            <?php elseif (!empty($busqueda)): ?>

                <!-- SIN RESULTADOS DE BÚSQUEDA -->
                <div class="text-center py-5">

                    <div class="mb-3">

                        <i class="bi bi-search fs-1 text-muted"></i>

                    </div>

                    <h5>
                        No se encontraron resultados
                    </h5>

                    <p class="text-muted mb-3">

                        No existen CUPS que coincidan con:

                        <strong>
                            "<?= e($busqueda) ?>"
                        </strong>

                    </p>

                    <a
                        href="<?= e(
                            url(
                                'index.php?controller=Cups&action=index'
                            )
                        ) ?>"
                        class="btn btn-outline-primary"
                    >

                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Ver todos los CUPS

                    </a>

                </div>


            <?php else: ?>

                <!-- BASE DE DATOS SIN CUPS -->
                <div class="text-center py-5">

                    <div class="mb-3">

                        <i class="bi bi-file-medical fs-1 text-muted"></i>

                    </div>

                    <h5>
                        No hay CUPS registrados
                    </h5>

                    <p class="text-muted mb-3">

                        Actualmente no existen códigos CUPS registrados
                        en el sistema.

                    </p>

                    <button
                        type="button"
                        class="btn btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#modalRegistrarCups"
                    >

                        <i class="bi bi-plus-circle-fill me-1"></i>
                        Registrar primer CUPS

                    </button>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>


<!-- ========================================================= -->
<!-- MODAL REGISTRAR CUPS -->
<!-- ========================================================= -->

<div
    class="modal fade cups-modal"
    id="modalRegistrarCups"
    tabindex="-1"
    aria-labelledby="modalRegistrarCupsLabel"
    aria-hidden="true"
>

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">


            <!-- ENCABEZADO -->
            <div class="modal-header">

                <div class="d-flex align-items-center">

                    <div class="cups-avatar me-3">

                        <i class="bi bi-file-medical"></i>

                    </div>

                    <div>

                        <h5
                            class="modal-title mb-0"
                            id="modalRegistrarCupsLabel"
                        >
                            Registrar nuevo CUPS
                        </h5>

                        <small class="text-white-50">
                            Registrar código y procedimiento CUPS
                        </small>

                    </div>

                </div>


                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal"
                    aria-label="Cerrar"
                ></button>

            </div>


            <!-- FORMULARIO -->
            <form
                method="POST"
                action="<?= e(
                    url(
                        'index.php?controller=Cups&action=guardar'
                    )
                ) ?>"
            >

                <div class="modal-body">

                    <div class="form-seccion">

                        <div class="form-seccion-titulo">

                            <i class="bi bi-info-circle me-2"></i>

                            Información del CUPS

                        </div>


                        <div class="row g-3">


                            <!-- CÓDIGO -->
                            <div class="col-md-4">

                                <label
                                    for="codigo"
                                    class="form-label fw-semibold"
                                >

                                    Código CUPS

                                    <span class="text-danger">
                                        *
                                    </span>

                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    id="codigo"
                                    name="codigo"
                                    maxlength="50"
                                    required
                                    autocomplete="off"
                                    placeholder="Ingrese el código CUPS"
                                >

                                <div class="form-text">

                                    Código único del procedimiento CUPS.

                                </div>

                            </div>


                            <!-- NOMBRE -->
                            <div class="col-md-8">

                                <label
                                    for="nombre"
                                    class="form-label fw-semibold"
                                >

                                    Nombre

                                    <span class="text-danger">
                                        *
                                    </span>

                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    id="nombre"
                                    name="nombre"
                                    maxlength="255"
                                    required
                                    autocomplete="off"
                                    placeholder="Nombre del procedimiento"
                                >

                            </div>


                            <!-- DESCRIPCIÓN -->
                            <div class="col-12">

                                <label
                                    for="descripcion"
                                    class="form-label fw-semibold"
                                >
                                    Descripción
                                </label>

                                <textarea
                                    class="form-control"
                                    id="descripcion"
                                    name="descripcion"
                                    rows="5"
                                    maxlength="1000"
                                    placeholder="Ingrese una descripción del procedimiento..."
                                ></textarea>

                            </div>

                        </div>

                    </div>


                    <!-- INFORMACIÓN -->
                    <div class="alert alert-light border mt-4 mb-0">

                        <div class="d-flex align-items-center">

                            <i class="bi bi-info-circle me-2 text-primary"></i>

                            <small class="text-muted">

                                Los campos marcados con

                                <strong class="text-danger">
                                    *
                                </strong>

                                son obligatorios.

                            </small>

                        </div>

                    </div>

                </div>


                <!-- BOTONES -->
                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                    >

                        <i class="bi bi-x-circle me-1"></i>

                        Cancelar

                    </button>


                    <button
                        type="submit"
                        class="btn btn-primary"
                    >

                        <i class="bi bi-check-lg me-1"></i>

                        Guardar CUPS

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- ========================================================= -->
<!-- MODAL EDITAR CUPS -->
<!-- ========================================================= -->

<div
    class="modal fade cups-modal"
    id="modalEditarCups"
    tabindex="-1"
    aria-labelledby="modalEditarCupsLabel"
    aria-hidden="true"
>

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">


            <!-- ENCABEZADO -->
            <div class="modal-header">

                <div class="d-flex align-items-center">

                    <div class="cups-avatar me-3">

                        <i class="bi bi-pencil-square"></i>

                    </div>

                    <div>

                        <h5
                            class="modal-title mb-0"
                            id="modalEditarCupsLabel"
                        >
                            Editar CUPS
                        </h5>

                        <small class="text-white-50">
                            Modificar la información del código y procedimiento
                        </small>

                    </div>

                </div>


                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal"
                    aria-label="Cerrar"
                ></button>

            </div>


            <!-- FORMULARIO -->
            <form
                method="POST"
                action="<?= e(
                    url(
                        'index.php?controller=Cups&action=actualizar'
                    )
                ) ?>"
            >

                <div class="modal-body">


                    <!-- ID -->
                    <input
                        type="hidden"
                        name="id"
                        id="editar_id"
                    >


                    <div class="form-seccion">

                        <div class="form-seccion-titulo">

                            <i class="bi bi-info-circle me-2"></i>

                            Información del CUPS

                        </div>


                        <div class="row g-3">


                            <!-- CÓDIGO -->
                            <div class="col-md-4">

                                <label
                                    for="editar_codigo"
                                    class="form-label fw-semibold"
                                >

                                    Código CUPS

                                    <span class="text-danger">
                                        *
                                    </span>

                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    id="editar_codigo"
                                    name="codigo"
                                    maxlength="50"
                                    required
                                    autocomplete="off"
                                    placeholder="Ingrese el código CUPS"
                                >

                                <div class="form-text">

                                    Código único del procedimiento CUPS.

                                </div>

                            </div>


                            <!-- NOMBRE -->
                            <div class="col-md-8">

                                <label
                                    for="editar_nombre"
                                    class="form-label fw-semibold"
                                >

                                    Nombre

                                    <span class="text-danger">
                                        *
                                    </span>

                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    id="editar_nombre"
                                    name="nombre"
                                    maxlength="255"
                                    required
                                    autocomplete="off"
                                    placeholder="Nombre del procedimiento"
                                >

                            </div>


                            <!-- DESCRIPCIÓN -->
                            <div class="col-12">

                                <label
                                    for="editar_descripcion"
                                    class="form-label fw-semibold"
                                >

                                    Descripción

                                </label>

                                <textarea
                                    class="form-control"
                                    id="editar_descripcion"
                                    name="descripcion"
                                    rows="5"
                                    maxlength="1000"
                                    placeholder="Ingrese una descripción del procedimiento..."
                                ></textarea>

                            </div>

                        </div>

                    </div>


                    <!-- INFORMACIÓN -->
                    <div class="alert alert-light border mt-4 mb-0">

                        <div class="d-flex align-items-center">

                            <i class="bi bi-info-circle me-2 text-primary"></i>

                            <small class="text-muted">

                                Está modificando la información del CUPS
                                seleccionado.

                            </small>

                        </div>

                    </div>

                </div>


                <!-- BOTONES -->
                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                    >

                        <i class="bi bi-x-circle me-1"></i>

                        Cancelar

                    </button>


                    <button
                        type="submit"
                        class="btn btn-primary"
                    >

                        <i class="bi bi-check-lg me-1"></i>

                        Actualizar CUPS

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- ========================================================= -->
<!-- ESTILOS DE LOS MODALES -->
<!-- ========================================================= -->

<style>

    .cups-modal .modal-content {

        border: none;

        border-radius: 18px;

        overflow: hidden;

        box-shadow:
            0 20px 50px rgba(0, 0, 0, 0.18);

    }


    .cups-modal .modal-header {

        background:
            linear-gradient(
                135deg,
                #0d6efd,
                #0b5ed7
            );

        color: #ffffff;

        border-bottom: none;

        padding: 1.25rem 1.5rem;

    }


    .cups-modal .modal-header .modal-title {

        font-weight: 600;

    }


    .cups-avatar {

        width: 48px;

        height: 48px;

        border-radius: 14px;

        display: flex;

        align-items: center;

        justify-content: center;

        background: rgba(255, 255, 255, 0.18);

        color: #ffffff;

        font-size: 1.35rem;

        flex-shrink: 0;

    }


    .cups-modal .modal-body {

        padding: 1.5rem;

        background: #ffffff;

    }


    .cups-modal .modal-footer {

        padding: 1rem 1.5rem;

        background: #ffffff;

        border-top: 1px solid #eeeeee;

    }


    .form-seccion {

        background: #f8f9fa;

        border: 1px solid #e9ecef;

        border-radius: 14px;

        padding: 1.25rem;

    }


    .form-seccion-titulo {

        font-weight: 600;

        color: #212529;

        margin-bottom: 1.25rem;

        padding-bottom: 0.75rem;

        border-bottom: 1px solid #dee2e6;

    }


    .cups-modal .form-label {

        color: #343a40;

    }


    .cups-modal .form-control {

        border-radius: 10px;

        padding: 0.65rem 0.8rem;

    }


    .cups-modal .form-control:focus {

        border-color: #86b7fe;

        box-shadow:
            0 0 0 0.2rem rgba(13, 110, 253, 0.15);

    }


    .cups-modal textarea.form-control {

        resize: vertical;

        min-height: 120px;

    }


    .cups-modal .btn {

        border-radius: 9px;

    }


    @media (max-width: 576px) {

        .cups-modal .modal-dialog {

            margin: 0.75rem;

        }


        .cups-modal .modal-header {

            padding: 1rem;

        }


        .cups-modal .modal-body {

            padding: 1rem;

        }


        .cups-modal .modal-footer {

            padding: 0.9rem 1rem;

        }


        .form-seccion {

            padding: 1rem;

        }

    }

</style>


<!-- ========================================================= -->
<!-- JAVASCRIPT MODAL EDITAR -->
<!-- ========================================================= -->

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const modalEditar =
            document.getElementById(
                'modalEditarCups'
            );


        if (!modalEditar) {

            return;

        }


        modalEditar.addEventListener(
            'show.bs.modal',
            function (event) {

                const boton =
                    event.relatedTarget;


                if (!boton) {

                    return;

                }


                /*
                 * Cargar ID
                 */
                document.getElementById(
                    'editar_id'
                ).value =
                    boton.getAttribute(
                        'data-id'
                    ) || '';


                /*
                 * Cargar código
                 */
                document.getElementById(
                    'editar_codigo'
                ).value =
                    boton.getAttribute(
                        'data-codigo'
                    ) || '';


                /*
                 * Cargar nombre
                 */
                document.getElementById(
                    'editar_nombre'
                ).value =
                    boton.getAttribute(
                        'data-nombre'
                    ) || '';


                /*
                 * Cargar descripción
                 */
                document.getElementById(
                    'editar_descripcion'
                ).value =
                    boton.getAttribute(
                        'data-descripcion'
                    ) || '';

            }

        );

    }

);

</script>


<?php

require_once __DIR__ . '/../layout/footer.php';

?>