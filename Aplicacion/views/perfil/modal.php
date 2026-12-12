<!-- =========================================================
     MODAL MI PERFIL
     ========================================================= -->

<div
    class="modal fade"
    id="modalPerfil"
    tabindex="-1"
    aria-labelledby="modalPerfilLabel"
    aria-hidden="true"
>

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content">


            <!-- =================================================
                 ENCABEZADO
                 ================================================= -->

            <div class="modal-header bg-dark text-white">

                <div>

                    <h5
                        class="modal-title mb-1"
                        id="modalPerfilLabel"
                    >
                        <i class="bi bi-person-circle"></i>
                        Mi perfil
                    </h5>

                    <small
                        id="perfilTipo"
                        class="text-white-50"
                    >
                        Información personal
                    </small>

                </div>


                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal"
                    aria-label="Cerrar"
                ></button>

            </div>


            <!-- =================================================
                 CUERPO
                 ================================================= -->

            <div class="modal-body">


                <!-- MENSAJE -->
                <div
                    id="perfilMensaje"
                    class="alert d-none"
                    role="alert"
                ></div>


                <!-- CARGANDO -->

                <div
                    id="perfilCargando"
                    class="text-center py-4"
                >

                    <div
                        class="spinner-border text-primary"
                        role="status"
                    >
                        <span class="visually-hidden">
                            Cargando...
                        </span>
                    </div>

                    <div class="mt-2 text-muted">
                        Cargando información...
                    </div>

                </div>


                <!-- FORMULARIO -->

                <form
                    id="formPerfil"
                    method="POST"
                    autocomplete="off"
                    class="d-none"
                >

                    <!-- =================================================
                         INFORMACIÓN BÁSICA
                         ================================================= -->

                    <div class="row g-3 mb-3">


                        <!-- IDENTIFICACIÓN -->

                        <div class="col-md-6">

                            <label
                                class="form-label fw-semibold"
                            >
                                Identificación
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="perfilIdentificacion"
                                readonly
                            >

                        </div>


                        <!-- NOMBRE -->

                        <div class="col-md-6">

                            <label
                                class="form-label fw-semibold"
                            >
                                Nombre
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="perfilNombre"
                                readonly
                            >

                        </div>


                    </div>


                    <!-- =================================================
                         CORREO
                         ================================================= -->

                    <div class="mb-3">

                        <label
                            for="perfilEmail"
                            class="form-label fw-semibold"
                        >
                            <i class="bi bi-envelope"></i>
                            Correo electrónico
                        </label>

                        <input
                            type="email"
                            class="form-control"
                            id="perfilEmail"
                            name="email"
                            maxlength="191"
                            required
                        >

                    </div>


                    <!-- =================================================
                         TELÉFONO
                         ================================================= -->

                    <div
                        class="mb-3"
                        id="contenedorTelefono"
                    >

                        <label
                            for="perfilTelefono"
                            class="form-label fw-semibold"
                        >
                            <i class="bi bi-telephone"></i>
                            Número de teléfono
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="perfilTelefono"
                            name="telefono"
                            maxlength="191"
                        >

                        <div
                            id="telefonoNoDisponible"
                            class="form-text d-none"
                        >
                            La empresa no tiene actualmente un campo
                            de teléfono en la base de datos.
                        </div>

                    </div>


                    <!-- =================================================
                         CONTRASEÑA
                         ================================================= -->

                    <hr class="my-4">


                    <h6 class="fw-bold mb-3">

                        <i class="bi bi-shield-lock"></i>
                        Cambiar contraseña

                    </h6>


                    <p class="text-muted small">

                        Si no desea cambiar su contraseña,
                        deje estos campos vacíos.

                    </p>


                    <div class="row g-3">


                        <!-- CONTRASEÑA ACTUAL -->

                        <div class="col-md-4">

                            <label
                                for="passwordActual"
                                class="form-label"
                            >
                                Contraseña actual
                            </label>

                            <input
                                type="password"
                                class="form-control"
                                id="passwordActual"
                                name="password_actual"
                                autocomplete="current-password"
                            >

                        </div>


                        <!-- NUEVA -->

                        <div class="col-md-4">

                            <label
                                for="passwordNueva"
                                class="form-label"
                            >
                                Nueva contraseña
                            </label>

                            <input
                                type="password"
                                class="form-control"
                                id="passwordNueva"
                                name="password_nueva"
                                minlength="6"
                                autocomplete="new-password"
                            >

                            <div class="form-text">
                                Mínimo 6 caracteres.
                            </div>

                        </div>


                        <!-- CONFIRMAR -->

                        <div class="col-md-4">

                            <label
                                for="passwordConfirmar"
                                class="form-label"
                            >
                                Confirmar contraseña
                            </label>

                            <input
                                type="password"
                                class="form-control"
                                id="passwordConfirmar"
                                name="password_confirmar"
                                minlength="6"
                                autocomplete="new-password"
                            >

                        </div>


                    </div>


                    <!-- =================================================
                         BOTÓN
                         ================================================= -->

                    <div class="d-flex justify-content-end mt-4">

                        <button
                            type="submit"
                            class="btn btn-primary"
                            id="btnGuardarPerfil"
                        >

                            <i class="bi bi-check-circle"></i>
                            Guardar cambios

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>


<script>

document.addEventListener(
    'DOMContentLoaded',
    function ()
    {
        const modal =
            document.getElementById(
                'modalPerfil'
            );

        const form =
            document.getElementById(
                'formPerfil'
            );

        const cargando =
            document.getElementById(
                'perfilCargando'
            );

        const mensaje =
            document.getElementById(
                'perfilMensaje'
            );

        const tipo =
            document.getElementById(
                'perfilTipo'
            );

        const identificacion =
            document.getElementById(
                'perfilIdentificacion'
            );

        const nombre =
            document.getElementById(
                'perfilNombre'
            );

        const email =
            document.getElementById(
                'perfilEmail'
            );

        const telefono =
            document.getElementById(
                'perfilTelefono'
            );

        const contenedorTelefono =
            document.getElementById(
                'contenedorTelefono'
            );

        const telefonoNoDisponible =
            document.getElementById(
                'telefonoNoDisponible'
            );

        const passwordActual =
            document.getElementById(
                'passwordActual'
            );

        const passwordNueva =
            document.getElementById(
                'passwordNueva'
            );

        const passwordConfirmar =
            document.getElementById(
                'passwordConfirmar'
            );

        const btnGuardar =
            document.getElementById(
                'btnGuardarPerfil'
            );


        /*
         * =====================================================
         * MOSTRAR MENSAJE
         * =====================================================
         */
        function mostrarMensaje(
            texto,
            tipoMensaje
        )
        {
            mensaje.className =
                'alert alert-' +
                tipoMensaje;

            mensaje.textContent =
                texto;

            mensaje.classList.remove(
                'd-none'
            );
        }


        /*
         * =====================================================
         * OCULTAR MENSAJE
         * =====================================================
         */
        function ocultarMensaje()
        {
            mensaje.className =
                'alert d-none';

            mensaje.textContent =
                '';
        }


        /*
         * =====================================================
         * CARGAR PERFIL
         * =====================================================
         */
        async function cargarPerfil()
        {
            cargando.classList.remove(
                'd-none'
            );

            form.classList.add(
                'd-none'
            );

            ocultarMensaje();


            try {

                const respuesta =
                    await fetch(
                        '<?= url('index.php?controller=perfil&action=datos') ?>',
                        {
                            method: 'GET',
                            headers: {
                                'Accept':
                                    'application/json'
                            },
                            credentials: 'same-origin'
                        }
                    );


                const datos =
                    await respuesta.json();


                if (!datos.ok) {

                    throw new Error(
                        datos.mensaje ||
                        'No fue posible cargar el perfil.'
                    );
                }


                const perfil =
                    datos.perfil;


                identificacion.value =
                    perfil.identificacion || '';

                nombre.value =
                    perfil.nombre || '';

                email.value =
                    perfil.email || '';

                telefono.value =
                    perfil.telefono || '';


                passwordActual.value =
                    '';

                passwordNueva.value =
                    '';

                passwordConfirmar.value =
                    '';


                /*
                 * Tipo de usuario.
                 */
                if (
                    perfil.tipo === 'paciente'
                ) {

                    tipo.textContent =
                        'Perfil de paciente';

                    contenedorTelefono.classList.remove(
                        'd-none'
                    );

                    telefono.disabled =
                        false;

                    telefonoNoDisponible.classList.add(
                        'd-none'
                    );

                } else if (
                    perfil.tipo === 'empresa'
                ) {

                    tipo.textContent =
                        'Perfil de empresa';

                    contenedorTelefono.classList.remove(
                        'd-none'
                    );

                    telefono.value =
                        '';

                    telefono.disabled =
                        true;

                    telefonoNoDisponible.classList.remove(
                        'd-none'
                    );

                } else {

                    tipo.textContent =
                        'Perfil de funcionario';

                    contenedorTelefono.classList.add(
                        'd-none'
                    );

                    telefono.disabled =
                        true;
                }


                cargando.classList.add(
                    'd-none'
                );

                form.classList.remove(
                    'd-none'
                );

            } catch (error) {

                cargando.classList.add(
                    'd-none'
                );

                mostrarMensaje(
                    error.message ||
                    'No fue posible cargar el perfil.',
                    'danger'
                );
            }
        }


        /*
         * =====================================================
         * CUANDO SE ABRE EL MODAL
         * =====================================================
         */
        if (modal) {

            modal.addEventListener(
                'show.bs.modal',
                function ()
                {
                    cargarPerfil();
                }
            );
        }


        /*
         * =====================================================
         * GUARDAR
         * =====================================================
         */
        if (form) {

            form.addEventListener(
                'submit',
                async function (evento)
                {
                    evento.preventDefault();

                    ocultarMensaje();


                    btnGuardar.disabled =
                        true;

                    btnGuardar.innerHTML =
                        '<span class="spinner-border spinner-border-sm me-1"></span>' +
                        'Guardando...';


                    try {

                        const formulario =
                            new FormData(form);


                        const respuesta =
                            await fetch(
                                '<?= url('index.php?controller=perfil&action=actualizar') ?>',
                                {
                                    method: 'POST',
                                    body: formulario,
                                    credentials: 'same-origin'
                                }
                            );


                        const datos =
                            await respuesta.json();


                        if (!datos.ok) {

                            throw new Error(
                                datos.mensaje ||
                                'No fue posible guardar los cambios.'
                            );
                        }


                        mostrarMensaje(
                            datos.mensaje,
                            'success'
                        );


                        /*
                         * Limpiar contraseña.
                         */
                        passwordActual.value =
                            '';

                        passwordNueva.value =
                            '';

                        passwordConfirmar.value =
                            '';


                    } catch (error) {

                        mostrarMensaje(
                            error.message ||
                            'No fue posible guardar los cambios.',
                            'danger'
                        );

                    } finally {

                        btnGuardar.disabled =
                            false;

                        btnGuardar.innerHTML =
                            '<i class="bi bi-check-circle"></i> ' +
                            'Guardar cambios';
                    }
                }
            );
        }
    }
);

</script>