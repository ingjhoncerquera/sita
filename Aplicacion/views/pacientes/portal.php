<?php

/*
|--------------------------------------------------------------------------
| VISTA: PORTAL DEL PACIENTE
|--------------------------------------------------------------------------
|
| Esta vista muestra exclusivamente los exámenes del paciente
| autenticado mediante $_SESSION['portal_paciente_id'].
|
| Variables recibidas desde PacienteController::portal():
|
| $paciente
| $examenes
|
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| DATOS DEL PACIENTE
|--------------------------------------------------------------------------
*/

$nombrePaciente =
    $paciente['nombres'] ?? 'Paciente';


$identificacionPaciente =
    $paciente['identificacion'] ?? '';


/*
|--------------------------------------------------------------------------
| MENSAJE DE ERROR
|--------------------------------------------------------------------------
*/

$errorPortal =
    $_SESSION['error_paciente_portal'] ?? '';


unset(
    $_SESSION['error_paciente_portal']
);


/*
|--------------------------------------------------------------------------
| VALIDAR EXÁMENES
|--------------------------------------------------------------------------
*/

if (
    !isset($examenes) ||
    !is_array($examenes)
) {

    $examenes = [];
}


/*
|--------------------------------------------------------------------------
| AGRUPAR EXÁMENES POR AUTORIZACIÓN
|--------------------------------------------------------------------------
|
| Una autorización puede tener uno o varios exámenes.
|
| Ejemplo:
|
| AUTORIZACIÓN 123456
|   - Hemograma
|   - Glucosa
|   - Creatinina
|
| AUTORIZACIÓN 987654
|   - Parcial de orina
|
|--------------------------------------------------------------------------
*/

$autorizaciones = [];


foreach ($examenes as $examen) {

    $autorizacion =
        trim(
            (string)(
                $examen['autorizacion'] ?? ''
            )
        );


    /*
     * Si por alguna razón el examen no tiene autorización,
     * lo agrupamos aparte sin inventar un número.
     */

    $claveAutorizacion =
        $autorizacion !== ''
            ? $autorizacion
            : 'SIN_AUTORIZACION';


    if (
        !isset(
            $autorizaciones[$claveAutorizacion]
        )
    ) {

        $autorizaciones[$claveAutorizacion] = [];
    }


    $autorizaciones[$claveAutorizacion][] =
        $examen;
}


/*
|--------------------------------------------------------------------------
| FUNCIÓN PARA FORMATEAR FECHAS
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


        if ($timestamp === false) {

            return '';
        }


        return date(
            'd/m/Y',
            $timestamp
        );
    };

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
    Mis resultados | Laboratorio
</title>


<!-- Bootstrap -->

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
>


<!-- Bootstrap Icons -->

<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
>


<!-- Google Fonts - Poppins -->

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

        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);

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
    | MENÚ DEL PACIENTE
    |--------------------------------------------------------------------------
    */

    .portal-user-button {

        border-radius: 8px;

        font-size: 0.82rem;

        font-weight: 500;

        padding: 7px 11px;

    }


    .portal-user-name {

        max-width: 220px;

        overflow: hidden;

        text-overflow: ellipsis;

        white-space: nowrap;

    }


    .portal-user-menu {

        min-width: 190px;

        border: 0;

        box-shadow:
            0 8px 25px rgba(0, 0, 0, 0.10);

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

        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);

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


    .patient-identification {

        color: #495057;

        font-size: 0.85rem;

    }


    .section-card {

        background: #ffffff;

        border: 0;

        border-radius: 16px;

        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);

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


    /*
    |--------------------------------------------------------------------------
    | AUTORIZACIONES PLEGABLES
    |--------------------------------------------------------------------------
    */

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

        transition: transform 0.2s ease;

        color: #6c757d;

        font-size: 0.9rem;

    }


    .authorization-toggle[aria-expanded="true"]
    .authorization-arrow {

        transform: rotate(180deg);

    }


    .authorization-content {

        border-top: 1px solid #e9ecef;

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

        font-size: 0.83rem;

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


    .badge-completado {

        background: #d1e7dd;

        color: #0f5132;

        font-weight: 500;

        padding: 5px 9px;

    }


    .badge-pendiente {

        background: #fff3cd;

        color: #664d03;

        font-weight: 500;

        padding: 5px 9px;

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

        max-width: 500px;

        margin: 0 auto;

    }


    .btn-action {

        border-radius: 8px;

        font-size: 0.76rem;

        font-weight: 500;

        padding: 6px 10px;

    }


    .btn-pdf {

        border-radius: 7px;

        font-size: 0.74rem;

        font-weight: 500;

        padding: 6px 10px;

        white-space: nowrap;

    }


    .portal-footer {

        text-align: center;

        padding: 25px 20px;

        color: #8a9198;

        font-size: 0.75rem;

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


        .table-responsive {

            border-radius: 0;

        }


        .table thead th,

        .table tbody td {

            padding: 11px 12px;

        }


        .authorization-count {

            margin-top: 0;

        }


        .btn-pdf {

            font-size: 0.7rem;

            padding: 5px 8px;

        }


        .portal-user-name {

            max-width: 130px;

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
        href="index.php?controller=Paciente&action=portal"
        class="portal-brand"
    >

        <i class="bi bi-heart-pulse me-2 text-primary"></i>

        Portal del paciente

    </a>


    <!-- ==============================================================
         MENÚ DEL PACIENTE
         ============================================================== -->

    <div class="dropdown">

        <button
            class="btn btn-outline-secondary dropdown-toggle portal-user-button"
            type="button"
            id="menuPaciente"
            data-bs-toggle="dropdown"
            aria-expanded="false"
        >

            <i class="bi bi-person-circle me-1"></i>

            <span class="portal-user-name">

                <?= e($nombrePaciente) ?>

            </span>

        </button>


        <ul
            class="dropdown-menu dropdown-menu-end portal-user-menu"
            aria-labelledby="menuPaciente"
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


<!-- ==================================================================
     BIENVENIDA
     ================================================================== -->

<div class="card welcome-card">

    <div class="card-body p-4">

        <div class="d-flex align-items-center">

            <div class="welcome-icon me-3">

                <i class="bi bi-person"></i>

            </div>


            <div>

                <h1 class="welcome-title">

                    Bienvenido,
                    <?= e($nombrePaciente) ?>

                </h1>


                <p class="welcome-text">

                    Consulte aquí sus resultados de laboratorio.

                </p>


                <?php if ($identificacionPaciente !== ''): ?>

                    <div class="patient-identification mt-1">

                        <i class="bi bi-person-vcard me-1"></i>

                        Identificación:
                        <?= e($identificacionPaciente) ?>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>


<!-- ==================================================================
     MENSAJE DE ERROR
     ================================================================== -->

<?php if ($errorPortal !== ''): ?>

    <div
        class="alert alert-danger alert-dismissible fade show"
        role="alert"
    >

        <i class="bi bi-exclamation-triangle me-2"></i>

        <?= e($errorPortal) ?>


        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
            aria-label="Cerrar"
        ></button>

    </div>

<?php endif; ?>


<!-- ==================================================================
     LISTADO DE EXÁMENES
     ================================================================== -->

<div class="card section-card">

    <div class="section-header">

        <h2 class="section-title">

            <i class="bi bi-file-earmark-medical me-2 text-primary"></i>

            Mis resultados

        </h2>


        <p class="section-subtitle">

            Seleccione una autorización para consultar sus exámenes.

        </p>

    </div>


    <?php if (count($examenes) > 0): ?>


        <!-- ==========================================================
             AUTORIZACIONES
             ========================================================== -->

        <div class="authorization-list">


        <?php

        $numeroAutorizacion =
            0;

        ?>


        <?php foreach (
            $autorizaciones
            as $claveAutorizacion =>
            $grupoExamenes
        ): ?>


            <?php

            $numeroAutorizacion++;


            /*
            |--------------------------------------------------------------------------
            | DATOS DE LA AUTORIZACIÓN
            |--------------------------------------------------------------------------
            */

            $tieneAutorizacion =
                $claveAutorizacion !==
                'SIN_AUTORIZACION';


            $cantidadExamenes =
                count(
                    $grupoExamenes
                );


            /*
            |--------------------------------------------------------------------------
            | FECHA DE LA AUTORIZACIÓN
            |--------------------------------------------------------------------------
            */

            $fechaAutorizacion = '';


            if (
                isset(
                    $grupoExamenes[0]
                )
            ) {

                $primerExamen =
                    $grupoExamenes[0];


                $fechaAutorizacion =
                    $primerExamen['fecha_factura']
                    ?? $primerExamen['fecha_resultado']
                    ?? $primerExamen['fecha_analisis']
                    ?? $primerExamen['fecha_muestra']
                    ?? '';


                $fechaAutorizacion =
                    $formatearFecha(
                        $fechaAutorizacion
                    );
            }


            /*
            |--------------------------------------------------------------------------
            | ID ÚNICO PARA EL ACORDEÓN
            |--------------------------------------------------------------------------
            */

            $idCollapse =
                'autorizacion_' .
                $numeroAutorizacion;


            ?>


            <div class="authorization-item">


                <!-- ==================================================
                     ENCABEZADO DE LA AUTORIZACIÓN
                     ================================================== -->

                <div class="authorization-header">


                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">


                        <!-- ==========================================
                             INFORMACIÓN PRINCIPAL
                             ========================================== -->

                        <button
                            type="button"
                            class="authorization-toggle flex-grow-1"
                            data-bs-toggle="collapse"
                            data-bs-target="#<?= e($idCollapse) ?>"
                            aria-expanded="false"
                            aria-controls="<?= e($idCollapse) ?>"
                        >

                            <div class="authorization-main">


                                <div class="authorization-icon">

                                    <i class="bi bi-file-earmark-text"></i>

                                </div>


                                <div class="flex-grow-1">


                                    <h3 class="authorization-title">

                                        <?php if ($tieneAutorizacion): ?>

                                            Autorización:
                                            <?= e($claveAutorizacion) ?>

                                        <?php else: ?>

                                            Sin autorización registrada

                                        <?php endif; ?>

                                    </h3>


                                    <?php if ($fechaAutorizacion !== ''): ?>

                                        <div class="authorization-date">

                                            <i class="bi bi-calendar3 me-1"></i>

                                            <?= e($fechaAutorizacion) ?>

                                        </div>

                                    <?php endif; ?>


                                </div>


                                <i
                                    class="bi bi-chevron-down authorization-arrow"
                                ></i>


                            </div>

                        </button>


                        <!-- ==========================================
                             RESUMEN Y PDF
                             ========================================== -->

                        <div class="authorization-summary">


                            <?php if ($tieneAutorizacion): ?>

                                <a
    href="index.php?controller=ResultadoPacientePDF&action=generar&autorizacion=<?= urlencode($claveAutorizacion) ?>"
    class="btn btn-danger btn-pdf"
    title="Descargar PDF completo de la autorización"
>

                                    <i class="bi bi-file-earmark-pdf me-1"></i>

                                    PDF

                                </a>

                            <?php endif; ?>


                            <div class="authorization-count">

                                <i class="bi bi-clipboard2-pulse me-1"></i>

                                <?= $cantidadExamenes ?>

                                <?= $cantidadExamenes === 1
                                    ? 'examen'
                                    : 'exámenes' ?>

                            </div>


                        </div>


                    </div>


                </div>


                <!-- ==================================================
                     CONTENIDO PLEGABLE
                     ================================================== -->

                <div
                    id="<?= e($idCollapse) ?>"
                    class="collapse authorization-content"
                >


                    <!-- ==============================================
                         EXÁMENES DE LA AUTORIZACIÓN
                         ============================================== -->

                    <div class="table-responsive">

                        <table class="table align-middle">

                            <thead>

                                <tr>

                                    <th>
                                        Examen
                                    </th>

                                    <th>
                                        Fecha
                                    </th>

                                    <th>
                                        Estado
                                    </th>

                                    <th class="text-end">
                                        Acciones
                                    </th>

                                </tr>

                            </thead>


                            <tbody>


                            <?php foreach (
                                $grupoExamenes
                                as $examen
                            ): ?>


                                <?php

                                /*
                                |--------------------------------------------------------------------------
                                | IDENTIFICADOR DEL EXAMEN
                                |--------------------------------------------------------------------------
                                */

                                $idExamen =
                                    isset(
                                        $examen['id_examen']
                                    )
                                        ? (int)$examen['id_examen']
                                        : 0;


                                /*
                                |--------------------------------------------------------------------------
                                | NOMBRE DEL EXAMEN
                                |--------------------------------------------------------------------------
                                */

                                $nombreExamen =
                                    trim(
                                        (string)(
                                            $examen['examen_nombre']
                                            ?? $examen['nombre_cups']
                                            ?? $examen['nombre_examen']
                                            ?? $examen['procedimiento_nombre']
                                            ?? ''
                                        )
                                    );


                                if (
                                    $nombreExamen === ''
                                ) {

                                    $nombreExamen =
                                        'Examen de laboratorio';
                                }


                                /*
                                |--------------------------------------------------------------------------
                                | FECHA DEL EXAMEN
                                |--------------------------------------------------------------------------
                                */

                                $fechaOriginal =
                                    $examen['fecha_resultado']
                                    ?? $examen['fecha_analisis']
                                    ?? $examen['fecha_muestra']
                                    ?? $examen['fecha_factura']
                                    ?? '';


                                $fechaExamen =
                                    $formatearFecha(
                                        $fechaOriginal
                                    );


                                /*
                                |--------------------------------------------------------------------------
                                | ESTADO
                                |--------------------------------------------------------------------------
                                */

                                $estadoExamen =
                                    $examen['estado']
                                    ?? '';


                                $estadoTexto =
                                    strtolower(
                                        trim(
                                            (string)$estadoExamen
                                        )
                                    );


                                /*
                                |--------------------------------------------------------------------------
                                | DISPONIBILIDAD DEL PDF
                                |--------------------------------------------------------------------------
                                */

                                $tienePdf =
                                    !empty(
                                        $examen['tiene_pdf']
                                    );


                                /*
                                |--------------------------------------------------------------------------
                                | URL PARA VER
                                |--------------------------------------------------------------------------
                                */

                                $urlVer =
                                    'index.php?controller=Paciente' .
                                    '&action=verResultado' .
                                    '&id_examen=' .
                                    $idExamen;


                                /*
                                |--------------------------------------------------------------------------
                                | URL PARA DESCARGAR
                                |--------------------------------------------------------------------------
                                */

                                $urlPdf =
                                    'index.php?controller=Paciente' .
                                    '&action=descargarResultado' .
                                    '&id_examen=' .
                                    $idExamen;

                                ?>


                                <tr>


                                    <!-- ==================================
                                         EXAMEN
                                         ================================== -->

                                    <td>

                                        <div class="exam-name">

                                            <?= e($nombreExamen) ?>

                                        </div>


                                        <?php if ($idExamen > 0): ?>

                                            <div class="exam-detail">

                                                Examen #<?= $idExamen ?>

                                            </div>

                                        <?php endif; ?>

                                    </td>


                                    <!-- ==================================
                                         FECHA
                                         ================================== -->

                                    <td>

                                        <?php if (
                                            $fechaExamen !== ''
                                        ): ?>

                                            <span>

                                                <?= e($fechaExamen) ?>

                                            </span>

                                        <?php else: ?>

                                            <span class="text-muted">

                                                No registrada

                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- ==================================
                                         ESTADO
                                         ================================== -->

                                    <td>

                                        <?php if (
                                            in_array(
                                                $estadoTexto,
                                                [
                                                    'analisis_completo',
                                                    'finalizado',
                                                    'finalizada',
                                                    'completado',
                                                    'completada',
                                                    'terminado',
                                                    'terminada'
                                                ],
                                                true
                                            )
                                        ): ?>

                                            <span class="badge badge-completado">

                                                <i class="bi bi-check-circle me-1"></i>

                                                Resultado disponible

                                            </span>

                                        <?php else: ?>

                                            <span class="badge badge-pendiente">

                                                <i class="bi bi-clock me-1"></i>

                                                En proceso

                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- ==================================
                                         ACCIONES
                                         ================================== -->

                                    <td class="text-end">

    <?php if ($idExamen > 0): ?>

        <?php if ($tienePdf): ?>

            <a
                href="<?= e($urlPdf) ?>"
                class="btn btn-outline-secondary btn-action"
                title="Ver PDF del resultado"
                target="_blank"
            >
                <i class="bi bi-file-earmark-pdf me-1"></i>
                Ver PDF
            </a>

        <?php else: ?>

            <a
                href="<?= e($urlVer) ?>"
                class="btn btn-primary btn-action"
                title="Ver resultado"
            >
                <i class="bi bi-eye me-1"></i>
                Ver resultado
            </a>

        <?php endif; ?>

    <?php else: ?>

        <span class="text-muted small">
            No disponible
        </span>

    <?php endif; ?>

</td>


                                </tr>


                            <?php endforeach; ?>


                            </tbody>

                        </table>

                    </div>


                </div>


            </div>


        <?php endforeach; ?>


        </div>


    <?php else: ?>


        <!-- ==========================================================
             SIN RESULTADOS
             ========================================================== -->

        <div class="empty-state">

            <div class="empty-icon">

                <i class="bi bi-file-earmark-medical"></i>

            </div>


            <div class="empty-title">

                No hay resultados disponibles

            </div>


            <p class="empty-text">

                Actualmente no tiene resultados de laboratorio
                disponibles para consultar.

            </p>

        </div>


    <?php endif; ?>

</div>


</main>


<!-- ======================================================================
     FOOTER
     ====================================================================== -->

<footer class="portal-footer">


Portal del paciente

&nbsp;·&nbsp;

Consulta segura de resultados de laboratorio


</footer>


<!-- ======================================================================
     BOOTSTRAP JS
     ====================================================================== -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>


</body>

</html>