<?php
/*
 * =========================================================
 * VISTA: CREAR USUARIO
 * =========================================================
 *
 * Esta vista se carga dentro del modal de Usuarios.
 */
?>

<div class="modal-content usuario-formulario-compacto">

    <!-- =====================================================
         CABECERA
    ====================================================== -->

    <div class="modal-header">

        <div class="d-flex align-items-center gap-2">

            <div class="usuario-avatar-compacto">
                <i class="bi bi-person-plus-fill"></i>
            </div>

            <div>
                <h5 class="modal-title mb-0" id="modalUsuarioLabel">
                    Nuevo usuario
                </h5>

                <small class="text-white-50">
                    Registrar usuario del sistema
                </small>
            </div>

        </div>

        <button
            type="button"
            class="btn-close btn-close-white"
            data-bs-dismiss="modal"
            aria-label="Cerrar"
        ></button>

    </div>


    <!-- =====================================================
         FORMULARIO
    ====================================================== -->

    <form
        method="POST"
        action="index.php?controller=usuario&action=guardar"
        enctype="multipart/form-data"
    >

        <div class="modal-body usuario-modal-body-compacto">

            <!-- =================================================
                 INFORMACIÓN DEL USUARIO
            ================================================== -->

            <div class="usuario-card-compacta">

                <div class="usuario-card-titulo">
                    <i class="bi bi-person-vcard"></i>
                    <span>Información del usuario</span>
                </div>

                <div class="row g-2">

                    <!-- TIPO IDENTIFICACIÓN -->

                    <div class="col-md-4">

                        <label
                            for="tipo_identificacion"
                            class="form-label"
                        >
                            Tipo identificación
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            class="form-select form-select-sm"
                            id="tipo_identificacion"
                            name="tipo_identificacion"
                            required
                        >

                            <option value="">Seleccione...</option>

                            <option value="CC">
                                CC - Cédula de ciudadanía
                            </option>

                            <option value="CE">
                                CE - Cédula de extranjería
                            </option>

                            <option value="CD">CD</option>

                            <option value="PA">
                                PA - Pasaporte
                            </option>

                            <option value="SC">SC</option>

                            <option value="PE">PE</option>

                            <option value="RC">RC</option>

                            <option value="TI">
                                TI - Tarjeta de identidad
                            </option>

                            <option value="CN">CN</option>

                            <option value="AS">AS</option>

                            <option value="MS">MS</option>

                        </select>

                    </div>


                    <!-- IDENTIFICACIÓN -->

                    <div class="col-md-8">

                        <label
                            for="identificacion"
                            class="form-label"
                        >
                            Identificación
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            class="form-control form-control-sm"
                            id="identificacion"
                            name="identificacion"
                            maxlength="30"
                            required
                            autocomplete="off"
                            placeholder="Número de identificación"
                        >

                    </div>


                    <!-- NOMBRE -->

                    <div class="col-md-6">

                        <label
                            for="nombre"
                            class="form-label"
                        >
                            Nombre completo
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            class="form-control form-control-sm"
                            id="nombre"
                            name="nombre"
                            maxlength="30"
                            required
                            autocomplete="off"
                            placeholder="Nombre completo"
                        >

                    </div>


                    <!-- CARGO -->

                    <div class="col-md-6">

                        <label
                            for="cargo"
                            class="form-label"
                        >
                            Cargo
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            class="form-control form-control-sm"
                            id="cargo"
                            name="cargo"
                            maxlength="50"
                            required
                            autocomplete="off"
                            placeholder="Cargo"
                        >

                    </div>

                </div>

            </div>


            <!-- =================================================
                 CONFIGURACIÓN
            ================================================== -->

            <div class="usuario-card-compacta mt-2">

                <div class="usuario-card-titulo">
                    <i class="bi bi-gear"></i>
                    <span>Configuración</span>
                </div>

                <div class="row g-2">

                    <!-- ROL -->

                    <div class="col-md-6">

                        <label
                            for="rolUsuario"
                            class="form-label"
                        >
                            Rol
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            class="form-select form-select-sm"
                            id="rolUsuario"
                            name="rol"
                            required
                            onchange="actualizarCampoFirmaUsuario(this);"
                        >

                            <option value="">
                                Seleccione...
                            </option>

                            <option value="Administrador">
                                Administrador
                            </option>

                            <option value="Facturacion">
                                Facturacion
                            </option>

                            <option value="Bacteriologo">
                                Bacteriologo
                            </option>

                            <option value="Auxiliar">
                                Auxiliar
                            </option>

                            <option value="Invitado">
                                Invitado
                            </option>

                        </select>

                    </div>


                    <!-- SEDE -->

                    <div class="col-md-6">

                        <label
                            for="sedeId"
                            class="form-label"
                        >
                            Sede
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            class="form-select form-select-sm"
                            id="sedeId"
                            name="sedeId"
                            required
                        >

                            <option value="">
                                Seleccione...
                            </option>

                            <?php foreach (($sedes ?? []) as $sede): ?>

                                <option
                                    value="<?= (int)($sede['id_sede'] ?? 0) ?>"
                                >
                                    <?= htmlspecialchars(
                                        $sede['nombre'] ?? '',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- CORREO -->

                    <div class="col-md-8">

                        <label
                            for="email"
                            class="form-label"
                        >
                            Correo electrónico
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="email"
                            class="form-control form-control-sm"
                            id="email"
                            name="email"
                            maxlength="50"
                            required
                            autocomplete="email"
                            placeholder="correo@ejemplo.com"
                        >

                    </div>


                    <!-- ESTADO -->

                    <div class="col-md-4">

                        <label
                            for="estado"
                            class="form-label"
                        >
                            Estado
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            class="form-select form-select-sm"
                            id="estado"
                            name="estado"
                            required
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


            <!-- =================================================
                 ACCESO
            ================================================== -->

            <div class="usuario-card-compacta mt-2">

                <div class="usuario-card-titulo">
                    <i class="bi bi-shield-lock"></i>
                    <span>Acceso al sistema</span>
                </div>

                <div class="row g-2">

                    <!-- CONTRASEÑA -->

                    <div class="col-md-6">

                        <label
                            for="password"
                            class="form-label"
                        >
                            Contraseña
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="password"
                            class="form-control form-control-sm"
                            id="password"
                            name="password"
                            minlength="6"
                            maxlength="100"
                            required
                            autocomplete="new-password"
                            placeholder="Mínimo 6 caracteres"
                        >

                    </div>


                    <!-- AUTORIZA -->

                    <div class="col-md-6">

                        <label
                            for="autoriza"
                            class="form-label"
                        >
                            Autoriza
                        </label>

                        <input
                            type="text"
                            class="form-control form-control-sm"
                            id="autoriza"
                            name="autoriza"
                            maxlength="10"
                            autocomplete="off"
                            placeholder="Código o autorización"
                        >

                    </div>


                    <!-- FIRMA -->

                    <div
                        class="col-12"
                        id="contenedorFirmaUsuario"
                        style="display:none;"
                    >

                        <label
                            for="firmaUsuario"
                            class="form-label"
                        >
                            Firma
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="file"
                            class="form-control form-control-sm"
                            id="firmaUsuario"
                            name="firma"
                            accept="image/*"
                        >

                        <div class="form-text">
                            Requerida para los roles Administrador y Bacteriologo.
                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- =====================================================
             PIE DEL MODAL
        ====================================================== -->

        <div class="modal-footer">

            <button
                type="button"
                class="btn btn-light btn-sm"
                data-bs-dismiss="modal"
            >
                <i class="bi bi-x-circle me-1"></i>
                Cancelar
            </button>

            <button
                type="submit"
                class="btn btn-primary btn-sm"
            >
                <i class="bi bi-person-plus me-1"></i>
                Crear usuario
            </button>

        </div>

    </form>

</div>