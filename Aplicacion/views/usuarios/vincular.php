<?php
/*
 * =========================================================
 * VISTA: VINCULAR ÁREAS A USUARIO
 * =========================================================
 *
 * Variables recibidas desde UsuarioController::vincular():
 *
 * $usuario
 * $areas
 * $areasUsuario
 *
 * =========================================================
 */

$usuarioId = (int) ($usuario['id_usuario'] ?? 0);

$nombreUsuario = $usuario['nombre'] ?? '';

$identificacionUsuario =
    $usuario['identificacion'] ?? '';

$rolUsuario =
    $usuario['rol'] ?? '';

$areasUsuario = is_array($areasUsuario)
    ? array_map('intval', $areasUsuario)
    : [];
?>

<div class="modal-content usuario-vincular-modal">

    <!-- =====================================================
         CABECERA
         ====================================================== -->
    <div class="modal-header">

        <div class="d-flex align-items-center gap-3">

            <div class="usuario-vincular-icono">
                <i class="bi bi-link-45deg"></i>
            </div>

            <div>

                <h5 class="modal-title mb-1">
                    Vincular áreas
                </h5>

                <div class="usuario-vincular-subtitulo">
                    Asignación de áreas al usuario
                </div>

            </div>

        </div>

        <button
            type="button"
            class="btn-close btn-close-white"
            data-bs-dismiss="modal"
            aria-label="Cerrar">
        </button>

    </div>


    <!-- =====================================================
         CUERPO
         ====================================================== -->
    <div class="modal-body">

        <!-- Información del usuario -->
        <div class="usuario-vincular-usuario mb-3">

            <div class="usuario-vincular-avatar">
                <i class="bi bi-person-fill"></i>
            </div>

            <div class="flex-grow-1">

                <div class="usuario-vincular-nombre">
                    <?= htmlspecialchars(
                        $nombreUsuario,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </div>

                <div class="usuario-vincular-datos">

                    <span>
                        <i class="bi bi-credit-card-2-front me-1"></i>
                        <?= htmlspecialchars(
                            $identificacionUsuario,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </span>

                    <span class="mx-2 text-muted">
                        •
                    </span>

                    <span>
                        <i class="bi bi-person-badge me-1"></i>
                        <?= htmlspecialchars(
                            $rolUsuario,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </span>

                </div>

            </div>

        </div>


        <!-- Información -->
        <div class="alert alert-primary usuario-vincular-info">

            <i class="bi bi-info-circle-fill me-2"></i>

            <span>
                Seleccione las áreas en las que este usuario podrá
                trabajar. Puede seleccionar una o varias áreas.
            </span>

        </div>


        <!-- =================================================
             FORMULARIO
             ================================================== -->
        <form
            id="formVincularAreasUsuario"
            method="POST"
            action="index.php?controller=usuario&action=guardarVinculaciones"
        >

            <input
                type="hidden"
                name="usuarioId"
                value="<?= $usuarioId ?>"
            >


            <!-- Encabezado áreas -->
            <div class="d-flex align-items-center justify-content-between mb-2">

                <div class="fw-semibold text-dark">

                    <i class="bi bi-diagram-3 me-2 text-primary"></i>

                    Áreas disponibles

                </div>

                <span
                    class="badge rounded-pill bg-light text-dark border"
                    id="contadorAreasSeleccionadas"
                >
                    <?= count($areasUsuario) ?> seleccionadas
                </span>

            </div>


            <!-- =================================================
                 LISTADO DE ÁREAS
                 ================================================== -->
            <div class="row g-2">

                <?php if (!empty($areas)): ?>

                    <?php foreach ($areas as $area): ?>

                        <?php

                        $idArea = (int) (
                            $area['id_area'] ?? 0
                        );

                        $nombreArea = $area['nombre'] ?? '';

                        $seleccionada =
                            in_array(
                                $idArea,
                                $areasUsuario,
                                true
                            );

                        ?>

                        <div class="col-12 col-md-6">

                            <label
                                class="area-vinculacion-item <?= $seleccionada ? 'seleccionada' : '' ?>"
                                for="areaUsuario<?= $idArea ?>"
                            >

                                <div class="form-check m-0">

                                    <input
                                        class="form-check-input area-checkbox"
                                        type="checkbox"
                                        name="areas[]"
                                        value="<?= $idArea ?>"
                                        id="areaUsuario<?= $idArea ?>"
                                        <?= $seleccionada ? 'checked' : '' ?>
                                    >

                                    <span class="form-check-label ms-2">

                                        <?= htmlspecialchars(
                                            $nombreArea,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </span>

                                </div>

                                <i class="bi bi-check-circle-fill area-check-icon"></i>

                            </label>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="col-12">

                        <div class="alert alert-warning mb-0">

                            <i class="bi bi-exclamation-triangle me-2"></i>

                            No hay áreas disponibles para realizar
                            la vinculación.

                        </div>

                    </div>

                <?php endif; ?>

            </div>

        </form>

    </div>


    <!-- =====================================================
         PIE DEL MODAL
         ====================================================== -->
    <div class="modal-footer">

        <button
            type="button"
            class="btn btn-light border"
            data-bs-dismiss="modal"
        >
            <i class="bi bi-x-lg me-1"></i>
            Cancelar
        </button>

        <button
            type="submit"
            form="formVincularAreasUsuario"
            class="btn btn-primary"
            <?= empty($areas) ? 'disabled' : '' ?>
        >
            <i class="bi bi-check-lg me-1"></i>
            Guardar vinculaciones
        </button>

    </div>

</div>


<style>

/* =========================================================
   MODAL VINCULACIÓN
   ========================================================= */

.usuario-vincular-modal {

    border: 0;

    border-radius: 16px;

    overflow: hidden;

    box-shadow:
        0 15px 40px rgba(0, 0, 0, .15);
}


/* =========================================================
   CABECERA
   ========================================================= */

.usuario-vincular-modal .modal-header {

    background:
        linear-gradient(
            135deg,
            #0d6efd 0%,
            #0b5ed7 100%
        );

    color: #fff;

    border: 0;

    padding: .95rem 1.25rem;
}


.usuario-vincular-modal .modal-title {

    font-weight: 700;

    font-size: 1.05rem;
}


.usuario-vincular-subtitulo {

    font-size: .76rem;

    opacity: .88;
}


.usuario-vincular-icono {

    width: 42px;

    height: 42px;

    border-radius: 12px;

    background: rgba(255, 255, 255, .16);

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 1.35rem;

    flex-shrink: 0;
}


/* =========================================================
   CUERPO
   ========================================================= */

.usuario-vincular-modal .modal-body {

    background: #f8f9fa;

    padding: 1.15rem 1.25rem;
}


/* =========================================================
   INFORMACIÓN USUARIO
   ========================================================= */

.usuario-vincular-usuario {

    display: flex;

    align-items: center;

    gap: .85rem;

    background: #fff;

    border: 1px solid #e9ecef;

    border-radius: 12px;

    padding: .8rem .9rem;
}


.usuario-vincular-avatar {

    width: 42px;

    height: 42px;

    border-radius: 50%;

    background: #e7f1ff;

    color: #0d6efd;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 1.15rem;

    flex-shrink: 0;
}


.usuario-vincular-nombre {

    font-weight: 700;

    color: #212529;

    font-size: .92rem;
}


.usuario-vincular-datos {

    margin-top: .15rem;

    color: #6c757d;

    font-size: .76rem;
}


/* =========================================================
   ALERTA
   ========================================================= */

.usuario-vincular-info {

    display: flex;

    align-items: flex-start;

    font-size: .78rem;

    margin-bottom: 1rem;

    padding: .7rem .85rem;

    border-radius: 10px;
}


/* =========================================================
   ÁREAS
   ========================================================= */

.area-vinculacion-item {

    position: relative;

    display: flex;

    align-items: center;

    justify-content: space-between;

    min-height: 48px;

    background: #fff;

    border: 1px solid #e2e6ea;

    border-radius: 10px;

    padding: .65rem .8rem;

    cursor: pointer;

    transition:
        border-color .15s ease,
        background-color .15s ease,
        box-shadow .15s ease;
}


.area-vinculacion-item:hover {

    border-color: #86b7fe;

    background: #f8fbff;
}


.area-vinculacion-item.seleccionada {

    border-color: #0d6efd;

    background: #f0f6ff;

    box-shadow:
        0 2px 7px rgba(13, 110, 253, .08);
}


.area-vinculacion-item .form-check {

    display: flex;

    align-items: center;

    min-width: 0;
}


.area-vinculacion-item .form-check-input {

    width: 18px;

    height: 18px;

    margin-top: 0;

    cursor: pointer;

    flex-shrink: 0;
}


.area-vinculacion-item .form-check-label {

    color: #343a40;

    font-size: .82rem;

    font-weight: 500;

    cursor: pointer;
}


.area-check-icon {

    color: #0d6efd;

    font-size: .9rem;

    opacity: 0;

    transition: opacity .15s ease;
}


.area-vinculacion-item.seleccionada .area-check-icon {

    opacity: 1;
}


/* =========================================================
   PIE
   ========================================================= */

.usuario-vincular-modal .modal-footer {

    background: #fff;

    border-top: 1px solid #e9ecef;

    padding: .75rem 1.25rem;
}


.usuario-vincular-modal .btn {

    border-radius: 8px;

    font-size: .82rem;

    padding: .45rem .8rem;
}


/* =========================================================
   RESPONSIVE
   ========================================================= */

@media (max-width: 575.98px) {

    .usuario-vincular-modal .modal-body {

        padding: 1rem;
    }

    .usuario-vincular-modal .modal-footer {

        padding: .7rem 1rem;
    }

    .usuario-vincular-modal .modal-footer .btn {

        flex: 1;
    }

    .usuario-vincular-datos {

        display: flex;

        flex-direction: column;

        gap: .15rem;
    }

    .usuario-vincular-datos .mx-2 {

        display: none;
    }
}

</style>


<script>

(function () {

    /*
     * =====================================================
     * ACTUALIZAR CONTADOR
     * =====================================================
     */

    function actualizarContador() {

        const checkboxes =
            document.querySelectorAll(
                '#formVincularAreasUsuario .area-checkbox'
            );

        let seleccionadas = 0;

        checkboxes.forEach(function (checkbox) {

            if (checkbox.checked) {

                seleccionadas++;

            }

        });


        const contador =
            document.getElementById(
                'contadorAreasSeleccionadas'
            );


        if (contador) {

            contador.textContent =
                seleccionadas +
                (
                    seleccionadas === 1
                        ? ' seleccionada'
                        : ' seleccionadas'
                );
        }

    }


    /*
     * =====================================================
     * CAMBIO VISUAL DE LAS ÁREAS
     * =====================================================
     */

    document
        .querySelectorAll(
            '#formVincularAreasUsuario .area-checkbox'
        )
        .forEach(function (checkbox) {

            checkbox.addEventListener(
                'change',
                function () {

                    const item =
                        this.closest(
                            '.area-vinculacion-item'
                        );


                    if (!item) {

                        return;
                    }


                    if (this.checked) {

                        item.classList.add(
                            'seleccionada'
                        );

                    } else {

                        item.classList.remove(
                            'seleccionada'
                        );
                    }


                    actualizarContador();

                }
            );

        });


    /*
     * =====================================================
     * INICIALIZAR
     * =====================================================
     */

    actualizarContador();

})();

</script>