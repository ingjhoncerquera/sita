<?php
/*
|--------------------------------------------------------------------------
| Vista: Crear paciente
|--------------------------------------------------------------------------
*/

$error = $_SESSION['error_paciente'] ?? null;

unset($_SESSION['error_paciente']);
?>

<?php require_once __DIR__ . '/../layout/header.php'; ?>

<?php require_once __DIR__ . '/../layout/navbar.php'; ?>


<div class="container-fluid py-4">

    <div class="row justify-content-center">

        <div class="col-12 col-xl-10">

            <div class="card border-0 shadow-sm">

                <!-- ENCABEZADO -->

                <div class="card-header bg-white border-0 py-4">

                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

                        <div>

                            <h3 class="mb-1 fw-semibold">
                                Nuevo paciente
                            </h3>

                            <p class="text-muted mb-0">
                                Registre la información del paciente
                            </p>

                        </div>


                        <a
                            href="<?= e(url('index.php?controller=Paciente&action=index')) ?>"
                            class="btn btn-outline-secondary"
                        >
                            <i class="bi bi-arrow-left me-1"></i>
                            Volver
                        </a>

                    </div>

                </div>


                <!-- CUERPO -->

                <div class="card-body p-4">


                    <?php if ($error): ?>

                        <div
                            class="alert alert-danger alert-dismissible fade show"
                            role="alert"
                        >

                            <i class="bi bi-exclamation-triangle me-2"></i>

                            <?= e($error) ?>

                            <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"
                            ></button>

                        </div>

                    <?php endif; ?>


                    <!-- FORMULARIO -->

                    <form
                        method="POST"
                        action="<?= e(url('index.php?controller=Paciente&action=guardar')) ?>"
                        id="formPaciente"
                    >


                        <!-- INFORMACIÓN DE IDENTIFICACIÓN -->

                        <div class="mb-4">

                            <h5 class="fw-semibold mb-3">
                                <i class="bi bi-person-vcard me-2"></i>
                                Información de identificación
                            </h5>


                            <div class="row g-3">


                                <!-- TIPO IDENTIFICACIÓN -->

                                <div class="col-12 col-md-4">

                                    <label
                                        for="tipo_identificacion"
                                        class="form-label fw-semibold"
                                    >
                                        Tipo de identificación
                                    </label>

                                    <select
                                        name="tipo_identificacion"
                                        id="tipo_identificacion"
                                        class="form-select"
                                        required
                                    >

                                        <option value="CC">
                                            Cédula de ciudadanía
                                        </option>

                                        <option value="CE">
                                            Cédula de extranjería
                                        </option>

                                        <option value="CD">
                                            Carné diplomático
                                        </option>

                                        <option value="PA">
                                            Pasaporte
                                        </option>

                                        <option value="SC">
                                            Salvoconducto
                                        </option>

                                        <option value="PE">
                                            Permiso especial
                                        </option>

                                        <option value="RC">
                                            Registro civil
                                        </option>

                                        <option value="TI">
                                            Tarjeta de identidad
                                        </option>

                                        <option value="CN">
                                            Certificado de nacido vivo
                                        </option>

                                        <option value="AS">
                                            Adulto sin identificación
                                        </option>

                                        <option value="MS">
                                            Menor sin identificación
                                        </option>

                                    </select>

                                </div>


                                <!-- IDENTIFICACIÓN -->

                                <div class="col-12 col-md-4">

                                    <label
                                        for="identificacion"
                                        class="form-label fw-semibold"
                                    >
                                        Identificación
                                    </label>

                                    <input
                                        type="text"
                                        name="identificacion"
                                        id="identificacion"
                                        class="form-control"
                                        maxlength="30"
                                        required
                                    >

                                </div>


                                <!-- NOMBRES -->

                                <div class="col-12 col-md-4">

                                    <label
                                        for="nombres"
                                        class="form-label fw-semibold"
                                    >
                                        Nombres y apellidos
                                    </label>

                                    <input
                                        type="text"
                                        name="nombres"
                                        id="nombres"
                                        class="form-control"
                                        maxlength="150"
                                        required
                                    >

                                </div>


                                <!-- FECHA NACIMIENTO -->

                                <div class="col-12 col-md-4">

                                    <label
                                        for="fecha_nacimiento"
                                        class="form-label fw-semibold"
                                    >
                                        Fecha de nacimiento
                                    </label>

                                    <input
                                        type="date"
                                        name="fecha_nacimiento"
                                        id="fecha_nacimiento"
                                        class="form-control"
                                    >

                                </div>


                                <!-- SEXO -->

                                <div class="col-12 col-md-4">

                                    <label
                                        for="sexo"
                                        class="form-label fw-semibold"
                                    >
                                        Sexo
                                    </label>

                                    <select
                                        name="sexo"
                                        id="sexo"
                                        class="form-select"
                                        required
                                    >

                                        <option value="">
                                            Seleccione...
                                        </option>

                                        <option value="H">
                                            Hombre
                                        </option>

                                        <option value="M">
                                            Mujer
                                        </option>

                                        <option value="I">
                                            Intersexual
                                        </option>

                                    </select>

                                </div>


                                <!-- ESTADO -->

                                <div class="col-12 col-md-4">

                                    <label
                                        for="estado"
                                        class="form-label fw-semibold"
                                    >
                                        Estado
                                    </label>

                                    <select
                                        name="estado"
                                        id="estado"
                                        class="form-select"
                                    >

                                        <option value="Activo" selected>
                                            Activo
                                        </option>

                                        <option value="Inactivo">
                                            Inactivo
                                        </option>

                                    </select>

                                </div>

                            </div>

                        </div>


                        <hr class="my-4">


                        <!-- INFORMACIÓN DE CONTACTO -->

                        <div class="mb-4">

                            <h5 class="fw-semibold mb-3">

                                <i class="bi bi-telephone me-2"></i>

                                Información de contacto

                            </h5>


                            <div class="row g-3">


                                <!-- EMAIL -->

                                <div class="col-12 col-md-6">

                                    <label
                                        for="email"
                                        class="form-label fw-semibold"
                                    >
                                        Correo electrónico
                                    </label>

                                    <input
                                        type="email"
                                        name="email"
                                        id="email"
                                        class="form-control"
                                        maxlength="150"
                                    >

                                </div>


                                <!-- TELEFONO -->

                                <div class="col-12 col-md-6">

                                    <label
                                        for="telefono"
                                        class="form-label fw-semibold"
                                    >
                                        Teléfono
                                    </label>

                                    <input
                                        type="text"
                                        name="telefono"
                                        id="telefono"
                                        class="form-control"
                                        maxlength="30"
                                    >

                                </div>


                                <!-- DIRECCIÓN -->

                                <div class="col-12">

                                    <label
                                        for="direccion"
                                        class="form-label fw-semibold"
                                    >
                                        Dirección
                                    </label>

                                    <input
                                        type="text"
                                        name="direccion"
                                        id="direccion"
                                        class="form-control"
                                        maxlength="200"
                                    >

                                </div>

                            </div>

                        </div>


                        <hr class="my-4">


                        <!-- UBICACIÓN -->

                        <div class="mb-4">

                            <h5 class="fw-semibold mb-3">

                                <i class="bi bi-geo-alt me-2"></i>

                                Ubicación

                            </h5>


                            <div class="row g-3">


                                <!-- PAÍS -->

                                <div class="col-12 col-md-4">

                                    <label
                                        for="paisId"
                                        class="form-label fw-semibold"
                                    >
                                        País
                                    </label>

                                    <select
                                        name="paisId"
                                        id="paisId"
                                        class="form-select"
                                    >

                                        <option value="">
                                            Seleccione un país...
                                        </option>


                                        <?php foreach ($paises as $pais): ?>

                                            <option
                                                value="<?= e($pais['id_pais']) ?>"
                                            >
                                                <?= e($pais['nombre']) ?>
                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                </div>


                                <!-- DEPARTAMENTO -->

                                <div class="col-12 col-md-4">

                                    <label
                                        for="departamentoId"
                                        class="form-label fw-semibold"
                                    >
                                        Departamento
                                    </label>

                                    <select
                                        id="departamentoId"
                                        class="form-select"
                                        disabled
                                    >

                                        <option value="">
                                            Seleccione primero un país...
                                        </option>

                                    </select>

                                    <div
                                        id="mensajeDepartamento"
                                        class="form-text"
                                    ></div>

                                </div>


                                <!-- MUNICIPIO -->

                                <div class="col-12 col-md-4">

                                    <label
                                        for="municipioId"
                                        class="form-label fw-semibold"
                                    >
                                        Municipio / Ciudad
                                    </label>

                                    <select
                                        name="municipioId"
                                        id="municipioId"
                                        class="form-select"
                                        disabled
                                    >

                                        <option value="">
                                            Seleccione primero un departamento...
                                        </option>

                                    </select>

                                </div>

                            </div>

                        </div>


                        <hr class="my-4">


                        <!-- INFORMACIÓN DEL PACIENTE -->

                        <div class="mb-4">

                            <h5 class="fw-semibold mb-3">

                                <i class="bi bi-clipboard2-pulse me-2"></i>

                                Información adicional

                            </h5>


                            <div class="row g-3">


                                <!-- EPS -->

                                <div class="col-12 col-md-6">

                                    <label
                                        for="epsId"
                                        class="form-label fw-semibold"
                                    >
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
                                            >
                                                <?= e($item['nombre']) ?>
                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                </div>


                                <!-- TIPO PACIENTE -->

<div class="col-12 col-md-6">

    <label
        for="tipo_paciente"
        class="form-label fw-semibold"
    >
        Tipo de paciente
    </label>

    <select
        name="tipo_paciente"
        id="tipo_paciente"
        class="form-select"
        required
    >

        <option value="01" selected>
            01 - Contributivo cotizante
        </option>

        <option value="02">
            02 - Contributivo beneficiario
        </option>

        <option value="03">
            03 - Contributivo adicional
        </option>

        <option value="04">
            04 - Subsidiado
        </option>

        <option value="05">
            05 - No afiliado
        </option>

        <option value="06">
            06 - Especial o Excepción cotizante
        </option>

        <option value="07">
            07 - Especial o Excepción beneficiario
        </option>

        <option value="08">
            08 - Personas privadas de la libertad (Fondo Nacional de Salud)
        </option>

        <option value="09">
            09 - Tomador / Amparado ARL
        </option>

        <option value="10">
            10 - Tomador / Amparado SOAT
        </option>

        <option value="11">
            11 - Tomador / Amparado Planes Voluntarios de Salud
        </option>

        <option value="12">
            12 - Particular
        </option>

        <option value="13">
            13 - Especial o Excepción no cotizante (Ley 352/97 - servicio militar)
        </option>

    </select>

</div>


                                <!-- INCAPACIDAD -->

                                <div class="col-12 col-md-6">

                                    <label
                                        for="incapacidad"
                                        class="form-label fw-semibold"
                                    >
                                        Incapacidad
                                    </label>

                                    <select
                                        name="incapacidad"
                                        id="incapacidad"
                                        class="form-select"
                                    >

                                        <option value="NO" selected>
                                            No
                                        </option>

                                        <option value="SI">
                                            Sí
                                        </option>

                                    </select>

                                </div>


                                <!-- ZONA -->

                                <div class="col-12 col-md-6">

                                    <label
                                        for="zona"
                                        class="form-label fw-semibold"
                                    >
                                        Zona
                                    </label>

                                    <select
                                        name="zona"
                                        id="zona"
                                        class="form-select"
                                    >

                                        <option value="">
                                            Seleccione...
                                        </option>

                                        <option value="01">
                                            Urbana
                                        </option>

                                        <option value="02">
                                            Rural
                                        </option>

                                    </select>

                                </div>

                            </div>

                        </div>


                        <!-- BOTONES -->

                        <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 pt-3">

                            <a
                                href="<?= e(url('index.php?controller=Paciente&action=index')) ?>"
                                class="btn btn-outline-secondary"
                            >

                                <i class="bi bi-x-circle me-1"></i>

                                Cancelar

                            </a>


                            <button
                                type="submit"
                                class="btn btn-primary"
                                id="btnGuardar"
                            >

                                <i class="bi bi-save me-1"></i>

                                Guardar paciente

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- JAVASCRIPT -->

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

    const mensajeDepartamento =
        document.getElementById('mensajeDepartamento');


    /*
    |--------------------------------------------------------------------------
    | URL BASE
    |--------------------------------------------------------------------------
    */

    const urlDepartamentos =
    '<?= url('index.php?controller=Paciente&action=departamentos') ?>';

const urlMunicipios =
    '<?= url('index.php?controller=Paciente&action=municipios') ?>';


    /*
    |--------------------------------------------------------------------------
    | CARGAR DEPARTAMENTOS
    |--------------------------------------------------------------------------
    */

    paisSelect.addEventListener('change', function () {

        const paisId = this.value;


        /*
        | Limpiar departamento
        */

        departamentoSelect.innerHTML =
            '<option value="">Cargando departamentos...</option>';

        departamentoSelect.disabled = true;


        /*
        | Limpiar municipio
        */

        municipioSelect.innerHTML =
            '<option value="">Seleccione primero un departamento...</option>';

        municipioSelect.disabled = true;


        /*
        | Limpiar mensaje
        */

        mensajeDepartamento.textContent = '';


        /*
        | Si no hay país
        */

        if (!paisId) {

            departamentoSelect.innerHTML =
                '<option value="">Seleccione primero un país...</option>';

            return;
        }


        /*
        | Construir URL
        */

        const url =
            urlDepartamentos +
            '&paisId=' +
            encodeURIComponent(paisId);


        /*
        | Consultar departamentos
        */

        fetch(url)

            .then(function (response) {

                if (!response.ok) {

                    throw new Error(
                        'HTTP ' + response.status
                    );
                }

                return response.json();

            })

            .then(function (data) {


                /*
                | Validar respuesta
                */

                if (!Array.isArray(data)) {

                    throw new Error(
                        data.error ||
                        'La respuesta no contiene departamentos.'
                    );
                }


                /*
                | Limpiar select
                */

                departamentoSelect.innerHTML =
                    '<option value="">Seleccione un departamento...</option>';


                /*
                | Agregar departamentos
                */

                data.forEach(function (departamento) {

                    const option =
                        document.createElement('option');

                    option.value =
                        departamento.id_departamento;

                    option.textContent =
                        departamento.nombre;

                    departamentoSelect.appendChild(option);

                });


                /*
                | Habilitar
                */

                departamentoSelect.disabled =
                    false;


                /*
                | Mensaje cuando no hay datos
                */

                if (data.length === 0) {

                    departamentoSelect.innerHTML =
                        '<option value="">No hay departamentos disponibles</option>';

                    departamentoSelect.disabled =
                        true;
                }

            })

            .catch(function (error) {

                console.error(
                    'Error al cargar departamentos:',
                    error
                );


                departamentoSelect.innerHTML =
                    '<option value="">Error al cargar departamentos</option>';

                departamentoSelect.disabled =
                    true;


                mensajeDepartamento.textContent =
                    'No fue posible cargar los departamentos.';

                mensajeDepartamento.classList.add(
                    'text-danger'
                );

            });

    });


    /*
    |--------------------------------------------------------------------------
    | CARGAR MUNICIPIOS
    |--------------------------------------------------------------------------
    */

    departamentoSelect.addEventListener('change', function () {

        const departamentoId =
            this.value;


        /*
        | Limpiar municipios
        */

        municipioSelect.innerHTML =
            '<option value="">Cargando municipios...</option>';

        municipioSelect.disabled =
            true;


        /*
        | Si no hay departamento
        */

        if (!departamentoId) {

            municipioSelect.innerHTML =
                '<option value="">Seleccione primero un departamento...</option>';

            return;
        }


        /*
        | Construir URL
        */

        const url =
            urlMunicipios +
            '&departamentoId=' +
            encodeURIComponent(
                departamentoId
            );


        /*
        | Consultar municipios
        */

        fetch(url)

            .then(function (response) {

                if (!response.ok) {

                    throw new Error(
                        'HTTP ' + response.status
                    );
                }

                return response.json();

            })

            .then(function (data) {


                /*
                | Validar respuesta
                */

                if (!Array.isArray(data)) {

                    throw new Error(
                        data.error ||
                        'La respuesta no contiene municipios.'
                    );
                }


                /*
                | Limpiar select
                */

                municipioSelect.innerHTML =
                    '<option value="">Seleccione un municipio...</option>';


                /*
                | Agregar municipios
                */

                data.forEach(function (municipio) {

                    const option =
                        document.createElement('option');

                    option.value =
                        municipio.id_municipio;

                    option.textContent =
                        municipio.nombre;

                    municipioSelect.appendChild(option);

                });


                /*
                | Habilitar
                */

                municipioSelect.disabled =
                    false;


                /*
                | Si no existen municipios
                */

                if (data.length === 0) {

                    municipioSelect.innerHTML =
                        '<option value="">No hay municipios disponibles</option>';

                    municipioSelect.disabled =
                        true;
                }

            })

            .catch(function (error) {

                console.error(
                    'Error al cargar municipios:',
                    error
                );


                municipioSelect.innerHTML =
                    '<option value="">Error al cargar municipios</option>';

                municipioSelect.disabled =
                    true;

            });

    });


    /*
    |--------------------------------------------------------------------------
    | VALIDACIÓN BÁSICA DEL FORMULARIO
    |--------------------------------------------------------------------------
    */

    document
        .getElementById('formPaciente')
        .addEventListener('submit', function (event) {

            const identificacion =
                document
                    .getElementById('identificacion')
                    .value
                    .trim();

            const nombres =
                document
                    .getElementById('nombres')
                    .value
                    .trim();


            if (identificacion === '') {

                event.preventDefault();

                alert(
                    'La identificación es obligatoria.'
                );

                document
                    .getElementById('identificacion')
                    .focus();

                return;
            }


            if (nombres === '') {

                event.preventDefault();

                alert(
                    'El nombre del paciente es obligatorio.'
                );

                document
                    .getElementById('nombres')
                    .focus();

                return;
            }

        });

});

</script>


<?php require_once __DIR__ . '/../layout/footer.php'; ?>