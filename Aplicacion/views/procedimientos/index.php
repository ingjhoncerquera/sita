<?php

$titulo = 'Procedimientos';

require __DIR__ . '/../layout/header.php';


/* ============================================================
   VARIABLES
   ============================================================ */

$servicioSeleccionado =
    $servicioSeleccionado ?? null;

$servicios =
    $servicios ?? [];

$procedimientos =
    $procedimientos ?? [];

$cups =
    $cups ?? [];

$finalidades =
    $finalidades ?? [];

$areas =
    $areas ?? [];

$total =
    $total ?? 0;

$pagina =
    $pagina ?? 1;

$porPagina =
    $porPagina ?? 10;

$totalPaginas =
    $totalPaginas ?? 1;

$busqueda =
    $busqueda ?? '';

$error =
    $error ?? '';

$exito =
    $exito ?? '';

?>

<!-- ============================================================
     TOM SELECT CSS
     ============================================================ -->

<link
    href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.bootstrap5.min.css"
    rel="stylesheet"
>


<!-- ============================================================
     ENCABEZADO
     ============================================================ -->

<div
    class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4"
>

    <div>

        <h1 class="h3 mb-1">

            <i class="bi bi-clipboard2-pulse me-2"></i>

            Procedimientos

        </h1>

        <p class="text-muted mb-0">

            Administración de procedimientos asociados a los servicios.

        </p>

    </div>

</div>


<!-- ============================================================
     MENSAJES
     ============================================================ -->

<?php if (!empty($error)): ?>

    <div
        class="alert alert-danger alert-dismissible fade show"
        role="alert"
    >

        <i class="bi bi-exclamation-triangle me-2"></i>

        <?= e($error) ?>

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
            aria-label="Cerrar"
        ></button>

    </div>

<?php endif; ?>


<?php if (!empty($exito)): ?>

    <div
        class="alert alert-success alert-dismissible fade show"
        role="alert"
    >

        <i class="bi bi-check-circle me-2"></i>

        <?= e($exito) ?>

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
            aria-label="Cerrar"
        ></button>

    </div>

<?php endif; ?>


<!-- ============================================================
     SELECCIÓN DEL SERVICIO
     ============================================================ -->

<div class="card shadow-sm border-0 mb-4">

    <div class="card-body">

        <div class="row g-3 align-items-end">

            <div class="col-12 col-lg-8">

                <label
                    for="servicioId"
                    class="form-label fw-semibold"
                >

                    Servicio

                    <span class="text-danger">*</span>

                </label>


                <select
                    class="form-select"
                    id="servicioId"
                >

                    <option value="">
                        Seleccione un servicio
                    </option>


                    <?php foreach ($servicios as $servicio): ?>

                        <option
                            value="<?= (int)$servicio['id_servicio'] ?>"
                            <?= (
                                $servicioSeleccionado &&
                                (int)$servicioSeleccionado['id_servicio'] ===
                                (int)$servicio['id_servicio']
                            )
                                ? 'selected'
                                : ''
                            ?>
                        >

                            <?= e($servicio['nombre']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <?php if ($servicioSeleccionado): ?>

                <div class="col-12 col-lg-4 text-lg-end">

                    <button
                        type="button"
                        class="btn btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#modalRegistrarProcedimiento"
                    >

                        <i class="bi bi-plus-lg me-1"></i>

                        Registrar Examen

                    </button>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>


<?php if ($servicioSeleccionado): ?>


    <!-- ========================================================
         INFORMACIÓN DEL SERVICIO
         ======================================================== -->

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-body">

            <div
                class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3"
            >

                <div>

                    <div class="text-muted small mb-1">
                        Servicio seleccionado
                    </div>

                    <h5 class="mb-1 fw-bold">

                        <?= e(
                            $servicioSeleccionado['nombre']
                        ) ?>

                    </h5>

                    <?php if (
                        !empty(
                            $servicioSeleccionado[
                                'grupo_servicio'
                            ]
                        )
                    ): ?>

                        <span class="badge bg-light text-dark border">

                            <?= e(
                                $servicioSeleccionado[
                                    'grupo_servicio'
                                ]
                            ) ?>

                        </span>

                    <?php endif; ?>

                </div>


                <div class="text-md-end">

                    <div class="text-muted small">
                        Procedimientos registrados
                    </div>

                    <div class="fs-4 fw-bold text-primary">
                        <?= (int)$total ?>
                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- ========================================================
         LISTADO
         ======================================================== -->

    <div class="card shadow-sm border-0">

        <div class="card-body">


            <!-- ====================================================
                 BUSCADOR Y PAGINACIÓN
                 ==================================================== -->

            <form
                method="GET"
                action="<?= url('index.php') ?>"
                class="row g-2 align-items-end mb-4"
            >

                <input
                    type="hidden"
                    name="controller"
                    value="Procedimiento"
                >

                <input
                    type="hidden"
                    name="action"
                    value="index"
                >

                <input
                    type="hidden"
                    name="servicioId"
                    value="<?= (int)$servicioSeleccionado['id_servicio'] ?>"
                >


                <div class="col-12 col-lg-8">

                    <label
                        for="buscar"
                        class="form-label"
                    >

                        Buscar

                    </label>


                    <div class="input-group">

                        <input
                            type="text"
                            class="form-control"
                            id="buscar"
                            name="buscar"
                            value="<?= e($busqueda) ?>"
                            placeholder="CUPS, finalidad, técnica o área..."
                        >


                        <button
                            type="submit"
                            class="btn btn-primary"
                            title="Buscar"
                        >

                            <i class="bi bi-search"></i>

                        </button>

                    </div>

                </div>


                <div class="col-12 col-md-6 col-lg-4">

                    <label
                        for="por_pagina"
                        class="form-label"
                    >

                        Mostrar

                    </label>


                    <select
                        class="form-select"
                        id="por_pagina"
                        onchange="cambiarPorPagina(this.value)"
                    >

                        <?php foreach (
                            [10, 20, 50, 100]
                            as $cantidad
                        ): ?>

                            <option
                                value="<?= $cantidad ?>"
                                <?= (
                                    (int)$porPagina ===
                                    $cantidad
                                )
                                    ? 'selected'
                                    : ''
                                ?>
                            >

                                <?= $cantidad ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

            </form>


            <!-- ====================================================
                 INFORMACIÓN DE REGISTROS
                 ==================================================== -->

            <?php

            $inicioRegistro =
                $total > 0
                    ? (
                        (
                            $pagina - 1
                        ) *
                        $porPagina
                    ) + 1
                    : 0;


            $finRegistro =
                $total > 0
                    ? min(
                        $pagina * $porPagina,
                        $total
                    )
                    : 0;

            ?>


            <div
                class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3"
            >

                <div class="text-muted">

                    Mostrando

                    <strong>
                        <?= $inicioRegistro ?>
                    </strong>

                    a

                    <strong>
                        <?= $finRegistro ?>
                    </strong>

                    de

                    <strong>
                        <?= $total ?>
                    </strong>

                    procedimientos

                </div>

            </div>


            <!-- ====================================================
                 TABLA
                 ==================================================== -->

            <?php if (!empty($procedimientos)): ?>

                <div class="table-responsive">

                    <table
                        class="table table-hover align-middle mb-0"
                    >

                        <thead class="table-light">

                            <tr>

                                <th>
                                    CUPS
                                </th>

                                <th>
                                    Finalidad
                                </th>

                                <th>
                                    Técnica
                                </th>

                                <th>
                                    Área
                                </th>

                                <th class="text-center">
                                    Resultado
                                </th>

                                <th class="text-end">
                                    Precio
                                </th>

                                <th class="text-center">
                                    Estado
                                </th>

                                <th class="text-center">
                                    Acciones
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            <?php foreach (
                                $procedimientos
                                as $procedimiento
                            ): ?>

                                <tr>

                                    <!-- CUPS -->

                                    <td>

                                        <div class="fw-semibold">

                                            <?= e(
                                                $procedimiento[
                                                    'cups_codigo'
                                                ]
                                                ??
                                                $procedimiento[
                                                    'codigo'
                                                ]
                                                ??
                                                ''
                                            ) ?>

                                        </div>

                                        <small class="text-muted">

                                            <?= e(
                                                $procedimiento[
                                                    'cups_nombre'
                                                ]
                                                ??
                                                $procedimiento[
                                                    'nombre'
                                                ]
                                                ??
                                                ''
                                            ) ?>

                                        </small>

                                    </td>


                                    <!-- FINALIDAD -->

                                    <td>

                                        <?= e(
                                            $procedimiento[
                                                'finalidad_nombre'
                                            ]
                                            ??
                                            $procedimiento[
                                                'finalidad'
                                            ]
                                            ??
                                            ''
                                        ) ?>

                                    </td>


                                    <!-- TÉCNICA -->

                                    <td>

                                        <?= !empty(
                                            $procedimiento[
                                                'tecnica'
                                            ]
                                        )
                                            ? e(
                                                $procedimiento[
                                                    'tecnica'
                                                ]
                                            )
                                            : '<span class="text-muted">No registrada</span>'
                                        ?>

                                    </td>


                                    <!-- ÁREA -->

                                    <td>

                                        <?= e(
                                            $procedimiento[
                                                'area_nombre'
                                            ]
                                            ??
                                            $procedimiento[
                                                'area'
                                            ]
                                            ??
                                            ''
                                        ) ?>

                                    </td>


                                    <!-- RESULTADO -->

                                    <td class="text-center">

                                        <?php if (
                                            (
                                                $procedimiento[
                                                    'resultado_laboratorio'
                                                ]
                                                ??
                                                ''
                                            )
                                            ===
                                            'Automatico'
                                        ): ?>

                                            <span
                                                class="badge bg-info text-dark"
                                            >

                                                Automático

                                            </span>

                                        <?php else: ?>

                                            <span class="badge bg-secondary">

                                                Manual

                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- PRECIO -->

                                    <td class="text-end">

                                        $

                                        <?= number_format(
                                            (float)(
                                                $procedimiento[
                                                    'precio'
                                                ]
                                                ??
                                                0
                                            ),
                                            2,
                                            ',',
                                            '.'
                                        ) ?>

                                    </td>


                                    <!-- ESTADO -->

                                    <td class="text-center">

                                        <?php if (
                                            (
                                                $procedimiento[
                                                    'estado'
                                                ]
                                                ??
                                                ''
                                            )
                                            ===
                                            'Activo'
                                        ): ?>

                                            <span class="badge bg-success">

                                                Activo

                                            </span>

                                        <?php else: ?>

                                            <span class="badge bg-secondary">

                                                Inactivo

                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- ACCIONES -->

                                    <td class="text-center">

                                        <div class="btn-group">

                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-primary"
                                                title="Editar procedimiento"
                                                onclick='editarProcedimiento(
                                                    <?= json_encode(
                                                        $procedimiento,
                                                        JSON_HEX_TAG |
                                                        JSON_HEX_APOS |
                                                        JSON_HEX_AMP |
                                                        JSON_HEX_QUOT
                                                    ) ?>
                                                )'
                                            >

                                                <i class="bi bi-pencil"></i>

                                            </button>


                                            <?php if (
                                                (
                                                    $procedimiento[
                                                        'estado'
                                                    ]
                                                    ??
                                                    ''
                                                )
                                                ===
                                                'Activo'
                                            ): ?>

                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Desactivar procedimiento"
                                                    onclick="cambiarEstadoProcedimiento(
                                                        <?= (int)$procedimiento[
                                                            'id_procedimiento'
                                                        ] ?>,
                                                        'Inactivo'
                                                    )"
                                                >

                                                    <i class="bi bi-toggle-off"></i>

                                                </button>

                                            <?php else: ?>

                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-outline-success"
                                                    title="Activar procedimiento"
                                                    onclick="cambiarEstadoProcedimiento(
                                                        <?= (int)$procedimiento[
                                                            'id_procedimiento'
                                                        ] ?>,
                                                        'Activo'
                                                    )"
                                                >

                                                    <i class="bi bi-toggle-on"></i>

                                                </button>

                                            <?php endif; ?>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>


            <?php else: ?>

                <div class="text-center py-5">

                    <i class="bi bi-clipboard-x display-5 text-muted"></i>

                    <h5 class="mt-3">
                        No se encontraron procedimientos
                    </h5>

                    <p class="text-muted mb-0">

                        <?php if ($busqueda !== ''): ?>

                            No hay resultados para

                            <strong>
                                <?= e($busqueda) ?>
                            </strong>.

                        <?php else: ?>

                            No existen procedimientos registrados
                            para este servicio.

                        <?php endif; ?>

                    </p>

                </div>

            <?php endif; ?>


            <!-- ====================================================
                 PAGINACIÓN
                 ==================================================== -->

            <?php if ($totalPaginas > 1): ?>

                <nav
                    class="mt-4"
                    aria-label="Paginación"
                >

                    <ul class="pagination justify-content-center flex-wrap">

                        <?php if ($pagina > 1): ?>

                            <li class="page-item">

                                <a
                                    class="page-link"
                                    href="<?= url(
                                        'index.php?controller=Procedimiento'
                                        . '&action=index'
                                        . '&servicioId='
                                        . (int)$servicioSeleccionado['id_servicio']
                                        . '&pagina='
                                        . ($pagina - 1)
                                        . '&por_pagina='
                                        . $porPagina
                                        . '&buscar='
                                        . urlencode($busqueda)
                                    ) ?>"
                                >

                                    <i class="bi bi-chevron-left"></i>

                                </a>

                            </li>

                        <?php endif; ?>


                        <?php

                        $inicioPagina =
                            max(
                                1,
                                $pagina - 2
                            );

                        $finPagina =
                            min(
                                $totalPaginas,
                                $pagina + 2
                            );

                        ?>


                        <?php for (
                            $i = $inicioPagina;
                            $i <= $finPagina;
                            $i++
                        ): ?>

                            <li
                                class="page-item <?= (
                                    $i === (int)$pagina
                                )
                                    ? 'active'
                                    : ''
                                ?>"
                            >

                                <a
                                    class="page-link"
                                    href="<?= url(
                                        'index.php?controller=Procedimiento'
                                        . '&action=index'
                                        . '&servicioId='
                                        . (int)$servicioSeleccionado['id_servicio']
                                        . '&pagina='
                                        . $i
                                        . '&por_pagina='
                                        . $porPagina
                                        . '&buscar='
                                        . urlencode($busqueda)
                                    ) ?>"
                                >

                                    <?= $i ?>

                                </a>

                            </li>

                        <?php endfor; ?>


                        <?php if (
                            $pagina <
                            $totalPaginas
                        ): ?>

                            <li class="page-item">

                                <a
                                    class="page-link"
                                    href="<?= url(
                                        'index.php?controller=Procedimiento'
                                        . '&action=index'
                                        . '&servicioId='
                                        . (int)$servicioSeleccionado['id_servicio']
                                        . '&pagina='
                                        . ($pagina + 1)
                                        . '&por_pagina='
                                        . $porPagina
                                        . '&buscar='
                                        . urlencode($busqueda)
                                    ) ?>"
                                >

                                    <i class="bi bi-chevron-right"></i>

                                </a>

                            </li>

                        <?php endif; ?>

                    </ul>

                </nav>

            <?php endif; ?>

        </div>

    </div>


<?php endif; ?>


<!-- ============================================================
     MODAL REGISTRAR PROCEDIMIENTO
     ============================================================ -->

<div
    class="modal fade paciente-modal"
    id="modalRegistrarProcedimiento"
    tabindex="-1"
    aria-hidden="true"
>

    <div
        class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable"
    >

        <div class="modal-content">

            <form
                method="POST"
                action="<?= url(
                    'index.php?controller=Procedimiento&action=guardar'
                ) ?>"
            >

                <!-- CABECERA -->

                <div class="modal-header">

                    <div class="d-flex align-items-center gap-3">

                        <div
                            class="paciente-avatar"
                            id="modalRegistrarProcedimientoIcono"
                        >

                            <i class="bi bi-clipboard2-plus"></i>

                        </div>

                        <div class="paciente-nombre-modal">

                            <h5
                                class="modal-title fw-bold mb-1"
                                id="modalRegistrarProcedimientoTitulo"
                            >

                                Registrar Examen

                            </h5>

                            <div
                                class="small opacity-75"
                                id="modalRegistrarProcedimientoSubtitulo"
                            >

                                Registre la información del procedimiento

                            </div>

                        </div>

                    </div>


                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar"
                    ></button>

                </div>


                <!-- CUERPO -->

                <div class="modal-body">

                    <input
                        type="hidden"
                        name="servicioId"
                        value="<?= (int)$servicioSeleccionado['id_servicio'] ?>"
                    >


                    <div class="row g-4">


                        <!-- =================================================
                             INFORMACIÓN DEL PROCEDIMIENTO
                             ================================================= -->

                        <div class="col-12">

                            <div class="form-seccion">

                                <div class="form-seccion-titulo">

                                    <i class="bi bi-clipboard2-pulse"></i>

                                    <span>
                                        Información del procedimiento
                                    </span>

                                </div>


                                <div class="row g-3">


                                    <!-- CUPS -->

                                    <div class="col-12">

                                        <label
                                            for="cupsId"
                                            class="form-label"
                                        >

                                            CUPS

                                            <span class="text-danger">
                                                *
                                            </span>

                                        </label>


                                        <select
                                            name="cupsId"
                                            id="cupsId"
                                            class="form-select"
                                            required
                                        >

                                            <option value="">
                                                Seleccione un CUPS
                                            </option>


                                            <?php foreach (
                                                $cups
                                                as $item
                                            ): ?>

                                                <option
                                                    value="<?= (int)$item['id_cups'] ?>"
                                                ><?= e($item['codigo']) ?> - <?= e($item['nombre']) ?></option>

                                            <?php endforeach; ?>

                                        </select>

                                    </div>


                                    <!-- FINALIDAD -->

                                    <div class="col-md-6">

                                        <label
                                            for="finalidadId"
                                            class="form-label"
                                        >

                                            Finalidad

                                            <span class="text-danger">
                                                *
                                            </span>

                                        </label>


                                        <select
                                            name="finalidadId"
                                            id="finalidadId"
                                            class="form-select"
                                            required
                                        >

                                            <option value="">
                                                Seleccione una finalidad
                                            </option>


                                            <?php foreach (
                                                $finalidades
                                                as $finalidad
                                            ): ?>

                                                <option
                                                    value="<?= (int)$finalidad['id_finalidad'] ?>"
                                                >

                                                    <?= e(
                                                        $finalidad['codigo']
                                                    ) ?>

                                                    -

                                                    <?= e(
                                                        $finalidad['nombre']
                                                    ) ?>

                                                </option>

                                            <?php endforeach; ?>

                                        </select>

                                    </div>


                                    <!-- ÁREA -->

                                    <div class="col-md-6">

                                        <label
                                            for="areaId"
                                            class="form-label"
                                        >

                                            Área

                                        </label>


                                        <select
                                            name="areaId"
                                            id="areaId"
                                            class="form-select"
                                        >

                                            <option value="">
                                                Seleccione un área
                                            </option>


                                            <?php foreach (
                                                $areas
                                                as $area
                                            ): ?>

                                                <option
                                                    value="<?= (int)$area['id_area'] ?>"
                                                >

                                                    <?= e(
                                                        $area['nombre']
                                                    ) ?>

                                                </option>

                                            <?php endforeach; ?>

                                        </select>

                                    </div>


                                    <!-- TÉCNICA -->

                                    <div class="col-md-6">

                                        <label
                                            for="tecnica"
                                            class="form-label"
                                        >

                                            Técnica

                                        </label>


                                        <input
                                            type="text"
                                            class="form-control"
                                            id="tecnica"
                                            name="tecnica"
                                            maxlength="255"
                                            placeholder="Ingrese la técnica"
                                        >

                                    </div>


                                    <!-- RESULTADO -->

                                    <div class="col-md-6">

                                        <label
                                            for="resultado_laboratorio"
                                            class="form-label"
                                        >

                                            Resultado de laboratorio

                                            <span class="text-danger">
                                                *
                                            </span>

                                        </label>


                                        <select
                                            name="resultado_laboratorio"
                                            id="resultado_laboratorio"
                                            class="form-select"
                                            required
                                        >

                                            <option value="Automatico">
                                                Automático
                                            </option>

                                            <option value="Manual">
                                                Manual
                                            </option>

                                        </select>

                                    </div>


                                    <!-- PRECIO -->

                                    <div class="col-md-6">

                                        <label
                                            for="precio"
                                            class="form-label"
                                        >

                                            Precio

                                            <span class="text-danger">
                                                *
                                            </span>

                                        </label>


                                        <div class="input-group">

                                            <span class="input-group-text">
                                                $
                                            </span>

                                            <input
                                                type="number"
                                                class="form-control"
                                                id="precio"
                                                name="precio"
                                                min="0"
                                                step="0.01"
                                                required
                                            >

                                        </div>

                                    </div>


                                    <!-- ESTADO -->

                                    <div class="col-md-6">

                                        <label
                                            for="estado"
                                            class="form-label"
                                        >

                                            Estado

                                            <span class="text-danger">
                                                *
                                            </span>

                                        </label>


                                        <select
                                            name="estado"
                                            id="estado"
                                            class="form-select"
                                            required
                                        >

                                            <option value="Activo">
                                                Activo
                                            </option>

                                            <option value="Inactivo">
                                                Inactivo
                                            </option>

                                        </select>

                                    </div>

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

                        Cancelar

                    </button>


                    <button
                        type="submit"
                        class="btn btn-primary"
                    >

                        <i class="bi bi-check-lg me-1"></i>

                        Guardar procedimiento

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- ============================================================
     MODAL EDITAR PROCEDIMIENTO
     ============================================================ -->

<div
    class="modal fade paciente-modal"
    id="modalEditarProcedimiento"
    tabindex="-1"
    aria-hidden="true"
>

    <div
        class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable"
    >

        <div class="modal-content">

            <form
                method="POST"
                action="<?= url(
                    'index.php?controller=Procedimiento&action=actualizar'
                ) ?>"
            >

                <!-- CABECERA -->

                <div class="modal-header">

                    <div class="d-flex align-items-center gap-3">

                        <div
                            class="paciente-avatar"
                            id="modalEditarProcedimientoIcono"
                        >

                            <i class="bi bi-pencil-square"></i>

                        </div>

                        <div class="paciente-nombre-modal">

                            <h5
                                class="modal-title fw-bold mb-1"
                                id="modalEditarProcedimientoTitulo"
                            >

                                Editar Procedimiento

                            </h5>

                            <div
                                class="small opacity-75"
                                id="modalEditarProcedimientoSubtitulo"
                            >

                                Actualice la información del procedimiento

                            </div>

                        </div>

                    </div>


                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar"
                    ></button>

                </div>


                <!-- CUERPO -->

                <div class="modal-body">

                    <input
                        type="hidden"
                        name="id"
                        id="editar_id_procedimiento"
                    >


                    <input
                        type="hidden"
                        name="servicioId"
                        id="editar_servicioId"
                    >


                    <div class="row g-4">


                        <div class="col-12">

                            <div class="form-seccion">

                                <div class="form-seccion-titulo">

                                    <i class="bi bi-clipboard2-pulse"></i>

                                    <span>
                                        Información del procedimiento
                                    </span>

                                </div>


                                <div class="row g-3">


                                    <!-- CUPS -->

                                    <div class="col-12">

                                        <label
                                            for="editar_cupsId"
                                            class="form-label"
                                        >

                                            CUPS

                                            <span class="text-danger">
                                                *
                                            </span>

                                        </label>


                                        <select
                                            name="cupsId"
                                            id="editar_cupsId"
                                            class="form-select"
                                            required
                                        >

                                            <option value="">
                                                Seleccione un CUPS
                                            </option>


                                            <?php foreach (
                                                $cups
                                                as $item
                                            ): ?>

                                                <option
                                                    value="<?= (int)$item['id_cups'] ?>"
                                                ><?= e($item['codigo']) ?> - <?= e($item['nombre']) ?></option>

                                            <?php endforeach; ?>

                                        </select>

                                    </div>


                                    <!-- FINALIDAD -->

                                    <div class="col-md-6">

                                        <label
                                            for="editar_finalidadId"
                                            class="form-label"
                                        >

                                            Finalidad

                                            <span class="text-danger">
                                                *
                                            </span>

                                        </label>


                                        <select
                                            name="finalidadId"
                                            id="editar_finalidadId"
                                            class="form-select"
                                            required
                                        >

                                            <option value="">
                                                Seleccione una finalidad
                                            </option>


                                            <?php foreach (
                                                $finalidades
                                                as $finalidad
                                            ): ?>

                                                <option
                                                    value="<?= (int)$finalidad['id_finalidad'] ?>"
                                                >

                                                    <?= e(
                                                        $finalidad['codigo']
                                                    ) ?>

                                                    -

                                                    <?= e(
                                                        $finalidad['nombre']
                                                    ) ?>

                                                </option>

                                            <?php endforeach; ?>

                                        </select>

                                    </div>


                                    <!-- ÁREA -->

                                    <div class="col-md-6">

                                        <label
                                            for="editar_areaId"
                                            class="form-label"
                                        >

                                            Área

                                        </label>


                                        <select
                                            name="areaId"
                                            id="editar_areaId"
                                            class="form-select"
                                        >

                                            <option value="">
                                                Seleccione un área
                                            </option>


                                            <?php foreach (
                                                $areas
                                                as $area
                                            ): ?>

                                                <option
                                                    value="<?= (int)$area['id_area'] ?>"
                                                >

                                                    <?= e(
                                                        $area['nombre']
                                                    ) ?>

                                                </option>

                                            <?php endforeach; ?>

                                        </select>

                                    </div>


                                    <!-- TÉCNICA -->

                                    <div class="col-md-6">

                                        <label
                                            for="editar_tecnica"
                                            class="form-label"
                                        >

                                            Técnica

                                        </label>


                                        <input
                                            type="text"
                                            class="form-control"
                                            id="editar_tecnica"
                                            name="tecnica"
                                            maxlength="255"
                                        >

                                    </div>


                                    <!-- RESULTADO -->

                                    <div class="col-md-6">

                                        <label
                                            for="editar_resultado_laboratorio"
                                            class="form-label"
                                        >

                                            Resultado de laboratorio

                                            <span class="text-danger">
                                                *
                                            </span>

                                        </label>


                                        <select
                                            name="resultado_laboratorio"
                                            id="editar_resultado_laboratorio"
                                            class="form-select"
                                            required
                                        >

                                            <option value="Automatico">
                                                Automático
                                            </option>

                                            <option value="Manual">
                                                Manual
                                            </option>

                                        </select>

                                    </div>


                                    <!-- PRECIO -->

                                    <div class="col-md-6">

                                        <label
                                            for="editar_precio"
                                            class="form-label"
                                        >

                                            Precio

                                            <span class="text-danger">
                                                *
                                            </span>

                                        </label>


                                        <div class="input-group">

                                            <span class="input-group-text">
                                                $
                                            </span>

                                            <input
                                                type="number"
                                                class="form-control"
                                                id="editar_precio"
                                                name="precio"
                                                min="0"
                                                step="0.01"
                                                required
                                            >

                                        </div>

                                    </div>


                                    <!-- ESTADO -->

                                    <div class="col-md-6">

                                        <label
                                            for="editar_estado"
                                            class="form-label"
                                        >

                                            Estado

                                            <span class="text-danger">
                                                *
                                            </span>

                                        </label>


                                        <select
                                            name="estado"
                                            id="editar_estado"
                                            class="form-select"
                                            required
                                        >

                                            <option value="Activo">
                                                Activo
                                            </option>

                                            <option value="Inactivo">
                                                Inactivo
                                            </option>

                                        </select>

                                    </div>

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

                        Cancelar

                    </button>


                    <button
                        type="submit"
                        class="btn btn-primary"
                    >

                        <i class="bi bi-check-lg me-1"></i>

                        Guardar cambios

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- ============================================================
     ESTILOS
     ============================================================ -->

<style>

.paciente-modal .modal-content {

    border: 0;

    border-radius: 18px;

    overflow: hidden;

}


/* ============================================================
   ESTRUCTURA DEL FORMULARIO DENTRO DEL MODAL
   ============================================================ */

.paciente-modal .modal-content > form {

    display: flex;

    flex-direction: column;

    height: 100%;

    min-height: 0;

}


.paciente-modal .modal-header {

    background:
        linear-gradient(
            135deg,
            #0d6efd 0%,
            #0b5ed7 100%
        );

    color: #ffffff;

    border: 0;

    padding:
        1.25rem
        1.5rem;

    flex-shrink: 0;

}


.paciente-modal .modal-header .btn-close {

    filter:
        brightness(0)
        invert(1);

    opacity: .9;

}


.paciente-modal .modal-body {

    flex: 1 1 auto;

    min-height: 0;

    overflow-y: auto;

    background: #f8f9fa;

    padding: 1.5rem;

}


.paciente-seccion,
.form-seccion {

    height: 100%;

    background: #ffffff;

    border:
        1px solid
        #e9ecef;

    border-radius: 14px;

    padding: 1.25rem;

}


.paciente-seccion-titulo,
.form-seccion-titulo {

    display: flex;

    align-items: center;

    gap: .55rem;

    font-weight: 700;

    color: #212529;

    border-bottom:
        1px solid
        #e9ecef;

    padding-bottom: .75rem;

    margin-bottom: 1rem;

}


.paciente-seccion-titulo i,
.form-seccion-titulo i {

    color: #0d6efd;

    font-size: 1.1rem;

}


.paciente-dato {

    margin-bottom: 1rem;

}


.paciente-dato:last-child {

    margin-bottom: 0;

}


.paciente-dato-label {

    display: block;

    font-size: .76rem;

    font-weight: 600;

    color: #6c757d;

    text-transform: uppercase;

    letter-spacing: .03em;

    margin-bottom: .2rem;

}


.paciente-dato-valor {

    font-size: .94rem;

    color: #212529;

    font-weight: 500;

    word-break: break-word;

}


.paciente-avatar {

    width: 48px;

    height: 48px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    border-radius: 50%;

    background:
        rgba(255,255,255,.18);

    font-size: 1.4rem;

    flex-shrink: 0;

}


.paciente-modal .modal-footer {

    flex-shrink: 0;

    background: #ffffff;

    border-top:
        1px solid
        #e9ecef;

    padding:
        1rem
        1.5rem;

}


.paciente-modal .form-label {

    font-size: .84rem;

    margin-bottom: .4rem;

}


.paciente-modal .form-control,
.paciente-modal .form-select {

    border-radius: 8px;

}


.paciente-modal .form-control:focus,
.paciente-modal .form-select:focus {

    border-color: #86b7fe;

    box-shadow:
        0 0 0 .2rem
        rgba(13,110,253,.12);

}


.paciente-modal .form-control:disabled,
.paciente-modal .form-select:disabled {

    background-color: #e9ecef;

    cursor: not-allowed;

}


.paciente-nombre-modal {

    max-width: 600px;

}


/* ============================================================
   TOM SELECT
   ============================================================ */

.paciente-modal .ts-wrapper {

    width: 100%;

}


.paciente-modal .ts-control {

    min-height: 38px;

    border-radius: 8px;

    border:
        1px solid
        #dee2e6;

    padding:
        .375rem
        .75rem;

    box-shadow: none;

    background-color: #ffffff;

    cursor: text;

}


.paciente-modal .ts-control:hover {

    border-color: #b6b6b6;

}


.paciente-modal .ts-control.focus,
.paciente-modal .ts-wrapper.focus .ts-control {

    border-color: #86b7fe;

    box-shadow:
        0 0 0 .2rem
        rgba(13,110,253,.12);

}


.paciente-modal .ts-dropdown {

    z-index: 2000;

    border-radius: 8px;

    overflow: hidden;

    background: #ffffff;

}


.paciente-modal .ts-dropdown .option {

    padding:
        .55rem
        .75rem;

    cursor: pointer;

}


.paciente-modal .ts-dropdown .active {

    background-color: #e9f2ff;

    color: #212529;

}


.paciente-modal .ts-dropdown .no-results {

    padding:
        .75rem;

    color: #6c757d;

}


.paciente-modal .ts-control input {

    font-size: .95rem;

    min-width: 100px;

}


@media (max-width: 991.98px) {

    .paciente-seccion,
    .form-seccion {

        margin-bottom: 1rem;

    }

}

</style>


<!-- ============================================================
     TOM SELECT JS
     ============================================================ -->

<script
    src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"
></script>


<!-- ============================================================
     JAVASCRIPT
     ============================================================ -->

<script>

let cupsRegistrarSelect = null;

let cupsEditarSelect = null;


/* ============================================================
   NORMALIZAR TEXTO PARA BÚSQUEDA
   ============================================================ */

function normalizarTexto(
    texto
)
{

    return String(
        texto ?? ''
    )
    .toLowerCase()
    .normalize('NFD')
    .replace(
        /[\u0300-\u036f]/g,
        ''
    )
    .trim();

}


/* ============================================================
   FUNCIÓN DE BÚSQUEDA PERSONALIZADA
   ============================================================ */

function crearBuscadorCups()
{

    return function (
        query
    )
    {

        const consulta =
            normalizarTexto(
                query
            );


        return function (
            item
        )
        {

            if (!consulta) {

                return 1;

            }


            const texto =
                normalizarTexto(
                    item.text
                );


            /*
             * La búsqueda se realiza sobre TODO el texto
             * mostrado en la opción:
             *
             * CÓDIGO CUPS - NOMBRE
             *
             * Por ejemplo:
             *
             * 890201 - HEMOGRAMA
             *
             * Así se puede buscar:
             *
             * 890201
             * hemograma
             * HEMOGRAMA
             * hemo
             * 890
             * etc.
             */

            if (
                texto.indexOf(
                    consulta
                ) !== -1
            ) {

                /*
                 * Coincidencia exacta:
                 * mayor prioridad.
                 */

                if (
                    texto ===
                    consulta
                ) {

                    return 2;

                }


                /*
                 * Coincidencia al inicio:
                 * segunda prioridad.
                 */

                if (
                    texto.indexOf(
                        consulta
                    ) === 0
                ) {

                    return 1.5;

                }


                /*
                 * Coincidencia parcial.
                 */

                return 1;

            }


            return 0;

        };

    };

}


/* ============================================================
   CONFIGURACIÓN COMÚN TOM SELECT
   ============================================================ */

function obtenerConfiguracionCups()
{

    return {

        placeholder:
            'Buscar CUPS o nombre del procedimiento...',

        allowEmptyOption:
            true,

        create:
            false,

        maxOptions:
            null,

        searchField:
            [
                'text'
            ],

        score:
            crearBuscadorCups(),

        sortField:
            [
                {
                    field: '$score',
                    direction: 'desc'
                },
                {
                    field: 'text',
                    direction: 'asc'
                }
            ]

    };

}


/* ============================================================
   INICIALIZAR CUPS REGISTRAR
   ============================================================ */

function inicializarCupsRegistrar()
{

    const cupsRegistrar =
        document.getElementById(
            'cupsId'
        );


    if (!cupsRegistrar) {

        return;

    }


    if (
        typeof TomSelect ===
        'undefined'
    ) {

        console.error(
            'Tom Select no está cargado.'
        );

        return;

    }


    if (
        cupsRegistrar.tomselect
    ) {

        cupsRegistrarSelect =
            cupsRegistrar.tomselect;

        return;

    }


    cupsRegistrarSelect =
        new TomSelect(
            cupsRegistrar,
            obtenerConfiguracionCups()
        );

}


/* ============================================================
   INICIALIZAR CUPS EDITAR
   ============================================================ */

function inicializarCupsEditar()
{

    const cupsEditar =
        document.getElementById(
            'editar_cupsId'
        );


    if (!cupsEditar) {

        return;

    }


    if (
        typeof TomSelect ===
        'undefined'
    ) {

        console.error(
            'Tom Select no está cargado.'
        );

        return;

    }


    if (
        cupsEditar.tomselect
    ) {

        cupsEditarSelect =
            cupsEditar.tomselect;

        return;

    }


    cupsEditarSelect =
        new TomSelect(
            cupsEditar,
            obtenerConfiguracionCups()
        );

}


/* ============================================================
   INICIALIZAR SELECTS
   ============================================================ */

document.addEventListener(
    'DOMContentLoaded',
    function ()
    {

        inicializarCupsRegistrar();

        inicializarCupsEditar();


        /* ====================================================
           CAMBIO DE SERVICIO
           ==================================================== */

        const servicio =
            document.getElementById(
                'servicioId'
            );


        if (servicio) {

            servicio.addEventListener(
                'change',
                function ()
                {

                    const servicioId =
                        this.value;


                    if (!servicioId) {

                        window.location.href =
                            'index.php?controller=Procedimiento&action=index';

                        return;

                    }


                    window.location.href =
                        'index.php?controller=Procedimiento&action=index'
                        +
                        '&servicioId='
                        +
                        encodeURIComponent(
                            servicioId
                        );

                }
            );

        }

    }
);


/* ============================================================
   MODAL REGISTRAR
   ============================================================ */

document.addEventListener(
    'DOMContentLoaded',
    function ()
    {

        const modalRegistrar =
            document.getElementById(
                'modalRegistrarProcedimiento'
            );


        if (!modalRegistrar) {

            return;

        }


        modalRegistrar.addEventListener(
            'shown.bs.modal',
            function ()
            {

                inicializarCupsRegistrar();

            }
        );

    }
);


/* ============================================================
   MODAL EDITAR
   ============================================================ */

document.addEventListener(
    'DOMContentLoaded',
    function ()
    {

        const modalEditar =
            document.getElementById(
                'modalEditarProcedimiento'
            );


        if (!modalEditar) {

            return;

        }


        modalEditar.addEventListener(
            'shown.bs.modal',
            function ()
            {

                inicializarCupsEditar();

            }
        );

    }
);


/* ============================================================
   EDITAR PROCEDIMIENTO
   ============================================================ */

function editarProcedimiento(
    procedimiento
)
{

    document.getElementById(
        'editar_id_procedimiento'
    ).value =
        procedimiento.id_procedimiento;


    document.getElementById(
        'editar_servicioId'
    ).value =
        procedimiento.servicioId;


    /* ========================================================
       CUPS
       ======================================================== */

    inicializarCupsEditar();


    if (
        cupsEditarSelect
    ) {

        cupsEditarSelect.clear();


        cupsEditarSelect.setValue(
            String(
                procedimiento.cupsId
            ),
            true
        );

    }
    else {

        const cupsEditar =
            document.getElementById(
                'editar_cupsId'
            );


        if (cupsEditar) {

            cupsEditar.value =
                procedimiento.cupsId;

        }

    }


    /* ========================================================
       FINALIDAD
       ======================================================== */

    document.getElementById(
        'editar_finalidadId'
    ).value =
        procedimiento.finalidadId;


    /* ========================================================
       TÉCNICA
       ======================================================== */

    document.getElementById(
        'editar_tecnica'
    ).value =
        procedimiento.tecnica ||
        '';


    /* ========================================================
       ÁREA
       ======================================================== */

    document.getElementById(
        'editar_areaId'
    ).value =
        procedimiento.areaId ||
        '';


    /* ========================================================
       RESULTADO
       ======================================================== */

    document.getElementById(
        'editar_resultado_laboratorio'
    ).value =
        procedimiento.resultado_laboratorio;


    /* ========================================================
       PRECIO
       ======================================================== */

    document.getElementById(
        'editar_precio'
    ).value =
        procedimiento.precio;


    /* ========================================================
       ESTADO
       ======================================================== */

    document.getElementById(
        'editar_estado'
    ).value =
        procedimiento.estado;


    /* ========================================================
       SUBTÍTULO
       ======================================================== */

    const subtitulo =
        document.getElementById(
            'modalEditarProcedimientoSubtitulo'
        );


    if (subtitulo) {

        subtitulo.textContent =
            'Actualice la información del procedimiento';

    }


    /* ========================================================
       MOSTRAR MODAL
       ======================================================== */

    const modalElement =
        document.getElementById(
            'modalEditarProcedimiento'
        );


    const modal =
        bootstrap.Modal.getOrCreateInstance(
            modalElement
        );


    modal.show();

}


/* ============================================================
   CAMBIAR ESTADO
   ============================================================ */

function cambiarEstadoProcedimiento(
    id,
    estado
)
{

    const mensaje =
        estado === 'Activo'
            ? '¿Desea activar este procedimiento?'
            : '¿Desea desactivar este procedimiento?';


    if (
        !confirm(
            mensaje
        )
    ) {

        return;

    }


    const urlDestino =
        'index.php?controller=Procedimiento'
        +
        '&action=cambiarEstado'
        +
        '&id='
        +
        encodeURIComponent(
            id
        )
        +
        '&estado='
        +
        encodeURIComponent(
            estado
        )
        +
        '&servicioId='
        +
        encodeURIComponent(
            '<?= (int)($servicioSeleccionado['id_servicio'] ?? 0) ?>'
        );


    window.location.href =
        urlDestino;

}


/* ============================================================
   CAMBIAR REGISTROS POR PÁGINA
   ============================================================ */

function cambiarPorPagina(
    valor
)
{

    const buscar =
        document.getElementById(
            'buscar'
        )?.value ||
        '';


    const servicioId =
        '<?= (int)($servicioSeleccionado['id_servicio'] ?? 0) ?>';


    const urlDestino =
        'index.php?controller=Procedimiento'
        +
        '&action=index'
        +
        '&servicioId='
        +
        encodeURIComponent(
            servicioId
        )
        +
        '&por_pagina='
        +
        encodeURIComponent(
            valor
        )
        +
        '&buscar='
        +
        encodeURIComponent(
            buscar
        );


    window.location.href =
        urlDestino;

}

</script>


<?php require __DIR__ . '/../layout/footer.php'; ?>