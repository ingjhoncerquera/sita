<?php 

require_once __DIR__ . '/../layout/header.php'; 
require_once __DIR__ . '/../layout/navbar.php'; 
 
?> 
 
<style> 
 
/* 
|-------------------------------------------------------------------------- 
| ESTILOS DE USUARIOS 
|-------------------------------------------------------------------------- 
*/ 
 
.usuario-modal .modal-dialog {
 
    max-width: 900px;
 
}
 
 
.usuario-modal .modal-content { 
 
    border: 0; 
    border-radius: 18px; 
    overflow: hidden; 
 
} 
 
 
.usuario-modal .modal-header { 
 
    background: linear-gradient( 
        135deg, 
        #0d6efd 0%, 
        #0b5ed7 100% 
    ); 
 
    color: #ffffff; 
    border: 0; 
    padding: .75rem 1rem; 
 
} 
 
 
.usuario-modal .modal-header .btn-close { 
 
    filter: brightness(0) invert(1); 
    opacity: .9; 
 
} 
 
 
.usuario-modal .modal-body { 
 
    background: #f8f9fa; 
    padding: .85rem; 
 
} 
 
 
.usuario-modal .modal-footer { 
 
    background: #ffffff; 
    border-top: 1px solid #e9ecef; 
 
    padding: .65rem 1rem; 
 
} 
 
 
.usuario-modal .modal-title { 
 
    font-weight: 700; 
    font-size: 1.05rem;
 
} 
 
 
.usuario-modal .form-label { 
 
    font-size: .82rem; 
    margin-bottom: .3rem; 
    font-weight: 600;
 
} 
 
 
.usuario-modal .form-control, 
.usuario-modal .form-select { 
 
    border-radius: 8px; 
    font-size: .88rem;
    min-height: 36px;
 
} 
 
 
.usuario-modal .form-control:focus, 
.usuario-modal .form-select:focus { 
 
    border-color: #86b7fe; 
 
    box-shadow: 
        0 0 0 .2rem rgba(13,110,253,.12); 
 
} 
 
 
.usuario-modal .form-control:disabled, 
.usuario-modal .form-select:disabled { 
 
    background-color: #e9ecef; 
    cursor: not-allowed; 
 
} 
 
 
/* 
|-------------------------------------------------------------------------- 
| SECCIONES DEL FORMULARIO 
|-------------------------------------------------------------------------- 
*/ 
 
.form-seccion-usuario { 
 
    height: 100%; 
    background: #ffffff; 
    border: 1px solid #e9ecef; 
    border-radius: 12px; 
    padding: .85rem; 
 
} 
 
 
.form-seccion-titulo-usuario { 
 
    display: flex; 
    align-items: center; 
    gap: .5rem; 
 
    font-weight: 700; 
    font-size: .92rem;
    color: #212529; 
 
    border-bottom: 1px solid #e9ecef; 
    padding-bottom: .5rem; 
    margin-bottom: .7rem; 
 
} 
 
 
.form-seccion-titulo-usuario i { 
 
    color: #0d6efd; 
    font-size: 1rem; 
 
} 
 
 
/* 
|-------------------------------------------------------------------------- 
| AVATAR DEL MODAL 
|-------------------------------------------------------------------------- 
*/ 
 
.usuario-modal-avatar { 
 
    width: 38px; 
    height: 38px; 
 
    display: inline-flex; 
    align-items: center; 
    justify-content: center; 
 
    border-radius: 50%; 
 
    background: rgba(255,255,255,.18); 
 
    font-size: 1.1rem; 
 
} 
 
 
.usuario-nombre-modal { 
 
    max-width: 600px; 
 
} 
 
 
/* 
|-------------------------------------------------------------------------- 
| CARGANDO MODAL 
|-------------------------------------------------------------------------- 
*/ 
 
.usuario-modal-cargando { 
 
    min-height: 200px; 
 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    flex-direction: column; 
 
} 
 
 
/* 
|-------------------------------------------------------------------------- 
| FIRMA 
|-------------------------------------------------------------------------- 
*/ 
 
#contenedorFirmaUsuario { 
 
    display: none; 
 
} 
 
 
.firma-preview-usuario { 
 
    border: 1px solid #dee2e6; 
    border-radius: 10px; 
    padding: 8px; 
 
    background: #f8f9fa; 
 
    text-align: center; 
 
    margin-bottom: 10px; 
 
} 
 
 
.firma-preview-usuario img { 
 
    max-width: 100%; 
    max-height: 100px; 
 
    object-fit: contain; 
 
} 
 
 
/* 
|-------------------------------------------------------------------------- 
| BOTONES DEL FORMULARIO 
|-------------------------------------------------------------------------- 
*/ 
 
.usuario-modal .btn {
 
    border-radius: 8px;
 
}
 
 
.usuario-modal .btn-sm {
 
    padding: .35rem .7rem;
    font-size: .84rem;
 
}
 
 
/* 
|-------------------------------------------------------------------------- 
| ESPACIADO DE FILAS 
|-------------------------------------------------------------------------- 
*/ 
 
.usuario-modal .row {
 
    --bs-gutter-y: .65rem;
 
}
 
 
/* 
|-------------------------------------------------------------------------- 
| RESPONSIVE 
|-------------------------------------------------------------------------- 
*/ 
 
@media (max-width: 991.98px) { 
 
    .form-seccion-usuario { 
 
        margin-bottom: .75rem; 
 
    } 
 
} 
 
 
/* 
|-------------------------------------------------------------------------- 
| MODAL DE VINCULACIÓN 
|-------------------------------------------------------------------------- 
*/ 
 
.usuario-vinculacion-modal .modal-content { 
 
    border: 0; 
    border-radius: 18px; 
    overflow: hidden; 
 
} 
 
 
.usuario-vinculacion-modal .modal-header { 
 
    background: linear-gradient( 
        135deg, 
        #0d6efd 0%, 
        #0b5ed7 100% 
    ); 
 
    color: #ffffff; 
    border: 0; 
    padding: .8rem 1.1rem; 
 
} 
 
 
.usuario-vinculacion-modal .modal-header .btn-close { 
 
    filter: brightness(0) invert(1); 
    opacity: .9; 
 
} 
 
 
.usuario-vinculacion-modal .modal-body { 
 
    background: #f8f9fa; 
    padding: 1rem; 
 
} 
 
 
.usuario-vinculacion-modal .modal-footer { 
 
    background: #ffffff; 
    border-top: 1px solid #e9ecef; 
 
    padding: .7rem 1.1rem; 
 
} 
 
</style> 
 
 
<div class="container-fluid py-4"> 
 
 
<!-- ========================================================= 
     ENCABEZADO 
========================================================== --> 
 
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4"> 
 
    <div> 
 
        <h2 class="fw-bold mb-1"> 
 
            <i class="bi bi-people-fill me-2"></i> 
 
            Usuarios 
 
        </h2> 
 
        <p class="text-muted mb-0"> 
 
            Administración y consulta de usuarios registrados. 
 
        </p> 
 
    </div> 
 
 
    <div class="mt-3 mt-md-0"> 
 
        <!-- ===================================================== 
             NUEVO USUARIO 
             MANTIENE LA LÓGICA AJAX EXISTENTE 
        ====================================================== --> 
 
        <button 
            type="button" 
            class="btn btn-primary" 
            data-bs-toggle="modal" 
            data-bs-target="#modalUsuario" 
            data-url="index.php?controller=usuario&action=crear" 
        > 
 
            <i class="bi bi-person-plus-fill me-1"></i> 
 
            Nuevo usuario 
 
        </button> 
 
    </div> 
 
</div> 
 
 
<!-- ========================================================= 
     MENSAJES 
========================================================== --> 
 
<?php if (!empty($_SESSION['success'])): ?> 
 
    <div 
        class="alert alert-success alert-dismissible fade show" 
        role="alert" 
    > 
 
        <i class="bi bi-check-circle-fill me-2"></i> 
 
        <?= htmlspecialchars( 
            $_SESSION['success'], 
            ENT_QUOTES, 
            'UTF-8' 
        ) ?> 
 
 
        <button 
            type="button" 
            class="btn-close" 
            data-bs-dismiss="alert" 
            aria-label="Cerrar" 
        ></button> 
 
    </div> 
 
    <?php unset($_SESSION['success']); ?> 
 
<?php endif; ?> 
 
 
<?php if (!empty($_SESSION['error'])): ?> 
 
    <div 
        class="alert alert-danger alert-dismissible fade show" 
        role="alert" 
    > 
 
        <i class="bi bi-exclamation-triangle-fill me-2"></i> 
 
        <?= htmlspecialchars( 
            $_SESSION['error'], 
            ENT_QUOTES, 
            'UTF-8' 
        ) ?> 
 
 
        <button 
            type="button" 
            class="btn-close" 
            data-bs-dismiss="alert" 
            aria-label="Cerrar" 
        ></button> 
 
    </div> 
 
    <?php unset($_SESSION['error']); ?> 
 
<?php endif; ?> 
 
 
<!-- ========================================================= 
     TARJETA PRINCIPAL 
========================================================== --> 
 
<div class="card border-0 shadow-sm"> 
 
 
    <!-- ===================================================== 
         CABECERA 
    ====================================================== --> 
 
    <div class="card-header bg-white border-0 py-3"> 
 
        <div class="row align-items-center g-3"> 
 
 
            <!-- TÍTULO --> 
 
            <div class="col-md-4"> 
 
                <h5 class="mb-1 fw-semibold"> 
 
                    <i class="bi bi-list-ul me-2"></i> 
 
                    Listado de usuarios 
 
                </h5> 
 
 
                <small class="text-muted"> 
 
                    <?php 
 
                    $inicioMostrado = 
                        ($total ?? 0) > 0 
                            ? ($inicio ?? 0) + 1 
                            : 0; 
 
 
                    $finMostrado = 
                        ($total ?? 0) > 0 
                            ? min( 
                                ($inicio ?? 0) + ($por_pagina ?? 10), 
                                ($total ?? 0) 
                            ) 
                            : 0; 
 
                    ?> 
 
 
                    <?php if (($total ?? 0) > 0): ?> 
 
                        Mostrando 
 
                        <strong> 
                            <?= htmlspecialchars( 
                                $inicioMostrado, 
                                ENT_QUOTES, 
                                'UTF-8' 
                            ) ?> 
                        </strong> 
 
                        a 
 
                        <strong> 
                            <?= htmlspecialchars( 
                                $finMostrado, 
                                ENT_QUOTES, 
                                'UTF-8' 
                            ) ?> 
                        </strong> 
 
                        de 
 
                        <strong> 
                            <?= htmlspecialchars( 
                                $total ?? 0, 
                                ENT_QUOTES, 
                                'UTF-8' 
                            ) ?> 
                        </strong> 
 
                        usuarios 
 
                    <?php else: ?> 
 
                        Usuarios encontrados: 
 
                        <strong> 
                            0 
                        </strong> 
 
                    <?php endif; ?> 
 
                </small> 
 
            </div> 
 
 
            <!-- BUSCADOR --> 
 
            <div class="col-md-5"> 
 
                <form 
                    method="GET" 
                    action="index.php" 
                > 
 
                    <input 
                        type="hidden" 
                        name="controller" 
                        value="usuario" 
                    > 
 
                    <input 
                        type="hidden" 
                        name="action" 
                        value="index" 
                    > 
 
                    <input 
                        type="hidden" 
                        name="por_pagina" 
                        value="<?= (int)($por_pagina ?? 10) ?>" 
                    > 
 
 
                    <div class="input-group"> 
 
                        <span class="input-group-text bg-white"> 
 
                            <i class="bi bi-search"></i> 
 
                        </span> 
 
 
                        <input 
                            type="text" 
                            name="buscar" 
                            class="form-control" 
                            placeholder="Buscar por identificación, nombre, cargo, correo, rol o sede..." 
                            value="<?= htmlspecialchars( 
                                $buscar ?? '', 
                                ENT_QUOTES, 
                                'UTF-8' 
                            ) ?>" 
                            autocomplete="off" 
                        > 
 
 
                        <?php if (!empty($buscar)): ?> 
 
                            <a 
                                href="index.php?controller=usuario&action=index&por_pagina=<?= (int)($por_pagina ?? 10) ?>" 
                                class="btn btn-outline-secondary" 
                                title="Limpiar búsqueda" 
                            > 
 
                                <i class="bi bi-x-lg"></i> 
 
                            </a> 
 
                        <?php else: ?> 
 
                            <button 
                                type="submit" 
                                class="btn btn-outline-primary" 
                                title="Buscar" 
                            > 
 
                                <i class="bi bi-search"></i> 
 
                            </button> 
 
                        <?php endif; ?> 
 
                    </div> 
 
                </form> 
 
            </div> 
 
 
            <!-- REGISTROS --> 
 
            <div class="col-md-3"> 
 
                <div class="d-flex align-items-center justify-content-md-end gap-2"> 
 
                    <label 
                        for="porPaginaUsuario" 
                        class="text-muted small mb-0 text-nowrap" 
                    > 
 
                        Mostrar 
 
                    </label> 
 
 
                    <form 
                        method="GET" 
                        action="index.php" 
                        class="mb-0" 
                    > 
 
                        <input 
                            type="hidden" 
                            name="controller" 
                            value="usuario" 
                        > 
 
                        <input 
                            type="hidden" 
                            name="action" 
                            value="index" 
                        > 
 
                        <input 
                            type="hidden" 
                            name="buscar" 
                            value="<?= htmlspecialchars( 
                                $buscar ?? '', 
                                ENT_QUOTES, 
                                'UTF-8' 
                            ) ?>" 
                        > 
 
 
                        <select 
                            id="porPaginaUsuario" 
                            name="por_pagina" 
                            class="form-select form-select-sm" 
                            onchange="this.form.submit()" 
                        > 
 
                            <option 
                                value="10" 
                                <?= ((int)($por_pagina ?? 10) === 10) 
                                    ? 'selected' 
                                    : '' ?> 
                            > 
 
                                10 
 
                            </option> 
 
 
                            <option 
                                value="20" 
                                <?= ((int)($por_pagina ?? 10) === 20) 
                                    ? 'selected' 
                                    : '' ?> 
                            > 
 
                                20 
 
                            </option> 
 
 
                            <option 
                                value="50" 
                                <?= ((int)($por_pagina ?? 10) === 50) 
                                    ? 'selected' 
                                    : '' ?> 
                            > 
 
                                50 
 
                            </option> 
 
 
                            <option 
                                value="100" 
                                <?= ((int)($por_pagina ?? 10) === 100) 
                                    ? 'selected' 
                                    : '' ?> 
                            > 
 
                                100 
 
                            </option> 
 
                        </select> 
 
                    </form> 
 
 
                    <span class="text-muted small"> 
 
                        por página 
 
                    </span> 
 
                </div> 
 
            </div> 
 
        </div> 
 
    </div> 
 
 
    <!-- ===================================================== 
         CUERPO 
    ====================================================== --> 
 
    <div class="card-body p-0"> 
 
 
        <?php if (!empty($usuarios)): ?> 
 
 
            <div class="table-responsive"> 
 
                <table 
                    class="table table-hover align-middle mb-0" 
                    id="tablaUsuarios" 
                > 
 
                    <thead class="table-light"> 
 
                        <tr> 
 
                            <th class="px-3"> 
                                # 
                            </th> 
 
                            <th> 
                                Identificación 
                            </th> 
 
                            <th> 
                                Usuario 
                            </th> 
 
                            <th> 
                                Cargo 
                            </th> 
 
                            <th> 
                                Rol 
                            </th> 
 
                            <th> 
                                Sede 
                            </th> 
 
                            <th> 
                                Correo 
                            </th> 
 
                            <th> 
                                Estado 
                            </th> 
 
                            <th class="text-center"> 
                                Acciones 
                            </th> 
 
                        </tr> 
 
                    </thead> 
 
 
                    <tbody> 
 
 
                        <?php foreach ($usuarios as $indice => $usuario): ?> 
 
 
                            <tr class="fila-usuario"> 
 
 
                                <!-- ID --> 
 
                                <td class="px-3"> 
 
                                    <span class="text-muted"> 
 
                                        <?= (int)($inicio ?? 0) + $indice + 1 ?> 
 
                                    </span> 
 
                                </td> 
 
 
                                <!-- IDENTIFICACIÓN --> 
 
                                <td> 
 
                                    <div class="fw-semibold"> 
 
                                        <?= htmlspecialchars( 
                                            $usuario['tipo_identificacion'] ?? '', 
                                            ENT_QUOTES, 
                                            'UTF-8' 
                                        ) ?> 
 
                                        - 
 
                                        <?= htmlspecialchars( 
                                            $usuario['identificacion'] ?? '', 
                                            ENT_QUOTES, 
                                            'UTF-8' 
                                        ) ?> 
 
                                    </div> 
 
                                </td> 
 
 
                                <!-- USUARIO --> 
 
                                <td> 
 
                                    <div class="fw-semibold"> 
 
                                        <?= htmlspecialchars( 
                                            $usuario['nombre'] ?? '', 
                                            ENT_QUOTES, 
                                            'UTF-8' 
                                        ) ?> 
 
                                    </div> 
 
 
                                    <?php if (!empty($usuario['email'])): ?> 
 
                                        <small class="text-muted"> 
 
                                            <i class="bi bi-envelope me-1"></i> 
 
                                            <?= htmlspecialchars( 
                                                $usuario['email'], 
                                                ENT_QUOTES, 
                                                'UTF-8' 
                                            ) ?> 
 
                                        </small> 
 
                                    <?php endif; ?> 
 
                                </td> 
 
 
                                <!-- CARGO --> 
 
                                <td> 
 
                                    <?= htmlspecialchars( 
                                        $usuario['cargo'] ?? '', 
                                        ENT_QUOTES, 
                                        'UTF-8' 
                                    ) ?> 
 
                                </td> 
 
 
                                <!-- ROL --> 
 
                                <td> 
 
                                    <?php if (!empty($usuario['rol'])): ?> 
 
                                        <span class="badge bg-primary"> 
 
                                            <?= htmlspecialchars( 
                                                $usuario['rol'], 
                                                ENT_QUOTES, 
                                                'UTF-8' 
                                            ) ?> 
 
                                        </span> 
 
                                    <?php else: ?> 
 
                                        <span class="text-muted"> 
 
                                            No registrado 
 
                                        </span> 
 
                                    <?php endif; ?> 
 
                                </td> 
 
 
                                <!-- SEDE --> 
 
                                <td> 
 
                                    <?php if (!empty($usuario['sede_nombre'])): ?> 
 
                                        <?= htmlspecialchars( 
                                            $usuario['sede_nombre'], 
                                            ENT_QUOTES, 
                                            'UTF-8' 
                                        ) ?> 
 
                                    <?php else: ?> 
 
                                        <span class="text-muted"> 
 
                                            Sin sede 
 
                                        </span> 
 
                                    <?php endif; ?> 
 
                                </td> 
 
 
                                <!-- CORREO --> 
 
                                <td> 
 
                                    <?php if (!empty($usuario['email'])): ?> 
 
                                        <?= htmlspecialchars( 
                                            $usuario['email'], 
                                            ENT_QUOTES, 
                                            'UTF-8' 
                                        ) ?> 
 
                                    <?php else: ?> 
 
                                        <span class="text-muted"> 
 
                                            — 
 
                                        </span> 
 
                                    <?php endif; ?> 
 
                                </td> 
 
 
                                <!-- ESTADO --> 
 
                                <td> 
 
                                    <?php if ( 
                                        ($usuario['estado'] ?? '') === 'Activo' 
                                    ): ?> 
 
                                        <span class="badge bg-success"> 
 
                                            <i class="bi bi-check-circle me-1"></i> 
 
                                            Activo 
 
                                        </span> 
 
                                    <?php else: ?> 
 
                                        <span class="badge bg-secondary"> 
 
                                            <i class="bi bi-x-circle me-1"></i> 
 
                                            Inactivo 
 
                                        </span> 
 
                                    <?php endif; ?> 
 
                                </td> 
 
 
                                <!-- ACCIONES --> 
 
                                <td class="text-center"> 
 
                                    <div 
                                        class="btn-group" 
                                        role="group" 
                                        aria-label="Acciones del usuario" 
                                    > 
 
 
                                        <!-- EDITAR --> 
 
                                        <button 
                                            type="button" 
                                            class="btn btn-sm btn-outline-primary" 
                                            title="Editar usuario" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalUsuario" 
                                            data-url="index.php?controller=usuario&action=editar&id=<?= (int)$usuario['id_usuario'] ?>" 
                                        > 
 
                                            <i class="bi bi-pencil-square"></i> 
 
                                        </button> 


                                        <!-- =====================================================
                                             VINCULAR ÁREAS
                                             TODOS LOS ROLES EXCEPTO INVITADO
                                        ====================================================== -->

                                        <?php if (
                                            ($usuario['rol'] ?? '') !== 'Invitado'
                                        ): ?>

                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-primary"
                                                title="Vincular áreas"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalVinculacionUsuario"
                                                data-url="index.php?controller=usuario&action=vincular&id=<?= (int)$usuario['id_usuario'] ?>"
                                            >

                                                <i class="bi bi-link-45deg"></i>

                                            </button>

                                        <?php endif; ?>


                                        <!-- CAMBIAR ESTADO --> 
 
                                        <form 
                                            method="POST" 
                                            action="index.php?controller=usuario&action=cambiarEstado" 
                                            class="d-inline" 
                                        > 
 
                                            <input 
                                                type="hidden" 
                                                name="id" 
                                                value="<?= (int)$usuario['id_usuario'] ?>" 
                                            > 
 
 
                                            <?php if ( 
                                                ($usuario['estado'] ?? '') === 'Activo' 
                                            ): ?> 
 
 
                                                <input 
                                                    type="hidden" 
                                                    name="estado" 
                                                    value="Inactivo" 
                                                > 
 
 
                                                <button 
                                                    type="submit" 
                                                    class="btn btn-sm btn-outline-warning" 
                                                    title="Inactivar usuario" 
                                                    onclick="return confirm('¿Está seguro de desactivar este usuario?');" 
                                                > 
 
                                                    <i class="bi bi-person-dash"></i> 
 
                                                </button> 
 
 
                                            <?php else: ?> 
 
 
                                                <input 
                                                    type="hidden" 
                                                    name="estado" 
                                                    value="Activo" 
                                                > 
 
 
                                                <button 
                                                    type="submit" 
                                                    class="btn btn-sm btn-outline-success" 
                                                    title="Activar usuario" 
                                                    onclick="return confirm('¿Está seguro de activar este usuario?');" 
                                                > 
 
                                                    <i class="bi bi-person-check"></i> 
 
                                                </button> 
 
 
                                            <?php endif; ?> 
 
 
                                        </form> 
 
 
                                    </div> 
 
                                </td> 
 
 
                            </tr> 
 
 
                        <?php endforeach; ?> 
 
 
                    </tbody> 
 
                </table> 
 
            </div> 
 
 
        <?php else: ?> 
 
 
            <?php if (!empty($buscar)): ?> 
 
 
                <div class="text-center py-5 px-3"> 
 
                    <div class="mb-3"> 
 
                        <i 
                            class="bi bi-search" 
                            style="font-size: 3rem;" 
                        ></i> 
 
                    </div> 
 
 
                    <h5 class="fw-semibold"> 
 
                        No se encontraron usuarios 
 
                    </h5> 
 
 
                    <p class="text-muted mb-4"> 
 
                        No existen usuarios que coincidan con la búsqueda. 
 
                    </p> 
 
 
                    <a 
                        href="index.php?controller=usuario&action=index&por_pagina=<?= (int)($por_pagina ?? 10) ?>" 
                        class="btn btn-outline-primary" 
                    > 
 
                        <i class="bi bi-arrow-counterclockwise me-1"></i> 
 
                        Limpiar búsqueda 
 
                    </a> 
 
                </div> 
 
 
            <?php else: ?> 
 
 
                <div class="text-center py-5 px-3"> 
 
                    <div class="mb-3"> 
 
                        <i 
                            class="bi bi-people" 
                            style="font-size: 4rem;" 
                        ></i> 
 
                    </div> 
 
 
                    <h5 class="fw-semibold"> 
 
                        No hay usuarios registrados 
 
                    </h5> 
 
 
                    <p class="text-muted mb-4"> 
 
                        Actualmente no existen usuarios registrados 
                        en el sistema. 
 
                    </p> 
 
 
                    <button 
                        type="button" 
                        class="btn btn-primary" 
                        data-bs-toggle="modal" 
                        data-bs-target="#modalUsuario" 
                        data-url="index.php?controller=usuario&action=crear" 
                    > 
 
                        <i class="bi bi-person-plus-fill me-1"></i> 
 
                        Registrar primer usuario 
 
                    </button> 
 
                </div> 
 
 
            <?php endif; ?> 
 
 
        <?php endif; ?> 
 
 
    </div> 
 
 
    <!-- ===================================================== 
         PAGINACIÓN 
    ====================================================== --> 
 
    <?php if (($total_paginas ?? 1) > 1): ?> 
 
 
        <div class="card-footer bg-white border-0 py-3"> 
 
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3"> 
 
 
                <div class="text-muted small"> 
 
                    Página 
 
                    <strong> 
                        <?= htmlspecialchars( 
                            $pagina ?? 1, 
                            ENT_QUOTES, 
                            'UTF-8' 
                        ) ?> 
 
                    </strong> 
 
                    de 
 
                    <strong> 
                        <?= htmlspecialchars( 
                            $total_paginas ?? 1, 
                            ENT_QUOTES, 
                            'UTF-8' 
                        ) ?> 
 
                    </strong> 
 
                </div> 
 
 
                <nav aria-label="Paginación de usuarios"> 
 
                    <ul class="pagination pagination-sm mb-0"> 
 
 
                        <!-- PRIMERA --> 
 
                        <li 
                            class="page-item <?= (($pagina ?? 1) <= 1) 
                                ? 'disabled' 
                                : '' ?>" 
                        > 
 
                            <a 
                                class="page-link" 
                                href="index.php?controller=usuario&action=index&pagina=1&por_pagina=<?= (int)($por_pagina ?? 10) ?>&buscar=<?= urlencode($buscar ?? '') ?>" 
                                title="Primera página" 
                            > 
 
                                <i class="bi bi-chevron-double-left"></i> 
 
                            </a> 
 
                        </li> 
 
 
                        <!-- ANTERIOR --> 
 
                        <li 
                            class="page-item <?= (($pagina ?? 1) <= 1) 
                                ? 'disabled' 
                                : '' ?>" 
                        > 
 
                            <?php 
 
                            $paginaAnterior = max( 
                                1, 
                                (int)($pagina ?? 1) - 1 
                            ); 
 
                            ?> 
 
                            <a 
                                class="page-link" 
                                href="index.php?controller=usuario&action=index&pagina=<?= $paginaAnterior ?>&por_pagina=<?= (int)($por_pagina ?? 10) ?>&buscar=<?= urlencode($buscar ?? '') ?>" 
                                title="Página anterior" 
                            > 
 
                                <i class="bi bi-chevron-left"></i> 
 
                            </a> 
 
                        </li> 
 
 
                        <?php 
 
                        $paginaActual = 
                            (int)($pagina ?? 1); 
 
                        $paginasTotales = 
                            (int)($total_paginas ?? 1); 
 
                        $inicioPaginas = 
                            max( 
                                1, 
                                $paginaActual - 2 
                            ); 
 
                        $finPaginas = 
                            min( 
                                $paginasTotales, 
                                $paginaActual + 2 
                            ); 
 
                        ?> 
 
 
                        <?php if ($inicioPaginas > 1): ?> 
 
 
                            <li class="page-item"> 
 
                                <a 
                                    class="page-link" 
                                    href="index.php?controller=usuario&action=index&pagina=1&por_pagina=<?= (int)($por_pagina ?? 10) ?>&buscar=<?= urlencode($buscar ?? '') ?>" 
                                > 
 
                                    1 
 
                                </a> 
 
                            </li> 
 
 
                            <?php if ($inicioPaginas > 2): ?> 
 
 
                                <li class="page-item disabled"> 
 
                                    <span class="page-link"> 
 
                                        ... 
 
                                    </span> 
 
                                </li> 
 
 
                            <?php endif; ?> 
 
 
                        <?php endif; ?> 
 
 
                        <?php for ( 
                            $i = $inicioPaginas; 
                            $i <= $finPaginas; 
                            $i++ 
                        ): ?> 
 
 
                            <li 
                                class="page-item <?= ($i === $paginaActual) 
                                    ? 'active' 
                                    : '' ?>" 
                            > 
 
                                <a 
                                    class="page-link" 
                                    href="index.php?controller=usuario&action=index&pagina=<?= $i ?>&por_pagina=<?= (int)($por_pagina ?? 10) ?>&buscar=<?= urlencode($buscar ?? '') ?>" 
                                > 
 
                                    <?= $i ?> 
 
                                </a> 
 
                            </li> 
 
 
                        <?php endfor; ?> 
 
 
                        <?php if ($finPaginas < $paginasTotales): ?> 
 
 
                            <?php if ( 
                                $finPaginas < $paginasTotales - 1 
                            ): ?> 
 
 
                                <li class="page-item disabled"> 
 
                                    <span class="page-link"> 
 
                                        ... 
 
                                    </span> 
 
                                </li> 
 
 
                            <?php endif; ?> 
 
 
                            <li class="page-item"> 
 
                                <a 
                                    class="page-link" 
                                    href="index.php?controller=usuario&action=index&pagina=<?= $paginasTotales ?>&por_pagina=<?= (int)($por_pagina ?? 10) ?>&buscar=<?= urlencode($buscar ?? '') ?>" 
                                > 
 
                                    <?= $paginasTotales ?> 
 
                                </a> 
 
                            </li> 
 
 
                        <?php endif; ?> 
 
 
                        <!-- SIGUIENTE --> 
 
                        <li 
                            class="page-item <?= ($paginaActual >= $paginasTotales) 
                                ? 'disabled' 
                                : '' ?>" 
                        > 
 
                            <?php 
 
                            $paginaSiguiente = 
                                min( 
                                    $paginasTotales, 
                                    $paginaActual + 1 
                                ); 
 
                            ?> 
 
                            <a 
                                class="page-link" 
                                href="index.php?controller=usuario&action=index&pagina=<?= $paginaSiguiente ?>&por_pagina=<?= (int)($por_pagina ?? 10) ?>&buscar=<?= urlencode($buscar ?? '') ?>" 
                                title="Página siguiente" 
                            > 
 
                                <i class="bi bi-chevron-right"></i> 
 
                            </a> 
 
                        </li> 
 
 
                        <!-- ÚLTIMA --> 
 
                        <li 
                            class="page-item <?= ($paginaActual >= $paginasTotales) 
                                ? 'disabled' 
                                : '' ?>" 
                        > 
 
                            <a 
                                class="page-link" 
                                href="index.php?controller=usuario&action=index&pagina=<?= $paginasTotales ?>&por_pagina=<?= (int)($por_pagina ?? 10) ?>&buscar=<?= urlencode($buscar ?? '') ?>" 
                                title="Última página" 
                            > 
 
                                <i class="bi bi-chevron-double-right"></i> 
 
                            </a> 
 
                        </li> 
 
 
                    </ul> 
 
                </nav> 
 
            </div> 
 
        </div> 
 
 
    <?php endif; ?> 
 
 
</div> 
 
 
</div> 
 
 
<!-- ================================================================== 
     MODAL ÚNICO DE USUARIOS 
     MANTIENE LA CARGA AJAX EXISTENTE 
=================================================================== --> 
 
<div 
    class="modal fade usuario-modal" 
    id="modalUsuario" 
    tabindex="-1" 
    aria-labelledby="modalUsuarioLabel" 
    aria-hidden="true" 
> 
 
 
    <div 
        class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" 
    > 
 
        <div 
            id="contenidoModalUsuario" 
            class="w-100" 
        > 
 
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
 
                            <h5 
                                class="modal-title fw-bold mb-1" 
                                id="modalUsuarioLabel" 
                            > 
 
                                Usuario 
 
                            </h5> 
 
 
                            <div class="small opacity-75"> 
 
                                Información del usuario 
 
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
                     CUERPO 
                ====================================================== --> 
 
                <div class="modal-body"> 
 
                    <div class="usuario-modal-cargando"> 
 
                        <div 
                            class="spinner-border text-primary" 
                            role="status" 
                        > 
 
                            <span class="visually-hidden"> 
 
                                Cargando... 
 
                            </span> 
 
                        </div> 
 
 
                        <div> 
 
                            Cargando información... 
 
                        </div> 
 
                    </div> 
 
                </div> 
 
 
            </div> 
 
        </div> 
 
    </div> 
 
</div> 


<!-- ==================================================================
     MODAL DE VINCULACIÓN DE ÁREAS
=================================================================== -->

<div
    class="modal fade usuario-vinculacion-modal"
    id="modalVinculacionUsuario"
    tabindex="-1"
    aria-labelledby="modalVinculacionUsuarioLabel"
    aria-hidden="true"
>

    <div
        class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable"
    >

        <div
            id="contenidoModalVinculacionUsuario"
            class="w-100"
        >

            <div class="modal-content">

                <div class="modal-header">

                    <div class="d-flex align-items-center gap-3">

                        <div class="usuario-modal-avatar">

                            <i class="bi bi-link-45deg"></i>

                        </div>

                        <div>

                            <h5
                                class="modal-title fw-bold mb-1"
                                id="modalVinculacionUsuarioLabel"
                            >

                                Vincular áreas

                            </h5>

                            <div class="small opacity-75">

                                Áreas autorizadas para el usuario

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


                <div class="modal-body">

                    <div class="usuario-modal-cargando">

                        <div
                            class="spinner-border text-primary"
                            role="status"
                        >

                            <span class="visually-hidden">

                                Cargando...

                            </span>

                        </div>


                        <div>

                            Cargando áreas...

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<script> 
 
/* 
|-------------------------------------------------------------------------- 
| MOSTRAR / OCULTAR FIRMA 
|-------------------------------------------------------------------------- 
*/ 
 
window.actualizarCampoFirmaUsuario = function(select) 
{ 
 
    const contenedor = 
        document.getElementById( 
            'contenedorFirmaUsuario' 
        ); 
 
 
    const input = 
        document.getElementById( 
            'firmaUsuario' 
        ); 
 
 
    if ( 
        !contenedor || 
        !input 
    ) { 
 
        return; 
 
    } 
 
 
    const rol = 
        select 
            ? select.value 
            : ''; 
 
 
    const requiereFirma = 
        rol === 'Administrador' || 
        rol === 'Bacteriologo'; 
 
 
    if (requiereFirma) { 
 
        contenedor.style.display = 
            'block'; 
 
 
        const tieneFirma = 
            input.getAttribute( 
                'data-tiene-firma' 
            ) === '1'; 
 
 
        input.required = 
            !tieneFirma; 
 
    } else { 
 
        contenedor.style.display = 
            'none'; 
 
 
        input.required = 
            false; 
 
    } 
 
}; 
 
 
/* 
|-------------------------------------------------------------------------- 
| CARGAR FORMULARIO EN MODAL 
|-------------------------------------------------------------------------- 
*/ 
 
document.addEventListener( 
    'DOMContentLoaded', 
    function () 
    { 
 
        const modal = 
            document.getElementById( 
                'modalUsuario' 
            ); 
 
 
        const contenido = 
            document.getElementById( 
                'contenidoModalUsuario' 
            ); 
 
 
        if ( 
            !modal || 
            !contenido 
        ) { 
 
            return; 
 
        } 
 
 
        modal.addEventListener( 
            'show.bs.modal', 
            function (event) 
            { 
 
                const boton = 
                    event.relatedTarget; 
 
 
                if (!boton) { 
 
                    return; 
 
                } 
 
 
                const url = 
                    boton.getAttribute( 
                        'data-url' 
                    ); 
 
 
                if (!url) { 
 
                    return; 
 
                } 
 
 
                contenido.innerHTML = ` 
 
                    <div class="modal-content"> 
 
 
                        <div class="modal-header"> 
 
 
                            <div class="d-flex align-items-center gap-3"> 
 
 
                                <div class="usuario-modal-avatar"> 
 
                                    <i class="bi bi-person-vcard"></i> 
 
                                </div> 
 
 
                                <div> 
 
                                    <h5 class="modal-title fw-bold mb-1"> 
 
                                        Cargando... 
 
                                    </h5> 
 
 
                                    <div class="small opacity-75"> 
 
                                        Información del usuario 
 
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
 
 
                        <div class="modal-body"> 
 
 
                            <div class="usuario-modal-cargando"> 
 
 
                                <div 
                                    class="spinner-border text-primary" 
                                    role="status" 
                                > 
 
                                    <span class="visually-hidden"> 
 
                                        Cargando... 
 
                                    </span> 
 
                                </div> 
 
 
                                <div> 
 
                                    Cargando información... 
 
                                </div> 
 
 
                            </div> 
 
 
                        </div> 
 
 
                    </div> 
 
                `; 
 
 
                fetch( 
                    url, 
                    { 
                        method: 'GET', 
 
                        headers: { 
                            'X-Requested-With': 
                                'XMLHttpRequest' 
                        } 
                    } 
                ) 
 
                .then( 
                    function (response) 
                    { 
 
                        if (!response.ok) { 
 
                            throw new Error( 
                                'No fue posible cargar el formulario.' 
                            ); 
 
                        } 
 
 
                        return response.text(); 
 
                    } 
                ) 
 
                .then( 
                    function (html) 
                    { 
 
                        contenido.innerHTML = 
                            html; 
 
 
                        const selectRol = 
                            contenido.querySelector( 
                                '#rolUsuario' 
                            ); 
 
 
                        if ( 
                            selectRol && 
                            typeof window.actualizarCampoFirmaUsuario === 
                                'function' 
                        ) { 
 
                            window.actualizarCampoFirmaUsuario( 
                                selectRol 
                            ); 
 
                        } 
 
                    } 
                ) 
 
                .catch( 
                    function (error) 
                    { 
 
                        contenido.innerHTML = ` 
 
                            <div class="modal-content"> 
 
 
                                <div 
                                    class="modal-header bg-danger text-white" 
                                > 
 
 
                                    <div class="d-flex align-items-center gap-3"> 
 
 
                                        <div class="usuario-modal-avatar"> 
 
                                            <i class="bi bi-exclamation-triangle"></i> 
 
                                        </div> 
 
 
                                        <h5 class="modal-title fw-bold"> 
 
                                            Error 
 
                                        </h5> 
 
                                    </div> 
 
 
                                    <button 
                                        type="button" 
                                        class="btn-close btn-close-white" 
                                        data-bs-dismiss="modal" 
                                        aria-label="Cerrar" 
                                    ></button> 
 
 
                                </div> 
 
 
                                <div class="modal-body"> 
 
 
                                    <div class="alert alert-danger mb-0"> 
 
                                        <i class="bi bi-exclamation-triangle-fill me-2"></i> 
 
                                        ${error.message} 
 
                                    </div> 
 
 
                                </div> 
 
 
                            </div> 
 
                        `; 
 
                    } 
 
                ); 
 
            } 
 
        ); 
 
 
        /* 
        |---------------------------------------------------------------------- 
        | AL CERRAR EL MODAL 
        |---------------------------------------------------------------------- 
        */ 
 
        modal.addEventListener( 
            'hidden.bs.modal', 
            function () 
            { 
 
                contenido.innerHTML = ` 
 
                    <div class="modal-content"> 
 
 
                        <div class="modal-header"> 
 
 
                            <div class="d-flex align-items-center gap-3"> 
 
 
                                <div class="usuario-modal-avatar"> 
 
                                    <i class="bi bi-person-vcard"></i> 
 
                                </div> 
 
 
                                <div> 
 
                                    <h5 class="modal-title fw-bold mb-1"> 
 
                                        Usuario 
 
                                    </h5> 
 
 
                                    <div class="small opacity-75"> 
 
                                        Información del usuario 
 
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
 
 
                        <div class="modal-body"> 
 
 
                            <div class="usuario-modal-cargando"> 
 
 
                                <div 
                                    class="spinner-border text-primary" 
                                    role="status" 
                                > 
 
                                    <span class="visually-hidden"> 
 
                                        Cargando... 
 
                                    </span> 
 
                                </div> 
 
 
                                <div> 
 
                                    Cargando información... 
 
                                </div> 
 
 
                            </div> 
 
 
                        </div> 
 
 
                    </div> 
 
                `; 
 
            } 
 
        ); 
 
 
        /* 
        |---------------------------------------------------------------------- 
        | CARGAR VINCULACIÓN DE ÁREAS 
        |---------------------------------------------------------------------- 
        */ 
 
        const modalVinculacion = 
            document.getElementById( 
                'modalVinculacionUsuario' 
            ); 
 
 
        const contenidoVinculacion = 
            document.getElementById( 
                'contenidoModalVinculacionUsuario' 
            ); 
 
 
        if ( 
            modalVinculacion && 
            contenidoVinculacion 
        ) { 
 
 
            modalVinculacion.addEventListener( 
                'show.bs.modal', 
                function (event) 
                { 
 
                    const boton = 
                        event.relatedTarget; 
 
 
                    if (!boton) { 
 
                        return; 
 
                    } 
 
 
                    const url = 
                        boton.getAttribute( 
                            'data-url' 
                        ); 
 
 
                    if (!url) { 
 
                        return; 
 
                    } 
 
 
                    contenidoVinculacion.innerHTML = ` 
 
                        <div class="modal-content"> 
 
                            <div class="modal-header"> 
 
                                <div class="d-flex align-items-center gap-3"> 
 
                                    <div class="usuario-modal-avatar"> 
 
                                        <i class="bi bi-link-45deg"></i> 
 
                                    </div> 
 
 
                                    <div> 
 
                                        <h5 class="modal-title fw-bold mb-1"> 
 
                                            Cargando... 
 
                                        </h5> 
 
 
                                        <div class="small opacity-75"> 
 
                                            Áreas autorizadas para el usuario 
 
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
 
 
                            <div class="modal-body"> 
 
                                <div class="usuario-modal-cargando"> 
 
                                    <div 
                                        class="spinner-border text-primary" 
                                        role="status" 
                                    > 
 
                                        <span class="visually-hidden"> 
 
                                            Cargando... 
 
                                        </span> 
 
                                    </div> 
 
 
                                    <div> 
 
                                        Cargando áreas... 
 
                                    </div> 
 
                                </div> 
 
                            </div> 
 
                        </div> 
 
                    `; 
 
 
                    fetch( 
                        url, 
                        { 
                            method: 'GET', 
 
                            headers: { 
                                'X-Requested-With': 
                                    'XMLHttpRequest' 
                            } 
                        } 
                    ) 
 
                    .then( 
                        function (response) 
                        { 
 
                            if (!response.ok) { 
 
                                throw new Error( 
                                    'No fue posible cargar la vinculación.' 
                                ); 
 
                            } 
 
 
                            return response.text(); 
 
                        } 
                    ) 
 
                    .then( 
                        function (html) 
                        { 
 
                            contenidoVinculacion.innerHTML = 
                                html; 
 
 
                            inicializarVinculacionAreasUsuario(); 
 
                        } 
                    ) 
 
                    .catch( 
                        function (error) 
                        { 
 
                            contenidoVinculacion.innerHTML = ` 
 
                                <div class="modal-content"> 
 
                                    <div 
                                        class="modal-header bg-danger text-white" 
                                    > 
 
                                        <div class="d-flex align-items-center gap-3"> 
 
                                            <div class="usuario-modal-avatar"> 
 
                                                <i class="bi bi-exclamation-triangle"></i> 
 
                                            </div> 
 
 
                                            <h5 class="modal-title fw-bold"> 
 
                                                Error 
 
                                            </h5> 
 
                                        </div> 
 
 
                                        <button 
                                            type="button" 
                                            class="btn-close btn-close-white" 
                                            data-bs-dismiss="modal" 
                                            aria-label="Cerrar" 
                                        ></button> 
 
                                    </div> 
 
 
                                    <div class="modal-body"> 
 
                                        <div class="alert alert-danger mb-0"> 
 
                                            <i class="bi bi-exclamation-triangle-fill me-2"></i> 
 
                                            ${error.message} 
 
                                        </div> 
 
                                    </div> 
 
                                </div> 
 
                            `; 
 
                        } 
 
                    ); 
 
                } 
 
            ); 
 
 
            modalVinculacion.addEventListener( 
                'hidden.bs.modal', 
                function () 
                { 
 
                    contenidoVinculacion.innerHTML = ` 
 
                        <div class="modal-content"> 
 
                            <div class="modal-header"> 
 
                                <div class="d-flex align-items-center gap-3"> 
 
                                    <div class="usuario-modal-avatar"> 
 
                                        <i class="bi bi-link-45deg"></i> 
 
                                    </div> 
 
 
                                    <div> 
 
                                        <h5 class="modal-title fw-bold mb-1"> 
 
                                            Vincular áreas 
 
                                        </h5> 
 
 
                                        <div class="small opacity-75"> 
 
                                            Áreas autorizadas para el usuario 
 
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
 
 
                            <div class="modal-body"> 
 
                                <div class="usuario-modal-cargando"> 
 
                                    <div 
                                        class="spinner-border text-primary" 
                                        role="status" 
                                    > 
 
                                        <span class="visually-hidden"> 
 
                                            Cargando... 
 
                                        </span> 
 
                                    </div> 
 
 
                                    <div> 
 
                                        Cargando áreas... 
 
                                    </div> 
 
                                </div> 
 
                            </div> 
 
                        </div> 
 
                    `; 
 
                } 
 
            ); 
 
        } 
 
    } 
); 


/* 
|-------------------------------------------------------------------------- 
| REEMPLAZAR FIRMA DEL USUARIO
|--------------------------------------------------------------------------
|
| IMPORTANTE:
|
| El formulario editar.php se carga mediante AJAX utilizando:
|
|     contenido.innerHTML = html;
|
| Por esta razón el JavaScript que viene dentro de editar.php
| no debe ser el encargado de manejar exclusivamente el botón
| de reemplazar firma.
|
| Utilizamos delegación de eventos desde el documento para que
| el botón funcione aunque haya sido creado después mediante AJAX.
|
| Al pulsar "Reemplazar firma":
|
| 1. Se muestra el campo de archivo.
| 2. Se oculta el botón.
| 3. Se abre directamente el selector de archivos.
|
|-------------------------------------------------------------------------- 
*/ 

document.addEventListener(
    'click',
    function (event)
    {

        const boton =
            event.target.closest(
                '#btnReemplazarFirmaUsuario'
            );


        if (!boton)
        {
            return;
        }


        const contenedor =
            document.getElementById(
                'contenedorNuevaFirmaUsuario'
            );


        const input =
            document.getElementById(
                'firmaUsuario'
            );


        if (
            !contenedor ||
            !input
        )
        {
            return;
        }


        /*
         * Mostrar el campo para seleccionar
         * la nueva firma.
         */

        contenedor.style.display =
            'block';


        /*
         * Ocultar el botón.
         */

        boton.style.display =
            'none';


        /*
         * Abrir directamente el selector
         * de archivos.
         *
         * Como input.click() se ejecuta dentro
         * del evento click iniciado por el usuario,
         * el navegador permite abrir el selector.
         */

        input.click();

    }
);


/*
|--------------------------------------------------------------------------
| AL SELECCIONAR UNA NUEVA FIRMA
|--------------------------------------------------------------------------
|
| Este evento también utiliza delegación porque el input
| pertenece al formulario que fue cargado mediante AJAX.
|
*/

document.addEventListener(
    'change',
    function (event)
    {

        const input =
            event.target.closest(
                '#firmaUsuario'
            );


        if (!input)
        {
            return;
        }


        if (
            input.files &&
            input.files.length > 0
        )
        {

            /*
             * Se seleccionó una nueva firma.
             *
             * No debe quedar obligatoria porque
             * ya existe un archivo seleccionado.
             */

            input.required =
                false;

        }
        else
        {

            /*
             * Si el usuario canceló la selección,
             * volvemos a determinar si la firma
             * debe ser obligatoria.
             */

            const rol =
                document.getElementById(
                    'rolUsuario'
                );


            const tieneFirma =
                input.getAttribute(
                    'data-tiene-firma'
                ) === '1';


            const requiereFirma =
                rol &&
                (
                    rol.value === 'Administrador' ||
                    rol.value === 'Bacteriologo'
                );


            input.required =
                !!(
                    requiereFirma &&
                    !tieneFirma
                );

        }

    }
);


/*
|--------------------------------------------------------------------------
| CAMBIO DE ROL
|--------------------------------------------------------------------------
|
| Como el formulario también se carga mediante AJAX,
| utilizamos delegación de eventos para que el cambio
| de rol siga funcionando.
|
*/

document.addEventListener(
    'change',
    function (event)
    {

        const select =
            event.target.closest(
                '#rolUsuario'
            );


        if (!select)
        {
            return;
        }


        window.actualizarCampoFirmaUsuario(
            select
        );

    }
);
 
 
/* 
|-------------------------------------------------------------------------- 
| INICIALIZAR VINCULACIÓN 
|-------------------------------------------------------------------------- 
*/ 
 
function inicializarVinculacionAreasUsuario() 
{ 
 
    const modal = 
        document.getElementById( 
            'modalVinculacionUsuario' 
        ); 
 
 
    if (!modal) { 
 
        return; 
 
    } 
 
 
    const checkboxes = 
        modal.querySelectorAll( 
            'input[name="areas[]"]' 
        ); 
 
 
    const contador = 
        modal.querySelector( 
            '#contadorAreasSeleccionadas' 
        ); 
 
 
    function actualizarVinculacion() 
    { 
 
        let seleccionadas = 0; 
 
 
        checkboxes.forEach( 
            function (checkbox) 
            { 
 
                const tarjeta = 
                    checkbox.closest( 
                        '.area-card' 
                    ); 
 
 
                if (checkbox.checked) { 
 
                    seleccionadas++; 
 
 
                    if (tarjeta) { 
 
                        tarjeta.classList.add( 
                            'area-seleccionada' 
                        ); 
 
                    } 
 
                } else { 
 
                    if (tarjeta) { 
 
                        tarjeta.classList.remove( 
                            'area-seleccionada' 
                        ); 
 
                    } 
 
                } 
 
            } 
        ); 
 
 
        if (contador) { 
 
            contador.textContent = 
                seleccionadas + 
                ( 
                    seleccionadas === 1 
                        ? ' área seleccionada' 
                        : ' áreas seleccionadas' 
                ); 
 
        } 
 
    } 
 
 
    checkboxes.forEach( 
        function (checkbox) 
        { 
 
            checkbox.addEventListener( 
                'change', 
                actualizarVinculacion 
            ); 
 
        } 
    ); 
 
 
    actualizarVinculacion(); 
 
} 
 
 
</script> 
 
 
<?php 
 
require_once __DIR__ . '/../layout/footer.php'; 
 
?>