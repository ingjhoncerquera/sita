<?php
declare(strict_types=1);

$tituloPagina = 'Distribución de materiales';

require_once ROOT_PATH . '/views/layout/header.php';
require_once ROOT_PATH . '/views/layout/navbar.php';

$solicitudes = is_array($solicitudes ?? null) ? $solicitudes : [];

$success = $_SESSION['flash']['success'] ?? null;
$error = $_SESSION['flash']['error'] ?? null;

unset($_SESSION['flash']['success'], $_SESSION['flash']['error']);

$fmt = static fn($valor): string => number_format((float) $valor, 2, ',', '.');

/*
|--------------------------------------------------------------------------
| Agrupar productos
|--------------------------------------------------------------------------
*/
$productos = [];

foreach ($solicitudes as $solicitud) {
    foreach (($solicitud['detalles'] ?? []) as $detalle) {
        $idMaterial = (int) ($detalle['id_material'] ?? 0);
        $unidad = (string) ($detalle['unidad_medida'] ?? 'Unidad');
        $key = $idMaterial . '|' . $unidad;

        if (!isset($productos[$key])) {
            $productos[$key] = [
                'descripcion' => $detalle['descripcion'] ?? 'Material',
                'codigo' => $detalle['codigo_unspsc'] ?? '',
                'unidad' => $unidad,
                'solicitado' => 0.0,
                'recibido' => 0.0,
                'distribuido' => 0.0,
                'disponible' => 0.0,
                'lineas' => [],
                'terminos_busqueda' => []
            ];
        }

        $detalle['solicitud'] = $solicitud;

        $productos[$key]['solicitado'] += (float) ($detalle['cantidad_solicitada'] ?? 0);
        $productos[$key]['recibido'] += (float) ($detalle['recibido'] ?? 0);
        $productos[$key]['distribuido'] += (float) ($detalle['distribuido'] ?? 0);
        $productos[$key]['disponible'] += (float) ($detalle['disponible'] ?? 0);
        $productos[$key]['lineas'][] = $detalle;

        // Datos que también podrán buscarse.
        $productos[$key]['terminos_busqueda'][] =
            (string) ($solicitud['numero_solicitud'] ?? '');

        $productos[$key]['terminos_busqueda'][] =
            (string) ($solicitud['nombre_area'] ?? '');

        $productos[$key]['terminos_busqueda'][] =
            (string) ($solicitud['nombre_proceso'] ?? '');

        $productos[$key]['terminos_busqueda'][] =
            (string) ($solicitud['solicitante'] ?? '');

        foreach (($detalle['fichas'] ?? []) as $fichaBusqueda) {
            $productos[$key]['terminos_busqueda'][] =
                (string) ($fichaBusqueda['numero_ficha'] ?? '');

            $productos[$key]['terminos_busqueda'][] =
                (string) ($fichaBusqueda['id_ficha'] ?? '');
        }
    }
}

/*
|--------------------------------------------------------------------------
| Preparar búsqueda por producto
|--------------------------------------------------------------------------
*/
foreach ($productos as &$productoBusqueda) {
    $terminos = array_merge(
        [
            (string) $productoBusqueda['descripcion'],
            (string) $productoBusqueda['codigo'],
            (string) $productoBusqueda['unidad']
        ],
        $productoBusqueda['terminos_busqueda']
    );

    $productoBusqueda['texto_busqueda'] = mb_strtolower(
        implode(' ', $terminos),
        'UTF-8'
    );
}
unset($productoBusqueda);
?>

<style>
.vista-distribucion {
    font-size: 12px;
}

.vista-distribucion h2 {
    font-size: 1.4rem;
}

.vista-distribucion .descripcion-principal {
    font-size: 11.5px;
}

.vista-distribucion .card {
    margin-bottom: 12px !important;
}

.vista-distribucion .card-header,
.vista-distribucion .card-footer {
    padding: 9px 12px;
}

.vista-distribucion .card-body {
    padding: 12px;
}

.vista-distribucion .table {
    font-size: 11.5px;
}

.vista-distribucion .table th,
.vista-distribucion .table td {
    padding: 6px 7px;
    vertical-align: middle;
}

.vista-distribucion .table thead th {
    font-size: 11px;
    white-space: nowrap;
}

.vista-distribucion .small,
.vista-distribucion small {
    font-size: 10.5px;
}

.vista-distribucion .badge {
    font-size: 10.5px;
    font-weight: 600;
}

.vista-distribucion .form-control,
.vista-distribucion .form-select {
    font-size: 11.5px;
}

.vista-distribucion .form-control-sm {
    min-width: 85px;
    padding: 4px 6px;
}

.vista-distribucion .btn {
    font-size: 11.5px;
    padding: 6px 10px;
}

.vista-distribucion .instruccion {
    padding: 7px 9px;
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    height: 100%;
}

.vista-distribucion .fila-producto td {
    background-color: #e8f1ff !important;
}

.vista-distribucion .fila-producto strong {
    font-size: 12px;
}

.vista-distribucion .numero {
    white-space: nowrap;
    font-variant-numeric: tabular-nums;
}

.vista-distribucion .col-producto {
    min-width: 165px;
}

.vista-distribucion .col-solicitud {
    min-width: 145px;
}

.vista-distribucion .col-valor {
    min-width: 85px;
}

.vista-distribucion .col-cantidad {
    min-width: 115px;
}

.vista-distribucion .buscador {
    width: 100%;
    max-width: 420px;
}

.vista-distribucion .paginacion button {
    min-width: 32px;
}

.vista-distribucion .sin-valor {
    color: #adb5bd;
}

@media (max-width: 768px) {
    .vista-distribucion h2 {
        font-size: 1.2rem;
    }

    .vista-distribucion .buscador {
        max-width: 100%;
    }
}
</style>

<div class="container-fluid py-3 vista-distribucion">

    <!-- Encabezado -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-box-arrow-up-right me-2"></i>
                Distribución de materiales
            </h2>

            <p class="text-muted mb-0 descripcion-principal">
                Registre entregas parciales o múltiples a las fichas destino en una sola operación.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-primary"
               href="<?= e(url('/materiales/recepcion-distribucion/recepcion')) ?>">
                <i class="bi bi-box-arrow-in-down me-1"></i>
                Recepción
            </a>

            <a class="btn btn-outline-secondary"
               href="<?= e(url('/materiales/solicitudes')) ?>">
                <i class="bi bi-list-check me-1"></i>
                Solicitudes
            </a>
        </div>
    </div>

    <!-- Mensajes -->
    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show py-2 mb-2" role="alert">
            <i class="bi bi-check-circle me-1"></i>
            <?= e((string) $success) ?>

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show py-2 mb-2" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i>
            <?= e((string) $error) ?>

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>

    <!-- Instrucciones -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="row g-2">
                <div class="col-12 col-md-4">
                    <div class="instruccion">
                        <strong>
                            <i class="bi bi-1-circle text-primary me-1"></i>
                            Ingrese las cantidades
                        </strong>
                        <div class="text-muted small">
                            Digite lo que entregará a cada ficha.
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="instruccion">
                        <strong>
                            <i class="bi bi-2-circle text-primary me-1"></i>
                            Entregas parciales
                        </strong>
                        <div class="text-muted small">
                            Puede completar el saldo en otra fecha.
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="instruccion">
                        <strong>
                            <i class="bi bi-3-circle text-primary me-1"></i>
                            Guarde una sola vez
                        </strong>
                        <div class="text-muted small">
                            Se registrarán juntas las cantidades diligenciadas.
                        </div>
                    </div>
                </div>
            </div>

            <div class="small text-muted mt-2">
                <i class="bi bi-info-circle me-1"></i>
                El máximo entregable depende del saldo general del material y de las unidades pendientes autorizadas para cada ficha.
            </div>
        </div>
    </div>

    <!-- Formulario general -->
    <form method="post"
          action="<?= e(url('/materiales/recepcion-distribucion/distribuir')) ?>"
          id="form-distribucion">

        <?= csrfField() ?>

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <strong>
                        <i class="bi bi-table me-1"></i>
                        Productos y fichas destino
                    </strong>
                    <div class="small text-muted">
                        Distribuido total y saldo general aparecen solo en el resumen de cada producto.
                    </div>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save me-1"></i>
                    Guardar distribución
                </button>
            </div>

            <!-- Buscador y tamaño de página -->
            <div class="card-body border-bottom">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                    <input
                        type="search"
                        id="buscar-distribucion"
                        class="form-control form-control-sm buscador"
                        placeholder="Buscar producto, código, ficha, solicitud o área..."
                        autocomplete="off"
                        aria-label="Buscar productos y fichas"
                    >

                    <div class="d-flex align-items-center gap-2">
                        <label for="limite-distribucion" class="small mb-0">
                            Mostrar
                        </label>

                        <select id="limite-distribucion"
                                class="form-select form-select-sm"
                                style="width: 85px;">
                            <option value="10">10</option>
                            <option value="25" selected>25</option>
                            <option value="50">50</option>
                            <option value="all">Todos</option>
                        </select>

                        <span class="small text-muted">productos</span>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle mb-0"
                       id="tabla-distribucion">

                    <thead class="table-light">
                        <tr>
                            <th class="col-producto">Producto / ficha</th>
                            <th class="col-solicitud">Solicitud / área</th>

                            <th class="text-end col-valor">Recibido total</th>
                            <th class="text-end col-valor">Distribuido total</th>
                            <th class="text-end col-valor">Saldo general</th>

                            <th class="text-end col-valor">Autorizado ficha</th>
                            <th class="text-end col-valor">Distribuido ficha</th>
                            <th class="text-end col-valor">Pendiente ficha</th>
                            <th class="text-end col-valor">Máximo entregable</th>

                            <th class="col-cantidad">Cantidad a entregar</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (empty($productos)): ?>

                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                                No hay solicitudes avaladas para su coordinación.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($productos as $indiceProducto => $producto): ?>

                            <!-- Resumen del producto: los totales se muestran aquí -->
                            <tr
                                class="fila-producto"
                                data-producto="<?= (int) $indiceProducto ?>"
                                data-search="<?= e((string) $producto['texto_busqueda']) ?>">

                                <td colspan="2">
                                    <strong>
                                        <i class="bi bi-box-seam text-primary me-1"></i>
                                        <?= e((string) $producto['descripcion']) ?>
                                    </strong>

                                    <div class="small text-muted">
                                        Código:
                                        <?= e((string) $producto['codigo']) ?>
                                        · Unidad:
                                        <?= e((string) $producto['unidad']) ?>
                                    </div>
                                </td>

                                <td class="text-end numero">
                                    <?= e($fmt($producto['recibido'])) ?>
                                </td>

                                <td class="text-end numero fw-bold text-primary">
                                    <?= e($fmt($producto['distribuido'])) ?>
                                </td>

                                <td class="text-end numero">
                                    <span class="badge <?= $producto['disponible'] > 0
                                        ? 'text-bg-success'
                                        : 'text-bg-secondary' ?>">
                                        <?= e($fmt($producto['disponible'])) ?>
                                    </span>
                                </td>

                                <td colspan="5" class="small text-muted">
                                    Resumen general del material.
                                    Las cantidades por ficha aparecen debajo.
                                </td>
                            </tr>

                            <?php foreach ($producto['lineas'] as $linea): ?>

                                <?php
                                $solicitud = $linea['solicitud'] ?? [];

                                $fichas = is_array($linea['fichas'] ?? null)
                                    ? $linea['fichas']
                                    : [];

                                $idDetalle = (int) ($linea['id_detalle'] ?? 0);

                                $saldoDetalle = max(
                                    0,
                                    (float) ($linea['disponible'] ?? 0)
                                );

                                $numeroSolicitud = (string) (
                                    $solicitud['numero_solicitud'] ?? 'Solicitud'
                                );

                                $nombreArea = (string) (
                                    $solicitud['nombre_area'] ?? ''
                                );

                                $nombreProceso = (string) (
                                    $solicitud['nombre_proceso'] ?? ''
                                );
                                ?>

                                <?php if (empty($fichas)): ?>

                                    <tr
                                        class="fila-secundaria"
                                        data-producto="<?= (int) $indiceProducto ?>">

                                        <td colspan="10" class="bg-light">
                                            <span class="text-warning fw-semibold">
                                                <i class="bi bi-exclamation-triangle me-1"></i>
                                                Sin fichas destino asociadas.
                                            </span>

                                            <span class="text-muted">
                                                <?= e($numeroSolicitud) ?>.
                                                Revise los destinos antes de distribuir.
                                            </span>
                                        </td>
                                    </tr>

                                <?php else: ?>

                                    <?php foreach ($fichas as $ficha): ?>

                                        <?php
                                        $idFicha = (int) ($ficha['id_ficha'] ?? 0);

                                        $numeroFicha = (string) (
                                            $ficha['numero_ficha'] ?? $idFicha
                                        );

                                        $autorizada = (float) (
                                            $ficha['cantidad_autorizada']
                                            ?? $ficha['cantidad_destinada']
                                            ?? $linea['cantidad_solicitada']
                                            ?? 0
                                        );

                                        $distribuidoFicha = (float) (
                                            $ficha['distribuido_ficha'] ?? 0
                                        );

                                        $pendienteFicha = max(
                                            0,
                                            (float) (
                                                $ficha['pendiente_ficha']
                                                ?? ($autorizada - $distribuidoFicha)
                                            )
                                        );

                                        $maximoEntregable = max(
                                            0,
                                            min(
                                                $saldoDetalle,
                                                (float) (
                                                    $ficha['maximo_entregable']
                                                    ?? $pendienteFicha
                                                )
                                            )
                                        );

                                        $claveAsignacion = $idDetalle . '_' . $idFicha;

                                        $bloqueado = (
                                            $maximoEntregable <= 0
                                            || $idDetalle <= 0
                                            || $idFicha <= 0
                                        );
                                        ?>

                                        <tr
                                            class="fila-ficha"
                                            data-producto="<?= (int) $indiceProducto ?>">

                                            <!-- Ficha destino -->
                                            <td>
                                                <div class="fw-semibold">
                                                    <i class="bi bi-mortarboard text-primary me-1"></i>
                                                    Ficha <?= e($numeroFicha) ?>
                                                </div>

                                                <div class="small text-muted">
                                                    Detalle #<?= e((string) $idDetalle) ?>
                                                </div>
                                            </td>

                                            <!-- Solicitud / área -->
                                            <td>
                                                <div class="fw-semibold">
                                                    <?= e($numeroSolicitud) ?>
                                                </div>

                                                <div class="small text-muted">
                                                    <?= e($nombreArea) ?>
                                                </div>

                                                <?php if ($nombreProceso !== ''): ?>
                                                    <div class="small text-muted">
                                                        <?= e($nombreProceso) ?>
                                                    </div>
                                                <?php endif; ?>
                                            </td>

                                            <!-- Totales generales: no se repiten por ficha -->
                                            <td class="text-center sin-valor">—</td>
                                            <td class="text-center sin-valor">—</td>
                                            <td class="text-center sin-valor">—</td>

                                            <!-- Valores específicos de la ficha -->
                                            <td class="text-end numero">
                                                <?= e($fmt($autorizada)) ?>
                                            </td>

                                            <td class="text-end numero">
                                                <?= e($fmt($distribuidoFicha)) ?>
                                            </td>

                                            <td class="text-end numero">
                                                <span class="badge <?= $pendienteFicha > 0
                                                    ? 'text-bg-warning'
                                                    : 'text-bg-secondary' ?>">
                                                    <?= e($fmt($pendienteFicha)) ?>
                                                </span>
                                            </td>

                                            <td class="text-end numero">
                                                <span class="badge <?= $maximoEntregable > 0
                                                    ? 'text-bg-success'
                                                    : 'text-bg-secondary' ?>">
                                                    <?= e($fmt($maximoEntregable)) ?>
                                                </span>
                                            </td>

                                            <!-- Campo de asignación -->
                                            <td>
                                                <input
                                                    type="hidden"
                                                    name="asignaciones[<?= e($claveAsignacion) ?>][id_detalle]"
                                                    value="<?= $idDetalle ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="asignaciones[<?= e($claveAsignacion) ?>][id_ficha]"
                                                    value="<?= $idFicha ?>"
                                                >

                                                <input
                                                    type="number"
                                                    class="form-control form-control-sm cantidad-distribucion"
                                                    name="asignaciones[<?= e($claveAsignacion) ?>][cantidad]"
                                                    min="0"
                                                    max="<?= e((string) $maximoEntregable) ?>"
                                                    step="0.01"
                                                    placeholder="0,00"
                                                    aria-label="Cantidad a entregar a la ficha <?= e($numeroFicha) ?>"
                                                    data-maximo="<?= e((string) $maximoEntregable) ?>"
                                                    <?= $bloqueado ? 'disabled' : '' ?>
                                                >
                                            </td>
                                        </tr>

                                    <?php endforeach; ?>
                                <?php endif; ?>
                            <?php endforeach; ?>

                        <?php endforeach; ?>

                        <tr id="sin-resultados-distribucion" style="display:none">
                            <td colspan="10" class="text-center text-muted py-4">
                                <i class="bi bi-search me-1"></i>
                                No se encontraron productos con ese criterio.
                            </td>
                        </tr>

                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span id="info-distribucion" class="small text-muted"></span>
                <div id="paginacion-distribucion"
                     class="d-flex flex-wrap gap-1 paginacion"></div>
            </div>

            <!-- Observaciones y guardado -->
            <div class="card-footer bg-white">
                <div class="row g-2 align-items-end">

                    <div class="col-12 col-lg-8">
                        <label for="observaciones" class="form-label fw-semibold mb-1">
                            Observaciones del movimiento
                        </label>

                        <textarea
                            class="form-control"
                            id="observaciones"
                            name="observaciones"
                            rows="2"
                            maxlength="1000"
                            placeholder="Opcional: acta de entrega, responsable u otras observaciones."
                        ></textarea>
                    </div>

                    <div class="col-12 col-lg-4">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-check2-circle me-1"></i>
                            Guardar todas las asignaciones
                        </button>
                    </div>

                </div>
            </div>

        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const formulario = document.getElementById('form-distribucion');
    const tabla = document.getElementById('tabla-distribucion');
    const buscador = document.getElementById('buscar-distribucion');
    const selectorLimite = document.getElementById('limite-distribucion');
    const info = document.getElementById('info-distribucion');
    const paginacion = document.getElementById('paginacion-distribucion');
    const sinResultados = document.getElementById('sin-resultados-distribucion');

    if (!formulario || !tabla || !buscador || !selectorLimite) {
        return;
    }

    const filasProducto = Array.from(
        tabla.querySelectorAll('tbody tr.fila-producto')
    );

    const filasSecundarias = Array.from(
        tabla.querySelectorAll('tbody tr.fila-secundaria, tbody tr.fila-ficha')
    );

    let paginaActual = 1;

    function normalizar(texto) {
        return String(texto || '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .trim();
    }

    function crearBoton(texto, paginaDestino, deshabilitado, activo = false) {
        const boton = document.createElement('button');

        boton.type = 'button';
        boton.className = 'btn btn-sm ' +
            (activo ? 'btn-primary' : 'btn-outline-secondary');
        boton.textContent = texto;
        boton.disabled = deshabilitado;

        boton.addEventListener('click', function () {
            paginaActual = paginaDestino;
            renderizar();
        });

        paginacion.appendChild(boton);
    }

    function renderizar() {
        const termino = normalizar(buscador.value);

        // El buscador filtra productos y todas las fichas asociadas.
        const productosFiltrados = filasProducto.filter(function (fila) {
            return normalizar(fila.dataset.search).includes(termino);
        });

        const valorLimite = selectorLimite.value;

        const porPagina = valorLimite === 'all'
            ? Math.max(productosFiltrados.length, 1)
            : Number(valorLimite);

        const totalProductos = productosFiltrados.length;

        const totalPaginas = Math.max(
            1,
            Math.ceil(totalProductos / porPagina)
        );

        paginaActual = Math.min(
            Math.max(paginaActual, 1),
            totalPaginas
        );

        // Ocultar inicialmente todos los productos y sus filas secundarias.
        filasProducto.forEach(function (fila) {
            fila.style.display = 'none';
        });

        filasSecundarias.forEach(function (fila) {
            fila.style.display = 'none';
        });

        const inicio = (paginaActual - 1) * porPagina;

        const productosVisibles = productosFiltrados.slice(
            inicio,
            inicio + porPagina
        );

        // Mostrar cada resumen junto con todas sus fichas.
        productosVisibles.forEach(function (filaProducto) {
            filaProducto.style.display = '';

            const idProducto = filaProducto.dataset.producto;

            filasSecundarias.forEach(function (filaSecundaria) {
                if (filaSecundaria.dataset.producto === idProducto) {
                    filaSecundaria.style.display = '';
                }
            });
        });

        if (sinResultados) {
            sinResultados.style.display = totalProductos === 0 ? '' : 'none';
        }

        if (totalProductos > 0) {
            const desde = inicio + 1;
            const hasta = Math.min(inicio + porPagina, totalProductos);

            info.textContent =
                'Mostrando ' + desde + '–' + hasta +
                ' de ' + totalProductos + ' productos';
        } else {
            info.textContent = 'No hay productos para mostrar';
        }

        paginacion.replaceChildren();

        if (totalPaginas <= 1) {
            return;
        }

        crearBoton(
            'Anterior',
            paginaActual - 1,
            paginaActual === 1
        );

        let paginas = [];

        if (totalPaginas <= 7) {
            for (let p = 1; p <= totalPaginas; p++) {
                paginas.push(p);
            }
        } else {
            paginas = [...new Set([
                1,
                paginaActual - 1,
                paginaActual,
                paginaActual + 1,
                totalPaginas
            ])]
                .filter(p => p >= 1 && p <= totalPaginas)
                .sort((a, b) => a - b);
        }

        let paginaAnterior = 0;

        paginas.forEach(function (pagina) {
            if (paginaAnterior > 0 && pagina - paginaAnterior > 1) {
                const puntos = document.createElement('span');
                puntos.className = 'px-1 align-self-center';
                puntos.textContent = '…';
                paginacion.appendChild(puntos);
            }

            crearBoton(
                String(pagina),
                pagina,
                false,
                pagina === paginaActual
            );

            paginaAnterior = pagina;
        });

        crearBoton(
            'Siguiente',
            paginaActual + 1,
            paginaActual === totalPaginas
        );
    }

    buscador.addEventListener('input', function () {
        paginaActual = 1;
        renderizar();
    });

    selectorLimite.addEventListener('change', function () {
        paginaActual = 1;
        renderizar();
    });

    // Validar todas las cantidades, incluso las que estén en otras páginas.
    formulario.addEventListener('submit', function (evento) {
        const campos = formulario.querySelectorAll(
            'input.cantidad-distribucion'
        );

        let hayCantidad = false;

        for (const campo of campos) {
            if (campo.disabled || campo.value.trim() === '') {
                continue;
            }

            const cantidad = Number(campo.value);
            const maximo = Number(campo.dataset.maximo || campo.max || 0);

            if (!Number.isFinite(cantidad) || cantidad < 0) {
                evento.preventDefault();

                alert(
                    'Verifique las cantidades ingresadas. ' +
                    'Deben ser números válidos y no negativos.'
                );

                campo.focus();
                return;
            }

            if (cantidad > maximo) {
                evento.preventDefault();

                alert(
                    'La cantidad ingresada supera el máximo entregable ' +
                    'para esta ficha (' + maximo + ').'
                );

                campo.focus();
                return;
            }

            if (cantidad > 0) {
                hayCantidad = true;
            }
        }

        if (!hayCantidad) {
            evento.preventDefault();

            alert('Ingrese al menos una cantidad mayor que cero.');
            return;
        }

        if (!confirm(
            '¿Desea registrar todas las asignaciones ingresadas?\n\n' +
            'Se guardarán juntas las cantidades diligenciadas, ' +
            'incluidas las que estén en otras páginas del listado.'
        )) {
            evento.preventDefault();
        }
    });

    renderizar();
});
</script>

</body>
</html>
