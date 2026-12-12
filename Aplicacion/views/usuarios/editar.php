```php
<?php
/*
 * =========================================================
 * VISTA: EDITAR USUARIO
 * =========================================================
 *
 * Este formulario se carga dentro del modal de usuarios
 * mediante AJAX.
 *
 * La firma existente NO es obligatoria de reemplazar.
 *
 * Solo se solicita una nueva firma cuando:
 *
 * - El usuario no tiene firma registrada y el rol
 *   requiere firma.
 *
 * - El usuario decide reemplazar voluntariamente
 *   la firma existente.
 *
 * =========================================================
 */
?>

<div class="modal-content">

    <!-- =====================================================
         CABECERA
    ====================================================== -->

    <div class="modal-header">

        <div class="d-flex align-items-center gap-3">

            <div class="usuario-modal-avatar">

                <i class="bi bi-person-vcard"></i>

            </div>

            <div class="usuario-nombre-modal">

                <h5 class="modal-title fw-bold mb-1">

                    Editar usuario

                </h5>

                <div class="small opacity-75">

                    Actualizar información del usuario

                </div>

            </div>

        </div>


        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="modal"
            aria-label="Cerrar"
        ></button>

    </div>


    <!-- =====================================================
         FORMULARIO
    ====================================================== -->

    <form
        method="POST"
        action="index.php?controller=usuario&action=actualizar"
        enctype="multipart/form-data"
    >

        <!-- =================================================
             ID DEL USUARIO
             IMPORTANTE:
             UsuarioController espera $_POST['id_usuario']
        ================================================== -->

        <input
            type="hidden"
            name="id_usuario"
            value="<?= (int)($usuario['id_usuario'] ?? 0) ?>"
        >


        <!-- =================================================
             CUERPO
        ================================================== -->

        <div class="modal-body">

            <div class="row g-3">


                <!-- =============================================
                     INFORMACIÓN DEL USUARIO
                ============================================== -->

                <div class="col-md-4">

                    <div class="form-seccion-usuario">

                        <div class="form-seccion-titulo-usuario">

                            <i class="bi bi-person"></i>

                            <span>

                                Información

                            </span>

                        </div>


                        <!-- TIPO IDENTIFICACIÓN -->

                        <div class="mb-3">

                            <label
                                for="tipoIdentificacionUsuario"
                                class="form-label"
                            >

                                Tipo identificación

                                <span class="text-danger">*</span>

                            </label>


                            <select
                                id="tipoIdentificacionUsuario"
                                name="tipo_identificacion"
                                class="form-select"
                                required
                            >

                                <?php

                                $tiposIdentificacion = [

                                    'CC' => 'Cédula de Ciudadanía',
                                    'CE' => 'Cédula de Extranjería',
                                    'CD' => 'Carné Diplomático',
                                    'PA' => 'Pasaporte',
                                    'SC' => 'Salvoconducto',
                                    'PE' => 'Permiso Especial',
                                    'RC' => 'Registro Civil',
                                    'TI' => 'Tarjeta de Identidad',
                                    'CN' => 'Certificado de Nacido Vivo',
                                    'AS' => 'Adulto sin identificación',
                                    'MS' => 'Menor sin identificación'

                                ];

                                ?>


                                <?php foreach (
                                    $tiposIdentificacion
                                    as $codigo => $descripcion
                                ): ?>

                                    <option
                                        value="<?= htmlspecialchars(
                                            $codigo,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>"
                                        <?= (
                                            ($usuario['tipo_identificacion'] ?? '')
                                            === $codigo
                                        )
                                            ? 'selected'
                                            : '' ?>
                                    >

                                        <?= htmlspecialchars(
                                            $codigo,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                        -

                                        <?= htmlspecialchars(
                                            $descripcion,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <!-- IDENTIFICACIÓN -->

                        <div class="mb-3">

                            <label
                                for="identificacionUsuario"
                                class="form-label"
                            >

                                Identificación

                                <span class="text-danger">*</span>

                            </label>


                            <input
                                type="text"
                                id="identificacionUsuario"
                                name="identificacion"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                    $usuario['identificacion'] ?? '',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                                maxlength="30"
                                required
                            >

                        </div>


                        <!-- NOMBRE -->

                        <div class="mb-3">

                            <label
                                for="nombreUsuario"
                                class="form-label"
                            >

                                Nombre completo

                                <span class="text-danger">*</span>

                            </label>


                            <input
                                type="text"
                                id="nombreUsuario"
                                name="nombre"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                    $usuario['nombre'] ?? '',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                                maxlength="30"
                                required
                            >

                        </div>


                        <!-- CARGO -->

                        <div>

                            <label
                                for="cargoUsuario"
                                class="form-label"
                            >

                                Cargo

                                <span class="text-danger">*</span>

                            </label>


                            <input
                                type="text"
                                id="cargoUsuario"
                                name="cargo"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                    $usuario['cargo'] ?? '',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                                maxlength="50"
                                required
                            >

                        </div>

                    </div>

                </div>


                <!-- =============================================
                     CONFIGURACIÓN
                ============================================== -->

                <div class="col-md-4">

                    <div class="form-seccion-usuario">

                        <div class="form-seccion-titulo-usuario">

                            <i class="bi bi-gear"></i>

                            <span>

                                Configuración

                            </span>

                        </div>


                        <!-- ROL -->

                        <div class="mb-3">

                            <label
                                for="rolUsuario"
                                class="form-label"
                            >

                                Rol

                                <span class="text-danger">*</span>

                            </label>


                            <select
                                id="rolUsuario"
                                name="rol"
                                class="form-select"
                                required
                            >

                                <?php

                                $rolesPermitidos = [

                                    'Administrador',
                                    'Facturacion',
                                    'Bacteriologo',
                                    'Auxiliar',
                                    'Invitado'

                                ];

                                ?>


                                <?php foreach (
                                    $rolesPermitidos
                                    as $rol
                                ): ?>

                                    <option
                                        value="<?= htmlspecialchars(
                                            $rol,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>"
                                        <?= (
                                            ($usuario['rol'] ?? '')
                                            === $rol
                                        )
                                            ? 'selected'
                                            : '' ?>
                                    >

                                        <?= htmlspecialchars(
                                            $rol,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <!-- SEDE -->

                        <div class="mb-3">

                            <label
                                for="sedeUsuario"
                                class="form-label"
                            >

                                Sede

                            </label>


                            <select
                                id="sedeUsuario"
                                name="sedeId"
                                class="form-select"
                            >

                                <option value="">

                                    Sin sede

                                </option>


                                <?php if (!empty($sedes)): ?>

                                    <?php foreach (
                                        $sedes
                                        as $sede
                                    ): ?>

                                        <option
                                            value="<?= (int)(
                                                $sede['id_sede'] ?? 0
                                            ) ?>"
                                            <?= (
                                                isset($usuario['sedeId']) &&
                                                (int)$usuario['sedeId']
                                                ===
                                                (int)(
                                                    $sede['id_sede']
                                                    ?? 0
                                                )
                                            )
                                                ? 'selected'
                                                : '' ?>
                                        >

                                            <?= htmlspecialchars(
                                                $sede['nombre'] ?? '',
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>

                                        </option>

                                    <?php endforeach; ?>

                                <?php endif; ?>

                            </select>

                        </div>


                        <!-- EMAIL -->

                        <div class="mb-3">

                            <label
                                for="emailUsuario"
                                class="form-label"
                            >

                                Correo electrónico

                                <span class="text-danger">*</span>

                            </label>


                            <input
                                type="email"
                                id="emailUsuario"
                                name="email"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                    $usuario['email'] ?? '',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                                maxlength="50"
                                required
                            >

                        </div>


                        <!-- ESTADO -->

                        <div>

                            <label
                                for="estadoUsuario"
                                class="form-label"
                            >

                                Estado

                                <span class="text-danger">*</span>

                            </label>


                            <select
                                id="estadoUsuario"
                                name="estado"
                                class="form-select"
                                required
                            >

                                <option
                                    value="Activo"
                                    <?= (
                                        ($usuario['estado'] ?? '')
                                        === 'Activo'
                                    )
                                        ? 'selected'
                                        : '' ?>
                                >

                                    Activo

                                </option>


                                <option
                                    value="Inactivo"
                                    <?= (
                                        ($usuario['estado'] ?? '')
                                        === 'Inactivo'
                                    )
                                        ? 'selected'
                                        : '' ?>
                                >

                                    Inactivo

                                </option>

                            </select>

                        </div>

                    </div>

                </div>


                <!-- =============================================
                     ACCESO
                ============================================== -->

                <div class="col-md-4">

                    <div class="form-seccion-usuario">

                        <div class="form-seccion-titulo-usuario">

                            <i class="bi bi-shield-lock"></i>

                            <span>

                                Acceso

                            </span>

                        </div>


                        <!-- CONTRASEÑA -->

                        <div class="mb-3">

                            <label
                                for="passwordUsuario"
                                class="form-label"
                            >

                                Nueva contraseña

                            </label>


                            <input
                                type="password"
                                id="passwordUsuario"
                                name="password"
                                class="form-control"
                                minlength="6"
                                maxlength="100"
                                autocomplete="new-password"
                            >


                            <div class="form-text">

                                Deje vacío para conservar la actual.

                            </div>

                        </div>


                        <!-- AUTORIZA -->

                        <div class="mb-3">

                            <label
                                for="autorizaUsuario"
                                class="form-label"
                            >

                                Autoriza

                            </label>


                            <input
                                type="text"
                                id="autorizaUsuario"
                                name="autoriza"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                    $usuario['autoriza'] ?? '',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                                maxlength="10"
                            >

                        </div>


                        <!-- FIRMA -->

                        <?php

                        $firmaActual =
                            trim(
                                $usuario['firma'] ?? ''
                            );

                        $tieneFirma =
                            $firmaActual !== '';

                        ?>


                        <div
                            id="contenedorFirmaUsuario"
                            data-tiene-firma="<?= $tieneFirma ? '1' : '0' ?>"
                        >

                            <label class="form-label">

                                Firma

                            </label>


                            <?php if ($tieneFirma): ?>

                                <!-- =================================
                                     FIRMA EXISTENTE
                                ================================== -->

                                <div
                                    class="firma-preview-usuario"
                                    id="firmaActualUsuario"
                                >

                                    <img
                                        src="<?= htmlspecialchars(
                                            $firmaActual,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>"
                                        alt="Firma actual"
                                    >


                                    <div class="mt-2">

                                        <small class="text-muted">

                                            Firma registrada

                                        </small>

                                    </div>

                                </div>


                                <!-- BOTÓN REEMPLAZAR -->

                                <button
                                    type="button"
                                    class="btn btn-outline-primary btn-sm w-100 mb-2"
                                    id="btnReemplazarFirmaUsuario"
                                >

                                    <i class="bi bi-pencil-square me-1"></i>

                                    Reemplazar firma

                                </button>


                                <!-- INPUT PARA NUEVA FIRMA -->

                                <div
                                    id="contenedorNuevaFirmaUsuario"
                                    style="display:none;"
                                >

                                    <input
                                        type="file"
                                        id="firmaUsuario"
                                        name="firma"
                                        class="form-control"
                                        accept=".png,.jpg,.jpeg,image/png,image/jpeg"
                                        data-tiene-firma="1"
                                    >

                                    <div class="form-text">

                                        Seleccione una nueva imagen solo para reemplazar la actual.

                                    </div>

                                </div>


                            <?php else: ?>

                                <!-- =================================
                                     SIN FIRMA
                                ================================== -->

                                <input
                                    type="file"
                                    id="firmaUsuario"
                                    name="firma"
                                    class="form-control"
                                    accept=".png,.jpg,.jpeg,image/png,image/jpeg"
                                    data-tiene-firma="0"
                                >


                                <div class="form-text">

                                    Para Administrador y Bacteriólogo
                                    la firma es obligatoria.

                                </div>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- =================================================
             PIE DEL MODAL
        ================================================== -->

        <div class="modal-footer">

            <button
                type="button"
                class="btn btn-light"
                data-bs-dismiss="modal"
            >

                <i class="bi bi-x-lg me-1"></i>

                Cancelar

            </button>


            <button
                type="submit"
                class="btn btn-primary"
            >

                <i class="bi bi-check-lg me-1"></i>

                Actualizar usuario

            </button>

        </div>

    </form>

</div>


<script>

/*
|--------------------------------------------------------------------------
| INICIALIZAR FIRMA DEL FORMULARIO
|--------------------------------------------------------------------------
|
| IMPORTANTE:
| Este formulario se carga mediante AJAX.
| Por eso este script se ejecuta inmediatamente después
| de insertar el HTML del formulario.
|
*/

(function ()
{

    const rol =
        document.getElementById(
            'rolUsuario'
        );


    const contenedor =
        document.getElementById(
            'contenedorFirmaUsuario'
        );


    const input =
        document.getElementById(
            'firmaUsuario'
        );


    const botonReemplazar =
        document.getElementById(
            'btnReemplazarFirmaUsuario'
        );


    const contenedorNuevaFirma =
        document.getElementById(
            'contenedorNuevaFirmaUsuario'
        );


    /*
     * ---------------------------------------------------------
     * MOSTRAR / OCULTAR SECCIÓN DE FIRMA
     * ---------------------------------------------------------
     */

    function actualizarFirma()
    {

        if (!rol || !contenedor)
        {
            return;
        }


        const requiereFirma =
            rol.value === 'Administrador' ||
            rol.value === 'Bacteriologo';


        /*
         * Si el rol requiere firma,
         * mostramos la sección.
         */

        if (requiereFirma)
        {

            contenedor.style.display =
                'block';

        }
        else
        {

            contenedor.style.display =
                'none';

        }


        /*
         * Si existe firma:
         *
         * NO obligamos a seleccionar
         * una nueva firma.
         *
         * Si no existe:
         *
         * la firma será obligatoria
         * para los roles correspondientes.
         */

        if (input)
        {

            const tieneFirma =
                input.getAttribute(
                    'data-tiene-firma'
                ) === '1';


            input.required =
                requiereFirma &&
                !tieneFirma;

        }

    }


    /*
     * ---------------------------------------------------------
     * EJECUTAR AL CARGAR
     * ---------------------------------------------------------
     */

    actualizarFirma();


    /*
     * ---------------------------------------------------------
     * CAMBIO DE ROL
     * ---------------------------------------------------------
     */

    if (rol)
    {

        rol.addEventListener(
            'change',
            actualizarFirma
        );

    }


    /*
     * ---------------------------------------------------------
     * REEMPLAZAR FIRMA
     * ---------------------------------------------------------
     */

    if (
        botonReemplazar &&
        contenedorNuevaFirma
    )
    {

        botonReemplazar.addEventListener(
            'click',
            function ()
            {

                /*
                 * Mostrar el campo de archivo.
                 */

                contenedorNuevaFirma.style.display =
                    'block';


                /*
                 * Ocultar el botón.
                 */

                botonReemplazar.style.display =
                    'none';


                /*
                 * Abrir directamente
                 * el selector de archivos.
                 *
                 * Esto es lo importante para
                 * el reemplazo de la firma.
                 */

                if (input)
                {

                    input.click();

                }

            }
        );

    }


    /*
     * ---------------------------------------------------------
     * CAMBIO DEL ARCHIVO
     * ---------------------------------------------------------
     */

    if (input)
    {

        input.addEventListener(
            'change',
            function ()
            {

                if (
                    this.files &&
                    this.files.length > 0
                )
                {

                    /*
                     * Hay una nueva firma.
                     */

                    this.required =
                        false;

                }
                else
                {

                    const tieneFirma =
                        this.getAttribute(
                            'data-tiene-firma'
                        ) === '1';


                    this.required =
                        (
                            rol &&
                            (
                                rol.value === 'Administrador' ||
                                rol.value === 'Bacteriologo'
                            ) &&
                            !tieneFirma
                        );

                }

            }
        );

    }

})();

</script>

<input
    type="hidden"
    name="id_usuario"
    value="<?= (int)($usuario['id_usuario'] ?? 0) ?>"
>
