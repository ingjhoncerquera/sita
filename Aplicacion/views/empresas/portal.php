<?php



/*
|--------------------------------------------------------------------------
| DATOS DE LA EMPRESA
|--------------------------------------------------------------------------
*/

$empresaNombre =
    $empresa['nombre'] ?? 'Empresa';

$empresaNit =
    $empresa['nit'] ?? '';

$empresaSigla =
    $empresa['sigla'] ?? '';

$empresaMunicipio =
    $empresa['municipio'] ?? '';


/*
|--------------------------------------------------------------------------
| VALIDAR CONTRATOS
|--------------------------------------------------------------------------
*/

if (
    !isset($contratos) ||
    !is_array($contratos)
) {

    $contratos = [];
}


/*
|--------------------------------------------------------------------------
| VALIDAR FACTURAS
|--------------------------------------------------------------------------
*/

if (
    !isset($facturas) ||
    !is_array($facturas)
) {

    $facturas = [];
}


/*
|--------------------------------------------------------------------------
| VALIDAR HISTÓRICO
|--------------------------------------------------------------------------
*/

if (
    !isset($historico) ||
    !is_array($historico)
) {

    $historico = [];
}


/*
|--------------------------------------------------------------------------
| VALIDAR CONTRATO VIGENTE
|--------------------------------------------------------------------------
*/

if (
    !isset($contratoVigente) ||
    !is_array($contratoVigente)
) {

    $contratoVigente = null;
}


/*
|--------------------------------------------------------------------------
| VALIDAR CONTRATO MOSTRADO
|--------------------------------------------------------------------------
*/

if (
    !isset($contratoMostrado) ||
    !is_array($contratoMostrado)
) {

    $contratoMostrado = null;
}


/*
|--------------------------------------------------------------------------
| VALIDAR CONTRATO CONSULTA
|--------------------------------------------------------------------------
*/

if (
    !isset($contratoConsulta) ||
    !is_array($contratoConsulta)
) {

    $contratoConsulta = null;
}


/*
|--------------------------------------------------------------------------
| VALIDAR HISTÓRICO ACTIVO
|--------------------------------------------------------------------------
*/

$esHistorico =
    isset($esHistorico)
        ? (bool)$esHistorico
        : false;


/*
|--------------------------------------------------------------------------
| CONTRATOS VIGENTES
|--------------------------------------------------------------------------
*/

$contratosActivos = 0;

$hoy =
    date('Y-m-d');


foreach (
    $contratos as $contrato
) {

    if (
        ($contrato['estado'] ?? '') ===
        'Activo' &&
        !empty(
            $contrato['fecha_inicio']
        ) &&
        !empty(
            $contrato['fecha_fin']
        ) &&
        $contrato['fecha_inicio'] <=
        $hoy &&
        $contrato['fecha_fin'] >=
        $hoy
    ) {

        $contratosActivos++;
    }
}


/*
|--------------------------------------------------------------------------
| FORMATEAR FECHA
|--------------------------------------------------------------------------
*/

$formatearFecha =
    static function ($fecha) {

        if (
            $fecha === null ||
            trim((string)$fecha) === ''
        ) {

            return '';
        }


        $timestamp =
            strtotime(
                (string)$fecha
            );


        if (
            $timestamp === false
        ) {

            return '';
        }


        return date(
            'd/m/Y',
            $timestamp
        );
    };


/*
|--------------------------------------------------------------------------
| FORMATEAR FECHA Y HORA
|--------------------------------------------------------------------------
*/

$formatearFechaHora =
    static function ($fecha) {

        if (
            $fecha === null ||
            trim((string)$fecha) === ''
        ) {

            return '';
        }


        $timestamp =
            strtotime(
                (string)$fecha
            );


        if (
            $timestamp === false
        ) {

            return '';
        }


        return date(
            'd/m/Y H:i',
            $timestamp
        );
    };


/*
|--------------------------------------------------------------------------
| TOTAL DE AUTORIZACIONES
|--------------------------------------------------------------------------
*/

$totalAutorizaciones =
    count($facturas);


/*
|--------------------------------------------------------------------------
| DATOS DEL CONTRATO MOSTRADO
|--------------------------------------------------------------------------
*/

$nombreContratoMostrado =
    $contratoMostrado['nombre']
    ?? '';

$idContratoMostrado =
    isset(
        $contratoMostrado['id_contrato']
    )
        ? (int)
            $contratoMostrado['id_contrato']
        : 0;

$fechaInicioContratoMostrado =
    $formatearFecha(
        $contratoMostrado['fecha_inicio']
        ?? ''
    );

$fechaFinContratoMostrado =
    $formatearFecha(
        $contratoMostrado['fecha_fin']
        ?? ''
    );


/*
|--------------------------------------------------------------------------
| URL PARA VOLVER A LA VIGENCIA ACTUAL
|--------------------------------------------------------------------------
*/

$urlPortalActual =
    'index.php?controller=Empresa&action=portal';

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>
    Portal empresarial | Laboratorio
</title>

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
>

<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
>

<link
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
    rel="stylesheet"
>

<style>

body {

    font-family: 'Poppins', sans-serif;

    background-color: #f5f7fb;

    min-height: 100vh;

}


.portal-navbar {

    background: #ffffff;

    border-bottom: 1px solid #e5e7eb;

    box-shadow:
        0 2px 10px
        rgba(0, 0, 0, 0.04);

}


.portal-brand {

    font-size: 1.15rem;

    font-weight: 600;

    color: #212529;

    text-decoration: none;

}


.portal-brand:hover {

    color: #212529;

}

/*
|--------------------------------------------------------------------------
| MENÚ DEL USUARIO
|--------------------------------------------------------------------------
*/

.portal-user-button {

    border-radius: 8px;

    font-size: 0.82rem;

    font-weight: 500;

    padding: 7px 11px;

}


.portal-user-name {

     max-width: 130px;

    overflow: hidden;

    text-overflow: ellipsis;

    white-space: nowrap;

}


.portal-user-menu {

    min-width: 190px;

    border: 0;

    box-shadow:
        0 8px 25px
        rgba(0, 0, 0, 0.10);

    border-radius: 10px;

}


.portal-user-menu .dropdown-item {

    font-size: 0.82rem;

    padding: 9px 14px;

}


.portal-user-menu .dropdown-item i {

    width: 20px;

}

.portal-container {

    max-width: 1180px;

    margin: 0 auto;

    padding: 35px 20px 50px;

}


.welcome-card {

    background: #ffffff;

    border: 0;

    border-radius: 16px;

    box-shadow:
        0 4px 20px
        rgba(0, 0, 0, 0.05);

    margin-bottom: 25px;

}


.welcome-icon {

    width: 58px;

    height: 58px;

    border-radius: 14px;

    display: flex;

    align-items: center;

    justify-content: center;

    background: #eef4ff;

    color: #0d6efd;

    font-size: 1.6rem;

    flex-shrink: 0;

}


.welcome-title {

    font-size: 1.45rem;

    font-weight: 600;

    margin-bottom: 4px;

    color: #212529;

}


.welcome-text {

    color: #6c757d;

    margin-bottom: 0;

    font-size: 0.92rem;

}


.company-data {

    color: #495057;

    font-size: 0.84rem;

}


.company-data span {

    display: inline-block;

    margin-right: 18px;

    margin-top: 4px;

}


.company-status {

    color: #0f5132;

    background: #d1e7dd;

    border-radius: 20px;

    padding: 6px 11px;

    font-size: 0.74rem;

    font-weight: 500;

    white-space: nowrap;

}


.summary-card {

    background: #ffffff;

    border: 0;

    border-radius: 14px;

    box-shadow:
        0 4px 20px
        rgba(0, 0, 0, 0.05);

    height: 100%;

}


.summary-icon {

    width: 42px;

    height: 42px;

    border-radius: 10px;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 1.15rem;

}


.summary-icon-blue {

    background: #eef4ff;

    color: #0d6efd;

}


.summary-icon-green {

    background: #eaf7ef;

    color: #198754;

}


.summary-icon-cyan {

    background: #e9f7fb;

    color: #0dcaf0;

}


.summary-label {

    color: #6c757d;

    font-size: 0.78rem;

}


.summary-value {

    color: #212529;

    font-size: 1.55rem;

    font-weight: 600;

    line-height: 1.2;

    margin-top: 3px;

}


.summary-detail {

    color: #6c757d;

    font-size: 0.72rem;

    margin-top: 5px;

}


.section-card {

    background: #ffffff;

    border: 0;

    border-radius: 16px;

    box-shadow:
        0 4px 20px
        rgba(0, 0, 0, 0.05);

    overflow: hidden;

}


.section-header {

    padding: 20px 24px;

    border-bottom: 1px solid #edf0f2;

}


.section-title {

    font-size: 1.05rem;

    font-weight: 600;

    margin: 0;

    color: #212529;

}


.section-subtitle {

    font-size: 0.82rem;

    color: #6c757d;

    margin: 4px 0 0;

}


.contract-list {

    padding: 18px;

}


.contract-item {

    border: 1px solid #e9ecef;

    border-radius: 12px;

    background: #ffffff;

    padding: 15px 17px;

    margin-bottom: 10px;

}


.contract-item:last-child {

    margin-bottom: 0;

}


.contract-icon {

    width: 40px;

    height: 40px;

    min-width: 40px;

    border-radius: 10px;

    display: flex;

    align-items: center;

    justify-content: center;

    background: #eef4ff;

    color: #0d6efd;

}


.contract-name {

    font-size: 0.88rem;

    font-weight: 600;

    color: #212529;

}


.contract-id {

    color: #6c757d;

    font-size: 0.72rem;

    margin-top: 2px;

}


.contract-data {

    color: #495057;

    font-size: 0.77rem;

}


.contract-data i {

    color: #6c757d;

}


.badge-active {

    background: #d1e7dd;

    color: #0f5132;

    font-weight: 500;

    padding: 5px 9px;

}


.badge-inactive {

    background: #e9ecef;

    color: #495057;

    font-weight: 500;

    padding: 5px 9px;

}


.authorization-list {

    padding: 18px;

}


.authorization-item {

    border: 1px solid #e9ecef;

    border-radius: 12px;

    background: #ffffff;

    margin-bottom: 10px;

    overflow: hidden;

}


.authorization-item:last-child {

    margin-bottom: 0;

}


.authorization-header {

    padding: 14px 17px;

    background: #f8f9fa;

}


.authorization-toggle {

    width: 100%;

    border: 0;

    background: transparent;

    padding: 0;

    text-align: left;

    color: #212529;

}


.authorization-toggle:focus {

    outline: none;

    box-shadow: none;

}


.authorization-main {

    display: flex;

    align-items: center;

    gap: 12px;

    min-width: 0;

}


.authorization-icon {

    width: 38px;

    height: 38px;

    min-width: 38px;

    border-radius: 10px;

    display: flex;

    align-items: center;

    justify-content: center;

    background: #eef4ff;

    color: #0d6efd;

    font-size: 1rem;

}


.authorization-title {

    font-size: 0.9rem;

    font-weight: 600;

    color: #212529;

    margin: 0;

}


.authorization-date {

    font-size: 0.73rem;

    color: #6c757d;

    margin-top: 2px;

}


.authorization-summary {

    display: flex;

    align-items: center;

    gap: 8px;

    flex-wrap: wrap;

}


.authorization-count {

    font-size: 0.74rem;

    color: #495057;

    background: #ffffff;

    border: 1px solid #dee2e6;

    border-radius: 20px;

    padding: 5px 9px;

    white-space: nowrap;

}


.authorization-arrow {

    transition:
        transform 0.2s ease;

    color: #6c757d;

    font-size: 0.9rem;

}


.authorization-toggle[aria-expanded="true"]
.authorization-arrow {

    transform:
        rotate(180deg);

}


.authorization-content {

    border-top: 1px solid #e9ecef;

}


.authorization-information {

    padding: 17px;

    background: #ffffff;

    border-bottom: 1px solid #edf0f2;

}


.information-box {

    background: #f8f9fa;

    border: 1px solid #e9ecef;

    border-radius: 10px;

    padding: 12px 14px;

    height: 100%;

}


.information-label {

    color: #6c757d;

    font-size: 0.7rem;

    margin-bottom: 3px;

}


.information-value {

    color: #212529;

    font-size: 0.82rem;

    font-weight: 500;

}


.table {

    margin-bottom: 0;

}


.table thead th {

    font-size: 0.75rem;

    font-weight: 600;

    text-transform: uppercase;

    letter-spacing: 0.02em;

    color: #6c757d;

    background: #ffffff;

    border-bottom: 1px solid #e9ecef;

    padding: 11px 16px;

    white-space: nowrap;

}


.table tbody td {

    padding: 13px 16px;

    vertical-align: middle;

    font-size: 0.82rem;

    border-color: #edf0f2;

}


.table tbody tr:last-child td {

    border-bottom: 0;

}


.exam-name {

    font-weight: 500;

    color: #212529;

}


.exam-detail {

    font-size: 0.72rem;

    color: #6c757d;

    margin-top: 2px;

}


.badge-result {

    background: #d1e7dd;

    color: #0f5132;

    font-weight: 500;

    padding: 5px 9px;

}


.badge-process {

    background: #fff3cd;

    color: #664d03;

    font-weight: 500;

    padding: 5px 9px;

}


.badge-sample {

    background: #cff4fc;

    color: #055160;

    font-weight: 500;

    padding: 5px 9px;

}


.badge-neutral {

    background: #e9ecef;

    color: #495057;

    font-weight: 500;

    padding: 5px 9px;

}


/*
|--------------------------------------------------------------------------
| BOTÓN PDF
|--------------------------------------------------------------------------
*/

.btn-pdf {

    border-radius: 7px;

    font-size: 0.74rem;

    font-weight: 500;

    padding: 6px 10px;

    white-space: nowrap;

}


/*
|--------------------------------------------------------------------------
| BUSCADOR
|--------------------------------------------------------------------------
*/

.portal-search-box {

    background: #ffffff;

    border: 1px solid #e9ecef;

    border-radius: 12px;

    padding: 14px 16px;

    margin: 18px;

}


.portal-search-wrapper {

    position: relative;

}


.portal-search-icon {

    position: absolute;

    left: 13px;

    top: 50%;

    transform: translateY(-50%);

    color: #6c757d;

    pointer-events: none;

}


.portal-search-input {

    border-radius: 9px;

    border: 1px solid #dee2e6;

    padding-left: 38px;

    padding-right: 42px;

    font-size: 0.82rem;

    height: 42px;

}


.portal-search-input:focus {

    border-color: #86b7fe;

    box-shadow:
        0 0 0 0.15rem
        rgba(13, 110, 253, 0.10);

}


.portal-search-clear {

    position: absolute;

    right: 10px;

    top: 50%;

    transform: translateY(-50%);

    border: 0;

    background: transparent;

    color: #6c757d;

    display: none;

    padding: 4px 7px;

}


.portal-search-clear:hover {

    color: #212529;

}


.search-information {

    color: #6c757d;

    font-size: 0.73rem;

    margin-top: 8px;

}


.search-information strong {

    color: #495057;

    font-weight: 600;

}


/*
|--------------------------------------------------------------------------
| PAGINADOR
|--------------------------------------------------------------------------
*/

.portal-pagination {

    padding: 16px 18px;

    border-top: 1px solid #edf0f2;

    background: #ffffff;

}


.portal-pagination .pagination {

    margin-bottom: 0;

}


.portal-pagination .page-link {

    font-size: 0.76rem;

    color: #495057;

    border-color: #dee2e6;

    padding: 6px 10px;

}


.portal-pagination .page-item.active .page-link {

    background-color: #0d6efd;

    border-color: #0d6efd;

    color: #ffffff;

}


.portal-pagination .page-item.disabled .page-link {

    color: #adb5bd;

    background-color: #ffffff;

}


.pagination-info {

    color: #6c757d;

    font-size: 0.73rem;

}


.search-empty {

    display: none;

    padding: 45px 20px;

    text-align: center;

}


.search-empty .empty-icon {

    margin-bottom: 14px;

}


.empty-state {

    padding: 55px 25px;

    text-align: center;

}


.empty-icon {

    width: 70px;

    height: 70px;

    margin: 0 auto 18px;

    border-radius: 50%;

    display: flex;

    align-items: center;

    justify-content: center;

    background: #f1f3f5;

    color: #6c757d;

    font-size: 1.8rem;

}


.empty-title {

    font-size: 1.05rem;

    font-weight: 600;

    color: #343a40;

    margin-bottom: 6px;

}


.empty-text {

    color: #6c757d;

    font-size: 0.85rem;

    max-width: 520px;

    margin: 0 auto;

}


.portal-footer {

    text-align: center;

    padding: 25px 20px;

    color: #8a9198;

    font-size: 0.75rem;

}


/*
|--------------------------------------------------------------------------
| TARJETA VIGENCIA ACTUAL
|--------------------------------------------------------------------------
*/

.current-contract-card {

    background: #ffffff;

    border: 1px solid #dbe7f7;

    border-radius: 14px;

    box-shadow:
        0 4px 20px
        rgba(0, 0, 0, 0.04);

}


.current-contract-icon {

    width: 45px;

    height: 45px;

    border-radius: 11px;

    display: flex;

    align-items: center;

    justify-content: center;

    background: #eef4ff;

    color: #0d6efd;

    font-size: 1.2rem;

}


.current-contract-title {

    font-size: 0.78rem;

    color: #6c757d;

    margin-bottom: 2px;

}


.current-contract-name {

    font-size: 0.95rem;

    font-weight: 600;

    color: #212529;

}


.current-contract-date {

    font-size: 0.75rem;

    color: #6c757d;

}


/*
|--------------------------------------------------------------------------
| HISTÓRICO
|--------------------------------------------------------------------------
*/

.history-item {

    border: 1px solid #e9ecef;

    border-radius: 11px;

    padding: 13px 15px;

    margin-bottom: 9px;

    background: #ffffff;

}


.history-item:last-child {

    margin-bottom: 0;

}


.history-name {

    font-size: 0.84rem;

    font-weight: 600;

    color: #212529;

}


.history-data {

    font-size: 0.72rem;

    color: #6c757d;

    margin-top: 3px;

}


.history-count {

    font-size: 0.72rem;

    color: #495057;

}


.history-empty {

    padding: 35px 20px;

    text-align: center;

}


.history-empty-icon {

    width: 60px;

    height: 60px;

    margin: 0 auto 14px;

    border-radius: 50%;

    display: flex;

    align-items: center;

    justify-content: center;

    background: #f1f3f5;

    color: #6c757d;

    font-size: 1.5rem;

}


.history-modal .modal-content {

    border: 0;

    border-radius: 15px;

    overflow: hidden;

}


.history-modal .modal-header {

    border-bottom: 1px solid #edf0f2;

    padding: 18px 20px;

}


.history-modal .modal-title {

    font-size: 1rem;

    font-weight: 600;

}


.history-modal .modal-body {

    padding: 18px;

}


.history-modal .modal-footer {

    border-top: 1px solid #edf0f2;

}


.historical-banner {

    background: #fff8e1;

    border: 1px solid #ffe69c;

    color: #664d03;

    border-radius: 12px;

    padding: 13px 15px;

    margin-bottom: 20px;

    font-size: 0.8rem;

}


.historical-banner strong {

    font-weight: 600;

}


@media (max-width: 767.98px) {

    .portal-container {

        padding: 25px 12px 35px;

    }


    .welcome-card {

        border-radius: 12px;

    }


    .section-card {

        border-radius: 12px;

    }


    .welcome-title {

        font-size: 1.2rem;

    }


    .section-header {

        padding: 17px;

    }


    .contract-list,

    .authorization-list {

        padding: 12px;

    }


    .authorization-header {

        padding: 13px;

    }


    .authorization-main {

        gap: 9px;

    }


    .authorization-icon {

        width: 34px;

        height: 34px;

        min-width: 34px;

    }


    .authorization-summary {

        margin-top: 8px;

    }


    .company-data span {

        margin-right: 10px;

    }


    .table thead th,

    .table tbody td {

        padding: 11px 12px;

    }


    .portal-search-box {

        margin: 12px;

    }


    .portal-pagination {

        padding: 14px 12px;

    }


    .pagination-info {

        width: 100%;

        text-align: center;

        margin-bottom: 10px;

    }


    .portal-pagination .pagination {

        justify-content: center;

        flex-wrap: wrap;

    }

}

</style>

</head>

<body>

<!-- ======================================================================
     NAVBAR
     ====================================================================== -->

<nav class="navbar portal-navbar">

<div class="container-fluid px-3 px-md-4">

    <!-- ==============================================================
         MARCA
         ============================================================== -->

    <a
        href="index.php?controller=Empresa&action=portal"
        class="portal-brand"
    >

        <i class="bi bi-building me-2 text-primary"></i>

        Portal empresarial

    </a>


    <!-- ==============================================================
         MENÚ DEL USUARIO
         ============================================================== -->

    <div class="dropdown">

        <button
            class="btn btn-outline-secondary dropdown-toggle portal-user-button"
            type="button"
            id="menuEmpresa"
            data-bs-toggle="dropdown"
            aria-expanded="false"
        >

            <i class="bi bi-person-circle me-1"></i>

            <span class="portal-user-name">

                <?= e(
                    Auth::nombre() !== ''
                        ? Auth::nombre()
                        : $empresaNombre
                ) ?>

            </span>

        </button>


        <ul
            class="dropdown-menu dropdown-menu-end portal-user-menu"
            aria-labelledby="menuEmpresa"
        >


            <!-- ======================================================
                 MI PERFIL
                 ====================================================== -->

            <li>

                <a
                    class="dropdown-item"
                    href="#"
                    data-bs-toggle="modal"
                    data-bs-target="#modalPerfil"
                >

                    <i class="bi bi-person"></i>

                    Mi perfil

                </a>

            </li>


            <li>

                <hr class="dropdown-divider">

            </li>


            <!-- ======================================================
                 CERRAR SESIÓN
                 ====================================================== -->

            <li>

                <a
                    class="dropdown-item"
                    href="index.php?controller=auth&action=logout"
                >

                    <i class="bi bi-box-arrow-right"></i>

                    Cerrar sesión

                </a>

            </li>


        </ul>

    </div>

</div>

</nav>

<!-- ======================================================================
     MODAL MI PERFIL
     ====================================================================== -->

<?php

require_once __DIR__ .
    '/../perfil/modal.php';

?>


<!-- ======================================================================
     CONTENIDO
     ====================================================================== -->

<main class="portal-container">


<!-- ======================================================================
     INFORMACIÓN DE LA EMPRESA
     ====================================================================== -->

<div class="card welcome-card">

<div class="card-body p-4">

    <div class="row align-items-center">

        <div class="col-md-9">

            <div class="d-flex align-items-center">

                <div class="welcome-icon me-3">

                    <i class="bi bi-building"></i>

                </div>


                <div>

                    <h1 class="welcome-title">

                        <?= e($empresaNombre) ?>

                    </h1>


                    <p class="welcome-text">

                        Portal de consulta empresarial de servicios
                        y resultados de laboratorio.

                    </p>


                    <div class="company-data mt-1">


                        <?php if (
                            $empresaSigla !== ''
                        ): ?>

                            <span>

                                <i class="bi bi-bookmark me-1"></i>

                                <?= e(
                                    $empresaSigla
                                ) ?>

                            </span>

                        <?php endif; ?>


                        <?php if (
                            $empresaNit !== ''
                        ): ?>

                            <span>

                                <i class="bi bi-card-text me-1"></i>

                                NIT:
                                <?= e(
                                    $empresaNit
                                ) ?>

                            </span>

                        <?php endif; ?>


                        <?php if (
                            $empresaMunicipio !== ''
                        ): ?>

                            <span>

                                <i class="bi bi-geo-alt me-1"></i>

                                <?= e(
                                    $empresaMunicipio
                                ) ?>

                            </span>

                        <?php endif; ?>


                    </div>

                </div>

            </div>

        </div>


        <div class="col-md-3 text-md-end mt-3 mt-md-0">

            <span class="company-status">

                <i class="bi bi-check-circle me-1"></i>

                Empresa activa

            </span>

        </div>

    </div>

</div>

</div>


<!-- ======================================================================
     AVISO SI SE ESTÁ CONSULTANDO HISTÓRICO
     ====================================================================== -->

<?php if (
    $esHistorico &&
    $contratoMostrado
): ?>


<div class="historical-banner">

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">

        <div>

            <i class="bi bi-clock-history me-1"></i>

            <strong>
                Consulta histórica
            </strong>

            — Está consultando las autorizaciones correspondientes al contrato

            <strong>
                <?= e(
                    $nombreContratoMostrado !== ''
                        ? $nombreContratoMostrado
                        : 'seleccionado'
                ) ?>
            </strong>.

        </div>


        <a
            href="<?= e(
                $urlPortalActual
            ) ?>"
            class="btn btn-sm btn-outline-primary"
        >

            <i class="bi bi-arrow-left me-1"></i>

            Volver a vigencia actual

        </a>

    </div>

</div>


<?php endif; ?>


<!-- ======================================================================
     VIGENCIA ACTUAL / CONTRATO MOSTRADO
     ====================================================================== -->

<div class="current-contract-card mb-4">

<div class="card-body p-3 p-md-4">

    <div class="row align-items-center g-3">

        <div class="col-lg-7">

            <div class="d-flex align-items-center">

                <div class="current-contract-icon me-3">

                    <i class="bi bi-file-earmark-check"></i>

                </div>


                <div>

                    <div class="current-contract-title">

                        <?= $esHistorico
                            ? 'Vigencia consultada'
                            : 'Vigencia actual' ?>

                    </div>


                    <?php if (
                        $contratoMostrado
                    ): ?>

                        <div class="current-contract-name">

                            <?= e(
                                $nombreContratoMostrado !== ''
                                    ? $nombreContratoMostrado
                                    : 'Contrato sin nombre'
                            ) ?>

                        </div>


                        <div class="current-contract-date">

                            <i class="bi bi-calendar3 me-1"></i>

                            <?= e(
                                $fechaInicioContratoMostrado !== ''
                                    ? $fechaInicioContratoMostrado
                                    : '-'
                            ) ?>

                            &nbsp;–&nbsp;

                            <?= e(
                                $fechaFinContratoMostrado !== ''
                                    ? $fechaFinContratoMostrado
                                    : '-'
                            ) ?>

                            <?php if (
                                $idContratoMostrado > 0
                            ): ?>

                                <span class="ms-2">

                                    · Contrato #

                                    <?= $idContratoMostrado ?>

                                </span>

                            <?php endif; ?>

                        </div>

                    <?php else: ?>

                        <div class="current-contract-name">

                            No existe una vigencia contractual activa

                        </div>


                        <div class="current-contract-date">

                            Actualmente no hay un contrato vigente
                            para esta empresa.

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>


        <div class="col-lg-5 text-lg-end">

            <?php if (
                $contratoMostrado
            ): ?>

                <?php if (
                    $esHistorico
                ): ?>

                    <span class="badge badge-inactive me-1">

                        <i class="bi bi-clock-history me-1"></i>

                        Histórico

                    </span>

                <?php else: ?>

                    <span class="badge badge-active me-1">

                        <i class="bi bi-check-circle me-1"></i>

                        Vigencia actual

                    </span>

                <?php endif; ?>


                <span class="badge badge-active">

                    <i class="bi bi-receipt me-1"></i>

                    <?= (int)$totalFacturas ?>

                    autorización(es)

                </span>

            <?php else: ?>

                <span class="badge badge-inactive">

                    Sin contrato vigente

                </span>

            <?php endif; ?>

        </div>

    </div>

</div>

</div>


<!-- ======================================================================
     RESUMEN
     ====================================================================== -->

<div class="row g-3 mb-4">


<div class="col-md-4">

    <div class="card summary-card">

        <div class="card-body p-3">

            <div class="d-flex align-items-start">

                <div class="summary-icon summary-icon-blue me-3">

                    <i class="bi bi-file-earmark-text"></i>

                </div>


                <div>

                    <div class="summary-label">

                        Contratos

                    </div>


                    <div class="summary-value">

                        <?= count(
                            $contratos
                        ) ?>

                    </div>


                    <div class="summary-detail">

                        <?= $contratosActivos ?>

                        vigente(s) actualmente

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<div class="col-md-4">

    <div class="card summary-card">

        <div class="card-body p-3">

            <div class="d-flex align-items-start">

                <div class="summary-icon summary-icon-green me-3">

                    <i class="bi bi-receipt"></i>

                </div>


                <div>

                    <div class="summary-label">

                        <?= $esHistorico
                            ? 'Autorizaciones históricas'
                            : 'Autorizaciones de la vigencia' ?>

                    </div>


                    <div class="summary-value">

                        <?= (int)$totalFacturas ?>

                    </div>


                    <div class="summary-detail">

                        <?= $esHistorico
                            ? 'Del contrato consultado'
                            : 'Del contrato vigente' ?>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<div class="col-md-4">

    <div class="card summary-card">

        <div class="card-body p-3">

            <div class="d-flex align-items-start">

                <div class="summary-icon summary-icon-cyan me-3">

                    <i class="bi bi-clipboard2-pulse"></i>

                </div>


                <div>

                    <div class="summary-label">

                        <?= $esHistorico
                            ? 'Exámenes históricos'
                            : 'Exámenes de la vigencia' ?>

                    </div>


                    <div class="summary-value">

                        <?= (int)$totalExamenes ?>

                    </div>


                    <div class="summary-detail">

                        <?= $esHistorico
                            ? 'Del contrato consultado'
                            : 'Del contrato vigente' ?>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


</div>


<!-- ======================================================================
     CONTRATOS
     ====================================================================== -->

<div class="card section-card mb-4">


<div class="section-header">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

        <div>

            <h2 class="section-title">

                <i class="bi bi-file-earmark-text me-2 text-primary"></i>

                Mis contratos

            </h2>


            <p class="section-subtitle">

                Consulte los contratos registrados y su período de vigencia.

            </p>

        </div>


        <?php if (
            count($historico) > 0
        ): ?>

            <button
                type="button"
                class="btn btn-outline-primary btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#modalHistorico"
            >

                <i class="bi bi-clock-history me-1"></i>

                Histórico por vigencia

            </button>

        <?php endif; ?>

    </div>

</div>


<?php if (
    count($contratos) > 0
): ?>


    <div class="contract-list">


        <?php foreach (
            $contratos as $contrato
        ): ?>


            <?php

            $estadoContrato =
                $contrato['estado'] ?? '';


            $fechaInicio =
                $formatearFecha(
                    $contrato[
                        'fecha_inicio'
                    ] ?? ''
                );


            $fechaFin =
                $formatearFecha(
                    $contrato[
                        'fecha_fin'
                    ] ?? ''
                );


            $esVigente =
                (
                    $estadoContrato ===
                    'Activo' &&

                    !empty(
                        $contrato[
                            'fecha_inicio'
                        ]
                    ) &&

                    !empty(
                        $contrato[
                            'fecha_fin'
                        ]
                    ) &&

                    $contrato[
                        'fecha_inicio'
                    ] <= $hoy &&

                    $contrato[
                        'fecha_fin'
                    ] >= $hoy
                );


            $idContratoLista =
                isset(
                    $contrato[
                        'id_contrato'
                    ]
                )
                    ? (int)
                        $contrato[
                            'id_contrato'
                        ]
                    : 0;


            $esContratoMostrado =
                $idContratoMostrado > 0 &&
                $idContratoLista ===
                $idContratoMostrado;

            ?>


            <div class="contract-item">


                <div class="row align-items-center g-3">


                    <div class="col-lg-4">

                        <div class="d-flex align-items-center">

                            <div class="contract-icon me-3">

                                <i class="bi bi-file-earmark-text"></i>

                            </div>


                            <div>

                                <div class="contract-name">

                                    <?= e(
                                        $contrato[
                                            'nombre'
                                        ] ??
                                        'Sin nombre'
                                    ) ?>

                                </div>


                                <div class="contract-id">

                                    Contrato #

                                    <?= $idContratoLista ?>

                                </div>

                            </div>

                        </div>

                    </div>


                    <div class="col-6 col-lg-2">

                        <div class="information-label">

                            Fecha de inicio

                        </div>


                        <div class="contract-data">

                            <i class="bi bi-calendar3 me-1"></i>

                            <?= e(
                                $fechaInicio !== ''
                                    ? $fechaInicio
                                    : '-'
                            ) ?>

                        </div>

                    </div>


                    <div class="col-6 col-lg-2">

                        <div class="information-label">

                            Fecha de finalización

                        </div>


                        <div class="contract-data">

                            <i class="bi bi-calendar3 me-1"></i>

                            <?= e(
                                $fechaFin !== ''
                                    ? $fechaFin
                                    : '-'
                            ) ?>

                        </div>

                    </div>


                    <div class="col-6 col-lg-2">

                        <div class="information-label">

                            Vigencia

                        </div>


                        <?php if (
                            $esVigente
                        ): ?>

                            <span class="badge badge-active">

                                <i class="bi bi-check-circle me-1"></i>

                                Vigente

                            </span>

                        <?php elseif (
                            $esContratoMostrado &&
                            $esHistorico
                        ): ?>

                            <span class="badge badge-inactive">

                                <i class="bi bi-clock-history me-1"></i>

                                Consultado

                            </span>

                        <?php else: ?>

                            <span class="badge badge-inactive">

                                <?= e(
                                    $estadoContrato !== ''
                                        ? $estadoContrato
                                        : 'Histórico'
                                ) ?>

                            </span>

                        <?php endif; ?>

                    </div>


                    <div class="col-6 col-lg-2 text-lg-end">

                        <div class="information-label">

                            Estado

                        </div>


                        <?php if (
                            $estadoContrato ===
                            'Activo'
                        ): ?>

                            <span class="badge badge-active">

                                Activo

                            </span>

                        <?php else: ?>

                            <span class="badge badge-inactive">

                                <?= e(
                                    $estadoContrato !== ''
                                        ? $estadoContrato
                                        : 'Sin estado'
                                ) ?>

                            </span>

                        <?php endif; ?>

                    </div>


                </div>


            </div>


        <?php endforeach; ?>


    </div>


<?php else: ?>


    <div class="empty-state">

        <div class="empty-icon">

            <i class="bi bi-file-earmark-text"></i>

        </div>


        <div class="empty-title">

            No hay contratos registrados

        </div>


        <p class="empty-text">

            Actualmente no existen contratos registrados
            para esta empresa.

        </p>

    </div>


<?php endif; ?>


</div>


<!-- ======================================================================
     AUTORIZACIONES Y EXÁMENES
     ====================================================================== -->

<div class="card section-card">


<div class="section-header">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

        <div>

            <h2 class="section-title">

                <i class="bi bi-receipt me-2 text-primary"></i>

                <?= $esHistorico
                    ? 'Autorizaciones y exámenes históricos'
                    : 'Autorizaciones y exámenes de la vigencia actual' ?>

            </h2>


            <p class="section-subtitle">

                <?= $esHistorico
                    ? 'Consulta de empleados, autorizaciones, exámenes y resultados correspondientes a esta vigencia anterior.'
                    : 'Consulte los empleados, autorizaciones, exámenes y resultados correspondientes únicamente al contrato vigente.' ?>

            </p>

        </div>


        <?php if (
            $esHistorico
        ): ?>

            <a
                href="<?= e(
                    $urlPortalActual
                ) ?>"
                class="btn btn-outline-primary btn-sm"
            >

                <i class="bi bi-arrow-left me-1"></i>

                Vigencia actual

            </a>

        <?php endif; ?>

    </div>

</div>


<?php if (
    count($facturas) > 0
): ?>


    <!-- ==============================================================
         BUSCADOR
         ============================================================== -->

    <div class="portal-search-box">


        <div class="portal-search-wrapper">

            <i class="bi bi-search portal-search-icon"></i>


            <input
                type="text"
                id="buscadorEmpresa"
                class="form-control portal-search-input"
                placeholder="Buscar por paciente, identificación, autorización, factura o contrato..."
                autocomplete="off"
            >


            <button
                type="button"
                id="limpiarBuscador"
                class="portal-search-clear"
                title="Limpiar búsqueda"
            >

                <i class="bi bi-x-circle"></i>

            </button>

        </div>


        <div
            id="informacionBusqueda"
            class="search-information"
        >

            Mostrando
            <strong id="cantidadVisible">
                0
            </strong>
            de
            <strong id="cantidadTotal">
                0
            </strong>
            autorizaciones.

        </div>


    </div>


    <!-- ==============================================================
         LISTA
         ============================================================== -->

    <div
        id="listaAutorizaciones"
        class="authorization-list"
    >


        <?php

        $numeroAutorizacion =
            0;

        ?>


        <?php foreach (
            $facturas as $factura
        ): ?>


            <?php

            $numeroAutorizacion++;


            $idFactura =
                isset(
                    $factura[
                        'id_factura'
                    ]
                )
                    ? (int)$factura[
                        'id_factura'
                    ]
                    : 0;


            $idCollapse =
                'empresa_autorizacion_' .
                $numeroAutorizacion;


            $autorizacion =
                trim(
                    (string)(
                        $factura[
                            'autorizacion'
                        ] ?? ''
                    )
                );


            $estadoFactura =
                trim(
                    (string)(
                        $factura[
                            'estado_factura'
                        ] ?? ''
                    )
                );


            $cantidadExamenes =
                isset(
                    $factura[
                        'examenes'
                    ]
                ) &&
                is_array(
                    $factura[
                        'examenes'
                    ]
                )
                    ? count(
                        $factura[
                            'examenes'
                        ]
                    )
                    : 0;


            $fechaFactura =
                $formatearFecha(
                    $factura[
                        'fecha'
                    ] ?? ''
                );


            $badgeFactura =
                'badge-neutral';


            if (
                $estadoFactura ===
                'Pagado'
            ) {

                $badgeFactura =
                    'badge-result';

            } elseif (
                $estadoFactura ===
                'Pendiente_Pago' ||
                $estadoFactura ===
                'Cobro'
            ) {

                $badgeFactura =
                    'badge-process';

            } elseif (
                $estadoFactura ===
                'Anulado'
            ) {

                $badgeFactura =
                    'bg-danger text-white';
            }


            /*
            |--------------------------------------------------------------------------
            | TEXTO PARA BUSCAR
            |--------------------------------------------------------------------------
            */

            $textoBusqueda = '';


            $textoBusqueda .= ' ' .
                (
                    $factura[
                        'paciente_nombre'
                    ] ?? ''
                );


            $textoBusqueda .= ' ' .
                (
                    $factura[
                        'paciente_identificacion'
                    ] ?? ''
                );


            $textoBusqueda .= ' ' .
                $autorizacion;


            $textoBusqueda .= ' ' .
                $idFactura;


            $textoBusqueda .= ' ' .
                (
                    $factura[
                        'contrato'
                    ] ?? ''
                );


            $textoBusqueda =
                mb_strtolower(
                    trim(
                        $textoBusqueda
                    ),
                    'UTF-8'
                );

            ?>


            <div
                class="authorization-item registro-autorizacion"
                data-search="<?= e(
                    $textoBusqueda
                ) ?>"
            >


                <!-- ==================================================
                     ENCABEZADO
                     ================================================== -->

                <div class="authorization-header">


                    <div
                        class="d-flex justify-content-between align-items-center flex-wrap gap-2"
                    >


                        <button
                            type="button"
                            class="authorization-toggle flex-grow-1"
                            data-bs-toggle="collapse"
                            data-bs-target="#<?= e(
                                $idCollapse
                            ) ?>"
                            aria-expanded="false"
                            aria-controls="<?= e(
                                $idCollapse
                            ) ?>"
                        >


                            <div class="authorization-main">


                                <div class="authorization-icon">

                                    <i class="bi bi-receipt"></i>

                                </div>


                                <div class="flex-grow-1">


                                    <h3 class="authorization-title">

                                        <?php if (
                                            $autorizacion !== ''
                                        ): ?>

                                            Autorización:

                                            <?= e(
                                                $autorizacion
                                            ) ?>

                                            <?php
                                            $nombrePacienteAutorizacion = trim(
                                                (string)(
                                                    $factura['paciente_nombre'] ?? ''
                                                )
                                            );
                                            ?>

                                            <?php if (
                                                $nombrePacienteAutorizacion !== ''
                                            ): ?>

                                                <span class="ms-2 fw-normal text-muted">

                                                    · Paciente:

                                                    <?= e(
                                                        $nombrePacienteAutorizacion
                                                    ) ?>

                                                </span>

                                            <?php endif; ?>

                                        <?php else: ?>

                                            Sin autorización registrada

                                        <?php endif; ?>

                                    </h3>


                                    <div class="authorization-date">


                                        <?php if (
                                            $fechaFactura !== ''
                                        ): ?>

                                            <i
                                                class="bi bi-calendar3 me-1"
                                            ></i>

                                            <?= e(
                                                $fechaFactura
                                            ) ?>

                                        <?php endif; ?>


                                        <?php if (
                                            !empty(
                                                $factura[
                                                    'contrato'
                                                ]
                                            )
                                        ): ?>

                                            <span class="ms-2">

                                                <i
                                                    class="bi bi-file-earmark-text me-1"
                                                ></i>

                                                <?= e(
                                                    $factura[
                                                        'contrato'
                                                    ]
                                                ) ?>

                                            </span>

                                        <?php endif; ?>


                                    </div>


                                </div>


                                <i
                                    class="bi bi-chevron-down authorization-arrow"
                                ></i>


                            </div>


                        </button>


                        <div class="authorization-summary">


                            <!-- BOTÓN PDF -->

                            <?php if (
                                $autorizacion !== ''
                            ): ?>

                                <a
                                    href="index.php?controller=Empresa&action=descargarAutorizacionPdf&autorizacion=<?= urlencode(
                                        $autorizacion
                                    ) ?>&contrato=<?= (int)(
                                        $factura[
                                            'id_contrato'
                                        ] ?? 0
                                    ) ?>"
                                    class="btn btn-danger btn-pdf"
                                    title="Descargar resultados completos de esta autorización"
                                >

                                    <i
                                        class="bi bi-file-earmark-pdf me-1"
                                    ></i>

                                    PDF

                                </a>

                            <?php endif; ?>


                            <!-- BOTÓN VER AUTORIZACIÓN COMPLETA -->

                            <?php
                            $idExamenPrincipal = 0;

                            if (
                                !empty($factura['examenes']) &&
                                is_array($factura['examenes'])
                            ) {

                                foreach (
                                    $factura['examenes'] as $examenAutorizacion
                                ) {

                                    $idExamenPrincipal =
                                        isset(
                                            $examenAutorizacion['id_examen']
                                        )
                                            ? (int)$examenAutorizacion['id_examen']
                                            : 0;

                                    if ($idExamenPrincipal > 0) {
                                        break;
                                    }
                                }
                            }
                            ?>

                            <?php if (
                                $idExamenPrincipal > 0 &&
                                $autorizacion !== ''
                            ): ?>

                                <a
                                    href="<?= e(
                                        url(
                                            'index.php?controller=Empresa&action=verResultado&id_examen=' .
                                            $idExamenPrincipal
                                        )
                                    ) ?>"
                                    class="btn btn-outline-primary btn-pdf"
                                    title="Visualizar la autorización completa"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >

                                    <i class="bi bi-eye me-1"></i>

                                    Ver autorización completa

                                </a>

                            <?php endif; ?>


                            <!-- ESTADO -->

                            <span
                                class="badge <?= e(
                                    $badgeFactura
                                ) ?>"
                            >

                                <?= e(
                                    $estadoFactura !== ''
                                        ? $estadoFactura
                                        : 'Sin estado'
                                ) ?>

                            </span>


                            <!-- CANTIDAD -->

                            <div class="authorization-count">

                                <i
                                    class="bi bi-clipboard2-pulse me-1"
                                ></i>

                                <?= $cantidadExamenes ?>

                                <?= $cantidadExamenes === 1
                                    ? 'examen'
                                    : 'exámenes' ?>

                            </div>


                        </div>


                    </div>


                </div>


                <!-- ==================================================
                     CONTENIDO
                     ================================================== -->

                <div
                    id="<?= e(
                        $idCollapse
                    ) ?>"
                    class="collapse authorization-content"
                >


                    <!-- INFORMACIÓN -->

                    <div class="authorization-information">


                        <div class="row g-2">


                            <!-- PACIENTE -->

                            <div class="col-md-6">

                                <div class="information-box">

                                    <div class="information-label">

                                        Paciente

                                    </div>


                                    <div class="information-value">

                                        <i
                                            class="bi bi-person me-1 text-primary"
                                        ></i>

                                        <?= e(
                                            $factura[
                                                'paciente_nombre'
                                            ]
                                            ?:
                                            'Sin nombre'
                                        ) ?>

                                    </div>


                                    <?php if (
                                        !empty(
                                            $factura[
                                                'paciente_identificacion'
                                            ]
                                        )
                                    ): ?>

                                        <div
                                            class="small text-muted mt-1"
                                        >

                                            Identificación:

                                            <?= e(
                                                $factura[
                                                    'paciente_identificacion'
                                                ]
                                            ) ?>

                                        </div>

                                    <?php endif; ?>

                                </div>

                            </div>


                            <!-- AUTORIZACIÓN -->

                            <div class="col-md-3">

                                <div class="information-box">

                                    <div class="information-label">

                                        Autorización

                                    </div>


                                    <div class="information-value">

                                        <?= e(
                                            $autorizacion !== ''
                                                ? $autorizacion
                                                : '-'
                                        ) ?>

                                    </div>

                                </div>

                            </div>


                            <!-- FACTURA -->

                            <div class="col-md-3">

                                <div class="information-box">

                                    <div class="information-label">

                                        Factura

                                    </div>


                                    <div class="information-value">

                                        #<?= $idFactura ?>

                                    </div>

                                </div>

                            </div>


                            <!-- TOTAL -->

                            <div class="col-md-4">

                                <div class="information-box">

                                    <div class="information-label">

                                        Total

                                    </div>


                                    <div class="information-value">

                                        $

                                        <?= number_format(
                                            (float)(
                                                $factura[
                                                    'total'
                                                ] ?? 0
                                            ),
                                            2,
                                            ',',
                                            '.'
                                        ) ?>

                                    </div>

                                </div>

                            </div>


                            <!-- CONTRATO -->

                            <div class="col-md-4">

                                <div class="information-box">

                                    <div class="information-label">

                                        Contrato

                                    </div>


                                    <div class="information-value">

                                        <?= e(
                                            $factura[
                                                'contrato'
                                            ]
                                            ??
                                            'Sin contrato'
                                        ) ?>

                                    </div>

                                </div>

                            </div>


                            <!-- VIGENCIA -->

                            <div class="col-md-4">

                                <div class="information-box">

                                    <div class="information-label">

                                        Vigencia del contrato

                                    </div>


                                    <div class="information-value">


                                        <?php

                                        $fechaInicioFactura =
                                            $formatearFecha(
                                                $factura[
                                                    'fecha_inicio'
                                                ] ?? ''
                                            );


                                        $fechaFinFactura =
                                            $formatearFecha(
                                                $factura[
                                                    'fecha_fin'
                                                ] ?? ''
                                            );

                                        ?>


                                        <?php if (
                                            $fechaInicioFactura !==
                                                '' ||
                                            $fechaFinFactura !==
                                                ''
                                        ): ?>

                                            <?= e(
                                                $fechaInicioFactura !==
                                                    ''
                                                    ? $fechaInicioFactura
                                                    : '-'
                                            ) ?>

                                            -

                                            <?= e(
                                                $fechaFinFactura !==
                                                    ''
                                                    ? $fechaFinFactura
                                                    : '-'
                                            ) ?>

                                        <?php else: ?>

                                            -

                                        <?php endif; ?>


                                    </div>

                                </div>

                            </div>


                        </div>


                    </div>


                    <!-- EXÁMENES -->

                    <div class="table-responsive">

                        <table class="table align-middle">


                            <thead>

                                <tr>

                                    <th>
                                        Examen
                                    </th>

                                    <th>
                                        Estado
                                    </th>

                                    <th>
                                        Fecha muestra
                                    </th>

                                    <th>
                                        Fecha resultado
                                    </th>

                                    <th>
                                        Profesional
                                    </th>

                                    <th>
                                        Pago
                                    </th>

                                    <th>
                                        Resultado / PDF
                                    </th>

                                </tr>

                            </thead>


                            <tbody>


                            <?php if (
                                $cantidadExamenes === 0
                            ): ?>


                                <tr>

                                    <td
                                        colspan="7"
                                        class="text-center text-muted py-4"
                                    >

                                        No hay exámenes asociados
                                        a esta autorización.

                                    </td>

                                </tr>


                            <?php else: ?>


                                <?php foreach (
                                    $factura[
                                        'examenes'
                                    ] as $examen
                                ): ?>


                                    <?php

                                    $estadoExamen =
                                        trim(
                                            (string)(
                                                $examen[
                                                    'estado'
                                                ] ?? ''
                                            )
                                        );


                                    $badgeExamen =
                                        'badge-neutral';


                                    if (
                                        $estadoExamen ===
                                            'Resultados_Listos' ||
                                        $estadoExamen ===
                                            'Resultados_Entregados'
                                    ) {

                                        $badgeExamen =
                                            'badge-result';

                                    } elseif (
                                        $estadoExamen ===
                                            'Analisis_Completo' ||
                                        $estadoExamen ===
                                            'En_Proceso_de_Analisis'
                                    ) {

                                        $badgeExamen =
                                            'badge-process';

                                    } elseif (
                                        $estadoExamen ===
                                            'En_Toma_de_Muestra' ||
                                        $estadoExamen ===
                                            'Muestra_Recibida'
                                    ) {

                                        $badgeExamen =
                                            'badge-sample';
                                    }


                                    $fechaMuestra =
                                        $formatearFechaHora(
                                            $examen[
                                                'fecha_muestra'
                                            ] ?? ''
                                        );


                                    $fechaResultado =
                                        $formatearFechaHora(
                                            $examen[
                                                'fecha_resultado'
                                            ] ?? ''
                                        );

                                    ?>


                                    <tr>


                                        <!-- EXAMEN -->

                                        <td>

                                            <div class="exam-name">

                                                <?= e(
                                                    $examen[
                                                        'procedimiento'
                                                    ]
                                                    ?:
                                                    'Procedimiento'
                                                ) ?>

                                            </div>


                                            <div
                                                class="exam-detail"
                                            >

                                                <?php if (
                                                    !empty(
                                                        $examen[
                                                            'procedimiento_codigo'
                                                        ]
                                                    )
                                                ): ?>

                                                    CUPS:

                                                    <?= e(
                                                        $examen[
                                                            'procedimiento_codigo'
                                                        ]
                                                    ) ?>

                                                    ·

                                                <?php endif; ?>


                                                Examen #

                                                <?= (int)$examen[
                                                    'id_examen'
                                                ] ?>

                                            </div>

                                        </td>


                                        <!-- ESTADO -->

                                        <td>

                                            <span
                                                class="badge <?= e(
                                                    $badgeExamen
                                                ) ?>"
                                            >

                                                <?= e(
                                                    $estadoExamen !== ''
                                                        ? $estadoExamen
                                                        : 'Sin estado'
                                                ) ?>

                                            </span>

                                        </td>


                                        <!-- MUESTRA -->

                                        <td>

                                            <?php if (
                                                $fechaMuestra !== ''
                                            ): ?>

                                                <?= e(
                                                    $fechaMuestra
                                                ) ?>

                                            <?php else: ?>

                                                <span
                                                    class="text-muted"
                                                >

                                                    No registrada

                                                </span>

                                            <?php endif; ?>

                                        </td>


                                        <!-- RESULTADO -->

                                        <td>

                                            <?php if (
                                                $fechaResultado !== ''
                                            ): ?>

                                                <?= e(
                                                    $fechaResultado
                                                ) ?>

                                            <?php else: ?>

                                                <span
                                                    class="text-muted"
                                                >

                                                    No disponible

                                                </span>

                                            <?php endif; ?>

                                        </td>


                                        <!-- PROFESIONAL -->

                                        <td>

                                            <?= e(
                                                $examen[
                                                    'profesional'
                                                ]
                                                ?:
                                                '-'
                                            ) ?>

                                        </td>


                                        <!-- PAGO -->

                                        <td>

                                            <?php

                                            $estadoPagoExamen =
                                                $estadoFactura !== ''
                                                    ? $estadoFactura
                                                    : (
                                                        $examen[
                                                            'estado_pago'
                                                        ] ?? ''
                                                    );


                                            $badgePago =
                                                'badge-neutral';


                                            if (
                                                $estadoPagoExamen ===
                                                'Pagado'
                                            ) {

                                                $badgePago =
                                                    'badge-result';

                                            } elseif (
                                                $estadoPagoExamen ===
                                                    'Pendiente_Pago' ||
                                                $estadoPagoExamen ===
                                                    'Cobro'
                                            ) {

                                                $badgePago =
                                                    'badge-process';

                                            } elseif (
                                                $estadoPagoExamen ===
                                                'Anulado'
                                            ) {

                                                $badgePago =
                                                    'bg-danger text-white';

                                            }

                                            ?>

                                            <span
                                                class="badge <?= e(
                                                    $badgePago
                                                ) ?>"
                                            >

                                                <?= e(
                                                    $estadoPagoExamen !== ''
                                                        ? $estadoPagoExamen
                                                        : '-'
                                                ) ?>

                                            </span>

                                        </td>


                                        <!-- RESULTADO / PDF -->

                                        <td>

                                            <?php
                                            $resultadoPdf = trim(
                                                (string)(
                                                    $examen['resultado_pdf'] ?? ''
                                                )
                                            );
                                            ?>

                                            <?php if ($resultadoPdf !== ''): ?>

                                                <a
                                                    href="<?= e(
                                                        url(
                                                            'uploads/resultados/' . $resultadoPdf
                                                        )
                                                    ) ?>"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Abrir resultado PDF"
                                                >
                                                    <i class="bi bi-file-earmark-pdf me-1"></i>
                                                    Ver PDF
                                                </a>

                                            <?php else: ?>

                                                <a
                                                    href="<?= e(
                                                        url(
                                                            'index.php?controller=Empresa&action=verResultado&id_examen=' .
                                                            (int)($examen['id_examen'] ?? 0)
                                                        )
                                                    ) ?>"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="btn btn-sm btn-outline-primary"
                                                    title="Ver resultado del examen"
                                                >
                                                    <i class="bi bi-eye me-1"></i>
                                                    Ver examen
                                                </a>

                                            <?php endif; ?>

                                        </td>
										
										
										


                                    </tr>


                                <?php endforeach; ?>


                            <?php endif; ?>


                            </tbody>


                        </table>

                    </div>


                </div>


            </div>


        <?php endforeach; ?>


    </div>


    <!-- ==============================================================
         SIN RESULTADOS DE BÚSQUEDA
         ============================================================== -->

    <div
        id="sinResultadosBusqueda"
        class="search-empty"
    >

        <div class="empty-icon">

            <i class="bi bi-search"></i>

        </div>


        <div class="empty-title">

            No se encontraron resultados

        </div>


        <p class="empty-text">

            No existen autorizaciones que coincidan con
            el criterio de búsqueda.

        </p>

    </div>


    <!-- ==============================================================
         PAGINACIÓN
         ============================================================== -->

    <div
        id="contenedorPaginacion"
        class="portal-pagination"
    >

        <div
            class="d-flex align-items-center justify-content-between flex-wrap gap-2"
        >


            <div
                id="informacionPaginacion"
                class="pagination-info"
            >

                Página 1

            </div>


            <nav
                aria-label="Paginación de autorizaciones"
            >

                <ul
                    id="paginacionAutorizaciones"
                    class="pagination pagination-sm"
                ></ul>

            </nav>


        </div>

    </div>


<?php else: ?>


    <div class="empty-state">

        <div class="empty-icon">

            <i class="bi bi-receipt"></i>

        </div>


        <?php if (
            $esHistorico
        ): ?>

            <div class="empty-title">

                No hay autorizaciones en esta vigencia

            </div>


            <p class="empty-text">

                El contrato seleccionado no tiene autorizaciones
                registradas.

            </p>

        <?php elseif (
            $contratoVigente
        ): ?>

            <div class="empty-title">

                No hay autorizaciones en la vigencia actual

            </div>


            <p class="empty-text">

                El contrato vigente actualmente no tiene
                autorizaciones registradas.

                Las autorizaciones de contratos anteriores
                pueden consultarse desde el histórico.

            </p>

        <?php else: ?>

            <div class="empty-title">

                No hay contrato vigente

            </div>


            <p class="empty-text">

                Actualmente no existe un contrato vigente
                para esta empresa.

                Los contratos anteriores pueden consultarse
                desde el histórico.

            </p>

        <?php endif; ?>


    </div>


<?php endif; ?>


</div>


<!-- ======================================================================
     MODAL HISTÓRICO
     ====================================================================== -->

<?php if (
    count($historico) > 0
): ?>


<div
    class="modal fade history-modal"
    id="modalHistorico"
    tabindex="-1"
    aria-labelledby="modalHistoricoLabel"
    aria-hidden="true"
>


<div class="modal-dialog modal-lg modal-dialog-centered">


<div class="modal-content">


<div class="modal-header">


    <div>

        <h5
            class="modal-title"
            id="modalHistoricoLabel"
        >

            <i class="bi bi-clock-history me-2 text-primary"></i>

            Histórico por vigencia

        </h5>


        <div class="small text-muted mt-1">

            Consulte las autorizaciones y exámenes
            de contratos anteriores.

        </div>

    </div>


    <button
        type="button"
        class="btn-close"
        data-bs-dismiss="modal"
        aria-label="Cerrar"
    ></button>


</div>


<div class="modal-body">


    <?php foreach (
        $historico as $registroHistorico
    ): ?>


        <?php

        $contratoHistorico =
            $registroHistorico[
                'contrato'
            ] ?? [];


        $idContratoHistorico =
            isset(
                $contratoHistorico[
                    'id_contrato'
                ]
            )
                ? (int)
                    $contratoHistorico[
                        'id_contrato'
                    ]
                : 0;


        $nombreContratoHistorico =
            $contratoHistorico[
                'nombre'
            ] ??
            'Contrato sin nombre';


        $fechaInicioHistorico =
            $formatearFecha(
                $contratoHistorico[
                    'fecha_inicio'
                ] ?? ''
            );


        $fechaFinHistorico =
            $formatearFecha(
                $contratoHistorico[
                    'fecha_fin'
                ] ?? ''
            );


        $totalFacturasHistoricas =
            (int)(
                $registroHistorico[
                    'totalFacturas'
                ] ?? 0
            );


        $totalExamenesHistoricos =
            (int)(
                $registroHistorico[
                    'totalExamenes'
                ] ?? 0
            );


        $urlHistorico =
            'index.php?controller=Empresa&action=portal&contrato=' .
            $idContratoHistorico;

        ?>


        <div class="history-item">


            <div class="row align-items-center g-3">


                <div class="col-lg-6">

                    <div class="d-flex align-items-center">

                        <div class="contract-icon me-3">

                            <i class="bi bi-clock-history"></i>

                        </div>


                        <div>

                            <div class="history-name">

                                <?= e(
                                    $nombreContratoHistorico
                                ) ?>

                            </div>


                            <div class="history-data">

                                Contrato #

                                <?= $idContratoHistorico ?>

                                &nbsp;·&nbsp;

                                <?= e(
                                    $fechaInicioHistorico !== ''
                                        ? $fechaInicioHistorico
                                        : '-'
                                ) ?>

                                -

                                <?= e(
                                    $fechaFinHistorico !== ''
                                        ? $fechaFinHistorico
                                        : '-'
                                ) ?>

                            </div>

                        </div>

                    </div>

                </div>


                <div class="col-6 col-lg-3">

                    <div class="history-count">

                        <i class="bi bi-receipt me-1"></i>

                        <?= $totalFacturasHistoricas ?>

                        autorización(es)

                    </div>


                    <div class="history-count mt-1">

                        <i class="bi bi-clipboard2-pulse me-1"></i>

                        <?= $totalExamenesHistoricos ?>

                        examen(es)

                    </div>

                </div>


                <div class="col-6 col-lg-3 text-lg-end">

                    <a
                        href="<?= e(
                            $urlHistorico
                        ) ?>"
                        class="btn btn-outline-primary btn-sm"
                    >

                        <i class="bi bi-eye me-1"></i>

                        Consultar

                    </a>

                </div>


            </div>


        </div>


    <?php endforeach; ?>


</div>


<div class="modal-footer">

    <button
        type="button"
        class="btn btn-secondary btn-sm"
        data-bs-dismiss="modal"
    >

        Cerrar

    </button>

</div>


</div>

</div>

</div>


<?php endif; ?>


</main>


<!-- ======================================================================
     FOOTER
     ====================================================================== -->

<footer class="portal-footer">

Portal empresarial

&nbsp;·&nbsp;

Consulta segura de contratos y servicios de laboratorio

</footer>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>


<script>

/*
|--------------------------------------------------------------------------
| BUSCADOR Y PAGINACIÓN DEL PORTAL EMPRESARIAL
|--------------------------------------------------------------------------
|
| La paginación se realiza sobre autorizaciones completas.
| Una autorización con 3, 5 o más exámenes permanece junta.
|
|--------------------------------------------------------------------------
*/

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const buscador =
            document.getElementById(
                'buscadorEmpresa'
            );


        const botonLimpiar =
            document.getElementById(
                'limpiarBuscador'
            );


        const registros =
            Array.from(
                document.querySelectorAll(
                    '.registro-autorizacion'
                )
            );


        const paginacion =
            document.getElementById(
                'paginacionAutorizaciones'
            );


        const informacionPaginacion =
            document.getElementById(
                'informacionPaginacion'
            );


        const cantidadVisible =
            document.getElementById(
                'cantidadVisible'
            );


        const cantidadTotal =
            document.getElementById(
                'cantidadTotal'
            );


        const sinResultados =
            document.getElementById(
                'sinResultadosBusqueda'
            );


        const contenedorPaginacion =
            document.getElementById(
                'contenedorPaginacion'
            );


        /*
        |--------------------------------------------------------------------------
        | CONFIGURACIÓN
        |--------------------------------------------------------------------------
        */

        const registrosPorPagina = 10;


        let paginaActual = 1;


        let registrosFiltrados =
            registros.slice();


        /*
        |--------------------------------------------------------------------------
        | TOTAL
        |--------------------------------------------------------------------------
        */

        if (
            cantidadTotal
        ) {

            cantidadTotal.textContent =
                registros.length;

        }


        /*
        |--------------------------------------------------------------------------
        | FILTRAR
        |--------------------------------------------------------------------------
        */

        function filtrarRegistros() {

            const texto =
                buscador
                    ? buscador.value
                        .trim()
                        .toLowerCase()
                    : '';


            registrosFiltrados =
                registros.filter(
                    function (registro) {

                        const contenido =
                            registro.dataset.search
                            || '';

                        return contenido
                            .toLowerCase()
                            .includes(
                                texto
                            );

                    }
                );


            paginaActual = 1;


            if (
                botonLimpiar
            ) {

                botonLimpiar.style.display =
                    texto !== ''
                        ? 'block'
                        : 'none';

            }


            renderizar();

        }


        /*
        |--------------------------------------------------------------------------
        | RENDERIZAR
        |--------------------------------------------------------------------------
        */

        function renderizar() {

            const total =
                registrosFiltrados.length;


            const totalPaginas =
                total > 0
                    ? Math.ceil(
                        total /
                        registrosPorPagina
                    )
                    : 0;


            if (
                totalPaginas > 0 &&
                paginaActual >
                totalPaginas
            ) {

                paginaActual =
                    totalPaginas;

            }


            /*
            |--------------------------------------------------------------------------
            | OCULTAR TODOS
            |--------------------------------------------------------------------------
            */

            registros.forEach(
                function (registro) {

                    registro.style.display =
                        'none';

                }
            );


            /*
            |--------------------------------------------------------------------------
            | MOSTRAR PÁGINA
            |--------------------------------------------------------------------------
            */

            if (
                total > 0
            ) {

                const inicio =
                    (
                        paginaActual -
                        1
                    ) *
                    registrosPorPagina;


                const fin =
                    Math.min(
                        inicio +
                        registrosPorPagina,
                        total
                    );


                for (
                    let i = inicio;
                    i < fin;
                    i++
                ) {

                    registrosFiltrados[
                        i
                    ].style.display =
                        'block';

                }


                if (
                    sinResultados
                ) {

                    sinResultados.style.display =
                        'none';

                }


                if (
                    contenedorPaginacion
                ) {

                    contenedorPaginacion.style.display =
                        'block';

                }


                if (
                    cantidadVisible
                ) {

                    cantidadVisible.textContent =
                        (
                            fin -
                            inicio
                        );

                }


                if (
                    informacionPaginacion
                ) {

                    informacionPaginacion.textContent =
                        'Página ' +
                        paginaActual +
                        ' de ' +
                        totalPaginas;

                }

            } else {

                if (
                    sinResultados
                ) {

                    sinResultados.style.display =
                        'block';

                }


                if (
                    contenedorPaginacion
                ) {

                    contenedorPaginacion.style.display =
                        'none';

                }


                if (
                    cantidadVisible
                ) {

                    cantidadVisible.textContent =
                        '0';

                }

            }


            construirPaginacion(
                totalPaginas
            );

        }


        /*
        |--------------------------------------------------------------------------
        | CONSTRUIR PAGINACIÓN
        |--------------------------------------------------------------------------
        */

        function construirPaginacion(
            totalPaginas
        ) {

            if (
                !paginacion
            ) {

                return;

            }


            paginacion.innerHTML =
                '';


            if (
                totalPaginas <= 1
            ) {

                return;

            }


            /*
            |--------------------------------------------------------------------------
            | ANTERIOR
            |--------------------------------------------------------------------------
            */

            const anterior =
                crearBotonPagina(
                    '‹',
                    paginaActual - 1,
                    paginaActual === 1,
                    'Página anterior'
                );


            paginacion.appendChild(
                anterior
            );


            /*
            |--------------------------------------------------------------------------
            | NÚMEROS
            |--------------------------------------------------------------------------
            */

            let inicio =
                Math.max(
                    1,
                    paginaActual - 2
                );


            let fin =
                Math.min(
                    totalPaginas,
                    paginaActual + 2
                );


            if (
                paginaActual <= 3
            ) {

                fin =
                    Math.min(
                        totalPaginas,
                        5
                    );

            }


            if (
                paginaActual >=
                totalPaginas - 2
            ) {

                inicio =
                    Math.max(
                        1,
                        totalPaginas - 4
                    );

            }


            if (
                inicio > 1
            ) {

                paginacion.appendChild(
                    crearBotonPagina(
                        '1',
                        1,
                        false,
                        'Página 1'
                    )
                );


                if (
                    inicio > 2
                ) {

                    paginacion.appendChild(
                        crearEllipsis()
                    );

                }

            }


            for (
                let pagina = inicio;
                pagina <= fin;
                pagina++
            ) {

                paginacion.appendChild(
                    crearBotonPagina(
                        pagina,
                        pagina,
                        false,
                        'Página ' +
                        pagina
                    )
                );

            }


            if (
                fin < totalPaginas
            ) {

                if (
                    fin <
                    totalPaginas - 1
                ) {

                    paginacion.appendChild(
                        crearEllipsis()
                    );

                }


                paginacion.appendChild(
                    crearBotonPagina(
                        totalPaginas,
                        totalPaginas,
                        false,
                        'Página ' +
                        totalPaginas
                    )
                );

            }


            /*
            |--------------------------------------------------------------------------
            | SIGUIENTE
            |--------------------------------------------------------------------------
            */

            const siguiente =
                crearBotonPagina(
                    '›',
                    paginaActual + 1,
                    paginaActual ===
                    totalPaginas,
                    'Página siguiente'
                );


            paginacion.appendChild(
                siguiente
            );

        }


        /*
        |--------------------------------------------------------------------------
        | BOTÓN DE PÁGINA
        |--------------------------------------------------------------------------
        */

        function crearBotonPagina(
            texto,
            pagina,
            deshabilitado,
            titulo
        ) {

            const li =
                document.createElement(
                    'li'
                );


            li.className =
                'page-item';


            if (
                pagina ===
                paginaActual
            ) {

                li.classList.add(
                    'active'
                );

            }


            if (
                deshabilitado
            ) {

                li.classList.add(
                    'disabled'
                );

            }


            const boton =
                document.createElement(
                    'button'
                );


            boton.type =
                'button';


            boton.className =
                'page-link';


            boton.innerHTML =
                texto;


            boton.title =
                titulo;


            if (
                !deshabilitado
            ) {

                boton.addEventListener(
                    'click',
                    function () {

                        paginaActual =
                            pagina;


                        renderizar();


                        /*
                        |--------------------------------------------------------------------------
                        | SUBIR AL INICIO DE LA LISTA
                        |--------------------------------------------------------------------------
                        */

                        const lista =
                            document.getElementById(
                                'listaAutorizaciones'
                            );


                        if (
                            lista
                        ) {

                            const posicion =
                                lista.getBoundingClientRect()
                                    .top +
                                window.pageYOffset -
                                20;


                            window.scrollTo(
                                {
                                    top:
                                        posicion,
                                    behavior:
                                        'smooth'
                                }
                            );

                        }

                    }
                );

            }


            li.appendChild(
                boton
            );


            return li;

        }


        /*
        |--------------------------------------------------------------------------
        | PUNTOS SUSPENSIVOS
        |--------------------------------------------------------------------------
        */

        function crearEllipsis() {

            const li =
                document.createElement(
                    'li'
                );


            li.className =
                'page-item disabled';


            const span =
                document.createElement(
                    'span'
                );


            span.className =
                'page-link';


            span.textContent =
                '…';


            li.appendChild(
                span
            );


            return li;

        }


        /*
        |--------------------------------------------------------------------------
        | EVENTO BUSCADOR
        |--------------------------------------------------------------------------
        */

        if (
            buscador
        ) {

            buscador.addEventListener(
                'input',
                filtrarRegistros
            );

        }


        /*
        |--------------------------------------------------------------------------
        | LIMPIAR
        |--------------------------------------------------------------------------
        */

        if (
            botonLimpiar
        ) {

            botonLimpiar.addEventListener(
                'click',
                function () {

                    if (
                        buscador
                    ) {

                        buscador.value =
                            '';

                        buscador.focus();

                    }


                    filtrarRegistros();

                }
            );

        }


        /*
        |--------------------------------------------------------------------------
        | INICIALIZAR
        |--------------------------------------------------------------------------
        */

        renderizar();

    }
);

</script>

</body>

</html>