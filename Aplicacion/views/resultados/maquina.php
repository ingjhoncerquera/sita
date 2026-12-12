<?php

$titulo = 'Resultados de Máquina';

require __DIR__ . '/../layout/header.php';

?>

<style>

    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        background: #f5f7fb;
        font-family: 'Poppins', sans-serif;
        color: #212529;
    }

    .contenedor-principal {
        width: 100%;
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .tarjeta-principal {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .cabecera {
        padding: 25px 30px;
        border-bottom: 1px solid #e9ecef;
    }

    .cabecera h1 {
        margin: 0;
        font-size: 24px;
        font-weight: 600;
    }

    .cabecera p {
        margin: 7px 0 0;
        color: #6c757d;
        font-size: 14px;
    }

    .contenido {
        padding: 30px;
    }

    .form-label {
        font-weight: 500;
    }

    .form-control,
    .form-select {
        border-radius: 9px;
        min-height: 45px;
    }

    .form-control:focus,
    .form-select:focus {
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.12);
    }

    .btn {
        border-radius: 9px;
        font-weight: 500;
    }

    .formato-esperado {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: 20px;
        margin-top: 25px;
    }

    .formato-esperado h5 {
        font-size: 15px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .formato-esperado p {
        font-size: 13px;
        color: #6c757d;
        margin-bottom: 8px;
    }

    .formato-esperado pre {
        background: #212529;
        color: #ffffff;
        padding: 15px;
        border-radius: 8px;
        overflow-x: auto;
        font-size: 12px;
        margin-bottom: 15px;
    }

    #mensaje {
        display: none;
        margin-top: 20px;
    }

    /*
     * REPORTE DE IMPORTACIÓN
     */

    #resultadoImportacion {
        display: none;
        margin-top: 30px;
    }

    .resultado-cabecera {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .resultado-cabecera h4 {
        margin: 0;
        font-size: 19px;
        font-weight: 600;
    }

    .resultado-cabecera p {
        margin: 5px 0 0;
        font-size: 13px;
        color: #6c757d;
    }

    .resumen-tarjeta {
        border: 1px solid #e9ecef;
        border-radius: 12px;
        background: #ffffff;
        padding: 18px;
        height: 100%;
    }

    .resumen-tarjeta .titulo {
        font-size: 12px;
        color: #6c757d;
        margin-bottom: 5px;
    }

    .resumen-tarjeta .numero {
        font-size: 25px;
        font-weight: 600;
        line-height: 1.2;
    }

    .resumen-procesadas .numero {
        color: #495057;
    }

    .resumen-cargados .numero {
        color: #198754;
    }

    .resumen-ya-cargados .numero {
        color: #0d6efd;
    }

    .resumen-no-encontrados .numero {
        color: #dc3545;
    }

    .resumen-errores .numero {
        color: #fd7e14;
    }

    .tabla-detalle-contenedor {
        border: 1px solid #e9ecef;
        border-radius: 12px;
        overflow-x: auto;
        margin-top: 25px;
        background: #ffffff;
    }

    .tabla-detalle {
        width: 100%;
        min-width: 1000px;
        margin: 0;
        border-collapse: collapse;
    }

    .tabla-detalle th {
        background: #f8f9fa;
        font-size: 12px;
        font-weight: 600;
        color: #495057;
        padding: 12px 10px;
        border-bottom: 1px solid #dee2e6;
        white-space: nowrap;
    }

    .tabla-detalle td {
        font-size: 12px;
        padding: 12px 10px;
        border-bottom: 1px solid #f0f1f3;
        vertical-align: middle;
    }

    .tabla-detalle tbody tr:last-child td {
        border-bottom: none;
    }

    .estado-detalle {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 500;
        white-space: nowrap;
    }

    .estado-cargado {
        background: #d1e7dd;
        color: #0f5132;
    }

    .estado-ya-cargado {
        background: #cfe2ff;
        color: #084298;
    }

    .estado-no-encontrado {
        background: #f8d7da;
        color: #842029;
    }

    .estado-error {
        background: #ffe5d0;
        color: #984c0c;
    }

    .detalle-mensaje {
        max-width: 320px;
        line-height: 1.5;
    }

    .resumen-final {
        margin-top: 20px;
        padding: 18px 20px;
        border-radius: 12px;
        background: #f8f9fa;
        border: 1px solid #e9ecef;
    }

    .resumen-final strong {
        font-weight: 600;
    }

    .botones-finales {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 20px;
        flex-wrap: wrap;
    }

    .sin-detalle {
        text-align: center;
        padding: 25px;
        color: #6c757d;
        font-size: 13px;
    }

    .archivo-seleccionado {
        margin-top: 8px;
        font-size: 12px;
        color: #6c757d;
    }

    @media (max-width: 768px) {

        .contenedor-principal {
            margin: 20px auto;
            padding: 0 12px;
        }

        .cabecera {
            padding: 20px;
        }

        .contenido {
            padding: 20px;
        }

        .cabecera h1 {
            font-size: 20px;
        }

        .resultado-cabecera {
            display: block;
        }

        .resultado-cabecera .acciones {
            margin-top: 15px;
        }

        .botones-finales {
            justify-content: stretch;
        }

        .botones-finales .btn {
            flex: 1;
        }
    }

</style>


<div class="contenedor-principal">

    <div class="tarjeta-principal">

        <div class="cabecera">

            <h1>
                Resultados de Máquina
            </h1>

            <p>
                Cargue el archivo generado por el equipo analizador para registrar
                automáticamente los resultados.
            </p>

        </div>


        <div class="contenido">

            <!-- FORMULARIO DE CARGA -->

            <div id="formularioCarga">

                <div class="row g-4">

                    <div class="col-md-6">

                        <label
                            for="tipo_maquina"
                            class="form-label"
                        >
                            Tipo de máquina
                        </label>

                        <select
                            id="tipo_maquina"
                            name="tipo_maquina"
                            class="form-select"
                        >

                            <option value="quimica">
                                Máquina Analizadora Química
                            </option>

                            <option value="hematologia">
                                Analizador Hematológico
                            </option>

                        </select>

                    </div>


                    <div class="col-md-6">

                        <label
                            for="archivo_maquina"
                            class="form-label"
                        >
                            Archivo de resultados
                        </label>

                        <input
                            type="file"
                            class="form-control"
                            id="archivo_maquina"
                            name="archivo_maquina"
                            accept=".txt"
                        >

                        <div
                            id="nombreArchivo"
                            class="archivo-seleccionado"
                        ></div>

                    </div>

                </div>


                <div class="mt-4">

                    <button
                        type="button"
                        id="btnCargar"
                        class="btn btn-primary"
                    >
                        Cargar resultados
                    </button>

                </div>


                <div
                    id="mensaje"
                    class="alert"
                    role="alert"
                ></div>


                <!-- FORMATO ESPERADO -->

                <div class="formato-esperado">

                    <h5 id="tituloFormato">
                        Formato esperado del archivo
                    </h5>

                    <p id="descripcionFormato">
                        El archivo debe contener las siguientes columnas separadas
                        por tabulaciones:
                    </p>

                    <pre id="formatoArchivo">AUTORIZACION    CODIGO_MAQUINA    MUESTRA    RESULTADO    UNIDAD    FECHA/HORA</pre>

                    <p id="textoEjemplo">
                        Ejemplo:
                    </p>

                    <pre id="ejemploArchivo">1378    URIC ACID    SER    6,19    mg/dL    22/09/2026 06:31:56</pre>

                </div>

            </div>


            <!-- ==========================================================
                 REPORTE DE VALIDACIÓN
                 ========================================================== -->

            <div id="resultadoImportacion">

                <div class="resultado-cabecera">

                    <div>

                        <h4>
                            Verificación de la carga
                        </h4>

                        <p id="archivoReporte">
                            Resultado de la importación del archivo.
                        </p>

                    </div>


                    <div class="acciones">

                        <span
                            id="estadoGeneral"
                            class="badge text-bg-success"
                        >
                            Procesado
                        </span>

                    </div>

                </div>


                <!-- RESUMEN -->

                <div class="row g-3">

                    <div class="col-6 col-md">

                        <div class="resumen-tarjeta resumen-procesadas">

                            <div class="titulo">
                                Líneas procesadas
                            </div>

                            <div
                                id="totalProcesadas"
                                class="numero"
                            >
                                0
                            </div>

                        </div>

                    </div>


                    <div class="col-6 col-md">

                        <div class="resumen-tarjeta resumen-cargados">

                            <div class="titulo">
                                Cargados correctamente
                            </div>

                            <div
                                id="totalCargados"
                                class="numero"
                            >
                                0
                            </div>

                        </div>

                    </div>


                    <div class="col-6 col-md">

                        <div class="resumen-tarjeta resumen-ya-cargados">

                            <div class="titulo">
                                Ya cargados / no sobrescritos
                            </div>

                            <div
                                id="totalYaCargados"
                                class="numero"
                            >
                                0
                            </div>

                        </div>

                    </div>


                    <div class="col-6 col-md">

                        <div class="resumen-tarjeta resumen-no-encontrados">

                            <div class="titulo">
                                No encontrados
                            </div>

                            <div
                                id="totalNoEncontrados"
                                class="numero"
                            >
                                0
                            </div>

                        </div>

                    </div>


                    <div class="col-6 col-md">

                        <div class="resumen-tarjeta resumen-errores">

                            <div class="titulo">
                                Errores
                            </div>

                            <div
                                id="totalErrores"
                                class="numero"
                            >
                                0
                            </div>

                        </div>

                    </div>

                </div>


                <!-- TABLA DE DETALLE -->

                <div class="tabla-detalle-contenedor">

                    <table class="tabla-detalle">

                        <thead>

                            <tr>

                                <th>
                                    Línea
                                </th>

                                <th>
                                    Estado
                                </th>

                                <th>
                                    Autorización / ID Muestra
                                </th>

                                <th>
                                    Código máquina
                                </th>

                                <th>
                                    Resultado
                                </th>

                                <th>
                                    Examen
                                </th>

                                <th>
                                    Parámetro
                                </th>

                                <th>
                                    Detalle
                                </th>

                            </tr>

                        </thead>


                        <tbody id="detalleImportacion">

                            <tr>

                                <td
                                    colspan="8"
                                    class="sin-detalle"
                                >
                                    No hay información para mostrar.
                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>


                <!-- RESUMEN FINAL -->

                <div
                    id="resumenFinal"
                    class="resumen-final"
                >

                    <strong>
                        Resultado de la carga:
                    </strong>

                    <span id="mensajeFinal">
                        No se ha procesado ningún archivo.
                    </span>

                </div>


                <!-- BOTONES -->

                <div class="botones-finales">

                    <button
                        type="button"
                        id="btnNuevaCarga"
                        class="btn btn-outline-secondary"
                    >
                        🔄 Nueva carga
                    </button>


                    <button
                        type="button"
                        id="btnVerResultados"
                        class="btn btn-primary"
                    >
                        📋 Ver Resultados
                    </button>

                </div>

            </div>

        </div>

    </div>

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

    const tipoMaquina =
        document.getElementById('tipo_maquina');

    const archivoInput =
        document.getElementById('archivo_maquina');

    const btnCargar =
        document.getElementById('btnCargar');

    const mensaje =
        document.getElementById('mensaje');

    const formularioCarga =
        document.getElementById('formularioCarga');

    const resultadoImportacion =
        document.getElementById('resultadoImportacion');

    const btnNuevaCarga =
        document.getElementById('btnNuevaCarga');

    const btnVerResultados =
        document.getElementById('btnVerResultados');

    const nombreArchivo =
        document.getElementById('nombreArchivo');

    const descripcionFormato =
        document.getElementById('descripcionFormato');

    const formatoArchivo =
        document.getElementById('formatoArchivo');

    const textoEjemplo =
        document.getElementById('textoEjemplo');

    const ejemploArchivo =
        document.getElementById('ejemploArchivo');


    /*
     * =========================================================
     * ACTUALIZAR FORMATO SEGÚN TIPO DE MÁQUINA
     * =========================================================
     */

    function actualizarTipoMaquina() {

        /*
         * LIMPIAR ARCHIVO ANTERIOR
         */

        archivoInput.value =
            '';

        nombreArchivo.textContent =
            '';

        mensaje.style.display =
            'none';


        /*
         * =====================================================
         * QUÍMICA
         * =====================================================
         */

        if (
            tipoMaquina.value ===
            'quimica'
        ) {

            archivoInput.accept =
                '.txt';


            descripcionFormato.textContent =
                'El archivo debe contener las siguientes columnas separadas por tabulaciones:';


            formatoArchivo.textContent =
                'AUTORIZACION    CODIGO_MAQUINA    MUESTRA    RESULTADO    UNIDAD    FECHA/HORA';


            textoEjemplo.textContent =
                'Ejemplo:';


            ejemploArchivo.textContent =
                '1378    URIC ACID    SER    6,19    mg/dL    22/09/2026 06:31:56';


            return;
        }


        /*
         * =====================================================
         * HEMATOLOGÍA
         * =====================================================
         */

        if (
            tipoMaquina.value ===
            'hematologia'
        ) {

            archivoInput.accept =
                '.csv';


            descripcionFormato.textContent =
                'El archivo debe ser CSV y contener la columna "ID Muestra" y los resultados de los parámetros del hemograma:';


            formatoArchivo.textContent =
                'Tipo de paciente,Hist. clín. N.º,Nombre de pila,Apellido(s),...,ID Muestra,...,WBC,Lym%,Gran%,Mid%,Lym#,Gran#,Mid#,RBC,HGB,HCT,MCV,MCH,MCHC,RDW-CV,RDW-SD,PLT,MPV,PDW,PCT,P-LCR,P-LCC';


            textoEjemplo.textContent =
                'Ejemplo de una fila del equipo:';


            ejemploArchivo.textContent =
                ',1083931291,GABRIELA,CASTRO MACIAS,...,2801,...,4.91,45.5,44.8,9.7,2.23,2.20,0.48,4.92,14.0,41.2,83.8,28.5,34.0,14.4,40.9,328,8.1,9.2,0.266,14.8,48';


            return;
        }

    }


    /*
     * CAMBIAR TIPO DE MÁQUINA
     */

    tipoMaquina.addEventListener(
        'change',
        actualizarTipoMaquina
    );


    /*
     * INICIALIZAR
     */

    actualizarTipoMaquina();


    /*
     * =========================================================
     * MOSTRAR NOMBRE DEL ARCHIVO
     * =========================================================
     */

    archivoInput.addEventListener(
        'change',
        function () {

            if (
                this.files.length > 0
            ) {

                nombreArchivo.textContent =
                    'Archivo seleccionado: ' +
                    this.files[0].name;

            } else {

                nombreArchivo.textContent =
                    '';

            }

        }
    );


    /*
     * =========================================================
     * MOSTRAR MENSAJE
     * =========================================================
     */

    function mostrarMensaje(
        texto,
        tipo
    ) {

        mensaje.className =
            'alert alert-' +
            tipo;

        mensaje.textContent =
            texto;

        mensaje.style.display =
            'block';

    }


    /*
     * =========================================================
     * ESCAPAR HTML
     * =========================================================
     */

    function escapeHtml(
        valor
    ) {

        if (
            valor === null ||
            valor === undefined
        ) {

            return '';

        }

        return String(valor)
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


    /*
     * =========================================================
     * MOSTRAR REPORTE DE IMPORTACIÓN
     * =========================================================
     */

    function mostrarResultadoImportacion(
        data
    ) {

        const datos =
            data.datos || {};

        const detalle =
            Array.isArray(
                datos.detalle
            )
                ? datos.detalle
                : [];


        /*
         * CONTADORES
         */

        document.getElementById(
            'totalProcesadas'
        ).textContent =
            datos.lineas_procesadas || 0;


        document.getElementById(
            'totalCargados'
        ).textContent =
            datos.resultados_guardados || 0;


        document.getElementById(
            'totalYaCargados'
        ).textContent =
            datos.ya_cargados || 0;


        document.getElementById(
            'totalNoEncontrados'
        ).textContent =
            datos.no_encontrados || 0;


        document.getElementById(
            'totalErrores'
        ).textContent =
            datos.errores || 0;


        /*
         * ARCHIVO
         */

        document.getElementById(
            'archivoReporte'
        ).textContent =
            datos.archivo
                ? 'Archivo procesado: ' +
                  datos.archivo
                : 'Resultado de la importación del archivo.';


        /*
         * ESTADO GENERAL
         */

        const estadoGeneral =
            document.getElementById(
                'estadoGeneral'
            );


        const noEncontrados =
            parseInt(
                datos.no_encontrados || 0
            );


        const errores =
            parseInt(
                datos.errores || 0
            );


        const cargados =
            parseInt(
                datos.resultados_guardados || 0
            );


        const yaCargados =
            parseInt(
                datos.ya_cargados || 0
            );


        if (
            errores > 0 ||
            noEncontrados > 0
        ) {

            estadoGeneral.className =
                'badge text-bg-warning';

            estadoGeneral.textContent =
                'Revisar carga';

        } else if (
            yaCargados > 0 &&
            cargados === 0
        ) {

            estadoGeneral.className =
                'badge text-bg-primary';

            estadoGeneral.textContent =
                'Resultados ya cargados';

        } else {

            estadoGeneral.className =
                'badge text-bg-success';

            estadoGeneral.textContent =
                'Carga correcta';

        }


        /*
         * =====================================================
         * TABLA
         * =====================================================
         */

        const tbody =
            document.getElementById(
                'detalleImportacion'
            );


        tbody.innerHTML =
            '';


        if (
            detalle.length === 0
        ) {

            tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="sin-detalle">
                        El servidor no devolvió detalles de la importación.
                    </td>
                </tr>
            `;

        } else {

            detalle.forEach(
                function (item) {

                    const tipo =
                        item.tipo ||
                        'error';


                    let claseEstado =
                        'estado-error';

                    let textoEstado =
                        'Error';

                    let iconoEstado =
                        '⚠️';


                    if (
                        tipo ===
                        'cargado'
                    ) {

                        claseEstado =
                            'estado-cargado';

                        textoEstado =
                            'Cargado';

                        iconoEstado =
                            '✅';

                    } else if (
                        tipo ===
                        'ya_cargado'
                    ) {

                        claseEstado =
                            'estado-ya-cargado';

                        textoEstado =
                            'Ya cargado / no sobrescrito';

                        iconoEstado =
                            '🔵';

                    } else if (
                        tipo ===
                        'no_encontrado'
                    ) {

                        claseEstado =
                            'estado-no-encontrado';

                        textoEstado =
                            'No encontrado';

                        iconoEstado =
                            '❌';

                    } else if (
                        tipo ===
                        'error'
                    ) {

                        claseEstado =
                            'estado-error';

                        textoEstado =
                            'Error';

                        iconoEstado =
                            '⚠️';

                    }


                    const fila =
                        document.createElement(
                            'tr'
                        );


                    fila.innerHTML = `

                        <td>
                            ${escapeHtml(
                                item.linea || ''
                            )}
                        </td>

                        <td>
                            <span class="estado-detalle ${claseEstado}">
                                ${iconoEstado}
                                ${escapeHtml(
                                    textoEstado
                                )}
                            </span>
                        </td>

                        <td>
                            ${escapeHtml(
                                item.autorizacion || ''
                            )}
                        </td>

                        <td>
                            ${escapeHtml(
                                item.codigo_maquina || ''
                            )}
                        </td>

                        <td>
                            ${escapeHtml(
                                item.resultado || ''
                            )}
                        </td>

                        <td>
                            ${escapeHtml(
                                item.examen || ''
                            )}
                        </td>

                        <td>
                            ${escapeHtml(
                                item.parametro_nombre ||
                                item.parametro ||
                                ''
                            )}
                        </td>

                        <td>
                            <div class="detalle-mensaje">
                                ${escapeHtml(
                                    item.mensaje || ''
                                )}

                                ${
                                    item.resultado_nuevo
                                        ? '<br><small>Nuevo archivo: ' +
                                          escapeHtml(
                                              item.resultado_nuevo
                                          ) +
                                          '</small>'
                                        : ''
                                }
                            </div>
                        </td>

                    `;


                    tbody.appendChild(
                        fila
                    );

                }
            );

        }


        /*
         * =====================================================
         * MENSAJE FINAL
         * =====================================================
         */

        let mensajeFinal =
            '';


        if (
            errores === 0 &&
            noEncontrados === 0
        ) {

            if (
                cargados > 0 &&
                yaCargados > 0
            ) {

                mensajeFinal =
                    '✅ ' +
                    cargados +
                    ' resultado(s) cargado(s) correctamente y ' +
                    yaCargados +
                    ' resultado(s) ya estaban cargados anteriormente o no fueron sobrescritos. ' +
                    'Revise el detalle anterior.';

            } else if (
                cargados > 0
            ) {

                mensajeFinal =
                    '✅ ' +
                    cargados +
                    ' resultado(s) cargado(s) correctamente. ' +
                    'Revise el detalle anterior para verificar cada asociación.';

            } else if (
                yaCargados > 0
            ) {

                mensajeFinal =
                    '🔵 ' +
                    yaCargados +
                    ' resultado(s) ya estaban cargados anteriormente. ' +
                    'No se realizaron sobrescrituras.';

            } else {

                mensajeFinal =
                    'No se encontraron resultados nuevos para cargar.';

            }

        } else {

            mensajeFinal =
                'Se procesaron ' +
                (
                    datos.lineas_procesadas ||
                    0
                ) +
                ' línea(s): ' +
                cargados +
                ' cargado(s), ' +
                yaCargados +
                ' ya cargado(s)/no sobrescrito(s), ' +
                noEncontrados +
                ' no encontrado(s) y ' +
                errores +
                ' error(es). ' +
                'Revise la tabla antes de continuar.';

        }


        /*
         * INFORMAR EXÁMENES COMPLETADOS
         */

        const examenesCompletados =
            parseInt(
                datos.examenes_completados ||
                0
            );


        if (
            examenesCompletados > 0
        ) {

            mensajeFinal +=
                ' Exámenes completados: ' +
                examenesCompletados +
                '.';

        }


        document.getElementById(
            'mensajeFinal'
        ).textContent =
            mensajeFinal;


        /*
         * =====================================================
         * MOSTRAR REPORTE
         * =====================================================
         */

        formularioCarga.style.display =
            'none';

        resultadoImportacion.style.display =
            'block';


        /*
         * IR AL REPORTE
         */

        resultadoImportacion.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });

    }


    /*
     * =========================================================
     * CARGAR ARCHIVO
     * =========================================================
     */

    btnCargar.addEventListener(
        'click',
        function () {

            mensaje.style.display =
                'none';


            /*
             * VALIDAR ARCHIVO
             */

            if (
                !archivoInput.files.length
            ) {

                mostrarMensaje(
                    'Seleccione un archivo antes de continuar.',
                    'warning'
                );

                return;

            }


            const archivo =
                archivoInput.files[0];


            const nombre =
                archivo.name.toLowerCase();


            /*
             * =================================================
             * DETERMINAR TIPO
             * =================================================
             */

            const esHematologia =
                tipoMaquina.value ===
                'hematologia';


            const extensionEsperada =
                esHematologia
                    ? '.csv'
                    : '.txt';


            /*
             * VALIDAR EXTENSIÓN
             */

            if (
                !nombre.endsWith(
                    extensionEsperada
                )
            ) {

                mostrarMensaje(
                    'El archivo debe tener extensión ' +
                    extensionEsperada +
                    '.',
                    'danger'
                );

                return;

            }


            /*
             * =================================================
             * FORM DATA
             * =================================================
             */

            const formData =
                new FormData();


            formData.append(
                'archivo_maquina',
                archivo
            );


            /*
             * =================================================
             * DETERMINAR ACCIÓN
             * =================================================
             */

            const accion =
                esHematologia
                    ? 'cargarHematologiaCsv'
                    : 'cargarMaquina';


            /*
             * =================================================
             * DESACTIVAR BOTÓN DURANTE LA CARGA
             * =================================================
             */

            btnCargar.disabled =
                true;

            btnCargar.textContent =
                'Procesando archivo...';


            /*
             * =================================================
             * ENVIAR AL CONTROLADOR
             * =================================================
             */

            fetch(
                'index.php?controller=resultado&action=' +
                accion,
                {
                    method: 'POST',
                    body: formData
                }
            )

            .then(
                function (response) {

                    if (
                        !response.ok
                    ) {

                        throw new Error(
                            'Error HTTP: ' +
                            response.status
                        );

                    }


                    return response.json();

                }
            )

            .then(
                function (data) {

                    /*
                     * RESTAURAR BOTÓN
                     */

                    btnCargar.disabled =
                        false;

                    btnCargar.textContent =
                        'Cargar resultados';


                    /*
                     * MOSTRAR REPORTE
                     *
                     * IMPORTANTE:
                     *
                     * NO HAY REDIRECCIÓN.
                     */

                    mostrarResultadoImportacion(
                        data
                    );

                }
            )

            .catch(
                function (error) {

                    btnCargar.disabled =
                        false;

                    btnCargar.textContent =
                        'Cargar resultados';


                    mostrarMensaje(
                        'No fue posible procesar el archivo: ' +
                        error.message,
                        'danger'
                    );

                }
            );

        }
    );


    /*
     * =========================================================
     * NUEVA CARGA
     * =========================================================
     */

    btnNuevaCarga.addEventListener(
        'click',
        function () {

            archivoInput.value =
                '';

            nombreArchivo.textContent =
                '';

            mensaje.style.display =
                'none';


            document.getElementById(
                'detalleImportacion'
            ).innerHTML = `
                <tr>
                    <td colspan="8" class="sin-detalle">
                        No hay información para mostrar.
                    </td>
                </tr>
            `;


            document.getElementById(
                'totalProcesadas'
            ).textContent =
                '0';


            document.getElementById(
                'totalCargados'
            ).textContent =
                '0';


            document.getElementById(
                'totalYaCargados'
            ).textContent =
                '0';


            document.getElementById(
                'totalNoEncontrados'
            ).textContent =
                '0';


            document.getElementById(
                'totalErrores'
            ).textContent =
                '0';


            document.getElementById(
                'mensajeFinal'
            ).textContent =
                'No se ha procesado ningún archivo.';


            resultadoImportacion.style.display =
                'none';

            formularioCarga.style.display =
                'block';


            /*
             * Volver a establecer el formato
             * correspondiente al tipo seleccionado.
             */

            actualizarTipoMaquina();


            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });

        }
    );


    /*
     * =========================================================
     * VER RESULTADOS
     * =========================================================
     *
     * ESTA ES LA ÚNICA ACCIÓN QUE LLEVA
     * MANUALMENTE AL LISTADO.
     */

    btnVerResultados.addEventListener(
        'click',
        function () {

            window.location.href =
                'index.php?controller=resultado&action=index';

        }
    );

});

</script>


<?php

require __DIR__ . '/../layout/footer.php';

?>

