<?php

/*
|--------------------------------------------------------------------------
| VISTA: RESULTADO DEL PACIENTE
|--------------------------------------------------------------------------
|
| Variables recibidas desde:
|
| PacienteController::verResultado()
|
| $examen
| $resultados
|
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| VALIDAR VARIABLES
|--------------------------------------------------------------------------
*/

if (
    !isset($examen) ||
    !is_array($examen)
) {

    $examen = [];

}


if (
    !isset($resultados) ||
    !is_array($resultados)
) {

    $resultados = [];

}


/*
|--------------------------------------------------------------------------
| DATOS DEL EXAMEN
|--------------------------------------------------------------------------
*/

$idExamen =
    isset($examen['id_examen'])
        ? (int)$examen['id_examen']
        : 0;


$nombreExamen =
    $examen['examen_nombre']
    ?? $examen['nombre_examen']
    ?? $examen['procedimiento_nombre']
    ?? 'Examen de laboratorio';


$fechaExamen =
    $examen['fecha_examen']
    ?? $examen['fecha']
    ?? $examen['created_at']
    ?? '';


/*
|--------------------------------------------------------------------------
| FORMATEAR FECHA
|--------------------------------------------------------------------------
*/

if ($fechaExamen !== '') {

    $timestamp =
        strtotime($fechaExamen);


    if ($timestamp !== false) {

        $fechaExamen =
            date(
                'd/m/Y',
                $timestamp
            );
    }
}


/*
|--------------------------------------------------------------------------
| PACIENTE
|--------------------------------------------------------------------------
*/

$nombrePaciente =
    $examen['paciente_nombre']
    ?? $_SESSION['usuario_nombre']
    ?? 'Paciente';


$identificacionPaciente =
    $examen['paciente_identificacion']
    ?? '';


/*
|--------------------------------------------------------------------------
| URL DESCARGA PDF
|--------------------------------------------------------------------------
*/

$urlPdf =
    'index.php?controller=Paciente' .
    '&action=descargarResultado' .
    '&id_examen=' .
    $idExamen;


/*
|--------------------------------------------------------------------------
| CONTAR RESULTADOS
|--------------------------------------------------------------------------
*/

$totalResultados =
    count($resultados);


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

    Resultado de laboratorio |

    <?= e($nombreExamen) ?>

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


    .portal-container {

        max-width: 1180px;

        margin: 0 auto;

        padding: 30px 20px 50px;

    }


    .back-link {

        display: inline-flex;

        align-items: center;

        gap: 6px;

        color: #6c757d;

        text-decoration: none;

        font-size: 0.82rem;

        font-weight: 500;

        margin-bottom: 18px;

    }


    .back-link:hover {

        color: #0d6efd;

    }


    .exam-header {

        background: #ffffff;

        border: 0;

        border-radius: 16px;

        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);

        margin-bottom: 22px;

    }


    .exam-icon {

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


    .exam-title {

        font-size: 1.35rem;

        font-weight: 600;

        color: #212529;

        margin-bottom: 5px;

    }


    .exam-info {

        font-size: 0.82rem;

        color: #6c757d;

    }


    .exam-info strong {

        color: #495057;

        font-weight: 500;

    }


    .action-button {

        border-radius: 8px;

        font-size: 0.8rem;

        font-weight: 500;

        padding: 9px 14px;

    }


    .result-card {

        background: #ffffff;

        border: 0;

        border-radius: 16px;

        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);

        overflow: hidden;

    }


    .result-header {

        padding: 20px 24px;

        border-bottom: 1px solid #edf0f2;

    }


    .result-title {

        margin: 0;

        font-size: 1.05rem;

        font-weight: 600;

        color: #212529;

    }


    .result-subtitle {

        margin: 4px 0 0;

        font-size: 0.8rem;

        color: #6c757d;

    }


    .table {

        margin-bottom: 0;

    }


    .table thead th {

        background: #f8f9fa;

        border-bottom: 1px solid #e9ecef;

        color: #6c757d;

        font-size: 0.76rem;

        font-weight: 600;

        text-transform: uppercase;

        letter-spacing: 0.02em;

        padding: 14px 18px;

        white-space: nowrap;

    }


    .table tbody td {

        padding: 15px 18px;

        vertical-align: middle;

        border-color: #edf0f2;

        font-size: 0.84rem;

        color: #343a40;

    }


    .parameter-name {

        font-weight: 500;

        color: #212529;

    }


    .parameter-detail {

        color: #6c757d;

        font-size: 0.75rem;

        margin-top: 3px;

    }


    .result-value {

        font-weight: 600;

        color: #212529;

    }


    .reference-value {

        color: #6c757d;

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


    @media (max-width: 767.98px) {

        .portal-container {

            padding: 25px 12px 35px;

        }


        .exam-header,

        .result-card {

            border-radius: 12px;

        }


        .exam-title {

            font-size: 1.15rem;

        }


        .result-header {

            padding: 17px;

        }


        .table thead th,

        .table tbody td {

            padding: 12px 13px;

        }


        .action-button {

            width: 100%;

            margin-top: 8px;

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

    <a
        href="index.php?controller=Paciente&action=portal"
        class="portal-brand"
    >

        <i class="bi bi-heart-pulse me-2 text-primary"></i>

        Portal del paciente

    </a>


    <a
        href="index.php?controller=auth&action=logout"
        class="btn btn-outline-secondary btn-sm"
    >

        <i class="bi bi-box-arrow-right me-1"></i>

        Cerrar sesión

    </a>

</div>


</nav>

<!-- ======================================================================
     CONTENIDO
     ====================================================================== -->

<main class="portal-container">


<!-- ==================================================================
     REGRESAR
     ================================================================== -->

<a
    href="index.php?controller=Paciente&action=portal"
    class="back-link"
>

    <i class="bi bi-arrow-left"></i>

    Volver a mis resultados

</a>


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
     ENCABEZADO DEL EXAMEN
     ================================================================== -->

<div class="card exam-header">

    <div class="card-body p-4">

        <div class="row align-items-center g-3">

            <div class="col-md">

                <div class="d-flex align-items-center">

                    <div class="exam-icon me-3">

                        <i class="bi bi-file-earmark-medical"></i>

                    </div>


                    <div>

                        <h1 class="exam-title">

                            <?= e($nombreExamen) ?>

                        </h1>


                        <div class="exam-info">

                            <?php if ($idExamen > 0): ?>

                                <span>

                                    <strong>Examen:</strong>

                                    #<?= $idExamen ?>

                                </span>

                            <?php endif; ?>


                            <?php if ($fechaExamen !== ''): ?>

                                <span class="ms-3">

                                    <strong>Fecha:</strong>

                                    <?= e($fechaExamen) ?>

                                </span>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>

            </div>


            <!-- ======================================================
                 DESCARGAR PDF
                 ====================================================== -->

            <?php

            $tienePdf =
                !empty(
                    $examen['tiene_pdf']
                );

            ?>


            <?php if ($tienePdf && $idExamen > 0): ?>

                <div class="col-md-auto">

                    <a
                        href="<?= e($urlPdf) ?>"
                        class="btn btn-primary action-button"
                    >

                        <i class="bi bi-file-earmark-pdf me-1"></i>

                        Descargar resultado PDF

                    </a>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>


<!-- ==================================================================
     INFORMACIÓN DEL PACIENTE
     ================================================================== -->

<div class="card result-card mb-4">

    <div class="result-header">

        <h2 class="result-title">

            <i class="bi bi-person-vcard me-2 text-primary"></i>

            Información del paciente

        </h2>

    </div>


    <div class="card-body p-4">

        <div class="row g-3">

            <div class="col-md-6">

                <div class="exam-info">

                    <strong>Paciente</strong>

                </div>


                <div class="mt-1">

                    <?= e($nombrePaciente) ?>

                </div>

            </div>


            <?php if ($identificacionPaciente !== ''): ?>

                <div class="col-md-6">

                    <div class="exam-info">

                        <strong>Identificación</strong>

                    </div>


                    <div class="mt-1">

                        <?= e($identificacionPaciente) ?>

                    </div>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>


<!-- ==================================================================
     RESULTADOS
     ================================================================== -->

<div class="card result-card">

    <div class="result-header">

        <h2 class="result-title">

            <i class="bi bi-clipboard2-pulse me-2 text-primary"></i>

            Resultados

        </h2>


        <p class="result-subtitle">

            <?= $totalResultados ?>

            resultado<?= $totalResultados === 1 ? '' : 's' ?>

            registrado<?= $totalResultados === 1 ? '' : 's' ?>

        </p>

    </div>


    <?php if ($totalResultados > 0): ?>


        <!-- ==========================================================
             TABLA DE RESULTADOS
             ========================================================== -->

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>

                    <tr>

                        <th>
                            Parámetro
                        </th>

                        <th>
                            Resultado
                        </th>

                        <th>
                            Unidad
                        </th>

                        <th>
                            Valores de referencia
                        </th>

                    </tr>

                </thead>


                <tbody>

                <?php foreach ($resultados as $resultado): ?>


                    <?php

                    /*
                    |--------------------------------------------------------------------------
                    | NOMBRE DEL PARÁMETRO
                    |--------------------------------------------------------------------------
                    */

                    $nombreParametro =
                        $resultado['parametro_nombre']
                        ?? $resultado['nombre_parametro']
                        ?? $resultado['parametro']
                        ?? $resultado['nombre']
                        ?? 'Parámetro';


                    /*
                    |--------------------------------------------------------------------------
                    | RESULTADO
                    |--------------------------------------------------------------------------
                    */

                    $valorResultado =
                        $resultado['resultado']
                        ?? $resultado['valor']
                        ?? $resultado['resultado_valor']
                        ?? '';


                    /*
                    |--------------------------------------------------------------------------
                    | UNIDAD
                    |--------------------------------------------------------------------------
                    */

                    $unidad =
                        $resultado['unidad']
                        ?? $resultado['unidad_medida']
                        ?? '';


                    /*
                    |--------------------------------------------------------------------------
                    | REFERENCIA
                    |--------------------------------------------------------------------------
                    */

                    $referencia =
                        $resultado['valor_referencia']
                        ?? $resultado['valores_referencia']
                        ?? $resultado['referencia']
                        ?? '';


                    /*
                    |--------------------------------------------------------------------------
                    | OBSERVACIÓN
                    |--------------------------------------------------------------------------
                    */

                    $observacion =
                        $resultado['observacion']
                        ?? $resultado['observaciones']
                        ?? '';

                    ?>


                    <tr>


                        <!-- ==================================================
                             PARÁMETRO
                             ================================================== -->

                        <td>

                            <div class="parameter-name">

                                <?= e($nombreParametro) ?>

                            </div>


                            <?php if ($observacion !== ''): ?>

                                <div class="parameter-detail">

                                    <?= e($observacion) ?>

                                </div>

                            <?php endif; ?>

                        </td>


                        <!-- ==================================================
                             RESULTADO
                             ================================================== -->

                        <td>

                            <span class="result-value">

                                <?= e($valorResultado) ?>

                            </span>

                        </td>


                        <!-- ==================================================
                             UNIDAD
                             ================================================== -->

                        <td>

                            <?php if ($unidad !== ''): ?>

                                <?= e($unidad) ?>

                            <?php else: ?>

                                <span class="text-muted">

                                    —

                                </span>

                            <?php endif; ?>

                        </td>


                        <!-- ==================================================
                             REFERENCIA
                             ================================================== -->

                        <td>

                            <?php if ($referencia !== ''): ?>

                                <span class="reference-value">

                                    <?= e($referencia) ?>

                                </span>

                            <?php else: ?>

                                <span class="text-muted">

                                    —

                                </span>

                            <?php endif; ?>

                        </td>


                    </tr>


                <?php endforeach; ?>

                </tbody>

            </table>

        </div>


    <?php else: ?>


        <!-- ==========================================================
             SIN RESULTADOS
             ========================================================== -->

        <div class="empty-state">

            <div class="empty-icon">

                <i class="bi bi-clipboard2-x"></i>

            </div>


            <div class="empty-title">

                No hay resultados registrados

            </div>


            <p class="empty-text">

                Este examen está disponible, pero actualmente
                no tiene resultados para mostrar.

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
