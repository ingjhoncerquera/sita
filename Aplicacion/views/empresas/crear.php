<?php

require_once __DIR__ . '/../layout/header.php';

?>

<div class="container-fluid py-4">

    <!-- =========================================================
         ENCABEZADO
    ========================================================== -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">

                <i class="bi bi-building-add me-2"></i>

                Nueva empresa

            </h2>

            <p class="text-muted mb-0">

                Registre una nueva empresa en el sistema.

            </p>

        </div>


        <div class="mt-3 mt-md-0">

            <a
                href="<?= e(url('index.php?controller=Empresa&action=index')) ?>"
                class="btn btn-outline-secondary"
            >

                <i class="bi bi-arrow-left me-1"></i>

                Volver

            </a>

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


    <!-- =========================================================
         FORMULARIO
    ========================================================== -->
    <div class="card border-0 shadow-sm">


        <!-- =====================================================
             CABECERA
        ====================================================== -->
        <div class="card-header bg-white border-0 py-3">

            <h5 class="mb-0 fw-semibold">

                <i class="bi bi-building me-2"></i>

                Información de la empresa

            </h5>

        </div>


        <!-- =====================================================
             CUERPO
        ====================================================== -->
        <div class="card-body">

            <form
                method="POST"
                action="<?= e(url('index.php?controller=Empresa&action=guardar')) ?>"
            >


                <div class="row g-3">


                    <!-- =================================================
                         NIT
                    ================================================== -->
                    <div class="col-md-6">

                        <label
                            for="nit"
                            class="form-label fw-semibold"
                        >

                            NIT

                            <span class="text-danger">
                                *
                            </span>

                        </label>


                        <input
                            type="text"
                            id="nit"
                            name="nit"
                            class="form-control"
                            maxlength="530"
                            value="<?= e($_POST['nit'] ?? '') ?>"
                            required
                            autocomplete="off"
                        >


                        <div class="form-text">

                            Número de identificación tributaria.

                        </div>

                    </div>


                    <!-- =================================================
                         CÓDIGO
                    ================================================== -->
                    <div class="col-md-6">

                        <label
                            for="codigo"
                            class="form-label fw-semibold"
                        >

                            Código

                            <span class="text-danger">
                                *
                            </span>

                        </label>


                        <input
                            type="text"
                            id="codigo"
                            name="codigo"
                            class="form-control"
                            maxlength="20"
                            value="<?= e($_POST['codigo'] ?? '') ?>"
                            required
                            autocomplete="off"
                        >

                    </div>


                    <!-- =================================================
                         NOMBRE
                    ================================================== -->
                    <div class="col-md-8">

                        <label
                            for="nombre"
                            class="form-label fw-semibold"
                        >

                            Nombre de la empresa

                            <span class="text-danger">
                                *
                            </span>

                        </label>


                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            class="form-control"
                            maxlength="50"
                            value="<?= e($_POST['nombre'] ?? '') ?>"
                            required
                            autocomplete="off"
                        >

                    </div>


                    <!-- =================================================
                         SIGLA
                    ================================================== -->
                    <div class="col-md-4">

                        <label
                            for="sigla"
                            class="form-label fw-semibold"
                        >

                            Sigla

                            <span class="text-danger">
                                *
                            </span>

                        </label>


                        <input
                            type="text"
                            id="sigla"
                            name="sigla"
                            class="form-control"
                            maxlength="50"
                            value="<?= e($_POST['sigla'] ?? '') ?>"
                            required
                            autocomplete="off"
                        >

                    </div>


                    <!-- =================================================
                         TIPO
                    ================================================== -->
                    <div class="col-md-6">

                        <label
                            for="tipo"
                            class="form-label fw-semibold"
                        >

                            Tipo

                            <span class="text-danger">
                                *
                            </span>

                        </label>


                        <select
                            id="tipo"
                            name="tipo"
                            class="form-select"
                            required
                        >

                            <option value="">
                                Seleccione el tipo
                            </option>


                            <option
                                value="Particular"
                                <?= (($_POST['tipo'] ?? '') === 'Particular') ? 'selected' : '' ?>
                            >
                                Particular
                            </option>


                            <option
                                value="Empresa"
                                <?= (($_POST['tipo'] ?? '') === 'Empresa') ? 'selected' : '' ?>
                            >
                                Empresa
                            </option>


                            <option
                                value="Eps"
                                <?= (($_POST['tipo'] ?? '') === 'Eps') ? 'selected' : '' ?>
                            >
                                EPS
                            </option>


                            <option
                                value="Ese"
                                <?= (($_POST['tipo'] ?? '') === 'Ese') ? 'selected' : '' ?>
                            >
                                ESE
                            </option>

                        </select>

                    </div>


                    <!-- =================================================
                         ESTADO
                    ================================================== -->
                    <div class="col-md-6">

                        <label
                            for="estado"
                            class="form-label fw-semibold"
                        >

                            Estado

                        </label>


                        <select
                            id="estado"
                            name="estado"
                            class="form-select"
                        >

                            <option
                                value="Activo"
                                <?= (($_POST['estado'] ?? 'Activo') === 'Activo') ? 'selected' : '' ?>
                            >
                                Activo
                            </option>


                            <option
                                value="Inactivo"
                                <?= (($_POST['estado'] ?? '') === 'Inactivo') ? 'selected' : '' ?>
                            >
                                Inactivo
                            </option>

                        </select>

                    </div>


                    <!-- =================================================
                         MUNICIPIO
                    ================================================== -->
                    <div class="col-md-6">

                        <label
                            for="municipioId"
                            class="form-label fw-semibold"
                        >

                            Municipio

                            <span class="text-danger">
                                *
                            </span>

                        </label>


                        <select
                            id="municipioId"
                            name="municipioId"
                            class="form-select"
                            required
                        >

                            <option value="">
                                Seleccione el municipio
                            </option>


                            <?php if (!empty($municipios)): ?>

                                <?php foreach ($municipios as $municipio): ?>

                                    <option
                                        value="<?= e($municipio['id_municipio']) ?>"
                                        <?= ((int)($_POST['municipioId'] ?? 0) === (int)$municipio['id_municipio']) ? 'selected' : '' ?>
                                    >

                                        <?= e($municipio['nombre']) ?>

                                    </option>

                                <?php endforeach; ?>

                            <?php endif; ?>

                        </select>

                    </div>


                </div>


                <!-- =====================================================
                     CAMPOS OBLIGATORIOS
                ====================================================== -->
                <div class="mt-4">

                    <small class="text-muted">

                        <span class="text-danger">
                            *
                        </span>

                        Campos obligatorios.

                    </small>

                </div>


                <!-- =====================================================
                     BOTONES
                ====================================================== -->
                <div class="d-flex justify-content-end gap-2 mt-4">


                    <a
                        href="<?= e(url('index.php?controller=Empresa&action=index')) ?>"
                        class="btn btn-outline-secondary"
                    >

                        <i class="bi bi-x-lg me-1"></i>

                        Cancelar

                    </a>


                    <button
                        type="submit"
                        class="btn btn-primary"
                    >

                        <i class="bi bi-check-lg me-1"></i>

                        Registrar empresa

                    </button>


                </div>


            </form>

        </div>


    </div>


</div>


<?php

require_once __DIR__ . '/../layout/footer.php';

?>