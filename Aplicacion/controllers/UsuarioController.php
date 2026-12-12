<?php

require_once __DIR__ . '/../models/UsuarioModel.php';

class UsuarioController
{
    private $modelo;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->modelo = new UsuarioModel();
    }


    /**
     * =====================================================
     * LISTADO DE USUARIOS
     * =====================================================
     */
    public function index()
    {
        $buscar = trim($_GET['buscar'] ?? '');

        $pagina = isset($_GET['pagina'])
            ? (int) $_GET['pagina']
            : 1;

        $por_pagina = isset($_GET['por_pagina'])
            ? (int) $_GET['por_pagina']
            : 10;

        /*
         * Valores permitidos para mostrar por página.
         */
        $valoresPermitidos = [10, 20, 50, 100];

        if (!in_array($por_pagina, $valoresPermitidos, true)) {
            $por_pagina = 10;
        }

        /*
         * La página nunca puede ser menor que 1.
         */
        if ($pagina < 1) {
            $pagina = 1;
        }

        /*
         * Total de registros.
         */
        $total = $this->modelo->contar($buscar);

        /*
         * Total de páginas.
         */
        $total_paginas = $total > 0
            ? (int) ceil($total / $por_pagina)
            : 1;

        /*
         * Si la página solicitada supera el total,
         * regresamos a la última página disponible.
         */
        if ($pagina > $total_paginas) {
            $pagina = $total_paginas;
        }

        /*
         * Cálculo del desplazamiento.
         */
        $inicio = ($pagina - 1) * $por_pagina;

        /*
         * Obtener usuarios.
         */
        $usuarios = $this->modelo->listar(
            $buscar,
            $inicio,
            $por_pagina
        );

        /*
         * Obtener sedes para formularios.
         */
        $sedes = $this->modelo->listarSedes();

        /*
         * Cargar vista.
         */
        require_once __DIR__ . '/../views/usuarios/index.php';
    }


    /**
     * =====================================================
     * FORMULARIO CREAR
     * =====================================================
     */
    public function crear()
    {
        /*
         * Obtener sedes disponibles.
         */
        $sedes = $this->modelo->listarSedes();

        /*
         * Obtener áreas disponibles.
         */
        $areas = $this->modelo->listarAreas();

        /*
         * Cargar formulario.
         */
        require_once __DIR__ . '/../views/usuarios/crear.php';
    }


    /**
     * =====================================================
     * GUARDAR USUARIO
     * =====================================================
     */
    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            $this->redirigirConError(
                'Solicitud no válida.'
            );

            return;
        }


        /*
         * Recibir datos.
         */
        $tipo_identificacion = trim(
            $_POST['tipo_identificacion'] ?? ''
        );

        $identificacion = trim(
            $_POST['identificacion'] ?? ''
        );

        $nombre = trim(
            $_POST['nombre'] ?? ''
        );

        $cargo = trim(
            $_POST['cargo'] ?? ''
        );

        $autoriza = trim(
            $_POST['autoriza'] ?? ''
        );

        $rol = trim(
            $_POST['rol'] ?? ''
        );

        $email = trim(
            $_POST['email'] ?? ''
        );

        $password = $_POST['password'] ?? '';

        $estado = trim(
            $_POST['estado'] ?? 'Activo'
        );

        $sedeId = isset($_POST['sedeId'])
            && $_POST['sedeId'] !== ''
            ? (int) $_POST['sedeId']
            : null;


        /*
         * =================================================
         * ÁREAS / VINCULACIONES
         * =================================================
         */
        $areasSeleccionadas =
            $this->obtenerAreasSeleccionadas();


        /*
         * =================================================
         * VALIDACIONES
         * =================================================
         */

        if (
            $tipo_identificacion === '' ||
            $identificacion === '' ||
            $nombre === '' ||
            $cargo === '' ||
            $rol === '' ||
            $email === '' ||
            $password === ''
        ) {

            $this->redirigirConError(
                'Por favor complete todos los campos obligatorios.'
            );

            return;
        }


        /*
         * Validar correo.
         */
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $this->redirigirConError(
                'El correo electrónico no tiene un formato válido.'
            );

            return;
        }


        /*
         * Validar contraseña.
         */
        if (strlen($password) < 6) {

            $this->redirigirConError(
                'La contraseña debe tener mínimo 6 caracteres.'
            );

            return;
        }


        /*
         * Validar rol.
         */
        $rolesPermitidos = [
            'Administrador',
            'Facturacion',
            'Bacteriologo',
            'Auxiliar',
            'Invitado'
        ];

        if (!in_array($rol, $rolesPermitidos, true)) {

            $this->redirigirConError(
                'El rol seleccionado no es válido.'
            );

            return;
        }


        /*
         * =================================================
         * VINCULACIONES
         * =================================================
         */
        if ($rol === 'Invitado') {

            $areasSeleccionadas = [];
        }


        /*
         * Validar identificación única.
         */
        $usuarioExistente =
            $this->modelo->obtenerPorIdentificacion(
                $identificacion
            );

        if ($usuarioExistente) {

            $this->redirigirConError(
                'La identificación ingresada ya está registrada.'
            );

            return;
        }


        /*
         * Validar estado.
         */
        if (!in_array(
            $estado,
            ['Activo', 'Inactivo'],
            true
        )) {

            $estado = 'Activo';
        }


        /*
         * =================================================
         * FIRMA
         * =================================================
         */
        $firma = null;

        if ($this->rolRequiereFirma($rol)) {

            try {

                $firma = $this->procesarFirma(true);

            } catch (Exception $e) {

                $this->redirigirConError(
                    $e->getMessage()
                );

                return;
            }
        }


        /*
         * =================================================
         * PREPARAR DATOS
         * =================================================
         */
        $datos = [

            'tipo_identificacion' => $tipo_identificacion,

            'identificacion' => $identificacion,

            'nombre' => $nombre,

            'cargo' => $cargo,

            'firma' => $firma,

            'autoriza' => $autoriza !== ''
                ? $autoriza
                : null,

            'rol' => $rol,

            'email' => $email,

            'password' => password_hash(
                $password,
                PASSWORD_DEFAULT
            ),

            'estado' => $estado,

            'token' => null,

            'sedeId' => $sedeId
        ];


        /*
         * =================================================
         * CREAR USUARIO Y VINCULACIONES
         * =================================================
         */
        try {

            $this->modelo->iniciarTransaccion();


            $resultado =
                $this->modelo->crear(
                    $datos
                );


            if (!$resultado) {

                $this->modelo->cancelarTransaccion();


                if ($firma !== null) {

                    $this->eliminarFirma($firma);
                }


                $this->redirigirConError(
                    'No fue posible registrar el usuario.'
                );

                return;
            }


            /*
             * Obtener ID generado.
             */
            $usuarioId =
                $this->modelo->obtenerUltimoId();


            if ($usuarioId <= 0) {

                throw new Exception(
                    'No fue posible obtener el usuario registrado.'
                );
            }


            /*
             * Guardar áreas.
             */
            $this->modelo->guardarVinculaciones(
                $usuarioId,
                $areasSeleccionadas
            );


            /*
             * Confirmar todo.
             */
            $this->modelo->confirmarTransaccion();


            $this->redirigirConExito(
                'Usuario registrado correctamente.'
            );

            return;

        } catch (Throwable $e) {

            $this->modelo->cancelarTransaccion();


            if ($firma !== null) {

                $this->eliminarFirma($firma);
            }


            $this->redirigirConError(
                'Ocurrió un error al registrar el usuario.'
            );
        }
    }


    /**
     * =====================================================
     * FORMULARIO EDITAR
     * =====================================================
     */
    public function editar()
    {
        $id = isset($_GET['id'])
            ? (int) $_GET['id']
            : 0;


        if ($id <= 0) {

            $this->redirigirConError(
                'Usuario no válido.'
            );

            return;
        }


        /*
         * Obtener usuario.
         */
        $usuario = $this->modelo->obtenerPorId($id);


        if (!$usuario) {

            $this->redirigirConError(
                'El usuario solicitado no existe.'
            );

            return;
        }


        /*
         * Obtener sedes.
         */
        $sedes = $this->modelo->listarSedes();


        /*
         * Obtener áreas disponibles.
         */
        $areas = $this->modelo->listarAreas();


        /*
         * Obtener áreas actualmente vinculadas.
         */
        $areasUsuario =
            $this->modelo->obtenerAreasUsuario($id);


        /*
         * Cargar formulario.
         */
        require_once __DIR__ . '/../views/usuarios/editar.php';
    }


    /**
     * =====================================================
     * ACTUALIZAR USUARIO
     * =====================================================
     */
    public function actualizar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            $this->redirigirConError(
                'Solicitud no válida.'
            );

            return;
        }


        /*
         * ID.
         */
        $id = isset($_POST['id_usuario'])
            ? (int) $_POST['id_usuario']
            : 0;


        if ($id <= 0) {

            $this->redirigirConError(
                'Usuario no válido.'
            );

            return;
        }


        /*
         * Obtener usuario actual.
         */
        $usuarioActual =
            $this->modelo->obtenerPorId($id);


        if (!$usuarioActual) {

            $this->redirigirConError(
                'El usuario solicitado no existe.'
            );

            return;
        }


        /*
         * Recibir datos.
         */
        $tipo_identificacion = trim(
            $_POST['tipo_identificacion'] ?? ''
        );

        $identificacion = trim(
            $_POST['identificacion'] ?? ''
        );

        $nombre = trim(
            $_POST['nombre'] ?? ''
        );

        $cargo = trim(
            $_POST['cargo'] ?? ''
        );

        $autoriza = trim(
            $_POST['autoriza'] ?? ''
        );

        $rol = trim(
            $_POST['rol'] ?? ''
        );

        $email = trim(
            $_POST['email'] ?? ''
        );

        $password = $_POST['password'] ?? '';

        $estado = trim(
            $_POST['estado'] ?? 'Activo'
        );

        $sedeId = isset($_POST['sedeId'])
            && $_POST['sedeId'] !== ''
            ? (int) $_POST['sedeId']
            : null;


        /*
         * =================================================
         * ÁREAS / VINCULACIONES
         * =================================================
         */
        $areasSeleccionadas =
            $this->obtenerAreasSeleccionadas();


        /*
         * =================================================
         * VALIDACIONES
         * =================================================
         */

        if (
            $tipo_identificacion === '' ||
            $identificacion === '' ||
            $nombre === '' ||
            $cargo === '' ||
            $rol === '' ||
            $email === ''
        ) {

            $this->redirigirConError(
                'Por favor complete todos los campos obligatorios.'
            );

            return;
        }


        /*
         * Validar correo.
         */
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $this->redirigirConError(
                'El correo electrónico no tiene un formato válido.'
            );

            return;
        }


        /*
         * Validar contraseña.
         */
        if (
            $password !== '' &&
            strlen($password) < 6
        ) {

            $this->redirigirConError(
                'La nueva contraseña debe tener mínimo 6 caracteres.'
            );

            return;
        }


        /*
         * Validar rol.
         */
        $rolesPermitidos = [
            'Administrador',
            'Facturacion',
            'Bacteriologo',
            'Auxiliar',
            'Invitado'
        ];

        if (!in_array($rol, $rolesPermitidos, true)) {

            $this->redirigirConError(
                'El rol seleccionado no es válido.'
            );

            return;
        }


        /*
         * =================================================
         * VINCULACIONES
         * =================================================
         */
        if ($rol === 'Invitado') {

            $areasSeleccionadas = [];

        } else {

            $areasSeleccionadas =
                $this->modelo->obtenerAreasUsuario($id);
        }


        /*
         * Validar identificación única.
         */
        $usuarioExistente =
            $this->modelo->obtenerPorIdentificacion(
                $identificacion,
                $id
            );

        if ($usuarioExistente) {

            $this->redirigirConError(
                'La identificación ingresada ya está registrada en otro usuario.'
            );

            return;
        }


        /*
         * Validar estado.
         */
        if (!in_array(
            $estado,
            ['Activo', 'Inactivo'],
            true
        )) {

            $estado = 'Activo';
        }


        /*
         * =================================================
         * FIRMA
         * =================================================
         */
        $firmaActual =
            isset($usuarioActual['firma'])
                ? trim((string)$usuarioActual['firma'])
                : '';

        $firmaNueva = null;


        /*
         * Determinar si realmente se seleccionó
         * un archivo nuevo.
         */
        $hayNuevaFirma = false;

        if (
            isset($_FILES['firma']) &&
            is_array($_FILES['firma']) &&
            isset($_FILES['firma']['error'])
        ) {

            $hayNuevaFirma =
                (int)$_FILES['firma']['error'] !== UPLOAD_ERR_NO_FILE;
        }


        /*
         * Si el rol requiere firma:
         *
         * - Con firma nueva: reemplazar.
         * - Sin firma nueva y con firma anterior:
         *   conservar.
         * - Sin ninguna firma: exigirla.
         */
        if ($this->rolRequiereFirma($rol)) {

            if ($hayNuevaFirma) {

                try {

                    $firmaNueva =
                        $this->procesarFirma(false);

                } catch (Exception $e) {

                    $this->redirigirConError(
                        $e->getMessage()
                    );

                    return;
                }

            } elseif ($firmaActual === '') {

                $this->redirigirConError(
                    'Para los roles Administrador y Bacteriólogo debe registrar una firma.'
                );

                return;
            }

        } else {

            /*
             * Para otros roles:
             *
             * Si el usuario selecciona una firma nueva,
             * también permitimos reemplazarla.
             */
            if ($hayNuevaFirma) {

                try {

                    $firmaNueva =
                        $this->procesarFirma(false);

                } catch (Exception $e) {

                    $this->redirigirConError(
                        $e->getMessage()
                    );

                    return;
                }
            }
        }


        /*
         * Determinar firma final.
         */
        if ($firmaNueva !== null) {

            $firmaFinal = $firmaNueva;

        } elseif ($firmaActual !== '') {

            $firmaFinal = $firmaActual;

        } else {

            $firmaFinal = null;
        }


        /*
         * =================================================
         * PREPARAR DATOS
         * =================================================
         */
        $datos = [

            'tipo_identificacion' => $tipo_identificacion,

            'identificacion' => $identificacion,

            'nombre' => $nombre,

            'cargo' => $cargo,

            'firma' => $firmaFinal,

            'autoriza' => $autoriza !== ''
                ? $autoriza
                : null,

            'rol' => $rol,

            'email' => $email,

            'password' => $password,

            'estado' => $estado,

            'sedeId' => $sedeId
        ];


        /*
         * Si se escribió una contraseña nueva,
         * la encriptamos.
         */
        if ($password !== '') {

            $datos['password'] = password_hash(
                $password,
                PASSWORD_DEFAULT
            );
        }


        /*
         * =================================================
         * ACTUALIZAR USUARIO Y VINCULACIONES
         * =================================================
         */
        try {

            $this->modelo->iniciarTransaccion();


            $resultado =
                $this->modelo->actualizar(
                    $id,
                    $datos
                );


            if (!$resultado) {

                $this->modelo->cancelarTransaccion();


                if ($firmaNueva !== null) {

                    $this->eliminarFirma(
                        $firmaNueva
                    );
                }


                $this->redirigirConError(
                    'No fue posible actualizar el usuario.'
                );

                return;
            }


            /*
             * Actualizar vinculaciones.
             */
            $resultadoVinculaciones =
                $this->modelo->guardarVinculaciones(
                    $id,
                    $areasSeleccionadas
                );


            if (!$resultadoVinculaciones) {

                throw new Exception(
                    'No fue posible actualizar las vinculaciones del usuario.'
                );
            }


            /*
             * Confirmar cambios.
             */
            $this->modelo->confirmarTransaccion();


            /*
             * Si se reemplazó correctamente la firma,
             * eliminar la anterior.
             */
            if (
                $firmaNueva !== null &&
                $firmaActual !== '' &&
                $firmaActual !== $firmaNueva
            ) {

                $this->eliminarFirma(
                    $firmaActual
                );
            }


            $this->redirigirConExito(
                'Usuario actualizado correctamente.'
            );

            return;

        } catch (Throwable $e) {

            /*
             * Revertir cambios.
             */
            $this->modelo->cancelarTransaccion();


            /*
             * Eliminar solamente la nueva firma.
             */
            if ($firmaNueva !== null) {

                $this->eliminarFirma(
                    $firmaNueva
                );
            }


            $this->redirigirConError(
                'Ocurrió un error al actualizar el usuario.'
            );
        }
    }


    /**
     * =====================================================
     * VINCULAR ÁREAS A USUARIO
     * =====================================================
     */
    public function vincular()
    {
        $id = isset($_GET['id'])
            ? (int) $_GET['id']
            : 0;


        /*
         * Validar ID.
         */
        if ($id <= 0) {

            http_response_code(400);

            echo '
                <div class="alert alert-danger mb-0">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Usuario no válido.
                </div>
            ';

            return;
        }


        /*
         * Obtener usuario.
         */
        $usuario =
            $this->modelo->obtenerPorId($id);


        if (!$usuario) {

            http_response_code(404);

            echo '
                <div class="alert alert-danger mb-0">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    El usuario solicitado no existe.
                </div>
            ';

            return;
        }


        /*
         * Los usuarios Invitado no pueden tener
         * vinculaciones de áreas.
         */
        if (($usuario['rol'] ?? '') === 'Invitado') {

            echo '
                <div class="alert alert-warning mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Los usuarios con rol Invitado no pueden tener vinculaciones de áreas.
                </div>
            ';

            return;
        }


        /*
         * Obtener todas las áreas disponibles.
         */
        $areas =
            $this->modelo->listarAreas();


        /*
         * Obtener áreas actuales.
         */
        $areasUsuario =
            $this->modelo->obtenerAreasUsuario($id);


        /*
         * Cargar vista.
         */
        require_once __DIR__ . '/../views/usuarios/vincular.php';
    }


    /**
     * =====================================================
     * GUARDAR VINCULACIONES
     * =====================================================
     */
    public function guardarVinculaciones()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            $this->redirigirConError(
                'Solicitud no válida.'
            );

            return;
        }


        /*
         * ID del usuario.
         */
        $usuarioId = isset($_POST['usuarioId'])
            ? (int) $_POST['usuarioId']
            : 0;


        if ($usuarioId <= 0) {

            $this->redirigirConError(
                'Usuario no válido.'
            );

            return;
        }


        /*
         * Obtener usuario.
         */
        $usuario =
            $this->modelo->obtenerPorId($usuarioId);


        if (!$usuario) {

            $this->redirigirConError(
                'El usuario solicitado no existe.'
            );

            return;
        }


        /*
         * Los usuarios Invitado no pueden
         * tener vinculaciones.
         */
        if (($usuario['rol'] ?? '') === 'Invitado') {

            $this->redirigirConError(
                'Los usuarios con rol Invitado no pueden tener vinculaciones de áreas.'
            );

            return;
        }


        /*
         * Obtener áreas.
         */
        $areasSeleccionadas =
            $this->obtenerAreasSeleccionadas();


        if (!is_array($areasSeleccionadas)) {

            $areasSeleccionadas = [];
        }


        /*
         * Guardar vinculaciones.
         */
        try {

            $this->modelo->iniciarTransaccion();


            $resultado =
                $this->modelo->guardarVinculaciones(
                    $usuarioId,
                    $areasSeleccionadas
                );


            if (!$resultado) {

                $this->modelo->cancelarTransaccion();

                $this->redirigirConError(
                    'No fue posible guardar las vinculaciones.'
                );

                return;
            }


            /*
             * Confirmar cambios.
             */
            $this->modelo->confirmarTransaccion();


            $this->redirigirConExito(
                'Las áreas del usuario fueron actualizadas correctamente.'
            );

            return;

        } catch (Throwable $e) {

            $this->modelo->cancelarTransaccion();


            $this->redirigirConError(
                'Ocurrió un error al guardar las vinculaciones.'
            );
        }
    }


    /**
     * =====================================================
     * CAMBIAR ESTADO
     * =====================================================
     */
    public function cambiarEstado()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            $this->redirigirConError(
                'Solicitud no válida.'
            );

            return;
        }


        $id = isset($_POST['id'])
            ? (int) $_POST['id']
            : 0;

        $estado = trim(
            $_POST['estado'] ?? ''
        );


        if ($id <= 0) {

            $this->redirigirConError(
                'Usuario no válido.'
            );

            return;
        }


        if (!in_array(
            $estado,
            ['Activo', 'Inactivo'],
            true
        )) {

            $this->redirigirConError(
                'Estado no válido.'
            );

            return;
        }


        try {

            $resultado =
                $this->modelo->cambiarEstado(
                    $id,
                    $estado
                );


            if ($resultado) {

                $mensaje = $estado === 'Activo'
                    ? 'Usuario activado correctamente.'
                    : 'Usuario desactivado correctamente.';

                $this->redirigirConExito(
                    $mensaje
                );

                return;
            }


            $this->redirigirConError(
                'No fue posible cambiar el estado del usuario.'
            );

        } catch (PDOException $e) {

            $this->redirigirConError(
                'Ocurrió un error al cambiar el estado del usuario.'
            );
        }
    }


    /**
     * =====================================================
     * OBTENER ÁREAS SELECCIONADAS
     * =====================================================
     */
    private function obtenerAreasSeleccionadas()
    {
        $areas = $_POST['areas'] ?? [];


        if (!is_array($areas)) {

            return [];
        }


        $areasLimpias = [];


        foreach ($areas as $areaId) {

            $areaId = (int) $areaId;


            if ($areaId > 0) {

                $areasLimpias[$areaId] = $areaId;
            }
        }


        return array_values(
            $areasLimpias
        );
    }


    /**
     * =====================================================
     * VERIFICAR SI EL ROL REQUIERE FIRMA
     * =====================================================
     */
    private function rolRequiereFirma($rol)
    {
        return in_array(
            $rol,
            [
                'Administrador',
                'Bacteriologo'
            ],
            true
        );
    }


    /**
     * =====================================================
     * PROCESAR FIRMA
     * =====================================================
     */
    private function procesarFirma($obligatoria = false)
    {
        /*
         * No se recibió archivo.
         */
        if (
            !isset($_FILES['firma']) ||
            !isset($_FILES['firma']['error'])
        ) {

            if ($obligatoria) {

                throw new Exception(
                    'Debe cargar una imagen de firma.'
                );
            }

            return null;
        }


        $archivo = $_FILES['firma'];


        /*
         * Si no se seleccionó archivo.
         */
        if (
            $archivo['error'] === UPLOAD_ERR_NO_FILE
        ) {

            if ($obligatoria) {

                throw new Exception(
                    'Debe cargar una imagen de firma.'
                );
            }

            return null;
        }


        /*
         * Error durante la carga.
         */
        if (
            $archivo['error'] !== UPLOAD_ERR_OK
        ) {

            throw new Exception(
                'No fue posible cargar la imagen de firma. Código de carga: ' .
                (int)$archivo['error']
            );
        }


        /*
         * Tamaño máximo: 2 MB.
         */
        $maximo = 2 * 1024 * 1024;

        if (
            !isset($archivo['size']) ||
            $archivo['size'] <= 0
        ) {

            throw new Exception(
                'La imagen de firma está vacía o no es válida.'
            );
        }


        if ($archivo['size'] > $maximo) {

            throw new Exception(
                'La imagen de firma no puede superar los 2 MB.'
            );
        }


        /*
         * Validar archivo temporal.
         */
        if (
            !isset($archivo['tmp_name']) ||
            !is_uploaded_file($archivo['tmp_name'])
        ) {

            throw new Exception(
                'El archivo de firma no es válido.'
            );
        }


        /*
         * Validar MIME real.
         */
        $finfo = new finfo(
            FILEINFO_MIME_TYPE
        );

        $mime = $finfo->file(
            $archivo['tmp_name']
        );


        $tiposPermitidos = [

            'image/png' => 'png',

            'image/jpeg' => 'jpg'

        ];


        if (
            !isset($tiposPermitidos[$mime])
        ) {

            throw new Exception(
                'La firma debe ser una imagen PNG, JPG o JPEG.'
            );
        }


        /*
         * Confirmar que realmente sea una imagen.
         */
        $informacionImagen =
            @getimagesize(
                $archivo['tmp_name']
            );

        if ($informacionImagen === false) {

            throw new Exception(
                'El archivo seleccionado no es una imagen válida.'
            );
        }


        /*
         * Crear carpeta.
         */
        $directorio =
            __DIR__ .
            '/../public/uploads/firmas';


        if (!is_dir($directorio)) {

            if (
                !mkdir(
                    $directorio,
                    0755,
                    true
                )
            ) {

                throw new Exception(
                    'No fue posible crear la carpeta para las firmas.'
                );
            }
        }


        /*
         * Verificar escritura.
         */
        if (!is_writable($directorio)) {

            throw new Exception(
                'La carpeta de firmas no tiene permisos de escritura.'
            );
        }


        /*
         * Nombre seguro.
         */
        try {

            $aleatorio =
                bin2hex(
                    random_bytes(8)
                );

        } catch (Exception $e) {

            $aleatorio =
                uniqid();
        }


        $extension =
            $tiposPermitidos[$mime];


        $nombreArchivo =
            'firma_' .
            date('Ymd_His') .
            '_' .
            $aleatorio .
            '.' .
            $extension;


        $rutaFisica =
            $directorio .
            '/' .
            $nombreArchivo;


        /*
         * Mover archivo.
         */
        if (
            !move_uploaded_file(
                $archivo['tmp_name'],
                $rutaFisica
            )
        ) {

            throw new Exception(
                'No fue posible guardar la imagen de firma.'
            );
        }


        /*
         * Ruta almacenada en BD.
         */
        return 'public/uploads/firmas/' .
            $nombreArchivo;
    }


    /**
     * =====================================================
     * ELIMINAR FIRMA
     * =====================================================
     */
    private function eliminarFirma($ruta)
    {
        if (
            $ruta === null ||
            trim($ruta) === ''
        ) {

            return;
        }


        /*
         * Evitar eliminar rutas externas.
         */
        $directorioFirmas =
            realpath(
                __DIR__ .
                '/../public/uploads/firmas'
            );


        if ($directorioFirmas === false) {

            return;
        }


        /*
         * Ruta recibida.
         */
        $rutaFisica =
            __DIR__ .
            '/../' .
            ltrim(
                $ruta,
                '/\\'
            );


        if (!file_exists($rutaFisica)) {

            return;
        }


        $rutaReal =
            realpath($rutaFisica);


        if ($rutaReal === false) {

            return;
        }


        /*
         * Confirmar que está dentro de firmas.
         */
        $directorioFirmasNormalizado =
            rtrim(
                $directorioFirmas,
                DIRECTORY_SEPARATOR
            ) .
            DIRECTORY_SEPARATOR;


        if (
            strpos(
                $rutaReal,
                $directorioFirmasNormalizado
            ) !== 0
        ) {

            return;
        }


        /*
         * Eliminar.
         */
        @unlink($rutaReal);
    }


    /**
     * =====================================================
     * REDIRECCIÓN CON ERROR
     * =====================================================
     */
    private function redirigirConError($mensaje)
    {
        $_SESSION['error'] = $mensaje;

        header(
            'Location: index.php?controller=usuario&action=index'
        );

        exit;
    }


    /**
     * =====================================================
     * REDIRECCIÓN CON ÉXITO
     * =====================================================
     */
    private function redirigirConExito($mensaje)
    {
        $_SESSION['success'] = $mensaje;

        header(
            'Location: index.php?controller=usuario&action=index'
        );

        exit;
    }
}