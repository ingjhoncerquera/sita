<?php


$esModal =
    isset($_GET['modal']) &&
    $_GET['modal'] === '1';


/*
 * ============================================================
 * HEADER / NAVBAR Ori
 * ============================================================
 */

if (!$esModal) {

    require_once __DIR__ . '/../layout/header.php';
    require_once __DIR__ . '/../layout/navbar.php';

}


$examen = $examen ?? [];
$parametros = $parametros ?? [];
$resultados = $resultados ?? [];


/*
 * ============================================================
 * CONTEXTO DE ÁREA DE TRABAJO
 * ============================================================
 */

$areaTrabajoId =
    isset($areaTrabajoId)
        ? (int)$areaTrabajoId
        : 0;


$buscarTrabajo =
    isset($buscarTrabajo)
        ? trim($buscarTrabajo)
        : '';


/*
 * ============================================================
 * TIPO DE RESULTADO
 * ============================================================
 *
 * Tiene parámetros:
 *      Resultado mediante parámetros
 *
 * No tiene parámetros:
 *      Resultado mediante PDF
 *
 * NO se utiliza resultado_laboratorio para decidir.
 * ============================================================
 */

$esResultadoPdf =
    empty($parametros);


/*
 * ============================================================
 * DIGITACIÓN INDIVIDUAL
 * ============================================================
 *
 * Este flujo se utiliza únicamente cuando se selecciona
 * expresamente un examen automático para digitar su resultado
 * de forma individual.
 * ============================================================
 */

$esDigitacionIndividual =
    isset($_GET['action']) &&
    trim($_GET['action']) === 'manualIndividual';


/*
 * ============================================================
 * RESULTADOS EXISTENTES
 * ============================================================
 *
 * Organizamos los resultados existentes por parametroId
 * para poder seleccionarlos automáticamente.
 * ============================================================
 */

$resultadosExistentes = [];


foreach ($resultados as $resultado) {

    $idParametro = (int)(
        $resultado['parametroId'] ?? 0
    );


    if ($idParametro > 0) {

        $resultadosExistentes[$idParametro] =
            $resultado['resultado'] ?? '';

    }

}


/*
 * ============================================================
 * DATOS DEL EXAMEN
 * ============================================================
 */

$idExamen = (int)(
    $examen['id_examen'] ?? 0
);


$nombrePaciente =
    $examen['paciente_nombre'] ?? '';


$identificacion =
    trim(
        ($examen['tipo_identificacion'] ?? '') .
        ' ' .
        ($examen['identificacion'] ?? '')
    );


$nombreExamen =
    $examen['nombre_cups'] ?? 'Examen';


$codigoCups =
    $examen['codigo_cups'] ?? '';


$autorizacion =
    $examen['autorizacion'] ?? '';


$contrato =
    $examen['contrato_nombre'] ?? '';


$area =
    $examen['area_nombre'] ?? '';


$sede =
    $examen['sede_nombre'] ?? '';


$fechaFactura =
    $examen['fecha_factura'] ?? '';


$resultadoPdfExistente =
    trim(
        $examen['resultado_pdf'] ?? ''
    );


if ($fechaFactura !== '') {

    $fechaFormateada =
        date(
            'd/m/Y H:i',
            strtotime($fechaFactura)
        );

} else {

    $fechaFormateada = '';

}

?>

<?php if ($esModal): ?>


<!-- =====================================================
     BOOTSTRAP PARA EL CONTENIDO DEL IFRAME
     ===================================================== -->

<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
>

<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
>


<?php endif; ?>

<style>

/*
 * ============================================================
 * CONTENEDOR GENERAL
 * ============================================================
 */

.resultado-manual-wrapper {

    font-size:
        0.78rem;

}


.resultado-modal-wrapper {

    padding:
        10px;

    background:
        #f8f9fa;

    min-height:
        100vh;

}


/*
 * ============================================================
 * CONTENEDOR CUANDO NO ES MODAL
 * ============================================================
 */

.resultado-manual-wrapper .card {

    border-radius:
        10px;

}


.resultado-manual-wrapper .card-header {

    padding:
        0.65rem 0.8rem;

}


.resultado-manual-wrapper .card-body {

    padding:
        0.7rem 0.8rem;

}


.resultado-manual-wrapper .card-footer {

    padding:
        0.55rem 0.8rem 0.7rem;

}


/*
 * ============================================================
 * ENCABEZADO
 * ============================================================
 */

.resultado-manual-titulo {

    font-size:
        1rem;

    font-weight:
        700;

    color:
        #212529;

}


.resultado-manual-subtitulo {

    font-size:
        0.68rem;

    color:
        #6c757d;

}


.resultado-manual-icono {

    width:
        32px;

    height:
        32px;

    min-width:
        32px;

    display:
        inline-flex;

    align-items:
        center;

    justify-content:
        center;

    border-radius:
        8px;

    background:
        rgba(13, 110, 253, 0.08);

}


/*
 * ============================================================
 * INFORMACIÓN DEL EXAMEN
 * ============================================================
 */

.info-examen-compacta {

    background:
        #ffffff;

    border:
        1px solid #e9ecef;

    border-radius:
        9px;

}


.info-examen-compacta .titulo-examen {

    font-size:
        0.9rem;

    font-weight:
        700;

    color:
        #212529;

    line-height:
        1.25;

}


.info-examen-compacta .dato-label {

    font-size:
        0.61rem;

    color:
        #6c757d;

    margin-bottom:
        1px;

}


.info-examen-compacta .dato-valor {

    font-size:
        0.74rem;

    font-weight:
        600;

    color:
        #343a40;

    line-height:
        1.25;

    word-break:
        break-word;

}


/*
 * ============================================================
 * BADGES
 * ============================================================
 */

.resultado-manual-wrapper .badge {

    font-size:
        0.61rem;

    font-weight:
        600;

    padding:
        0.32rem 0.48rem;

}


/*
 * ============================================================
 * MENSAJES
 * ============================================================
 */

#mensajeResultado {

    font-size:
        0.72rem;

    margin-bottom:
        0.55rem;

}


/*
 * ============================================================
 * PANEL DE PARÁMETROS
 * ============================================================
 */

.panel-resultados {

    background:
        #ffffff;

}


.panel-resultados-header {

    display:
        flex;

    justify-content:
        space-between;

    align-items:
        center;

    gap:
        10px;

}


.panel-resultados-titulo {

    font-size:
        0.82rem;

    font-weight:
        700;

}


.panel-resultados-subtitulo {

    font-size:
        0.63rem;

    color:
        #6c757d;

}


/*
 * ============================================================
 * DOS COLUMNAS DE RESULTADOS
 * ============================================================
 *
 * Cada parámetro ocupa una mitad de la pantalla.
 * ============================================================
 */

.parametros-grid {

    display:
        grid;

    grid-template-columns:
        repeat(2, minmax(0, 1fr));

    gap:
        8px;

}


/*
 * ============================================================
 * TARJETA DE CADA PARÁMETRO
 * ============================================================
 */

.parametro-card {

    background:
        #ffffff;

    border:
        1px solid #e3e7eb;

    border-radius:
        8px;

    padding:
        9px;

    transition:
        border-color 0.15s ease,
        box-shadow 0.15s ease;

}


.parametro-card:hover {

    border-color:
        #cfd6dd;

    box-shadow:
        0 2px 8px rgba(0, 0, 0, 0.04);

}


/*
 * ============================================================
 * ENCABEZADO DEL PARÁMETRO
 * ============================================================
 */

.parametro-card-header {

    display:
        flex;

    align-items:
        flex-start;

    justify-content:
        space-between;

    gap:
        8px;

    margin-bottom:
        6px;

}


.parametro-card-nombre {

    font-size:
        0.74rem;

    font-weight:
        700;

    color:
        #212529;

    line-height:
        1.25;

}


.parametro-card-numero {

    font-size:
        0.59rem;

    color:
        #8a939b;

    margin-top:
        1px;

}


.parametro-card-unidad {

    font-size:
        0.6rem;

    color:
        #6c757d;

    white-space:
        nowrap;

}


/*
 * ============================================================
 * RESULTADO
 * ============================================================
 */

.parametro-card-label {

    display:
        block;

    font-size:
        0.62rem;

    font-weight:
        600;

    color:
        #495057;

    margin-bottom:
        3px;

}


.parametro-card .form-control,
.parametro-card .form-select {

    height:
        34px;

    min-height:
        34px;

    padding:
        0.25rem 0.5rem;

    font-size:
        0.72rem;

    border-radius:
        6px;

}


/*
 * ============================================================
 * REFERENCIA
 * ============================================================
 */

.parametro-referencia {

    font-size:
        0.6rem;

    color:
        #6c757d;

    line-height:
        1.2;

    margin-top:
        3px;

}

/*
 * ============================================================
 * AVISO DE VALOR FUERA DE REFERENCIA (solo campos digitados)
 * ============================================================
 */
.resultado-texto.fuera-rango {
    border-color: #f0ad4e !important;
    background-color: #fffaf0;
    box-shadow: 0 0 0 0.15rem rgba(240, 173, 78, 0.25);
}

.resultado-texto.muy-fuera-rango {
    border-color: #dc3545 !important;
    background-color: #fff5f5;
    box-shadow: 0 0 0 0.15rem rgba(220, 53, 69, 0.25);
}

.aviso-rango {
    display: flex;
    align-items: flex-start;
    gap: 4px;
    margin-top: 4px;
    padding: 4px 6px;
    border-radius: 5px;
    border: 1px solid #ffe08a;
    background: #fff3cd;
    color: #7a5b00;
    font-size: 0.65rem;
    font-weight: 500;
    line-height: 1.25;
}

.aviso-rango i {
    flex-shrink: 0;
    margin-top: 1px;
}

.aviso-rango-muy {
    border-color: #f1aeb5;
    background: #f8d7da;
    color: #842029;
    font-weight: 600;
}



/*
 * ============================================================
 * ESTADO
 * ============================================================
 */

.parametro-estado {

    display:
        inline-flex;

    align-items:
        center;

    gap:
        3px;

    margin-top:
        5px;

    padding:
        3px 6px;

    border-radius:
        5px;

    font-size:
        0.58rem;

    line-height:
        1;

}


.parametro-estado-completo {

    background:
        #d1e7dd;

    color:
        #0f5132;

}


.parametro-estado-pendiente {

    background:
        #f8f9fa;

    color:
        #6c757d;

    border:
        1px solid #e9ecef;

}


/*
 * ============================================================
 * SELECT2
 * ============================================================
 */

.select2-container {

    width:
        100% !important;

}


.select2-container
.select2-selection--single {

    height:
        34px !important;

    border:
        1px solid #dee2e6 !important;

    border-radius:
        6px !important;

    display:
        flex !important;

    align-items:
        center !important;

}


.select2-container
.select2-selection--single
.select2-selection__rendered {

    padding-left:
        9px !important;

    padding-right:
        25px !important;

    line-height:
        32px !important;

    font-size:
        0.72rem !important;

}


.select2-container
.select2-selection--single
.select2-selection__arrow {

    height:
        32px !important;

}


.select2-dropdown {

    border-color:
        #dee2e6 !important;

}


.select2-container--default
.select2-search--dropdown
.select2-search__field {

    border:
        1px solid #dee2e6 !important;

    border-radius:
        5px !important;

    padding:
        5px 8px !important;

    font-size:
        0.72rem !important;

}


.select2-results__option {

    padding:
        6px 9px !important;

    font-size:
        0.7rem !important;

}


/*
 * ============================================================
 * BOTONES
 * ============================================================
 */

.resultado-manual-wrapper .btn {

    font-size:
        0.7rem;

    padding:
        0.36rem 0.65rem;

}


.resultado-manual-wrapper .btn-sm {

    font-size:
        0.66rem;

}


/*
 * ============================================================
 * TEXTO DE AYUDA
 * ============================================================
 */

.resultado-ayuda {

    font-size:
        0.62rem;

    color:
        #6c757d;

    line-height:
        1.25;

}


/*
 * ============================================================
 * PDF
 * ============================================================
 */

.pdf-icono {

    font-size:
        2.6rem !important;

}


/*
 * ============================================================
 * RESPONSIVE
 * ============================================================
 */

@media (max-width: 991.98px) {

    .parametros-grid {

        grid-template-columns:
            repeat(2, minmax(0, 1fr));

    }

}


@media (max-width: 767.98px) {

    .resultado-modal-wrapper {

        padding:
            7px;

    }


    .parametros-grid {

        grid-template-columns:
            1fr;

    }


    .resultado-manual-wrapper .card-body {

        padding:
            0.6rem;

    }


    .parametro-card {

        padding:
            8px;

    }

}


@media (max-width: 575.98px) {

    .resultado-manual-titulo {

        font-size:
            0.9rem;

    }


    .info-examen-compacta .dato-valor {

        font-size:
            0.7rem;

    }

}

</style>

<div
    class="<?=
        $esModal
            ? 'resultado-modal-wrapper resultado-manual-wrapper'
            : 'container-fluid py-3 resultado-manual-wrapper'
    ?>"
>


<!-- =====================================================
     ENCABEZADO
     ===================================================== -->

<div
    class="
        d-flex
        flex-column
        flex-md-row
        justify-content-between
        align-items-md-center
        gap-2
        mb-2
    "
>

    <div>

        <div class="d-flex align-items-center gap-2">

            <span class="resultado-manual-icono">

                <i
                    class="
                        bi
                        bi-clipboard2-pulse
                        text-primary
                    "
                ></i>

            </span>

            <div>

                <div class="resultado-manual-titulo">

                    Registrar resultados

                </div>

                <div class="resultado-manual-subtitulo">

                    <?php if ($esDigitacionIndividual): ?>

                        Digitación individual del resultado automático.

                    <?php else: ?>

                        Registro del examen en proceso de análisis.

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>


    <?php if (!$esModal): ?>

        <a
            href="index.php?controller=resultado&action=index<?= $areaTrabajoId > 0 ? '&area_id=' . $areaTrabajoId : '' ?><?= $buscarTrabajo !== '' ? '&buscar=' . urlencode($buscarTrabajo) : '' ?>"
            class="btn btn-outline-secondary"
        >

            <i class="bi bi-arrow-left me-1"></i>

            Volver

        </a>

    <?php endif; ?>

</div>


<!-- =====================================================
     INFORMACIÓN DEL EXAMEN
     ===================================================== -->

<div class="card border-0 shadow-sm mb-2">

    <div class="card-body info-examen-compacta p-2">

        <div
            class="
                d-flex
                flex-column
                flex-lg-row
                justify-content-between
                align-items-lg-center
                gap-2
            "
        >

            <div>

                <div class="titulo-examen">

                    <?= htmlspecialchars(
                        $nombreExamen,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </div>

                <div
                    class="text-muted"
                    style="font-size:.61rem;"
                >

                    <?php if ($codigoCups !== ''): ?>

                        CUPS:
                        <strong>
                            <?= htmlspecialchars(
                                $codigoCups,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </strong>

                        <span class="mx-1">•</span>

                    <?php endif; ?>

                    Examen #<?= $idExamen ?>

                </div>

            </div>


            <div class="d-flex gap-1 flex-wrap">

                <?php if ($esDigitacionIndividual): ?>

                    <span class="badge text-bg-primary">

                        <i class="bi bi-pencil-square me-1"></i>

                        Digitación individual

                    </span>

                    <span class="badge text-bg-warning">

                        Examen automático

                    </span>

                <?php elseif ($esResultadoPdf): ?>

                    <span class="badge text-bg-info">

                        <i class="bi bi-file-earmark-pdf me-1"></i>

                        Resultado PDF

                    </span>

                    <span class="badge text-bg-warning">

                        En proceso de análisis

                    </span>

                <?php else: ?>

                    <span class="badge text-bg-secondary">

                        <i class="bi bi-list-check me-1"></i>

                        Resultado por parámetros

                    </span>

                    <span class="badge text-bg-warning">

                        En proceso de análisis

                    </span>

                <?php endif; ?>

            </div>

        </div>


        <!-- DATOS COMPACTOS -->

        <div class="row g-2 mt-1">

            <div class="col-12 col-md-6 col-lg-3">

                <div class="dato-label">
                    Paciente
                </div>

                <div class="dato-valor">

                    <?= htmlspecialchars(
                        $nombrePaciente,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </div>

            </div>


            <div class="col-6 col-md-3 col-lg-2">

                <div class="dato-label">
                    Identificación
                </div>

                <div class="dato-valor">

                    <?= htmlspecialchars(
                        $identificacion,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </div>

            </div>


            <div class="col-6 col-md-3 col-lg-2">

                <div class="dato-label">
                    Autorización
                </div>

                <div class="dato-valor">

                    <?= htmlspecialchars(
                        $autorizacion,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </div>

            </div>


            <div class="col-6 col-md-3 col-lg-2">

                <div class="dato-label">
                    Fecha
                </div>

                <div class="dato-valor">

                    <?= htmlspecialchars(
                        $fechaFormateada,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </div>

            </div>


            <div class="col-6 col-md-3 col-lg-3">

                <div class="dato-label">
                    Contrato
                </div>

                <div class="dato-valor">

                    <?= htmlspecialchars(
                        $contrato,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </div>

            </div>


            <div class="col-6 col-md-4">

                <div class="dato-label">
                    Área
                </div>

                <div class="dato-valor">

                    <?= htmlspecialchars(
                        $area,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </div>

            </div>


            <div class="col-6 col-md-4">

                <div class="dato-label">
                    Sede
                </div>

                <div class="dato-valor">

                    <?= htmlspecialchars(
                        $sede,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- =====================================================
     MENSAJE
     ===================================================== -->

<div
    id="mensajeResultado"
    class="alert d-none py-2 px-3"
    role="alert"
></div>


<!-- =====================================================
     RESULTADO PDF
     ===================================================== -->

<?php if ($esResultadoPdf && !$esDigitacionIndividual): ?>

    <form
        id="formResultadoPdf"
        method="POST"
        action="index.php?controller=resultado&action=guardar"
        enctype="multipart/form-data"
    >

        <input
            type="hidden"
            name="id_examen"
            value="<?= $idExamen ?>"
        >

        <input
            type="hidden"
            name="area_id"
            value="<?= $areaTrabajoId ?>"
        >

        <input
            type="hidden"
            name="buscar"
            value="<?= htmlspecialchars(
                $buscarTrabajo,
                ENT_QUOTES,
                'UTF-8'
            ) ?>"
        >


        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white border-0">

                <div class="panel-resultados-header">

                    <div>

                        <div class="panel-resultados-titulo">

                            <i
                                class="
                                    bi
                                    bi-file-earmark-pdf
                                    text-danger
                                    me-1
                                "
                            ></i>

                            Resultado del análisis

                        </div>

                        <div class="panel-resultados-subtitulo">

                            Este procedimiento no tiene parámetros
                            manuales. El resultado debe cargarse
                            mediante PDF.

                        </div>

                    </div>

                </div>

            </div>


            <div class="card-body">

                <div
                    class="
                        border
                        rounded-3
                        p-2
                        bg-light
                    "
                >

                    <div class="row align-items-center g-2">

                        <div class="col-12 col-md-1 text-center">

                            <i
                                class="
                                    bi
                                    bi-file-earmark-pdf
                                    text-danger
                                    pdf-icono
                                "
                            ></i>

                        </div>


                        <div class="col-12 col-md-11">

                            <div class="mb-2">

                                <label
                                    for="resultado_pdf"
                                    class="
                                        form-label
                                        fw-semibold
                                        mb-1
                                    "
                                >

                                    Cargar resultado PDF

                                </label>

                                <input
                                    type="file"
                                    name="resultado_pdf"
                                    id="resultado_pdf"
                                    class="form-control"
                                    accept="application/pdf,.pdf"
                                    required
                                >

                                <div class="form-text">

                                    PDF únicamente.
                                    Tamaño máximo: 10 MB.

                                </div>

                            </div>


                            <?php if (
                                $resultadoPdfExistente !== ''
                            ): ?>

                                <div
                                    class="
                                        alert
                                        alert-success
                                        mb-2
                                        py-2
                                        px-3
                                        small
                                    "
                                >

                                    <i
                                        class="bi bi-check-circle me-1"
                                    ></i>

                                    Este examen ya tiene un resultado
                                    PDF registrado.

                                    <strong>
                                        Si carga otro PDF, se actualizará.
                                    </strong>

                                </div>

                            <?php endif; ?>


                            <div
                                class="
                                    alert
                                    alert-info
                                    mb-0
                                    py-2
                                    px-3
                                    small
                                "
                            >

                                <i
                                    class="bi bi-info-circle me-1"
                                ></i>

                                El PDF quedará asociado al examen
                                <strong>
                                    #<?= $idExamen ?>
                                </strong>
                                del paciente
                                <strong>
                                    <?= htmlspecialchars(
                                        $nombrePaciente,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </strong>.

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <div class="card-footer bg-white border-0">

                <div
                    class="
                        d-flex
                        flex-column
                        flex-md-row
                        justify-content-between
                        align-items-md-center
                        gap-2
                    "
                >

                    <div class="resultado-ayuda">

                        <i class="bi bi-filetype-pdf me-1"></i>

                        Formato permitido: PDF

                    </div>


                    <button
                        type="submit"
                        id="btnGuardarPdf"
                        class="btn btn-primary"
                    >

                        <i class="bi bi-upload me-1"></i>

                        Cargar resultado PDF

                    </button>

                </div>

            </div>

        </div>

    </form>


<!-- =====================================================
     RESULTADO MANUAL / DIGITACIÓN INDIVIDUAL
     ===================================================== -->

<?php else: ?>


    <form
        id="formResultados"
        method="POST"
        action="<?=
            $esDigitacionIndividual
                ? 'index.php?controller=resultado&action=guardarIndividual'
                : 'index.php?controller=resultado&action=guardar'
        ?>"
    >

        <input
            type="hidden"
            name="id_examen"
            value="<?= $idExamen ?>"
        >

        <input
            type="hidden"
            name="area_id"
            value="<?= $areaTrabajoId ?>"
        >

        <input
            type="hidden"
            name="buscar"
            value="<?= htmlspecialchars(
                $buscarTrabajo,
                ENT_QUOTES,
                'UTF-8'
            ) ?>"
        >


        <div class="card border-0 shadow-sm panel-resultados">

            <!-- =================================================
                 CABECERA
                 ================================================= -->

            <div class="card-header bg-white border-0">

                <div class="panel-resultados-header">

                    <div>

                        <div class="panel-resultados-titulo">

                            <?php if ($esDigitacionIndividual): ?>

                                <i
                                    class="
                                        bi
                                        bi-pencil-square
                                        text-primary
                                        me-1
                                    "
                                ></i>

                                Digitar resultado individual

                            <?php else: ?>

                                <i
                                    class="
                                        bi
                                        bi-list-check
                                        text-primary
                                        me-1
                                    "
                                ></i>

                                Parámetros del examen

                            <?php endif; ?>

                        </div>

                        <div class="panel-resultados-subtitulo">

                            <?php if ($esDigitacionIndividual): ?>

                                Ingrese manualmente el resultado del
                                examen automático seleccionado.

                            <?php else: ?>

                                <?= count($parametros) ?>
                                parámetro(s) manual(es)

                            <?php endif; ?>

                        </div>

                    </div>


                    <div>

                        <span
                            class="
                                badge
                                bg-light
                                text-secondary
                                border
                            "
                        >

                            <?= count($parametros) ?>

                            <?= count($parametros) === 1
                                ? 'parámetro'
                                : 'parámetros'
                            ?>

                        </span>

                    </div>

                </div>

            </div>


            <!-- =================================================
                 AVISO DIGITACIÓN INDIVIDUAL
                 ================================================= -->

            <?php if ($esDigitacionIndividual): ?>

                <div class="px-2 pt-2">

                    <div
                        class="
                            alert
                            alert-info
                            border-0
                            small
                            py-2
                            px-3
                            mb-0
                        "
                    >

                        <i
                            class="bi bi-info-circle me-1"
                        ></i>

                        <strong>Digitación individual:</strong>

                        el resultado se asociará únicamente al examen

                        <strong>
                            #<?= $idExamen ?>
                        </strong>.

                        Los demás exámenes de la autorización
                        permanecerán sin cambios.

                    </div>

                </div>

            <?php endif; ?>


            <!-- =================================================
                 PARÁMETROS
                 ================================================= -->

            <div class="card-body">

                <div class="parametros-grid">


                    <?php foreach (
                        $parametros as $indice => $parametro
                    ): ?>

                        <?php

                        $idParametro =
                            (int)(
                                $parametro['id_parametro']
                                ?? 0
                            );


                        $nombreParametro =
                            $parametro['nombre'] ?? '';


                        $unidad =
                            $parametro['unidad'] ?? '';


                        $referencia =
                            $parametro['valor_referencia']
                            ?? '';


                        /*
                         * Las respuestas vienen desde
                         * tipo_resultados a través del modelo.
                         */

                        $respuestasParametro =
                            $parametro['respuestas']
                            ?? [];


                        $valorActual =
                            $resultadosExistentes[
                                $idParametro
                            ]
                            ?? '';


                        /*
                         * Si existen respuestas configuradas,
                         * utilizamos SELECT.
                         */

                        $tieneRespuestas =
                            !empty(
                                $respuestasParametro
                            );


                        /*
                         * Select2 cuando existen 6 o más
                         * opciones.
                         */

                        $usarBusqueda =
                            count(
                                $respuestasParametro
                            ) >= 6;

                        ?>


                        <!-- =================================================
                             TARJETA DE PARÁMETRO
                             ================================================= -->

                        <div class="parametro-card">


                            <!-- ENCABEZADO -->

                            <div
                                class="
                                    parametro-card-header
                                "
                            >

                                <div>

                                    <div
                                        class="
                                            parametro-card-nombre
                                        "
                                    >

                                        <?= htmlspecialchars(
                                            $nombreParametro,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </div>

                                    <div
                                        class="
                                            parametro-card-numero
                                        "
                                    >

                                        Parámetro #<?= $idParametro ?>

                                    </div>

                                </div>


                                <?php if (
                                    $unidad !== ''
                                ): ?>

                                    <div
                                        class="
                                            parametro-card-unidad
                                        "
                                    >

                                        <?= htmlspecialchars(
                                            $unidad,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </div>

                                <?php endif; ?>

                            </div>


                            <!-- RESULTADO -->

                            <label
                                class="
                                    parametro-card-label
                                "
                            >

                                Resultado

                            </label>


                            <?php if ($tieneRespuestas): ?>


                                <!-- SELECT -->

                                <select
                                    name="resultado[<?= $idParametro ?>]"
                                    class="
                                        form-select
                                        resultado-select
                                        <?= $usarBusqueda
                                            ? 'select-buscable'
                                            : ''
                                        ?>
                                    "
                                    data-parametro="<?= $idParametro ?>"
                                    data-opciones="<?= count($respuestasParametro) ?>"
                                >

                                    <option value="">

                                        Seleccione un resultado...

                                    </option>


                                    <?php foreach (
                                        $respuestasParametro
                                        as $respuesta
                                    ): ?>

                                        <?php

                                        $valorRespuesta =
                                            $respuesta['nombre']
                                            ?? '';


                                        $seleccionado =
                                            (
                                                (string)$valorActual
                                                ===
                                                (string)$valorRespuesta
                                            );

                                        ?>


                                        <option
                                            value="<?= htmlspecialchars(
                                                $valorRespuesta,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>"
                                            <?= $seleccionado
                                                ? 'selected'
                                                : ''
                                            ?>
                                        >

                                            <?= htmlspecialchars(
                                                $valorRespuesta,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>

                                        </option>


                                    <?php endforeach; ?>

                                </select>


                            <?php else: ?>


                                <!-- CAJA DE TEXTO -->

                                <input
                                    type="text"
                                    name="resultado[<?= $idParametro ?>]"
                                    class="form-control resultado-texto"
                                    value="<?= htmlspecialchars(
                                        $valorActual,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>"
                                    placeholder="Ingrese el resultado..."
                                    autocomplete="off"
                                    data-parametro="<?= $idParametro ?>"
                                    data-nombre-parametro="<?= htmlspecialchars(
                                        $nombreParametro,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>"
                                    data-referencia="<?= htmlspecialchars(
                                        $referencia,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>"
                                    data-unidad="<?= htmlspecialchars(
                                        $unidad,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>"
                                >


                            <?php endif; ?>


                            <!-- REFERENCIA -->

                            <?php if (
                                $referencia !== ''
                            ): ?>

                                <div
                                    class="
                                        parametro-referencia
                                    "
                                >

                                    <strong>
                                        Referencia:
                                    </strong>

                                    <?= htmlspecialchars(
                                        $referencia,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </div>

                            <?php endif; ?>


                            <!-- ESTADO -->

                            <?php if (
                                $valorActual !== ''
                            ): ?>

                                <div
                                    class="
                                        parametro-estado
                                        parametro-estado-completo
                                    "
                                >

                                    <i
                                        class="
                                            bi
                                            bi-check-circle-fill
                                        "
                                    ></i>

                                    Resultado registrado

                                </div>

                            <?php else: ?>

                                <div
                                    class="
                                        parametro-estado
                                        parametro-estado-pendiente
                                    "
                                >

                                    <i
                                        class="
                                            bi
                                            bi-clock
                                        "
                                    ></i>

                                    Pendiente

                                </div>

                            <?php endif; ?>


                        </div>


                    <?php endforeach; ?>


                </div>

            </div>


            <!-- =================================================
                 PIE
                 ================================================= -->

            <div class="card-footer bg-white border-0">

                <div
                    class="
                        d-flex
                        flex-column
                        flex-md-row
                        justify-content-between
                        align-items-md-center
                        gap-2
                    "
                >

                    <div class="resultado-ayuda">

                        <?php if ($esDigitacionIndividual): ?>

                            <i
                                class="
                                    bi
                                    bi-pencil-square
                                    me-1
                                "
                            ></i>

                            El resultado será guardado únicamente
                            para este examen.

                        <?php else: ?>

                            <i
                                class="
                                    bi
                                    bi-info-circle
                                    me-1
                                "
                            ></i>

                            Puede guardar los resultados
                            parcialmente. El análisis se completará
                            cuando todos los parámetros tengan
                            resultado.

                        <?php endif; ?>

                    </div>


                    <button
                        type="submit"
                        id="btnGuardarResultados"
                        class="btn btn-primary"
                    >

                        <i
                            class="
                                bi
                                bi-save
                                me-1
                            "
                        ></i>

                        <?php if ($esDigitacionIndividual): ?>

                            Guardar resultado individual

                        <?php else: ?>

                            Guardar resultados

                        <?php endif; ?>

                    </button>

                </div>

            </div>

        </div>

    </form>

<?php endif; ?>


</div>

<!-- =========================================================
     JQUERY
     ========================================================= -->

<script
    src="https://code.jquery.com/jquery-3.7.1.min.js"
></script>

<!-- =========================================================
     SELECT2
     ========================================================= -->

<link
    href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css"
    rel="stylesheet"
/>

<script
    src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"
></script>

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {


        /*
         * =====================================================
         * SELECT2
         * =====================================================
         */

        if (
            typeof window.jQuery !== 'undefined' &&
            typeof window.jQuery.fn.select2 !== 'undefined'
        ) {

            window.jQuery('.select-buscable').each(
                function () {

                    window.jQuery(this).select2({

                        width:
                            '100%',

                        placeholder:
                            'Seleccione o busque un resultado...',

                        allowClear:
                            true,

                        language: {

                            noResults:
                                function () {

                                    return 'No se encontraron resultados';

                                }

                        }

                    });

                }
            );

        } else {

            console.warn(
                'Select2 no pudo inicializarse porque jQuery o Select2 no están disponibles.'
            );

        }


        /*
         * =====================================================
         * MENSAJE GENERAL
         * =====================================================
         */

        const mensaje =
            document.getElementById(
                'mensajeResultado'
            );


        /*
         * =====================================================
         * MOSTRAR MENSAJE
         * =====================================================
         */

        function mostrarMensaje(
            clase,
            contenido
        ) {

            if (!mensaje) {

                return;

            }


            mensaje.className =
                'alert ' + clase;


            mensaje.innerHTML =
                contenido;


            /*
             * Si no es modal, desplazamos arriba.
             *
             * En modal evitamos movimientos innecesarios.
             */

            <?php if (!$esModal): ?>

                window.scrollTo({

                    top:
                        0,

                    behavior:
                        'smooth'

                });

            <?php endif; ?>

        }


        /*
         * =====================================================
         * REGRESAR AL ÁREA DE TRABAJO
         * =====================================================
         */

        function regresarAlAreaTrabajo(
            resultado
        ) {

            const datos =
                resultado &&
                resultado.datos
                    ? resultado.datos
                    : {};


            const areaId =
                parseInt(

                    datos.area_id ||
                    <?= (int)$areaTrabajoId ?> ||
                    0,

                    10

                );


            const buscar =
                typeof datos.buscar !== 'undefined'
                    ? datos.buscar
                    : <?= json_encode(
                        $buscarTrabajo,
                        JSON_UNESCAPED_UNICODE
                    ) ?>;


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


            if (
                typeof buscar === 'string' &&
                buscar.trim() !== ''
            ) {

                parametros.push(

                    'buscar=' +
                    encodeURIComponent(
                        buscar.trim()
                    )

                );

            }


            if (parametros.length > 0) {

                url +=
                    '&' +
                    parametros.join('&');

            }


            /*
             * Cuando estamos dentro del modal, la navegación
             * debe hacerse en la ventana principal.
             */

            <?php if ($esModal): ?>

                if (
                    window.parent &&
                    window.parent !== window
                ) {

                    window.parent.location.href =
                        url;

                } else {

                    window.location.href =
                        url;

                }

            <?php else: ?>

                window.location.href =
                    url;

            <?php endif; ?>

        }


                /*
         * =====================================================
         * ALERTAS DE VALORES FUERA DE REFERENCIA
         * (solo campos DIGITADOS; las listas no se evalúan)
         * =====================================================
         *
         * Esta validación NO bloquea el guardado. Solo avisa al
         * profesional; el resultado final es su responsabilidad.
         *
         * AVISO INMEDIATO (debajo del campo, mientras digita):
         *
         *   - ALTO / BAJO         -> amarillo
         *   - MUY ALTO / MUY BAJO -> rojo (posible error de digitación)
         *
         * AL GUARDAR: si hay valores fuera del rango (ALTO, BAJO,
         * MUY ALTO o MUY BAJO) se muestra UNA sola confirmación con
         * la lista de esos valores. Si el profesional acepta, el
         * resultado se guarda tal como lo digitó; si cancela, vuelve
         * al primer valor dudoso para revisarlo.
         *
         * Reconoce referencias como:
         *
         *   13.5 - 17.5 g/dL           (rango)
         *   150.000 - 450.000 /uL      (miles con punto)
         *   1.005 - 1.030              (densidad)
         *   Hombres 13-17 Mujeres 12-16 (usa el rango más amplio)
         *   < 10, <= 10, hasta 15      (máximo)
         *   > 5, >= 5, mínimo 5        (mínimo)
         *
         * Si la referencia es texto, o tiene varias reglas que no
         * se pueden interpretar con seguridad, NO genera aviso.
         * =====================================================
         */

        /* Ajustes ------------------------------------------- */

        // "MUY ALTO": desde 1.5 veces el límite superior.
        const FACTOR_MUY_ALTO = 1.5;

        // "MUY BAJO": hasta 0.5 veces el límite inferior.
        const FACTOR_MUY_BAJO = 0.5;

        // false -> al guardar confirma ALTO, BAJO, MUY ALTO y MUY BAJO.
        // true  -> al guardar confirma solo MUY ALTO y MUY BAJO.
        const CONFIRMAR_SOLO_MUY_FUERA = false;

        // Espera (ms) después de dejar de teclear para mostrar el aviso.
        const DEMORA_AVISO_MS = 600;

        const ETIQUETAS_ESTADO = {
            alto: 'ALTO',
            bajo: 'BAJO',
            muy_alto: 'MUY ALTO',
            muy_bajo: 'MUY BAJO'
        };

        /* Números ------------------------------------------- */

        // 150.000 / 1.005 -> parece "miles con punto"
        function pareceMiles(token) {
            return /^[1-9]\d{0,2}(?:\.\d{3})+$/.test(token);
        }

        function tokenANumero(token, usarMiles) {
            let t = String(token);

            if (t.indexOf('.') !== -1 && t.indexOf(',') !== -1) {
                // 1.234,5 -> 1234.5
                t = t.replace(/\./g, '').replace(',', '.');
            } else if (usarMiles && pareceMiles(t)) {
                // 150.000 -> 150000
                t = t.replace(/\./g, '');
            } else {
                // 13,5 -> 13.5
                t = t.replace(',', '.');
            }

            const numero = Number(t);

            return Number.isFinite(numero) ? numero : null;
        }

        function formatearNumero(numero) {
            return Number(numero).toLocaleString(
                'es-CO',
                { maximumFractionDigits: 4 }
            );
        }

        /* Referencia ---------------------------------------- */

        function analizarReferencia(referencia) {
            if (!referencia) {
                return null;
            }

            let texto =
                String(referencia)
                    .toLowerCase()
                    .replace(/[–—−]/g, '-')
                    .replace(/\s+/g, ' ')
                    .trim();

            if (texto === '') {
                return null;
            }

            const NUM = '(\\d+(?:[.,]\\d+)*)';

            // "entre 5 y 10" -> "5 - 10"
            texto = texto.replace(
                new RegExp('entre\\s+' + NUM + '\\s+y\\s+' + NUM, 'g'),
                '$1 - $2'
            );

            // Rangos: "13 - 17", "0 a 10", "5 hasta 10"
            const rangos = [];

            const sinRangos = texto.replace(
                new RegExp(
                    NUM + '\\s*(?:-|\\s+a\\s+|\\s+hasta\\s+)\\s*' + NUM,
                    'g'
                ),
                function (coincidencia, desde, hasta) {
                    rangos.push([desde, hasta]);
                    return ' ';
                }
            );

            // Comparadores sueltos: "< 10", "hasta 15", "> 5", "mínimo 5"
            const maximos = [];
            const minimos = [];

            const reMax = new RegExp(
                '(<=|≤|<|hasta|m[aá]ximo|menor\\s+(?:o\\s+igual\\s+)?(?:a|de|que)|inferior\\s+a)\\s*' + NUM,
                'g'
            );
            const reMin = new RegExp(
                '(>=|≥|>|m[ií]nimo|mayor\\s+(?:o\\s+igual\\s+)?(?:a|de|que)|superior\\s+a)\\s*' + NUM,
                'g'
            );

            let m;

            while ((m = reMax.exec(sinRangos)) !== null) {
                maximos.push({
                    token: m[2],
                    exclusivo:
                        m[1] === '<' ||
                        /^menor(?!\s+o\s+igual)/.test(m[1]) ||
                        /^inferior/.test(m[1])
                });
            }

            while ((m = reMin.exec(sinRangos)) !== null) {
                minimos.push({
                    token: m[2],
                    exclusivo:
                        m[1] === '>' ||
                        /^mayor(?!\s+o\s+igual)/.test(m[1]) ||
                        /^superior/.test(m[1])
                });
            }

            // Decide cómo leer los puntos: ¿miles (150.000) o decimales (13.5)?
            function resolver(tokens, construir) {
                const hayMiles =
                    tokens.some(pareceMiles) &&
                    tokens.every(function (t) {
                        return pareceMiles(t) || /^\d+$/.test(t);
                    });

                const intentos = hayMiles ? [true, false] : [false];

                for (let i = 0; i < intentos.length; i++) {
                    const regla = construir(intentos[i]);

                    if (regla) {
                        regla.miles = intentos[i];
                        return regla;
                    }
                }

                return null;
            }

            // Uno o varios rangos (p. ej. hombres / mujeres): el más amplio.
            if (
                rangos.length >= 1 &&
                maximos.length === 0 &&
                minimos.length === 0
            ) {
                const tokens = [];

                rangos.forEach(function (par) {
                    tokens.push(par[0], par[1]);
                });

                return resolver(tokens, function (usarMiles) {
                    let min = null;
                    let max = null;

                    for (let i = 0; i < rangos.length; i++) {
                        const a = tokenANumero(rangos[i][0], usarMiles);
                        const b = tokenANumero(rangos[i][1], usarMiles);

                        if (a === null || b === null || a > b) {
                            return null;
                        }

                        min = (min === null) ? a : Math.min(min, a);
                        max = (max === null) ? b : Math.max(max, b);
                    }

                    return {
                        min: min,
                        max: max,
                        minExclusivo: false,
                        maxExclusivo: false
                    };
                });
            }

            // Solo máximo: "< 10", "hasta 15"
            if (
                rangos.length === 0 &&
                maximos.length === 1 &&
                minimos.length === 0
            ) {
                return resolver([maximos[0].token], function (usarMiles) {
                    const max = tokenANumero(maximos[0].token, usarMiles);

                    return (max === null) ? null : {
                        min: null,
                        max: max,
                        minExclusivo: false,
                        maxExclusivo: maximos[0].exclusivo
                    };
                });
            }

            // Solo mínimo: "> 5", "mínimo 5"
            if (
                rangos.length === 0 &&
                minimos.length === 1 &&
                maximos.length === 0
            ) {
                return resolver([minimos[0].token], function (usarMiles) {
                    const min = tokenANumero(minimos[0].token, usarMiles);

                    return (min === null) ? null : {
                        min: min,
                        max: null,
                        minExclusivo: minimos[0].exclusivo,
                        maxExclusivo: false
                    };
                });
            }

            // Mínimo y máximo: "> 5 y < 10"
            if (
                rangos.length === 0 &&
                minimos.length === 1 &&
                maximos.length === 1
            ) {
                return resolver(
                    [minimos[0].token, maximos[0].token],
                    function (usarMiles) {
                        const min = tokenANumero(minimos[0].token, usarMiles);
                        const max = tokenANumero(maximos[0].token, usarMiles);

                        if (min === null || max === null || min > max) {
                            return null;
                        }

                        return {
                            min: min,
                            max: max,
                            minExclusivo: minimos[0].exclusivo,
                            maxExclusivo: maximos[0].exclusivo
                        };
                    }
                );
            }

            // Varias reglas mezcladas (p. ej. "normal / límite / alto"):
            // no se interpreta para evitar falsos avisos.
            return null;
        }

        /* Valor digitado ------------------------------------ */

        function leerValorDigitado(texto, usarMiles) {
            const t = String(texto).trim();

            if (t === '') {
                return null;
            }

            // "<5" o ">100": notación propia del profesional.
            if (/^[<>≤≥]/.test(t)) {
                return null;
            }

            // Rango digitado ("6-10", "5 a 8"): no se evalúa.
            if (/\d\s*(?:-|–|a)\s*\d/.test(t)) {
                return null;
            }

            const m = t.match(/^([+-]?)(\d+(?:[.,]\d+)*)/);

            if (!m) {
                return null;
            }

            const numero = tokenANumero(m[2], usarMiles);

            if (numero === null) {
                return null;
            }

            return (m[1] === '-') ? -numero : numero;
        }

        /* Evaluación ---------------------------------------- */

        // estado: normal | alto | bajo | muy_alto | muy_bajo | sin_evaluacion
        function evaluarValor(valorTexto, referencia) {
            const regla = analizarReferencia(referencia);

            if (!regla) {
                return { estado: 'sin_evaluacion' };
            }

            const valor = leerValorDigitado(valorTexto, regla.miles);

            if (valor === null) {
                return { estado: 'sin_evaluacion' };
            }

            let estado = 'normal';

            const superaMaximo =
                regla.max !== null &&
                (
                    valor > regla.max ||
                    (regla.maxExclusivo && valor === regla.max)
                );

            const bajoMinimo =
                regla.min !== null &&
                (
                    valor < regla.min ||
                    (regla.minExclusivo && valor === regla.min)
                );

            if (superaMaximo) {
                estado =
                    (regla.max > 0 && valor >= regla.max * FACTOR_MUY_ALTO)
                        ? 'muy_alto'
                        : 'alto';
            } else if (bajoMinimo) {
                if (regla.min > 0 && valor <= regla.min * FACTOR_MUY_BAJO) {
                    estado = 'muy_bajo';
                } else if (regla.min >= 0 && valor < 0) {
                    estado = 'muy_bajo';
                } else {
                    estado = 'bajo';
                }
            }

            return { estado: estado, regla: regla, valor: valor };
        }

        function esMuyFuera(estado) {
            return estado === 'muy_alto' || estado === 'muy_bajo';
        }

        /* Aviso debajo del campo ---------------------------- */

        function crearAviso(campo) {
            const aviso = document.createElement('div');

            aviso.className = 'aviso-rango d-none';
            aviso.setAttribute('role', 'alert');

            campo.insertAdjacentElement('afterend', aviso);
            campo._avisoRango = aviso;

            return aviso;
        }

        function actualizarAviso(campo) {
            const referencia = campo.dataset.referencia || '';

            const resultado =
                (referencia !== '')
                    ? evaluarValor(campo.value, referencia)
                    : { estado: 'sin_evaluacion' };

            campo.classList.remove('fuera-rango', 'muy-fuera-rango');

            const fuera =
                resultado.estado !== 'sin_evaluacion' &&
                resultado.estado !== 'normal';

            if (!fuera) {
                if (campo._avisoRango) {
                    campo._avisoRango.className = 'aviso-rango d-none';
                    campo._avisoRango.textContent = '';
                }

                return;
            }

            const muy = esMuyFuera(resultado.estado);
            const alto = resultado.estado.indexOf('alto') !== -1;
            const aviso = campo._avisoRango || crearAviso(campo);

            campo.classList.add(muy ? 'muy-fuera-rango' : 'fuera-rango');

            aviso.className = 'aviso-rango' + (muy ? ' aviso-rango-muy' : '');
            aviso.textContent = '';

            const icono = document.createElement('i');

            icono.className =
                'bi ' +
                (muy ? 'bi-x-octagon-fill' : 'bi-exclamation-triangle-fill');

            const texto = document.createElement('span');

            const titulo = document.createElement('strong');
            titulo.textContent =
                'Valor ' + ETIQUETAS_ESTADO[resultado.estado];

            let detalle = muy
                ? ' — verifique que no sea un error de digitación. '
                : (alto
                    ? ' — por encima del rango de referencia. '
                    : ' — por debajo del rango de referencia. ');

            detalle += alto
                ? 'Límite superior: ' + formatearNumero(resultado.regla.max)
                : 'Límite inferior: ' + formatearNumero(resultado.regla.min);

            texto.appendChild(titulo);
            texto.appendChild(document.createTextNode(detalle));

            aviso.appendChild(icono);
            aviso.appendChild(texto);
        }

        /* Confirmación al guardar --------------------------- */

        function obtenerValoresSospechosos() {
            const sospechosos = [];

            const campos =
                formulario
                    ? formulario.querySelectorAll('input.resultado-texto')
                    : [];

            campos.forEach(function (campo) {
                const valor = campo.value.trim();
                const referencia = campo.dataset.referencia || '';

                if (valor === '' || referencia === '') {
                    return;
                }

                const resultado = evaluarValor(valor, referencia);

                if (
                    resultado.estado === 'sin_evaluacion' ||
                    resultado.estado === 'normal'
                ) {
                    return;
                }

                if (
                    CONFIRMAR_SOLO_MUY_FUERA &&
                    !esMuyFuera(resultado.estado)
                ) {
                    return;
                }

                sospechosos.push({
                    campo: campo,
                    parametro: campo.dataset.nombreParametro || 'Parámetro',
                    valor: valor,
                    referencia: referencia,
                    unidad: campo.dataset.unidad || '',
                    estado: ETIQUETAS_ESTADO[resultado.estado]
                });
            });

            return sospechosos;
        }

        // true -> continuar | false -> cancelar el guardado
        function confirmarValoresSospechosos() {
            const sospechosos = obtenerValoresSospechosos();

            if (sospechosos.length === 0) {
                return true;
            }

            let mensaje = 'VERIFIQUE LOS VALORES INGRESADOS\n\n';

            mensaje += CONFIRMAR_SOLO_MUY_FUERA
                ? 'Estos valores están muy lejos de la referencia ' +
                  '(posible error de digitación):\n\n'
                : 'Estos valores están fuera de la referencia:\n\n';

            sospechosos.forEach(function (item, indice) {
                mensaje +=
                    (indice + 1) + '. ' + item.parametro + ': ' + item.valor;

                if (item.unidad !== '') {
                    mensaje += ' ' + item.unidad;
                }

                mensaje +=
                    '  →  ' + item.estado +
                    '  |  Referencia: ' + item.referencia + '\n';
            });

            mensaje +=
                '\nPor favor verifique que los valores sean correctos.\n\n' +
                'Si están bien, presione ACEPTAR para continuar y guardar. ' +
                'Con CANCELAR vuelve a revisarlos.';

            const continuar = window.confirm(mensaje);

            if (!continuar) {
                // Deja el cursor en el primer valor dudoso.
                sospechosos[0].campo.focus();
                sospechosos[0].campo.select();
            }

            return continuar;
        }

        /* Activar los avisos en los campos digitados --------- */

        document
            .querySelectorAll('input.resultado-texto')
            .forEach(function (campo) {
                let temporizador = null;

                campo.addEventListener('input', function () {
                    clearTimeout(temporizador);

                    temporizador = setTimeout(function () {
                        actualizarAviso(campo);
                    }, DEMORA_AVISO_MS);
                });

                campo.addEventListener('blur', function () {
                    clearTimeout(temporizador);
                    actualizarAviso(campo);
                });

                // Valores ya guardados (al editar un resultado).
                actualizarAviso(campo);
            });

        /*
         * =====================================================
         * FORMULARIO MANUAL
         * =====================================================
         */

        const formulario =
            document.getElementById(
                'formResultados'
            );


        const boton =
            document.getElementById(
                'btnGuardarResultados'
            );


        if (formulario) {

            formulario.addEventListener(
                'submit',
                async function (event) {

                    event.preventDefault();


                    /*
                     * ==========================================
                     * VERIFICACIÓN DE VALORES
                     * ==========================================
                     *
                     * Se realiza ANTES de deshabilitar el botón
                     * y antes de enviar los datos al servidor.
                     *
                     * Si el usuario cancela:
                     *
                     * - no se guarda nada
                     * - no se hace petición AJAX
                     * - el formulario permanece intacto
                     * ==========================================
                     */

                    /*
                     * ==========================================
                     * VALIDAR QUE EXISTA AL MENOS UN RESULTADO
                     * ==========================================
                     *
                     * Los parámetros pueden quedar vacíos porque
                     * el resultado puede registrarse parcialmente.
                     * Sin embargo, no permitimos guardar el formulario
                     * completamente vacío.
                     *
                     * La validación funciona tanto para campos de
                     * texto como para SELECT normales o Select2.
                     * ==========================================
                     */

                    const camposResultado =
                        formulario.querySelectorAll(
                            '[name^="resultado["]'
                        );


                    let existeAlMenosUnResultado =
                        false;


                    camposResultado.forEach(
                        function (campo) {

                            if (
                                String(campo.value || '')
                                    .trim() !== ''
                            ) {

                                existeAlMenosUnResultado =
                                    true;

                            }

                        }
                    );


                    if (!existeAlMenosUnResultado) {

                        mostrarMensaje(

                            'alert-warning py-2',

                            '<i class="bi bi-exclamation-circle me-1"></i>' +
                            '<strong>Debe registrar al menos un resultado.</strong> ' +
                            'Puede dejar los demás parámetros vacíos y completarlos posteriormente.'

                        );

                        return;

                    }


                    const continuar =
                        confirmarValoresSospechosos();


                    if (!continuar) {

                        return;

                    }


                    if (boton) {

                        boton.disabled =
                            true;


                        boton.innerHTML =
                            '<span class="spinner-border spinner-border-sm me-1"></span>' +
                            'Guardando...';

                    }


                    mostrarMensaje(

                        'alert-info py-2',

                        '<i class="bi bi-hourglass-split me-1"></i>' +
                        'Guardando resultados...'

                    );


                    let resultado = null;


                    try {

                        const datos =
                            new FormData(
                                formulario
                            );


                        const respuesta =
                            await fetch(

                                formulario.action,

                                {

                                    method:
                                        'POST',

                                    body:
                                        datos

                                }

                            );


                        const texto =
                            await respuesta.text();


                        try {

                            resultado =
                                JSON.parse(
                                    texto
                                );

                        } catch (error) {

                            console.error(
                                'Respuesta recibida del servidor:',
                                texto
                            );

                            throw new Error(
                                'El servidor no devolvió una respuesta JSON válida.'
                            );

                        }


                        if (resultado.ok) {


                            /*
                             * ==========================================
                             * PROCESO COMPLETO
                             * ==========================================
                             */

                            if (
                                resultado.completo === true
                            ) {


                                mostrarMensaje(

                                    'alert-success py-2',

                                    '<div class="d-flex align-items-center gap-2">' +

                                        '<div class="fs-5">' +

                                            '<i class="bi bi-check-circle-fill"></i>' +

                                        '</div>' +

                                        '<div>' +

                                            '<div class="fw-bold">' +

                                                <?=
                                                    $esDigitacionIndividual
                                                        ? "'Digitación completada'"
                                                        : "'Proceso finalizado'"
                                                ?>

                                            + '</div>' +

                                            '<div>' +

                                                <?=
                                                    $esDigitacionIndividual
                                                        ? "'El resultado individual del examen #'"
                                                        : "'Los resultados del examen #'"
                                                ?>

                                                +

                                                <?= $idExamen ?>

                                                +

                                                ' fueron guardados correctamente.' +

                                            '</div>' +

                                        '</div>' +

                                    '</div>'

                                );


                                /*
                                 * ==========================================
                                 * REGRESO RÁPIDO
                                 * ==========================================
                                 *
                                 * 500 milisegundos.
                                 * ==========================================
                                 */

                                setTimeout(

                                    function () {

                                        regresarAlAreaTrabajo(
                                            resultado
                                        );

                                    },

                                    500

                                );


                            } else {


                                /*
                                 * ==========================================
                                 * GUARDADO PARCIAL
                                 * ==========================================
                                 */

                                mostrarMensaje(

                                    'alert-success py-2',

                                    '<i class="bi bi-check-circle me-1"></i>' +
                                    resultado.mensaje

                                );


                                /*
                                 * Permitimos continuar trabajando.
                                 */

                                if (boton) {

                                    boton.disabled =
                                        false;

                                }

                            }


                        } else {


                            mostrarMensaje(

                                'alert-danger py-2',

                                '<i class="bi bi-exclamation-triangle me-1"></i>' +

                                (
                                    resultado.mensaje
                                    ||
                                    'No fue posible guardar los resultados.'
                                )

                            );

                        }


                    } catch (error) {

                        console.error(
                            error
                        );


                        mostrarMensaje(

                            'alert-danger py-2',

                            '<i class="bi bi-exclamation-triangle me-1"></i>' +
                            error.message

                        );

                    } finally {


                        /*
                         * Si el proceso terminó completamente,
                         * dejamos que el redireccionamiento de
                         * 500 ms se encargue del cambio de pantalla.
                         */

                        if (
                            boton &&
                            !(
                                resultado &&
                                resultado.ok &&
                                resultado.completo === true
                            )
                        ) {

                            boton.disabled =
                                false;


                            boton.innerHTML =
                                '<i class="bi bi-save me-1"></i>' +

                                <?=
                                    $esDigitacionIndividual
                                        ? "'Guardar resultado individual'"
                                        : "'Guardar resultados'"
                                ?>
                            ;

                        }

                    }

                }
            );

        }


        /*
         * =====================================================
         * FORMULARIO PDF
         * =====================================================
         */

        const formularioPdf =
            document.getElementById(
                'formResultadoPdf'
            );


        const botonPdf =
            document.getElementById(
                'btnGuardarPdf'
            );


        const archivoPdf =
            document.getElementById(
                'resultado_pdf'
            );


        if (formularioPdf) {

            formularioPdf.addEventListener(
                'submit',
                async function (event) {

                    event.preventDefault();


                    /*
                     * ==========================================
                     * VALIDAR ARCHIVO
                     * ==========================================
                     */

                    if (
                        archivoPdf &&
                        archivoPdf.files.length === 0
                    ) {

                        mostrarMensaje(

                            'alert-danger py-2',

                            '<i class="bi bi-exclamation-triangle me-1"></i>' +
                            'Debe seleccionar un archivo PDF.'

                        );

                        return;

                    }


                    if (
                        archivoPdf &&
                        archivoPdf.files.length > 0
                    ) {

                        const archivo =
                            archivoPdf.files[0];


                        const nombre =
                            archivo.name.toLowerCase();


                        /*
                         * Validar extensión.
                         */

                        if (
                            !nombre.endsWith('.pdf')
                        ) {

                            mostrarMensaje(

                                'alert-danger py-2',

                                '<i class="bi bi-exclamation-triangle me-1"></i>' +
                                'El archivo seleccionado debe ser un PDF.'

                            );

                            return;

                        }


                        /*
                         * Máximo 10 MB.
                         */

                        if (
                            archivo.size >
                            10 * 1024 * 1024
                        ) {

                            mostrarMensaje(

                                'alert-danger py-2',

                                '<i class="bi bi-exclamation-triangle me-1"></i>' +
                                'El PDF no puede superar los 10 MB.'

                            );

                            return;

                        }

                    }


                    if (botonPdf) {

                        botonPdf.disabled =
                            true;


                        botonPdf.innerHTML =
                            '<span class="spinner-border spinner-border-sm me-1"></span>' +
                            'Cargando PDF...';

                    }


                    mostrarMensaje(

                        'alert-info py-2',

                        '<i class="bi bi-hourglass-split me-1"></i>' +
                        'Cargando y registrando el resultado PDF...'

                    );


                    let resultado = null;


                    try {

                        const datos =
                            new FormData(
                                formularioPdf
                            );


                        const respuesta =
                            await fetch(

                                formularioPdf.action,

                                {

                                    method:
                                        'POST',

                                    body:
                                        datos

                                }

                            );


                        const texto =
                            await respuesta.text();


                        try {

                            resultado =
                                JSON.parse(
                                    texto
                                );

                        } catch (error) {

                            console.error(
                                'Respuesta recibida del servidor:',
                                texto
                            );

                            throw new Error(
                                'El servidor no devolvió una respuesta JSON válida.'
                            );

                        }


                        if (resultado.ok) {


                            if (
                                resultado.completo === true
                            ) {


                                mostrarMensaje(

                                    'alert-success py-2',

                                    '<div class="d-flex align-items-center gap-2">' +

                                        '<div class="fs-5">' +

                                            '<i class="bi bi-check-circle-fill"></i>' +

                                        '</div>' +

                                        '<div>' +

                                            '<div class="fw-bold">' +
                                                'Proceso finalizado' +
                                            '</div>' +

                                            '<div>' +
                                                'El resultado PDF del examen #' +
                                                <?= $idExamen ?> +
                                                ' fue cargado correctamente.' +
                                            '</div>' +

                                        '</div>' +

                                    '</div>'

                                );


                                /*
                                 * Regreso rápido.
                                 */

                                setTimeout(

                                    function () {

                                        regresarAlAreaTrabajo(
                                            resultado
                                        );

                                    },

                                    500

                                );


                            } else {


                                mostrarMensaje(

                                    'alert-success py-2',

                                    '<i class="bi bi-check-circle me-1"></i>' +
                                    resultado.mensaje

                                );

                            }


                        } else {


                            mostrarMensaje(

                                'alert-danger py-2',

                                '<i class="bi bi-exclamation-triangle me-1"></i>' +

                                (
                                    resultado.mensaje
                                    ||
                                    'No fue posible cargar el PDF.'
                                )

                            );

                        }


                    } catch (error) {

                        console.error(
                            error
                        );


                        mostrarMensaje(

                            'alert-danger py-2',

                            '<i class="bi bi-exclamation-triangle me-1"></i>' +
                            error.message

                        );

                    } finally {


                        if (
                            botonPdf &&
                            !(
                                resultado &&
                                resultado.ok &&
                                resultado.completo === true
                            )
                        ) {

                            botonPdf.disabled =
                                false;


                            botonPdf.innerHTML =
                                '<i class="bi bi-upload me-1"></i>' +
                                'Cargar resultado PDF';

                        }

                    }

                }
            );

        }

    }
);

</script>

<?php

/*
 * ============================================================
 * FOOTER
 * ============================================================
 */

if (!$esModal) {

    require_once __DIR__ . '/../layout/footer.php';

}

?>