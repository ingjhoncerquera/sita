<?php

$titulo = $titulo ?? 'Nueva vigencia masiva';
$vigencia = (int)($vigencia ?? date('Y'));
$fechaInicio = $fechaInicio ?? ($vigencia . '-01-01');
$fechaFin = $fechaFin ?? ($vigencia . '-12-31');
$empresas = $empresas ?? [];

require_once __DIR__ . '/../layout/header.php';

?>

<div class="container-fluid py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

        <div>
            <h1 class="h3 mb-1">
                <i class="bi bi-files me-2"></i>
                Nueva vigencia masiva
            </h1>

            <p class="text-muted mb-0">
                Cree contratos para varias empresas sin modificar la creación individual existente.
            </p>
        </div>

        <a
            href="<?= url('index.php?controller=Contrato&action=index&vigencia=' . $vigencia) ?>"
            class="btn btn-outline-secondary"
        >
            <i class="bi bi-arrow-left me-1"></i>
            Volver a contratos
        </a>

    </div>


    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <?= e($_SESSION['error']) ?>
            <?php unset($_SESSION['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>


    <?php if (!empty($_SESSION['mensaje'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            <?= e($_SESSION['mensaje']) ?>
            <?php unset($_SESSION['mensaje']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>


    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-primary text-white py-3">
            <strong>
                <i class="bi bi-calendar-plus me-2"></i>
                Configuración de la nueva vigencia
            </strong>
        </div>

        <div class="card-body">

            <form
                method="get"
                action="index.php"
                class="row g-3 align-items-end"
            >

                <input type="hidden" name="controller" value="Contrato">
                <input type="hidden" name="action" value="nuevaVigenciaMasiva">

                <div class="col-md-3">
                    <label class="form-label fw-semibold">
                        Vigencia / Año
                    </label>

                    <input
                        type="number"
                        name="vigencia"
                        id="vigencia"
                        class="form-control"
                        min="2000"
                        max="2100"
                        value="<?= $vigencia ?>"
                        required
                    >
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">
                        Fecha de inicio predeterminada
                    </label>

                    <input
                        type="date"
                        name="fecha_inicio"
                        id="fechaInicioGeneral"
                        class="form-control"
                        value="<?= e($fechaInicio) ?>"
                        required
                    >
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">
                        Fecha de finalización predeterminada
                    </label>

                    <input
                        type="date"
                        name="fecha_fin"
                        id="fechaFinGeneral"
                        class="form-control"
                        value="<?= e($fechaFin) ?>"
                        required
                    >
                </div>

                <div class="col-md-3">
                    <button
                        type="submit"
                        class="btn btn-primary w-100"
                    >
                        <i class="bi bi-arrow-repeat me-1"></i>
                        Cargar empresas
                    </button>
                </div>

            </form>

            <div class="alert alert-info mt-3 mb-0">
                <i class="bi bi-info-circle me-2"></i>
                Las fechas anteriores se usan como <strong>predeterminadas</strong>.
                Cada empresa puede tener fechas diferentes antes de guardar.
            </div>

        </div>

    </div>


    <?php if (empty($empresas)): ?>

        <div class="card shadow-sm border-0">
            <div class="card-body text-center py-5">
                <div class="display-5 mb-3">✅</div>
                <h4>No hay empresas pendientes para <?= $vigencia ?></h4>
                <p class="text-muted mb-0">
                    Todas las empresas activas ya tienen un contrato registrado para esta vigencia.
                </p>
            </div>
        </div>

    <?php else: ?>

        <form
            method="post"
            action="index.php?controller=Contrato&action=guardarVigenciaMasiva"
            id="formVigenciaMasiva"
        >

            <input type="hidden" name="vigencia" value="<?= $vigencia ?>">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-white py-3">

                    <div class="row g-3 align-items-center">

                        <div class="col-lg-5">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input
                                    type="search"
                                    id="buscarEmpresaMasiva"
                                    class="form-control"
                                    placeholder="Buscar empresa por nombre, NIT o código..."
                                    autocomplete="off"
                                >
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="d-flex flex-wrap gap-2 align-items-center">
                                <button
                                    type="button"
                                    class="btn btn-outline-primary btn-sm"
                                    id="seleccionarTodas"
                                >
                                    <i class="bi bi-check2-square me-1"></i>
                                    Seleccionar todas
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-outline-secondary btn-sm"
                                    id="quitarTodas"
                                >
                                    <i class="bi bi-square me-1"></i>
                                    Quitar todas
                                </button>
                            </div>
                        </div>

                        <div class="col-lg-3 text-lg-end">
                            <span class="badge bg-primary fs-6" id="contadorSeleccionadas">
                                0 seleccionadas
                            </span>
                        </div>

                    </div>

                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-hover align-middle mb-0">

                            <thead class="table-light">
                                <tr>
                                    <th style="width:55px;" class="text-center">✓</th>
                                    <th style="min-width:230px;">Empresa</th>
                                    <th style="min-width:210px;">Nombre del contrato</th>
                                    <th style="min-width:150px;">Fecha inicio</th>
                                    <th style="min-width:150px;">Fecha fin</th>
                                </tr>
                            </thead>

                            <tbody id="listaEmpresasMasiva">

                                <?php foreach ($empresas as $empresa): ?>

                                    <?php
                                    $idEmpresa = (int)$empresa['id_empresa'];
                                    $nombreEmpresa = (string)($empresa['nombre'] ?? '');
                                    $nitEmpresa = (string)($empresa['nit'] ?? '');
                                    $codigoEmpresa = (string)($empresa['codigo'] ?? '');
                                    $nombreContrato = (string)($empresa['nombre_contrato_sugerido'] ?? '');
                                    ?>

                                    <tr
                                        class="empresa-masiva-row"
                                        data-busqueda="<?= e(mb_strtolower($nombreEmpresa . ' ' . $nitEmpresa . ' ' . $codigoEmpresa, 'UTF-8')) ?>"
                                    >

                                        <td class="text-center">
                                            <input
                                                type="checkbox"
                                                class="form-check-input check-empresa"
                                                name="seleccionados[]"
                                                value="<?= $idEmpresa ?>"
                                            >
                                        </td>

                                        <td>
                                            <div class="fw-semibold">
                                                <?= e($nombreEmpresa) ?>
                                            </div>

                                            <small class="text-muted">
                                                <?php if ($codigoEmpresa !== ''): ?>
                                                    Código: <?= e($codigoEmpresa) ?>
                                                <?php endif; ?>

                                                <?php if ($codigoEmpresa !== '' && $nitEmpresa !== ''): ?>
                                                    &nbsp;|&nbsp;
                                                <?php endif; ?>

                                                <?php if ($nitEmpresa !== ''): ?>
                                                    NIT: <?= e($nitEmpresa) ?>
                                                <?php endif; ?>
                                            </small>
                                        </td>

                                        <td>
                                            <input
                                                type="text"
                                                class="form-control form-control-sm"
                                                name="nombre[<?= $idEmpresa ?>]"
                                                value="<?= e($nombreContrato) ?>"
                                                maxlength="50"
                                                required
                                            >
                                            <small class="text-muted">
                                                Puede modificar el nombre si lo desea.
                                            </small>
                                        </td>

                                        <td>
                                            <input
                                                type="date"
                                                class="form-control form-control-sm fecha-inicio-empresa"
                                                name="fecha_inicio[<?= $idEmpresa ?>]"
                                                value="<?= e($empresa['fecha_inicio'] ?? $fechaInicio) ?>"
                                                required
                                            >
                                        </td>

                                        <td>
                                            <input
                                                type="date"
                                                class="form-control form-control-sm fecha-fin-empresa"
                                                name="fecha_fin[<?= $idEmpresa ?>]"
                                                value="<?= e($empresa['fecha_fin'] ?? $fechaFin) ?>"
                                                required
                                            >
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

                <div class="card-footer bg-white py-3">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                        <div class="text-muted small">
                            <i class="bi bi-shield-check me-1"></i>
                            El sistema volverá a validar duplicados antes de guardar.
                        </div>

                        <button
                            type="submit"
                            class="btn btn-success"
                            id="btnCrearContratos"
                            disabled
                        >
                            <i class="bi bi-check2-circle me-1"></i>
                            Crear contratos seleccionados
                        </button>

                    </div>

                </div>

            </div>

        </form>

    <?php endif; ?>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const buscador = document.getElementById('buscarEmpresaMasiva');
    const filas = Array.from(document.querySelectorAll('.empresa-masiva-row'));
    const checks = Array.from(document.querySelectorAll('.check-empresa'));
    const contador = document.getElementById('contadorSeleccionadas');
    const botonCrear = document.getElementById('btnCrearContratos');
    const seleccionarTodas = document.getElementById('seleccionarTodas');
    const quitarTodas = document.getElementById('quitarTodas');
    const fechaGeneralInicio = document.getElementById('fechaInicioGeneral');
    const fechaGeneralFin = document.getElementById('fechaFinGeneral');
    const vigencia = document.getElementById('vigencia');

    function actualizarContador() {
        const cantidad = checks.filter(function (check) {
            return check.checked;
        }).length;

        if (contador) {
            contador.textContent = cantidad + (cantidad === 1 ? ' seleccionada' : ' seleccionadas');
        }

        if (botonCrear) {
            botonCrear.disabled = cantidad === 0;
        }
    }

    function aplicarFechasGenerales() {
        document.querySelectorAll('.fecha-inicio-empresa').forEach(function (input) {
            input.value = fechaGeneralInicio.value;
        });

        document.querySelectorAll('.fecha-fin-empresa').forEach(function (input) {
            input.value = fechaGeneralFin.value;
        });
    }

    if (seleccionarTodas) {
        seleccionarTodas.addEventListener('click', function () {
            filas.forEach(function (fila) {
                if (fila.style.display !== 'none') {
                    const check = fila.querySelector('.check-empresa');
                    if (check) check.checked = true;
                }
            });
            actualizarContador();
        });
    }

    if (quitarTodas) {
        quitarTodas.addEventListener('click', function () {
            checks.forEach(function (check) {
                check.checked = false;
            });
            actualizarContador();
        });
    }

    checks.forEach(function (check) {
        check.addEventListener('change', actualizarContador);
    });

    if (buscador) {
        buscador.addEventListener('input', function () {
            const texto = buscador.value.trim().toLowerCase();

            filas.forEach(function (fila) {
                const contenido = fila.getAttribute('data-busqueda') || '';
                fila.style.display = contenido.includes(texto) ? '' : 'none';
            });
        });
    }

    if (fechaGeneralInicio) {
        fechaGeneralInicio.addEventListener('change', aplicarFechasGenerales);
    }

    if (fechaGeneralFin) {
        fechaGeneralFin.addEventListener('change', aplicarFechasGenerales);
    }

    if (vigencia) {
        vigencia.addEventListener('change', function () {
            const anio = parseInt(vigencia.value, 10);

            if (!anio || anio < 2000 || anio > 2100) {
                return;
            }

            if (fechaGeneralInicio) {
                fechaGeneralInicio.value = anio + '-01-01';
            }

            if (fechaGeneralFin) {
                fechaGeneralFin.value = anio + '-12-31';
            }
        });
    }

    const formulario = document.getElementById('formVigenciaMasiva');

    if (formulario) {
        formulario.addEventListener('submit', function (evento) {
            const seleccionadas = checks.filter(function (check) {
                return check.checked;
            });

            if (seleccionadas.length === 0) {
                evento.preventDefault();
                alert('Debe seleccionar al menos una empresa.');
                return;
            }

            const anio = parseInt(vigencia.value, 10);
            let valido = true;

            seleccionadas.forEach(function (check) {
                const fila = check.closest('tr');
                const inicio = fila.querySelector('.fecha-inicio-empresa');
                const fin = fila.querySelector('.fecha-fin-empresa');
                const nombre = fila.querySelector('input[name^="nombre["]');

                if (!nombre.value.trim() || !inicio.value || !fin.value) {
                    valido = false;
                    return;
                }

                if (fin.value < inicio.value) {
                    valido = false;
                    return;
                }

                if (inicio.value.substring(0, 4) !== String(anio)) {
                    valido = false;
                }
            });

            if (!valido) {
                evento.preventDefault();
                alert('Revise los nombres y las fechas de las empresas seleccionadas. La fecha de inicio debe pertenecer a la vigencia ' + anio + '.');
                return;
            }

            if (!confirm('¿Desea crear los contratos seleccionados para la vigencia ' + anio + '?')) {
                evento.preventDefault();
            }
        });
    }

    actualizarContador();
});
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
