<?php

require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/navbar.php';

/**
 * Vista: Resultados
 * Exámenes en proceso de análisis
 */

$examenes = $examenes ?? [];

$areas = $areas ?? [];

$esBacteriologo =
    isset($esBacteriologo)
        ? (bool)$esBacteriologo
        : false;

$areaSeleccionada =
    isset($areaSeleccionada)
        ? (int)$areaSeleccionada
        : 0;

$buscarActual =
    isset($buscarActual)
        ? trim($buscarActual)
        : '';

$totalExamenes = count($examenes);

?>


<style>

    /* =========================================================
       CONTENEDOR PRINCIPAL
       ========================================================= */

    .resultados-container {
        width: 100%;
        max-width: none;
        padding: 20px;
        margin: 0;
    }


    /* =========================================================
       ENCABEZADO
       ========================================================= */

    .resultados-page-header {
        margin-bottom: 24px;
        width: 100%;
    }

    .resultados-page-header-left {
        display: flex;
        align-items: center;
    }

    .resultados-page-icon {
        font-size: 2.5rem;
        margin-right: 14px;
        line-height: 1;
    }

    .resultados-page-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin: 0 0 3px 0;
        color: #212529;
        line-height: 1.2;
    }

    .resultados-page-subtitle {
        font-size: 0.82rem;
        color: #6c757d;
        margin: 0;
    }

    .resultados-page-count {
        font-size: 0.78rem;
        font-weight: 600;
        padding: 8px 12px;
        border-radius: 7px;
    }


    /* =========================================================
       TARJETA PRINCIPAL
       ========================================================= */

    .resultados-card {
        width: 100%;
        max-width: none;
        border: none;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }

    .resultados-card-header {
        width: 100%;
        background-color: #ffffff;
        border-bottom: 1px solid #eeeeee;
        padding: 15px 18px;
    }

    .resultados-card-header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        width: 100%;
    }

    .resultados-card-header-title {
        margin: 0 0 3px 0;
        font-size: 0.92rem;
        font-weight: 600;
        color: #343a40;
    }

    .resultados-card-header-subtitle {
        font-size: 0.72rem;
        color: #6c757d;
        margin: 0;
    }


    /* =========================================================
       FILTROS
       ========================================================= */

    .resultados-filtros {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    .resultados-area {
        width: 210px;
    }

    .resultados-area .form-select {
        min-height: 34px;
        font-size: 0.76rem;
        border-radius: 6px;
    }

    .resultados-area .form-select:focus {
        box-shadow: none;
        border-color: #86b7fe;
    }


    /* =========================================================
       BUSCADOR
       ========================================================= */

    .resultados-buscador {
        width: 280px;
        flex-shrink: 0;
    }

    .resultados-buscador .input-group-text {
        background-color: #ffffff;
        border-right: 0;
        color: #6c757d;
        font-size: 0.76rem;
    }

    .resultados-buscador .form-control {
        border-left: 0;
        font-size: 0.76rem;
        min-height: 34px;
    }

    .resultados-buscador .form-control:focus {
        border-color: #dee2e6;
        box-shadow: none;
    }

    .resultados-buscador .input-group:focus-within .input-group-text {
        border-color: #86b7fe;
    }


    /* =========================================================
       CUERPO
       ========================================================= */

    .resultados-card-body {
        width: 100%;
        padding: 18px;
    }


    /* =========================================================
       CONTROLES
       ========================================================= */

    .resultados-controles {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        width: 100%;
    }

    .resultados-info {
        font-size: 0.72rem;
        color: #6c757d;
    }

    .resultados-info strong {
        font-weight: 600;
        color: #495057;
    }

    .resultados-mostrar {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .resultados-mostrar-label {
        font-size: 0.72rem;
        color: #6c757d;
        margin: 0;
    }

    .resultados-form-select {
        width: 82px;
        min-height: 32px;
        border-radius: 6px;
        font-size: 0.72rem;
        padding-top: 4px;
        padding-bottom: 4px;
    }

    .resultados-form-select:focus {
        box-shadow: none;
        border-color: #86b7fe;
    }


    /* =========================================================
       TABLA
       ========================================================= */

    .resultados-table-responsive {
        width: 100%;
        max-width: 100%;
        border-radius: 7px;
        overflow-x: auto;
        overflow-y: hidden;
    }

    .resultados-table {
        width: 100% !important;
        min-width: 980px;
        font-size: 0.70rem;
        margin-bottom: 0;
        table-layout: fixed;
    }

    .resultados-table thead th {
        font-size: 0.68rem;
        font-weight: 600;
        white-space: nowrap;
        vertical-align: middle;
        padding: 8px 6px;
        color: #495057;
    }

    .resultados-table tbody td {
        vertical-align: middle;
        padding: 7px 6px;
        white-space: normal !important;
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    .resultados-table tbody tr:hover {
        background-color: #f8f9fa;
    }

    .resultados-table strong {
        font-weight: 600;
    }

    .resultados-table .text-muted.small {
        font-size: 0.62rem;
    }


    /* =========================================================
       ANCHO DE COLUMNAS
       ========================================================= */

    .resultados-table th:nth-child(1),
    .resultados-table td:nth-child(1) {
        width: 210px;
        min-width: 210px;
    }

    .resultados-table th:nth-child(2),
    .resultados-table td:nth-child(2) {
        width: 105px;
        min-width: 105px;
    }

    .resultados-table th:nth-child(3),
    .resultados-table td:nth-child(3) {
        width: 200px;
        min-width: 200px;
    }

    .resultados-table th:nth-child(4),
    .resultados-table td:nth-child(4) {
        width: 95px;
        min-width: 95px;
    }

    .resultados-table th:nth-child(5),
    .resultados-table td:nth-child(5) {
        width: 95px;
        min-width: 95px;
    }

    .resultados-table th:nth-child(6),
    .resultados-table td:nth-child(6) {
        width: 100px;
        min-width: 100px;
    }

    .resultados-table th:nth-child(7),
    .resultados-table td:nth-child(7) {
        width: 110px;
        min-width: 110px;
    }

    .resultados-table th:nth-child(8),
    .resultados-table td:nth-child(8) {
        width: 150px;
        min-width: 150px;
    }

    .resultados-table th:nth-child(9),
    .resultados-table td:nth-child(9) {
        width: 115px;
        min-width: 115px;
    }

    .resultados-table th:nth-child(10),
    .resultados-table td:nth-child(10) {
        width: 65px;
        min-width: 65px;
        text-align: center;
        white-space: nowrap !important;
    }


    /* =========================================================
       BADGES
       ========================================================= */

    .resultados-badge {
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

    .resultados-btn {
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

    .resultados-btn i {
        margin: 0 !important;
        font-size: 14px;
    }


    /* =========================================================
       VACÍO
       ========================================================= */

    .resultados-empty-message {
        padding: 35px 20px !important;
        text-align: center;
        color: #6c757d;
        white-space: normal;
    }

    .resultados-empty-message i {
        font-size: 2rem;
        margin-bottom: 8px;
        display: block;
    }

    .resultados-empty-message div {
        font-size: 0.78rem;
    }


    /* =========================================================
       PAGINACIÓN
       ========================================================= */

    .resultados-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 15px;
        gap: 10px;
        width: 100%;
    }

    .resultados-pagination {
        margin-bottom: 0;
    }

    .resultados-pagination .page-link {
        font-size: 0.70rem;
        border-radius: 5px;
        margin: 0 1px;
        padding: 5px 9px;
    }


    /* =========================================================
       MODAL DE RESULTADOS
       ========================================================= */

    .modal-resultados .modal-dialog {
        max-width: 920px;
        width: calc(100% - 30px);
        margin: 1.5rem auto;
    }

    .modal-resultados .modal-content {
        border: none;
        border-radius: 12px;
        overflow: hidden;
        box-shadow:
            0 10px 40px rgba(0, 0, 0, 0.18);
    }

    .modal-resultados .modal-header {
        padding: 10px 15px;
        background-color: #ffffff;
        border-bottom: 1px solid #eeeeee;
    }

    .modal-resultados .modal-title {
        font-size: 0.88rem;
        font-weight: 600;
        color: #343a40;
    }

    .modal-resultados .modal-header .text-muted {
        font-size: 0.68rem;
    }

    .modal-resultados .modal-body {
        position: relative;
        padding: 0;
        background-color: #f8f9fa;
        height: 68vh;
        min-height: 480px;
        max-height: 700px;
        overflow: hidden;
    }

    .modal-resultados iframe {
        display: block;
        width: 100%;
        height: 100%;
        border: 0;
        background-color: #ffffff;
    }

    .modal-resultados-cargando {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,0.97);
        z-index: 10;
    }

    .modal-resultados-cargando-contenido {
        text-align: center;
        color: #6c757d;
        font-size: 0.78rem;
    }


    /* =========================================================
       RESPONSIVE
       ========================================================= */

    @media (max-width: 1200px) {

        .resultados-filtros {
            width: 100%;
            flex-direction: column;
            align-items: stretch;
        }

        .resultados-area {
            width: 100%;
        }

        .resultados-buscador {
            width: 100%;
        }

    }


    @media (max-width: 992px) {

        .resultados-card-header-content {
            align-items: flex-start;
            flex-direction: column;
        }

        .resultados-filtros {
            width: 100%;
        }

    }


    @media (max-width: 768px) {

        .resultados-container {
            width: 100%;
            padding: 12px;
        }

        .resultados-page-header {
            margin-bottom: 18px;
        }

        .resultados-page-icon {
            font-size: 2rem;
            margin-right: 10px;
        }

        .resultados-page-title {
            font-size: 1.25rem;
        }

        .resultados-page-subtitle {
            font-size: 0.74rem;
        }

        .resultados-page-count {
            font-size: 0.70rem;
            padding: 6px 9px;
        }

        .resultados-card-header {
            padding: 12px 14px;
        }

        .resultados-card-header-title {
            font-size: 0.84rem;
        }

        .resultados-card-header-subtitle {
            font-size: 0.68rem;
        }

        .resultados-card-body {
            padding: 12px;
        }

        .resultados-controles {
            align-items: flex-start;
            gap: 10px;
        }

        .resultados-table {
            min-width: 980px;
            font-size: 0.66rem;
        }

        .resultados-table thead th {
            font-size: 0.64rem;
        }

        .resultados-table tbody td {
            padding: 6px 5px;
        }

        .resultados-footer {
            align-items: flex-start;
            flex-direction: column;
        }

        .modal-resultados .modal-dialog {
            width: calc(100% - 16px);
            max-width: none;
            margin: 8px auto;
        }

        .modal-resultados .modal-content {
            border-radius: 10px;
        }

        .modal-resultados .modal-body {
            height: calc(100vh - 75px);
            min-height: 0;
            max-height: none;
        }

    }

</style>


<div class="resultados-container">


    <!-- =====================================================
         ENCABEZADO
         ===================================================== -->

    <div class="resultados-page-header">

        <div class="d-flex justify-content-between align-items-center">

            <div class="resultados-page-header-left">

                <div class="resultados-page-icon">

                    <i class="bi bi-clipboard2-pulse text-primary"></i>

                </div>


                <div>

                    <h4 class="resultados-page-title">
                        Resultados
                    </h4>

                    <div class="resultados-page-subtitle">
                        Exámenes en proceso de análisis.
                    </div>

                </div>

            </div>


            <span class="badge bg-warning text-dark resultados-page-count">

                <?= $totalExamenes ?>

                <?= $totalExamenes === 1
                    ? 'examen pendiente'
                    : 'exámenes pendientes'
                ?>

            </span>

        </div>

    </div>



    <!-- =====================================================
         TARJETA PRINCIPAL
         ===================================================== -->

    <div class="card resultados-card">


        <!-- CABECERA -->

        <div class="resultados-card-header">

            <div class="resultados-card-header-content">


                <div>

                    <h6 class="resultados-card-header-title">

                        Exámenes en proceso de análisis

                    </h6>

                    <div class="resultados-card-header-subtitle">

                        Seleccione un área de trabajo para procesar
                        consecutivamente sus exámenes.

                    </div>

                </div>


                <!-- =================================================
                     FILTROS
                     ================================================= -->

                <div class="resultados-filtros">


                    <!-- ÁREA DE TRABAJO -->

                    <?php if (
                        !$esBacteriologo ||
                        !empty($areas)
                    ): ?>

                        <div class="resultados-area">

                            <select
                                id="areaTrabajo"
                                class="form-select form-select-sm"
                                title="Área de trabajo"
                            >

                                <option value="0">

                                    Todas las áreas

                                </option>


                                <?php foreach ($areas as $area): ?>

                                    <?php

                                    $idArea =
                                        (int)(
                                            $area['area_id']
                                            ?? 0
                                        );

                                    $nombreArea =
                                        $area['area_nombre']
                                        ?? '';

                                    ?>


                                    <option
                                        value="<?= $idArea ?>"
                                        <?= $areaSeleccionada === $idArea
                                            ? 'selected'
                                            : ''
                                        ?>
                                    >

                                        <?= htmlspecialchars(
                                            $nombreArea,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </option>


                                <?php endforeach; ?>

                            </select>

                        </div>

                    <?php else: ?>

                        <div class="resultados-area">

                            <select
                                class="form-select form-select-sm"
                                title="Área de trabajo"
                                disabled
                            >

                                <option value="0">
                                    Sin áreas asignadas
                                </option>

                            </select>

                        </div>

                    <?php endif; ?>


                    <!-- BUSCADOR -->

                    <div class="resultados-buscador">

                        <div class="input-group input-group-sm">

                            <span class="input-group-text">

                                <i class="bi bi-search"></i>

                            </span>

                            <input
                                type="text"
                                id="buscarResultados"
                                class="form-control"
                                placeholder="Buscar examen, paciente, autorización..."
                                autocomplete="off"
                                value="<?= htmlspecialchars(
                                    $buscarActual,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                            >

                        </div>

                    </div>


                </div>


            </div>

        </div>



        <!-- CUERPO -->

        <div class="resultados-card-body">


            <!-- =================================================
                 CONTROLES
                 ================================================= -->

            <div class="resultados-controles">


                <div class="resultados-info">

                    <span id="infoRegistros">

                        Mostrando

                        <strong>0</strong>

                        a

                        <strong>0</strong>

                        de

                        <strong><?= $totalExamenes ?></strong>

                        exámenes

                    </span>

                </div>


                <div class="resultados-mostrar">

                    <label
                        for="registrosPorPagina"
                        class="resultados-mostrar-label"
                    >
                        Mostrar
                    </label>

                    <select
                        id="registrosPorPagina"
                        class="form-select form-select-sm resultados-form-select"
                    >

                        <option value="10">
                            10
                        </option>

                        <option value="20">
                            20
                        </option>

                        <option value="50">
                            50
                        </option>

                        <option value="100">
                            100
                        </option>

                        <option value="0">
                            Todos
                        </option>

                    </select>

                </div>


            </div>



            <!-- =================================================
                 TABLA
                 ================================================= -->

            <div class="resultados-table-responsive">

                <table
                    class="table table-hover align-middle resultados-table"
                    id="tablaResultados"
                >

                    <thead class="table-light">

                        <tr>

                            <th>
                                Examen
                            </th>

                            <th>
                                Identificación
                            </th>

                            <th>
                                Nombres
                            </th>

                            <th>
                                Fecha Examen
                            </th>

                            <th>
                                Autorización
                            </th>

                            <th>
                                Área
                            </th>

                            <th>
                                Sede
                            </th>

                            <th>
                                Contrato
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


                    <?php if (!empty($examenes)): ?>


                        <?php foreach ($examenes as $examen): ?>


                            <?php

                            $idExamen =
                                (int)$examen['id_examen'];


                            $nombrePaciente =
                                $examen['paciente_nombre']
                                ?? '';


                            $identificacion =
                                $examen['identificacion']
                                ?? '';


                            $tipoIdentificacion =
                                $examen['tipo_identificacion']
                                ?? '';


                            $telefono =
                                $examen['telefono']
                                ?? '';


                            $procedimiento =
                                $examen['procedimiento_nombre']
                                ?? $examen['nombre_cups']
                                ?? '';


                            $codigoCups =
                                $examen['codigo_cups']
                                ?? '';


                            $fechaExamen =
                                $examen['fecha_muestra']
                                ?? $examen['fecha_factura']
                                ?? '';


                            $autorizacion =
                                $examen['autorizacion']
                                ?? '';


                            $area =
                                $examen['area_nombre']
                                ?? '';


                            $sede =
                                $examen['sede_nombre']
                                ?? '';


                            $contrato =
                                $examen['contrato_nombre']
                                ?? '';


                            $estado =
                                $examen['estado']
                                ?? '';


                            $totalParametrosManuales =
                                (int)(
                                    $examen[
                                        'total_parametros_manuales'
                                    ]
                                    ?? 0
                                );


                            $totalParametrosAutomaticos =
                                (int)(
                                    $examen[
                                        'total_parametros_automaticos'
                                    ]
                                    ?? 0
                                );


                            $resultadoLaboratorio =
                                trim(
                                    (string)(
                                        $examen[
                                            'resultado_laboratorio'
                                        ]
                                        ?? ''
                                    )
                                );


                            $esAutomatico =
                                strcasecmp(
                                    $resultadoLaboratorio,
                                    'Automatico'
                                ) === 0;


                            $urlManual =
                                'index.php?controller=resultado&action=manual&id_examen=' .
                                $idExamen;


                            $urlIndividual =
                                'index.php?controller=resultado&action=manualIndividual&id_examen=' .
                                $idExamen;


                            $urlMaquina =
                                'index.php?controller=resultado&action=maquina';

                            ?>


                            <tr
                                id="resultado-<?= $idExamen ?>"
                            >


                                <td>

                                    <strong
                                        title="<?= htmlspecialchars(
                                            $procedimiento,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>"
                                    >

                                        <?= htmlspecialchars(
                                            $procedimiento,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </strong>


                                    <?php if (!empty($codigoCups)): ?>

                                        <div class="text-muted small">

                                            <?= htmlspecialchars(
                                                $codigoCups,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>

                                        </div>

                                    <?php endif; ?>


                                    <div class="text-muted small">

                                        Examen #<?= $idExamen ?>

                                    </div>

                                </td>


                                <td>

                                    <?php if (!empty($tipoIdentificacion)): ?>

                                        <div class="fw-semibold">

                                            <?= htmlspecialchars(
                                                $tipoIdentificacion,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>

                                        </div>

                                    <?php endif; ?>


                                    <div>

                                        <?= htmlspecialchars(
                                            $identificacion,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </div>

                                </td>


                                <td>

                                    <div
                                        class="fw-semibold"
                                        title="<?= htmlspecialchars(
                                            $nombrePaciente,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>"
                                    >

                                        <?= htmlspecialchars(
                                            $nombrePaciente,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </div>


                                    <?php if (!empty($telefono)): ?>

                                        <div class="text-muted small">

                                            <?= htmlspecialchars(
                                                $telefono,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>

                                        </div>

                                    <?php endif; ?>

                                </td>


                                <td>

                                    <?php if (!empty($fechaExamen)): ?>


                                        <?php

                                        $timestamp =
                                            strtotime(
                                                $fechaExamen
                                            );

                                        ?>


                                        <?php if (
                                            $timestamp !== false
                                        ): ?>


                                            <div class="fw-semibold">

                                                <?= htmlspecialchars(
                                                    date(
                                                        'd/m/Y',
                                                        $timestamp
                                                    ),
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>

                                            </div>


                                            <div class="text-muted small">

                                                <?= htmlspecialchars(
                                                    date(
                                                        'H:i',
                                                        $timestamp
                                                    ),
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>

                                            </div>


                                        <?php else: ?>


                                            <?= htmlspecialchars(
                                                $fechaExamen,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>


                                        <?php endif; ?>


                                    <?php else: ?>


                                        <span class="text-muted">
                                            —
                                        </span>


                                    <?php endif; ?>

                                </td>


                                <td>

                                    <?php if (!empty($autorizacion)): ?>

                                        <span class="badge bg-secondary resultados-badge">

                                            <?= htmlspecialchars(
                                                $autorizacion,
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


                                <td>

                                    <?php if (!empty($area)): ?>

                                        <?= htmlspecialchars(
                                            $area,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    <?php else: ?>

                                        <span class="text-muted">
                                            —
                                        </span>

                                    <?php endif; ?>

                                </td>


                                <td>

                                    <?php if (!empty($sede)): ?>

                                        <?= htmlspecialchars(
                                            $sede,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    <?php else: ?>

                                        <span class="text-muted">
                                            —
                                        </span>

                                    <?php endif; ?>

                                </td>


                                <td>

                                    <?php if (!empty($contrato)): ?>

                                        <?= htmlspecialchars(
                                            $contrato,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    <?php else: ?>

                                        <span class="text-muted">
                                            —
                                        </span>

                                    <?php endif; ?>

                                </td>


                                <td>

                                    <span
                                        class="badge bg-warning text-dark resultados-badge"
                                    >

                                        <?= htmlspecialchars(
                                            str_replace(
                                                '_',
                                                ' ',
                                                $estado
                                            ),
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </span>

                                </td>


                                <td class="text-center">


                                    <?php if (
                                        $totalParametrosManuales > 0
                                    ): ?>


                                        <a
                                            href="<?= htmlspecialchars(
                                                $urlManual,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>"
                                            class="btn btn-primary resultados-btn resultado-abrir-modal"
                                            title="Registrar resultados"
                                            data-bs-toggle="tooltip"
                                            aria-label="Registrar resultados"
                                            data-url="<?= htmlspecialchars(
                                                $urlManual,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>"
                                            data-examen="<?= $idExamen ?>"
                                            data-titulo="<?= htmlspecialchars(
                                                $procedimiento,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>"
                                        >

                                            <i class="bi bi-pencil-square"></i>

                                        </a>


                                    <?php elseif (
                                        $totalParametrosAutomaticos > 0
                                    ): ?>


                                        <div class="d-flex justify-content-center gap-1">


                                            <a
                                                href="<?= htmlspecialchars(
                                                    $urlMaquina,
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>"
                                                class="btn btn-success resultados-btn resultado-accion-contexto"
                                                title="Cargar resultado de máquina"
                                                data-bs-toggle="tooltip"
                                                aria-label="Cargar resultado de máquina"
                                                data-base-url="<?= htmlspecialchars(
                                                    $urlMaquina,
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>"
                                            >

                                                <i class="bi bi-cpu"></i>

                                            </a>


                                            <a
                                                href="<?= htmlspecialchars(
                                                    $urlIndividual,
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>"
                                                class="btn btn-primary resultados-btn resultado-abrir-modal"
                                                title="Digitar resultado individual"
                                                data-bs-toggle="tooltip"
                                                aria-label="Digitar resultado individual"
                                                data-url="<?= htmlspecialchars(
                                                    $urlIndividual,
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>"
                                                data-examen="<?= $idExamen ?>"
                                                data-titulo="<?= htmlspecialchars(
                                                    $procedimiento,
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>"
                                            >

                                                <i class="bi bi-pencil-square"></i>

                                            </a>


                                        </div>


                                    <?php else: ?>


                                        <a
                                            href="<?= htmlspecialchars(
                                                $urlManual,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>"
                                            class="btn btn-danger resultados-btn resultado-abrir-modal"
                                            title="Cargar resultado PDF"
                                            data-bs-toggle="tooltip"
                                            aria-label="Cargar resultado PDF"
                                            data-url="<?= htmlspecialchars(
                                                $urlManual,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>"
                                            data-examen="<?= $idExamen ?>"
                                            data-titulo="<?= htmlspecialchars(
                                                $procedimiento,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>"
                                        >

                                            <i class="bi bi-file-earmark-pdf"></i>

                                        </a>


                                    <?php endif; ?>


                                </td>


                            </tr>


                        <?php endforeach; ?>


                    <?php else: ?>


                        <tr>

                            <td
                                colspan="10"
                                class="resultados-empty-message"
                            >

                                <i class="bi bi-clipboard-x"></i>

                                <div>

                                    No hay exámenes en proceso de análisis.

                                </div>

                            </td>

                        </tr>


                    <?php endif; ?>


                    </tbody>

                </table>

            </div>


            <div class="resultados-footer">


                <div class="resultados-info">

                    <span id="infoRegistrosInferior">

                        Mostrando
                        0
                        a
                        0
                        de
                        <?= $totalExamenes ?>
                        exámenes

                    </span>

                </div>


                <nav aria-label="Paginación">

                    <ul
                        class="pagination pagination-sm resultados-pagination"
                        id="paginacionResultados"
                    >
                    </ul>

                </nav>


            </div>


        </div>

    </div>

</div>



<!-- =========================================================
     MODAL DE REGISTRO DE RESULTADOS
     ========================================================= -->

<div
    class="modal fade modal-resultados"
    id="modalResultados"
    tabindex="-1"
    aria-labelledby="modalResultadosLabel"
    aria-hidden="true"
>

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">


            <div class="modal-header">

                <div>

                    <h5
                        class="modal-title"
                        id="modalResultadosLabel"
                    >

                        <i class="bi bi-clipboard2-pulse text-primary me-1"></i>

                        Registrar resultados

                    </h5>

                    <div
                        id="modalResultadosSubtitulo"
                        class="text-muted small"
                    >

                        Cargando examen...

                    </div>

                </div>


                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Cerrar"
                ></button>

            </div>


            <div class="modal-body position-relative">


                <div
                    id="modalResultadosCargando"
                    class="modal-resultados-cargando"
                >

                    <div class="modal-resultados-cargando-contenido">

                        <div
                            class="spinner-border text-primary mb-3"
                            role="status"
                        >

                            <span class="visually-hidden">
                                Cargando...
                            </span>

                        </div>

                        <div>
                            Cargando información del examen...
                        </div>

                    </div>

                </div>


                <iframe
                    id="iframeResultado"
                    name="iframeResultado"
                    title="Registro de resultados"
                ></iframe>


            </div>

        </div>

    </div>

</div>



<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {


        const buscador =
            document.getElementById(
                'buscarResultados'
            );


        const areaTrabajo =
            document.getElementById(
                'areaTrabajo'
            );


        const registrosPorPagina =
            document.getElementById(
                'registrosPorPagina'
            );


        const tabla =
            document.getElementById(
                'tablaResultados'
            );


        const tbody =
            tabla.querySelector('tbody');


        const paginacion =
            document.getElementById(
                'paginacionResultados'
            );


        const infoRegistros =
            document.getElementById(
                'infoRegistros'
            );


        const infoRegistrosInferior =
            document.getElementById(
                'infoRegistrosInferior'
            );


        const modalElement =
            document.getElementById(
                'modalResultados'
            );


        const iframeResultado =
            document.getElementById(
                'iframeResultado'
            );


        const modalCargando =
            document.getElementById(
                'modalResultadosCargando'
            );


        const modalSubtitulo =
            document.getElementById(
                'modalResultadosSubtitulo'
            );


        let filasOriginales =
            Array.from(
                tbody.querySelectorAll(
                    'tr[id^="resultado-"]'
                )
            );


        let filasFiltradas =
            [
                ...filasOriginales
            ];


        let paginaActual = 1;


        let modalActual = null;



        /* =====================================================
           CONTEXTO DE ÁREA
           ===================================================== */

        function actualizarEnlacesContexto() {

            const areaId =
                areaTrabajo
                    ? areaTrabajo.value
                    : '0';


            const buscar =
                buscador
                    ? buscador.value.trim()
                    : '';


            document
                .querySelectorAll(
                    '.resultado-accion-contexto'
                )
                .forEach(
                    function (enlace) {


                        const baseUrl =
                            enlace.dataset.baseUrl ||
                            '';


                        if (!baseUrl) {

                            return;

                        }


                        const parametros = [];


                        if (
                            parseInt(
                                areaId,
                                10
                            ) > 0
                        ) {

                            parametros.push(
                                'area_id=' +
                                encodeURIComponent(
                                    areaId
                                )
                            );

                        }


                        if (buscar !== '') {

                            parametros.push(
                                'buscar=' +
                                encodeURIComponent(
                                    buscar
                                )
                            );

                        }


                        enlace.href =
                            baseUrl +
                            (
                                parametros.length > 0
                                    ? '&' +
                                      parametros.join('&')
                                    : ''
                            );

                    }
                );

        }



        /* =====================================================
           CAMBIO DE ÁREA
           ===================================================== */

        if (areaTrabajo) {

            areaTrabajo.addEventListener(
                'change',
                function () {


                    const areaId =
                        parseInt(
                            this.value,
                            10
                        ) || 0;


                    const buscar =
                        buscador
                            ? buscador.value.trim()
                            : '';


                    let url =
                        'index.php?controller=resultado&action=index';


                    const parametros = [];


                    if (areaId > 0) {

                        parametros.push(
                            'area_id=' +
                            encodeURIComponent(
                                areaId
                            )
                        );

                    }


                    if (buscar !== '') {

                        parametros.push(
                            'buscar=' +
                            encodeURIComponent(
                                buscar
                            )
                        );

                    }


                    if (
                        parametros.length > 0
                    ) {

                        url +=
                            '&' +
                            parametros.join('&');

                    }


                    window.location.href =
                        url;

                }
            );

        }



        /* =====================================================
           FILTRAR
           ===================================================== */

        function actualizarTabla() {


            const valorBusqueda =
                buscador.value
                    .toLowerCase()
                    .trim();


            filasFiltradas =
                filasOriginales.filter(
                    function (fila) {

                        return fila.textContent
                            .toLowerCase()
                            .includes(
                                valorBusqueda
                            );

                    }
                );


            paginaActual = 1;


            actualizarEnlacesContexto();


            renderizar();

        }



        /* =====================================================
           RENDERIZAR
           ===================================================== */

        function renderizar() {


            const cantidadTotal =
                filasFiltradas.length;


            let porPagina =
                parseInt(
                    registrosPorPagina.value
                );


            if (porPagina === 0) {

                porPagina =
                    cantidadTotal > 0
                        ? cantidadTotal
                        : 1;

            }


            const totalPaginas =
                Math.ceil(
                    cantidadTotal /
                    porPagina
                );


            if (
                paginaActual > totalPaginas &&
                totalPaginas > 0
            ) {

                paginaActual =
                    totalPaginas;

            }


            filasOriginales.forEach(
                function (fila) {

                    fila.style.display =
                        'none';

                }
            );


            if (cantidadTotal > 0) {


                const inicio =
                    (
                        paginaActual - 1
                    ) *
                    porPagina;


                const fin =
                    Math.min(
                        inicio + porPagina,
                        cantidadTotal
                    );


                for (
                    let i = inicio;
                    i < fin;
                    i++
                ) {

                    filasFiltradas[i]
                        .style.display = '';

                }


                actualizarInformacion(
                    inicio + 1,
                    fin,
                    cantidadTotal
                );


            } else {


                actualizarInformacion(
                    0,
                    0,
                    0
                );

            }


            renderizarPaginacion(
                totalPaginas
            );

        }



        /* =====================================================
           INFORMACIÓN
           ===================================================== */

        function actualizarInformacion(
            inicio,
            fin,
            total
        ) {


            const texto =
                `Mostrando ${inicio} a ${fin} de ${total} exámenes`;


            infoRegistros.textContent =
                texto;


            infoRegistrosInferior.textContent =
                texto;

        }



        /* =====================================================
           PAGINACIÓN
           ===================================================== */

        function renderizarPaginacion(
            totalPaginas
        ) {


            paginacion.innerHTML = '';


            if (totalPaginas <= 1) {

                return;

            }


            const liAnterior =
                document.createElement('li');


            liAnterior.className =
                'page-item' +
                (
                    paginaActual === 1
                        ? ' disabled'
                        : ''
                );


            const linkAnterior =
                document.createElement('a');


            linkAnterior.className =
                'page-link';


            linkAnterior.href =
                '#';


            linkAnterior.innerHTML =
                '&laquo;';


            linkAnterior.addEventListener(
                'click',
                function (evento) {


                    evento.preventDefault();


                    if (
                        paginaActual > 1
                    ) {


                        paginaActual--;


                        renderizar();

                    }

                }
            );


            liAnterior.appendChild(
                linkAnterior
            );


            paginacion.appendChild(
                liAnterior
            );


            for (
                let pagina = 1;
                pagina <= totalPaginas;
                pagina++
            ) {


                const li =
                    document.createElement('li');


                li.className =
                    'page-item' +
                    (
                        pagina === paginaActual
                            ? ' active'
                            : ''
                    );


                const link =
                    document.createElement('a');


                link.className =
                    'page-link';


                link.href =
                    '#';


                link.textContent =
                    pagina;


                link.addEventListener(
                    'click',
                    function (evento) {


                        evento.preventDefault();


                        paginaActual =
                            pagina;


                        renderizar();

                    }
                );


                li.appendChild(
                    link
                );


                paginacion.appendChild(
                    li
                );

            }


            const liSiguiente =
                document.createElement('li');


            liSiguiente.className =
                'page-item' +
                (
                    paginaActual === totalPaginas
                        ? ' disabled'
                        : ''
                );


            const linkSiguiente =
                document.createElement('a');


            linkSiguiente.className =
                'page-link';


            linkSiguiente.href =
                '#';


            linkSiguiente.innerHTML =
                '&raquo;';


            linkSiguiente.addEventListener(
                'click',
                function (evento) {


                    evento.preventDefault();


                    if (
                        paginaActual <
                        totalPaginas
                    ) {


                        paginaActual++;


                        renderizar();

                    }

                }
            );


            liSiguiente.appendChild(
                linkSiguiente
            );


            paginacion.appendChild(
                liSiguiente
            );

        }



        /* =====================================================
           ABRIR MODAL DE RESULTADOS
           ===================================================== */

        function abrirModalResultado(
            enlace
        ) {


            if (
                typeof bootstrap === 'undefined'
            ) {

                return;

            }


            const url =
                enlace.dataset.url ||
                enlace.href;


            const idExamen =
                enlace.dataset.examen ||
                '';


            const titulo =
                enlace.dataset.titulo ||
                '';


            if (!url) {

                return;

            }


            modalActual =
                bootstrap.Modal.getOrCreateInstance(
                    modalElement,
                    {
                        backdrop: 'static',
                        keyboard: false
                    }
                );


            modalSubtitulo.textContent =
                titulo !== ''
                    ? 'Examen #' +
                      idExamen +
                      ' • ' +
                      titulo
                    : 'Examen #' +
                      idExamen;


            modalCargando.style.display =
                'flex';


            iframeResultado.src =
                'about:blank';


            modalActual.show();


            setTimeout(
                function () {


                    iframeResultado.src =
                        construirUrlModal(
                            url
                        );


                },
                100
            );

        }



        /* =====================================================
           CONSTRUIR URL DEL MODAL
           ===================================================== */

        function construirUrlModal(
            urlBase
        ) {


            let url =
                urlBase;


            const parametros = [];


            /*
             * Indica a manual.php que se encuentra dentro
             * del modal.
             */

            parametros.push(
                'modal=1'
            );


            const areaId =
                areaTrabajo
                    ? parseInt(
                        areaTrabajo.value,
                        10
                    ) || 0
                    : 0;


            const buscar =
                buscador
                    ? buscador.value.trim()
                    : '';


            if (areaId > 0) {

                parametros.push(
                    'area_id=' +
                    encodeURIComponent(
                        areaId
                    )
                );

            }


            if (buscar !== '') {

                parametros.push(
                    'buscar=' +
                    encodeURIComponent(
                        buscar
                    )
                );

            }


            url +=
                '&' +
                parametros.join('&');


            return url;

        }



        /* =====================================================
           DETECTAR CARGA DEL IFRAME
           ===================================================== */

        iframeResultado.addEventListener(
            'load',
            function () {


                modalCargando.style.display =
                    'none';


                try {


                    const urlActual =
                        iframeResultado
                            .contentWindow
                            .location
                            .href;


                    /*
                     * Cuando manual.php regresa al listado,
                     * significa que el proceso terminó o que
                     * el usuario utilizó la opción volver.
                     */

                    if (
                        urlActual.includes(
                            'controller=resultado'
                        ) &&
                        urlActual.includes(
                            'action=index'
                        )
                    ) {


                        if (modalActual) {

                            modalActual.hide();

                        }


                        setTimeout(
                            function () {

                                recargarListado();

                            },
                            300
                        );

                    }


                } catch (error) {

                    console.warn(
                        'No fue posible consultar la URL del iframe.',
                        error
                    );

                }

            }
        );



        /* =====================================================
           RECARGAR LISTADO CONSERVANDO CONTEXTO
           ===================================================== */

        function recargarListado() {


            const areaId =
                areaTrabajo
                    ? parseInt(
                        areaTrabajo.value,
                        10
                    ) || 0
                    : 0;


            const buscar =
                buscador
                    ? buscador.value.trim()
                    : '';


            let url =
                'index.php?controller=resultado&action=index';


            const parametros = [];


            if (areaId > 0) {

                parametros.push(
                    'area_id=' +
                    encodeURIComponent(
                        areaId
                    )
                );

            }


            if (buscar !== '') {

                parametros.push(
                    'buscar=' +
                    encodeURIComponent(
                        buscar
                    )
                );

            }


            if (
                parametros.length > 0
            ) {

                url +=
                    '&' +
                    parametros.join('&');

            }


            window.location.href =
                url;

        }



        /* =====================================================
           EVENTOS
           ===================================================== */

        buscador.addEventListener(
            'input',
            function () {

                actualizarEnlacesContexto();

                actualizarTabla();

            }
        );


        registrosPorPagina.addEventListener(
            'change',
            function () {

                paginaActual = 1;

                renderizar();

            }
        );



        /* =====================================================
           BOTONES QUE ABREN MODAL
           ===================================================== */

        document
            .querySelectorAll(
                '.resultado-abrir-modal'
            )
            .forEach(
                function (enlace) {


                    enlace.addEventListener(
                        'click',
                        function (evento) {


                            evento.preventDefault();


                            abrirModalResultado(
                                enlace
                            );

                        }
                    );

                }
            );



        /* =====================================================
           CERRAR / LIMPIAR IFRAME
           ===================================================== */

        modalElement.addEventListener(
            'hidden.bs.modal',
            function () {


                iframeResultado.src =
                    'about:blank';


                modalCargando.style.display =
                    'flex';


                modalSubtitulo.textContent =
                    'Cargando examen...';


                modalActual =
                    null;

            }
        );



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
           INICIALIZAR
           ===================================================== */

        actualizarEnlacesContexto();


        /*
         * Si existe una búsqueda recibida por URL,
         * se aplica inmediatamente.
         */

        if (
            buscador &&
            buscador.value.trim() !== ''
        ) {

            actualizarTabla();

        } else {

            renderizar();

        }


    }
);

</script>


<?php

require_once __DIR__ . '/../layout/footer.php';

?>