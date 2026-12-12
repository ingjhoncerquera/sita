<?php
require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/navbar.php';
?>

<div class="container py-4">

    <!-- ENCABEZADO -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

        <div>
            <h2 class="mb-1">Nuevo CUPS</h2>

            <p class="text-muted mb-0">
                Registrar un nuevo código y procedimiento CUPS.
            </p>
        </div>

        <a
            href="<?= url('index.php?controller=Cups&action=index') ?>"
            class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            Volver
        </a>

    </div>


    <!-- MENSAJE DE ERROR -->
    <?php if (!empty($_SESSION['mensaje_error'])): ?>

        <div class="alert alert-danger alert-dismissible fade show" role="alert">

            <?= e($_SESSION['mensaje_error']) ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>

        <?php unset($_SESSION['mensaje_error']); ?>

    <?php endif; ?>


    <!-- FORMULARIO -->
    <div class="card shadow-sm border-0">

        <div class="card-body">

            <form
                action="<?= url('index.php?controller=Cups&action=guardar') ?>"
                method="POST">

                <div class="row g-3">

                    <!-- CÓDIGO -->
                    <div class="col-md-4">

                        <label for="codigo" class="form-label fw-semibold">
                            Código CUPS <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="codigo"
                            name="codigo"
                            maxlength="50"
                            required
                            autocomplete="off"
                            value="<?= e($_POST['codigo'] ?? '') ?>"
                            placeholder="Ej: 890201">

                        <div class="form-text">
                            Ingrese el código correspondiente al procedimiento.
                        </div>

                    </div>


                    <!-- NOMBRE -->
                    <div class="col-md-8">

                        <label for="nombre" class="form-label fw-semibold">
                            Nombre <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="nombre"
                            name="nombre"
                            maxlength="255"
                            required
                            autocomplete="off"
                            value="<?= e($_POST['nombre'] ?? '') ?>"
                            placeholder="Nombre del procedimiento CUPS">

                    </div>


                    <!-- DESCRIPCIÓN -->
                    <div class="col-12">

                        <label for="descripcion" class="form-label fw-semibold">
                            Descripción
                        </label>

                        <textarea
                            class="form-control"
                            id="descripcion"
                            name="descripcion"
                            rows="4"
                            maxlength="1000"
                            placeholder="Descripción del procedimiento, si aplica..."><?= e($_POST['descripcion'] ?? '') ?></textarea>

                    </div>

                </div>


                <!-- BOTONES -->
                <div class="d-flex justify-content-end gap-2 mt-4">

                    <a
                        href="<?= url('index.php?controller=Cups&action=index') ?>"
                        class="btn btn-outline-secondary">

                        <i class="bi bi-x-circle me-1"></i>
                        Cancelar

                    </a>

                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="bi bi-save me-1"></i>
                        Guardar CUPS

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<?php
require_once __DIR__ . '/../layout/footer.php';
?>