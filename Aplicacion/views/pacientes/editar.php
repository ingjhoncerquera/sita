<?php
require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/navbar.php';
?>

<div class="container-fluid py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">
                Editar paciente
            </h2>

            <p class="text-muted mb-0">
                Actualice la información del paciente.
            </p>
        </div>

        <a
            href="<?= e(url('index.php?controller=Paciente&action=index')) ?>"
            class="btn btn-secondary"
        >
            <i class="bi bi-arrow-left me-1"></i>
            Volver
        </a>

    </div>


    <?php if (!empty($_SESSION['error_paciente'])): ?>

        <div class="alert alert-danger alert-dismissible fade show" role="alert">

            <i class="bi bi-exclamation-triangle me-2"></i>

            <?= e($_SESSION['error_paciente']) ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>

        </div>

        <?php unset($_SESSION['error_paciente']); ?>

    <?php endif; ?>


    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <form
                action="<?= e(url('index.php?controller=Paciente&action=actualizar')) ?>"
                method="POST"
            >

                <input
                    type="hidden"
                    name="id_paciente"
                    value="<?= e($paciente['id_paciente']) ?>"
                >


                <div class="row g-3">

                    <!-- Tipo identificación -->
                    <div class="col-md-3">

                        <label class="form-label fw-semibold">
                            Tipo de identificación
                        </label>

                        <select
                            name="tipo_identificacion"
                            class="form-select"
                            required
                        >

                            <option
                                value="CC"
                                <?= $paciente['tipo_identificacion'] === 'CC' ? 'selected' : '' ?>
                            >
                                Cédula de Ciudadanía
                            </option>

                            <option
                                value="CE"
                                <?= $paciente['tipo_identificacion'] === 'CE' ? 'selected' : '' ?>
                            >
                                Cédula de Extranjería
                            </option>

                            <option
                                value="CD"
                                <?= $paciente['tipo_identificacion'] === 'CD' ? 'selected' : '' ?>
                            >
                                Carné Diplomático
                            </option>

                            <option
                                value="PA"
                                <?= $paciente['tipo_identificacion'] === 'PA' ? 'selected' : '' ?>
                            >
                                Pasaporte
                            </option>

                            <option
                                value="SC"
                                <?= $paciente['tipo_identificacion'] === 'SC' ? 'selected' : '' ?>
                            >
                                Salvoconducto
                            </option>

                            <option
                                value="PE"
                                <?= $paciente['tipo_identificacion'] === 'PE' ? 'selected' : '' ?>
                            >
                                Permiso Especial
                            </option>

                            <option
                                value="RC"
                                <?= $paciente['tipo_identificacion'] === 'RC' ? 'selected' : '' ?>
                            >
                                Registro Civil
                            </option>

                            <option
                                value="TI"
                                <?= $paciente['tipo_identificacion'] === 'TI' ? 'selected' : '' ?>
                            >
                                Tarjeta de Identidad
                            </option>

                            <option
                                value="CN"
                                <?= $paciente['tipo_identificacion'] === 'CN' ? 'selected' : '' ?>
                            >
                                Certificado de Nacido Vivo
                            </option>

                            <option
                                value="AS"
                                <?= $paciente['tipo_identificacion'] === 'AS' ? 'selected' : '' ?>
                            >
                                Adulto sin identificación
                            </option>

                            <option
                                value="MS"
                                <?= $paciente['tipo_identificacion'] === 'MS' ? 'selected' : '' ?>
                            >
                                Menor sin identificación
                            </option>

                        </select>

                    </div>


                    <!-- Identificación -->
                    <div class="col-md-3">

                        <label class="form-label fw-semibold">
                            Identificación
                        </label>

                        <input
                            type="text"
                            name="identificacion"
                            class="form-control"
                            maxlength="50"
                            value="<?= e($paciente['identificacion']) ?>"
                            required
                        >

                    </div>


                    <!-- Nombres -->
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Nombres completos
                        </label>

                        <input
                            type="text"
                            name="nombres"
                            class="form-control"
                            maxlength="255"
                            value="<?= e($paciente['nombres']) ?>"
                            required
                        >

                    </div>


                    <!-- Fecha nacimiento -->
                    <div class="col-md-3">

                        <label class="form-label fw-semibold">
                            Fecha de nacimiento
                        </label>

                        <input
                            type="date"
                            name="fecha_nacimiento"
                            class="form-control"
                            value="<?= e($paciente['fecha_nacimiento']) ?>"
                        >

                    </div>


                    <!-- Sexo -->
                    <div class="col-md-3">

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
                                <?= $paciente['sexo'] === 'H' ? 'selected' : '' ?>
                            >
                                Hombre
                            </option>

                            <option
                                value="M"
                                <?= $paciente['sexo'] === 'M' ? 'selected' : '' ?>
                            >
                                Mujer
                            </option>

                            <option
                                value="I"
                                <?= $paciente['sexo'] === 'I' ? 'selected' : '' ?>
                            >
                                Intersexual
                            </option>

                        </select>

                    </div>


                    <!-- Email -->
                    <div class="col-md-3">

                        <label class="form-label fw-semibold">
                            Correo electrónico
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            maxlength="255"
                            value="<?= e($paciente['email']) ?>"
                        >

                    </div>


                    <!-- Teléfono -->
                    <div class="col-md-3">

                        <label class="form-label fw-semibold">
                            Teléfono
                        </label>

                        <input
                            type="text"
                            name="telefono"
                            class="form-control"
                            maxlength="50"
                            value="<?= e($paciente['telefono']) ?>"
                        >

                    </div>


                    <!-- Dirección -->
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Dirección
                        </label>

                        <input
                            type="text"
                            name="direccion"
                            class="form-control"
                            maxlength="255"
                            value="<?= e($paciente['direccion']) ?>"
                        >

                    </div>


                    <!-- Tipo paciente -->
                    <div class="col-md-3">

                        <label class="form-label fw-semibold">
                            Tipo de paciente
                        </label>

                        <select
                            name="tipo_paciente"
                            class="form-select"
                            required
                        >

                            <option
                                value="01"
                                <?= ($paciente['tipo_paciente'] ?? '') === '01' ? 'selected' : '' ?>
                            >
                                01 - Contributivo cotizante
                            </option>

                            <option
                                value="02"
                                <?= ($paciente['tipo_paciente'] ?? '') === '02' ? 'selected' : '' ?>
                            >
                                02 - Contributivo beneficiario
                            </option>

                            <option
                                value="03"
                                <?= ($paciente['tipo_paciente'] ?? '') === '03' ? 'selected' : '' ?>
                            >
                                03 - Contributivo adicional
                            </option>

                            <option
                                value="04"
                                <?= ($paciente['tipo_paciente'] ?? '') === '04' ? 'selected' : '' ?>
                            >
                                04 - Subsidiado
                            </option>

                            <option
                                value="05"
                                <?= ($paciente['tipo_paciente'] ?? '') === '05' ? 'selected' : '' ?>
                            >
                                05 - No afiliado
                            </option>

                            <option
                                value="06"
                                <?= ($paciente['tipo_paciente'] ?? '') === '06' ? 'selected' : '' ?>
                            >
                                06 - Especial o Excepción cotizante
                            </option>

                            <option
                                value="07"
                                <?= ($paciente['tipo_paciente'] ?? '') === '07' ? 'selected' : '' ?>
                            >
                                07 - Especial o Excepción beneficiario
                            </option>

                            <option
                                value="08"
                                <?= ($paciente['tipo_paciente'] ?? '') === '08' ? 'selected' : '' ?>
                            >
                                08 - Personas privadas de la libertad (Fondo Nacional de Salud)
                            </option>

                            <option
                                value="09"
                                <?= ($paciente['tipo_paciente'] ?? '') === '09' ? 'selected' : '' ?>
                            >
                                09 - Tomador / Amparado ARL
                            </option>

                            <option
                                value="10"
                                <?= ($paciente['tipo_paciente'] ?? '') === '10' ? 'selected' : '' ?>
                            >
                                10 - Tomador / Amparado SOAT
                            </option>

                            <option
                                value="11"
                                <?= ($paciente['tipo_paciente'] ?? '') === '11' ? 'selected' : '' ?>
                            >
                                11 - Tomador / Amparado Planes Voluntarios de Salud
                            </option>

                            <option
                                value="12"
                                <?= ($paciente['tipo_paciente'] ?? '') === '12' ? 'selected' : '' ?>
                            >
                                12 - Particular
                            </option>

                            <option
                                value="13"
                                <?= ($paciente['tipo_paciente'] ?? '') === '13' ? 'selected' : '' ?>
                            >
                                13 - Especial o Excepción no cotizante (Ley 352/97 - servicio militar)
                            </option>

                        </select>

                    </div>


                    <!-- Incapacidad -->
                    <div class="col-md-3">

                        <label class="form-label fw-semibold">
                            Incapacidad
                        </label>

                        <select
                            name="incapacidad"
                            class="form-select"
                        >

                            <option
                                value="NO"
                                <?= $paciente['incapacidad'] === 'NO' ? 'selected' : '' ?>
                            >
                                No
                            </option>

                            <option
                                value="SI"
                                <?= $paciente['incapacidad'] === 'SI' ? 'selected' : '' ?>
                            >
                                Sí
                            </option>

                        </select>

                    </div>


                    <!-- Zona -->
                    <div class="col-md-3">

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
                                <?= $paciente['zona'] === '01' ? 'selected' : '' ?>
                            >
                                Urbana
                            </option>

                            <option
                                value="02"
                                <?= $paciente['zona'] === '02' ? 'selected' : '' ?>
                            >
                                Rural
                            </option>

                        </select>

                    </div>


                    <!-- Estado -->
                    <div class="col-md-3">

                        <label class="form-label fw-semibold">
                            Estado
                        </label>

                        <select
                            name="estado"
                            class="form-select"
                        >

                            <option
                                value="Activo"
                                <?= $paciente['estado'] === 'Activo' ? 'selected' : '' ?>
                            >
                                Activo
                            </option>

                            <option
                                value="Inactivo"
                                <?= $paciente['estado'] === 'Inactivo' ? 'selected' : '' ?>
                            >
                                Inactivo
                            </option>

                        </select>

                    </div>


                    <!-- País -->
                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            País
                        </label>

                        <select
                            name="paisId"
                            id="paisId"
                            class="form-select"
                            required
                        >

                            <option value="">
                                Seleccione un país...
                            </option>

                            <?php foreach ($paises as $pais): ?>

                                <option
                                    value="<?= e($pais['id_pais']) ?>"
                                    <?= (string) $paciente['paisId'] === (string) $pais['id_pais'] ? 'selected' : '' ?>
                                >
                                    <?= e($pais['nombre']) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- Departamento -->
                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            Departamento
                        </label>

                        <select
                            id="departamentoId"
                            class="form-select"
                            required
                            disabled
                        >

                            <option value="">
                                Cargando departamentos...
                            </option>

                        </select>

                    </div>


                    <!-- Municipio -->
                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            Ciudad / Municipio
                        </label>

                        <select
                            name="municipioId"
                            id="municipioId"
                            class="form-select"
                            required
                            disabled
                        >

                            <option value="">
                                Cargando ciudades...
                            </option>

                        </select>

                    </div>


                    <!-- EPS -->
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            EPS
                        </label>

                        <select
                            name="epsId"
                            id="epsId"
                            class="form-select"
                        >

                            <option value="">
                                Seleccione una EPS...
                            </option>

                            <?php foreach ($eps as $item): ?>

                                <option
                                    value="<?= e($item['id_eps']) ?>"
                                    <?= (string) $paciente['epsId'] === (string) $item['id_eps'] ? 'selected' : '' ?>
                                >
                                    <?= e($item['nombre']) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- Botones -->
                    <div class="col-12 mt-4">

                        <hr>

                        <div class="d-flex justify-content-end gap-2">

                            <a
                                href="<?= e(url('index.php?controller=Paciente&action=index')) ?>"
                                class="btn btn-light border"
                            >
                                Cancelar
                            </a>

                            <button
                                type="submit"
                                class="btn btn-primary"
                            >
                                <i class="bi bi-save me-1"></i>
                                Actualizar paciente
                            </button>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | ELEMENTOS
    |--------------------------------------------------------------------------
    */

    const paisSelect =
        document.getElementById('paisId');

    const departamentoSelect =
        document.getElementById('departamentoId');

    const municipioSelect =
        document.getElementById('municipioId');


    /*
    |--------------------------------------------------------------------------
    | DATOS ACTUALES DEL PACIENTE
    |--------------------------------------------------------------------------
    */

    const paisActual =
        <?= json_encode(
            $paciente['paisId'] ?? '',
            JSON_UNESCAPED_UNICODE
        ) ?>;

    const departamentoActual =
        <?= json_encode(
            $departamentoActual ?? '',
            JSON_UNESCAPED_UNICODE
        ) ?>;

    const municipioActual =
        <?= json_encode(
            $paciente['municipioId'] ?? '',
            JSON_UNESCAPED_UNICODE
        ) ?>;


    /*
    |--------------------------------------------------------------------------
    | URLS AJAX
    |--------------------------------------------------------------------------
    */

    const urlDepartamentos =
        '<?= url('index.php?controller=Paciente&action=departamentos') ?>';

    const urlMunicipios =
        '<?= url('index.php?controller=Paciente&action=municipios') ?>';


    /*
    |--------------------------------------------------------------------------
    | CARGAR MUNICIPIOS
    |--------------------------------------------------------------------------
    */

    function cargarMunicipios(
        departamentoId,
        municipioSeleccionado = ''
    ) {

        municipioSelect.disabled = true;

        municipioSelect.innerHTML =
            '<option value="">Cargando ciudades...</option>';


        if (!departamentoId) {

            municipioSelect.innerHTML =
                '<option value="">Seleccione un municipio...</option>';

            return;
        }


        const url =
            urlMunicipios +
            '&departamentoId=' +
            encodeURIComponent(departamentoId);


        fetch(url, {
            method: 'GET',
            headers: {
                'Accept': 'application/json'
            },
            cache: 'no-cache'
        })

        .then(function (response) {

            if (!response.ok) {

                throw new Error(
                    'Error HTTP ' + response.status
                );
            }

            return response.json();

        })

        .then(function (data) {

            if (!Array.isArray(data)) {

                throw new Error(
                    'La respuesta de municipios no es válida.'
                );
            }


            municipioSelect.innerHTML =
                '<option value="">Seleccione un municipio...</option>';


            data.forEach(function (municipio) {

                const option =
                    document.createElement('option');

                option.value =
                    municipio.id_municipio;

                option.textContent =
                    municipio.nombre;


                if (
                    municipioSeleccionado &&
                    String(municipio.id_municipio) ===
                    String(municipioSeleccionado)
                ) {

                    option.selected = true;
                }


                municipioSelect.appendChild(option);

            });


            municipioSelect.disabled = false;

        })

        .catch(function (error) {

            console.error(
                'Error cargando municipios:',
                error
            );


            municipioSelect.innerHTML =
                '<option value="">Error al cargar municipios</option>';

            municipioSelect.disabled = true;

        });

    }


    /*
    |--------------------------------------------------------------------------
    | CARGAR DEPARTAMENTOS
    |--------------------------------------------------------------------------
    */

    function cargarDepartamentos(
        paisId,
        departamentoSeleccionado = '',
        municipioSeleccionado = ''
    ) {

        departamentoSelect.disabled = true;

        municipioSelect.disabled = true;


        departamentoSelect.innerHTML =
            '<option value="">Cargando departamentos...</option>';

        municipioSelect.innerHTML =
            '<option value="">Seleccione primero un departamento...</option>';


        if (!paisId) {

            departamentoSelect.innerHTML =
                '<option value="">Seleccione un departamento...</option>';

            municipioSelect.innerHTML =
                '<option value="">Seleccione un municipio...</option>';

            return;
        }


        const url =
            urlDepartamentos +
            '&paisId=' +
            encodeURIComponent(paisId);


        fetch(url, {
            method: 'GET',
            headers: {
                'Accept': 'application/json'
            },
            cache: 'no-cache'
        })

        .then(function (response) {

            if (!response.ok) {

                throw new Error(
                    'Error HTTP ' + response.status
                );
            }

            return response.json();

        })

        .then(function (data) {

            if (!Array.isArray(data)) {

                throw new Error(
                    'La respuesta de departamentos no es válida.'
                );
            }


            departamentoSelect.innerHTML =
                '<option value="">Seleccione un departamento...</option>';


            data.forEach(function (departamento) {

                const option =
                    document.createElement('option');

                option.value =
                    departamento.id_departamento;

                option.textContent =
                    departamento.nombre;


                if (
                    departamentoSeleccionado &&
                    String(departamento.id_departamento) ===
                    String(departamentoSeleccionado)
                ) {

                    option.selected = true;
                }


                departamentoSelect.appendChild(option);

            });


            departamentoSelect.disabled = false;


            /*
            |--------------------------------------------------------------------------
            | Si estamos editando un paciente existente,
            | cargamos automáticamente sus municipios.
            |--------------------------------------------------------------------------
            */

            if (departamentoSeleccionado) {

                cargarMunicipios(
                    departamentoSeleccionado,
                    municipioSeleccionado
                );

            } else {

                municipioSelect.innerHTML =
                    '<option value="">Seleccione un municipio...</option>';

                municipioSelect.disabled = true;
            }

        })

        .catch(function (error) {

            console.error(
                'Error cargando departamentos:',
                error
            );


            departamentoSelect.innerHTML =
                '<option value="">Error al cargar departamentos</option>';

            municipioSelect.innerHTML =
                '<option value="">No se pudieron cargar los municipios</option>';

            departamentoSelect.disabled = true;
            municipioSelect.disabled = true;

        });

    }


    /*
    |--------------------------------------------------------------------------
    | CAMBIO DE PAÍS
    |--------------------------------------------------------------------------
    */

    paisSelect.addEventListener('change', function () {

        const paisId = this.value;

        cargarDepartamentos(
            paisId,
            '',
            ''
        );

    });


    /*
    |--------------------------------------------------------------------------
    | CAMBIO DE DEPARTAMENTO
    |--------------------------------------------------------------------------
    */

    departamentoSelect.addEventListener('change', function () {

        const departamentoId =
            this.value;

        cargarMunicipios(
            departamentoId,
            ''
        );

    });


    /*
    |--------------------------------------------------------------------------
    | CARGA INICIAL
    |--------------------------------------------------------------------------
    */

    if (paisActual) {

        cargarDepartamentos(
            paisActual,
            departamentoActual,
            municipioActual
        );

    } else {

        departamentoSelect.innerHTML =
            '<option value="">Seleccione un departamento...</option>';

        municipioSelect.innerHTML =
            '<option value="">Seleccione un municipio...</option>';

        departamentoSelect.disabled = true;
        municipioSelect.disabled = true;

    }

});

</script>