<?php

$recibo = $recibo ?? [];

$examenes = $recibo['examenes'] ?? [];

$empresaNombre =
    trim((string)($recibo['empresa_nombre'] ?? ''));

$empresaNit =
    trim((string)($recibo['empresa_nit'] ?? ''));

$identificacion =
    trim((string)($recibo['identificacion'] ?? ''));

$nombres =
    trim((string)($recibo['nombres'] ?? ''));

$autorizacion =
    trim((string)($recibo['autorizacion'] ?? ''));

$contrato =
    trim((string)($recibo['contrato_nombre'] ?? ''));

$telefono =
    trim((string)($recibo['telefono'] ?? ''));

$direccion =
    trim((string)($recibo['direccion'] ?? ''));

$tipoPaciente =
    trim((string)($recibo['tipo_paciente'] ?? ''));

$eps =
    trim((string)($recibo['eps_nombre'] ?? ''));

$estado =
    trim((string)($recibo['estado'] ?? ''));

$fecha =
    !empty($recibo['fecha'])
        ? date('d/m/Y', strtotime($recibo['fecha']))
        : '';

$total =
    (float)($recibo['total'] ?? 0);


/*
 * =========================================================
 * ESTADO VISIBLE DEL RECIBO
 * =========================================================
 *
 * Se conserva el estado original de la base de datos.
 * Solamente se define el texto que se mostrará al usuario.
 */

$estadoTexto = $estado;

if ($estado === 'Pagado') {

    $estadoTexto = 'PAGADA';

} elseif ($estado === 'Pendiente_Emision') {

    $estadoTexto = 'PENDIENTE DE TRÁMITE';

} elseif ($estado === 'Anulado') {

    $estadoTexto = 'ANULADA';

} elseif ($estado !== '') {

    $estadoTexto = str_replace('_', ' ', $estado);

} else {

    $estadoTexto = '-';

}

?>

<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Recibo #<?= (int)($recibo['id_factura'] ?? 0) ?>
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet">

    <style>

        /*
         * =========================================================
         * CONFIGURACIÓN GENERAL
         * =========================================================
         */

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
        }

        body {
            background: #f3f4f6;
            font-family: Arial, sans-serif;
            color: #212529;
            font-size: 12px;
        }


        /*
         * =========================================================
         * CONTENEDOR
         * =========================================================
         */

        .recibo-container {
            width: 100%;
            max-width: 900px;
            margin: 30px auto;
            padding: 0 15px;
        }


        /*
         * =========================================================
         * RECIBO
         * =========================================================
         */

        .recibo {
            width: 100%;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 18px rgba(0,0,0,.08);
            padding: 35px;
        }


        /*
         * =========================================================
         * EMPRESA
         * =========================================================
         */

        .empresa {
            text-align: center;
            border-bottom: 2px solid #212529;
            padding-bottom: 15px;
            margin-bottom: 17px;
        }


        /*
         * CONTENIDO EMPRESA
         *
         * Logo al lado del nombre.
         */

        .empresa-contenido {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }


        /*
         * LOGO
         */

        .logo-recibo {
            display: block;

            max-width: 90px;
            max-height: 60px;

            width: auto;
            height: auto;

            object-fit: contain;
            flex-shrink: 0;
        }


        /*
         * TEXTO EMPRESA
         *
         * Nombre y NIT centrados entre sí.
         */

        .empresa-texto {
            text-align: center;
        }

        .empresa h1 {
            font-size: 18px;
            font-weight: 700;
            margin: 0 0 4px 0;
        }

        .empresa .nit {
            font-size: 12px;
            font-weight: 600;
        }


        /*
         * =========================================================
         * TITULO
         * =========================================================
         */

        .titulo-recibo {
            text-align: center;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 15px;
        }


        /*
         * =========================================================
         * ESTADO DEL RECIBO
         * =========================================================
         *
         * NUEVO:
         * Solamente muestra visualmente si la factura está
         * PAGADA, PENDIENTE DE TRÁMITE o ANULADA.
         */

        .estado-recibo {
            text-align: center;
            margin-top: -5px;
            margin-bottom: 15px;
        }

        .estado-recibo span {
            display: inline-block;
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .3px;
        }

        .estado-pagada {
            background: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
        }

        .estado-pendiente {
            background: #fff3cd;
            color: #664d03;
            border: 1px solid #ffecb5;
        }

        .estado-anulada {
            background: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
        }

        .estado-general {
            background: #e2e3e5;
            color: #41464b;
            border: 1px solid #d3d6d8;
        }


        /*
         * =========================================================
         * DATOS
         * =========================================================
         */

        .datos {
            font-size: 12px;
        }

        .dato {
            margin-bottom: 5px;
        }

        .dato strong {
            display: inline-block;
            min-width: 105px;
        }


        /*
         * =========================================================
         * TABLA
         * =========================================================
         */

        .tabla-examenes {
            margin-top: 20px;
        }

        .tabla-examenes .table {
            margin-bottom: 0;
        }

        .tabla-examenes th {
            background: #f1f3f5;
            font-size: 11px;
            padding: 5px 7px;
        }

        .tabla-examenes td {
            font-size: 11px;
            padding: 5px 7px;
        }


        /*
         * =========================================================
         * TOTAL
         * =========================================================
         */

        .total {
            margin-top: 12px;
            text-align: right;
            font-size: 16px;
            font-weight: 700;
            border-top: 2px solid #212529;
            padding-top: 9px;
        }


        /*
         * =========================================================
         * ACCIONES
         * =========================================================
         */

        .acciones {
            max-width: 900px;
            margin: 20px auto;
            padding: 0 15px;
        }


        /*
         * =========================================================
         * IMPRESIÓN
         * =========================================================
         */

        @media print {

            /*
             * Papel Carta
             */

            @page {
                size: Letter portrait;
                margin: 15mm;
            }


            /*
             * Documento
             */

            html,
            body {
                width: 100% !important;
                height: auto !important;

                margin: 0 !important;
                padding: 0 !important;

                background: #ffffff !important;
            }


            /*
             * CONTENEDOR DE IMPRESIÓN
             *
             * Subimos ligeramente el recibo.
             */

            .recibo-container {
                width: 100% !important;
                max-width: none !important;

                margin: -5mm 0 0 0 !important;

                padding: 15mm !important;
            }


            /*
             * RECIBO
             */

            .recibo {
                width: 100% !important;
                max-width: none !important;

                margin: 0 !important;

                padding: 10mm !important;

                background: #ffffff !important;

                box-shadow: none !important;

                border-radius: 0 !important;
            }


            /*
             * EMPRESA EN IMPRESIÓN
             */

            .empresa-contenido {
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                gap: 15px !important;
            }


            /*
             * LOGO EN IMPRESIÓN
             */

            .logo-recibo {
                display: block !important;

                max-width: 90px !important;
                max-height: 60px !important;

                width: auto !important;
                height: auto !important;

                margin: 0 !important;
            }


            /*
             * TEXTO EMPRESA
             */

            .empresa-texto {
                text-align: center !important;
            }

            .empresa h1 {
                font-size: 18px !important;
            }

            .empresa .nit {
                font-size: 12px !important;
            }


            /*
             * TITULO
             */

            .titulo-recibo {
                font-size: 16px !important;
            }


            /*
             * ESTADO EN IMPRESIÓN
             */

            .estado-recibo {
                margin-top: -5px !important;
                margin-bottom: 15px !important;
            }


            /*
             * DATOS
             */

            .datos {
                font-size: 12px !important;
            }

            .dato {
                margin-bottom: 5px !important;
            }


            /*
             * TABLA
             */

            .tabla-examenes {
                width: 100% !important;
            }

            .tabla-examenes table {
                width: 100% !important;
            }

            .tabla-examenes th,
            .tabla-examenes td {
                font-size: 11px !important;
                padding: 5px 7px !important;
            }


            /*
             * TOTAL
             */

            .total {
                font-size: 16px !important;
            }


            /*
             * OCULTAR BOTONES
             */

            .acciones {
                display: none !important;
            }


            /*
             * EVITAR CORTES
             */

            .datos,
            .tabla-examenes,
            .total {
                page-break-inside: avoid;
            }

            .tabla-examenes tr {
                page-break-inside: avoid;
            }

            .tabla-examenes thead {
                display: table-header-group;
            }

        }


        /*
         * =========================================================
         * PANTALLA
         * =========================================================
         */

        @media (max-width: 768px) {

            .recibo-container {
                margin: 15px auto;
                padding: 0 10px;
            }

            .recibo {
                padding: 20px;
            }


            /*
             * Empresa en dispositivos pequeños
             */

            .empresa-contenido {
                gap: 10px;
            }

            .logo-recibo {
                max-width: 70px;
                max-height: 50px;
            }

            .empresa h1 {
                font-size: 16px;
            }

            .empresa .nit {
                font-size: 11px;
            }


            /*
             * Título
             */

            .titulo-recibo {
                font-size: 15px;
            }


            /*
             * Estado
             */

            .estado-recibo {
                margin-bottom: 12px;
            }


            /*
             * Datos
             */

            .datos {
                font-size: 11px;
            }

            .dato strong {
                min-width: 100px;
            }


            /*
             * Tabla
             */

            .tabla-examenes th,
            .tabla-examenes td {
                font-size: 10px;
                padding: 4px 5px;
            }


            /*
             * Total
             */

            .total {
                font-size: 15px;
            }

        }

    </style>

</head>


<body>


<div class="recibo-container">

    <div class="recibo">

        <!-- EMPRESA -->

        <div class="empresa">

            <div class="empresa-contenido">

                <!-- LOGO -->

                <img
                    src="<?= url('public/img/logo.jpg') ?>"
                    alt="Logo del laboratorio"
                    class="logo-recibo"
                >


                <!-- INFORMACIÓN DE LA EMPRESA -->

                <div class="empresa-texto">

                    <h1>

                        <?= e(
                            $empresaNombre !== ''
                                ? $empresaNombre
                                : 'LABORATORIO CLÍNICO ESPECIALIZADO DEL SUR SAS'
                        ) ?>

                    </h1>

                    <?php if ($empresaNit !== ''): ?>

                        <div class="nit">

                            N.I.T.
                            <?= e($empresaNit) ?>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>


        <!-- TITULO -->

        <div class="titulo-recibo">

            RECIBO DE FACTURA

        </div>


        <!--
         * =========================================================
         * ESTADO VISIBLE DE LA FACTURA
         * =========================================================
         *
         * Se muestra únicamente como información visual.
         * No modifica el estado de la factura.
         -->

        <div class="estado-recibo">

            <?php if ($estado === 'Pagado'): ?>

                <span class="estado-pagada">

                    <i class="bi bi-check-circle-fill me-1"></i>

                    PAGADA

                </span>

            <?php elseif ($estado === 'Pendiente_Emision'): ?>

                <span class="estado-pendiente">

                    <i class="bi bi-hourglass-split me-1"></i>

                    PENDIENTE DE TRÁMITE

                </span>

            <?php elseif ($estado === 'Anulado'): ?>

                <span class="estado-anulada">

                    <i class="bi bi-x-circle-fill me-1"></i>

                    ANULADA

                </span>

            <?php elseif ($estado !== ''): ?>

                <span class="estado-general">

                    <i class="bi bi-info-circle-fill me-1"></i>

                    <?= e($estadoTexto) ?>

                </span>

            <?php endif; ?>

        </div>


        <!-- DATOS PRINCIPALES -->

        <div class="row datos">

            <div class="col-md-6">

                <div class="dato">

                    <strong>
                        Identificación:
                    </strong>

                    <?= e($identificacion ?: '-') ?>

                </div>


                <div class="dato">

                    <strong>
                        Autorización:
                    </strong>

                    <?= e($autorizacion ?: '-') ?>

                </div>


                <div class="dato">

                    <strong>
                        Recibo:
                    </strong>

                    #<?= (int)($recibo['id_factura'] ?? 0) ?>

                </div>


                <div class="dato">

                    <strong>
                        Nombres:
                    </strong>

                    <?= e($nombres ?: '-') ?>

                </div>


                <div class="dato">

                    <strong>
                        Contrato:
                    </strong>

                    <?= e($contrato ?: '-') ?>

                </div>

            </div>


            <div class="col-md-6">

                <div class="dato">

                    <strong>
                        Fecha:
                    </strong>

                    <?= e($fecha ?: '-') ?>

                </div>


                <div class="dato">

                    <strong>
                        Teléfono:
                    </strong>

                    <?= e($telefono ?: '-') ?>

                </div>


                <div class="dato">

                    <strong>
                        Tipo:
                    </strong>

                    <?= e($tipoPaciente ?: '-') ?>

                </div>


                <div class="dato">

                    <strong>
                        Estado:
                    </strong>

                    <?= e(
                        $estadoTexto
                    ) ?>

                </div>


                <div class="dato">

                    <strong>
                        Dirección:
                    </strong>

                    <?= e($direccion ?: '-') ?>

                </div>


                <div class="dato">

                    <strong>
                        EPS:
                    </strong>

                    <?= e(
                        $eps !== ''
                            ? $eps
                            : 'No Aplica'
                    ) ?>

                </div>

            </div>

        </div>


        <!-- EXAMENES -->

        <div class="tabla-examenes">

            <table class="table table-bordered mb-0">

                <thead>

                    <tr>

                        <th>
                            Código
                        </th>

                        <th>
                            Examen
                        </th>

                        <th class="text-center">
                            Cantidad
                        </th>

                        <th class="text-end">
                            Valor
                        </th>

                        <th class="text-end">
                            Subtotal
                        </th>

                    </tr>

                </thead>


                <tbody>

                    <?php if (!empty($examenes)): ?>

                        <?php foreach ($examenes as $examen): ?>

                            <?php

                            $cantidad =
                                (float)($examen['cantidad'] ?? 0);

                            $precio =
                                (float)($examen['precio'] ?? 0);

                            $subtotal =
                                $cantidad * $precio;

                            ?>

                            <tr>

                                <td>

                                    <?= e(
                                        $examen['codigo_cups'] ??
                                        ''
                                    ) ?>

                                </td>


                                <td>

                                    <?= e(
                                        $examen['nombre_cups'] ??
                                        $examen['procedimiento_nombre'] ??
                                        'Sin nombre'
                                    ) ?>

                                </td>


                                <td class="text-center">

                                    <?= number_format(
                                        $cantidad,
                                        0,
                                        ',',
                                        '.'
                                    ) ?>

                                </td>


                                <td class="text-end">

                                    $

                                    <?= number_format(
                                        $precio,
                                        0,
                                        ',',
                                        '.'
                                    ) ?>

                                </td>


                                <td class="text-end">

                                    $

                                    <?= number_format(
                                        $subtotal,
                                        0,
                                        ',',
                                        '.'
                                    ) ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="5"
                                class="text-center text-muted py-4">

                                No hay procedimientos registrados.

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>


        <!-- TOTAL -->

        <div class="total">

            TOTAL:

            $

            <?= number_format(
                $total,
                0,
                ',',
                '.'
            ) ?>

        </div>

    </div>

</div>


<!-- ACCIONES -->

<div class="acciones text-center">

    <button type="button"
            class="btn btn-primary"
            onclick="window.print()">

        <i class="bi bi-printer me-1"></i>

        Imprimir recibo

    </button>


    <button type="button"
            class="btn btn-outline-secondary"
            onclick="window.close()">

        <i class="bi bi-x-lg me-1"></i>

        Cerrar

    </button>

</div>


</body>

</html>