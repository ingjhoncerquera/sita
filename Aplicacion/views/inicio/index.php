<?php require __DIR__ . '/../layout/header.php'; ?>

<?php

/* =========================================================
 * PREPARACIÓN DE DATOS PARA EL DASHBOARD
 * ========================================================= */

$estadisticas = $estadisticas ?? [];
$examenesPorEstado = $examenesPorEstado ?? [];
$facturasPorEstado = $facturasPorEstado ?? [];
$resumenEconomico = $resumenEconomico ?? [];

/*
 * Datos para gráfica de exámenes
 */
$examenesLabels = [];
$examenesValores = [];

foreach ($examenesPorEstado as $estado) {
    $examenesLabels[] = $estado['estado'] ?? 'Sin estado';
    $examenesValores[] = (int)($estado['total'] ?? 0);
}

/*
 * Datos para gráfica de facturas
 */
$facturasLabels = [];
$facturasValores = [];

foreach ($facturasPorEstado as $estado) {
    $facturasLabels[] = $estado['estado'] ?? 'Sin estado';
    $facturasValores[] = (int)($estado['total'] ?? 0);
}

/*
 * Valores económicos
 */
$totalFacturado = (float)($resumenEconomico['total_facturado'] ?? 0);
$totalPagado = (float)($resumenEconomico['total_pagado'] ?? 0);
$totalPendiente = (float)($resumenEconomico['total_pendiente'] ?? 0);

/*
 * Porcentaje pagado sobre el total facturado
 */
$porcentajePagado = 0;

if ($totalFacturado > 0) {
    $porcentajePagado = ($totalPagado / $totalFacturado) * 100;
}

$porcentajePagado = min(100, max(0, $porcentajePagado));

/*
 * Porcentaje pendiente sobre el total facturado
 */
$porcentajePendiente = 0;

if ($totalFacturado > 0) {
    $porcentajePendiente = ($totalPendiente / $totalFacturado) * 100;
}

$porcentajePendiente = min(100, max(0, $porcentajePendiente));

?>

<style>

/* =========================================================
 * DASHBOARD
 * ========================================================= */

.dashboard-page {
    min-height: calc(100vh - 120px);
}

/* Encabezado */

.dashboard-header {
    background: linear-gradient(
        135deg,
        #ffffff 0%,
        #f8fbff 100%
    );

    border: 1px solid rgba(13, 110, 253, 0.08);

    border-radius: 20px;

    padding: 26px 30px;

    margin-bottom: 24px;

    box-shadow:
        0 8px 25px rgba(15, 23, 42, 0.05);
}

.dashboard-title {
    font-weight: 700;
    letter-spacing: -0.4px;
}

.dashboard-subtitle {
    color: #64748b;
}

/* =========================================================
 * TARJETAS ESTADÍSTICAS
 * ========================================================= */

.dashboard-stat-card {
    position: relative;

    overflow: hidden;

    border: 0;

    border-radius: 18px;

    background: #ffffff;

    box-shadow:
        0 6px 20px rgba(15, 23, 42, 0.055);

    transition:
        transform 0.2s ease,
        box-shadow 0.2s ease;
}

.dashboard-stat-card:hover {
    transform: translateY(-3px);

    box-shadow:
        0 12px 28px rgba(15, 23, 42, 0.09);
}

.dashboard-stat-card::after {
    content: "";

    position: absolute;

    width: 90px;

    height: 90px;

    border-radius: 50%;

    right: -35px;

    bottom: -40px;

    background: rgba(13, 110, 253, 0.045);
}

.stat-body {
    padding: 22px;
}

.stat-label {
    color: #64748b;

    font-size: 0.82rem;

    font-weight: 600;

    margin-bottom: 5px;

    text-transform: uppercase;

    letter-spacing: 0.35px;
}

.stat-number {
    color: #172033;

    font-size: 1.85rem;

    font-weight: 700;

    line-height: 1.1;

    margin-bottom: 0;
}

.stat-icon {
    width: 52px;

    height: 52px;

    border-radius: 15px;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 1.35rem;
}

/* =========================================================
 * COLORES DE ICONOS
 * ========================================================= */

.stat-primary .stat-icon {
    background: rgba(13, 110, 253, 0.10);
    color: #0d6efd;
}

.stat-success .stat-icon {
    background: rgba(25, 135, 84, 0.10);
    color: #198754;
}

.stat-warning .stat-icon {
    background: rgba(255, 193, 7, 0.13);
    color: #d39e00;
}

.stat-danger .stat-icon {
    background: rgba(220, 53, 69, 0.10);
    color: #dc3545;
}

.stat-info .stat-icon {
    background: rgba(13, 202, 240, 0.12);
    color: #0aa2c0;
}

.stat-secondary .stat-icon {
    background: rgba(108, 117, 125, 0.12);
    color: #6c757d;
}

.stat-dark .stat-icon {
    background: rgba(33, 37, 41, 0.09);
    color: #212529;
}

/* =========================================================
 * TARJETAS GENERALES
 * ========================================================= */

.dashboard-card {
    border: 0;

    border-radius: 18px;

    background: #ffffff;

    box-shadow:
        0 6px 20px rgba(15, 23, 42, 0.055);

    overflow: hidden;
}

.dashboard-card-header {
    padding: 21px 23px 10px;

    background: #ffffff;

    border: 0;
}

.dashboard-card-title {
    font-weight: 700;

    color: #172033;

    margin-bottom: 3px;
}

.dashboard-card-description {
    color: #64748b;

    font-size: 0.82rem;

    margin-bottom: 0;
}

.dashboard-card-body {
    padding: 20px 23px 24px;
}

/* =========================================================
 * ECONOMÍA
 * ========================================================= */

.economic-card {
    border: 0;

    border-radius: 18px;

    background: #ffffff;

    box-shadow:
        0 6px 20px rgba(15, 23, 42, 0.055);

    padding: 23px;

    height: 100%;
}

.economic-icon {
    width: 48px;

    height: 48px;

    border-radius: 14px;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 1.25rem;
}

.economic-label {
    color: #64748b;

    font-size: 0.82rem;

    font-weight: 600;
}

.economic-value {
    font-size: 1.55rem;

    font-weight: 700;

    color: #172033;

    margin: 5px 0 0;
}

.economic-progress {
    height: 6px;

    border-radius: 20px;

    background: #eef2f7;

    margin-top: 16px;
}

/* =========================================================
 * ESTADOS
 * ========================================================= */

.status-row {
    padding: 11px 0;

    border-bottom: 1px solid #eef1f5;
}

.status-row:last-child {
    border-bottom: 0;
}

.status-name {
    font-size: 0.88rem;

    font-weight: 600;

    color: #374151;
}

.status-value {
    font-weight: 700;

    color: #172033;
}

.status-bar {
    height: 6px;

    border-radius: 20px;

    background: #edf1f5;

    overflow: hidden;

    margin-top: 8px;
}

.status-bar > div {
    height: 100%;

    border-radius: 20px;

    background: linear-gradient(
        90deg,
        #0d6efd,
        #5aa0ff
    );
}

/* =========================================================
 * GRÁFICAS
 * ========================================================= */

.chart-container {
    position: relative;

    width: 100%;

    height: 300px;
}

.chart-container-small {
    position: relative;

    width: 100%;

    height: 250px;
}

/* =========================================================
 * INDICADOR DE RECAUDO
 * ========================================================= */

.collection-summary {
    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;

    padding: 17px;

    border-radius: 15px;

    background: #f8fafc;

    margin-top: 18px;
}

.collection-percent {
    font-size: 1.45rem;

    font-weight: 700;

    color: #198754;
}

.collection-text {
    color: #64748b;

    font-size: 0.82rem;
}

/* =========================================================
 * RESPONSIVE
 * ========================================================= */

@media (max-width: 767.98px) {

    .dashboard-header {
        padding: 20px;
    }

    .dashboard-title {
        font-size: 1.45rem;
    }

    .stat-number {
        font-size: 1.55rem;
    }

    .chart-container {
        height: 260px;
    }

    .chart-container-small {
        height: 220px;
    }

}

</style>

<div class="container-fluid py-4 dashboard-page">


<!-- =========================================================
     ENCABEZADO
========================================================== -->

<div class="dashboard-header">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

        <div>

            <div class="d-flex align-items-center mb-2">

                <div
                    class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center me-3"
                    style="width: 46px; height: 46px;"
                >

                    <i class="bi bi-speedometer2 fs-4"></i>

                </div>

                <div>

                    <h2 class="dashboard-title mb-0">
                        Dashboard
                    </h2>

                </div>

            </div>

            <p class="dashboard-subtitle mb-0">
                Resumen general y estadísticas del laboratorio
            </p>

        </div>


        <div class="text-md-end">

            <div class="small text-muted">
                <i class="bi bi-calendar3 me-1"></i>
                <?= date('d/m/Y') ?>
            </div>

            <div class="small text-muted mt-1">
                <i class="bi bi-clock me-1"></i>
                Información actual del sistema
            </div>

        </div>

    </div>

</div>


<!-- =========================================================
     INDICADORES PRINCIPALES
========================================================== -->

<div class="row g-4 mb-4">


    <!-- Pacientes -->

    <div class="col-xl-3 col-lg-4 col-md-6">

        <div class="dashboard-stat-card stat-primary h-100">

            <div class="stat-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <div class="stat-label">
                            Pacientes
                        </div>

                        <div class="stat-number">

                            <?= number_format(
                                $estadisticas['pacientes'] ?? 0
                            ) ?>

                        </div>

                    </div>

                    <div class="stat-icon">

                        <i class="bi bi-people-fill"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Exámenes -->

    <div class="col-xl-3 col-lg-4 col-md-6">

        <div class="dashboard-stat-card stat-info h-100">

            <div class="stat-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <div class="stat-label">
                            Exámenes
                        </div>

                        <div class="stat-number">

                            <?= number_format(
                                $estadisticas['examenes'] ?? 0
                            ) ?>

                        </div>

                    </div>

                    <div class="stat-icon">

                        <i class="bi bi-eyedropper"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Resultados -->

    <div class="col-xl-3 col-lg-4 col-md-6">

        <div class="dashboard-stat-card stat-success h-100">

            <div class="stat-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <div class="stat-label">
                            Resultados
                        </div>

                        <div class="stat-number">

                            <?= number_format(
                                $estadisticas['resultados'] ?? 0
                            ) ?>

                        </div>

                    </div>

                    <div class="stat-icon">

                        <i class="bi bi-clipboard2-check-fill"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Facturas -->

    <div class="col-xl-3 col-lg-4 col-md-6">

        <div class="dashboard-stat-card stat-danger h-100">

            <div class="stat-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <div class="stat-label">
                            Facturas
                        </div>

                        <div class="stat-number">

                            <?= number_format(
                                $estadisticas['facturas'] ?? 0
                            ) ?>

                        </div>

                    </div>

                    <div class="stat-icon">

                        <i class="bi bi-receipt-cutoff"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>


</div>


<!-- =========================================================
     SEGUNDA FILA DE INDICADORES
========================================================== -->

<div class="row g-4 mb-4">


    <!-- Empresas -->

    <div class="col-xl-3 col-lg-4 col-md-6">

        <div class="dashboard-stat-card stat-success h-100">

            <div class="stat-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <div class="stat-label">
                            Empresas
                        </div>

                        <div class="stat-number">

                            <?= number_format(
                                $estadisticas['empresas'] ?? 0
                            ) ?>

                        </div>

                    </div>

                    <div class="stat-icon">

                        <i class="bi bi-building"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Contratos -->

    <div class="col-xl-3 col-lg-4 col-md-6">

        <div class="dashboard-stat-card stat-warning h-100">

            <div class="stat-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <div class="stat-label">
                            Contratos
                        </div>

                        <div class="stat-number">

                            <?= number_format(
                                $estadisticas['contratos'] ?? 0
                            ) ?>

                        </div>

                    </div>

                    <div class="stat-icon">

                        <i class="bi bi-file-earmark-text-fill"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Procedimientos -->

    <div class="col-xl-3 col-lg-4 col-md-6">

        <div class="dashboard-stat-card stat-secondary h-100">

            <div class="stat-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <div class="stat-label">
                            Procedimientos
                        </div>

                        <div class="stat-number">

                            <?= number_format(
                                $estadisticas['procedimientos'] ?? 0
                            ) ?>

                        </div>

                    </div>

                    <div class="stat-icon">

                        <i class="bi bi-clipboard2-pulse-fill"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Parámetros -->

    <div class="col-xl-3 col-lg-4 col-md-6">

        <div class="dashboard-stat-card stat-dark h-100">

            <div class="stat-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <div class="stat-label">
                            Parámetros
                        </div>

                        <div class="stat-number">

                            <?= number_format(
                                $estadisticas['parametros'] ?? 0
                            ) ?>

                        </div>

                    </div>

                    <div class="stat-icon">

                        <i class="bi bi-sliders"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>


</div>


<!-- =========================================================
     TERCERA FILA
========================================================== -->

<div class="row g-4 mb-4">


    <!-- Sedes -->

    <div class="col-xl-3 col-lg-4 col-md-6">

        <div class="dashboard-stat-card stat-primary h-100">

            <div class="stat-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <div class="stat-label">
                            Sedes
                        </div>

                        <div class="stat-number">

                            <?= number_format(
                                $estadisticas['sedes'] ?? 0
                            ) ?>

                        </div>

                    </div>

                    <div class="stat-icon">

                        <i class="bi bi-geo-alt-fill"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Estado exámenes -->

    <div class="col-xl-9 col-lg-8">

        <div class="dashboard-card h-100">

            <div class="dashboard-card-header">

                <h5 class="dashboard-card-title">

                    <i class="bi bi-activity text-primary me-2"></i>

                    Actividad de exámenes

                </h5>

                <p class="dashboard-card-description">
                    Distribución de los exámenes registrados según su estado
                </p>

            </div>

            <div class="dashboard-card-body">

                <div class="row align-items-center">

                    <div class="col-lg-7">

                        <div class="chart-container-small">

                            <canvas id="graficaExamenes"></canvas>

                        </div>

                    </div>

                    <div class="col-lg-5">

                        <?php

                        $totalExamenesEstados = 0;

                        foreach ($examenesPorEstado as $estado) {
                            $totalExamenesEstados += (int)($estado['total'] ?? 0);
                        }

                        ?>

                        <?php if (!empty($examenesPorEstado)): ?>

                            <?php foreach ($examenesPorEstado as $estado): ?>

                                <?php

                                $cantidadEstado = (int)($estado['total'] ?? 0);

                                $porcentajeEstado = 0;

                                if ($totalExamenesEstados > 0) {
                                    $porcentajeEstado =
                                        ($cantidadEstado / $totalExamenesEstados) * 100;
                                }

                                ?>

                                <div class="status-row">

                                    <div class="d-flex justify-content-between">

                                        <span class="status-name">

                                            <?= htmlspecialchars(
                                                $estado['estado'] ?? 'Sin estado',
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>

                                        </span>

                                        <span class="status-value">

                                            <?= number_format($cantidadEstado) ?>

                                        </span>

                                    </div>

                                    <div class="status-bar">

                                        <div
                                            style="width: <?= min(100, max(0, $porcentajeEstado)) ?>%;"
                                        ></div>

                                    </div>

                                    <div class="small text-muted mt-1">

                                        <?= number_format(
                                            $porcentajeEstado,
                                            1,
                                            ',',
                                            '.'
                                        ) ?>%

                                    </div>

                                </div>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <div class="text-muted text-center py-4">

                                <i class="bi bi-info-circle fs-3 d-block mb-2"></i>

                                No hay información de exámenes.

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

    </div>


</div>


<!-- =========================================================
     RESUMEN ECONÓMICO
========================================================== -->

<div class="row g-4 mb-4">


    <!-- Total facturado -->

    <div class="col-xl-4 col-md-6">

        <div class="economic-card">

            <div class="d-flex justify-content-between align-items-start">

                <div>

                    <div class="economic-label">
                        Total facturado
                    </div>

                    <div class="economic-value">

                        $<?= number_format(
                            $totalFacturado,
                            0,
                            ',',
                            '.'
                        ) ?>

                    </div>

                </div>

                <div
                    class="economic-icon bg-primary bg-opacity-10 text-primary"
                >

                    <i class="bi bi-cash-stack"></i>

                </div>

            </div>

            <div class="small text-muted mt-3">
                Valor total de las facturas no anuladas.
            </div>

        </div>

    </div>


    <!-- Total pagado -->

    <div class="col-xl-4 col-md-6">

        <div class="economic-card">

            <div class="d-flex justify-content-between align-items-start">

                <div>

                    <div class="economic-label">
                        Total pagado
                    </div>

                    <div class="economic-value text-success">

                        $<?= number_format(
                            $totalPagado,
                            0,
                            ',',
                            '.'
                        ) ?>

                    </div>

                </div>

                <div
                    class="economic-icon bg-success bg-opacity-10 text-success"
                >

                    <i class="bi bi-check-circle-fill"></i>

                </div>

            </div>

            <div class="economic-progress">

                <div
                    class="progress-bar bg-success"
                    role="progressbar"
                    style="width: <?= $porcentajePagado ?>%; height: 100%; border-radius: 20px;"
                    aria-valuenow="<?= $porcentajePagado ?>"
                    aria-valuemin="0"
                    aria-valuemax="100"
                ></div>

            </div>

            <div class="small text-muted mt-2">

                <?= number_format(
                    $porcentajePagado,
                    1,
                    ',',
                    '.'
                ) ?>% del total facturado

            </div>

        </div>

    </div>


    <!-- Total pendiente -->

    <div class="col-xl-4 col-md-6">

        <div class="economic-card">

            <div class="d-flex justify-content-between align-items-start">

                <div>

                    <div class="economic-label">
                        Total pendiente
                    </div>

                    <div class="economic-value text-warning">

                        $<?= number_format(
                            $totalPendiente,
                            0,
                            ',',
                            '.'
                        ) ?>

                    </div>

                </div>

                <div
                    class="economic-icon bg-warning bg-opacity-10 text-warning"
                >

                    <i class="bi bi-hourglass-split"></i>

                </div>

            </div>

            <div class="economic-progress">

                <div
                    class="progress-bar bg-warning"
                    role="progressbar"
                    style="width: <?= $porcentajePendiente ?>%; height: 100%; border-radius: 20px;"
                    aria-valuenow="<?= $porcentajePendiente ?>"
                    aria-valuemin="0"
                    aria-valuemax="100"
                ></div>

            </div>

            <div class="small text-muted mt-2">

                <?= number_format(
                    $porcentajePendiente,
                    1,
                    ',',
                    '.'
                ) ?>% del total facturado

            </div>

        </div>

    </div>


</div>


<!-- =========================================================
     GRÁFICAS
========================================================== -->

<div class="row g-4 mb-4">


    <!-- Gráfica de facturas -->

    <div class="col-xl-6">

        <div class="dashboard-card h-100">

            <div class="dashboard-card-header">

                <h5 class="dashboard-card-title">

                    <i class="bi bi-receipt-cutoff text-danger me-2"></i>

                    Estado de las facturas

                </h5>

                <p class="dashboard-card-description">
                    Distribución actual de las facturas registradas
                </p>

            </div>

            <div class="dashboard-card-body">

                <?php if (!empty($facturasPorEstado)): ?>

                    <div class="chart-container">

                        <canvas id="graficaFacturas"></canvas>

                    </div>

                <?php else: ?>

                    <div class="text-center text-muted py-5">

                        <i class="bi bi-info-circle fs-2 d-block mb-2"></i>

                        No hay información de facturas.

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>


    <!-- Gráfica económica -->

    <div class="col-xl-6">

        <div class="dashboard-card h-100">

            <div class="dashboard-card-header">

                <h5 class="dashboard-card-title">

                    <i class="bi bi-bar-chart-line-fill text-success me-2"></i>

                    Resumen económico

                </h5>

                <p class="dashboard-card-description">
                    Comparación entre valores facturados, pagados y pendientes
                </p>

            </div>

            <div class="dashboard-card-body">

                <div class="chart-container">

                    <canvas id="graficaEconomica"></canvas>

                </div>

            </div>

        </div>

    </div>


</div>


<!-- =========================================================
     INFORMACIÓN DE ESTADOS
========================================================== -->

<div class="row g-4">


    <!-- Tabla visual de exámenes -->

    <div class="col-xl-6">

        <div class="dashboard-card h-100">

            <div class="dashboard-card-header">

                <h5 class="dashboard-card-title">

                    <i class="bi bi-clipboard2-pulse text-primary me-2"></i>

                    Detalle de exámenes

                </h5>

                <p class="dashboard-card-description">
                    Cantidad de exámenes agrupados por estado
                </p>

            </div>

            <div class="dashboard-card-body">

                <?php if (!empty($examenesPorEstado)): ?>

                    <?php foreach ($examenesPorEstado as $estado): ?>

                        <div class="d-flex justify-content-between align-items-center py-3 border-bottom">

                            <div class="d-flex align-items-center">

                                <div
                                    class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center me-3"
                                    style="width: 38px; height: 38px;"
                                >

                                    <i class="bi bi-file-earmark-medical"></i>

                                </div>

                                <span class="fw-semibold">

                                    <?= htmlspecialchars(
                                        $estado['estado'] ?? 'Sin estado',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </span>

                            </div>

                            <span class="badge bg-primary rounded-pill px-3 py-2">

                                <?= number_format(
                                    $estado['total'] ?? 0
                                ) ?>

                            </span>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="text-center text-muted py-4">

                        <i class="bi bi-info-circle fs-3 d-block mb-2"></i>

                        No hay información disponible.

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>


    <!-- Tabla visual de facturas -->

    <div class="col-xl-6">

        <div class="dashboard-card h-100">

            <div class="dashboard-card-header">

                <h5 class="dashboard-card-title">

                    <i class="bi bi-receipt text-danger me-2"></i>

                    Detalle de facturación

                </h5>

                <p class="dashboard-card-description">
                    Cantidad de facturas agrupadas por estado
                </p>

            </div>

            <div class="dashboard-card-body">

                <?php if (!empty($facturasPorEstado)): ?>

                    <?php foreach ($facturasPorEstado as $estado): ?>

                        <div class="d-flex justify-content-between align-items-center py-3 border-bottom">

                            <div class="d-flex align-items-center">

                                <div
                                    class="rounded-circle bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center me-3"
                                    style="width: 38px; height: 38px;"
                                >

                                    <i class="bi bi-receipt-cutoff"></i>

                                </div>

                                <span class="fw-semibold">

                                    <?= htmlspecialchars(
                                        $estado['estado'] ?? 'Sin estado',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </span>

                            </div>

                            <span class="badge bg-danger rounded-pill px-3 py-2">

                                <?= number_format(
                                    $estado['total'] ?? 0
                                ) ?>

                            </span>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="text-center text-muted py-4">

                        <i class="bi bi-info-circle fs-3 d-block mb-2"></i>

                        No hay información disponible.

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>


</div>


</div>

<!-- =========================================================
     CHART.JS
========================================================= -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {


    /* =========================================================
       DATOS DE EXÁMENES
    ========================================================= */

    const examenesLabels =
        <?= json_encode(
            $examenesLabels,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        ) ?>;

    const examenesValores =
        <?= json_encode(
            $examenesValores
        ) ?>;


    /* =========================================================
       DATOS DE FACTURAS
    ========================================================= */

    const facturasLabels =
        <?= json_encode(
            $facturasLabels,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        ) ?>;

    const facturasValores =
        <?= json_encode(
            $facturasValores
        ) ?>;


    /* =========================================================
       COLORES
    ========================================================= */

    const colores = [
        '#0d6efd',
        '#198754',
        '#ffc107',
        '#dc3545',
        '#6f42c1',
        '#0dcaf0',
        '#fd7e14',
        '#20c997',
        '#6c757d',
        '#212529'
    ];


    /* =========================================================
       GRÁFICA DE EXÁMENES
    ========================================================= */

    const canvasExamenes =
        document.getElementById('graficaExamenes');

    if (
        canvasExamenes &&
        examenesLabels.length > 0 &&
        examenesValores.length > 0
    ) {

        new Chart(
            canvasExamenes,
            {
                type: 'doughnut',

                data: {
                    labels: examenesLabels,

                    datasets: [
                        {
                            data: examenesValores,

                            backgroundColor: colores,

                            borderColor: '#ffffff',

                            borderWidth: 3,

                            hoverOffset: 7
                        }
                    ]
                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    cutout: '66%',

                    plugins: {

                        legend: {
                            position: 'bottom',

                            labels: {
                                usePointStyle: true,

                                pointStyle: 'circle',

                                padding: 16,

                                font: {
                                    family: 'Poppins, sans-serif',

                                    size: 11
                                }
                            }
                        },

                        tooltip: {

                            callbacks: {

                                label: function (context) {

                                    const total =
                                        context.dataset.data.reduce(
                                            (sum, value) =>
                                                sum + Number(value),
                                            0
                                        );

                                    const valor =
                                        Number(context.raw);

                                    const porcentaje =
                                        total > 0
                                            ? ((valor / total) * 100).toFixed(1)
                                            : 0;

                                    return (
                                        ' ' +
                                        context.label +
                                        ': ' +
                                        valor.toLocaleString('es-CO') +
                                        ' (' +
                                        porcentaje +
                                        '%)'
                                    );
                                }

                            }

                        }

                    }
                }
            }
        );

    }


    /* =========================================================
       GRÁFICA DE FACTURAS
    ========================================================= */

    const canvasFacturas =
        document.getElementById('graficaFacturas');

    if (
        canvasFacturas &&
        facturasLabels.length > 0 &&
        facturasValores.length > 0
    ) {

        new Chart(
            canvasFacturas,
            {
                type: 'doughnut',

                data: {
                    labels: facturasLabels,

                    datasets: [
                        {
                            data: facturasValores,

                            backgroundColor: colores,

                            borderColor: '#ffffff',

                            borderWidth: 3,

                            hoverOffset: 7
                        }
                    ]
                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    cutout: '66%',

                    plugins: {

                        legend: {
                            position: 'bottom',

                            labels: {
                                usePointStyle: true,

                                pointStyle: 'circle',

                                padding: 16,

                                font: {
                                    family: 'Poppins, sans-serif',

                                    size: 11
                                }
                            }
                        },

                        tooltip: {

                            callbacks: {

                                label: function (context) {

                                    const total =
                                        context.dataset.data.reduce(
                                            (sum, value) =>
                                                sum + Number(value),
                                            0
                                        );

                                    const valor =
                                        Number(context.raw);

                                    const porcentaje =
                                        total > 0
                                            ? ((valor / total) * 100).toFixed(1)
                                            : 0;

                                    return (
                                        ' ' +
                                        context.label +
                                        ': ' +
                                        valor.toLocaleString('es-CO') +
                                        ' (' +
                                        porcentaje +
                                        '%)'
                                    );
                                }

                            }

                        }

                    }
                }
            }
        );

    }


    /* =========================================================
       GRÁFICA ECONÓMICA
    ========================================================= */

    const canvasEconomica =
        document.getElementById('graficaEconomica');

    if (canvasEconomica) {

        new Chart(
            canvasEconomica,
            {
                type: 'bar',

                data: {

                    labels: [
                        'Facturado',
                        'Pagado',
                        'Pendiente'
                    ],

                    datasets: [
                        {
                            label: 'Valor',

                            data: [
                                <?= $totalFacturado ?>,
                                <?= $totalPagado ?>,
                                <?= $totalPendiente ?>
                            ],

                            backgroundColor: [
                                'rgba(13, 110, 253, 0.80)',
                                'rgba(25, 135, 84, 0.80)',
                                'rgba(255, 193, 7, 0.85)'
                            ],

                            borderRadius: 10,

                            borderSkipped: false,

                            maxBarThickness: 55
                        }
                    ]

                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    scales: {

                        y: {

                            beginAtZero: true,

                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            },

                            ticks: {

                                font: {
                                    family: 'Poppins, sans-serif',

                                    size: 10
                                },

                                callback: function (value) {

                                    return '$' +
                                        Number(value).toLocaleString(
                                            'es-CO'
                                        );

                                }

                            }

                        },

                        x: {

                            grid: {
                                display: false
                            },

                            ticks: {

                                font: {
                                    family: 'Poppins, sans-serif',

                                    size: 11
                                }

                            }

                        }

                    },

                    plugins: {

                        legend: {
                            display: false
                        },

                        tooltip: {

                            callbacks: {

                                label: function (context) {

                                    return (
                                        ' $' +
                                        Number(context.raw).toLocaleString(
                                            'es-CO'
                                        )
                                    );

                                }

                            }

                        }

                    }

                }

            }
        );

    }

});

</script>

<?php require __DIR__ . '/../layout/footer.php'; ?>
