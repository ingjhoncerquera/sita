<?php
require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/navbar.php';

$facturas = $facturas ?? [];
$totalRegistros = (int)($totalRegistros ?? 0);
$pagina = max(1, (int)($pagina ?? 1));
$porPagina = max(1, (int)($porPagina ?? 20));
$buscar = trim((string)($buscar ?? ''));

$totalPaginas = max(1, (int)ceil($totalRegistros / $porPagina));

$inicio = $totalRegistros > 0
    ? (($pagina - 1) * $porPagina) + 1
    : 0;

$fin = $totalRegistros > 0
    ? min($pagina * $porPagina, $totalRegistros)
    : 0;

function estadoFacturaBadge($estado)
{
    $estado = trim((string)$estado);

    $clases = [
        'Pendiente_Emision' => 'bg-warning text-dark',
        'Factura_Emitida'   => 'bg-primary',
        'Pendiente_Pago'    => 'bg-warning text-dark',
        'Cobro'             => 'bg-info text-dark',
        'Pagado'            => 'bg-success',
        'Anulado'           => 'bg-danger'
    ];

    return $clases[$estado] ?? 'bg-secondary';
}

function nombreEstadoFactura($estado)
{
    $estado = trim((string)$estado);

    $nombres = [
        'Pendiente_Emision' => 'Pendiente emisión',
        'Factura_Emitida'   => 'Factura emitida',
        'Pendiente_Pago'    => 'Pendiente pago',
        'Cobro'             => 'Cobro',
        'Pagado'            => 'Pagado',
        'Anulado'           => 'Anulado'
    ];

    return $nombres[$estado] ?? str_replace('_', ' ', $estado);
}
?>

<div class="container-fluid py-4">

    <!-- ENCABEZADO -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

        <div>
            <div class="d-flex align-items-center gap-2 mb-1">

                <i class="bi bi-receipt fs-3 text-primary"></i>

                <div>
                    <h1 class="h3 mb-0 fw-bold">
                        Facturas
                    </h1>

                    <p class="text-muted mb-0">
                        Administración y consulta de facturas registradas por sede.
                    </p>
                </div>

            </div>
        </div>

        <div>
            <a href="index.php?controller=factura&action=crear"
               class="btn btn-primary">

                <i class="bi bi-plus-lg me-1"></i>
                Nueva factura

            </a>
        </div>

    </div>


    <!-- MENSAJE -->
    <?php if (!empty($_SESSION['mensaje'])): ?>

        <div class="alert alert-<?= e($_SESSION['tipo_mensaje'] ?? 'info') ?> alert-dismissible fade show"
             role="alert">

            <i class="bi bi-info-circle me-2"></i>

            <?= e($_SESSION['mensaje']) ?>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

        <?php
        unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']);
        ?>

    <?php endif; ?>


    <!-- LISTADO -->
    <div class="card border-0 shadow-sm">

        <!-- CABECERA -->
        <div class="card-header bg-white border-0 py-3">

            <div class="row align-items-center g-3">

                <!-- TITULO Y REGISTROS -->
                <div class="col-12 col-lg-4">

                    <h5 class="mb-1 fw-bold">
                        Listado de facturas
                    </h5>

                    <div class="text-muted small">

                        <?php if ($totalRegistros > 0): ?>

                            Mostrando
                            <strong><?= $inicio ?></strong>
                            a
                            <strong><?= $fin ?></strong>
                            de
                            <strong><?= $totalRegistros ?></strong>
                            facturas

                        <?php else: ?>

                            No hay facturas para mostrar

                        <?php endif; ?>

                    </div>

                </div>


                <!-- BUSCADOR -->
                <div class="col-12 col-lg-5">

                    <form method="GET" action="index.php">

                        <input type="hidden"
                               name="controller"
                               value="factura">

                        <input type="hidden"
                               name="action"
                               value="index">

                        <input type="hidden"
                               name="por_pagina"
                               value="<?= $porPagina ?>">

                        <div class="input-group">

                            <span class="input-group-text bg-white">
                                <i class="bi bi-search text-muted"></i>
                            </span>

                            <input type="text"
                                   name="buscar"
                                   class="form-control"
                                   value="<?= e($buscar) ?>"
                                   placeholder="Buscar factura, autorización, paciente, identificación, contrato o sede..."
                                   autocomplete="off">

                            <?php if ($buscar !== ''): ?>

                                <a href="index.php?controller=factura&action=index&por_pagina=<?= $porPagina ?>"
                                   class="btn btn-outline-secondary"
                                   title="Limpiar búsqueda">

                                    <i class="bi bi-x-lg"></i>

                                </a>

                            <?php endif; ?>

                            <button type="submit"
                                    class="btn btn-primary">

                                <i class="bi bi-search me-1"></i>
                                Buscar

                            </button>

                        </div>

                    </form>

                </div>


                <!-- REGISTROS POR PAGINA -->
                <div class="col-12 col-lg-3">

                    <div class="d-flex justify-content-lg-end align-items-center gap-2">

                        <label for="porPagina"
                               class="text-muted small mb-0">
                            Mostrar
                        </label>

                        <select id="porPagina"
                                class="form-select form-select-sm"
                                style="width: 90px;"
                                onchange="cambiarPorPagina(this.value)">

                            <?php foreach ([10, 20, 50, 100] as $cantidad): ?>

                                <option value="<?= $cantidad ?>"
                                    <?= $porPagina === $cantidad ? 'selected' : '' ?>>

                                    <?= $cantidad ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                </div>

            </div>

        </div>


        <!-- TABLA -->
        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th class="ps-4">Factura</th>

                            <th>Paciente</th>

                            <th>Identificación</th>

                            <th>Contrato</th>

                            <!-- NUEVA COLUMNA -->
                            <th>Sede</th>

                            <th>Fecha</th>

                            <th class="text-end">Total</th>

                            <th class="text-center">Estado</th>

                            <th class="text-center pe-4">Acciones</th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php if (!empty($facturas)): ?>

                            <?php foreach ($facturas as $factura): ?>

                                <?php
                                $idFactura = (int)($factura['id_factura'] ?? 0);
                                $estado = trim((string)($factura['estado'] ?? ''));
                                $sedeNombre = trim((string)($factura['sede_nombre'] ?? ''));
                                ?>

                                <tr>

                                    <!-- FACTURA -->
                                    <td class="ps-4">

                                        <div class="fw-bold">
                                            #<?= $idFactura ?>
                                        </div>

                                        <?php if (!empty($factura['autorizacion'])): ?>

                                            <small class="text-muted">
                                                <i class="bi bi-shield-check me-1"></i>
                                                Aut. <?= e($factura['autorizacion']) ?>
                                            </small>

                                        <?php endif; ?>

                                    </td>


                                    <!-- PACIENTE -->
                                    <td>

                                        <div class="fw-semibold">
                                            <?= e($factura['nombres'] ?? 'Sin nombre') ?>
                                        </div>

                                        <?php if (!empty($factura['telefono'])): ?>

                                            <small class="text-muted">
                                                <i class="bi bi-telephone me-1"></i>
                                                <?= e($factura['telefono']) ?>
                                            </small>

                                        <?php endif; ?>

                                    </td>


                                    <!-- IDENTIFICACION -->
                                    <td>

                                        <?php if (!empty($factura['identificacion'])): ?>

                                            <div class="fw-semibold">
                                                <?= e($factura['tipo_identificacion'] ?? '') ?>
                                                <?= e($factura['identificacion']) ?>
                                            </div>

                                        <?php else: ?>

                                            <span class="text-muted">-</span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- CONTRATO -->
                                    <td>

                                        <div class="fw-semibold">
                                            <?= e($factura['contrato_nombre'] ?? 'Sin contrato') ?>
                                        </div>

                                        <?php if (!empty($factura['empresa_nombre'])): ?>

                                            <small class="text-muted">
                                                <i class="bi bi-building me-1"></i>
                                                <?= e($factura['empresa_nombre']) ?>
                                            </small>

                                        <?php endif; ?>

                                    </td>


                                    <!-- SEDE QUE GENERÓ LA FACTURA -->
                                    <td>

                                        <?php if ($sedeNombre !== ''): ?>

                                            <span class="badge bg-light text-dark border">
                                                <i class="bi bi-geo-alt text-primary me-1"></i>
                                                <?= e($sedeNombre) ?>
                                            </span>

                                        <?php else: ?>

                                            <span class="text-muted small">
                                                Sede no identificada
                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- FECHA -->
                                    <td>

                                        <?php if (!empty($factura['fecha'])): ?>

                                            <div class="fw-semibold">
                                                <?= date('d/m/Y', strtotime($factura['fecha'])) ?>
                                            </div>

                                            <small class="text-muted">
                                                <?= date('H:i', strtotime($factura['fecha'])) ?>
                                            </small>

                                        <?php else: ?>

                                            <span class="text-muted">-</span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- TOTAL -->
                                    <td class="text-end">

                                        <span class="fw-bold">
                                            $<?= number_format(
                                                (float)($factura['total'] ?? 0),
                                                0,
                                                ',',
                                                '.'
                                            ) ?>
                                        </span>

                                    </td>


                                    <!-- ESTADO -->
                                    <td class="text-center">

                                        <span class="badge <?= estadoFacturaBadge($estado) ?>">
                                            <?= e(nombreEstadoFactura($estado)) ?>
                                        </span>

                                    </td>


                                    <!-- ACCIONES -->
                                    <td class="text-center pe-4">

                                        <div class="d-flex justify-content-center gap-1">

                                            <!-- EDITAR / CONTINUAR -->
                                            <?php if (
                                                $estado !== 'Pagado' &&
                                                $estado !== 'Anulado'
                                            ): ?>

                                                <a href="index.php?controller=factura&action=editar&id=<?= $idFactura ?>"
                                                   class="btn btn-sm btn-outline-primary"
                                                   title="Editar / revisar factura"
                                                   onclick="abrirModalEditarFactura(event, <?= $idFactura ?>)">

                                                    <i class="bi bi-pencil"></i>

                                                </a>

                                            <?php endif; ?>


                                            <!-- RECIBO -->
                                            <a href="index.php?controller=factura&action=recibo&id=<?= $idFactura ?>"
                                               class="btn btn-sm btn-outline-success"
                                               title="Ver recibo"
                                               target="_blank">

                                                <i class="bi bi-file-earmark-text"></i>

                                            </a>


                                            <!-- TERMINAR / MARCAR COMO PAGADO -->
                                            <?php if (
                                                $estado !== 'Pagado' &&
                                                $estado !== 'Anulado'
                                            ): ?>

                                                <form method="POST"
                                                      action="index.php?controller=factura&action=terminar"
                                                      class="d-inline formularioTerminarFactura">

                                                    <input type="hidden"
                                                           name="facturaId"
                                                           value="<?= $idFactura ?>">

                                                    <button type="button"
                                                            class="btn btn-sm btn-outline-success"
                                                            title="Terminar y marcar como Pagado"
                                                            onclick="abrirModalTerminarFactura(<?= $idFactura ?>)">

                                                        <i class="bi bi-check-circle"></i>

                                                    </button>

                                                </form>

                                            <?php endif; ?>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>

                                <!-- 9 COLUMNAS: SE AGREGÓ SEDE -->
                                <td colspan="9">

                                    <?php if ($buscar !== ''): ?>

                                        <div class="text-center py-5">

                                            <i class="bi bi-search text-muted"
                                               style="font-size: 3rem;"></i>

                                            <h5 class="mt-3 fw-semibold">
                                                No se encontraron facturas
                                            </h5>

                                            <p class="text-muted mb-3">
                                                No hay resultados para:
                                                <strong><?= e($buscar) ?></strong>
                                            </p>

                                            <a href="index.php?controller=factura&action=index"
                                               class="btn btn-outline-secondary">

                                                <i class="bi bi-x-lg me-1"></i>
                                                Limpiar búsqueda

                                            </a>

                                        </div>

                                    <?php else: ?>

                                        <div class="text-center py-5">

                                            <i class="bi bi-receipt text-muted"
                                               style="font-size: 3rem;"></i>

                                            <h5 class="mt-3 fw-semibold">
                                                No hay facturas registradas
                                            </h5>

                                            <p class="text-muted mb-3">
                                                Comience creando la primera factura.
                                            </p>

                                            <a href="index.php?controller=factura&action=crear"
                                               class="btn btn-primary">

                                                <i class="bi bi-plus-lg me-1"></i>
                                                Nueva factura

                                            </a>

                                        </div>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>


        <!-- PAGINACION -->
        <?php if ($totalPaginas > 1): ?>

            <div class="card-footer bg-white border-0 py-3">

                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">

                    <div class="text-muted small">
                        Página
                        <strong><?= $pagina ?></strong>
                        de
                        <strong><?= $totalPaginas ?></strong>
                    </div>

                    <nav aria-label="Paginación de facturas">

                        <ul class="pagination pagination-sm mb-0">

                            <!-- PRIMERA -->
                            <li class="page-item <?= $pagina <= 1 ? 'disabled' : '' ?>">

                                <a class="page-link"
                                   href="<?= $pagina > 1
                                       ? 'index.php?controller=factura&action=index&pagina=1&por_pagina=' . $porPagina . '&buscar=' . urlencode($buscar)
                                       : '#' ?>">

                                    <i class="bi bi-chevron-double-left"></i>

                                </a>

                            </li>


                            <!-- ANTERIOR -->
                            <li class="page-item <?= $pagina <= 1 ? 'disabled' : '' ?>">

                                <a class="page-link"
                                   href="<?= $pagina > 1
                                       ? 'index.php?controller=factura&action=index&pagina=' . ($pagina - 1) . '&por_pagina=' . $porPagina . '&buscar=' . urlencode($buscar)
                                       : '#' ?>">

                                    <i class="bi bi-chevron-left"></i>

                                </a>

                            </li>


                            <?php
                            $inicioPagina = max(1, $pagina - 2);
                            $finPagina = min($totalPaginas, $pagina + 2);
                            ?>

                            <?php if ($inicioPagina > 1): ?>

                                <li class="page-item">

                                    <a class="page-link"
                                       href="index.php?controller=factura&action=index&pagina=1&por_pagina=<?= $porPagina ?>&buscar=<?= urlencode($buscar) ?>">
                                        1
                                    </a>

                                </li>

                                <?php if ($inicioPagina > 2): ?>

                                    <li class="page-item disabled">
                                        <span class="page-link">...</span>
                                    </li>

                                <?php endif; ?>

                            <?php endif; ?>


                            <!-- PAGINAS -->
                            <?php for ($i = $inicioPagina; $i <= $finPagina; $i++): ?>

                                <li class="page-item <?= $i === $pagina ? 'active' : '' ?>">

                                    <a class="page-link"
                                       href="index.php?controller=factura&action=index&pagina=<?= $i ?>&por_pagina=<?= $porPagina ?>&buscar=<?= urlencode($buscar) ?>">
                                        <?= $i ?>
                                    </a>

                                </li>

                            <?php endfor; ?>


                            <?php if ($finPagina < $totalPaginas): ?>

                                <?php if ($finPagina < $totalPaginas - 1): ?>

                                    <li class="page-item disabled">
                                        <span class="page-link">...</span>
                                    </li>

                                <?php endif; ?>

                                <li class="page-item">

                                    <a class="page-link"
                                       href="index.php?controller=factura&action=index&pagina=<?= $totalPaginas ?>&por_pagina=<?= $porPagina ?>&buscar=<?= urlencode($buscar) ?>">
                                        <?= $totalPaginas ?>
                                    </a>

                                </li>

                            <?php endif; ?>


                            <!-- SIGUIENTE -->
                            <li class="page-item <?= $pagina >= $totalPaginas ? 'disabled' : '' ?>">

                                <a class="page-link"
                                   href="<?= $pagina < $totalPaginas
                                       ? 'index.php?controller=factura&action=index&pagina=' . ($pagina + 1) . '&por_pagina=' . $porPagina . '&buscar=' . urlencode($buscar)
                                       : '#' ?>">

                                    <i class="bi bi-chevron-right"></i>

                                </a>

                            </li>


                            <!-- ULTIMA -->
                            <li class="page-item <?= $pagina >= $totalPaginas ? 'disabled' : '' ?>">

                                <a class="page-link"
                                   href="<?= $pagina < $totalPaginas
                                       ? 'index.php?controller=factura&action=index&pagina=' . $totalPaginas . '&por_pagina=' . $porPagina . '&buscar=' . urlencode($buscar)
                                       : '#' ?>">

                                    <i class="bi bi-chevron-double-right"></i>

                                </a>

                            </li>

                        </ul>

                    </nav>

                </div>

            </div>

        <?php endif; ?>

    </div>

</div>


<!-- ========================================================= -->
<!-- MODAL CONFIRMAR FACTURA -->
<!-- ========================================================= -->

<div class="modal fade"
     id="modalTerminarFactura"
     tabindex="-1"
     aria-labelledby="modalTerminarFacturaLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow-lg">

            <div class="modal-header border-0 pb-0">

                <div class="d-flex align-items-center gap-3">

                    <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center"
                         style="width: 48px; height: 48px;">

                        <i class="bi bi-check-circle-fill fs-4"></i>

                    </div>

                    <div>

                        <h5 class="modal-title fw-bold mb-0"
                            id="modalTerminarFacturaLabel">
                            Confirmar factura
                        </h5>

                        <small class="text-muted">
                            Cambio de estado
                        </small>

                    </div>

                </div>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar">
                </button>

            </div>


            <div class="modal-body py-4">

                <p class="mb-3 text-center">
                    ¿Está seguro de que desea terminar la
                    <strong>
                        factura #<span id="numeroFacturaModal"></span>
                    </strong>?
                </p>

                <div class="alert alert-light border mb-0">

                    <div class="d-flex align-items-start gap-2">

                        <i class="bi bi-info-circle text-primary mt-1"></i>

                        <div class="small">
                            La factura cambiará su estado a
                            <strong class="text-success">Pagado</strong>.

                            <br>

                            Si necesita corregir algún dato, puede cancelar
                            y seleccionar primero <strong>Editar</strong>.
                        </div>

                    </div>

                </div>

            </div>


            <div class="modal-footer border-0 pt-0">

                <button type="button"
                        class="btn btn-light border"
                        data-bs-dismiss="modal">

                    <i class="bi bi-x-lg me-1"></i>
                    Cancelar

                </button>

                <button type="button"
                        class="btn btn-success"
                        id="btnConfirmarTerminarFactura">

                    <i class="bi bi-check-circle me-1"></i>
                    Sí, marcar como Pagado

                </button>

            </div>

        </div>

    </div>

</div>


<!-- ========================================================= -->
<!-- MODAL CONFIRMAR EDICION -->
<!-- ========================================================= -->

<div class="modal fade"
     id="modalEditarFactura"
     tabindex="-1"
     aria-labelledby="modalEditarFacturaLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow-lg">

            <div class="modal-header border-0 pb-0">

                <div class="d-flex align-items-center gap-3">

                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center"
                         style="width: 48px; height: 48px;">

                        <i class="bi bi-pencil-square fs-4"></i>

                    </div>

                    <div>

                        <h5 class="modal-title fw-bold mb-0"
                            id="modalEditarFacturaLabel">
                            Editar factura
                        </h5>

                        <small class="text-muted">
                            Revisión de información
                        </small>

                    </div>

                </div>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar">
                </button>

            </div>


            <div class="modal-body py-4">

                <p class="mb-3 text-center">
                    ¿Está seguro de que desea editar la
                    <strong>
                        factura #<span id="numeroFacturaEditarModal"></span>
                    </strong>?
                </p>

                <div class="alert alert-light border mb-0">

                    <div class="d-flex align-items-start gap-2">

                        <i class="bi bi-info-circle text-primary mt-1"></i>

                        <div class="small">
                            Podrá revisar y corregir los datos de la factura
                            antes de finalizarla.

                            <br>

                            Recuerde verificar el paciente, contrato,
                            procedimientos, cantidades y valores.
                        </div>

                    </div>

                </div>

            </div>


            <div class="modal-footer border-0 pt-0">

                <button type="button"
                        class="btn btn-light border"
                        data-bs-dismiss="modal">

                    <i class="bi bi-x-lg me-1"></i>
                    Cancelar

                </button>

                <button type="button"
                        class="btn btn-primary"
                        id="btnConfirmarEditarFactura">

                    <i class="bi bi-pencil-square me-1"></i>
                    Sí, editar factura

                </button>

            </div>

        </div>

    </div>

</div>


<script>
function cambiarPorPagina(valor)
{
    const url = new URL(window.location.href);

    url.searchParams.set('controller', 'factura');
    url.searchParams.set('action', 'index');
    url.searchParams.set('por_pagina', valor);
    url.searchParams.set('pagina', '1');

    window.location.href = url.toString();
}


/*
 * =========================================================
 * CONFIRMAR TERMINAR FACTURA
 * =========================================================
 */

let formularioFacturaSeleccionado = null;

function abrirModalTerminarFactura(idFactura)
{
    const formularios = document.querySelectorAll(
        '.formularioTerminarFactura'
    );

    formularioFacturaSeleccionado = null;

    formularios.forEach(function(formulario)
    {
        const input = formulario.querySelector(
            'input[name="facturaId"]'
        );

        if (
            input &&
            parseInt(input.value, 10) === parseInt(idFactura, 10)
        ) {
            formularioFacturaSeleccionado = formulario;
        }
    });

    document.getElementById(
        'numeroFacturaModal'
    ).textContent = idFactura;

    const modalElemento = document.getElementById(
        'modalTerminarFactura'
    );

    const modal = bootstrap.Modal.getOrCreateInstance(
        modalElemento
    );

    modal.show();
}


document.getElementById(
    'btnConfirmarTerminarFactura'
).addEventListener(
    'click',
    function()
    {
        if (!formularioFacturaSeleccionado) {
            return;
        }

        const boton = this;

        boton.disabled = true;

        boton.innerHTML =
            '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>' +
            ' Procesando...';

        formularioFacturaSeleccionado.submit();
    }
);


/*
 * =========================================================
 * CONFIRMAR EDICION DE FACTURA
 * =========================================================
 */

let urlFacturaEditarSeleccionada = null;

function abrirModalEditarFactura(event, idFactura)
{
    event.preventDefault();

    urlFacturaEditarSeleccionada =
        'index.php?controller=factura&action=editar&id=' +
        encodeURIComponent(idFactura);

    document.getElementById(
        'numeroFacturaEditarModal'
    ).textContent = idFactura;

    const modalElemento = document.getElementById(
        'modalEditarFactura'
    );

    const modal = bootstrap.Modal.getOrCreateInstance(
        modalElemento
    );

    modal.show();
}


document.getElementById(
    'btnConfirmarEditarFactura'
).addEventListener(
    'click',
    function()
    {
        if (!urlFacturaEditarSeleccionada) {
            return;
        }

        const boton = this;

        boton.disabled = true;

        boton.innerHTML =
            '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>' +
            ' Abriendo...';

        window.location.href = urlFacturaEditarSeleccionada;
    }
);
</script>


<?php
require_once __DIR__ . '/../layout/footer.php';
?>
