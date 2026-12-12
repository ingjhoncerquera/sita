<?php

require __DIR__ . '/../layout/header.php';

$contrato = $contrato ?? [];
$procedimientos = $procedimientos ?? [];
$vigencia = $vigencia ?? (int)date('Y');

?>

<div class="container-fluid">

    <!-- Encabezado -->
    <div
        class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4"
    >

        <div>

            <h1 class="h3 mb-1">

                <i class="bi bi-cloud-arrow-up me-2"></i>

                Carga masiva de acuerdos

            </h1>

            <p class="text-muted mb-0">

                Cargue varios procedimientos como acuerdos
                para un mismo contrato.

            </p>

        </div>


        <div>

            <a
                href="index.php?controller=Acuerdo&action=index&vigencia=<?= e($vigencia) ?>"
                class="btn btn-outline-secondary"
            >

                <i class="bi bi-arrow-left me-1"></i>

                Volver a acuerdos

            </a>

        </div>

    </div>


    <!-- Información del contrato -->
    <div class="card shadow-sm border-0 mb-4">

        <div class="card-body">

            <div class="row g-3">

                <div class="col-md-4">

                    <small class="text-muted d-block">
                        Empresa
                    </small>

                    <strong>

                        <?= e(
                            $contrato['empresa'] ?? ''
                        ) ?>

                    </strong>

                </div>


                <div class="col-md-4">

                    <small class="text-muted d-block">
                        Contrato
                    </small>

                    <strong>

                        <?= e(
                            $contrato['nombre'] ?? ''
                        ) ?>

                    </strong>

                </div>


                <div class="col-md-2">

                    <small class="text-muted d-block">
                        Vigencia
                    </small>

                    <strong>

                        <?= e($vigencia) ?>

                    </strong>

                </div>


                <div class="col-md-2">

                    <small class="text-muted d-block">
                        NIT
                    </small>

                    <strong>

                        <?= e(
                            $contrato['nit'] ?? ''
                        ) ?>

                    </strong>

                </div>

            </div>

        </div>

    </div>


    <form
        method="POST"
        action="index.php?controller=Acuerdo&action=guardarMasivo"
        id="formCargaMasiva"
    >

        <input
            type="hidden"
            name="contratoId"
            value="<?= e(
                $contrato['id_contrato'] ?? ''
            ) ?>"
        >

        <input
            type="hidden"
            name="vigencia"
            value="<?= e($vigencia) ?>"
        >


        <!-- Tabla -->
        <div class="card shadow-sm border-0">

            <div class="card-body">


                <div
                    class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3"
                >

                    <div>

                        <h5 class="mb-1">

                            <i class="bi bi-list-check me-2"></i>

                            Procedimientos disponibles

                        </h5>

                        <small class="text-muted">

                            Seleccione los procedimientos
                            que desea agregar al contrato.

                        </small>

                    </div>


                    <div>

                        <button
                            type="button"
                            class="btn btn-outline-primary btn-sm"
                            id="btnSeleccionarTodos"
                        >

                            <i class="bi bi-check2-square me-1"></i>

                            Seleccionar todos

                        </button>

                    </div>

                </div>


                <div class="table-responsive">

                    <table
                        class="table table-hover align-middle"
                    >

                        <thead class="table-light">

                            <tr>

                                <th
                                    class="text-center"
                                    style="width: 55px;"
                                >

                                    <input
                                        type="checkbox"
                                        class="form-check-input"
                                        id="checkTodos"
                                    >

                                </th>

                                <th>
                                    CUPS
                                </th>

                                <th>
                                    Procedimiento
                                </th>

                                <th style="width: 180px;">
                                    Precio
                                </th>

                                <th style="width: 160px;">
                                    IVA
                                </th>

                                <th style="width: 140px;">
                                    Estado
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                        <?php if (!empty($procedimientos)): ?>

                            <?php foreach (
                                $procedimientos
                                as $procedimiento
                            ): ?>

                                <?php

                                $yaCargado =
                                    !empty(
                                        $procedimiento[
                                            'id_acuerdo'
                                        ]
                                    );


                                $precioBase =
                                    $procedimiento[
                                        'precio_base'
                                    ] ?? 0;


                                /*
                                 * Valor del acuerdo anterior.
                                 *
                                 * Si existe, será utilizado como
                                 * valor inicial para el nuevo acuerdo.
                                 *
                                 * IMPORTANTE:
                                 * No modifica el acuerdo anterior.
                                 */

                                $precioAnterior =
                                    $procedimiento[
                                        'precio_anterior'
                                    ] ?? null;


                                $ivaAnterior =
                                    $procedimiento[
                                        'iva_anterior'
                                    ] ?? null;


                                /*
                                 * Precio del nuevo acuerdo.
                                 *
                                 * 1. Si ya existe en el contrato actual:
                                 *    conserva el precio actual.
                                 *
                                 * 2. Si no existe pero hay acuerdo anterior:
                                 *    utiliza el precio anterior.
                                 *
                                 * 3. Si no existe ninguno:
                                 *    utiliza el precio base.
                                 */

                                $precioAcuerdo =
                                    $yaCargado
                                        ? $procedimiento[
                                            'precio_acuerdo'
                                        ]
                                        : (
                                            $precioAnterior !== null
                                                ? $precioAnterior
                                                : $precioBase
                                        );


                                /*
                                 * IVA del nuevo acuerdo.
                                 *
                                 * Si ya existe conserva el actual.
                                 * Si existe acuerdo anterior toma ese IVA.
                                 * Si no existe utiliza 0.
                                 */

                                $ivaAcuerdo =
                                    $yaCargado
                                        ? $procedimiento[
                                            'iva_acuerdo'
                                        ]
                                        : (
                                            $ivaAnterior !== null
                                                ? $ivaAnterior
                                                : 0
                                        );


                                /*
                                 * Determinamos de dónde proviene
                                 * el valor mostrado.
                                 */

                                $tieneValorAnterior =
                                    !$yaCargado &&
                                    $precioAnterior !== null;


                                ?>

                                <tr
                                    class="<?= $yaCargado
                                        ? 'table-light'
                                        : '' ?>"
                                >

                                    <td
                                        class="text-center"
                                    >

                                        <?php if (
                                            !$yaCargado
                                        ): ?>

                                            <input
                                                type="checkbox"
                                                class="form-check-input check-procedimiento"
                                                name="procedimientoId[]"
                                                value="<?= e(
                                                    $procedimiento[
                                                        'id_procedimiento'
                                                    ]
                                                ) ?>"
                                            >

                                        <?php else: ?>

                                            <i
                                                class="bi bi-check-circle-fill text-success"
                                                title="Ya cargado"
                                            ></i>

                                        <?php endif; ?>

                                    </td>


                                    <td>

                                        <strong>

                                            <?= e(
                                                $procedimiento[
                                                    'cups_codigo'
                                                ]
                                            ) ?>

                                        </strong>

                                    </td>


                                    <td>

                                        <div>

                                            <?= e(
                                                $procedimiento[
                                                    'cups_nombre'
                                                ]
                                            ) ?>

                                        </div>

                                        <?php if (
                                            !empty(
                                                $procedimiento[
                                                    'cups_descripcion'
                                                ]
                                            )
                                        ): ?>

                                            <small
                                                class="text-muted"
                                            >

                                                <?= e(
                                                    $procedimiento[
                                                        'cups_descripcion'
                                                    ]
                                                ) ?>

                                            </small>

                                        <?php endif; ?>

                                        <div>

                                            <small
                                                class="text-muted"
                                            >

                                                Procedimiento #

                                                <?= e(
                                                    $procedimiento[
                                                        'id_procedimiento'
                                                    ]
                                                ) ?>

                                            </small>

                                        </div>

                                    </td>


                                    <td>

                                        <input
                                            type="number"
                                            class="form-control form-control-sm precio-procedimiento"
                                            name="precio[<?= e(
                                                $procedimiento[
                                                    'id_procedimiento'
                                                ]
                                            ) ?>]"
                                            value="<?= e(
                                                number_format(
                                                    (float)$precioAcuerdo,
                                                    2,
                                                    '.',
                                                    ''
                                                )
                                            ) ?>"
                                            min="0"
                                            step="0.01"
                                            <?= $yaCargado
                                                ? 'disabled'
                                                : '' ?>
                                        >


                                        <?php if (
                                            $tieneValorAnterior
                                        ): ?>

                                            <small
                                                class="text-success d-block mt-1"
                                            >

                                                <i
                                                    class="bi bi-arrow-left-right me-1"
                                                ></i>

                                                Anterior:
                                                $
                                                <?= number_format(
                                                    (float)$precioAnterior,
                                                    2,
                                                    ',',
                                                    '.'
                                                ) ?>

                                            </small>

                                            <small
                                                class="text-muted d-block"
                                            >

                                                Base:
                                                $
                                                <?= number_format(
                                                    (float)$precioBase,
                                                    2,
                                                    ',',
                                                    '.'
                                                ) ?>

                                            </small>

                                        <?php else: ?>

                                            <small
                                                class="text-muted"
                                            >

                                                Base:
                                                $
                                                <?= number_format(
                                                    (float)$precioBase,
                                                    2,
                                                    ',',
                                                    '.'
                                                ) ?>

                                            </small>

                                        <?php endif; ?>

                                    </td>


                                    <td>

                                        <input
                                            type="number"
                                            class="form-control form-control-sm iva-procedimiento"
                                            name="iva[<?= e(
                                                $procedimiento[
                                                    'id_procedimiento'
                                                ]
                                            ) ?>]"
                                            value="<?= e(
                                                number_format(
                                                    (float)$ivaAcuerdo,
                                                    2,
                                                    '.',
                                                    ''
                                                )
                                            ) ?>"
                                            min="0"
                                            step="0.01"
                                            <?= $yaCargado
                                                ? 'disabled'
                                                : '' ?>
                                        >


                                        <?php if (
                                            !$yaCargado &&
                                            $ivaAnterior !== null
                                        ): ?>

                                            <small
                                                class="text-success d-block mt-1"
                                            >

                                                <i
                                                    class="bi bi-arrow-left-right me-1"
                                                ></i>

                                                Anterior:
                                                <?= number_format(
                                                    (float)$ivaAnterior,
                                                    2,
                                                    ',',
                                                    '.'
                                                ) ?>

                                            </small>

                                        <?php endif; ?>

                                    </td>


                                    <td>

                                        <?php if (
                                            $yaCargado
                                        ): ?>

                                            <span
                                                class="badge bg-success"
                                            >

                                                Ya cargado

                                            </span>

                                        <?php elseif (
                                            $tieneValorAnterior
                                        ): ?>

                                            <span
                                                class="badge bg-primary"
                                            >

                                                <i
                                                    class="bi bi-arrow-repeat me-1"
                                                ></i>

                                                Del contrato anterior

                                            </span>

                                        <?php else: ?>

                                            <span
                                                class="badge bg-secondary"
                                            >

                                                Disponible

                                            </span>

                                        <?php endif; ?>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>

                                <td
                                    colspan="6"
                                    class="text-center py-5"
                                >

                                    <div class="text-muted">

                                        <i
                                            class="bi bi-inbox fs-1 d-block mb-3"
                                        ></i>

                                        <h5>
                                            No hay procedimientos disponibles
                                        </h5>

                                        <p class="mb-0">
                                            No existen procedimientos activos
                                            para cargar.
                                        </p>

                                    </div>

                                </td>

                            </tr>

                        <?php endif; ?>

                        </tbody>

                    </table>

                </div>


                <!-- Resumen -->
                <div
                    class="alert alert-light border mt-4 mb-0"
                >

                    <div
                        class="d-flex flex-column flex-md-row justify-content-between gap-2"
                    >

                        <span>

                            <i class="bi bi-info-circle me-2"></i>

                            Procedimientos seleccionados:

                            <strong id="contadorSeleccionados">
                                0
                            </strong>

                        </span>


                        <span>

                            Acuerdos que ya existen:

                            <strong>
                                <?= count(
                                    array_filter(
                                        $procedimientos,
                                        function ($item) {
                                            return !empty(
                                                $item[
                                                    'id_acuerdo'
                                                ]
                                            );
                                        }
                                    )
                                ) ?>
                            </strong>

                        </span>

                    </div>

                </div>


                <!-- Botones -->
                <div
                    class="d-flex justify-content-end gap-2 mt-4"
                >

                    <a
                        href="index.php?controller=Acuerdo&action=index&vigencia=<?= e($vigencia) ?>"
                        class="btn btn-secondary"
                    >

                        <i class="bi bi-x-lg me-1"></i>

                        Cancelar

                    </a>


                    <button
                        type="button"
                        class="btn btn-primary"
                        id="btnVistaPrevia"
                    >

                        <i class="bi bi-eye me-1"></i>

                        Vista previa

                    </button>

                </div>

            </div>

        </div>

    </form>

</div>


<!-- ============================================================
     MODAL VISTA PREVIA
     ============================================================ -->

<div
    class="modal fade"
    id="modalVistaPrevia"
    tabindex="-1"
    aria-labelledby="modalVistaPreviaLabel"
    aria-hidden="true"
>

    <div
        class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable"
    >

        <div class="modal-content">


            <div class="modal-header">

                <h5
                    class="modal-title"
                    id="modalVistaPreviaLabel"
                >

                    <i class="bi bi-eye me-2"></i>

                    Vista previa de la carga

                </h5>


                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Cerrar"
                ></button>

            </div>


            <div class="modal-body">

                <div
                    class="alert alert-primary"
                >

                    <i class="bi bi-info-circle me-2"></i>

                    Está a punto de crear

                    <strong id="previewCantidad">
                        0
                    </strong>

                    acuerdo(s) para el contrato:

                    <strong>

                        <?= e(
                            $contrato['nombre'] ?? ''
                        ) ?>

                    </strong>

                </div>


                <div class="table-responsive">

                    <table
                        class="table table-sm table-bordered align-middle"
                    >

                        <thead class="table-light">

                            <tr>

                                <th>
                                    CUPS
                                </th>

                                <th>
                                    Procedimiento
                                </th>

                                <th>
                                    Precio
                                </th>

                                <th>
                                    IVA
                                </th>

                            </tr>

                        </thead>

                        <tbody
                            id="tablaVistaPrevia"
                        ></tbody>

                    </table>

                </div>

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal"
                >

                    <i class="bi bi-arrow-left me-1"></i>

                    Revisar

                </button>


                <button
                    type="button"
                    class="btn btn-primary"
                    id="btnConfirmarCarga"
                >

                    <i class="bi bi-check-lg me-1"></i>

                    Confirmar carga

                </button>

            </div>

        </div>

    </div>

</div>


<script>

document.addEventListener(
    'DOMContentLoaded',
    function ()
    {

        const checks =
            document.querySelectorAll(
                '.check-procedimiento'
            );

        const checkTodos =
            document.getElementById(
                'checkTodos'
            );

        const btnSeleccionarTodos =
            document.getElementById(
                'btnSeleccionarTodos'
            );

        const contador =
            document.getElementById(
                'contadorSeleccionados'
            );

        const btnVistaPrevia =
            document.getElementById(
                'btnVistaPrevia'
            );

        const btnConfirmarCarga =
            document.getElementById(
                'btnConfirmarCarga'
            );

        const tablaVistaPrevia =
            document.getElementById(
                'tablaVistaPrevia'
            );

        const previewCantidad =
            document.getElementById(
                'previewCantidad'
            );

        const form =
            document.getElementById(
                'formCargaMasiva'
            );


        function actualizarContador()
        {
            const seleccionados =
                document.querySelectorAll(
                    '.check-procedimiento:checked'
                );

            contador.textContent =
                seleccionados.length;


            if (checkTodos) {

                checkTodos.checked =
                    checks.length > 0 &&
                    seleccionados.length === checks.length;
            }
        }


        function seleccionarTodos()
        {
            const seleccionar =
                !Array.from(checks).every(
                    function (check)
                    {
                        return check.checked;
                    }
                );


            checks.forEach(
                function (check)
                {
                    check.checked =
                        seleccionar;
                }
            );


            actualizarContador();
        }


        checks.forEach(
            function (check)
            {
                check.addEventListener(
                    'change',
                    actualizarContador
                );
            }
        );


        if (checkTodos) {

            checkTodos.addEventListener(
                'change',
                function ()
                {
                    checks.forEach(
                        function (check)
                        {
                            check.checked =
                                checkTodos.checked;
                        }
                    );

                    actualizarContador();
                }
            );
        }


        if (btnSeleccionarTodos) {

            btnSeleccionarTodos.addEventListener(
                'click',
                seleccionarTodos
            );
        }


        if (btnVistaPrevia) {

            btnVistaPrevia.addEventListener(
                'click',
                function ()
                {
                    const seleccionados =
                        document.querySelectorAll(
                            '.check-procedimiento:checked'
                        );


                    if (
                        seleccionados.length === 0
                    ) {

                        alert(
                            'Debe seleccionar al menos un procedimiento.'
                        );

                        return;
                    }


                    tablaVistaPrevia.innerHTML =
                        '';


                    seleccionados.forEach(
                        function (check)
                        {
                            const fila =
                                check.closest(
                                    'tr'
                                );


                            const cups =
                                fila.children[1]
                                    .innerText
                                    .trim();


                            const procedimiento =
                                fila.children[2]
                                    .innerText
                                    .trim();


                            const precio =
                                fila.querySelector(
                                    '.precio-procedimiento'
                                ).value;


                            const iva =
                                fila.querySelector(
                                    '.iva-procedimiento'
                                ).value;


                            const tr =
                                document.createElement(
                                    'tr'
                                );


                            tr.innerHTML =
                                '<td>' +
                                cups +
                                '</td>' +

                                '<td>' +
                                procedimiento +
                                '</td>' +

                                '<td>$ ' +
                                parseFloat(
                                    precio || 0
                                ).toLocaleString(
                                    'es-CO',
                                    {
                                        minimumFractionDigits: 2
                                    }
                                ) +
                                '</td>' +

                                '<td>$ ' +
                                parseFloat(
                                    iva || 0
                                ).toLocaleString(
                                    'es-CO',
                                    {
                                        minimumFractionDigits: 2
                                    }
                                ) +
                                '</td>';


                            tablaVistaPrevia.appendChild(
                                tr
                            );
                        }
                    );


                    previewCantidad.textContent =
                        seleccionados.length;


                    const modal =
                        new bootstrap.Modal(
                            document.getElementById(
                                'modalVistaPrevia'
                            )
                        );


                    modal.show();
                }
            );
        }


        if (btnConfirmarCarga) {

            btnConfirmarCarga.addEventListener(
                'click',
                function ()
                {
                    form.submit();
                }
            );
        }


        actualizarContador();

    }
);

</script>


<?php

require __DIR__ . '/../layout/footer.php';

?>

