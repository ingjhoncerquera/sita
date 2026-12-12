<?php

require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/navbar.php';

?>

<style>

/*
|--------------------------------------------------------------------------
| ESTILOS DE PACIENTES
|--------------------------------------------------------------------------
*/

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

    box-shadow:
        0 0 0 .2rem rgba(13,110,253,.12);

}


.paciente-modal .form-control:disabled,
.paciente-modal .form-select:disabled {

    background-color: #e9ecef;
    cursor: not-allowed;

}


.modal-cargando {

    min-height: 350px;

    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;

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


</style>

<div class="container-fluid py-4">

<!-- =========================================================
     ENCABEZADO
========================================================== -->

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">


<div>

    <h2 class="fw-bold mb-1">

        <i class="bi bi-people-fill me-2"></i>

        Pacientes

    </h2>

    <p class="text-muted mb-0">

        Administración y consulta de pacientes registrados.

    </p>

</div>


<div class="mt-3 mt-md-0">

    <!-- =====================================================
         NUEVO PACIENTE
         AHORA ABRE EL ÚNICO MODAL
    ====================================================== -->

    <button
        type="button"
        class="btn btn-primary"
        onclick="abrirNuevoPaciente()"
    >

        <i class="bi bi-person-plus-fill me-1"></i>

        Nuevo paciente

    </button>

</div>


</div>

<!-- =========================================================
     MENSAJES
========================================================== -->

<?php if (isset($_SESSION['mensaje'])): ?>


<?php

$tipoMensaje = $_SESSION['tipo_mensaje'] ?? 'info';

?>

<div
    class="alert alert-<?= e($tipoMensaje) ?> alert-dismissible fade show"
    role="alert"
>

    <?php if ($tipoMensaje === 'success'): ?>

        <i class="bi bi-check-circle-fill me-2"></i>

    <?php elseif ($tipoMensaje === 'danger'): ?>

        <i class="bi bi-exclamation-triangle-fill me-2"></i>

    <?php elseif ($tipoMensaje === 'warning'): ?>

        <i class="bi bi-exclamation-circle-fill me-2"></i>

    <?php else: ?>

        <i class="bi bi-info-circle-fill me-2"></i>

    <?php endif; ?>


    <?= e($_SESSION['mensaje']) ?>


    <button
        type="button"
        class="btn-close"
        data-bs-dismiss="alert"
        aria-label="Cerrar"
    ></button>

</div>

<?php

unset($_SESSION['mensaje']);
unset($_SESSION['tipo_mensaje']);

?>


<?php endif; ?>

<?php if (!empty($_SESSION['mensaje_paciente'])): ?>


<div
    class="alert alert-success alert-dismissible fade show"
    role="alert"
>

    <i class="bi bi-check-circle-fill me-2"></i>

    <?= e($_SESSION['mensaje_paciente']) ?>

    <button
        type="button"
        class="btn-close"
        data-bs-dismiss="alert"
        aria-label="Cerrar"
    ></button>

</div>

<?php unset($_SESSION['mensaje_paciente']); ?>


<?php endif; ?>

<?php if (!empty($_SESSION['error_paciente'])): ?>


<div
    class="alert alert-danger alert-dismissible fade show"
    role="alert"
>

    <i class="bi bi-exclamation-triangle-fill me-2"></i>

    <?= e($_SESSION['error_paciente']) ?>

    <button
        type="button"
        class="btn-close"
        data-bs-dismiss="alert"
        aria-label="Cerrar"
    ></button>

</div>

<?php unset($_SESSION['error_paciente']); ?>


<?php endif; ?>

<!-- =========================================================
     TARJETA PRINCIPAL
========================================================== -->

<div class="card border-0 shadow-sm">


<!-- =====================================================
     CABECERA
====================================================== -->

<div class="card-header bg-white border-0 py-3">

    <div class="row align-items-center g-3">


        <!-- TÍTULO -->

        <div class="col-md-4">

            <h5 class="mb-1 fw-semibold">

                <i class="bi bi-list-ul me-2"></i>

                Listado de pacientes

            </h5>


            <small class="text-muted">

                <?php if (($total ?? 0) > 0): ?>

                    Mostrando

                    <strong>
                        <?= e($desde ?? 0) ?>
                    </strong>

                    a

                    <strong>
                        <?= e($hasta ?? 0) ?>
                    </strong>

                    de

                    <strong>
                        <?= e($total ?? 0) ?>
                    </strong>

                    pacientes

                <?php else: ?>

                    Pacientes encontrados:

                    <strong>
                        0
                    </strong>

                <?php endif; ?>

            </small>

        </div>


        <!-- BUSCADOR -->

        <div class="col-md-5">

            <form
                method="GET"
                action="<?= e(url('index.php')) ?>"
            >

                <input
                    type="hidden"
                    name="controller"
                    value="Paciente"
                >

                <input
                    type="hidden"
                    name="action"
                    value="index"
                >

                <input
                    type="hidden"
                    name="por_pagina"
                    value="<?= e($porPagina ?? 20) ?>"
                >


                <div class="input-group">

                    <span class="input-group-text bg-white">

                        <i class="bi bi-search"></i>

                    </span>


                    <input
                        type="text"
                        name="buscar"
                        class="form-control"
                        placeholder="Buscar por identificación, nombre, teléfono, EPS o municipio..."
                        value="<?= e($buscar ?? '') ?>"
                        autocomplete="off"
                    >


                    <?php if (!empty($buscar)): ?>

                        <a
                            href="<?= e(
                                url(
                                    'index.php?controller=Paciente&action=index&por_pagina=' .
                                    (int)($porPagina ?? 20)
                                )
                            ) ?>"
                            class="btn btn-outline-secondary"
                            title="Limpiar búsqueda"
                        >

                            <i class="bi bi-x-lg"></i>

                        </a>

                    <?php else: ?>

                        <button
                            type="submit"
                            class="btn btn-outline-primary"
                            title="Buscar"
                        >

                            <i class="bi bi-search"></i>

                        </button>

                    <?php endif; ?>

                </div>

            </form>

        </div>


        <!-- REGISTROS -->

        <div class="col-md-3">

            <div class="d-flex align-items-center justify-content-md-end gap-2">

                <label
                    for="porPagina"
                    class="text-muted small mb-0 text-nowrap"
                >

                    Mostrar

                </label>


                <form
                    method="GET"
                    action="<?= e(url('index.php')) ?>"
                    class="mb-0"
                >

                    <input
                        type="hidden"
                        name="controller"
                        value="Paciente"
                    >

                    <input
                        type="hidden"
                        name="action"
                        value="index"
                    >

                    <input
                        type="hidden"
                        name="buscar"
                        value="<?= e($buscar ?? '') ?>"
                    >


                    <select
                        id="porPagina"
                        name="por_pagina"
                        class="form-select form-select-sm"
                        onchange="this.form.submit()"
                    >

                        <option
                            value="10"
                            <?= (($porPagina ?? 20) == 10) ? 'selected' : '' ?>
                        >
                            10
                        </option>

                        <option
                            value="20"
                            <?= (($porPagina ?? 20) == 20) ? 'selected' : '' ?>
                        >
                            20
                        </option>

                        <option
                            value="50"
                            <?= (($porPagina ?? 20) == 50) ? 'selected' : '' ?>
                        >
                            50
                        </option>

                        <option
                            value="100"
                            <?= (($porPagina ?? 20) == 100) ? 'selected' : '' ?>
                            >
                            100
                        </option>

                    </select>

                </form>


                <span class="text-muted small">

                    por página

                </span>

            </div>

        </div>

    </div>

</div>


<!-- =====================================================
     CUERPO
====================================================== -->

<div class="card-body p-0">


    <?php if (!empty($pacientes)): ?>


        <div class="table-responsive">

            <table
                class="table table-hover align-middle mb-0"
                id="tablaPacientes"
            >

                <thead class="table-light">

                    <tr>

                        <th class="px-3">
                            #
                        </th>

                        <th>
                            Identificación
                        </th>

                        <th>
                            Paciente
                        </th>

                        <th>
                            Fecha nacimiento
                        </th>

                        <th>
                            Sexo
                        </th>

                        <th>
                            Teléfono
                        </th>

                        <th>
                            EPS
                        </th>

                        <th>
                            Municipio
                        </th>

                        <th>
                            Estado
                        </th>

                        <th class="text-center">
                            Acciones
                        </th>

                    </tr>

                </thead>


                <tbody>

                    <?php foreach ($pacientes as $paciente): ?>

                        <?php

                        /*
                        |--------------------------------------------------------------------------
                        | SEXO
                        |--------------------------------------------------------------------------
                        */

                        $sexo = $paciente['sexo'] ?? '';

                        switch ($sexo) {

                            case 'H':
                                $textoSexo = 'Hombre';
                                break;

                            case 'M':
                                $textoSexo = 'Mujer';
                                break;

                            case 'I':
                                $textoSexo = 'Intersexual';
                                break;

                            default:
                                $textoSexo = $sexo !== ''
                                    ? $sexo
                                    : 'No registrado';
                                break;

                        }


                        /*
                        |--------------------------------------------------------------------------
                        | TIPO PACIENTE
                        |--------------------------------------------------------------------------
                        */

                        $tipoPaciente =
                            $paciente['tipo_paciente'] ?? '';

                        $tiposPaciente = [

                            '01' => 'Contributivo cotizante',

                            '02' => 'Contributivo beneficiario',

                            '03' => 'Contributivo adicional',

                            '04' => 'Subsidiado',

                            '05' => 'No afiliado',

                            '06' => 'Especial o Excepción cotizante',

                            '07' => 'Especial o Excepción beneficiario',

                            '08' => 'Personas privadas de la libertad (Fondo Nacional de Salud)',

                            '09' => 'Tomador / Amparado ARL',

                            '10' => 'Tomador / Amparado SOAT',

                            '11' => 'Tomador / Amparado Planes Voluntarios de Salud',

                            '12' => 'Particular',

                            '13' => 'Especial o Excepción no cotizante (Ley 352/97 - servicio militar)'

                        ];


                        $tipoPacienteTexto =
                            $tiposPaciente[$tipoPaciente]
                                ?? 'No registrado';


                        /*
                        |--------------------------------------------------------------------------
                        | ZONA
                        |--------------------------------------------------------------------------
                        */

                        $zonaTexto = 'No registrada';

                        if (($paciente['zona'] ?? '') === '01') {

                            $zonaTexto = 'Urbana';

                        } elseif (($paciente['zona'] ?? '') === '02') {

                            $zonaTexto = 'Rural';

                        }


                        /*
                        |--------------------------------------------------------------------------
                        | INCAPACIDAD
                        |--------------------------------------------------------------------------
                        */

                        $incapacidadTexto =
                            (($paciente['incapacidad'] ?? '') === 'SI')
                                ? 'Sí'
                                : 'No';

                        ?>


                        <tr class="fila-paciente">


                            <!-- ID -->

                            <td class="px-3">

                                <span class="text-muted">

                                    <?= e($paciente['id_paciente']) ?>

                                </span>

                            </td>


                            <!-- IDENTIFICACIÓN -->

                            <td>

                                <div class="fw-semibold">

                                    <?= e($paciente['tipo_identificacion']) ?>

                                    -

                                    <?= e($paciente['identificacion']) ?>

                                </div>

                            </td>


                            <!-- PACIENTE -->

                            <td>

                                <div class="fw-semibold">

                                    <?= e($paciente['nombres']) ?>

                                </div>


                                <?php if (!empty($paciente['email'])): ?>

                                    <small class="text-muted">

                                        <i class="bi bi-envelope me-1"></i>

                                        <?= e($paciente['email']) ?>

                                    </small>

                                <?php endif; ?>

                            </td>


                            <!-- FECHA -->

                            <td>

                                <?php if (!empty($paciente['fecha_nacimiento'])): ?>

                                    <?= e(
                                        date(
                                            'd/m/Y',
                                            strtotime(
                                                $paciente['fecha_nacimiento']
                                            )
                                        )
                                    ) ?>

                                <?php else: ?>

                                    <span class="text-muted">

                                        No registrada

                                    </span>

                                <?php endif; ?>

                            </td>


                            <!-- SEXO -->

                            <td>

                                <?= e($textoSexo) ?>

                            </td>


                            <!-- TELÉFONO -->

                            <td>

                                <?php if (!empty($paciente['telefono'])): ?>

                                    <?= e($paciente['telefono']) ?>

                                <?php else: ?>

                                    <span class="text-muted">

                                        —

                                    </span>

                                <?php endif; ?>

                            </td>


                            <!-- EPS -->

                            <td>

                                <?php if (!empty($paciente['eps_nombre'])): ?>

                                    <?= e($paciente['eps_nombre']) ?>

                                <?php else: ?>

                                    <span class="text-muted">

                                        No registrada

                                    </span>

                                <?php endif; ?>

                            </td>


                            <!-- MUNICIPIO -->

                            <td>

                                <?php if (!empty($paciente['municipio_nombre'])): ?>

                                    <?= e($paciente['municipio_nombre']) ?>

                                <?php else: ?>

                                    <span class="text-muted">

                                        No registrado

                                    </span>

                                <?php endif; ?>

                            </td>


                            <!-- ESTADO -->

                            <td>

                                <?php if (($paciente['estado'] ?? '') === 'Activo'): ?>

                                    <span class="badge bg-success">

                                        <i class="bi bi-check-circle me-1"></i>

                                        Activo

                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-secondary">

                                        <i class="bi bi-x-circle me-1"></i>

                                        Inactivo

                                    </span>

                                <?php endif; ?>

                            </td>


                            <!-- ACCIONES -->

                            <td class="text-center">

                                <div
                                    class="btn-group"
                                    role="group"
                                    aria-label="Acciones del paciente"
                                >


                                    <!-- VER -->

                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-secondary"
                                        title="Ver información del paciente"
                                        onclick="abrirVerPaciente(<?= (int)$paciente['id_paciente'] ?>)"
                                    >

                                        <i class="bi bi-eye"></i>

                                    </button>


                                    <!-- EDITAR -->

                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        title="Editar paciente"
                                        onclick="abrirEditarPaciente(<?= (int)$paciente['id_paciente'] ?>)"
                                    >

                                        <i class="bi bi-pencil-square"></i>

                                    </button>


                                    <!-- CAMBIAR ESTADO -->

                                    <?php if (($paciente['estado'] ?? '') === 'Activo'): ?>

                                        <a
                                            href="<?= e(
                                                url(
                                                    'index.php?controller=Paciente&action=cambiarEstado&id=' .
                                                    (int)$paciente['id_paciente']
                                                )
                                            ) ?>"
                                            class="btn btn-sm btn-outline-warning"
                                            title="Inactivar paciente"
                                            onclick="return confirm('¿Está seguro de inactivar este paciente?');"
                                        >

                                            <i class="bi bi-person-dash"></i>

                                        </a>

                                    <?php else: ?>

                                        <a
                                            href="<?= e(
                                                url(
                                                    'index.php?controller=Paciente&action=cambiarEstado&id=' .
                                                    (int)$paciente['id_paciente']
                                                )
                                            ) ?>"
                                            class="btn btn-sm btn-outline-success"
                                            title="Activar paciente"
                                            onclick="return confirm('¿Desea activar este paciente?');"
                                        >

                                            <i class="bi bi-person-check"></i>

                                        </a>

                                    <?php endif; ?>


                                </div>

                            </td>

                        </tr>


                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>


    <?php else: ?>


        <?php if (!empty($buscar)): ?>

            <div class="text-center py-5 px-3">

                <div class="mb-3">

                    <i
                        class="bi bi-search"
                        style="font-size: 3rem;"
                    ></i>

                </div>

                <h5 class="fw-semibold">

                    No se encontraron pacientes

                </h5>

                <p class="text-muted mb-4">

                    No existen pacientes que coincidan con la búsqueda.

                </p>

                <a
                    href="<?= e(
                        url(
                            'index.php?controller=Paciente&action=index&por_pagina=' .
                            (int)($porPagina ?? 20)
                        )
                    ) ?>"
                    class="btn btn-outline-primary"
                >

                    <i class="bi bi-arrow-counterclockwise me-1"></i>

                    Limpiar búsqueda

                </a>

            </div>

        <?php else: ?>

            <div class="text-center py-5 px-3">

                <div class="mb-3">

                    <i
                        class="bi bi-people"
                        style="font-size: 4rem;"
                    ></i>

                </div>

                <h5 class="fw-semibold">

                    No hay pacientes registrados

                </h5>

                <p class="text-muted mb-4">

                    Actualmente no existen pacientes registrados
                    en el sistema.

                </p>

                <button
                    type="button"
                    class="btn btn-primary"
                    onclick="abrirNuevoPaciente()"
                >

                    <i class="bi bi-person-plus-fill me-1"></i>

                    Registrar primer paciente

                </button>

            </div>

        <?php endif; ?>


    <?php endif; ?>

</div>


<!-- =====================================================
     PAGINACIÓN
====================================================== -->

<?php if (($totalPaginas ?? 1) > 1): ?>

    <div class="card-footer bg-white border-0 py-3">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">


            <div class="text-muted small">

                Página

                <strong>
                    <?= e($pagina ?? 1) ?>
                </strong>

                de

                <strong>
                    <?= e($totalPaginas ?? 1) ?>
                </strong>

            </div>


            <nav aria-label="Paginación de pacientes">

                <ul class="pagination pagination-sm mb-0">


                    <!-- PRIMERA -->

                    <li
                        class="page-item <?= (($pagina ?? 1) <= 1) ? 'disabled' : '' ?>"
                    >

                        <a
                            class="page-link"
                            href="<?= e(
                                url(
                                    'index.php?controller=Paciente&action=index' .
                                    '&pagina=1' .
                                    '&por_pagina=' . (int)($porPagina ?? 20) .
                                    '&buscar=' . urlencode($buscar ?? '')
                                )
                            ) ?>"
                            title="Primera página"
                        >

                            <i class="bi bi-chevron-double-left"></i>

                        </a>

                    </li>


                    <!-- ANTERIOR -->

                    <li
                        class="page-item <?= (($pagina ?? 1) <= 1) ? 'disabled' : '' ?>"
                    >

                        <?php

                        $paginaAnterior = max(
                            1,
                            (int)($pagina ?? 1) - 1
                        );

                        ?>

                        <a
                            class="page-link"
                            href="<?= e(
                                url(
                                    'index.php?controller=Paciente&action=index' .
                                    '&pagina=' . $paginaAnterior .
                                    '&por_pagina=' . (int)($porPagina ?? 20) .
                                    '&buscar=' . urlencode($buscar ?? '')
                                )
                            ) ?>"
                            title="Página anterior"
                        >

                            <i class="bi bi-chevron-left"></i>

                        </a>

                    </li>


                    <?php

                    $paginaActual = (int)($pagina ?? 1);

                    $paginasTotales = (int)($totalPaginas ?? 1);

                    $inicioPaginas = max(
                        1,
                        $paginaActual - 2
                    );

                    $finPaginas = min(
                        $paginasTotales,
                        $paginaActual + 2
                    );

                    ?>


                    <?php if ($inicioPaginas > 1): ?>

                        <li class="page-item">

                            <a
                                class="page-link"
                                href="<?= e(
                                    url(
                                        'index.php?controller=Paciente&action=index' .
                                        '&pagina=1' .
                                        '&por_pagina=' . (int)($porPagina ?? 20) .
                                        '&buscar=' . urlencode($buscar ?? '')
                                    )
                                ) ?>"
                            >

                                1

                            </a>

                        </li>


                        <?php if ($inicioPaginas > 2): ?>

                            <li class="page-item disabled">

                                <span class="page-link">

                                    ...

                                </span>

                            </li>

                        <?php endif; ?>

                    <?php endif; ?>


                    <?php for ($i = $inicioPaginas; $i <= $finPaginas; $i++): ?>

                        <li
                            class="page-item <?= ($i === $paginaActual) ? 'active' : '' ?>"
                        >

                            <a
                                class="page-link"
                                href="<?= e(
                                    url(
                                        'index.php?controller=Paciente&action=index' .
                                        '&pagina=' . $i .
                                        '&por_pagina=' . (int)($porPagina ?? 20) .
                                        '&buscar=' . urlencode($buscar ?? '')
                                    )
                                ) ?>"
                            >

                                <?= $i ?>

                            </a>

                        </li>

                    <?php endfor; ?>


                    <?php if ($finPaginas < $paginasTotales): ?>

                        <?php if ($finPaginas < $paginasTotales - 1): ?>

                            <li class="page-item disabled">

                                <span class="page-link">

                                    ...

                                </span>

                            </li>

                        <?php endif; ?>


                        <li class="page-item">

                            <a
                                class="page-link"
                                href="<?= e(
                                    url(
                                        'index.php?controller=Paciente&action=index' .
                                        '&pagina=' . $paginasTotales .
                                        '&por_pagina=' . (int)($porPagina ?? 20) .
                                        '&buscar=' . urlencode($buscar ?? '')
                                    )
                                ) ?>"
                            >

                                <?= $paginasTotales ?>

                            </a>

                        </li>

                    <?php endif; ?>


                    <!-- SIGUIENTE -->

                    <li
                        class="page-item <?= ($paginaActual >= $paginasTotales) ? 'disabled' : '' ?>"
                    >

                        <?php

                        $paginaSiguiente = min(
                            $paginasTotales,
                            $paginaActual + 1
                        );

                        ?>

                        <a
                            class="page-link"
                            href="<?= e(
                                url(
                                    'index.php?controller=Paciente&action=index' .
                                    '&pagina=' . $paginaSiguiente .
                                    '&por_pagina=' . (int)($porPagina ?? 20) .
                                    '&buscar=' . urlencode($buscar ?? '')
                                )
                            ) ?>"
                            title="Página siguiente"
                        >

                            <i class="bi bi-chevron-right"></i>

                        </a>

                    </li>


                    <!-- ÚLTIMA -->

                    <li
                        class="page-item <?= ($paginaActual >= $paginasTotales) ? 'disabled' : '' ?>"
                    >

                        <a
                            class="page-link"
                            href="<?= e(
                                url(
                                    'index.php?controller=Paciente&action=index' .
                                    '&pagina=' . $paginasTotales .
                                    '&por_pagina=' . (int)($porPagina ?? 20) .
                                    '&buscar=' . urlencode($buscar ?? '')
                                )
                            ) ?>"
                            title="Última página"
                        >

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

<!-- ==================================================================
     ÚNICO MODAL DE PACIENTES
     VER / EDITAR / NUEVO
=================================================================== -->

<div
    class="modal fade paciente-modal"
    id="modalPaciente"
    tabindex="-1"
    aria-hidden="true"
>


<div
    class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable"
>

    <div class="modal-content">


        <!-- =====================================================
             CABECERA
        ====================================================== -->

        <div class="modal-header">

            <div class="d-flex align-items-center gap-3">

                <div
                    class="paciente-avatar"
                    id="modalPacienteIcono"
                >

                    <i class="bi bi-person-vcard"></i>

                </div>

                <div class="paciente-nombre-modal">

                    <h5
                        class="modal-title fw-bold mb-1"
                        id="modalPacienteTitulo"
                    >

                        Paciente

                    </h5>

                    <div
                        class="small opacity-75"
                        id="modalPacienteSubtitulo"
                    >

                        Información del paciente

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


        <!-- =====================================================
             CUERPO DINÁMICO
        ====================================================== -->

        <div
            class="modal-body"
            id="modalPacienteBody"
        >

        </div>


        <!-- =====================================================
             PIE DINÁMICO
        ====================================================== -->

        <div
            class="modal-footer"
            id="modalPacienteFooter"
        >

        </div>


    </div>

</div>


</div>

<script>

/*
|--------------------------------------------------------------------------
| DATOS DE PACIENTES
|--------------------------------------------------------------------------
|
| Se envían solamente los pacientes de la página actual.
|
*/

const pacientesData =
    <?= json_encode(
        array_values($pacientes ?? []),
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES
    ) ?>;


/*
|--------------------------------------------------------------------------
| CATÁLOGOS
|--------------------------------------------------------------------------
*/

const paisesData =
    <?= json_encode(
        $paises ?? [],
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES
    ) ?>;


const epsData =
    <?= json_encode(
        $eps ?? [],
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES
    ) ?>;


/*
|--------------------------------------------------------------------------
| DEPARTAMENTOS ACTUALES
|--------------------------------------------------------------------------
|
| El controlador entrega:
|
| paciente_id => departamento_id
|
*/

const departamentosPacienteData =
    <?= json_encode(
        $departamentosPaciente ?? [],
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES
    ) ?>;


/*
|--------------------------------------------------------------------------
| URLS
|--------------------------------------------------------------------------
*/

const urlGuardarPaciente =
    <?= json_encode(
        url(
            'index.php?controller=Paciente&action=guardar'
        )
    ) ?>;


const urlActualizarPaciente =
    <?= json_encode(
        url(
            'index.php?controller=Paciente&action=actualizar'
        )
    ) ?>;


const urlDepartamentos =
    <?= json_encode(
        url(
            'index.php?controller=Paciente&action=departamentos'
        )
    ) ?>;


const urlMunicipios =
    <?= json_encode(
        url(
            'index.php?controller=Paciente&action=municipios'
        )
    ) ?>;


/*
|--------------------------------------------------------------------------
| MODAL
|--------------------------------------------------------------------------
*/

let modalPaciente = null;


document.addEventListener(
    'DOMContentLoaded',
    function () {

        const elementoModal =
            document.getElementById(
                'modalPaciente'
            );


        if (elementoModal && typeof bootstrap !== 'undefined') {

            modalPaciente =
                bootstrap.Modal.getOrCreateInstance(
                    elementoModal
                );

        }

    }
);


/*
|--------------------------------------------------------------------------
| BUSCAR PACIENTE
|--------------------------------------------------------------------------
*/

function obtenerPaciente(id) {

    return pacientesData.find(
        function (paciente) {

            return String(
                paciente.id_paciente
            ) === String(id);

        }
    );

}


/*
|--------------------------------------------------------------------------
| ESCAPAR HTML
|--------------------------------------------------------------------------
*/

function escaparHtml(valor) {

    if (
        valor === null ||
        valor === undefined
    ) {

        return '';

    }


    const div =
        document.createElement('div');

    div.textContent = String(valor);

    return div.innerHTML;

}


/*
|--------------------------------------------------------------------------
| TEXTO SEXO
|--------------------------------------------------------------------------
*/

function obtenerTextoSexo(sexo) {

    switch (sexo) {

        case 'H':
            return 'Hombre';

        case 'M':
            return 'Mujer';

        case 'I':
            return 'Intersexual';

        default:
            return sexo
                ? sexo
                : 'No registrado';

    }

}


/*
|--------------------------------------------------------------------------
| TEXTO ZONA
|--------------------------------------------------------------------------
*/

function obtenerTextoZona(zona) {

    switch (zona) {

        case '01':
            return 'Urbana';

        case '02':
            return 'Rural';

        default:
            return 'No registrada';

    }

}


/*
|--------------------------------------------------------------------------
| TEXTO TIPO IDENTIFICACIÓN
|--------------------------------------------------------------------------
*/

function obtenerTextoTipoIdentificacion(tipo) {

    const tipos = {

        'CC': 'Cédula de Ciudadanía',

        'CE': 'Cédula de Extranjería',

        'CD': 'Carné Diplomático',

        'PA': 'Pasaporte',

        'SC': 'Salvoconducto',

        'PE': 'Permiso Especial',

        'RC': 'Registro Civil',

        'TI': 'Tarjeta de Identidad',

        'CN': 'Certificado de Nacido Vivo',

        'AS': 'Adulto sin identificación',

        'MS': 'Menor sin identificación'

    };


    return tipos[tipo] || tipo || 'No registrado';

}


/*
|--------------------------------------------------------------------------
| TEXTO TIPO PACIENTE
|--------------------------------------------------------------------------
*/

function obtenerTextoTipoPaciente(tipo) {

    const tipos = {

        '01': 'Contributivo cotizante',

        '02': 'Contributivo beneficiario',

        '03': 'Contributivo adicional',

        '04': 'Subsidiado',

        '05': 'No afiliado',

        '06': 'Especial o Excepción cotizante',

        '07': 'Especial o Excepción beneficiario',

        '08': 'Personas privadas de la libertad (Fondo Nacional de Salud)',

        '09': 'Tomador / Amparado ARL',

        '10': 'Tomador / Amparado SOAT',

        '11': 'Tomador / Amparado Planes Voluntarios de Salud',

        '12': 'Particular',

        '13': 'Especial o Excepción no cotizante (Ley 352/97 - servicio militar)'

    };


    return tipos[String(tipo)] || 'No registrado';

}


/*
|--------------------------------------------------------------------------
| NOMBRE PAÍS
|--------------------------------------------------------------------------
*/

function obtenerNombrePais(paisId, paciente) {

    if (
        paciente &&
        paciente.pais_nombre
    ) {

        return paciente.pais_nombre;

    }


    const pais =
        paisesData.find(
            function (item) {

                return String(
                    item.id_pais
                ) === String(paisId);

            }
        );


    return pais
        ? pais.nombre
        : 'No registrado';

}


/*
|--------------------------------------------------------------------------
| ABRIR MODAL
|--------------------------------------------------------------------------
*/

function mostrarModal() {

    if (!modalPaciente) {

        const elementoModal =
            document.getElementById(
                'modalPaciente'
            );


        if (
            elementoModal &&
            typeof bootstrap !== 'undefined'
        ) {

            modalPaciente =
                bootstrap.Modal.getOrCreateInstance(
                    elementoModal
                );

        }

    }


    if (modalPaciente) {

        modalPaciente.show();

    }

}


/*
|--------------------------------------------------------------------------
| CONFIGURAR CABECERA
|--------------------------------------------------------------------------
*/

function configurarCabecera(
    icono,
    titulo,
    subtitulo
) {

    document.getElementById(
        'modalPacienteIcono'
    ).innerHTML =
        '<i class="bi ' +
        escaparHtml(icono) +
        '"></i>';


    document.getElementById(
        'modalPacienteTitulo'
    ).textContent =
        titulo;


    document.getElementById(
        'modalPacienteSubtitulo'
    ).textContent =
        subtitulo;

}


/*
|--------------------------------------------------------------------------
| VER PACIENTE
|--------------------------------------------------------------------------
*/

function abrirVerPaciente(id) {

    const paciente =
        obtenerPaciente(id);


    if (!paciente) {

        alert(
            'No fue posible encontrar la información del paciente.'
        );

        return;

    }


    configurarCabecera(

        'bi-person-vcard',

        paciente.nombres || 'Paciente',

        (
            paciente.tipo_identificacion || ''
        ) +
        ' - ' +
        (
            paciente.identificacion || ''
        )

    );


    const estadoActivo =
        paciente.estado === 'Activo';


    const incapacidad =
        paciente.incapacidad === 'SI'
            ? 'Sí'
            : 'No';


    const paisNombre =
        obtenerNombrePais(
            paciente.paisId,
            paciente
        );


    const fechaNacimiento =
        paciente.fecha_nacimiento
            ? formatearFecha(
                paciente.fecha_nacimiento
            )
            : 'No registrada';


    document.getElementById(
        'modalPacienteBody'
    ).innerHTML = `

        <div class="row g-4">


            <!-- =================================================
                 COLUMNA 1
            ================================================== -->

            <div class="col-lg-4">

                <div class="paciente-seccion">

                    <div class="paciente-seccion-titulo">

                        <i class="bi bi-person"></i>

                        Información personal

                    </div>


                    <div class="paciente-dato">

                        <span class="paciente-dato-label">

                            Tipo de identificación

                        </span>

                        <div class="paciente-dato-valor">

                            ${escaparHtml(
                                obtenerTextoTipoIdentificacion(
                                    paciente.tipo_identificacion
                                )
                            )}

                        </div>

                    </div>


                    <div class="paciente-dato">

                        <span class="paciente-dato-label">

                            Identificación

                        </span>

                        <div class="paciente-dato-valor">

                            ${escaparHtml(
                                paciente.identificacion || 'No registrada'
                            )}

                        </div>

                    </div>


                    <div class="paciente-dato">

                        <span class="paciente-dato-label">

                            Nombres completos

                        </span>

                        <div class="paciente-dato-valor">

                            ${escaparHtml(
                                paciente.nombres || 'No registrados'
                            )}

                        </div>

                    </div>


                    <div class="paciente-dato">

                        <span class="paciente-dato-label">

                            Fecha de nacimiento

                        </span>

                        <div class="paciente-dato-valor">

                            ${escaparHtml(
                                fechaNacimiento
                            )}

                        </div>

                    </div>


                    <div class="paciente-dato">

                        <span class="paciente-dato-label">

                            Sexo

                        </span>

                        <div class="paciente-dato-valor">

                            ${escaparHtml(
                                obtenerTextoSexo(
                                    paciente.sexo
                                )
                            )}

                        </div>

                    </div>

                </div>

            </div>


            <!-- =================================================
                 COLUMNA 2
            ================================================== -->

            <div class="col-lg-4">

                <div class="paciente-seccion">

                    <div class="paciente-seccion-titulo">

                        <i class="bi bi-telephone"></i>

                        Contacto y ubicación

                    </div>


                    <div class="paciente-dato">

                        <span class="paciente-dato-label">

                            Correo electrónico

                        </span>

                        <div class="paciente-dato-valor">

                            ${escaparHtml(
                                paciente.email || 'No registrado'
                            )}

                        </div>

                    </div>


                    <div class="paciente-dato">

                        <span class="paciente-dato-label">

                            Teléfono

                        </span>

                        <div class="paciente-dato-valor">

                            ${escaparHtml(
                                paciente.telefono || 'No registrado'
                            )}

                        </div>

                    </div>


                    <div class="paciente-dato">

                        <span class="paciente-dato-label">

                            Dirección

                        </span>

                        <div class="paciente-dato-valor">

                            ${escaparHtml(
                                paciente.direccion || 'No registrada'
                            )}

                        </div>

                    </div>


                    <div class="paciente-dato">

                        <span class="paciente-dato-label">

                            País

                        </span>

                        <div class="paciente-dato-valor">

                            ${escaparHtml(
                                paisNombre
                            )}

                        </div>

                    </div>


                    <div class="paciente-dato">

                        <span class="paciente-dato-label">

                            Municipio

                        </span>

                        <div class="paciente-dato-valor">

                            ${escaparHtml(
                                paciente.municipio_nombre ||
                                'No registrado'
                            )}

                        </div>

                    </div>

                </div>

            </div>


            <!-- =================================================
                 COLUMNA 3
            ================================================== -->

            <div class="col-lg-4">

                <div class="paciente-seccion">

                    <div class="paciente-seccion-titulo">

                        <i class="bi bi-clipboard2-pulse"></i>

                        Información administrativa

                    </div>


                    <div class="paciente-dato">

                        <span class="paciente-dato-label">

                            EPS

                        </span>

                        <div class="paciente-dato-valor">

                            ${escaparHtml(
                                paciente.eps_nombre ||
                                'No registrada'
                            )}

                        </div>

                    </div>


                    <div class="paciente-dato">

                        <span class="paciente-dato-label">

                            Tipo de paciente

                        </span>

                        <div class="paciente-dato-valor">

                            ${escaparHtml(
                                paciente.tipo_paciente
                                    ? paciente.tipo_paciente +
                                      ' - ' +
                                      obtenerTextoTipoPaciente(
                                          paciente.tipo_paciente
                                      )
                                    : 'No registrado'
                            )}

                        </div>

                    </div>


                    <div class="paciente-dato">

                        <span class="paciente-dato-label">

                            Incapacidad

                        </span>

                        <div class="paciente-dato-valor">

                            ${incapacidad}

                        </div>

                    </div>


                    <div class="paciente-dato">

                        <span class="paciente-dato-label">

                            Zona

                        </span>

                        <div class="paciente-dato-valor">

                            ${escaparHtml(
                                obtenerTextoZona(
                                    paciente.zona
                                )
                            )}

                        </div>

                    </div>


                    <div class="paciente-dato">

                        <span class="paciente-dato-label">

                            Estado

                        </span>

                        <div class="paciente-dato-valor">

                            ${
                                estadoActivo

                                    ? `
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Activo
                                        </span>
                                      `

                                    : `
                                        <span class="badge bg-secondary">
                                            <i class="bi bi-x-circle me-1"></i>
                                            Inactivo
                                        </span>
                                      `
                            }

                        </div>

                    </div>

                </div>

            </div>


        </div>

    `;


    document.getElementById(
        'modalPacienteFooter'
    ).innerHTML = `

        <button
            type="button"
            class="btn btn-light border"
            data-bs-dismiss="modal"
        >

            <i class="bi bi-x-lg me-1"></i>

            Cerrar

        </button>


        <button
            type="button"
            class="btn btn-primary"
            onclick="abrirEditarPaciente(${Number(paciente.id_paciente)})"
        >

            <i class="bi bi-pencil-square me-1"></i>

            Editar paciente

        </button>

    `;


    mostrarModal();

}


/*
|--------------------------------------------------------------------------
| NUEVO PACIENTE
|--------------------------------------------------------------------------
*/

function abrirNuevoPaciente() {

    configurarCabecera(

        'bi-person-plus-fill',

        'Nuevo paciente',

        'Registrar un nuevo paciente'

    );


    construirFormularioPaciente(
        null
    );


    mostrarModal();

}


/*
|--------------------------------------------------------------------------
| EDITAR PACIENTE
|--------------------------------------------------------------------------
*/

function abrirEditarPaciente(id) {

    const paciente =
        obtenerPaciente(id);


    if (!paciente) {

        alert(
            'No fue posible encontrar la información del paciente.'
        );

        return;

    }


    configurarCabecera(

        'bi-pencil-square',

        'Editar paciente',

        (
            paciente.nombres || 'Paciente'
        ) +
        ' · ' +
        (
            paciente.identificacion || ''
        )

    );


    construirFormularioPaciente(
        paciente
    );


    mostrarModal();

}


/*
|--------------------------------------------------------------------------
| CONSTRUIR FORMULARIO
|--------------------------------------------------------------------------
*/

function construirFormularioPaciente(
    paciente
) {

    const esEdicion =
        paciente !== null;


    const accion =
        esEdicion
            ? urlActualizarPaciente
            : urlGuardarPaciente;


    const idPaciente =
        esEdicion
            ? paciente.id_paciente
            : '';


    const fecha =
        esEdicion
            ? (
                paciente.fecha_nacimiento || ''
              )
            : '';


    let opcionesPaises = `

        <option value="">

            Seleccione un país...

        </option>

    `;


    paisesData.forEach(
        function (pais) {

            const seleccionado =
                esEdicion &&
                String(
                    paciente.paisId
                ) ===
                String(
                    pais.id_pais
                )
                    ? 'selected'
                    : '';


            opcionesPaises += `

                <option
                    value="${escaparHtml(pais.id_pais)}"
                    ${seleccionado}
                >

                    ${escaparHtml(pais.nombre)}

                </option>

            `;

        }
    );


    let opcionesEps = `

        <option value="">

            Seleccione una EPS...

        </option>

    `;


    epsData.forEach(
        function (eps) {

            const seleccionado =
                esEdicion &&
                String(
                    paciente.epsId
                ) ===
                String(
                    eps.id_eps
                )
                    ? 'selected'
                    : '';


            opcionesEps += `

                <option
                    value="${escaparHtml(eps.id_eps)}"
                    ${seleccionado}
                >

                    ${escaparHtml(eps.nombre)}

                </option>

            `;

        }
    );


    let opcionesTipoIdentificacion = '';


    const tiposIdentificacion = {

        'CC': 'Cédula de Ciudadanía',

        'CE': 'Cédula de Extranjería',

        'CD': 'Carné Diplomático',

        'PA': 'Pasaporte',

        'SC': 'Salvoconducto',

        'PE': 'Permiso Especial',

        'RC': 'Registro Civil',

        'TI': 'Tarjeta de Identidad',

        'CN': 'Certificado de Nacido Vivo',

        'AS': 'Adulto sin identificación',

        'MS': 'Menor sin identificación'

    };


    Object.keys(
        tiposIdentificacion
    ).forEach(
        function (codigo) {

            const seleccionado =
                esEdicion &&
                paciente.tipo_identificacion === codigo
                    ? 'selected'
                    : '';


            opcionesTipoIdentificacion += `

                <option
                    value="${codigo}"
                    ${seleccionado}
                >

                    ${escaparHtml(
                        tiposIdentificacion[codigo]
                    )}

                </option>

            `;

        }
    );


    const sexo =
        esEdicion
            ? paciente.sexo || ''
            : '';


    const incapacidad =
        esEdicion
            ? paciente.incapacidad || 'NO'
            : 'NO';


    const zona =
        esEdicion
            ? paciente.zona || ''
            : '';


    const estado =
        esEdicion
            ? paciente.estado || 'Activo'
            : 'Activo';


    const tipoPaciente =
        esEdicion
            ? paciente.tipo_paciente || '01'
            : '01';


    /*
    |--------------------------------------------------------------------------
    | TIPOS DE PACIENTE RIPS
    |--------------------------------------------------------------------------
    */

    const tiposPaciente = {

        '01': 'Contributivo cotizante',

        '02': 'Contributivo beneficiario',

        '03': 'Contributivo adicional',

        '04': 'Subsidiado',

        '05': 'No afiliado',

        '06': 'Especial o Excepción cotizante',

        '07': 'Especial o Excepción beneficiario',

        '08': 'Personas privadas de la libertad (Fondo Nacional de Salud)',

        '09': 'Tomador / Amparado ARL',

        '10': 'Tomador / Amparado SOAT',

        '11': 'Tomador / Amparado Planes Voluntarios de Salud',

        '12': 'Particular',

        '13': 'Especial o Excepción no cotizante (Ley 352/97 - servicio militar)'

    };


    let opcionesTipoPaciente = '';


    Object.keys(
        tiposPaciente
    ).forEach(
        function (codigo) {

            const seleccionado =
                String(tipoPaciente) === codigo
                    ? 'selected'
                    : '';


            opcionesTipoPaciente += `

                <option
                    value="${codigo}"
                    ${seleccionado}
                >

                    ${codigo} - ${escaparHtml(
                        tiposPaciente[codigo]
                    )}

                </option>

            `;

        }
    );


    document.getElementById(
        'modalPacienteBody'
    ).innerHTML = `

        <form
            id="formPacienteModal"
            action="${escaparHtml(accion)}"
            method="POST"
        >

            ${
                esEdicion

                    ? `
                        <input
                            type="hidden"
                            name="id_paciente"
                            value="${escaparHtml(idPaciente)}"
                        >
                      `

                    : ''
            }


            <div class="row g-4">


                <!-- =================================================
                     COLUMNA 1
                ================================================== -->

                <div class="col-lg-4">

                    <div class="form-seccion">

                        <div class="form-seccion-titulo">

                            <i class="bi bi-person-vcard"></i>

                            Datos personales

                        </div>


                        <!-- TIPO IDENTIFICACIÓN -->

                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Tipo de identificación

                            </label>

                            <select
                                name="tipo_identificacion"
                                class="form-select"
                                required
                            >

                                ${opcionesTipoIdentificacion}

                            </select>

                        </div>


                        <!-- IDENTIFICACIÓN -->

                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Identificación

                            </label>

                            <input
                                type="text"
                                name="identificacion"
                                class="form-control"
                                maxlength="30"
                                value="${
                                    esEdicion
                                        ? escaparHtml(
                                            paciente.identificacion || ''
                                          )
                                        : ''
                                }"
                                required
                            >

                        </div>


                        <!-- NOMBRES -->

                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Nombres completos

                            </label>

                            <input
                                type="text"
                                name="nombres"
                                class="form-control"
                                maxlength="50"
                                value="${
                                    esEdicion
                                        ? escaparHtml(
                                            paciente.nombres || ''
                                          )
                                        : ''
                                }"
                                required
                            >

                        </div>


                        <!-- FECHA -->

                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Fecha de nacimiento

                            </label>

                            <input
                                type="date"
                                name="fecha_nacimiento"
                                class="form-control"
                                value="${escaparHtml(fecha)}"
                            >

                        </div>


                        <!-- SEXO -->

                        <div class="mb-0">

                            <label class="form-label fw-semibold">

                                Sexo

                            </label>

                            <select
                                name="sexo"
                                class="form-select"
                                required
                            >

                                <option value="">

                                    Seleccione...

                                </option>

                                <option
                                    value="H"
                                    ${
                                        sexo === 'H'
                                            ? 'selected'
                                            : ''
                                    }
                                >

                                    Hombre

                                </option>

                                <option
                                    value="M"
                                    ${
                                        sexo === 'M'
                                            ? 'selected'
                                            : ''
                                    }
                                >

                                    Mujer

                                </option>

                                <option
                                    value="I"
                                    ${
                                        sexo === 'I'
                                            ? 'selected'
                                            : ''
                                    }
                                >

                                    Intersexual

                                </option>

                            </select>

                        </div>

                    </div>

                </div>


                <!-- =================================================
                     COLUMNA 2
                ================================================== -->

                <div class="col-lg-4">

                    <div class="form-seccion">

                        <div class="form-seccion-titulo">

                            <i class="bi bi-telephone"></i>

                            Contacto y ubicación

                        </div>


                        <!-- EMAIL -->

                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Correo electrónico

                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                maxlength="191"
                                value="${
                                    esEdicion
                                        ? escaparHtml(
                                            paciente.email || ''
                                          )
                                        : ''
                                }"
                            >

                        </div>


                        <!-- TELÉFONO -->

                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Teléfono

                            </label>

                            <input
                                type="text"
                                name="telefono"
                                class="form-control"
                                maxlength="191"
                                value="${
                                    esEdicion
                                        ? escaparHtml(
                                            paciente.telefono || ''
                                          )
                                        : ''
                                }"
                            >

                        </div>


                        <!-- DIRECCIÓN -->

                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Dirección

                            </label>

                            <input
                                type="text"
                                name="direccion"
                                class="form-control"
                                maxlength="50"
                                value="${
                                    esEdicion
                                        ? escaparHtml(
                                            paciente.direccion || ''
                                          )
                                        : ''
                                }"
                            >

                        </div>


                        <!-- PAÍS -->

                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                País

                            </label>

                            <select
                                name="paisId"
                                id="paisPacienteModal"
                                class="form-select"
                                required
                            >

                                ${opcionesPaises}

                            </select>

                        </div>


                        <!-- DEPARTAMENTO -->

                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Departamento

                            </label>

                            <select
                                id="departamentoPacienteModal"
                                class="form-select"
                                required
                                disabled
                            >

                                <option value="">

                                    Seleccione un país primero...

                                </option>

                            </select>

                        </div>


                        <!-- MUNICIPIO -->

                        <div class="mb-0">

                            <label class="form-label fw-semibold">

                                Ciudad / Municipio

                            </label>

                            <select
                                name="municipioId"
                                id="municipioPacienteModal"
                                class="form-select"
                                required
                                disabled
                            >

                                <option value="">

                                    Seleccione primero un departamento...

                                </option>

                            </select>

                        </div>

                    </div>

                </div>


                <!-- =================================================
                     COLUMNA 3
                ================================================== -->

                <div class="col-lg-4">

                    <div class="form-seccion">

                        <div class="form-seccion-titulo">

                            <i class="bi bi-clipboard2-pulse"></i>

                            Información administrativa

                        </div>


                        <!-- TIPO PACIENTE -->

                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Tipo de paciente

                            </label>

                            <select
                                name="tipo_paciente"
                                class="form-select"
                                required
                            >

                                ${opcionesTipoPaciente}

                            </select>

                        </div>


                        <!-- INCAPACIDAD -->

                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Incapacidad

                            </label>

                            <select
                                name="incapacidad"
                                class="form-select"
                            >

                                <option
                                    value="NO"
                                    ${
                                        incapacidad === 'NO'
                                            ? 'selected'
                                            : ''
                                    }
                                >

                                    No

                                </option>

                                <option
                                    value="SI"
                                    ${
                                        incapacidad === 'SI'
                                            ? 'selected'
                                            : ''
                                    }
                                >

                                    Sí

                                </option>

                            </select>

                        </div>


                        <!-- ZONA -->

                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Zona

                            </label>

                            <select
                                name="zona"
                                class="form-select"
                            >

                                <option value="">

                                    Seleccione...

                                </option>

                                <option
                                    value="01"
                                    ${
                                        zona === '01'
                                            ? 'selected'
                                            : ''
                                    }
                                >

                                    Urbana

                                </option>

                                <option
                                    value="02"
                                    ${
                                        zona === '02'
                                            ? 'selected'
                                            : ''
                                    }
                                >

                                    Rural

                                </option>

                            </select>

                        </div>


                        <!-- ESTADO -->

                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Estado

                            </label>

                            <select
                                name="estado"
                                class="form-select"
                            >

                                <option
                                    value="Activo"
                                    ${
                                        estado === 'Activo'
                                            ? 'selected'
                                            : ''
                                    }
                                >

                                    Activo

                                </option>

                                <option
                                    value="Inactivo"
                                    ${
                                        estado === 'Inactivo'
                                            ? 'selected'
                                            : ''
                                    }
                                >

                                    Inactivo

                                </option>

                            </select>

                        </div>


                        <!-- EPS -->

                        <div class="mb-0">

                            <label class="form-label fw-semibold">

                                EPS

                            </label>

                            <select
                                name="epsId"
                                class="form-select"
                            >

                                ${opcionesEps}

                            </select>

                        </div>

                    </div>

                </div>


            </div>

        </form>

    `;


    /*
    |--------------------------------------------------------------------------
    | PIE DEL MODAL
    |--------------------------------------------------------------------------
    */

    document.getElementById(
        'modalPacienteFooter'
    ).innerHTML = `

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
            form="formPacienteModal"
            class="btn btn-primary"
            id="btnGuardarPacienteModal"
        >

            <i class="bi bi-save me-1"></i>

            ${
                esEdicion
                    ? 'Actualizar paciente'
                    : 'Guardar paciente'
            }

        </button>

    `;


    /*
    |--------------------------------------------------------------------------
    | PREPARAR UBICACIÓN
    |--------------------------------------------------------------------------
    */

    const paisSelect =
        document.getElementById(
            'paisPacienteModal'
        );


    const departamentoSelect =
        document.getElementById(
            'departamentoPacienteModal'
        );


    const municipioSelect =
        document.getElementById(
            'municipioPacienteModal'
        );


    /*
    |--------------------------------------------------------------------------
    | CAMBIO DE PAÍS
    |--------------------------------------------------------------------------
    */

    paisSelect.addEventListener(
        'change',
        function () {

            cargarDepartamentosModal(
                paisSelect.value,
                departamentoSelect,
                municipioSelect,
                '',
                ''
            );

        }
    );


    /*
    |--------------------------------------------------------------------------
    | CAMBIO DE DEPARTAMENTO
    |--------------------------------------------------------------------------
    */

    departamentoSelect.addEventListener(
        'change',
        function () {

            cargarMunicipiosModal(
                departamentoSelect.value,
                municipioSelect,
                ''
            );

        }
    );


    /*
    |--------------------------------------------------------------------------
    | CARGA INICIAL EDICIÓN
    |--------------------------------------------------------------------------
    */

    if (
        esEdicion &&
        paciente.paisId
    ) {

        const departamentoActual =
            departamentosPacienteData[
                paciente.id_paciente
            ] || '';


        cargarDepartamentosModal(

            paciente.paisId,

            departamentoSelect,

            municipioSelect,

            departamentoActual,

            paciente.municipioId || ''

        );

    }


    /*
    |--------------------------------------------------------------------------
    | FORMULARIO
    |--------------------------------------------------------------------------
    */

    const formulario =
        document.getElementById(
            'formPacienteModal'
        );


    if (formulario) {

        formulario.addEventListener(
            'submit',
            function () {

                const boton =
                    document.getElementById(
                        'btnGuardarPacienteModal'
                    );


                if (!boton) {

                    return;

                }


                boton.disabled = true;


                boton.innerHTML = `

                    <span
                        class="spinner-border spinner-border-sm me-1"
                    ></span>

                    ${
                        esEdicion
                            ? 'Actualizando...'
                            : 'Guardando...'
                    }

                `;

            }
        );

    }

}


/*
|--------------------------------------------------------------------------
| CARGAR DEPARTAMENTOS
|--------------------------------------------------------------------------
*/

function cargarDepartamentosModal(

    paisId,

    departamentoSelect,

    municipioSelect,

    departamentoSeleccionado = '',

    municipioSeleccionado = ''

) {

    departamentoSelect.disabled = true;

    municipioSelect.disabled = true;


    departamentoSelect.innerHTML = `

        <option value="">

            Cargando departamentos...

        </option>

    `;


    municipioSelect.innerHTML = `

        <option value="">

            Seleccione primero un departamento...

        </option>

    `;


    if (!paisId) {

        departamentoSelect.innerHTML = `

            <option value="">

                Seleccione un departamento...

            </option>

        `;


        municipioSelect.innerHTML = `

            <option value="">

                Seleccione un municipio...

            </option>

        `;


        return;

    }


    const url =

        urlDepartamentos +

        '&paisId=' +

        encodeURIComponent(
            paisId
        );


    fetch(

        url,

        {

            method: 'GET',

            headers: {

                'Accept':
                    'application/json'

            },

            cache: 'no-cache'

        }

    )

    .then(

        function (response) {

            if (!response.ok) {

                throw new Error(
                    'Error HTTP ' +
                    response.status
                );

            }


            return response.json();

        }

    )

    .then(

        function (data) {

            if (!Array.isArray(data)) {

                throw new Error(
                    'La respuesta de departamentos no es válida.'
                );

            }


            departamentoSelect.innerHTML = `

                <option value="">

                    Seleccione un departamento...

                </option>

            `;


            data.forEach(

                function (departamento) {

                    const option =
                        document.createElement(
                            'option'
                        );


                    option.value =
                        departamento.id_departamento;


                    option.textContent =
                        departamento.nombre;


                    if (

                        departamentoSeleccionado &&

                        String(
                            departamento.id_departamento
                        ) ===

                        String(
                            departamentoSeleccionado
                        )

                    ) {

                        option.selected = true;

                    }


                    departamentoSelect.appendChild(
                        option
                    );

                }

            );


            departamentoSelect.disabled =
                false;


            /*
            |--------------------------------------------------------------------------
            | CARGAR MUNICIPIOS DEL DEPARTAMENTO ACTUAL
            |--------------------------------------------------------------------------
            */

            if (departamentoSeleccionado) {

                cargarMunicipiosModal(

                    departamentoSeleccionado,

                    municipioSelect,

                    municipioSeleccionado

                );

            } else {

                municipioSelect.innerHTML = `

                    <option value="">

                        Seleccione un municipio...

                    </option>

                `;

                municipioSelect.disabled =
                    true;

            }

        }

    )

    .catch(

        function (error) {

            console.error(
                'Error cargando departamentos:',
                error
            );


            departamentoSelect.innerHTML = `

                <option value="">

                    Error al cargar departamentos

                </option>

            `;


            municipioSelect.innerHTML = `

                <option value="">

                    No se pudieron cargar los municipios

                </option>

            `;


            departamentoSelect.disabled =
                true;

            municipioSelect.disabled =
                true;

        }

    );

}


/*
|--------------------------------------------------------------------------
| CARGAR MUNICIPIOS
|--------------------------------------------------------------------------
*/

function cargarMunicipiosModal(

    departamentoId,

    municipioSelect,

    municipioSeleccionado = ''

) {

    municipioSelect.disabled = true;


    municipioSelect.innerHTML = `

        <option value="">

            Cargando ciudades...

        </option>

    `;


    if (!departamentoId) {

        municipioSelect.innerHTML = `

            <option value="">

                Seleccione un municipio...

            </option>

        `;


        return;

    }


    const url =

        urlMunicipios +

        '&departamentoId=' +

        encodeURIComponent(
            departamentoId
        );


    fetch(

        url,

        {

            method: 'GET',

            headers: {

                'Accept':
                    'application/json'

            },

            cache: 'no-cache'

        }

    )

    .then(

        function (response) {

            if (!response.ok) {

                throw new Error(
                    'Error HTTP ' +
                    response.status
                );

            }


            return response.json();

        }

    )

    .then(

        function (data) {

            if (!Array.isArray(data)) {

                throw new Error(
                    'La respuesta de municipios no es válida.'
                );

            }


            municipioSelect.innerHTML = `

                <option value="">

                    Seleccione un municipio...

                </option>

            `;


            data.forEach(

                function (municipio) {

                    const option =
                        document.createElement(
                            'option'
                        );


                    option.value =
                        municipio.id_municipio;


                    option.textContent =
                        municipio.nombre;


                    if (

                        municipioSeleccionado &&

                        String(
                            municipio.id_municipio
                        ) ===

                        String(
                            municipioSeleccionado
                        )

                    ) {

                        option.selected = true;

                    }


                    municipioSelect.appendChild(
                        option
                    );

                }

            );


            municipioSelect.disabled =
                false;

        }

    )

    .catch(

        function (error) {

            console.error(
                'Error cargando municipios:',
                error
            );


            municipioSelect.innerHTML = `

                <option value="">

                    Error al cargar municipios

                </option>

            `;


            municipioSelect.disabled =
                true;

        }

    );

}


/*
|--------------------------------------------------------------------------
| FORMATEAR FECHA
|--------------------------------------------------------------------------
*/

function formatearFecha(
    fecha
) {

    if (!fecha) {

        return 'No registrada';

    }


    const partes =
        String(fecha).split('-');


    if (partes.length !== 3) {

        return fecha;

    }


    return (

        partes[2] +
        '/' +
        partes[1] +
        '/' +
        partes[0]

    );

}

</script>

<?php

require_once __DIR__ . '/../layout/footer.php';

?>
