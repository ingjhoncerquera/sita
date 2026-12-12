<?php

$titulo = 'Acuerdos';

require __DIR__ . '/../layout/header.php';

$buscar = $buscar ?? '';
$porPagina = $porPagina ?? 10;
$pagina = $pagina ?? 1;
$total = $total ?? 0;
$totalPaginas = $totalPaginas ?? 1;

$acuerdos = $acuerdos ?? [];
$contratos = $contratos ?? [];
$procedimientos = $procedimientos ?? [];
$vigencias = $vigencias ?? [];
$vigencia = $vigencia ?? date('Y');

?>

<!-- ============================================================
     TOM SELECT
     ============================================================ -->

<link
    href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.bootstrap5.min.css"
    rel="stylesheet"
>


<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

    <div>

        <h1 class="h3 mb-1">

            <i class="bi bi-file-earmark-text me-2"></i>

            Acuerdos

        </h1>

        <p class="text-muted mb-0">

            Administración de acuerdos asociados a contratos y procedimientos.

        </p>

    </div>


    <div class="d-flex flex-wrap gap-2">

        <button
            type="button"
            class="btn btn-outline-primary"
            data-bs-toggle="modal"
            data-bs-target="#modalCargaMasiva"
        >

            <i class="bi bi-cloud-upload me-1"></i>

            Carga masiva

        </button>


        <button
            type="button"
            class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#modalNuevoAcuerdo"
        >

            <i class="bi bi-plus-lg me-1"></i>

            Nuevo acuerdo

        </button>

    </div>

</div>


<!-- ============================================================
     MENSAJES
     ============================================================ -->

<?php if (!empty($_SESSION['mensaje'])): ?>

    <div
        class="alert alert-success alert-dismissible fade show"
        role="alert"
    >

        <i class="bi bi-check-circle me-2"></i>

        <?= e($_SESSION['mensaje']) ?>

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
        ></button>

    </div>

    <?php unset($_SESSION['mensaje']); ?>

<?php endif; ?>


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
        ></button>

    </div>

    <?php unset($_SESSION['error']); ?>

<?php endif; ?>


<!-- ============================================================
     INFORMACIÓN DE LA VIGENCIA
     ============================================================ -->

<div class="alert alert-info border-0 shadow-sm mb-4">

    <div class="d-flex align-items-start">

        <i class="bi bi-info-circle fs-5 me-2"></i>

        <div>

            <strong>
                Vigencia <?= e($vigencia) ?>
            </strong>

            <div class="small mt-1">

                <?php if ((int)$vigencia === (int)date('Y')): ?>

                    Los acuerdos correspondientes a la vigencia actual
                    pueden ser modificados cuando sea necesario, por ejemplo,
                    para actualizar precios, descuentos, IVA o condiciones
                    comerciales.

                <?php else: ?>

                    Los acuerdos correspondientes a esta vigencia son históricos
                    y se encuentran en modo de solo consulta. No pueden ser
                    modificados ni eliminados.

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>


<!-- ============================================================
     CONTENIDO
     ============================================================ -->

<div class="card shadow-sm border-0">

    <div class="card-body">


        <!-- ====================================================
             BUSCADOR Y VIGENCIA
             ==================================================== -->

        <form
            method="GET"
            action="<?= url('index.php') ?>"
            class="row g-2 align-items-end mb-4"
        >

            <input
                type="hidden"
                name="controller"
                value="Acuerdo"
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


            <div class="col-12 col-lg-6">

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
                        value="<?= e($buscar) ?>"
                        placeholder="Empresa, NIT, contrato, CUPS o procedimiento..."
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


            <div class="col-12 col-md-6 col-lg-3">

                <label
                    for="vigencia"
                    class="form-label"
                >
                    Vigencia
                </label>


                <select
                    class="form-select"
                    id="vigencia"
                    name="vigencia"
                    onchange="cambiarVigencia(this.value)"
                >

                    <?php if (empty($vigencias)): ?>

                        <option value="<?= date('Y') ?>">
                            <?= date('Y') ?>
                        </option>

                    <?php else: ?>

                        <?php foreach ($vigencias as $itemVigencia): ?>

                            <option
                                value="<?= e($itemVigencia) ?>"
                                <?= ((string)$itemVigencia === (string)$vigencia) ? 'selected' : '' ?>
                            >
                                <?= e($itemVigencia) ?>
                            </option>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </select>

            </div>


            <div class="col-12 col-md-6 col-lg-3">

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

                    <?php foreach ([10, 20, 50, 100] as $cantidad): ?>

                        <option
                            value="<?= $cantidad ?>"
                            <?= ((int)$porPagina === $cantidad) ? 'selected' : '' ?>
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

        $inicioRegistro = $total > 0
            ? (($pagina - 1) * $porPagina) + 1
            : 0;

        $finRegistro = $total > 0
            ? min($pagina * $porPagina, $total)
            : 0;

        ?>


        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">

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

                acuerdos de la vigencia

                <strong>
                    <?= e($vigencia) ?>
                </strong>

            </div>


            <div>

                <?php if ((int)$vigencia === (int)date('Y')): ?>

                    <span class="badge bg-success">

                        <i class="bi bi-pencil me-1"></i>

                        Vigencia editable

                    </span>

                <?php else: ?>

                    <span class="badge bg-secondary">

                        <i class="bi bi-lock me-1"></i>

                        Vigencia histórica

                    </span>

                <?php endif; ?>

            </div>

        </div>


        <!-- ====================================================
             TABLA
             ==================================================== -->

        <?php if (!empty($acuerdos)): ?>

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th>
                                Empresa
                            </th>

                            <th>
                                Contrato
                            </th>

                            <th>
                                CUPS
                            </th>

                            <th>
                                Procedimiento
                            </th>

                            <th class="text-end">
                                Precio
                            </th>

                            <th class="text-end">
                                IVA
                            </th>

                            <th class="text-center">
                                Estado
                            </th>

                            <th class="text-center">
                                Vigencia
                            </th>

                            <th class="text-center">
                                Acciones
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php foreach ($acuerdos as $acuerdo): ?>

                            <?php

                            $vigenciaAcuerdo =
                                !empty($acuerdo['fecha_inicio'])
                                    ? (int)date(
                                        'Y',
                                        strtotime(
                                            $acuerdo['fecha_inicio']
                                        )
                                    )
                                    : 0;


                            $esEditable =
                                (
                                    $vigenciaAcuerdo ===
                                    (int)date('Y')
                                );

                            ?>


                            <tr>

                                <td>

                                    <div class="fw-semibold">
                                        <?= e($acuerdo['empresa']) ?>
                                    </div>

                                    <small class="text-muted">
                                        NIT: <?= e($acuerdo['nit']) ?>
                                    </small>

                                </td>


                                <td>

                                    <div class="fw-semibold">
                                        <?= e($acuerdo['contrato']) ?>
                                    </div>

                                    <small class="text-muted">

                                        <?= e(
                                            date(
                                                'd/m/Y',
                                                strtotime(
                                                    $acuerdo['fecha_inicio']
                                                )
                                            )
                                        ) ?>

                                        -

                                        <?= e(
                                            date(
                                                'd/m/Y',
                                                strtotime(
                                                    $acuerdo['fecha_fin']
                                                )
                                            )
                                        ) ?>

                                    </small>

                                </td>


                                <td>

                                    <span class="badge bg-secondary">

                                        <?= e(
                                            $acuerdo['cups_codigo']
                                        ) ?>

                                    </span>

                                </td>


                                <td>

                                    <?= e(
                                        $acuerdo['cups_nombre']
                                    ) ?>

                                </td>


                                <td class="text-end">

                                    $<?= number_format(
                                        (float)$acuerdo['precio'],
                                        2,
                                        ',',
                                        '.'
                                    ) ?>

                                </td>


                                <td class="text-end">

                                    $<?= number_format(
                                        (float)$acuerdo['iva'],
                                        2,
                                        ',',
                                        '.'
                                    ) ?>

                                </td>


                                <td class="text-center">

                                    <?php if ($acuerdo['estado'] === 'Activo'): ?>

                                        <span class="badge bg-success">
                                            Activo
                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-secondary">
                                            Inactivo
                                        </span>

                                    <?php endif; ?>

                                </td>


                                <td class="text-center">

                                    <?php if ($esEditable): ?>

                                        <span
                                            class="badge bg-success"
                                            title="Este acuerdo pertenece a la vigencia actual y puede modificarse."
                                        >

                                            <i class="bi bi-pencil me-1"></i>

                                            <?= e($vigenciaAcuerdo) ?>

                                        </span>

                                    <?php else: ?>

                                        <span
                                            class="badge bg-secondary"
                                            title="Los acuerdos de vigencias anteriores son históricos y no pueden modificarse."
                                        >

                                            <i class="bi bi-lock me-1"></i>

                                            <?= e($vigenciaAcuerdo) ?>

                                        </span>

                                    <?php endif; ?>

                                </td>


                                <td class="text-center">

                                    <?php if ($esEditable): ?>

                                        <div class="btn-group">

                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-primary"
                                                title="Editar acuerdo"
                                                onclick='editarAcuerdo(
                                                    <?= json_encode(
                                                        $acuerdo,
                                                        JSON_HEX_TAG |
                                                        JSON_HEX_APOS |
                                                        JSON_HEX_AMP |
                                                        JSON_HEX_QUOT
                                                    ) ?>
                                                )'
                                            >

                                                <i class="bi bi-pencil"></i>

                                            </button>


                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Eliminar acuerdo"
                                                onclick="eliminarAcuerdo(
                                                    <?= (int)$acuerdo['id_acuerdo'] ?>
                                                )"
                                            >

                                                <i class="bi bi-trash"></i>

                                            </button>

                                        </div>

                                    <?php else: ?>

                                        <span
                                            class="text-muted"
                                            title="Acuerdo histórico. No se puede modificar ni eliminar."
                                        >

                                            <i class="bi bi-lock-fill"></i>

                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>


        <?php else: ?>

            <div class="text-center py-5">

                <i class="bi bi-file-earmark-x display-5 text-muted"></i>

                <h5 class="mt-3">
                    No se encontraron acuerdos
                </h5>

                <p class="text-muted mb-0">

                    <?php if ($buscar !== ''): ?>

                        No hay resultados para
                        <strong><?= e($buscar) ?></strong>
                        en la vigencia
                        <strong><?= e($vigencia) ?></strong>.

                    <?php else: ?>

                        No existen acuerdos registrados para la vigencia
                        <strong><?= e($vigencia) ?></strong>.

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
                                    'index.php?controller=Acuerdo&action=index'
                                    . '&pagina=' . ($pagina - 1)
                                    . '&por_pagina=' . $porPagina
                                    . '&vigencia=' . urlencode($vigencia)
                                    . '&buscar=' . urlencode($buscar)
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
                            class="page-item <?= ($i === (int)$pagina) ? 'active' : '' ?>"
                        >

                            <a
                                class="page-link"
                                href="<?= url(
                                    'index.php?controller=Acuerdo&action=index'
                                    . '&pagina=' . $i
                                    . '&por_pagina=' . $porPagina
                                    . '&vigencia=' . urlencode($vigencia)
                                    . '&buscar=' . urlencode($buscar)
                                ) ?>"
                            >

                                <?= $i ?>

                            </a>

                        </li>

                    <?php endfor; ?>


                    <?php if ($pagina < $totalPaginas): ?>

                        <li class="page-item">

                            <a
                                class="page-link"
                                href="<?= url(
                                    'index.php?controller=Acuerdo&action=index'
                                    . '&pagina=' . ($pagina + 1)
                                    . '&por_pagina=' . $porPagina
                                    . '&vigencia=' . urlencode($vigencia)
                                    . '&buscar=' . urlencode($buscar)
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


<!-- ============================================================
     MODAL CARGA MASIVA
     ============================================================ -->

<div
    class="modal fade acuerdo-modal"
    id="modalCargaMasiva"
    tabindex="-1"
    aria-hidden="true"
>

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <div class="d-flex align-items-center gap-3">

                    <div class="acuerdo-avatar">

                        <i class="bi bi-cloud-upload"></i>

                    </div>

                    <div>

                        <h5 class="modal-title mb-0">
                            Carga masiva de acuerdos
                        </h5>

                        <small class="text-white-50">
                            Cargar procedimientos activos como acuerdos
                        </small>

                    </div>

                </div>


                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                ></button>

            </div>


            <div class="modal-body">

                <div class="row g-4">

                    <div class="col-12">

                        <div class="form-seccion">

                            <div class="form-seccion-titulo">

                                <i class="bi bi-file-earmark-arrow-up"></i>

                                <span>
                                    Selección del contrato
                                </span>

                            </div>


                            <p class="text-muted small mb-3">

                                Seleccione el contrato al cual desea asociar
                                los procedimientos activos.

                            </p>


                            <label
                                for="carga_contrato"
                                class="form-label"
                            >

                                Contrato
                                <span class="text-danger">*</span>

                            </label>


                            <select
                                class="form-select"
                                id="carga_contrato"
                            >

                                <option value="">
                                    Seleccione un contrato
                                </option>


                                <?php foreach ($contratos as $contrato): ?>

                                    <option
                                        value="<?= e($contrato['id_contrato']) ?>"
                                    >

                                        <?= e($contrato['empresa']) ?>

                                        -

                                        <?= e($contrato['nombre']) ?>

                                        (<?= e(
                                            date(
                                                'Y',
                                                strtotime(
                                                    $contrato['fecha_inicio']
                                                )
                                            )
                                        ) ?>)

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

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
                    type="button"
                    class="btn btn-primary"
                    onclick="irCargaMasiva()"
                >

                    <i class="bi bi-arrow-right me-1"></i>

                    Continuar

                </button>

            </div>

        </div>

    </div>

</div>


<!-- ============================================================
     MODAL NUEVO ACUERDO
     ============================================================ -->

<div
    class="modal fade acuerdo-modal"
    id="modalNuevoAcuerdo"
    tabindex="-1"
    aria-hidden="true"
>

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <form
                method="POST"
                action="<?= url(
                    'index.php?controller=Acuerdo&action=guardar'
                ) ?>"
                id="formNuevoAcuerdo"
            >

                <div class="modal-header">

                    <div class="d-flex align-items-center gap-3">

                        <div class="acuerdo-avatar">

                            <i class="bi bi-plus-circle"></i>

                        </div>

                        <div>

                            <h5 class="modal-title mb-0">
                                Nuevo acuerdo
                            </h5>

                            <small class="text-white-50">
                                Registrar un nuevo acuerdo
                            </small>

                        </div>

                    </div>


                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                    ></button>

                </div>


                <div class="modal-body">

                    <input
                        type="hidden"
                        name="vigencia"
                        value="<?= e($vigencia) ?>"
                    >


                    <div class="row g-4">

                        <!-- =================================================
                             DATOS DEL ACUERDO
                             ================================================= -->

                        <div class="col-12">

                            <div class="form-seccion">

                                <div class="form-seccion-titulo">

                                    <i class="bi bi-file-earmark-text"></i>

                                    <span>
                                        Información del acuerdo
                                    </span>

                                </div>


                                <div class="row g-3">

                                    <!-- CONTRATO -->

                                    <div class="col-md-6">

                                        <label
                                            for="nuevo_contrato"
                                            class="form-label"
                                        >

                                            Contrato
                                            <span class="text-danger">*</span>

                                        </label>


                                        <select
                                            class="form-select"
                                            id="nuevo_contrato"
                                            name="contratoId"
                                            required
                                        >

                                            <option value="">
                                                Seleccione un contrato
                                            </option>


                                            <?php foreach ($contratos as $contrato): ?>

                                                <option
                                                    value="<?= e(
                                                        $contrato['id_contrato']
                                                    ) ?>"
                                                >

                                                    <?= e(
                                                        $contrato['empresa']
                                                    ) ?>

                                                    -

                                                    <?= e(
                                                        $contrato['nombre']
                                                    ) ?>

                                                    -

                                                    <?= e(
                                                        $contrato['nit']
                                                    ) ?>

                                                    (<?= e(
                                                        date(
                                                            'Y',
                                                            strtotime(
                                                                $contrato['fecha_inicio']
                                                            )
                                                        )
                                                    ) ?>)

                                                </option>

                                            <?php endforeach; ?>

                                        </select>

                                    </div>


                                    <!-- PROCEDIMIENTO -->

                                    <div class="col-md-6">

                                        <label
                                            for="nuevo_procedimiento"
                                            class="form-label"
                                        >

                                            Procedimiento
                                            <span class="text-danger">*</span>

                                        </label>


                                        <select
                                            class="form-select"
                                            id="nuevo_procedimiento"
                                            name="procedimientoId"
                                            required
                                        >

                                            <option value="">
                                                Seleccione un procedimiento
                                            </option>


                                            <?php foreach ($procedimientos as $procedimiento): ?>

                                                <option
                                                    value="<?= e(
                                                        $procedimiento[
                                                            'id_procedimiento'
                                                        ]
                                                    ) ?>"
                                                >

                                                    <?= e(
                                                        $procedimiento[
                                                            'cups_codigo'
                                                        ]
                                                    ) ?>

                                                    -

                                                    <?= e(
                                                        $procedimiento[
                                                            'cups_nombre'
                                                        ]
                                                    ) ?>

                                                </option>

                                            <?php endforeach; ?>

                                        </select>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <!-- =================================================
                             CONDICIONES
                             ================================================= -->

                        <div class="col-12">

                            <div class="form-seccion">

                                <div class="form-seccion-titulo">

                                    <i class="bi bi-currency-dollar"></i>

                                    <span>
                                        Condiciones comerciales
                                    </span>

                                </div>


                                <div class="row g-3">

                                    <!-- PRECIO -->

                                    <div class="col-md-4">

                                        <label
                                            for="nuevo_precio"
                                            class="form-label"
                                        >

                                            Precio
                                            <span class="text-danger">*</span>

                                        </label>


                                        <div class="input-group">

                                            <span class="input-group-text">
                                                $
                                            </span>

                                            <input
                                                type="number"
                                                class="form-control"
                                                id="nuevo_precio"
                                                name="precio"
                                                min="0"
                                                step="0.01"
                                                required
                                            >

                                        </div>

                                    </div>


                                    <!-- IVA -->

                                    <div class="col-md-4">

                                        <label
                                            for="nuevo_iva"
                                            class="form-label"
                                        >

                                            IVA
                                            <span class="text-danger">*</span>

                                        </label>


                                        <div class="input-group">

                                            <span class="input-group-text">
                                                $
                                            </span>

                                            <input
                                                type="number"
                                                class="form-control"
                                                id="nuevo_iva"
                                                name="iva"
                                                min="0"
                                                step="0.01"
                                                required
                                            >

                                        </div>

                                    </div>


                                    <!-- ESTADO -->

                                    <div class="col-md-4">

                                        <label
                                            for="nuevo_estado"
                                            class="form-label"
                                        >

                                            Estado
                                            <span class="text-danger">*</span>

                                        </label>


                                        <select
                                            class="form-select"
                                            id="nuevo_estado"
                                            name="estado"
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

                        Guardar acuerdo

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- ============================================================
     MODAL EDITAR ACUERDO
     ============================================================ -->

<div
    class="modal fade acuerdo-modal"
    id="modalEditarAcuerdo"
    tabindex="-1"
    aria-hidden="true"
>

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <form
                method="POST"
                action="<?= url(
                    'index.php?controller=Acuerdo&action=actualizar'
                ) ?>"
                id="formEditarAcuerdo"
            >

                <input
                    type="hidden"
                    name="id"
                    id="editar_id"
                >


                <input
                    type="hidden"
                    name="vigencia"
                    value="<?= e($vigencia) ?>"
                >


                <div class="modal-header">

                    <div class="d-flex align-items-center gap-3">

                        <div class="acuerdo-avatar">

                            <i class="bi bi-pencil-square"></i>

                        </div>

                        <div>

                            <h5 class="modal-title mb-0">
                                Editar acuerdo
                            </h5>

                            <small class="text-white-50">
                                Actualizar información del acuerdo
                            </small>

                        </div>

                    </div>


                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                    ></button>

                </div>


                <div class="modal-body">

                    <div class="alert alert-warning border-0 shadow-sm">

                        <div class="d-flex align-items-start">

                            <i class="bi bi-info-circle fs-5 me-2"></i>

                            <div>

                                Está modificando un acuerdo de la vigencia

                                <strong>
                                    <?= e($vigencia) ?>
                                </strong>.

                                Puede actualizar el precio, IVA, estado u otra
                                información necesaria del acuerdo.

                            </div>

                        </div>

                    </div>


                    <div class="row g-4">


                        <!-- =================================================
                             INFORMACIÓN DEL ACUERDO
                             ================================================= -->

                        <div class="col-12">

                            <div class="form-seccion">

                                <div class="form-seccion-titulo">

                                    <i class="bi bi-file-earmark-text"></i>

                                    <span>
                                        Información del acuerdo
                                    </span>

                                </div>


                                <div class="row g-3">


                                    <!-- CONTRATO -->

                                    <div class="col-md-6">

                                        <label
                                            for="editar_contrato"
                                            class="form-label"
                                        >

                                            Contrato
                                            <span class="text-danger">*</span>

                                        </label>


                                        <select
                                            class="form-select"
                                            id="editar_contrato"
                                            name="contratoId"
                                            required
                                        >

                                            <option value="">
                                                Seleccione un contrato
                                            </option>


                                            <?php foreach ($contratos as $contrato): ?>

                                                <option
                                                    value="<?= e(
                                                        $contrato['id_contrato']
                                                    ) ?>"
                                                >

                                                    <?= e(
                                                        $contrato['empresa']
                                                    ) ?>

                                                    -

                                                    <?= e(
                                                        $contrato['nombre']
                                                    ) ?>

                                                    -

                                                    <?= e(
                                                        $contrato['nit']
                                                    ) ?>

                                                    (<?= e(
                                                        date(
                                                            'Y',
                                                            strtotime(
                                                                $contrato['fecha_inicio']
                                                            )
                                                        )
                                                    ) ?>)

                                                </option>

                                            <?php endforeach; ?>

                                        </select>

                                    </div>


                                    <!-- PROCEDIMIENTO -->

                                    <div class="col-md-6">

                                        <label
                                            for="editar_procedimiento"
                                            class="form-label"
                                        >

                                            Procedimiento
                                            <span class="text-danger">*</span>

                                        </label>


                                        <select
                                            class="form-select"
                                            id="editar_procedimiento"
                                            name="procedimientoId"
                                            required
                                        >

                                            <option value="">
                                                Seleccione un procedimiento
                                            </option>


                                            <?php foreach ($procedimientos as $procedimiento): ?>

                                                <option
                                                    value="<?= e(
                                                        $procedimiento[
                                                            'id_procedimiento'
                                                        ]
                                                    ) ?>"
                                                >

                                                    <?= e(
                                                        $procedimiento[
                                                            'cups_codigo'
                                                        ]
                                                    ) ?>

                                                    -

                                                    <?= e(
                                                        $procedimiento[
                                                            'cups_nombre'
                                                        ]
                                                    ) ?>

                                                </option>

                                            <?php endforeach; ?>

                                        </select>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <!-- =================================================
                             CONDICIONES COMERCIALES
                             ================================================= -->

                        <div class="col-12">

                            <div class="form-seccion">

                                <div class="form-seccion-titulo">

                                    <i class="bi bi-currency-dollar"></i>

                                    <span>
                                        Condiciones comerciales
                                    </span>

                                </div>


                                <div class="row g-3">


                                    <!-- PRECIO -->

                                    <div class="col-md-4">

                                        <label
                                            for="editar_precio"
                                            class="form-label"
                                        >

                                            Precio
                                            <span class="text-danger">*</span>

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


                                    <!-- IVA -->

                                    <div class="col-md-4">

                                        <label
                                            for="editar_iva"
                                            class="form-label"
                                        >

                                            IVA
                                            <span class="text-danger">*</span>

                                        </label>


                                        <div class="input-group">

                                            <span class="input-group-text">
                                                $
                                            </span>

                                            <input
                                                type="number"
                                                class="form-control"
                                                id="editar_iva"
                                                name="iva"
                                                min="0"
                                                step="0.01"
                                                required
                                            >

                                        </div>

                                    </div>


                                    <!-- ESTADO -->

                                    <div class="col-md-4">

                                        <label
                                            for="editar_estado"
                                            class="form-label"
                                        >

                                            Estado
                                            <span class="text-danger">*</span>

                                        </label>


                                        <select
                                            class="form-select"
                                            id="editar_estado"
                                            name="estado"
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
     FORMULARIO OCULTO PARA ELIMINAR
     ============================================================ -->

<form
    method="POST"
    id="formEliminarAcuerdo"
    style="display:none;"
>

    <input
        type="hidden"
        name="vigencia"
        value="<?= e($vigencia) ?>"
    >

</form>


<!-- ============================================================
     ESTILOS DE LOS MODALES
     MISMO CONCEPTO VISUAL DEL MODAL DE PACIENTES
     ============================================================ -->

<style>

.acuerdo-modal .modal-content {

    border: 0;

    border-radius: 18px;

    overflow: hidden;

}


.acuerdo-modal .modal-header {

    background:
        linear-gradient(
            135deg,
            #0d6efd 0%,
            #0b5ed7 100%
        );

    color: #fff;

    border: 0;

    padding: 1.25rem 1.5rem;

}


.acuerdo-modal .modal-header .btn-close {

    filter:
        brightness(0)
        invert(1);

    opacity: .9;

}


.acuerdo-modal .modal-body {

    background: #f8f9fa;

    padding: 1.5rem;

}


.acuerdo-modal .modal-footer {

    background: #fff;

    border-top:
        1px solid #e9ecef;

    padding:
        1rem 1.5rem;

}


.acuerdo-modal .form-label {

    font-size: .84rem;

    margin-bottom: .4rem;

}


.acuerdo-modal .form-control,
.acuerdo-modal .form-select {

    border-radius: 8px;

}


.acuerdo-modal .form-control:focus,
.acuerdo-modal .form-select:focus {

    border-color: #86b7fe;

    box-shadow:
        0 0 0 .2rem
        rgba(13,110,253,.12);

}


.acuerdo-modal .form-seccion {

    height: 100%;

    background: #fff;

    border:
        1px solid #e9ecef;

    border-radius: 14px;

    padding: 1.25rem;

}


.acuerdo-modal .form-seccion-titulo {

    display: flex;

    align-items: center;

    gap: .55rem;

    font-weight: 700;

    color: #212529;

    border-bottom:
        1px solid #e9ecef;

    padding-bottom: .75rem;

    margin-bottom: 1rem;

}


.acuerdo-modal .form-seccion-titulo i {

    color: #0d6efd;

    font-size: 1.1rem;

}


.acuerdo-avatar {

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


.acuerdo-modal .input-group-text {

    border-radius: 8px 0 0 8px;

    background: #f8f9fa;

    border-color: #dee2e6;

}


.acuerdo-modal .input-group .form-control {

    border-radius: 0 8px 8px 0;

}


.acuerdo-modal .alert {

    border-radius: 12px;

}


@media (max-width: 991.98px) {

    .acuerdo-modal .form-seccion {

        margin-bottom: 1rem;

    }

}

</style>


<!-- ============================================================
     TOM SELECT JS
     ============================================================ -->

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>


<script>

let nuevoContratoSelect = null;

let nuevoProcedimientoSelect = null;


/* ============================================================
   CONTROL DE SOLICITUDES
   ============================================================ */

let solicitudProcedimientos = 0;



/* ============================================================
   INICIALIZAR SELECTS CON BUSCADOR
   ============================================================ */

document.addEventListener(
    'DOMContentLoaded',
    function ()
    {

        const nuevoContrato =
            document.getElementById(
                'nuevo_contrato'
            );


        if (nuevoContrato) {

            nuevoContratoSelect =
                new TomSelect(
                    nuevoContrato,
                    {
                        placeholder:
                            'Buscar empresa, NIT o contrato...',

                        allowEmptyOption:
                            true,

                        create:
                            false,

                        maxOptions:
                            null,

                        searchField:
                            [
                                'text'
                            ]
                    }
                );

        }


        const nuevoProcedimiento =
            document.getElementById(
                'nuevo_procedimiento'
            );


        if (nuevoProcedimiento) {

            nuevoProcedimientoSelect =
                new TomSelect(
                    nuevoProcedimiento,
                    {
                        placeholder:
                            'Buscar CUPS o procedimiento...',

                        allowEmptyOption:
                            true,

                        create:
                            false,

                        maxOptions:
                            null,

                        searchField:
                            [
                                'text'
                            ]
                    }
                );


            /*
             * IMPORTANTE:
             *
             * Los procedimientos no se muestran
             * inicialmente.
             *
             * Primero debe seleccionarse un contrato.
             */

            nuevoProcedimientoSelect.clear(true);

            nuevoProcedimientoSelect.clearOptions();

            nuevoProcedimientoSelect.disable();

            nuevoProcedimientoSelect.refreshOptions(false);

        }


        /*
         * Cuando cambia el contrato se consultan
         * los procedimientos disponibles para
         * ese contrato.
         */

        if (
            nuevoContratoSelect &&
            nuevoProcedimientoSelect
        ) {

            nuevoContratoSelect.on(
                'change',
                function (contratoId)
                {

                    /*
                     * Incrementamos el identificador
                     * de solicitud para evitar que una
                     * respuesta anterior sobrescriba
                     * una selección posterior.
                     */

                    const solicitudActual =
                        ++solicitudProcedimientos;


                    /*
                     * Limpiar procedimiento actual.
                     */

                    nuevoProcedimientoSelect.clear(true);

                    nuevoProcedimientoSelect.clearOptions();

                    nuevoProcedimientoSelect.disable();

                    nuevoProcedimientoSelect.refreshOptions(false);


                    /*
                     * Si no se seleccionó contrato,
                     * no consultar nada.
                     */

                    if (!contratoId) {

                        return;

                    }


                    /*
                     * Construir URL del controlador.
                     */

                    const urlDestino =
                        '<?= url('index.php') ?>'
                        + '?controller=Acuerdo'
                        + '&action=procedimientosDisponibles'
                        + '&contratoId='
                        + encodeURIComponent(
                            contratoId
                        );


                    /*
                     * Consultar procedimientos
                     * disponibles.
                     */

                    fetch(
                        urlDestino,
                        {
                            method: 'GET',

                            headers: {
                                'Accept':
                                    'application/json'
                            }
                        }
                    )

                    .then(
                        function (respuesta)
                        {

                            if (!respuesta.ok) {

                                throw new Error(
                                    'No fue posible consultar los procedimientos.'
                                );

                            }


                            return respuesta.json();

                        }
                    )

                    .then(
                        function (data)
                        {

                            /*
                             * Si esta respuesta ya no corresponde
                             * a la última selección realizada,
                             * se ignora.
                             */

                            if (
                                solicitudActual !==
                                solicitudProcedimientos
                            ) {

                                return;

                            }


                            /*
                             * Limpiar antes de cargar
                             * los nuevos procedimientos.
                             */

                            nuevoProcedimientoSelect.clear(true);

                            nuevoProcedimientoSelect.clearOptions();


                            /*
                             * Verificar respuesta.
                             */

                            if (
                                data.success === true &&
                                Array.isArray(
                                    data.procedimientos
                                )
                            ) {

                                /*
                                 * Agregar cada procedimiento
                                 * al Tom Select.
                                 */

                                data.procedimientos.forEach(
                                    function (procedimiento)
                                    {

                                        nuevoProcedimientoSelect.addOption(
                                            {
                                                value:
                                                    String(
                                                        procedimiento.id_procedimiento
                                                    ),

                                                text:
                                                    procedimiento.cups_codigo
                                                    + ' - '
                                                    + procedimiento.cups_nombre
                                            }
                                        );

                                    }
                                );


                                /*
                                 * Activar el selector.
                                 */

                                nuevoProcedimientoSelect.enable();


                                nuevoProcedimientoSelect.refreshOptions(
                                    false
                                );

                            } else {

                                /*
                                 * No hay procedimientos
                                 * disponibles.
                                 */

                                nuevoProcedimientoSelect.disable();

                                nuevoProcedimientoSelect.refreshOptions(
                                    false
                                );

                            }

                        }
                    )

                    .catch(
                        function (error)
                        {

                            /*
                             * Ignorar respuestas antiguas.
                             */

                            if (
                                solicitudActual !==
                                solicitudProcedimientos
                            ) {

                                return;

                            }


                            console.error(
                                'Error cargando procedimientos:',
                                error
                            );


                            /*
                             * Dejar el selector
                             * completamente limpio.
                             */

                            nuevoProcedimientoSelect.clear(true);

                            nuevoProcedimientoSelect.clearOptions();

                            nuevoProcedimientoSelect.disable();

                            nuevoProcedimientoSelect.refreshOptions(
                                false
                            );

                        }
                    );

                }
            );

        }

    }
);



/* ============================================================
   CAMBIAR VIGENCIA
   ============================================================ */

function cambiarVigencia(
    valor
)
{

    const buscar =
        document.getElementById(
            'buscar'
        )?.value || '';


    const porPagina =
        document.getElementById(
            'por_pagina'
        )?.value || '10';


    const urlDestino =
        '<?= url('index.php') ?>'
        + '?controller=Acuerdo'
        + '&action=index'
        + '&vigencia='
        + encodeURIComponent(
            valor
        )
        + '&por_pagina='
        + encodeURIComponent(
            porPagina
        )
        + '&buscar='
        + encodeURIComponent(
            buscar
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
        )?.value || '';


    const vigencia =
        document.getElementById(
            'vigencia'
        )?.value || '';


    const urlDestino =
        '<?= url('index.php') ?>'
        + '?controller=Acuerdo'
        + '&action=index'
        + '&vigencia='
        + encodeURIComponent(
            vigencia
        )
        + '&por_pagina='
        + encodeURIComponent(
            valor
        )
        + '&buscar='
        + encodeURIComponent(
            buscar
        );


    window.location.href =
        urlDestino;

}



/* ============================================================
   CARGA MASIVA
   ============================================================ */

function irCargaMasiva()
{

    const contrato =
        document.getElementById(
            'carga_contrato'
        ).value;


    if (!contrato) {

        alert(
            'Seleccione un contrato.'
        );

        return;

    }


    window.location.href =
        '<?= url('index.php') ?>'
        + '?controller=Acuerdo'
        + '&action=cargaMasiva'
        + '&contratoId='
        + encodeURIComponent(
            contrato
        );

}



/* ============================================================
   EDITAR ACUERDO
   ============================================================ */

function editarAcuerdo(
    acuerdo
)
{

    const fechaInicio =
        String(
            acuerdo.fecha_inicio || ''
        ).trim();


    let vigenciaAcuerdo = 0;


    if (
        /^\d{4}-\d{2}-\d{2}/.test(
            fechaInicio
        )
    ) {

        vigenciaAcuerdo =
            parseInt(
                fechaInicio.substring(
                    0,
                    4
                ),
                10
            );

    } else {

        const coincidencia =
            fechaInicio.match(
                /\d{4}/
            );


        if (coincidencia) {

            vigenciaAcuerdo =
                parseInt(
                    coincidencia[0],
                    10
                );

        }

    }


    const vigenciaActual =
        parseInt(
            '<?= (int)date('Y') ?>',
            10
        );


    if (
        vigenciaAcuerdo !==
        vigenciaActual
    ) {

        alert(
            'Este acuerdo pertenece a una vigencia histórica y no puede modificarse.'
        );

        return;

    }


    document.getElementById(
        'editar_id'
    ).value =
        acuerdo.id_acuerdo;


    /*
     * Si los selects de edición existen como
     * Tom Select, se actualizan directamente.
     */
    const editarContrato =
        document.getElementById(
            'editar_contrato'
        );


    const editarProcedimiento =
        document.getElementById(
            'editar_procedimiento'
        );


    if (editarContrato) {

        editarContrato.value =
            acuerdo.contratoId;

    }


    if (editarProcedimiento) {

        editarProcedimiento.value =
            acuerdo.procedimientoId;

    }


    document.getElementById(
        'editar_precio'
    ).value =
        acuerdo.precio;


    document.getElementById(
        'editar_iva'
    ).value =
        acuerdo.iva;


    document.getElementById(
        'editar_estado'
    ).value =
        acuerdo.estado;


    const modal =
        new bootstrap.Modal(
            document.getElementById(
                'modalEditarAcuerdo'
            )
        );


    modal.show();

}



/* ============================================================
   ELIMINAR ACUERDO
   ============================================================ */

function eliminarAcuerdo(
    id
)
{

    if (
        !confirm(
            '¿Está seguro de eliminar este acuerdo de la vigencia actual?'
        )
    ) {

        return;

    }


    const formulario =
        document.getElementById(
            'formEliminarAcuerdo'
        );


    formulario.action =
        '<?= url('index.php') ?>'
        + '?controller=Acuerdo'
        + '&action=eliminar'
        + '&id='
        + encodeURIComponent(
            id
        )
        + '&vigencia='
        + encodeURIComponent(
            '<?= $vigencia ?>'
        );


    formulario.submit();

}



/* ============================================================
   LIMPIAR MODAL NUEVO
   ============================================================ */

document.addEventListener(
    'DOMContentLoaded',
    function ()
    {

        const modalNuevo =
            document.getElementById(
                'modalNuevoAcuerdo'
            );


        if (modalNuevo) {

            modalNuevo.addEventListener(
                'hidden.bs.modal',
                function ()
                {

                    const formulario =
                        document.getElementById(
                            'formNuevoAcuerdo'
                        );


                    if (formulario) {

                        formulario.reset();

                    }


                    /*
                     * Limpiar contrato.
                     */

                    if (
                        nuevoContratoSelect
                    ) {

                        nuevoContratoSelect.setValue(
                            '',
                            true
                        );

                        nuevoContratoSelect.setTextboxValue(
                            ''
                        );

                        nuevoContratoSelect.close();

                    }


                    /*
                     * Limpiar procedimientos.
                     *
                     * También se eliminan las opciones
                     * que fueron cargadas dinámicamente
                     * para que al volver a abrir el modal
                     * sea necesario seleccionar nuevamente
                     * el contrato.
                     */

                    if (
                        nuevoProcedimientoSelect
                    ) {

                        nuevoProcedimientoSelect.setValue(
                            '',
                            true
                        );

                        nuevoProcedimientoSelect.clearOptions();

                        nuevoProcedimientoSelect.disable();

                        nuevoProcedimientoSelect.setTextboxValue(
                            ''
                        );

                        nuevoProcedimientoSelect.close();

                        nuevoProcedimientoSelect.refreshOptions(
                            false
                        );

                    }

                    /*
                     * Invalidar cualquier solicitud
                     * pendiente anterior.
                     */

                    solicitudProcedimientos++;

                }
            );

        }

    }
);

</script>


<?php require __DIR__ . '/../layout/footer.php'; ?>