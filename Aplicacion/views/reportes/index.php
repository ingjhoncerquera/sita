<?php

if (!function_exists('e')) {
    function e($valor): string
    {
        return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
    }
}

$seccion = $seccion ?? 'resultados';
$desde = $desde ?? date('Y-m-01');
$hasta = $hasta ?? date('Y-m-d');
$empresa = (int)($empresa ?? 0);
$contrato = (int)($contrato ?? 0);
$empresas = $empresas ?? [];
$contratos = $contratos ?? [];
$resultados = $resultados ?? [];
$facturas = $facturas ?? [];
$resumenEmpresas = $resumenEmpresas ?? [];
$resumenGeneral = $resumenGeneral ?? [];

function reporteQuery(array $extra = []): string
{
    $base = $_GET;

    foreach ($extra as $clave => $valor) {
        $base[$clave] = $valor;
    }

    return http_build_query($base);
}

$totalFacturado = (float)($resumenGeneral['total_facturado'] ?? 0);
$totalPagado = (float)($resumenGeneral['total_pagado'] ?? 0);
$totalPendiente = (float)($resumenGeneral['total_pendiente'] ?? 0);
$totalFacturas = (int)($resumenGeneral['total_facturas'] ?? 0);
$totalPacientes = (int)($resumenGeneral['total_pacientes'] ?? 0);
$totalExamenes = (int)($resumenGeneral['total_examenes'] ?? 0);
$totalEmpresas = (int)($resumenGeneral['total_empresas'] ?? 0);

require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/navbar.php';
?>

<div class="container-fluid py-4 px-3 px-lg-4">

    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h1 class="fw-bold mb-1">Reportes</h1>
            <p class="text-muted mb-0">
                Información operativa, resultados de laboratorio y facturación por empresa.
            </p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <a
                href="index.php?controller=Reporte&action=index&seccion=resultados"
                class="btn <?= $seccion === 'resultados' ? 'btn-primary' : 'btn-outline-primary' ?>"
            >
                <i class="bi bi-clipboard2-pulse me-1"></i>
                Resultados
            </a>

            <a
                href="index.php?controller=Reporte&action=index&seccion=facturacion"
                class="btn <?= $seccion === 'facturacion' ? 'btn-success' : 'btn-outline-success' ?>"
            >
                <i class="bi bi-cash-stack me-1"></i>
                Facturación
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Facturado en período</div>
                    <div class="fs-4 fw-bold text-primary">
                        $<?= number_format($totalFacturado, 0, ',', '.') ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Facturas</div>
                    <div class="fs-4 fw-bold">
                        <?= number_format($totalFacturas, 0, ',', '.') ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Pacientes</div>
                    <div class="fs-4 fw-bold">
                        <?= number_format($totalPacientes, 0, ',', '.') ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Exámenes</div>
                    <div class="fs-4 fw-bold">
                        <?= number_format($totalExamenes, 0, ',', '.') ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="get" action="index.php" class="row g-3">
                <input type="hidden" name="controller" value="Reporte">
                <input type="hidden" name="action" value="index">
                <input type="hidden" name="seccion" value="<?= e($seccion) ?>">

                <div class="col-md-2">
                    <label class="form-label fw-semibold">Desde</label>
                    <input type="date" name="desde" class="form-control" value="<?= e($desde) ?>">
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-semibold">Hasta</label>
                    <input type="date" name="hasta" class="form-control" value="<?= e($hasta) ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Empresa</label>

                    <div class="searchable-select" data-searchable-select="empresa">
                        <input type="hidden" name="empresa" id="empresaSeleccionada" value="<?= (int)$empresa ?>">

                        <button
                            type="button"
                            class="form-select text-start searchable-select-toggle"
                            id="empresaToggle"
                            aria-expanded="false"
                        >
                            <span class="searchable-select-value">Todas las empresas</span>
                        </button>

                        <div class="searchable-select-menu" id="empresaMenu">
                            <div class="p-2 border-bottom bg-white">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white">
                                        <i class="bi bi-search"></i>
                                    </span>
                                    <input
                                        type="search"
                                        class="form-control searchable-select-search"
                                        id="buscarEmpresa"
                                        placeholder="Buscar empresa..."
                                        autocomplete="off"
                                    >
                                </div>
                            </div>

                            <div class="searchable-select-options" id="empresaOpciones">
                                <button type="button" class="searchable-option <?= $empresa === 0 ? 'active' : '' ?>" data-value="0" data-text="Todas las empresas">
                                    Todas las empresas
                                </button>
                                <?php foreach ($empresas as $item): ?>
                                    <button
                                        type="button"
                                        class="searchable-option <?= $empresa === (int)$item['id_empresa'] ? 'active' : '' ?>"
                                        data-value="<?= (int)$item['id_empresa'] ?>"
                                        data-text="<?= e($item['nombre']) ?>"
                                    >
                                        <?= e($item['nombre']) ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Contrato</label>

                    <div class="searchable-select" data-searchable-select="contrato">
                        <input type="hidden" name="contrato" id="contratoSeleccionado" value="<?= (int)$contrato ?>">

                        <button
                            type="button"
                            class="form-select text-start searchable-select-toggle"
                            id="contratoToggle"
                            aria-expanded="false"
                        >
                            <span class="searchable-select-value">Todos los contratos</span>
                        </button>

                        <div class="searchable-select-menu" id="contratoMenu">
                            <div class="p-2 border-bottom bg-white">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white">
                                        <i class="bi bi-search"></i>
                                    </span>
                                    <input
                                        type="search"
                                        class="form-control searchable-select-search"
                                        id="buscarContrato"
                                        placeholder="Buscar contrato..."
                                        autocomplete="off"
                                    >
                                </div>
                            </div>

                            <div class="searchable-select-options" id="contratoOpciones">
                                <button
                                    type="button"
                                    class="searchable-option <?= $contrato === 0 ? 'active' : '' ?>"
                                    data-value="0"
                                    data-empresa="0"
                                    data-text="Todos los contratos"
                                >
                                    Todos los contratos
                                </button>
                                <?php foreach ($contratos as $item): ?>
                                    <?php
                                    $empresaContrato = (int)(
                                        $item['empresaId']
                                        ?? $item['empresa_id']
                                        ?? $item['id_empresa']
                                        ?? 0
                                    );
                                    $textoContrato = trim(
                                        ($item['nombre'] ?? '') .
                                        ' ' .
                                        ($item['empresa_nombre'] ?? '')
                                    );
                                    ?>
                                    <button
                                        type="button"
                                        class="searchable-option <?= $contrato === (int)$item['id_contrato'] ? 'active' : '' ?>"
                                        data-value="<?= (int)$item['id_contrato'] ?>"
                                        data-empresa="<?= $empresaContrato ?>"
                                        data-text="<?= e($textoContrato) ?>"
                                    >
                                        <?= e($item['nombre']) ?>
                                        <?php if (!empty($item['empresa_nombre'])): ?>
                                            <span class="text-muted"> — <?= e($item['empresa_nombre']) ?></span>
                                        <?php endif; ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <div id="mensajeContratos" class="form-text"></div>
                </div>

                <?php if ($seccion === 'resultados'): ?>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Paciente</label>
                        <input type="text" name="paciente" class="form-control" value="<?= e($_GET['paciente'] ?? '') ?>" placeholder="Cédula o nombre">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Autorización</label>
                        <input type="text" name="autorizacion" class="form-control" value="<?= e($_GET['autorizacion'] ?? '') ?>">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">CUPS / examen</label>
                        <input type="text" name="cups" class="form-control" value="<?= e($_GET['cups'] ?? '') ?>" placeholder="Código o nombre">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Estado resultado</label>
                        <select name="estado_resultado" class="form-select">
                            <option value="">Todos</option>
                            <option value="Finalizado" <?= ($_GET['estado_resultado'] ?? '') === 'Finalizado' ? 'selected' : '' ?>>Finalizado</option>
                            <option value="Pendiente" <?= ($_GET['estado_resultado'] ?? '') === 'Pendiente' ? 'selected' : '' ?>>Pendiente</option>
                        </select>
                    </div>
                <?php else: ?>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Factura / autorización</label>
                        <input type="text" name="factura" class="form-control" value="<?= e($_GET['factura'] ?? '') ?>">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Estado factura</label>
                        <select name="estado_factura" class="form-select">
                            <option value="">Todos</option>
                            <option value="Pendiente_Emision" <?= ($_GET['estado_factura'] ?? '') === 'Pendiente_Emision' ? 'selected' : '' ?>>Pendiente emisión</option>
                            <option value="Factura_Emitida" <?= ($_GET['estado_factura'] ?? '') === 'Factura_Emitida' ? 'selected' : '' ?>>Factura emitida</option>
                            <option value="Pendiente_Pago" <?= ($_GET['estado_factura'] ?? '') === 'Pendiente_Pago' ? 'selected' : '' ?>>Pendiente pago</option>
                            <option value="Cobro" <?= ($_GET['estado_factura'] ?? '') === 'Cobro' ? 'selected' : '' ?>>Cobro</option>
                            <option value="Pagado" <?= ($_GET['estado_factura'] ?? '') === 'Pagado' ? 'selected' : '' ?>>Pagado</option>
                        </select>
                    </div>
                <?php endif; ?>

                <div class="col-12 d-flex gap-2 flex-wrap">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>
                        Consultar
                    </button>

                    <a href="index.php?controller=Reporte&action=index&seccion=<?= e($seccion) ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Limpiar
                    </a>

                    <?php if ($seccion === 'resultados'): ?>
                        <a href="index.php?controller=Reporte&action=exportarResultados&<?= e(reporteQuery(['action' => 'exportarResultados'])) ?>" class="btn btn-success">
                            <i class="bi bi-file-earmark-excel me-1"></i>
                            Exportar resultados a Excel
                        </a>
                    <?php else: ?>
                        <a href="index.php?controller=Reporte&action=exportarFacturacion&<?= e(reporteQuery(['action' => 'exportarFacturacion'])) ?>" class="btn btn-success">
                            <i class="bi bi-file-earmark-excel me-1"></i>
                            Exportar facturación a Excel
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <?php if ($seccion === 'resultados'): ?>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                    <div>
                        <h5 class="fw-bold mb-1">Resultados de laboratorio</h5>
                        <div class="text-muted small">
                            <?= number_format(count($resultados), 0, ',', '.') ?> registros encontrados.
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size:13px;">
                        <thead class="table-light">
                            <tr>
                                <th>Fecha</th>
                                <th>Empresa</th>
                                <th>Contrato</th>
                                <th>Paciente</th>
                                <th>Factura</th>
                                <th>Autorización</th>
                                <th>CUPS</th>
                                <th>Examen</th>
                                <th>Parámetro</th>
                                <th>Resultado</th>
                                <th>Unidad</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$resultados): ?>
                                <tr>
                                    <td colspan="12" class="text-center text-muted py-5">
                                        No se encontraron resultados con los filtros seleccionados.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($resultados as $fila): ?>
                                    <tr>
                                        <td><?= e($fila['fecha_factura'] ?? '') ?></td>
                                        <td>
                                            <strong><?= e($fila['empresa_nombre'] ?? 'SIN EMPRESA') ?></strong><br>
                                            <small class="text-muted">NIT <?= e($fila['empresa_nit'] ?? '') ?></small>
                                        </td>
                                        <td><?= e($fila['contrato_nombre'] ?? '') ?></td>
                                        <td>
                                            <strong><?= e($fila['paciente_nombres'] ?? '') ?></strong><br>
                                            <small class="text-muted">
                                                <?= e($fila['tipo_identificacion'] ?? '') ?> <?= e($fila['identificacion'] ?? '') ?>
                                            </small>
                                        </td>
                                        <td>#<?= e($fila['id_factura'] ?? '') ?></td>
                                        <td><?= e($fila['autorizacion'] ?? '') ?></td>
                                        <td><?= e($fila['cups_codigo'] ?? '') ?></td>
                                        <td><?= e($fila['cups_nombre'] ?? '') ?></td>
                                        <td><?= e($fila['parametro_nombre'] ?? '') ?></td>
                                        <td><strong><?= e($fila['resultado'] ?? '') ?></strong></td>
                                        <td><?= e($fila['parametro_unidad'] ?? '') ?></td>
                                        <td>
                                            <span class="badge <?= ($fila['estado_resultado'] ?? '') === 'Finalizado' ? 'bg-success' : 'bg-warning text-dark' ?>">
                                                <?= e($fila['estado_resultado'] ?? '') ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    <?php else: ?>

        <div class="row g-4 mb-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h5 class="fw-bold mb-1">Facturación por empresa</h5>
                        <div class="text-muted small">
                            Total facturado entre <?= e($desde) ?> y <?= e($hasta) ?>.
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Empresa</th>
                                        <th class="text-center">Facturas</th>
                                        <th class="text-center">Pacientes</th>
                                        <th class="text-center">Exámenes</th>
                                        <th class="text-end">Facturado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!$resumenEmpresas): ?>
                                        <tr><td colspan="5" class="text-center text-muted py-4">No hay información para el período.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($resumenEmpresas as $fila): ?>
                                            <tr>
                                                <td>
                                                    <strong><?= e($fila['empresa_nombre']) ?></strong><br>
                                                    <small class="text-muted"><?= e($fila['empresa_nit']) ?></small>
                                                </td>
                                                <td class="text-center"><?= number_format((int)$fila['total_facturas'], 0, ',', '.') ?></td>
                                                <td class="text-center"><?= number_format((int)$fila['total_pacientes'], 0, ',', '.') ?></td>
                                                <td class="text-center"><?= number_format((int)$fila['total_examenes'], 0, ',', '.') ?></td>
                                                <td class="text-end fw-bold">$<?= number_format((float)$fila['total_facturado'], 0, ',', '.') ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Estado de cartera</h5>

                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span>Facturado</span>
                            <strong>$<?= number_format($totalFacturado, 0, ',', '.') ?></strong>
                        </div>

                        <div class="d-flex justify-content-between border-bottom py-2 text-success">
                            <span>Pagado</span>
                            <strong>$<?= number_format($totalPagado, 0, ',', '.') ?></strong>
                        </div>

                        <div class="d-flex justify-content-between py-2 text-danger">
                            <span>Pendiente</span>
                            <strong>$<?= number_format($totalPendiente, 0, ',', '.') ?></strong>
                        </div>

                        <div class="mt-4 small text-muted">
                            Empresas: <?= number_format($totalEmpresas, 0, ',', '.') ?> ·
                            Facturas: <?= number_format($totalFacturas, 0, ',', '.') ?> ·
                            Exámenes: <?= number_format($totalExamenes, 0, ',', '.') ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-1">Detalle de facturas</h5>
                <div class="text-muted small"><?= number_format(count($facturas), 0, ',', '.') ?> facturas encontradas.</div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size:13px;">
                        <thead class="table-light">
                            <tr>
                                <th>Factura</th>
                                <th>Fecha</th>
                                <th>Empresa</th>
                                <th>Contrato</th>
                                <th>Paciente</th>
                                <th class="text-center">Exámenes</th>
                                <th>Estado</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$facturas): ?>
                                <tr><td colspan="8" class="text-center text-muted py-5">No se encontraron facturas con los filtros seleccionados.</td></tr>
                            <?php else: ?>
                                <?php foreach ($facturas as $fila): ?>
                                    <tr>
                                        <td class="fw-bold">#<?= e($fila['id_factura']) ?></td>
                                        <td><?= e($fila['fecha']) ?></td>
                                        <td><?= e($fila['empresa_nombre'] ?? 'SIN EMPRESA') ?></td>
                                        <td><?= e($fila['contrato_nombre'] ?? '') ?></td>
                                        <td>
                                            <?= e($fila['paciente_nombres'] ?? '') ?><br>
                                            <small class="text-muted"><?= e($fila['identificacion'] ?? '') ?></small>
                                        </td>
                                        <td class="text-center"><?= number_format((int)$fila['cantidad_examenes'], 0, ',', '.') ?></td>
                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                <?= e($fila['estado']) ?>
                                            </span>
                                        </td>
                                        <td class="text-end fw-bold">$<?= number_format((float)$fila['total'], 0, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    <?php endif; ?>
</div>


<style>
.searchable-select {
    position: relative;
    width: 100%;
}

.searchable-select-toggle {
    width: 100%;
    min-height: 38px;
    padding-right: 2.5rem;
    position: relative;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    background-color: #fff;
}

.searchable-select-toggle::after {
    position: absolute;
    right: 0.9rem;
    top: 50%;
    transform: translateY(-50%);
}

.searchable-select-toggle.open {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
}

.searchable-select-menu {
    display: none;
    position: absolute;
    z-index: 1080;
    top: calc(100% + 3px);
    left: 0;
    width: 100%;
    background: #fff;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    overflow: hidden;
}

.searchable-select-menu.open {
    display: block;
}

.searchable-select-options {
    max-height: 260px;
    overflow-y: auto;
    padding: 0.25rem 0;
}

.searchable-option {
    display: block;
    width: 100%;
    border: 0;
    background: #fff;
    color: #212529;
    text-align: left;
    padding: 0.55rem 0.75rem;
    font-size: 0.9rem;
    cursor: pointer;
}

.searchable-option:hover,
.searchable-option.active {
    background: #e9f2ff;
    color: #0d6efd;
}

.searchable-option.d-none {
    display: none !important;
}

.searchable-select-search:focus {
    box-shadow: none;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const empresaSelect = {
        wrapper: document.querySelector('[data-searchable-select="empresa"]'),
        input: document.getElementById('empresaSeleccionada'),
        toggle: document.getElementById('empresaToggle'),
        menu: document.getElementById('empresaMenu'),
        search: document.getElementById('buscarEmpresa'),
        options: document.getElementById('empresaOpciones'),
        valueText: document.querySelector('[data-searchable-select="empresa"] .searchable-select-value')
    };

    const contratoSelect = {
        wrapper: document.querySelector('[data-searchable-select="contrato"]'),
        input: document.getElementById('contratoSeleccionado'),
        toggle: document.getElementById('contratoToggle'),
        menu: document.getElementById('contratoMenu'),
        search: document.getElementById('buscarContrato'),
        options: document.getElementById('contratoOpciones'),
        valueText: document.querySelector('[data-searchable-select="contrato"] .searchable-select-value')
    };

    if (!empresaSelect.wrapper || !contratoSelect.wrapper) {
        return;
    }

    function normalizar(texto) {
        return (texto || '')
            .toString()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .trim();
    }

    function cerrarTodos(excepto) {
        [empresaSelect, contratoSelect].forEach(function (control) {
            if (control !== excepto) {
                control.menu.classList.remove('open');
                control.toggle.classList.remove('open');
                control.toggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    function abrirCerrar(control) {
        const abierto = control.menu.classList.contains('open');

        cerrarTodos(control);

        if (abierto) {
            control.menu.classList.remove('open');
            control.toggle.classList.remove('open');
            control.toggle.setAttribute('aria-expanded', 'false');
        } else {
            control.menu.classList.add('open');
            control.toggle.classList.add('open');
            control.toggle.setAttribute('aria-expanded', 'true');

            setTimeout(function () {
                control.search.focus();
                control.search.select();
            }, 0);
        }
    }

    function actualizarTexto(control) {
        const valor = control.input.value || '0';
        const opcion = Array.from(control.options.querySelectorAll('.searchable-option')).find(function (item) {
            return item.dataset.value === valor;
        });

        if (opcion) {
            control.valueText.textContent = opcion.dataset.text || opcion.textContent.trim();
        }
    }

    function filtrarOpciones(control, termino) {
        const texto = normalizar(termino);
        let visibles = 0;

        Array.from(control.options.querySelectorAll('.searchable-option')).forEach(function (opcion) {
            const esTodos = opcion.dataset.value === '0';
            const coincide = esTodos || normalizar(opcion.dataset.text || opcion.textContent).includes(texto);

            if (coincide) {
                opcion.classList.remove('d-none');
                visibles++;
            } else {
                opcion.classList.add('d-none');
            }
        });

        return visibles;
    }

    function seleccionarEmpresa(valor, texto) {
        empresaSelect.input.value = valor;
        empresaSelect.valueText.textContent = texto;

        Array.from(empresaSelect.options.querySelectorAll('.searchable-option')).forEach(function (opcion) {
            opcion.classList.toggle('active', opcion.dataset.value === valor);
        });

        empresaSelect.menu.classList.remove('open');
        empresaSelect.toggle.classList.remove('open');
        empresaSelect.toggle.setAttribute('aria-expanded', 'false');

        empresaSelect.search.value = '';
        filtrarOpciones(empresaSelect, '');

        contratoSelect.search.value = '';
        filtrarContratos();
    }

    function seleccionarContrato(valor, texto) {
        contratoSelect.input.value = valor;
        contratoSelect.valueText.textContent = texto;

        Array.from(contratoSelect.options.querySelectorAll('.searchable-option')).forEach(function (opcion) {
            opcion.classList.toggle('active', opcion.dataset.value === valor);
        });

        contratoSelect.menu.classList.remove('open');
        contratoSelect.toggle.classList.remove('open');
        contratoSelect.toggle.setAttribute('aria-expanded', 'false');

        contratoSelect.search.value = '';
        filtrarContratos();
    }

    function filtrarContratos() {
        const empresaId = empresaSelect.input.value || '0';
        const termino = normalizar(contratoSelect.search.value);
        const opciones = Array.from(contratoSelect.options.querySelectorAll('.searchable-option'));
        const valorActual = contratoSelect.input.value || '0';
        let visibles = 0;
        let actualVisible = valorActual === '0';

        opciones.forEach(function (opcion) {
            const valor = opcion.dataset.value || '0';

            if (valor === '0') {
                opcion.classList.remove('d-none');
                return;
            }

            const empresaOpcion = opcion.dataset.empresa || '0';
            const coincideEmpresa = empresaId === '0' || empresaOpcion === empresaId;
            const coincideBusqueda = termino === '' || normalizar(opcion.dataset.text || opcion.textContent).includes(termino);
            const visible = coincideEmpresa && coincideBusqueda;

            opcion.classList.toggle('d-none', !visible);

            if (visible) {
                visibles++;
                if (valor === valorActual) {
                    actualVisible = true;
                }
            }
        });

        if (!actualVisible) {
            contratoSelect.input.value = '0';
            actualizarTexto(contratoSelect);

            opciones.forEach(function (opcion) {
                opcion.classList.toggle('active', opcion.dataset.value === '0');
            });
        }

        const mensaje = document.getElementById('mensajeContratos');
        if (mensaje) {
            if (empresaId === '0') {
                mensaje.textContent = visibles + ' contratos disponibles.';
            } else if (visibles === 0) {
                mensaje.textContent = 'Esta empresa no tiene contratos disponibles.';
            } else {
                mensaje.textContent = visibles + ' contratos de la empresa seleccionada.';
            }
        }
    }

    empresaSelect.toggle.addEventListener('click', function () {
        abrirCerrar(empresaSelect);
    });

    contratoSelect.toggle.addEventListener('click', function () {
        abrirCerrar(contratoSelect);
    });

    empresaSelect.search.addEventListener('input', function () {
        filtrarOpciones(empresaSelect, this.value);
    });

    contratoSelect.search.addEventListener('input', function () {
        filtrarContratos();
    });

    empresaSelect.options.addEventListener('click', function (event) {
        const opcion = event.target.closest('.searchable-option');
        if (!opcion) {
            return;
        }

        seleccionarEmpresa(opcion.dataset.value, opcion.dataset.text || opcion.textContent.trim());
    });

    contratoSelect.options.addEventListener('click', function (event) {
        const opcion = event.target.closest('.searchable-option');
        if (!opcion || opcion.classList.contains('d-none')) {
            return;
        }

        seleccionarContrato(opcion.dataset.value, opcion.dataset.text || opcion.textContent.trim());
    });

    document.addEventListener('click', function (event) {
        if (!empresaSelect.wrapper.contains(event.target) && !contratoSelect.wrapper.contains(event.target)) {
            cerrarTodos(null);
        }
    });

    empresaSelect.search.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            empresaSelect.menu.classList.remove('open');
            empresaSelect.toggle.classList.remove('open');
            empresaSelect.toggle.setAttribute('aria-expanded', 'false');
        }
    });

    contratoSelect.search.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            contratoSelect.menu.classList.remove('open');
            contratoSelect.toggle.classList.remove('open');
            contratoSelect.toggle.setAttribute('aria-expanded', 'false');
        }
    });

    actualizarTexto(empresaSelect);
    actualizarTexto(contratoSelect);
    filtrarOpciones(empresaSelect, '');
    filtrarContratos();
});
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>