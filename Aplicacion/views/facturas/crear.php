<?php

require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/navbar.php';

$contratos = $contratos ?? [];

?>

<style>

    /* =========================================================
       FACTURACIÓN - DISEÑO COMPACTO
       ========================================================= */

    .factura-page {
        font-size: 12px;
    }

    .factura-page .page-title {
        font-size: 21px;
        font-weight: 600;
        margin-bottom: 2px;
    }

    .factura-page .page-subtitle {
        font-size: 12px;
        color: #6c757d;
        margin-bottom: 12px;
    }

    .factura-page .card {
        border-radius: 8px;
        border: 1px solid #e2e6ea;
        box-shadow: none;
        margin-bottom: 10px;
    }

    .factura-page .card-header {
        background: #fff;
        padding: 8px 11px;
        border-bottom: 1px solid #e9ecef;
    }

    .factura-page .card-header h6 {
        font-size: 13px;
        font-weight: 600;
        margin: 0;
    }

    .factura-page .card-body {
        padding: 10px;
    }

    .factura-page label {
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 3px;
    }

    .factura-page .form-control,
    .factura-page .form-select {
        font-size: 12px;
        min-height: 34px;
        padding: 5px 8px;
        border-radius: 6px;
    }

    .factura-page .form-text {
        font-size: 10px;
        margin-top: 3px;
    }

    .factura-page .btn {
        font-size: 11px;
        padding: 5px 9px;
        border-radius: 6px;
    }

    .factura-page .btn-sm {
        font-size: 11px;
        padding: 4px 7px;
    }

    .factura-page .table {
        font-size: 11px;
        margin-bottom: 0;
    }

    .factura-page .table th {
        font-size: 10px;
        font-weight: 600;
        padding: 5px 6px;
        white-space: nowrap;
    }

    .factura-page .table td {
        padding: 5px 6px;
        vertical-align: middle;
    }

    .factura-page .badge {
        font-size: 9px;
        font-weight: 500;
    }

    /* =========================================================
       CONTRATO
       ========================================================= */

    #contenedorResultadosContrato {
        margin-top: 5px;
    }

    #resultadosContrato {
        max-height: 220px;
        overflow-y: auto;
    }

    .contrato-item {
        cursor: pointer;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        padding: 7px 9px;
        margin-bottom: 5px;
        background: #fff;
        transition: .15s ease;
    }

    .contrato-item:hover {
        background: #f8f9fa;
        border-color: #adb5bd;
    }

    .contrato-item .contrato-nombre {
        font-size: 12px;
        font-weight: 600;
        color: #212529;
    }

    .contrato-item .contrato-empresa {
        font-size: 10px;
        color: #6c757d;
    }

    .contrato-item .contrato-vigencia {
        font-size: 10px;
        color: #6c757d;
    }

    #contratoSeleccionado {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 8px;
    }

    #nombreContratoSeleccionado {
        font-size: 12px;
        font-weight: 600;
    }

    #empresaContratoSeleccionado,
    #vigenciaContratoSeleccionado {
        font-size: 10px;
        color: #6c757d;
    }

    /* =========================================================
       PACIENTE
       ========================================================= */

    #cardPaciente {
        transition: opacity .2s ease;
    }

    #resultadosPaciente {
        max-height: 210px;
        overflow-y: auto;
    }

    .paciente-item {
        cursor: pointer;
    }

    #pacienteSeleccionado {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 8px;
    }

    #nombrePacienteSeleccionado {
        font-size: 12px;
        font-weight: 600;
    }

    #identificacionPacienteSeleccionado {
        font-size: 10px;
        color: #6c757d;
    }

    /* =========================================================
       REGISTRO RÁPIDO DE PACIENTE
       ========================================================= */

    #registroPacienteRapido {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 8px;
        margin-top: 7px;
    }

    #registroPacienteRapido .titulo-registro {
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    #mensajeRegistroPaciente {
        font-size: 10px;
        margin-top: 5px;
    }

    /* =========================================================
       EXÁMENES
       ========================================================= */

    #cardExamenes {
        transition: opacity .2s ease;
    }

    #resultadosProcedimiento {
        max-height: 340px;
        overflow-y: auto;
    }

    .procedimiento-item {
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        padding: 6px 8px;
        margin-bottom: 5px;
        background: #fff;
    }

    .procedimiento-item:hover {
        background: #f8f9fa;
    }

    .procedimiento-codigo {
        font-size: 10px;
        color: #6c757d;
    }

    .procedimiento-nombre {
        font-size: 11px;
        font-weight: 600;
        line-height: 1.25;
    }

    .procedimiento-precio {
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    #contenedorExamenesSeleccionados {
        max-height: 340px;
        overflow-y: auto;
    }

    #examenesSeleccionados td {
        font-size: 11px;
    }

    .cantidad-examen {
        width: 55px;
        font-size: 11px !important;
        min-height: 29px !important;
        padding: 3px 5px !important;
        text-align: center;
    }

    /* =========================================================
       TOTAL
       ========================================================= */

    .total-factura {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 8px 10px;
        margin-top: 8px;
    }

    .total-factura .total-label {
        font-size: 11px;
        color: #6c757d;
    }

    .total-factura .total-valor {
        font-size: 17px;
        font-weight: 700;
    }

    /* =========================================================
       MENSAJES
       ========================================================= */

    .factura-page .alert {
        font-size: 11px;
        padding: 7px 10px;
        margin-bottom: 10px;
    }

    .mensaje-pequeno {
        font-size: 11px;
        color: #6c757d;
    }

    /* =========================================================
       BOTONES INFERIORES
       ========================================================= */

    .acciones-factura {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 6px;
        margin-top: 10px;
    }

    .acciones-factura .btn {
        min-width: 105px;
    }

    /* =========================================================
       RESPONSIVE
       ========================================================= */

    @media (max-width: 991.98px) {

        .factura-page .page-title {
            font-size: 19px;
        }

        #resultadosProcedimiento,
        #contenedorExamenesSeleccionados {
            max-height: 280px;
        }

    }

</style>


<div class="container-fluid factura-page py-3">

    <!-- =========================================================
         ENCABEZADO
         ========================================================= -->

    <div class="d-flex justify-content-between align-items-start mb-2">

        <div>
            <div class="page-title">
                Nueva factura
            </div>

            <div class="page-subtitle">
                Seleccione contrato, paciente y exámenes.
            </div>
        </div>

        <a
            href="index.php?controller=factura&action=index"
            class="btn btn-outline-secondary btn-sm"
        >
            <i class="bi bi-arrow-left"></i>
            Volver
        </a>

    </div>


    <!-- =========================================================
         MENSAJE DE SESIÓN
         ========================================================= -->

    <?php if (!empty($_SESSION['mensaje'])): ?>

        <div
            class="alert alert-<?= e($_SESSION['tipo_mensaje'] ?? 'info') ?> alert-dismissible fade show"
            role="alert"
        >

            <?= e($_SESSION['mensaje']) ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Cerrar"
            ></button>

        </div>

        <?php
        unset(
            $_SESSION['mensaje'],
            $_SESSION['tipo_mensaje']
        );
        ?>

    <?php endif; ?>


    <!-- =========================================================
         FORMULARIO
         ========================================================= -->

    <form
        method="POST"
        action="index.php?controller=factura&action=guardar"
        id="formFactura"
    >

        <!-- =====================================================
             FILA SUPERIOR
             CONTRATO | PACIENTE
             ===================================================== -->

        <div class="row g-2">

            <!-- =================================================
                 CONTRATO
                 ================================================= -->

            <div class="col-lg-6">

                <div class="card h-100">

                    <div class="card-header">

                        <h6>
                            <i class="bi bi-file-earmark-text me-1"></i>
                            Contrato
                        </h6>

                    </div>

                    <div class="card-body">

                        <input
                            type="text"
                            class="form-control"
                            id="buscarContrato"
                            placeholder="Buscar contrato, empresa o sigla..."
                            autocomplete="off"
                        >

                        <div class="form-text">
                            Contratos activos de la vigencia actual.
                        </div>


                        <!-- RESULTADOS -->

                        <div
                            id="contenedorResultadosContrato"
                            class="mt-2"
                        >

                            <div
                                id="cantidadContratosEncontrados"
                                class="mensaje-pequeno mb-1"
                            ></div>

                            <div id="resultadosContrato"></div>

                            <div
                                id="sinResultadosContrato"
                                class="text-muted text-center py-2"
                                style="display:none;"
                            >
                                No se encontraron contratos.
                            </div>

                        </div>


                        <!-- CONTRATO SELECCIONADO -->

                        <div
                            id="contratoSeleccionado"
                            style="display:none;"
                            class="mt-2"
                        >

                            <div class="d-flex justify-content-between align-items-start">

                                <div>

                                    <div id="nombreContratoSeleccionado"></div>

                                    <div id="empresaContratoSeleccionado"></div>

                                    <div id="vigenciaContratoSeleccionado"></div>

                                </div>

                                <button
                                    type="button"
                                    class="btn btn-outline-secondary btn-sm"
                                    id="btnCambiarContrato"
                                >
                                    Cambiar
                                </button>

                            </div>

                        </div>


                        <!-- INFORMACIÓN OCULTA DEL CONTRATO
                             Se conserva para compatibilidad -->

                        <div
                            id="informacionContrato"
                            style="display:none;"
                        >

                            <span id="empresaContrato"></span>
                            <span id="inicioContrato"></span>
                            <span id="finContrato"></span>

                        </div>


                        <input
                            type="hidden"
                            name="contratoId"
                            id="contratoId"
                            value=""
                        >

                    </div>

                </div>

            </div>


            <!-- =================================================
                 PACIENTE
                 ================================================= -->

            <div class="col-lg-6">

                <div
                    class="card h-100"
                    id="cardPaciente"
                    style="opacity:.55;"
                >

                    <div class="card-header">

                        <h6>
                            <i class="bi bi-person me-1"></i>
                            Paciente
                        </h6>

                    </div>

                    <div class="card-body">

                        <div
                            id="mensajeContrato"
                            class="mensaje-pequeno"
                        >
                            Primero seleccione un contrato.
                        </div>


                        <div
                            id="bloquePaciente"
                            style="display:none;"
                        >

                            <input
                                type="text"
                                class="form-control"
                                id="buscarPaciente"
                                placeholder="Documento, nombre o teléfono..."
                                autocomplete="off"
                            >

                            <div class="form-text">
                                Escriba al menos 2 caracteres.
                            </div>


                            <!-- RESULTADOS PACIENTE -->

                            <div
                                id="contenedorResultadosPaciente"
                                class="mt-2"
                            >

                                <div class="table-responsive">

                                    <table class="table table-sm table-hover">

                                        <tbody id="resultadosPaciente"></tbody>

                                    </table>

                                </div>

                            </div>


                            <!-- REGISTRO RÁPIDO PACIENTE -->

                            <div
                                id="registroPacienteRapido"
                                style="display:none;"
                            >

                                <div class="titulo-registro">
                                    <i class="bi bi-person-plus me-1"></i>
                                    Registrar nuevo paciente
                                </div>

                                <div class="row g-1">

                                    <div class="col-md-4">

                                        <label for="nuevoPacienteIdentificacion">
                                            Documento
                                        </label>

                                        <input
                                            type="text"
                                            class="form-control"
                                            id="nuevoPacienteIdentificacion"
                                            autocomplete="off"
                                        >

                                    </div>

                                    <div class="col-md-5">

                                        <label for="nuevoPacienteNombres">
                                            Nombre completo
                                        </label>

                                        <input
                                            type="text"
                                            class="form-control"
                                            id="nuevoPacienteNombres"
                                            autocomplete="off"
                                        >

                                    </div>

                                    <div class="col-md-3">

                                        <label for="nuevoPacienteTelefono">
                                            Teléfono
                                        </label>

                                        <input
                                            type="text"
                                            class="form-control"
                                            id="nuevoPacienteTelefono"
                                            autocomplete="off"
                                        >

                                    </div>

                                </div>

                                <div class="d-flex justify-content-end align-items-center mt-2 gap-2">

                                    <div
                                        id="mensajeRegistroPaciente"
                                        class="me-auto"
                                    ></div>

                                    <button
                                        type="button"
                                        class="btn btn-outline-secondary btn-sm"
                                        id="btnCancelarRegistroPaciente"
                                    >
                                        Cancelar
                                    </button>

                                    <button
                                        type="button"
                                        class="btn btn-primary btn-sm"
                                        id="btnCrearPaciente"
                                    >
                                        <i class="bi bi-person-plus me-1"></i>
                                        Registrar paciente
                                    </button>

                                </div>

                            </div>


                            <!-- PACIENTE SELECCIONADO -->

                            <div
                                id="pacienteSeleccionado"
                                style="display:none;"
                                class="mt-2"
                            >

                                <div class="d-flex justify-content-between align-items-start">

                                    <div>

                                        <div id="nombrePacienteSeleccionado"></div>

                                        <div id="identificacionPacienteSeleccionado"></div>

                                    </div>

                                    <button
                                        type="button"
                                        class="btn btn-outline-secondary btn-sm"
                                        id="btnCambiarPaciente"
                                    >
                                        Cambiar
                                    </button>

                                </div>

                            </div>


                            <input
                                type="hidden"
                                name="pacienteId"
                                id="pacienteId"
                                value=""
                            >

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- =====================================================
             FILA INFERIOR
             EXÁMENES DISPONIBLES | EXÁMENES FACTURA
             ===================================================== -->

        <div class="row g-2 mt-1">

            <!-- =================================================
                 EXÁMENES DISPONIBLES
                 ================================================= -->

            <div class="col-lg-6">

                <div
                    class="card"
                    id="cardExamenes"
                    style="opacity:.55;"
                >

                    <div class="card-header">

                        <div class="d-flex justify-content-between align-items-center">

                            <h6>
                                <i class="bi bi-search me-1"></i>
                                Exámenes disponibles
                            </h6>

                            <span
                                id="cantidadProcedimientos"
                                class="badge text-bg-secondary"
                            >
                                0
                            </span>

                        </div>

                    </div>

                    <div class="card-body">

                        <div
                            id="mensajeExamenes"
                            class="mensaje-pequeno"
                        >
                            Primero seleccione un contrato y un paciente.
                        </div>


                        <div
                            id="bloqueExamenes"
                            style="display:none;"
                        >

                            <input
                                type="text"
                                class="form-control"
                                id="buscarProcedimiento"
                                placeholder="Buscar por CUPS o nombre del examen..."
                                autocomplete="off"
                            >

                            <div class="form-text">
                                Solo se muestran procedimientos asociados al contrato.
                            </div>


                            <div
                                id="resultadosProcedimiento"
                                class="mt-2"
                            ></div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- =================================================
                 EXÁMENES SELECCIONADOS
                 ================================================= -->

            <div class="col-lg-6">

                <div class="card">

                    <div class="card-header">

                        <div class="d-flex justify-content-between align-items-center">

                            <h6>
                                <i class="bi bi-cart-check me-1"></i>
                                Exámenes de la factura
                            </h6>

                            <span
                                id="cantidadExamenesSeleccionados"
                                class="badge text-bg-secondary"
                            >
                                0
                            </span>

                        </div>

                    </div>

                    <div class="card-body">

                        <div
                            id="sinExamenesSeleccionados"
                            class="text-center text-muted py-4"
                        >
                            No hay exámenes agregados.
                        </div>


                        <div
                            id="contenedorExamenesSeleccionados"
                            style="display:none;"
                        >

                            <div class="table-responsive">

                                <table class="table table-sm align-middle">

                                    <thead>

                                        <tr>

                                            <th>
                                                CUPS / Examen
                                            </th>

                                            <th
                                                class="text-center"
                                                style="width:70px;"
                                            >
                                                Cant.
                                            </th>

                                            <th
                                                class="text-end"
                                                style="width:95px;"
                                            >
                                                Precio
                                            </th>

                                            <th
                                                class="text-end"
                                                style="width:100px;"
                                            >
                                                Subtotal
                                            </th>

                                            <th
                                                style="width:35px;"
                                            ></th>

                                        </tr>

                                    </thead>

                                    <tbody id="examenesSeleccionados"></tbody>

                                </table>

                            </div>

                        </div>


                        <!-- CAMPOS OCULTOS -->

                        <div id="camposExamenes"></div>


                        <!-- TOTAL -->

                        <div class="total-factura">

                            <div class="d-flex justify-content-between align-items-center">

                                <div>

                                    <div class="total-label">
                                        Total de exámenes
                                    </div>

                                    <div>
                                        <span id="totalCantidadExamenes">
                                            0
                                        </span>
                                    </div>

                                </div>

                                <div class="text-end">

                                    <div class="total-label">
                                        Total factura
                                    </div>

                                    <div
                                        class="total-valor"
                                        id="valorTotalFactura"
                                    >
                                        $0
                                    </div>

                                    <input
                                        type="hidden"
                                        id="totalFactura"
                                        value="0"
                                    >

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- =====================================================
             ACCIONES
             ===================================================== -->

        <div class="acciones-factura">

            <div
                id="mensajeBoton"
                class="mensaje-pequeno me-auto"
            >
                Seleccione contrato, paciente y al menos un examen.
            </div>

            <a
                href="index.php?controller=factura&action=index"
                class="btn btn-outline-secondary"
            >
                Cancelar
            </a>

            <button
                type="submit"
                class="btn btn-primary"
                id="btnGenerarFactura"
                disabled
            >
                <i class="bi bi-check2-circle me-1"></i>
                Crear factura
            </button>

        </div>

    </form>

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

    /* =========================================================
       DATOS
       ========================================================= */

    const contratos = <?= json_encode(
        $contratos ?? [],
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES |
        JSON_HEX_TAG |
        JSON_HEX_APOS |
        JSON_HEX_AMP |
        JSON_HEX_QUOT
    ) ?>;


    /* =========================================================
       ELEMENTOS CONTRATO
       ========================================================= */

    const buscarContrato =
        document.getElementById('buscarContrato');

    const resultadosContrato =
        document.getElementById('resultadosContrato');

    const cantidadContratosEncontrados =
        document.getElementById('cantidadContratosEncontrados');

    const sinResultadosContrato =
        document.getElementById('sinResultadosContrato');

    const contratoSeleccionado =
        document.getElementById('contratoSeleccionado');

    const nombreContratoSeleccionado =
        document.getElementById('nombreContratoSeleccionado');

    const empresaContratoSeleccionado =
        document.getElementById('empresaContratoSeleccionado');

    const vigenciaContratoSeleccionado =
        document.getElementById('vigenciaContratoSeleccionado');

    const btnCambiarContrato =
        document.getElementById('btnCambiarContrato');

    const contratoId =
        document.getElementById('contratoId');


    /* =========================================================
       ELEMENTOS PACIENTE
       ========================================================= */

    const cardPaciente =
        document.getElementById('cardPaciente');

    const mensajeContrato =
        document.getElementById('mensajeContrato');

    const bloquePaciente =
        document.getElementById('bloquePaciente');

    const buscarPaciente =
        document.getElementById('buscarPaciente');

    const resultadosPaciente =
        document.getElementById('resultadosPaciente');

    const pacienteSeleccionado =
        document.getElementById('pacienteSeleccionado');

    const nombrePacienteSeleccionado =
        document.getElementById('nombrePacienteSeleccionado');

    const identificacionPacienteSeleccionado =
        document.getElementById('identificacionPacienteSeleccionado');

    const btnCambiarPaciente =
        document.getElementById('btnCambiarPaciente');

    const pacienteId =
        document.getElementById('pacienteId');


    /* =========================================================
       ELEMENTOS REGISTRO RÁPIDO PACIENTE
       ========================================================= */

    const registroPacienteRapido =
        document.getElementById('registroPacienteRapido');

    const nuevoPacienteIdentificacion =
        document.getElementById('nuevoPacienteIdentificacion');

    const nuevoPacienteNombres =
        document.getElementById('nuevoPacienteNombres');

    const nuevoPacienteTelefono =
        document.getElementById('nuevoPacienteTelefono');

    const btnCrearPaciente =
        document.getElementById('btnCrearPaciente');

    const btnCancelarRegistroPaciente =
        document.getElementById('btnCancelarRegistroPaciente');

    const mensajeRegistroPaciente =
        document.getElementById('mensajeRegistroPaciente');


    /* =========================================================
       ELEMENTOS EXÁMENES
       ========================================================= */

    const cardExamenes =
        document.getElementById('cardExamenes');

    const mensajeExamenes =
        document.getElementById('mensajeExamenes');

    const bloqueExamenes =
        document.getElementById('bloqueExamenes');

    const buscarProcedimiento =
        document.getElementById('buscarProcedimiento');

    const resultadosProcedimiento =
        document.getElementById('resultadosProcedimiento');

    const cantidadProcedimientos =
        document.getElementById('cantidadProcedimientos');

    const cantidadExamenesSeleccionados =
        document.getElementById('cantidadExamenesSeleccionados');

    const sinExamenesSeleccionados =
        document.getElementById('sinExamenesSeleccionados');

    const contenedorExamenesSeleccionados =
        document.getElementById('contenedorExamenesSeleccionados');

    const examenesSeleccionados =
        document.getElementById('examenesSeleccionados');

    const camposExamenes =
        document.getElementById('camposExamenes');

    const totalCantidadExamenes =
        document.getElementById('totalCantidadExamenes');

    const valorTotalFactura =
        document.getElementById('valorTotalFactura');

    const totalFactura =
        document.getElementById('totalFactura');

    const btnGenerarFactura =
        document.getElementById('btnGenerarFactura');

    const mensajeBoton =
        document.getElementById('mensajeBoton');


    /* =========================================================
       VARIABLES
       ========================================================= */

    let temporizadorBusquedaPaciente = null;

    let temporizadorBusquedaProcedimiento = null;

    let procedimientosDisponibles = [];

    let examenesSeleccionadosData = {};


    /* =========================================================
       BUSCAR CONTRATOS
       ========================================================= */

    buscarContrato.addEventListener('input', function () {

        const texto =
            normalizarTexto(this.value);

        if (texto.length === 0) {

            mostrarContratos([]);

            cantidadContratosEncontrados.textContent = '';

            sinResultadosContrato.style.display = 'none';

            return;
        }


        const lista =
            contratos.filter(function (contrato) {

                const nombre =
                    normalizarTexto(
                        contrato.nombre ?? ''
                    );

                const empresa =
                    normalizarTexto(
                        contrato.empresa_nombre ?? ''
                    );

                const sigla =
                    normalizarTexto(
                        contrato.empresa_sigla ?? ''
                    );

                return (
                    nombre.includes(texto) ||
                    empresa.includes(texto) ||
                    sigla.includes(texto)
                );

            });


        mostrarContratos(lista);

    });


    /* =========================================================
       MOSTRAR CONTRATOS
       ========================================================= */

    function mostrarContratos(lista) {

        resultadosContrato.innerHTML = '';

        if (!lista.length) {

            cantidadContratosEncontrados.textContent = '';

            sinResultadosContrato.style.display =
                buscarContrato.value.trim()
                    ? 'block'
                    : 'none';

            return;
        }


        sinResultadosContrato.style.display = 'none';


        const cantidadMostrar =
            Math.min(lista.length, 30);


        cantidadContratosEncontrados.textContent =
            cantidadMostrar +
            (
                lista.length === 1
                    ? ' contrato encontrado'
                    : ' contratos encontrados'
            );


        lista
            .slice(0, 30)
            .forEach(function (contrato) {

                const id =
                    contrato.id_contrato ??
                    contrato.id ??
                    contrato.contratoId ??
                    0;

                const nombre =
                    contrato.nombre ??
                    contrato.contrato_nombre ??
                    'Contrato';


                const empresa =
                    contrato.empresa_nombre ??
                    contrato.empresa ??
                    '';


                const sigla =
                    contrato.empresa_sigla ??
                    '';


                const inicio =
                    contrato.fecha_inicio ??
                    contrato.inicio ??
                    contrato.inicio_vigencia ??
                    '';


                const fin =
                    contrato.fecha_fin ??
                    contrato.fin ??
                    contrato.fin_vigencia ??
                    '';


                const div =
                    document.createElement('div');

                div.className =
                    'contrato-item';


                div.innerHTML = `

                    <div class="d-flex justify-content-between align-items-start">

                        <div class="flex-grow-1">

                            <div class="contrato-nombre">
                                ${escapeHtml(nombre)}
                            </div>

                            <div class="contrato-empresa">
                                ${escapeHtml(
                                    sigla
                                        ? sigla + ' - ' + empresa
                                        : empresa
                                )}
                            </div>

                            <div class="contrato-vigencia">
                                Vigencia:
                                ${formatearFecha(inicio)}
                                -
                                ${formatearFecha(fin)}
                            </div>

                        </div>

                        <button
                            type="button"
                            class="btn btn-primary btn-sm ms-2"
                        >
                            Seleccionar
                        </button>

                    </div>

                `;


                div
                    .querySelector('button')
                    .addEventListener(
                        'click',
                        function () {

                            seleccionarContrato(
                                id
                            );

                        }
                    );


                div.addEventListener(
                    'dblclick',
                    function () {

                        seleccionarContrato(
                            id
                        );

                    }
                );


                resultadosContrato.appendChild(
                    div
                );

            });

    }


    /* =========================================================
       SELECCIONAR CONTRATO
       ========================================================= */

    function seleccionarContrato(id) {

        const contrato =
            contratos.find(function (item) {

                const itemId =
                    item.id_contrato ??
                    item.id ??
                    item.contratoId ??
                    0;

                return String(itemId) === String(id);

            });


        if (!contrato) {
            return;
        }


        contratoId.value = id;


        const nombre =
            contrato.nombre ??
            contrato.contrato_nombre ??
            'Contrato';


        const empresa =
            contrato.empresa_nombre ??
            contrato.empresa ??
            '';


        const sigla =
            contrato.empresa_sigla ??
            '';


        const inicio =
            contrato.fecha_inicio ??
            contrato.inicio ??
            contrato.inicio_vigencia ??
            '';


        const fin =
            contrato.fecha_fin ??
            contrato.fin ??
            contrato.fin_vigencia ??
            '';


        nombreContratoSeleccionado.textContent =
            nombre;


        empresaContratoSeleccionado.textContent =
            sigla
                ? sigla + ' - ' + empresa
                : empresa;


        vigenciaContratoSeleccionado.textContent =
            'Vigencia: ' +
            formatearFecha(inicio) +
            ' - ' +
            formatearFecha(fin);


        contratoSeleccionado.style.display =
            'block';


        resultadosContrato.innerHTML = '';

        cantidadContratosEncontrados.textContent = '';

        sinResultadosContrato.style.display =
            'none';


        buscarContrato.value =
            '';


        /* =====================================================
           HABILITAR PACIENTE
           ===================================================== */

        cardPaciente.style.opacity = '1';

        mensajeContrato.style.display =
            'none';

        bloquePaciente.style.display =
            'block';


        limpiarPaciente();


        /* =====================================================
           LIMPIAR EXÁMENES
           ===================================================== */

        limpiarExamenes();


        bloqueExamenes.style.display =
            'none';

        mensajeExamenes.style.display =
            'block';

        mensajeExamenes.textContent =
            'Seleccione un paciente para cargar los exámenes.';

        cardExamenes.style.opacity =
            '.55';


        actualizarMensajeBoton();


        setTimeout(function () {

            buscarPaciente.focus();

        }, 100);

    }


    /* =========================================================
       CAMBIAR CONTRATO
       ========================================================= */

    btnCambiarContrato.addEventListener(
        'click',
        function () {

            contratoId.value = '';

            contratoSeleccionado.style.display =
                'none';

            buscarContrato.value =
                '';

            resultadosContrato.innerHTML =
                '';

            cantidadContratosEncontrados.textContent =
                '';

            sinResultadosContrato.style.display =
                'none';


            limpiarPaciente();

            cardPaciente.style.opacity =
                '.55';

            mensajeContrato.style.display =
                'block';

            mensajeContrato.textContent =
                'Primero seleccione un contrato.';


            limpiarExamenes();

            bloqueExamenes.style.display =
                'none';

            mensajeExamenes.style.display =
                'block';

            mensajeExamenes.textContent =
                'Primero seleccione un contrato y un paciente.';

            cardExamenes.style.opacity =
                '.55';


            actualizarMensajeBoton();

            buscarContrato.focus();

        }
    );


    /* =========================================================
       BUSCAR PACIENTES
       ========================================================= */

    buscarPaciente.addEventListener(
        'input',
        function () {

            clearTimeout(
                temporizadorBusquedaPaciente
            );


            const texto =
                this.value.trim();


            ocultarRegistroPaciente();


            if (texto.length < 2) {

                resultadosPaciente.innerHTML =
                    '';

                return;
            }


            temporizadorBusquedaPaciente =
                setTimeout(
                    function () {

                        buscarPacientes(
                            texto
                        );

                    },
                    300
                );

        }
    );


    /* =========================================================
       CONSULTAR PACIENTES
       ========================================================= */

    function buscarPacientes(texto) {

        resultadosPaciente.innerHTML = `

            <tr>

                <td class="text-muted">
                    <i class="bi bi-search"></i>
                    Buscando pacientes...
                </td>

            </tr>

        `;


        fetch(
            'index.php?controller=factura&action=buscarPacientes&buscar=' +
            encodeURIComponent(texto)
        )

        .then(function (response) {

            return response.json();

        })

        .then(function (data) {

            if (!data.ok) {

                resultadosPaciente.innerHTML = `

                    <tr>

                        <td class="text-danger">
                            ${escapeHtml(
                                data.mensaje ||
                                'No fue posible consultar los pacientes.'
                            )}
                        </td>

                    </tr>

                `;

                return;
            }


            mostrarPacientes(
                data.pacientes || []
            );

        })

        .catch(function () {

            resultadosPaciente.innerHTML = `

                <tr>

                    <td class="text-danger">
                        No fue posible consultar los pacientes.
                    </td>

                </tr>

            `;

        });

    }


    /* =========================================================
       MOSTRAR PACIENTES
       ========================================================= */

    function mostrarPacientes(pacientes) {

        resultadosPaciente.innerHTML =
            '';


        if (!pacientes.length) {

            const textoBusqueda =
                buscarPaciente.value.trim();


            resultadosPaciente.innerHTML = `

                <tr>

                    <td class="text-muted">

                        <div class="py-1">

                            <i class="bi bi-person-x me-1"></i>

                            No se encontró el paciente.

                        </div>

                        <div class="small text-muted">
                            Verifique el documento, nombre o teléfono.
                        </div>

                    </td>

                </tr>

            `;


            mostrarRegistroPaciente(
                textoBusqueda
            );


            return;
        }


        ocultarRegistroPaciente();


        pacientes.forEach(function (paciente) {

            const id =
                paciente.id_paciente ??
                paciente.id ??
                paciente.pacienteId ??
                0;


            const nombre =
                paciente.nombre ??
                paciente.nombre_completo ??
                paciente.nombres ??
                '';


            const identificacion =
                paciente.documento ??
                paciente.identificacion ??
                paciente.numero_documento ??
                '';


            const telefono =
                paciente.telefono ??
                '';


            const tr =
                document.createElement('tr');


            tr.className =
                'paciente-item';


            tr.innerHTML = `

                <td>

                    <div class="fw-semibold">
                        ${escapeHtml(nombre)}
                    </div>

                    <div class="text-muted">

                        ${escapeHtml(identificacion)}

                        ${
                            telefono
                                ? ' · ' +
                                  escapeHtml(telefono)
                                : ''
                        }

                    </div>

                </td>

                <td
                    class="text-end"
                    style="width:90px;"
                >

                    <button
                        type="button"
                        class="btn btn-outline-primary btn-sm"
                    >
                        Seleccionar
                    </button>

                </td>

            `;


            tr
                .querySelector('button')
                .addEventListener(
                    'click',
                    function () {

                        seleccionarPaciente(
                            id,
                            nombre,
                            identificacion
                        );

                    }
                );


            tr.addEventListener(
                'dblclick',
                function () {

                    seleccionarPaciente(
                        id,
                        nombre,
                        identificacion
                    );

                }
            );


            resultadosPaciente.appendChild(
                tr
            );

        });

    }


    /* =========================================================
       MOSTRAR REGISTRO RÁPIDO PACIENTE
       ========================================================= */

    function mostrarRegistroPaciente(textoBusqueda) {

        registroPacienteRapido.style.display =
            'block';


        mensajeRegistroPaciente.textContent =
            'Puede registrarlo sin salir de la factura.';

        mensajeRegistroPaciente.className =
            'me-auto text-muted';


        nuevoPacienteIdentificacion.value =
            /^[0-9]+$/.test(textoBusqueda)
                ? textoBusqueda
                : '';


        nuevoPacienteNombres.value =
            '';


        nuevoPacienteTelefono.value =
            '';


        setTimeout(function () {

            nuevoPacienteNombres.focus();

        }, 50);

    }


    /* =========================================================
       OCULTAR REGISTRO RÁPIDO
       ========================================================= */

    function ocultarRegistroPaciente() {

        registroPacienteRapido.style.display =
            'none';

        mensajeRegistroPaciente.textContent =
            '';

        mensajeRegistroPaciente.className =
            'me-auto';

    }


    /* =========================================================
       CANCELAR REGISTRO RÁPIDO
       ========================================================= */

    btnCancelarRegistroPaciente.addEventListener(
        'click',
        function () {

            ocultarRegistroPaciente();

            nuevoPacienteIdentificacion.value =
                '';

            nuevoPacienteNombres.value =
                '';

            nuevoPacienteTelefono.value =
                '';

        }
    );


    /* =========================================================
       CREAR PACIENTE POR AJAX
       ========================================================= */

    btnCrearPaciente.addEventListener(
        'click',
        function () {

            const identificacion =
                nuevoPacienteIdentificacion.value.trim();

            const nombres =
                nuevoPacienteNombres.value.trim();

            const telefono =
                nuevoPacienteTelefono.value.trim();


            if (!identificacion) {

                mostrarMensajeRegistro(
                    'Ingrese el documento.',
                    'danger'
                );

                nuevoPacienteIdentificacion.focus();

                return;
            }


            if (!nombres) {

                mostrarMensajeRegistro(
                    'Ingrese el nombre completo.',
                    'danger'
                );

                nuevoPacienteNombres.focus();

                return;
            }


            btnCrearPaciente.disabled =
                true;


            btnCrearPaciente.innerHTML = `

                <span
                    class="spinner-border spinner-border-sm me-1"
                    role="status"
                    aria-hidden="true"
                ></span>

                Registrando...

            `;


            mostrarMensajeRegistro(
                'Registrando paciente...',
                'text-muted'
            );


            const datos =
                new URLSearchParams();


            datos.append(
                'identificacion',
                identificacion
            );

            datos.append(
                'nombres',
                nombres
            );

            datos.append(
                'telefono',
                telefono
            );


            fetch(
                'index.php?controller=factura&action=crearPaciente',
                {
                    method: 'POST',
                    headers: {
                        'Content-Type':
                            'application/x-www-form-urlencoded; charset=UTF-8'
                    },
                    body: datos.toString()
                }
            )

            .then(function (response) {

                return response.json();

            })

            .then(function (data) {

                if (!data.ok) {

                    mostrarMensajeRegistro(
                        data.mensaje ||
                        'No fue posible registrar el paciente.',
                        'danger'
                    );

                    restaurarBotonCrearPaciente();

                    return;
                }


                const paciente =
                    data.paciente || {};


                const id =
                    paciente.id_paciente ??
                    paciente.id ??
                    0;


                const nombre =
                    paciente.nombres ??
                    paciente.nombre ??
                    paciente.nombre_completo ??
                    nombres;


                const documento =
                    paciente.identificacion ??
                    identificacion;


                if (!id) {

                    mostrarMensajeRegistro(
                        'El paciente fue creado, pero no fue posible obtener su identificación.',
                        'danger'
                    );

                    restaurarBotonCrearPaciente();

                    return;
                }


                seleccionarPaciente(
                    id,
                    nombre,
                    documento
                );


                ocultarRegistroPaciente();


                nuevoPacienteIdentificacion.value =
                    '';

                nuevoPacienteNombres.value =
                    '';

                nuevoPacienteTelefono.value =
                    '';


                restaurarBotonCrearPaciente();

            })

            .catch(function () {

                mostrarMensajeRegistro(
                    'No fue posible registrar el paciente.',
                    'danger'
                );

                restaurarBotonCrearPaciente();

            });

        }
    );


    /* =========================================================
       MENSAJE REGISTRO PACIENTE
       ========================================================= */

    function mostrarMensajeRegistro(
        mensaje,
        tipo
    ) {

        mensajeRegistroPaciente.textContent =
            mensaje;


        mensajeRegistroPaciente.className =
            'me-auto ' +
            (
                tipo === 'danger'
                    ? 'text-danger'
                    : 'text-muted'
            );

    }


    /* =========================================================
       RESTAURAR BOTÓN CREAR PACIENTE
       ========================================================= */

    function restaurarBotonCrearPaciente() {

        btnCrearPaciente.disabled =
            false;

        btnCrearPaciente.innerHTML = `

            <i class="bi bi-person-plus me-1"></i>
            Registrar paciente

        `;

    }


    /* =========================================================
       SELECCIONAR PACIENTE
       ========================================================= */

    function seleccionarPaciente(
        id,
        nombre,
        identificacion
    ) {

        pacienteId.value =
            id;


        nombrePacienteSeleccionado.textContent =
            nombre;


        identificacionPacienteSeleccionado.textContent =
            identificacion;


        pacienteSeleccionado.style.display =
            'block';


        resultadosPaciente.innerHTML =
            '';


        buscarPaciente.value =
            '';


        ocultarRegistroPaciente();


        /* =====================================================
           HABILITAR EXÁMENES
           ===================================================== */

        cardExamenes.style.opacity =
            '1';

        mensajeExamenes.style.display =
            'none';

        bloqueExamenes.style.display =
            'block';


        cargarProcedimientos();


        actualizarMensajeBoton();


        setTimeout(function () {

            buscarProcedimiento.focus();

        }, 100);

    }


    /* =========================================================
       CAMBIAR PACIENTE
       ========================================================= */

    btnCambiarPaciente.addEventListener(
        'click',
        function () {

            limpiarPaciente();


            limpiarExamenes();


            cardExamenes.style.opacity =
                '.55';

            mensajeExamenes.style.display =
                'block';

            mensajeExamenes.textContent =
                'Seleccione un paciente para cargar los exámenes.';

            bloqueExamenes.style.display =
                'none';


            actualizarMensajeBoton();


            buscarPaciente.focus();

        }
    );


    /* =========================================================
       LIMPIAR PACIENTE
       ========================================================= */

    function limpiarPaciente() {

        pacienteId.value =
            '';

        buscarPaciente.value =
            '';

        resultadosPaciente.innerHTML =
            '';

        pacienteSeleccionado.style.display =
            'none';

        ocultarRegistroPaciente();

        nuevoPacienteIdentificacion.value =
            '';

        nuevoPacienteNombres.value =
            '';

        nuevoPacienteTelefono.value =
            '';

    }


    /* =========================================================
       BUSCAR PROCEDIMIENTOS
       ========================================================= */

    buscarProcedimiento.addEventListener(
        'input',
        function () {

            clearTimeout(
                temporizadorBusquedaProcedimiento
            );


            const texto =
                this.value.trim();


            temporizadorBusquedaProcedimiento =
                setTimeout(
                    function () {

                        cargarProcedimientos(
                            texto
                        );

                    },
                    250
                );

        }
    );


    /* =========================================================
       CARGAR PROCEDIMIENTOS
       ========================================================= */

    function cargarProcedimientos(
        buscar = ''
    ) {

        if (
            !contratoId.value ||
            !pacienteId.value
        ) {
            return;
        }


        resultadosProcedimiento.innerHTML = `

            <div class="text-muted py-2">

                <i class="bi bi-hourglass-split me-1"></i>
                Cargando exámenes...

            </div>

        `;


        fetch(
            'index.php?controller=factura&action=procedimientos&id_contrato=' +
            encodeURIComponent(
                contratoId.value
            ) +
            '&buscar=' +
            encodeURIComponent(
                buscar
            )
        )

        .then(function (response) {

            return response.json();

        })

        .then(function (data) {

            if (!data.ok) {

                procedimientosDisponibles =
                    [];


                resultadosProcedimiento.innerHTML = `

                    <div class="text-danger py-2">

                        ${escapeHtml(
                            data.mensaje ||
                            'No fue posible consultar los exámenes.'
                        )}

                    </div>

                `;


                cantidadProcedimientos.textContent =
                    '0';


                return;
            }


            procedimientosDisponibles =
                data.procedimientos || [];


            mostrarProcedimientos(
                procedimientosDisponibles
            );

        })

        .catch(function () {

            procedimientosDisponibles =
                [];


            resultadosProcedimiento.innerHTML = `

                <div class="text-danger py-2">

                    No fue posible consultar los exámenes.

                </div>

            `;


            cantidadProcedimientos.textContent =
                '0';

        });

    }


    /* =========================================================
       MOSTRAR PROCEDIMIENTOS
       ========================================================= */

    function mostrarProcedimientos(
        lista
    ) {

        resultadosProcedimiento.innerHTML =
            '';


        cantidadProcedimientos.textContent =
            lista.length;


        if (!lista.length) {

            resultadosProcedimiento.innerHTML = `

                <div class="text-muted text-center py-3">

                    <i class="bi bi-search me-1"></i>

                    No se encontraron exámenes.

                </div>

            `;

            return;
        }


        lista.forEach(function (procedimiento) {

            const id =
                procedimiento.id_procedimiento ??
                procedimiento.procedimientoId ??
                procedimiento.id ??
                0;


            const cups =
                procedimiento.cups_codigo ??
                procedimiento.codigo ??
                procedimiento.cups ??
                '';


            const nombre =
                procedimiento.cups_nombre ??
                procedimiento.nombre ??
                procedimiento.procedimiento_nombre ??
                '';


            /*
             * IMPORTANTE:
             * El precio correcto para facturación es
             * acuerdos.precio.
             *
             * El modelo lo entrega ahora como
             * precio_acuerdo.
             *
             * Se mantienen los demás nombres como
             * compatibilidad con respuestas anteriores.
             */

            const precio =
                Number(
                    procedimiento.precio_acuerdo ??
                    procedimiento.precio_contrato ??
                    procedimiento.precio ??
                    procedimiento.valor ??
                    0
                );


            const seleccionado =
                examenesSeleccionadosData[id];


            const div =
                document.createElement('div');


            div.className =
                'procedimiento-item';


            div.innerHTML = `

                <div class="d-flex justify-content-between align-items-center">

                    <div class="flex-grow-1 pe-2">

                        <div class="procedimiento-codigo">

                            CUPS:
                            ${escapeHtml(cups)}

                        </div>

                        <div class="procedimiento-nombre">

                            ${escapeHtml(nombre)}

                        </div>

                        <div class="procedimiento-precio">

                            ${formatearMoneda(precio)}

                        </div>

                    </div>

                    <div>

                        <button
                            type="button"
                            class="${
                                seleccionado
                                    ? 'btn-success'
                                    : 'btn-outline-primary'
                            } btn btn-sm"
                            data-id="${id}"
                        >

                            <i class="bi ${
                                seleccionado
                                    ? 'bi-check2'
                                    : 'bi-plus'
                            }"></i>

                            ${
                                seleccionado
                                    ? 'Agregado'
                                    : 'Agregar'
                            }

                        </button>

                    </div>

                </div>

            `;


            div
                .querySelector('button')
                .addEventListener(
                    'click',
                    function () {

                        agregarExamenSeleccionado(
                            procedimiento
                        );

                    }
                );


            resultadosProcedimiento.appendChild(
                div
            );

        });

    }


    /* =========================================================
       AGREGAR EXAMEN
       ========================================================= */

    function agregarExamenSeleccionado(
        procedimiento
    ) {

        const id =
            procedimiento.id_procedimiento ??
            procedimiento.procedimientoId ??
            procedimiento.id ??
            0;


        if (!id) {
            return;
        }


        if (
            examenesSeleccionadosData[id]
        ) {

            examenesSeleccionadosData[id].cantidad++;

        } else {

            examenesSeleccionadosData[id] = {

                procedimientoId:
                    id,

                cups:
                    procedimiento.cups_codigo ??
                    procedimiento.codigo ??
                    procedimiento.cups ??
                    '',

                nombre:
                    procedimiento.cups_nombre ??
                    procedimiento.nombre ??
                    procedimiento.procedimiento_nombre ??
                    '',

                /*
                 * El precio mostrado y calculado corresponde
                 * al precio definido en acuerdos.precio.
                 */

                precio:
                    Number(
                        procedimiento.precio_acuerdo ??
                        procedimiento.precio_contrato ??
                        procedimiento.precio ??
                        procedimiento.valor ??
                        0
                    ),

                cantidad:
                    1

            };

        }


        renderizarExamenesSeleccionados();


        actualizarProcedimientosDisponibles();

        actualizarMensajeBoton();

    }


    /* =========================================================
       ACTUALIZAR LISTADO DISPONIBLE
       ========================================================= */

    function actualizarProcedimientosDisponibles() {

        mostrarProcedimientos(
            procedimientosDisponibles
        );

    }


    /* =========================================================
       RENDERIZAR EXÁMENES SELECCIONADOS
       ========================================================= */

    function renderizarExamenesSeleccionados() {

        examenesSeleccionados.innerHTML =
            '';

        camposExamenes.innerHTML =
            '';


        const lista =
            Object.values(
                examenesSeleccionadosData
            );


        cantidadExamenesSeleccionados.textContent =
            lista.length;


        if (!lista.length) {

            sinExamenesSeleccionados.style.display =
                'block';

            contenedorExamenesSeleccionados.style.display =
                'none';

            actualizarTotal();

            return;
        }


        sinExamenesSeleccionados.style.display =
            'none';

        contenedorExamenesSeleccionados.style.display =
            'block';


        lista.forEach(
            function (examen, indice) {

                const subtotal =
                    Number(examen.precio) *
                    Number(examen.cantidad);


                const tr =
                    document.createElement('tr');


                tr.innerHTML = `

                    <td>

                        <div class="fw-semibold">
                            ${escapeHtml(examen.nombre)}
                        </div>

                        <div class="text-muted">
                            CUPS: ${escapeHtml(examen.cups)}
                        </div>

                    </td>

                    <td class="text-center">

                        <input
                            type="number"
                            class="form-control form-control-sm cantidad-examen"
                            min="1"
                            max="999"
                            value="${examen.cantidad}"
                            data-id="${examen.procedimientoId}"
                        >

                    </td>

                    <td class="text-end">

                        ${formatearMoneda(examen.precio)}

                    </td>

                    <td class="text-end fw-semibold">

                        ${formatearMoneda(subtotal)}

                    </td>

                    <td class="text-end">

                        <button
                            type="button"
                            class="btn btn-outline-danger btn-sm btn-eliminar-examen"
                            data-id="${examen.procedimientoId}"
                            title="Eliminar"
                        >

                            <i class="bi bi-x-lg"></i>

                        </button>

                    </td>

                `;


                const inputCantidad =
                    tr.querySelector(
                        '.cantidad-examen'
                    );


                inputCantidad.addEventListener(
                    'change',
                    function () {

                        let cantidad =
                            parseInt(
                                this.value,
                                10
                            );


                        if (
                            isNaN(cantidad) ||
                            cantidad < 1
                        ) {

                            cantidad = 1;

                        }


                        if (cantidad > 999) {

                            cantidad = 999;

                        }


                        examenesSeleccionadosData[
                            examen.procedimientoId
                        ].cantidad =
                            cantidad;


                        renderizarExamenesSeleccionados();

                        actualizarProcedimientosDisponibles();

                    }
                );


                const btnEliminar =
                    tr.querySelector(
                        '.btn-eliminar-examen'
                    );


                btnEliminar.addEventListener(
                    'click',
                    function () {

                        delete examenesSeleccionadosData[
                            examen.procedimientoId
                        ];


                        renderizarExamenesSeleccionados();

                        actualizarProcedimientosDisponibles();

                        actualizarMensajeBoton();

                    }
                );


                examenesSeleccionados.appendChild(
                    tr
                );


                camposExamenes.innerHTML += `

                    <input
                        type="hidden"
                        name="examenes[${indice}][procedimientoId]"
                        value="${examen.procedimientoId}"
                    >

                    <input
                        type="hidden"
                        name="examenes[${indice}][cantidad]"
                        value="${examen.cantidad}"
                    >

                `;

            }
        );


        actualizarTotal();

    }


    /* =========================================================
       ACTUALIZAR TOTAL
       ========================================================= */

    function actualizarTotal() {

        let cantidadTotal =
            0;

        let total =
            0;


        Object.values(
            examenesSeleccionadosData
        ).forEach(
            function (examen) {

                const cantidad =
                    Number(
                        examen.cantidad
                    );


                const precio =
                    Number(
                        examen.precio
                    );


                cantidadTotal +=
                    cantidad;


                total +=
                    cantidad *
                    precio;

            }
        );


        totalCantidadExamenes.textContent =
            cantidadTotal;


        valorTotalFactura.textContent =
            formatearMoneda(total);


        totalFactura.value =
            total;

    }


    /* =========================================================
       LIMPIAR EXÁMENES
       ========================================================= */

    function limpiarExamenes() {

        examenesSeleccionadosData =
            {};

        procedimientosDisponibles =
            [];


        buscarProcedimiento.value =
            '';

        resultadosProcedimiento.innerHTML =
            '';


        cantidadProcedimientos.textContent =
            '0';


        renderizarExamenesSeleccionados();


        actualizarMensajeBoton();

    }


    /* =========================================================
       ACTUALIZAR BOTÓN FINAL
       ========================================================= */

    function actualizarMensajeBoton() {

        const tieneContrato =
            contratoId.value !== '';


        const tienePaciente =
            pacienteId.value !== '';


        const tieneExamenes =
            Object.keys(
                examenesSeleccionadosData
            ).length > 0;


        btnGenerarFactura.disabled =
            !(
                tieneContrato &&
                tienePaciente &&
                tieneExamenes
            );


        if (
            tieneContrato &&
            tienePaciente &&
            tieneExamenes
        ) {

            mensajeBoton.textContent =
                'Todo listo para crear la factura.';

        } else if (!tieneContrato) {

            mensajeBoton.textContent =
                'Seleccione un contrato.';

        } else if (!tienePaciente) {

            mensajeBoton.textContent =
                'Seleccione un paciente.';

        } else {

            mensajeBoton.textContent =
                'Agregue al menos un examen.';

        }

    }


    /* =========================================================
       VALIDAR ENVÍO
       ========================================================= */

    document
        .getElementById('formFactura')
        .addEventListener(
            'submit',
            function (event) {

                if (
                    !contratoId.value
                ) {

                    event.preventDefault();

                    alert(
                        'Debe seleccionar un contrato.'
                    );

                    return;
                }


                if (
                    !pacienteId.value
                ) {

                    event.preventDefault();

                    alert(
                        'Debe seleccionar un paciente.'
                    );

                    return;
                }


                if (
                    Object.keys(
                        examenesSeleccionadosData
                    ).length === 0
                ) {

                    event.preventDefault();

                    alert(
                        'Debe seleccionar al menos un examen.'
                    );

                    return;
                }


                /*
                 * Se vuelven a generar los campos ocultos
                 * antes de enviar.
                 */

                renderizarExamenesSeleccionados();


                btnGenerarFactura.disabled =
                    true;


                btnGenerarFactura.innerHTML = `

                    <span
                        class="spinner-border spinner-border-sm me-1"
                        role="status"
                        aria-hidden="true"
                    ></span>

                    Creando...

                `;

            }
        );


    /* =========================================================
       FORMATEAR MONEDA
       ========================================================= */

    function formatearMoneda(valor) {

        const numero =
            Number(valor) || 0;


        return numero.toLocaleString(
            'es-CO',
            {
                style: 'currency',
                currency: 'COP',
                maximumFractionDigits: 0
            }
        );

    }


    /* =========================================================
       FORMATEAR FECHA
       ========================================================= */

    function formatearFecha(fecha) {

        if (!fecha) {
            return '';
        }


        const texto =
            String(fecha);


        if (
            texto.includes('-')
        ) {

            const partes =
                texto.substring(
                    0,
                    10
                ).split('-');


            if (
                partes.length === 3
            ) {

                return (
                    partes[2] +
                    '/' +
                    partes[1] +
                    '/' +
                    partes[0]
                );

            }

        }


        return texto;

    }


    /* =========================================================
       NORMALIZAR TEXTO
       ========================================================= */

    function normalizarTexto(texto) {

        return String(
            texto ?? ''
        )
        .toLowerCase()
        .normalize('NFD')
        .replace(
            /[\u0300-\u036f]/g,
            ''
        )
        .trim();

    }


    /* =========================================================
       ESCAPAR HTML
       ========================================================= */

    function escapeHtml(texto) {

        return String(
            texto ?? ''
        )
        .replace(
            /&/g,
            '&amp;'
        )
        .replace(
            /</g,
            '&lt;'
        )
        .replace(
            />/g,
            '&gt;'
        )
        .replace(
            /"/g,
            '&quot;'
        )
        .replace(
            /'/g,
            '&#039;'
        );

    }


    /* =========================================================
       ESTADO INICIAL
       ========================================================= */

    actualizarMensajeBoton();

});

</script>

<?php

require_once __DIR__ . '/../layout/footer.php';

?>

