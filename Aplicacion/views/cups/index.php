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
                            value="<?= e($busqueda ?? $buscar ?? '') ?>"
                            autocomplete="off"
                        >

                        <?php if (!empty($busqueda ?? $buscar ?? '')): ?>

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

                    <?php if (!empty($busqueda ?? $buscar ?? '')): ?>

                        <span class="text-muted">

                            Resultados para:

                            <strong>
                                "<?= e($busqueda ?? $buscar ?? '') ?>"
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

                    <?php if (!empty($busqueda ?? $buscar ?? '')): ?>

                        <input
                            type="hidden"
                            name="buscar"
                            value="<?= e($busqueda ?? $buscar ?? '') ?>"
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
                                    style="width: 180px;"
                                    class="text-center"
                                >
                                    Acciones
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($cups as $index => $item): ?>

                                <?php

                                $cupsId = (int)$item['id_cups'];

                                $procedimientoCups =
                                    $procedimientosPorCups[$cupsId] ?? null;

                                $procedimientoId =
                                    $procedimientoCups
                                    ? (int)$procedimientoCups['id_procedimiento']
                                    : 0;

                                $parametrosCups =
                                    $parametrosPorCups[$cupsId] ?? [];

                                ?>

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

                                            <!-- ADMINISTRAR PARÁMETROS -->
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-success"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalParametrosCups<?= $cupsId ?>"
                                                title="Administrar parámetros"
                                            >

                                                <i class="bi bi-sliders"></i>

                                            </button>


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
                                                    (!empty($busqueda ?? $buscar ?? '')
                                                        ? '&buscar=' . urlencode($busqueda ?? $buscar ?? '')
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

                                $inicio = max(
                                    1,
                                    $pagina - 2
                                );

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
                                                    (!empty($busqueda ?? $buscar ?? '')
                                                        ? '&buscar=' . urlencode($busqueda ?? $buscar ?? '')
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
                                                    (!empty($busqueda ?? $buscar ?? '')
                                                        ? '&buscar=' . urlencode($busqueda ?? $buscar ?? '')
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


            <?php elseif (!empty($busqueda ?? $buscar ?? '')): ?>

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
                            "<?= e($busqueda ?? $buscar ?? '') ?>"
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
<!-- MODALES DE PARÁMETROS POR CUPS -->
<!-- ========================================================= -->

<?php if (!empty($cups)): ?>

    <?php foreach ($cups as $item): ?>

        <?php

        $cupsId = (int)$item['id_cups'];

        $procedimientoCups =
            $procedimientosPorCups[$cupsId] ?? null;

        $procedimientoId =
            $procedimientoCups
            ? (int)$procedimientoCups['id_procedimiento']
            : 0;

        $parametrosCups =
            $parametrosPorCups[$cupsId] ?? [];

        ?>

        <div
            class="modal fade cups-modal"
            id="modalParametrosCups<?= $cupsId ?>"
            tabindex="-1"
            aria-labelledby="modalParametrosCupsLabel<?= $cupsId ?>"
            aria-hidden="true"
        >

            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">

                <div class="modal-content">

                    <!-- ENCABEZADO -->
                    <div class="modal-header">

                        <div class="d-flex align-items-center">

                            <div class="cups-avatar me-3">

                                <i class="bi bi-sliders"></i>

                            </div>

                            <div>

                                <h5
                                    class="modal-title mb-0"
                                    id="modalParametrosCupsLabel<?= $cupsId ?>"
                                >
                                    Administración de parámetros
                                </h5>

                                <small class="text-white-50">

                                    <?= e($item['codigo']) ?>
                                    -
                                    <?= e($item['nombre']) ?>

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


                    <!-- CUERPO -->
                    <div class="modal-body">

                        <!-- INFORMACIÓN DEL CUPS -->
                        <div class="form-seccion mb-4">

                            <div class="form-seccion-titulo">

                                <i class="bi bi-file-medical me-2"></i>

                                Información del CUPS

                            </div>

                            <div class="row g-3">

                                <div class="col-md-3">

                                    <label class="form-label fw-semibold">
                                        Código CUPS
                                    </label>

                                    <div>

                                        <span class="badge bg-primary-subtle text-primary px-3 py-2">

                                            <?= e($item['codigo']) ?>

                                        </span>

                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <label class="form-label fw-semibold">
                                        Procedimiento
                                    </label>

                                    <div class="form-control bg-white">

                                        <?php if ($procedimientoCups): ?>

                                            <?= e(
                                                $procedimientoCups['cups_nombre']
                                                ?? $item['nombre']
                                            ) ?>

                                        <?php else: ?>

                                            <span class="text-muted fst-italic">

                                                No existe un procedimiento asociado

                                            </span>

                                        <?php endif; ?>

                                    </div>

                                </div>

                                <div class="col-md-3">

                                    <label class="form-label fw-semibold">
                                        Parámetros registrados
                                    </label>

                                    <div class="form-control bg-white">

                                        <strong>
                                            <?= e(count($parametrosCups)) ?>
                                        </strong>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <?php if ($procedimientoCups): ?>

                            <!-- LISTADO DE PARÁMETROS -->
                            <div class="form-seccion">

                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">

                                    <div>

                                        <div class="form-seccion-titulo mb-1">

                                            <i class="bi bi-list-check me-2"></i>

                                            Parámetros configurados

                                        </div>

                                        <small class="text-muted">

                                            Parámetros asociados al procedimiento

                                            <strong>
                                                <?= e($item['codigo']) ?>
                                            </strong>

                                        </small>

                                    </div>


                                    <!-- BOTÓN NUEVO PARÁMETRO -->
                                    <button
                                        type="button"
                                        class="btn btn-primary"
                                        onclick="mostrarFormularioParametro(<?= $cupsId ?>)"
                                    >

                                        <i class="bi bi-plus-circle-fill me-1"></i>

                                        Nuevo parámetro

                                    </button>

                                </div>


                                <?php if (!empty($parametrosCups)): ?>

                                    <div class="table-responsive">

                                        <table class="table table-hover align-middle mb-0">

                                            <thead class="table-light">

                                                <tr>

                                                    <th>
                                                        Parámetro
                                                    </th>

                                                    <th>
                                                        Grupo
                                                    </th>

                                                    <th>
                                                        Unidad
                                                    </th>

                                                    <th>
                                                        Método
                                                    </th>

                                                    <th>
                                                        Código Máquina
                                                    </th>

                                                    <th>
                                                        Rango Biológico
                                                    </th>

                                                    <th
                                                        class="text-center"
                                                        style="width: 100px;"
                                                    >
                                                        Respuesta
                                                    </th>

                                                    <th
                                                        class="text-center"
                                                        style="width: 100px;"
                                                    >
                                                        Estado
                                                    </th>

                                                </tr>

                                            </thead>

                                            <tbody>

                                                <?php foreach ($parametrosCups as $parametro): ?>

                                                    <?php

                                                    $parametroId =
                                                        (int)($parametro['id_parametro'] ?? 0);

                                                    $respuestasParametro =
                                                        $parametro['respuestas'] ?? [];

                                                    $tieneOpciones =
                                                        !empty($respuestasParametro);

                                                    ?>

                                                    <tr>

                                                        <td>

                                                            <div class="fw-semibold">

                                                                <?= e($parametro['nombre']) ?>

                                                            </div>

                                                        </td>

                                                        <td>

                                                            <?= e(
                                                                $parametro['tipo_parametro_nombre']
                                                                ?? ''
                                                            ) ?>

                                                        </td>

                                                        <td>

                                                            <?php if (!empty($parametro['unidad'])): ?>

                                                                <?= e($parametro['unidad']) ?>

                                                            <?php else: ?>

                                                                <span class="text-muted">
                                                                    —
                                                                </span>

                                                            <?php endif; ?>

                                                        </td>

                                                        <td>

                                                            <?= e($parametro['metodo']) ?>

                                                        </td>

                                                        <td>

                                                            <?php if (!empty($parametro['codigo_maquina'])): ?>

                                                                <?= e($parametro['codigo_maquina']) ?>

                                                            <?php else: ?>

                                                                <span class="text-muted">
                                                                    —
                                                                </span>

                                                            <?php endif; ?>

                                                        </td>

                                                        <td>

                                                            <?php if (!empty($parametro['valor_referencia'])): ?>

                                                                <span
                                                                    title="<?= e($parametro['valor_referencia']) ?>"
                                                                >

                                                                    <?= e(
                                                                        mb_strimwidth(
                                                                            $parametro['valor_referencia'],
                                                                            0,
                                                                            50,
                                                                            '...'
                                                                        )
                                                                    ) ?>

                                                                </span>

                                                            <?php else: ?>

                                                                <span class="text-muted">
                                                                    —
                                                                </span>

                                                            <?php endif; ?>

                                                        </td>


                                                        <!-- TIPO / CONFIGURACIÓN DE RESPUESTA -->
                                                        <td class="text-center">

                                                            <?php if ($parametroId > 0): ?>

                                                                <?php if ($tieneOpciones): ?>

                                                                    <button
                                                                        type="button"
                                                                        class="btn btn-sm btn-outline-primary"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#modalConfigRespuesta<?= $parametroId ?>"
                                                                        title="Configurar respuestas"
                                                                    >

                                                                        <i class="bi bi-list-check"></i>

                                                                    </button>

                                                                <?php else: ?>

                                                                    <button
                                                                        type="button"
                                                                        class="btn btn-sm btn-outline-secondary"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#modalConfigRespuesta<?= $parametroId ?>"
                                                                        title="Configurar respuesta"
                                                                    >

                                                                        <i class="bi bi-pencil-square"></i>

                                                                    </button>

                                                                <?php endif; ?>

                                                            <?php endif; ?>

                                                        </td>


                                                        <!-- ESTADO Y ACCIÓN ACTIVAR / INACTIVAR -->
                                                        <td class="text-center">

                                                            <?php
                                                            $estadoParametro = (string)($parametro['estado'] ?? 'Activo');
                                                            $parametroActivo = (mb_strtolower($estadoParametro) === 'activo');
                                                            ?>

                                                            <?php if ($parametroActivo): ?>

                                                                <span class="badge bg-success-subtle text-success d-block mb-2">
                                                                    <i class="bi bi-check-circle-fill me-1"></i>Activo
                                                                </span>

                                                            <?php else: ?>

                                                                <span class="badge bg-secondary-subtle text-secondary d-block mb-2">
                                                                    <i class="bi bi-pause-circle-fill me-1"></i>Inactivo
                                                                </span>

                                                            <?php endif; ?>

                                                            <a
                                                                href="<?= e(url(
                                                                    'index.php?controller=parametro&action=cambiarEstado&id=' .
                                                                    $parametroId .
                                                                    '&cupsId=' . $cupsId
                                                                )) ?>"
                                                                class="btn btn-sm <?= $parametroActivo ? 'btn-outline-danger' : 'btn-outline-success' ?>"
                                                                title="<?= $parametroActivo ? 'Inactivar parámetro' : 'Activar parámetro' ?>"
                                                                onclick="return confirm('¿Está seguro de <?= $parametroActivo ? 'inactivar' : 'activar' ?> este parámetro?');"
                                                            >
                                                                <i class="bi <?= $parametroActivo ? 'bi-toggle-off' : 'bi-toggle-on' ?> me-1"></i>
                                                                <?= $parametroActivo ? 'Inactivar' : 'Activar' ?>
                                                            </a>

                                                        </td>

                                                    </tr>

                                                <?php endforeach; ?>

                                            </tbody>

                                        </table>

                                    </div>

                                <?php else: ?>

                                    <div class="text-center py-4">

                                        <div class="mb-3">

                                            <i class="bi bi-sliders fs-1 text-muted"></i>

                                        </div>

                                        <h6>
                                            No hay parámetros configurados
                                        </h6>

                                        <p class="text-muted mb-3">

                                            Este procedimiento todavía no tiene
                                            parámetros asociados.

                                        </p>

                                        <!-- BOTÓN PARA PRIMER PARÁMETRO -->
                                        <button
                                            type="button"
                                            class="btn btn-primary"
                                            onclick="mostrarFormularioParametro(<?= $cupsId ?>)"
                                        >

                                            <i class="bi bi-plus-circle me-1"></i>

                                            Agregar primer parámetro

                                        </button>

                                    </div>

                                <?php endif; ?>


                                <!-- FORMULARIO NUEVO PARÁMETRO -->
                                <div
                                    id="formularioParametro<?= $cupsId ?>"
                                    class="mt-4"
                                    style="display: none;"
                                >

                                    <div class="border rounded-3 p-3 bg-white">

                                        <div class="d-flex justify-content-between align-items-center mb-3">

                                            <div>

                                                <h6 class="mb-1">

                                                    <i class="bi bi-plus-circle text-primary me-2"></i>

                                                    Nuevo parámetro

                                                </h6>

                                                <small class="text-muted">

                                                    El parámetro quedará asociado automáticamente
                                                    al procedimiento de este CUPS.

                                                </small>

                                            </div>

                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-secondary"
                                                onclick="ocultarFormularioParametro(<?= $cupsId ?>)"
                                            >

                                                <i class="bi bi-x-lg"></i>

                                            </button>

                                        </div>


                                        <form
                                            method="POST"
                                            action="<?= e(
                                                url(
                                                    'index.php?controller=parametro&action=guardar'
                                                )
                                            ) ?>"
                                        >

                                            <!-- PROCEDIMIENTO AUTOMÁTICO -->
                                            <input
                                                type="hidden"
                                                name="procedimientoId"
                                                value="<?= e($procedimientoId) ?>"
                                            >

                                            <!-- CUPS AUTOMÁTICO -->
                                            <input
                                                type="hidden"
                                                name="cupsId"
                                                value="<?= e($cupsId) ?>"
                                            >


                                            <div class="row g-3">


                                                <!-- NOMBRE -->
                                                <div class="col-md-6">

                                                    <label
                                                        for="parametro_nombre_<?= $cupsId ?>"
                                                        class="form-label fw-semibold"
                                                    >

                                                        Nombre del Parámetro

                                                        <span class="text-danger">
                                                            *
                                                        </span>

                                                    </label>

                                                    <input
                                                        type="text"
                                                        class="form-control"
                                                        id="parametro_nombre_<?= $cupsId ?>"
                                                        name="nombre"
                                                        maxlength="50"
                                                        required
                                                        autocomplete="off"
                                                        placeholder="Ejemplo: Urea"
                                                    >

                                                </div>


                                                <!-- GRUPO -->
                                                <div class="col-md-6">

                                                    <label
                                                        for="parametro_grupo_<?= $cupsId ?>"
                                                        class="form-label fw-semibold"
                                                    >

                                                        Grupo

                                                    </label>

                                                    <select
                                                        class="form-select"
                                                        id="parametro_grupo_<?= $cupsId ?>"
                                                        name="tipo_parametroId"
                                                    >

                                                        <option value="">

                                                            Seleccione un Grupo

                                                        </option>

                                                        <?php foreach (($tiposParametro ?? []) as $tipo): ?>

                                                            <?php if ((int)$tipo['id_tipo_parametro'] > 1): ?>

                                                                <option
                                                                    value="<?= e($tipo['id_tipo_parametro']) ?>"
                                                                >

                                                                    <?= e($tipo['nombre']) ?>

                                                                </option>

                                                            <?php endif; ?>

                                                        <?php endforeach; ?>

                                                    </select>

                                                </div>


                                                <!-- UNIDAD -->
                                                <div class="col-md-4">

                                                    <label
                                                        for="parametro_unidad_<?= $cupsId ?>"
                                                        class="form-label fw-semibold"
                                                    >

                                                        Unidad de medida

                                                    </label>

                                                    <input
                                                        type="text"
                                                        class="form-control"
                                                        id="parametro_unidad_<?= $cupsId ?>"
                                                        name="unidad"
                                                        maxlength="30"
                                                        autocomplete="off"
                                                        placeholder="Ejemplo: mg/dL"
                                                    >

                                                </div>


                                                <!-- MÉTODO -->
                                                <div class="col-md-4">

                                                    <label
                                                        for="parametro_metodo_<?= $cupsId ?>"
                                                        class="form-label fw-semibold"
                                                    >

                                                        Método de Análisis

                                                        <span class="text-danger">
                                                            *
                                                        </span>

                                                    </label>

                                                    <select
                                                        class="form-select"
                                                        id="parametro_metodo_<?= $cupsId ?>"
                                                        name="metodo"
                                                        required
                                                    >

                                                        <option value="">

                                                            Seleccione un Método

                                                        </option>

                                                        <option value="Manual">

                                                            Manual

                                                        </option>

                                                        <option value="Automático">

                                                            Automático

                                                        </option>

                                                    </select>

                                                </div>


                                                <!-- CÓDIGO MÁQUINA -->
                                                <div class="col-md-4">

                                                    <label
                                                        for="parametro_maquina_<?= $cupsId ?>"
                                                        class="form-label fw-semibold"
                                                    >

                                                        Código Máquina

                                                    </label>

                                                    <input
                                                        type="text"
                                                        class="form-control"
                                                        id="parametro_maquina_<?= $cupsId ?>"
                                                        name="codigo_maquina"
                                                        maxlength="50"
                                                        autocomplete="off"
                                                        placeholder="Código del equipo"
                                                    >

                                                </div>


                                                <!-- RANGO BIOLÓGICO -->
                                                <div class="col-12">

                                                    <label
                                                        for="parametro_referencia_<?= $cupsId ?>"
                                                        class="form-label fw-semibold"
                                                    >

                                                        Rango Biológico

                                                    </label>

                                                    <textarea
                                                        class="form-control"
                                                        id="parametro_referencia_<?= $cupsId ?>"
                                                        name="valor_referencia"
                                                        rows="3"
                                                        maxlength="300"
                                                        placeholder="Ingrese el rango biológico o valor de referencia..."
                                                    ></textarea>

                                                </div>


                                                <!-- TIPO DE RESPUESTA -->
                                                <div class="col-md-6">

                                                    <label
                                                        for="tipo_respuesta_<?= $cupsId ?>"
                                                        class="form-label fw-semibold"
                                                    >

                                                        Tipo de respuesta

                                                    </label>

                                                    <select
                                                        class="form-select"
                                                        id="tipo_respuesta_<?= $cupsId ?>"
                                                        name="tipo_respuesta"
                                                        onchange="cambiarTipoRespuestaParametro(<?= $cupsId ?>)"
                                                    >

                                                        <option value="texto">

                                                            Texto libre

                                                        </option>

                                                        <option value="opciones">

                                                            Selección de opciones

                                                        </option>

                                                    </select>

                                                    <div class="form-text">

                                                        Seleccione cómo se registrará
                                                        el resultado del parámetro.

                                                    </div>

                                                </div>


                                                <!-- RESPUESTA DE TEXTO LIBRE -->
                                                <div
                                                    class="col-12"
                                                    id="contenedorTextoParametro<?= $cupsId ?>"
                                                >

                                                    <div class="border rounded-3 p-3 bg-light">

                                                        <div class="fw-semibold mb-2">

                                                            <i class="bi bi-pencil-square text-primary me-2"></i>

                                                            Respuesta de texto libre

                                                        </div>

                                                        <small class="text-muted d-block mb-3">

                                                            El resultado se podrá ingresar
                                                            manualmente como texto al momento
                                                            de registrar el examen.

                                                        </small>

                                                        <input
                                                            type="text"
                                                            name="respuesta_texto"
                                                            class="form-control"
                                                            maxlength="255"
                                                            autocomplete="off"
                                                            placeholder="Ingrese una respuesta de texto"
                                                        >

                                                    </div>

                                                </div>


                                                <!-- OPCIONES DE RESPUESTA -->
                                                <div
                                                    class="col-12"
                                                    id="contenedorOpcionesParametro<?= $cupsId ?>"
                                                    style="display: none;"
                                                >

                                                    <div class="border rounded-3 p-3 bg-light">

                                                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">

                                                            <div>

                                                                <div class="fw-semibold">

                                                                    <i class="bi bi-list-check text-primary me-2"></i>

                                                                    Opciones de respuesta

                                                                </div>

                                                                <small class="text-muted">

                                                                    Estas opciones aparecerán como una lista
                                                                    para registrar el resultado.

                                                                </small>

                                                            </div>


                                                            <button
                                                                type="button"
                                                                class="btn btn-sm btn-outline-primary"
                                                                onclick="agregarOpcionParametro(<?= $cupsId ?>)"
                                                            >

                                                                <i class="bi bi-plus-circle me-1"></i>

                                                                Agregar opción

                                                            </button>

                                                        </div>


                                                        <div
                                                            id="listaOpcionesParametro<?= $cupsId ?>"
                                                        >

                                                            <!-- OPCIÓN 1 -->
                                                            <div class="row g-2 mb-2 opcion-parametro-item">

                                                                <div class="col">

                                                                    <input
                                                                        type="text"
                                                                        name="opciones[]"
                                                                        class="form-control"
                                                                        maxlength="100"
                                                                        autocomplete="off"
                                                                        placeholder="Ejemplo: POSITIVO"
                                                                    >

                                                                </div>

                                                                <div class="col-auto">

                                                                    <button
                                                                        type="button"
                                                                        class="btn btn-outline-danger"
                                                                        onclick="eliminarOpcionParametro(this)"
                                                                        title="Eliminar opción"
                                                                    >

                                                                        <i class="bi bi-trash"></i>

                                                                    </button>

                                                                </div>

                                                            </div>


                                                            <!-- OPCIÓN 2 -->
                                                            <div class="row g-2 mb-2 opcion-parametro-item">

                                                                <div class="col">

                                                                    <input
                                                                        type="text"
                                                                        name="opciones[]"
                                                                        class="form-control"
                                                                        maxlength="100"
                                                                        autocomplete="off"
                                                                        placeholder="Ejemplo: NEGATIVO"
                                                                    >

                                                                </div>

                                                                <div class="col-auto">

                                                                    <button
                                                                        type="button"
                                                                        class="btn btn-outline-danger"
                                                                        onclick="eliminarOpcionParametro(this)"
                                                                        title="Eliminar opción"
                                                                    >

                                                                        <i class="bi bi-trash"></i>

                                                                    </button>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>

                                            </div>


                                            <div class="d-flex justify-content-end gap-2 mt-3">

                                                <button
                                                    type="button"
                                                    class="btn btn-secondary"
                                                    onclick="ocultarFormularioParametro(<?= $cupsId ?>)"
                                                >

                                                    <i class="bi bi-x-circle me-1"></i>

                                                    Cancelar

                                                </button>


                                                <button
                                                    type="submit"
                                                    class="btn btn-primary"
                                                >

                                                    <i class="bi bi-check-lg me-1"></i>

                                                    Guardar parámetro

                                                </button>

                                            </div>

                                        </form>

                                    </div>

                                </div>

                            </div>

                        <?php else: ?>

                            <!-- SIN PROCEDIMIENTO -->
                            <div class="alert alert-warning border">

                                <div class="d-flex align-items-start">

                                    <i class="bi bi-exclamation-triangle-fill me-2"></i>

                                    <div>

                                        <strong>

                                            Este CUPS no tiene un procedimiento asociado.

                                        </strong>

                                        <div class="small mt-1">

                                            Primero debe existir un procedimiento
                                            asociado al CUPS para poder registrar
                                            parámetros.

                                        </div>

                                    </div>

                                </div>

                            </div>

                        <?php endif; ?>

                    </div>


                    <!-- PIE -->
                    <div class="modal-footer">

                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal"
                        >

                            <i class="bi bi-x-circle me-1"></i>

                            Cerrar

                        </button>

                    </div>

                </div>

            </div>

        </div>


        <!-- ================================================= -->
        <!-- MODALES CONFIGURAR RESPUESTA DE CADA PARÁMETRO -->
        <!-- ================================================= -->

        <?php foreach ($parametrosCups as $parametro): ?>

            <?php

            $parametroId =
                (int)($parametro['id_parametro'] ?? 0);

            if ($parametroId <= 0) {
                continue;
            }

            $respuestasParametro =
                $parametro['respuestas'] ?? [];

            $tieneOpciones =
                !empty($respuestasParametro);

            ?>

            <div
                class="modal fade cups-modal"
                id="modalConfigRespuesta<?= $parametroId ?>"
                tabindex="-1"
                aria-labelledby="modalConfigRespuestaLabel<?= $parametroId ?>"
                aria-hidden="true"
            >

                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">

                    <div class="modal-content">

                        <!-- ENCABEZADO -->
                        <div class="modal-header">

                            <div class="d-flex align-items-center">

                                <div class="cups-avatar me-3">

                                    <i class="bi bi-list-check"></i>

                                </div>

                                <div>

                                    <h5
                                        class="modal-title mb-0"
                                        id="modalConfigRespuestaLabel<?= $parametroId ?>"
                                    >

                                        Configurar respuesta

                                    </h5>

                                    <small class="text-white-50">

                                        <?= e($parametro['nombre'] ?? '') ?>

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
                                    'index.php?controller=parametro&action=actualizar'
                                )
                            ) ?>"
                        >

                            <div class="modal-body">

                                <!--
                                 * Los siguientes campos conservan
                                 * toda la información actual del parámetro.
                                 * Solo se modifica la configuración
                                 * de la respuesta.
                                 -->

                                <input
                                    type="hidden"
                                    name="id_parametro"
                                    value="<?= e($parametroId) ?>"
                                >

                                <input
                                    type="hidden"
                                    name="procedimientoId"
                                    value="<?= e(
                                        $parametro['procedimientoId']
                                        ?? $procedimientoId
                                    ) ?>"
                                >

                                <input
                                    type="hidden"
                                    name="cupsId"
                                    value="<?= e($cupsId) ?>"
                                >

                                <input
                                    type="hidden"
                                    name="nombre"
                                    value="<?= e($parametro['nombre'] ?? '') ?>"
                                >

                                <input
                                    type="hidden"
                                    name="metodo"
                                    value="<?= e($parametro['metodo'] ?? 'Manual') ?>"
                                >

                                <input
                                    type="hidden"
                                    name="unidad"
                                    value="<?= e($parametro['unidad'] ?? '') ?>"
                                >

                                <input
                                    type="hidden"
                                    name="valor_referencia"
                                    value="<?= e($parametro['valor_referencia'] ?? '') ?>"
                                >

                                <input
                                    type="hidden"
                                    name="estado"
                                    value="<?= e($parametro['estado'] ?? 'Activo') ?>"
                                >

                                <input
                                    type="hidden"
                                    name="tipo_parametroId"
                                    value="<?= e(
                                        $parametro['tipo_parametroId']
                                        ?? ''
                                    ) ?>"
                                >

                                <input
                                    type="hidden"
                                    name="codigo_maquina"
                                    value="<?= e($parametro['codigo_maquina'] ?? '') ?>"
                                >


                                <!-- INFORMACIÓN DEL PARÁMETRO -->
                                <div class="form-seccion mb-4">

                                    <div class="form-seccion-titulo">

                                        <i class="bi bi-info-circle me-2"></i>

                                        Parámetro

                                    </div>

                                    <div class="row g-3">

                                        <div class="col-md-8">

                                            <label class="form-label fw-semibold">
                                                Nombre del parámetro
                                            </label>

                                            <div class="form-control bg-white">

                                                <?= e($parametro['nombre'] ?? '') ?>

                                            </div>

                                        </div>

                                        <div class="col-md-4">

                                            <label class="form-label fw-semibold">
                                                Método
                                            </label>

                                            <div class="form-control bg-white">

                                                <?= e($parametro['metodo'] ?? '') ?>

                                            </div>

                                        </div>

                                    </div>

                                </div>


                                <!-- TIPO DE RESPUESTA -->
                                <div class="form-seccion">

                                    <div class="form-seccion-titulo">

                                        <i class="bi bi-ui-checks me-2"></i>

                                        Tipo de respuesta

                                    </div>


                                    <div class="row g-3">

                                        <div class="col-12">

                                            <label
                                                for="tipoRespuestaConfig<?= $parametroId ?>"
                                                class="form-label fw-semibold"
                                            >

                                                ¿Cómo se registrará el resultado?

                                            </label>

                                            <select
                                                class="form-select"
                                                id="tipoRespuestaConfig<?= $parametroId ?>"
                                                name="tipo_respuesta"
                                                onchange="cambiarTipoRespuestaConfiguracion(<?= $parametroId ?>)"
                                            >

                                                <option
                                                    value="texto"
                                                    <?= !$tieneOpciones ? 'selected' : '' ?>
                                                >

                                                    Texto libre

                                                </option>

                                                <option
                                                    value="opciones"
                                                    <?= $tieneOpciones ? 'selected' : '' ?>
                                                >

                                                    Selección de opciones

                                                </option>

                                            </select>

                                            <div class="form-text">

                                                Puede cambiar un parámetro existente
                                                de texto libre a selección de opciones
                                                o volverlo nuevamente de texto libre.

                                            </div>

                                        </div>


                                        <!-- TEXTO LIBRE -->
                                        <div
                                            class="col-12"
                                            id="textoConfigRespuesta<?= $parametroId ?>"
                                            style="<?= $tieneOpciones ? 'display:none;' : 'display:block;' ?>"
                                        >

                                            <div class="border rounded-3 p-3 bg-light">

                                                <div class="fw-semibold mb-2">

                                                    <i class="bi bi-pencil-square text-primary me-2"></i>

                                                    Texto libre

                                                </div>

                                                <small class="text-muted">

                                                    El resultado podrá escribirse
                                                    manualmente al registrar el examen.

                                                </small>

                                            </div>

                                        </div>


                                        <!-- OPCIONES -->
                                        <div
                                            class="col-12"
                                            id="opcionesConfigRespuesta<?= $parametroId ?>"
                                            style="<?= $tieneOpciones ? 'display:block;' : 'display:none;' ?>"
                                        >

                                            <div class="border rounded-3 p-3 bg-light">

                                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">

                                                    <div>

                                                        <div class="fw-semibold">

                                                            <i class="bi bi-list-check text-primary me-2"></i>

                                                            Opciones de respuesta

                                                        </div>

                                                        <small class="text-muted">

                                                            Estas opciones aparecerán como
                                                            una lista desplegable al registrar
                                                            el resultado.

                                                        </small>

                                                    </div>


                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-outline-primary"
                                                        onclick="agregarOpcionConfiguracion(<?= $parametroId ?>)"
                                                    >

                                                        <i class="bi bi-plus-circle me-1"></i>

                                                        Agregar opción

                                                    </button>

                                                </div>


                                                <div
                                                    id="listaOpcionesConfiguracion<?= $parametroId ?>"
                                                >

                                                    <?php if ($tieneOpciones): ?>

                                                        <?php foreach ($respuestasParametro as $respuesta): ?>

                                                            <?php
                                                            $nombreRespuesta =
                                                                $respuesta['nombre'] ?? '';
                                                            ?>

                                                            <div class="row g-2 mb-2 opcion-configuracion-item">

                                                                <div class="col">

                                                                    <input
                                                                        type="text"
                                                                        name="opciones[]"
                                                                        class="form-control"
                                                                        maxlength="100"
                                                                        autocomplete="off"
                                                                        value="<?= e($nombreRespuesta) ?>"
                                                                        placeholder="Ingrese una opción"
                                                                    >

                                                                </div>

                                                                <div class="col-auto">

                                                                    <button
                                                                        type="button"
                                                                        class="btn btn-outline-danger"
                                                                        onclick="eliminarOpcionConfiguracion(this)"
                                                                        title="Eliminar opción"
                                                                    >

                                                                        <i class="bi bi-trash"></i>

                                                                    </button>

                                                                </div>

                                                            </div>

                                                        <?php endforeach; ?>

                                                    <?php else: ?>

                                                        <div class="row g-2 mb-2 opcion-configuracion-item">

                                                            <div class="col">

                                                                <input
                                                                    type="text"
                                                                    name="opciones[]"
                                                                    class="form-control"
                                                                    maxlength="100"
                                                                    autocomplete="off"
                                                                    placeholder="Ejemplo: POSITIVO"
                                                                >

                                                            </div>

                                                            <div class="col-auto">

                                                                <button
                                                                    type="button"
                                                                    class="btn btn-outline-danger"
                                                                    onclick="eliminarOpcionConfiguracion(this)"
                                                                    title="Eliminar opción"
                                                                >

                                                                    <i class="bi bi-trash"></i>

                                                                </button>

                                                            </div>

                                                        </div>

                                                    <?php endif; ?>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>


                                <!-- ADVERTENCIA -->
                                <div class="alert alert-light border mt-4 mb-0">

                                    <div class="d-flex align-items-start">

                                        <i class="bi bi-shield-check text-success me-2"></i>

                                        <div>

                                            <strong>
                                                Configuración segura
                                            </strong>

                                            <div class="small text-muted mt-1">

                                                Este cambio modifica únicamente
                                                las opciones disponibles para este
                                                parámetro. Los resultados que ya
                                                hayan sido registrados no serán modificados.

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>


                            <!-- PIE -->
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

                                    Guardar configuración

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    <?php endforeach; ?>

<?php endif; ?>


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
                        name="id_cups"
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

    max-height: calc(100vh - 180px);

    overflow-y: auto;

}

.cups-modal .modal-dialog {

    max-height: calc(100vh - 2rem);

}

.cups-modal .modal-content {

    max-height: calc(100vh - 2rem);

}

.cups-modal .modal-body {

    scrollbar-width: thin;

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


    /*
     * =========================================================
     * OPCIONES DE RESPUESTA
     * =========================================================
     */

    .opcion-parametro-item,
    .opcion-configuracion-item {

        transition:
            opacity 0.15s ease,
            transform 0.15s ease;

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


/*
 * =========================================================
 * MOSTRAR FORMULARIO DE NUEVO PARÁMETRO
 * =========================================================
 */

function mostrarFormularioParametro(cupsId)
{

    const formulario =
        document.getElementById(
            'formularioParametro' + cupsId
        );


    if (!formulario) {

        return;

    }


    formulario.style.display =
        'block';


    cambiarTipoRespuestaParametro(cupsId);


    formulario.scrollIntoView({
        behavior: 'smooth',
        block: 'nearest'
    });

}


/*
 * =========================================================
 * OCULTAR FORMULARIO DE NUEVO PARÁMETRO
 * =========================================================
 */

function ocultarFormularioParametro(cupsId)
{

    const formulario =
        document.getElementById(
            'formularioParametro' + cupsId
        );


    if (!formulario) {

        return;

    }


    formulario.style.display =
        'none';


    const selector =
        document.getElementById(
            'tipo_respuesta_' + cupsId
        );


    if (selector) {

        selector.value =
            'texto';

    }


    const contenedorTexto =
        document.getElementById(
            'contenedorTextoParametro' + cupsId
        );


    if (contenedorTexto) {

        contenedorTexto.style.display =
            'block';

    }


    const contenedor =
        document.getElementById(
            'contenedorOpcionesParametro' + cupsId
        );


    if (contenedor) {

        contenedor.style.display =
            'none';

    }


    const lista =
        document.getElementById(
            'listaOpcionesParametro' + cupsId
        );


    if (lista) {

        lista.innerHTML = `

            <div class="row g-2 mb-2 opcion-parametro-item">

                <div class="col">

                    <input
                        type="text"
                        name="opciones[]"
                        class="form-control"
                        maxlength="100"
                        autocomplete="off"
                        placeholder="Ejemplo: POSITIVO"
                    >

                </div>

                <div class="col-auto">

                    <button
                        type="button"
                        class="btn btn-outline-danger"
                        onclick="eliminarOpcionParametro(this)"
                        title="Eliminar opción"
                    >

                        <i class="bi bi-trash"></i>

                    </button>

                </div>

            </div>


            <div class="row g-2 mb-2 opcion-parametro-item">

                <div class="col">

                    <input
                        type="text"
                        name="opciones[]"
                        class="form-control"
                        maxlength="100"
                        autocomplete="off"
                        placeholder="Ejemplo: NEGATIVO"
                    >

                </div>

                <div class="col-auto">

                    <button
                        type="button"
                        class="btn btn-outline-danger"
                        onclick="eliminarOpcionParametro(this)"
                        title="Eliminar opción"
                    >

                        <i class="bi bi-trash"></i>

                    </button>

                </div>

            </div>

        `;

    }

}


/*
 * =========================================================
 * CAMBIAR TIPO DE RESPUESTA PARA NUEVO PARÁMETRO
 * =========================================================
 */

function cambiarTipoRespuestaParametro(cupsId)
{

    const selector =
        document.getElementById(
            'tipo_respuesta_' + cupsId
        );


    const contenedorTexto =
        document.getElementById(
            'contenedorTextoParametro' + cupsId
        );


    const contenedorOpciones =
        document.getElementById(
            'contenedorOpcionesParametro' + cupsId
        );


    if (
        !selector ||
        !contenedorTexto ||
        !contenedorOpciones
    ) {

        return;

    }


    if (
        selector.value === 'opciones'
    ) {

        contenedorTexto.style.display =
            'none';

        contenedorOpciones.style.display =
            'block';

    }

    else {

        contenedorTexto.style.display =
            'block';

        contenedorOpciones.style.display =
            'none';

    }

}


/*
 * =========================================================
 * AGREGAR OPCIÓN PARA NUEVO PARÁMETRO
 * =========================================================
 */

function agregarOpcionParametro(cupsId)
{

    const lista =
        document.getElementById(
            'listaOpcionesParametro' + cupsId
        );


    if (!lista) {

        return;

    }


    const fila =
        document.createElement(
            'div'
        );


    fila.className =
        'row g-2 mb-2 opcion-parametro-item';


    fila.innerHTML = `

        <div class="col">

            <input
                type="text"
                name="opciones[]"
                class="form-control"
                maxlength="100"
                autocomplete="off"
                placeholder="Ingrese una opción"
            >

        </div>

        <div class="col-auto">

            <button
                type="button"
                class="btn btn-outline-danger"
                onclick="eliminarOpcionParametro(this)"
                title="Eliminar opción"
            >

                <i class="bi bi-trash"></i>

            </button>

        </div>

    `;


    lista.appendChild(
        fila
    );


    const input =
        fila.querySelector(
            'input'
        );


    if (input) {

        input.focus();

    }

}


/*
 * =========================================================
 * ELIMINAR OPCIÓN DE NUEVO PARÁMETRO
 * =========================================================
 */

function eliminarOpcionParametro(boton)
{

    if (!boton) {

        return;

    }


    const fila =
        boton.closest(
            '.opcion-parametro-item'
        );


    if (!fila) {

        return;

    }


    const lista =
        fila.parentElement;


    if (!lista) {

        return;

    }


    const filas =
        lista.querySelectorAll(
            '.opcion-parametro-item'
        );


    if (
        filas.length <= 1
    ) {

        const input =
            fila.querySelector(
                'input'
            );


        if (input) {

            input.value =
                '';

            input.focus();

        }


        return;

    }


    fila.remove();

}


/*
 * =========================================================
 * CAMBIAR TIPO DE RESPUESTA DE PARÁMETRO EXISTENTE
 * =========================================================
 */

function cambiarTipoRespuestaConfiguracion(parametroId)
{

    const selector =
        document.getElementById(
            'tipoRespuestaConfig' + parametroId
        );


    const contenedorTexto =
        document.getElementById(
            'textoConfigRespuesta' + parametroId
        );


    const contenedorOpciones =
        document.getElementById(
            'opcionesConfigRespuesta' + parametroId
        );


    if (
        !selector ||
        !contenedorTexto ||
        !contenedorOpciones
    ) {

        return;

    }


    if (
        selector.value === 'opciones'
    ) {

        contenedorTexto.style.display =
            'none';

        contenedorOpciones.style.display =
            'block';

    }

    else {

        contenedorTexto.style.display =
            'block';

        contenedorOpciones.style.display =
            'none';

    }

}


/*
 * =========================================================
 * AGREGAR OPCIÓN A PARÁMETRO EXISTENTE
 * =========================================================
 */

function agregarOpcionConfiguracion(parametroId)
{

    const lista =
        document.getElementById(
            'listaOpcionesConfiguracion' + parametroId
        );


    if (!lista) {

        return;

    }


    const fila =
        document.createElement(
            'div'
        );


    fila.className =
        'row g-2 mb-2 opcion-configuracion-item';


    fila.innerHTML = `

        <div class="col">

            <input
                type="text"
                name="opciones[]"
                class="form-control"
                maxlength="100"
                autocomplete="off"
                placeholder="Ingrese una opción"
            >

        </div>

        <div class="col-auto">

            <button
                type="button"
                class="btn btn-outline-danger"
                onclick="eliminarOpcionConfiguracion(this)"
                title="Eliminar opción"
            >

                <i class="bi bi-trash"></i>

            </button>

        </div>

    `;


    lista.appendChild(
        fila
    );


    const input =
        fila.querySelector(
            'input'
        );


    if (input) {

        input.focus();

    }

}


/*
 * =========================================================
 * ELIMINAR OPCIÓN DE PARÁMETRO EXISTENTE
 * =========================================================
 */

function eliminarOpcionConfiguracion(boton)
{

    if (!boton) {

        return;

    }


    const fila =
        boton.closest(
            '.opcion-configuracion-item'
        );


    if (!fila) {

        return;

    }


    const lista =
        fila.parentElement;


    if (!lista) {

        return;

    }


    const filas =
        lista.querySelectorAll(
            '.opcion-configuracion-item'
        );


    if (
        filas.length <= 1
    ) {

        const input =
            fila.querySelector(
                'input'
            );


        if (input) {

            input.value =
                '';

            input.focus();

        }


        return;

    }


    fila.remove();

}


/*
 * =========================================================
 * ABRIR AUTOMÁTICAMENTE EL MODAL DESPUÉS DE GUARDAR
 * =========================================================
 */

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const cupsIdAbrir =
            <?= (int)($abrirParametrosCupsId ?? 0) ?>;


        if (
            cupsIdAbrir <= 0
        ) {

            return;

        }


        const modalElemento =
            document.getElementById(
                'modalParametrosCups' + cupsIdAbrir
            );


        if (!modalElemento) {

            return;

        }


        const modal =
            new bootstrap.Modal(
                modalElemento
            );


        modal.show();

    }
);

</script>


<?php

require_once __DIR__ . '/../layout/footer.php';

?>