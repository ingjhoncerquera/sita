<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="container-fluid py-4">

    <!-- ENCABEZADO -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-file-earmark-text me-2 text-primary"></i>
                Contratos
            </h2>

            <p class="text-muted mb-0">
                Administración y consulta de contratos registrados.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">

            <!-- NUEVA VIGENCIA MASIVA -->
            <a
                href="index.php?controller=Contrato&action=nuevaVigenciaMasiva"
                class="btn btn-outline-primary"
            >
                <i class="bi bi-calendar-plus me-1"></i>
                Nueva vigencia masiva
            </a>

            <!-- NUEVO CONTRATO -->
            <button
                type="button"
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#modalContrato"
                onclick="abrirNuevoContrato()"
            >
                <i class="bi bi-plus-lg me-1"></i>
                Nuevo contrato
            </button>

        </div>

    </div>


    <!-- MENSAJES -->
    <?php if (!empty($_SESSION['mensaje'])): ?>

        <div class="alert alert-success alert-dismissible fade show" role="alert">

            <i class="bi bi-check-circle me-2"></i>

            <?= htmlspecialchars($_SESSION['mensaje']) ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Cerrar"
            ></button>

        </div>

        <?php unset($_SESSION['mensaje']); ?>

    <?php endif; ?>


    <?php if (!empty($_SESSION['error'])): ?>

        <div class="alert alert-danger alert-dismissible fade show" role="alert">

            <i class="bi bi-exclamation-triangle me-2"></i>

            <?= htmlspecialchars($_SESSION['error']) ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Cerrar"
            ></button>

        </div>

        <?php unset($_SESSION['error']); ?>

    <?php endif; ?>


    <!-- FILTROS -->
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <form
                method="GET"
                action="index.php"
                class="row g-3 align-items-end"
            >

                <input
                    type="hidden"
                    name="controller"
                    value="Contrato"
                >

                <input
                    type="hidden"
                    name="action"
                    value="index"
                >


                <!-- BUSCAR -->
                <div class="col-lg-5">

                    <label class="form-label fw-semibold">
                        <i class="bi bi-search me-1"></i>
                        Buscar
                    </label>

                    <input
                        type="text"
                        name="buscar"
                        class="form-control"
                        value="<?= htmlspecialchars($buscar ?? '') ?>"
                        placeholder="Contrato, empresa, NIT, fecha o estado..."
                    >

                </div>


                <!-- VIGENCIA -->
                <div class="col-lg-3">

                    <label class="form-label fw-semibold">
                        Vigencia
                    </label>

                    <select
                        name="vigencia"
                        class="form-select"
                        onchange="this.form.submit()"
                    >

                        <?php if (!empty($vigencias)): ?>

                            <?php foreach ($vigencias as $v): ?>

                                <?php
                                $anio = (int)$v['vigencia'];
                                ?>

                                <option
                                    value="<?= $anio ?>"
                                    <?= ((int)$vigencia === $anio) ? 'selected' : '' ?>
                                >
                                    <?= $anio ?>
                                </option>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <option value="<?= date('Y') ?>">
                                <?= date('Y') ?>
                            </option>

                        <?php endif; ?>

                    </select>

                </div>


                <!-- REGISTROS POR PAGINA -->
                <div class="col-lg-2">

                    <label class="form-label fw-semibold">
                        Mostrar
                    </label>

                    <select
                        name="porPagina"
                        class="form-select"
                        onchange="this.form.submit()"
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


                <!-- BUSCAR -->
                <div class="col-lg-2">

                    <button
                        type="submit"
                        class="btn btn-primary w-100"
                    >
                        <i class="bi bi-search me-1"></i>
                        Buscar
                    </button>

                </div>

            </form>

        </div>

    </div>


    <!-- LISTADO -->
    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <?php
            /*
             * El controlador no envía $offset.
             * Lo calculamos aquí a partir de la página actual
             * y de la cantidad de registros por página.
             */
            $offsetVista = ((int)$pagina - 1) * (int)$porPagina;

            $inicioVista = !empty($contratos)
                ? $offsetVista + 1
                : 0;

            $finVista = !empty($contratos)
                ? min(
                    $offsetVista + count($contratos),
                    (int)$total
                )
                : 0;
            ?>


            <!-- ENCABEZADO DEL LISTADO -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">

                <div>

                    <h5 class="fw-bold mb-1">
                        Listado de contratos
                    </h5>

                    <div class="text-muted small">

                        Mostrando

                        <strong>
                            <?= $inicioVista ?>
                        </strong>

                        a

                        <strong>
                            <?= $finVista ?>
                        </strong>

                        de

                        <strong>
                            <?= (int)$total ?>
                        </strong>

                        contratos

                    </div>

                </div>


                <div class="text-muted small">

                    Vigencia:

                    <strong>
                        <?= htmlspecialchars((string)$vigencia) ?>
                    </strong>

                </div>

            </div>


            <!-- TABLA -->
            <?php if (!empty($contratos)): ?>

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">

                            <tr>

                                <th>
                                    Contrato
                                </th>

                                <th>
                                    Empresa
                                </th>

                                <th>
                                    NIT
                                </th>

                                <th>
                                    Fecha inicio
                                </th>

                                <th>
                                    Fecha fin
                                </th>

                                <th class="text-center">
                                    Estado
                                </th>

                                <th class="text-end">
                                    Acciones
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($contratos as $contrato): ?>

                                <?php
                                $idContrato = (int)$contrato['id_contrato'];

                                $estado = $contrato['estado'] ?? '';

                                $estadoClase = (
                                    strtolower($estado) === 'activo'
                                )
                                    ? 'success'
                                    : 'secondary';
                                ?>

                                <tr>

                                    <!-- CONTRATO -->
                                    <td>

                                        <div class="fw-semibold">

                                            <?= htmlspecialchars(
                                                $contrato['nombre'] ?? ''
                                            ) ?>

                                        </div>

                                    </td>


                                    <!-- EMPRESA -->
                                    <td>

                                        <div class="fw-semibold">

                                            <?= htmlspecialchars(
                                                $contrato['empresa'] ?? ''
                                            ) ?>

                                        </div>

                                    </td>


                                    <!-- NIT -->
                                    <td>

                                        <?= htmlspecialchars(
                                            $contrato['nit'] ?? ''
                                        ) ?>

                                    </td>


                                    <!-- FECHA INICIO -->
                                    <td>

                                        <?php
                                        if (!empty($contrato['fecha_inicio'])) {

                                            echo date(
                                                'd/m/Y',
                                                strtotime(
                                                    $contrato['fecha_inicio']
                                                )
                                            );

                                        }
                                        ?>

                                    </td>


                                    <!-- FECHA FIN -->
                                    <td>

                                        <?php
                                        if (!empty($contrato['fecha_fin'])) {

                                            echo date(
                                                'd/m/Y',
                                                strtotime(
                                                    $contrato['fecha_fin']
                                                )
                                            );

                                        }
                                        ?>

                                    </td>


                                    <!-- ESTADO -->
                                    <td class="text-center">

                                        <span
                                            class="badge text-bg-<?= $estadoClase ?>"
                                        >
                                            <?= htmlspecialchars($estado) ?>
                                        </span>

                                    </td>


                                    <!-- ACCIONES -->
                                    <td class="text-end">

                                        <div class="btn-group">

                                            <!-- EDITAR -->
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-primary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalContrato"
                                                onclick="abrirEditarContrato(<?= $idContrato ?>)"
                                                title="Editar contrato"
                                            >
                                                <i class="bi bi-pencil"></i>
                                            </button>


                                            <!-- ELIMINAR -->
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-danger"
                                                onclick="eliminarContrato(<?= $idContrato ?>)"
                                                title="Eliminar contrato"
                                            >
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>


                <!-- PAGINACIÓN -->
                <?php if ($totalPaginas > 1): ?>

                    <nav class="mt-4">

                        <ul class="pagination justify-content-center mb-0">

                            <!-- ANTERIOR -->
                            <?php if ($pagina > 1): ?>

                                <li class="page-item">

                                    <a
                                        class="page-link"
                                        href="index.php?controller=Contrato&action=index&buscar=<?= urlencode($buscar ?? '') ?>&vigencia=<?= (int)$vigencia ?>&porPagina=<?= (int)$porPagina ?>&pagina=<?= $pagina - 1 ?>"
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

                            $inicioPagina = max(
                                1,
                                (int)$pagina - 2
                            );

                            $finPagina = min(
                                (int)$totalPaginas,
                                (int)$pagina + 2
                            );

                            ?>

                            <?php for (
                                $i = $inicioPagina;
                                $i <= $finPagina;
                                $i++
                            ): ?>

                                <li
                                    class="page-item <?= $i === (int)$pagina ? 'active' : '' ?>"
                                >

                                    <a
                                        class="page-link"
                                        href="index.php?controller=Contrato&action=index&buscar=<?= urlencode($buscar ?? '') ?>&vigencia=<?= (int)$vigencia ?>&porPagina=<?= (int)$porPagina ?>&pagina=<?= $i ?>"
                                    >
                                        <?= $i ?>
                                    </a>

                                </li>

                            <?php endfor; ?>


                            <!-- SIGUIENTE -->
                            <?php if ($pagina < $totalPaginas): ?>

                                <li class="page-item">

                                    <a
                                        class="page-link"
                                        href="index.php?controller=Contrato&action=index&buscar=<?= urlencode($buscar ?? '') ?>&vigencia=<?= (int)$vigencia ?>&porPagina=<?= (int)$porPagina ?>&pagina=<?= $pagina + 1 ?>"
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

                <?php endif; ?>


            <?php else: ?>

                <!-- SIN RESULTADOS -->
                <div class="text-center py-5">

                    <div class="mb-3">

                        <i
                            class="bi bi-file-earmark-x text-muted"
                            style="font-size: 3rem;"
                        ></i>

                    </div>

                    <h5 class="fw-semibold">
                        No se encontraron contratos
                    </h5>

                    <p class="text-muted mb-0">

                        No existen contratos que coincidan con los
                        criterios de búsqueda.

                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>


<!-- ========================================================= -->
<!-- MODAL CONTRATO -->
<!-- ========================================================= -->

<div
    class="modal fade paciente-modal"
    id="modalContrato"
    tabindex="-1"
    aria-hidden="true"
>

    <div
        class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable"
    >

        <div class="modal-content">

            <!-- CABECERA -->
            <div class="modal-header">

                <div class="d-flex align-items-center gap-3">

                    <div
                        class="paciente-avatar"
                        id="modalContratoIcono"
                    >
                        <i class="bi bi-file-earmark-text"></i>
                    </div>

                    <div class="paciente-nombre-modal">

                        <h5
                            class="modal-title fw-bold mb-1"
                            id="modalContratoTitulo"
                        >
                            Nuevo contrato
                        </h5>

                        <div
                            class="small opacity-75"
                            id="modalContratoSubtitulo"
                        >
                            Registre la información del contrato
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

                <form
                    method="POST"
                    id="formContratoModal"
                    action="index.php?controller=Contrato&action=guardar"
                >

                    <input
                        type="hidden"
                        name="vigencia"
                        id="contratoVigencia"
                        value="<?= (int)$vigencia ?>"
                    >


                    <div class="row g-4">

                        <!-- INFORMACIÓN GENERAL -->
                        <div class="col-lg-6">

                            <div class="form-seccion">

                                <div class="form-seccion-titulo">

                                    <i class="bi bi-file-earmark-text"></i>

                                    <span>
                                        Información del contrato
                                    </span>

                                </div>


                                <!-- NOMBRE -->
                                <div class="mb-3">

                                    <label
                                        for="contratoNombre"
                                        class="form-label fw-semibold"
                                    >
                                        Nombre del contrato
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="contratoNombre"
                                        name="nombre"
                                        maxlength="255"
                                        required
                                        autocomplete="off"
                                        placeholder="Ingrese el nombre del contrato"
                                    >

                                </div>


                                <!-- EMPRESA -->
                                <div class="mb-3">

                                    <label
                                        for="contratoEmpresa"
                                        class="form-label fw-semibold"
                                    >
                                        Empresa
                                        <span class="text-danger">*</span>
                                    </label>

                                    <select
                                        class="form-select"
                                        id="contratoEmpresa"
                                        name="empresaId"
                                        required
                                    >

                                        <option value="">
                                            Seleccione una empresa
                                        </option>

                                        <?php if (!empty($empresas)): ?>

                                            <?php foreach ($empresas as $empresa): ?>

                                                <option
                                                    value="<?= (int)$empresa['id_empresa'] ?>"
                                                >

                                                    <?= htmlspecialchars(
                                                        $empresa['nombre']
                                                    ) ?>

                                                    <?php if (!empty($empresa['nit'])): ?>

                                                        -
                                                        <?= htmlspecialchars(
                                                            $empresa['nit']
                                                        ) ?>

                                                    <?php endif; ?>

                                                </option>

                                            <?php endforeach; ?>

                                        <?php endif; ?>

                                    </select>

                                </div>


                                <!-- VIGENCIA -->
                                <div class="mb-3">

                                    <label
                                        for="contratoVigenciaTexto"
                                        class="form-label fw-semibold"
                                    >
                                        Vigencia
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="contratoVigenciaTexto"
                                        value="<?= (int)$vigencia ?>"
                                        disabled
                                    >

                                </div>


                                <!-- ESTADO -->
                                <div class="mb-0">

                                    <label
                                        for="contratoEstado"
                                        class="form-label fw-semibold"
                                    >
                                        Estado
                                        <span class="text-danger">*</span>
                                    </label>

                                    <select
                                        class="form-select"
                                        id="contratoEstado"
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


                        <!-- VIGENCIA -->
                        <div class="col-lg-6">

                            <div class="form-seccion">

                                <div class="form-seccion-titulo">

                                    <i class="bi bi-calendar-range"></i>

                                    <span>
                                        Vigencia del contrato
                                    </span>

                                </div>


                                <!-- FECHA INICIO -->
                                <div class="mb-3">

                                    <label
                                        for="contratoFechaInicio"
                                        class="form-label fw-semibold"
                                    >
                                        Fecha de inicio
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="date"
                                        class="form-control"
                                        id="contratoFechaInicio"
                                        name="fecha_inicio"
                                        required
                                    >

                                </div>


                                <!-- FECHA FIN -->
                                <div class="mb-3">

                                    <label
                                        for="contratoFechaFin"
                                        class="form-label fw-semibold"
                                    >
                                        Fecha de finalización
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="date"
                                        class="form-control"
                                        id="contratoFechaFin"
                                        name="fecha_fin"
                                        required
                                    >

                                </div>


                                <!-- INFORMACIÓN -->
                                <div class="alert alert-light border mb-0">

                                    <div class="d-flex gap-2">

                                        <i class="bi bi-info-circle text-primary mt-1"></i>

                                        <div class="small">

                                            <div class="fw-semibold mb-1">
                                                Información
                                            </div>

                                            El contrato debe tener una fecha
                                            de finalización igual o posterior
                                            a la fecha de inicio.

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </form>

            </div>


            <!-- PIE DEL MODAL -->
            <div
                class="modal-footer"
                id="modalContratoFooter"
            >

                <button
                    type="button"
                    class="btn btn-light border"
                    data-bs-dismiss="modal"
                >
                    <i class="bi bi-x-lg me-1"></i>
                    Cancelar
                </button>

                <button
                    type="submit"
                    form="formContratoModal"
                    class="btn btn-primary"
                    id="btnGuardarContratoModal"
                >
                    <i class="bi bi-save me-1"></i>
                    Guardar contrato
                </button>

            </div>

        </div>

    </div>

</div>


<!-- ========================================================= -->
<!-- FORMULARIO ELIMINAR -->
<!-- ========================================================= -->

<form
    method="GET"
    action="index.php"
    id="formEliminarContrato"
    class="d-none"
>

    <input
        type="hidden"
        name="controller"
        value="Contrato"
    >

    <input
        type="hidden"
        name="action"
        value="eliminar"
    >

    <input
        type="hidden"
        name="id"
        id="eliminarContratoId"
        value=""
    >

    <input
        type="hidden"
        name="vigencia"
        value="<?= (int)$vigencia ?>"
    >

</form>


<style>

/* ========================================================= */
/* DISEÑO MODAL TIPO PACIENTES */
/* ========================================================= */

.paciente-modal .modal-content {
    border: 0;
    border-radius: 18px;
    overflow: hidden;
}

.paciente-modal .modal-header {
    background: linear-gradient(
        135deg,
        #0d6efd 0%,
        #0b5ed7 100%
    );
    color: #ffffff;
    border: 0;
    padding: 1.25rem 1.5rem;
}

.paciente-modal .modal-header .btn-close {
    filter: brightness(0) invert(1);
    opacity: .9;
}

.paciente-modal .modal-body {
    background: #f8f9fa;
    padding: 1.5rem;
}

.paciente-seccion,
.form-seccion {
    height: 100%;
    background: #ffffff;
    border: 1px solid #e9ecef;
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
    border-bottom: 1px solid #e9ecef;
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
    background: rgba(255,255,255,.18);
    font-size: 1.4rem;
}

.paciente-modal .modal-footer {
    background: #ffffff;
    border-top: 1px solid #e9ecef;
    padding: 1rem 1.5rem;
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
    box-shadow: 0 0 0 .2rem rgba(13,110,253,.12);
}

.paciente-modal .form-control:disabled,
.paciente-modal .form-select:disabled {
    background-color: #e9ecef;
    cursor: not-allowed;
}

.paciente-nombre-modal {
    max-width: 600px;
}


@media (max-width: 991.98px) {

    .paciente-seccion,
    .form-seccion {
        margin-bottom: 1rem;
    }

}


/* ========================================================= */
/* TABLA */
/* ========================================================= */

.table > :not(caption) > * > * {
    padding: .85rem .75rem;
}

.table thead th {
    font-size: .8rem;
    font-weight: 700;
    color: #495057;
    text-transform: uppercase;
    letter-spacing: .02em;
    white-space: nowrap;
}

.table tbody td {
    font-size: .9rem;
}

.table-hover tbody tr:hover {
    background-color: rgba(13,110,253,.03);
}


/* ========================================================= */
/* PAGINACIÓN */
/* ========================================================= */

.pagination .page-link {
    border-radius: 8px;
    margin: 0 .15rem;
}


/* ========================================================= */
/* BOTONES */
/* ========================================================= */

.btn {
    border-radius: 8px;
}

.btn-group .btn {
    border-radius: 6px;
}

</style>


<script>

/* ========================================================= */
/* DATOS DE LOS CONTRATOS */
/* ========================================================= */

const contratosDatos = <?= json_encode(
    array_values($contratos ?? []),
    JSON_UNESCAPED_UNICODE |
    JSON_HEX_TAG |
    JSON_HEX_APOS |
    JSON_HEX_AMP |
    JSON_HEX_QUOT
) ?>;


/* ========================================================= */
/* REFERENCIAS DEL DOM */
/* ========================================================= */

const modalContratoTitulo =
    document.getElementById('modalContratoTitulo');

const modalContratoSubtitulo =
    document.getElementById('modalContratoSubtitulo');

const modalContratoIcono =
    document.getElementById('modalContratoIcono');

const formContratoModal =
    document.getElementById('formContratoModal');

const contratoNombre =
    document.getElementById('contratoNombre');

const contratoEmpresa =
    document.getElementById('contratoEmpresa');

const contratoVigencia =
    document.getElementById('contratoVigencia');

const contratoVigenciaTexto =
    document.getElementById('contratoVigenciaTexto');

const contratoFechaInicio =
    document.getElementById('contratoFechaInicio');

const contratoFechaFin =
    document.getElementById('contratoFechaFin');

const contratoEstado =
    document.getElementById('contratoEstado');

const btnGuardarContratoModal =
    document.getElementById('btnGuardarContratoModal');


/* ========================================================= */
/* TOM SELECT */
/* ========================================================= */

let tomSelectEmpresa = null;

function inicializarTomSelectEmpresa() {

    if (
        typeof TomSelect === 'undefined' ||
        !contratoEmpresa
    ) {
        return;
    }

    if (tomSelectEmpresa) {
        return;
    }

    tomSelectEmpresa = new TomSelect(
        contratoEmpresa,
        {
            create: false,
            allowEmptyOption: true,
            placeholder: 'Buscar empresa...',
            maxOptions: 500
        }
    );

}


/* ========================================================= */
/* NUEVO CONTRATO */
/* ========================================================= */

function abrirNuevoContrato() {

    if (!formContratoModal) {
        return;
    }


    formContratoModal.action =
        'index.php?controller=Contrato&action=guardar';


    modalContratoTitulo.textContent =
        'Nuevo contrato';

    modalContratoSubtitulo.textContent =
        'Registre la información del contrato';

    modalContratoIcono.innerHTML =
        '<i class="bi bi-file-earmark-plus"></i>';


    contratoVigencia.value =
        '<?= (int)$vigencia ?>';

    contratoVigenciaTexto.value =
        '<?= (int)$vigencia ?>';


    contratoNombre.value =
        '';

    contratoFechaInicio.value =
        '';

    contratoFechaFin.value =
        '';

    contratoEstado.value =
        'Activo';


    inicializarTomSelectEmpresa();


    if (tomSelectEmpresa) {

        tomSelectEmpresa.clear();

    } else {

        contratoEmpresa.value = '';

    }


    btnGuardarContratoModal.disabled =
        false;

    btnGuardarContratoModal.innerHTML =
        '<i class="bi bi-save me-1"></i> Guardar contrato';

}


/* ========================================================= */
/* EDITAR CONTRATO */
/* ========================================================= */

function abrirEditarContrato(id) {

    if (!formContratoModal) {
        return;
    }


    const contrato = contratosDatos.find(
        function(item) {

            return parseInt(
                item.id_contrato,
                10
            ) === parseInt(
                id,
                10
            );

        }
    );


    if (!contrato) {

        console.error(
            'No se encontró el contrato con ID:',
            id
        );

        return;

    }


    formContratoModal.action =
        'index.php?controller=Contrato&action=actualizar&id='
        + encodeURIComponent(
            contrato.id_contrato
        );


    modalContratoTitulo.textContent =
        'Editar contrato';

    modalContratoSubtitulo.textContent =
        'Actualice la información del contrato';

    modalContratoIcono.innerHTML =
        '<i class="bi bi-pencil-square"></i>';


    contratoVigencia.value =
        '<?= (int)$vigencia ?>';

    contratoVigenciaTexto.value =
        '<?= (int)$vigencia ?>';


    contratoNombre.value =
        contrato.nombre || '';


    contratoFechaInicio.value =
        contrato.fecha_inicio || '';


    contratoFechaFin.value =
        contrato.fecha_fin || '';


    contratoEstado.value =
        contrato.estado || 'Activo';


    inicializarTomSelectEmpresa();


    const empresaId =
        contrato.empresaId ||
        contrato.id_empresa ||
        '';


    if (tomSelectEmpresa) {

        tomSelectEmpresa.setValue(
            String(empresaId)
        );

    } else {

        contratoEmpresa.value =
            String(empresaId);

    }


    btnGuardarContratoModal.disabled =
        false;

    btnGuardarContratoModal.innerHTML =
        '<i class="bi bi-save me-1"></i> Actualizar contrato';

}


/* ========================================================= */
/* VALIDACIÓN */
/* ========================================================= */

if (formContratoModal) {

    formContratoModal.addEventListener(
        'submit',
        function(event) {

            const fechaInicio =
                contratoFechaInicio.value;

            const fechaFin =
                contratoFechaFin.value;


            if (
                fechaInicio &&
                fechaFin &&
                fechaFin < fechaInicio
            ) {

                event.preventDefault();

                alert(
                    'La fecha de finalización no puede ser anterior a la fecha de inicio.'
                );

                contratoFechaFin.focus();

                return;

            }


            btnGuardarContratoModal.disabled =
                true;

            btnGuardarContratoModal.innerHTML =
                '<span class="spinner-border spinner-border-sm me-1"></span> Guardando...';

        }
    );

}


/* ========================================================= */
/* ELIMINAR */
/* ========================================================= */

function eliminarContrato(id) {

    if (!id) {
        return;
    }


    const confirmar =
        confirm(
            '¿Está seguro de eliminar este contrato?\n\nEsta acción no se puede deshacer.'
        );


    if (!confirmar) {
        return;
    }


    document.getElementById(
        'eliminarContratoId'
    ).value = id;


    document.getElementById(
        'formEliminarContrato'
    ).submit();

}


/* ========================================================= */
/* INICIALIZACIÓN */
/* ========================================================= */

document.addEventListener(
    'DOMContentLoaded',
    function() {

        inicializarTomSelectEmpresa();

    }
);

</script>


<?php require_once __DIR__ . '/../layout/footer.php'; ?>