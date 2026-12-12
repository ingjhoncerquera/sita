<?php

$rolUsuario = Auth::rol();

$esAdministrador = ($rolUsuario === 'Administrador');
$esBacteriologo = ($rolUsuario === 'Bacteriologo');
$esAuxiliar = ($rolUsuario === 'Auxiliar');
$esFacturacion = ($rolUsuario === 'Facturacion');
$esInvitado = ($rolUsuario === 'Invitado');

/*
 * REPORTES
 *
 * Por ahora disponibles para Administrador.
 * Más adelante podemos ampliar permisos si es necesario.
 */
$esReportes = $esAdministrador;

?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container-fluid px-4">


    <!-- MARCA -->
    <a class="navbar-brand fw-bold" href="<?= url('') ?>">
        <i class="bi bi-grid-1x2-fill"></i>
        LacEspSur
    </a>


    <!-- BOTÓN MENÚ MÓVIL -->
    <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#menuPrincipal"
        aria-controls="menuPrincipal"
        aria-expanded="false"
        aria-label="Mostrar menú"
    >
        <span class="navbar-toggler-icon"></span>
    </button>


    <!-- MENÚ PRINCIPAL -->
    <div
        class="collapse navbar-collapse"
        id="menuPrincipal"
    >

        <ul class="navbar-nav ms-auto menu-principal">


            <!-- =====================================================
                 INICIO
                 ===================================================== -->
            <?php if (!$esInvitado): ?>

            <li class="nav-item menu-item">

                <a
                    class="nav-link"
                    href="<?= url('') ?>"
                >
                    <i class="bi bi-house"></i>
                    Inicio
                </a>

            </li>

            <?php endif; ?>


            <!-- =====================================================
                 PACIENTES
                 ADMINISTRADOR / BACTERIÓLOGO / AUXILIAR / FACTURACIÓN
                 ===================================================== -->
            <?php if (
                $esAdministrador ||
                $esBacteriologo ||
                $esAuxiliar ||
                $esFacturacion
            ): ?>

            <li class="nav-item menu-item">

                <a
                    class="nav-link"
                    href="<?= url('index.php?controller=paciente&action=index') ?>"
                >
                    <i class="bi bi-person"></i>
                    Pacientes
                </a>

            </li>

            <?php endif; ?>


            <!-- =====================================================
                 EXÁMENES
                 ===================================================== -->
            <?php if (
                $esAdministrador ||
                $esBacteriologo ||
                $esAuxiliar ||
                $esFacturacion
            ): ?>

            <li class="nav-item dropdown menu-item">

                <a
                    class="nav-link dropdown-toggle"
                    href="#"
                    role="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                >
                    <i class="bi bi-eyedropper"></i>
                    Exámenes
                </a>


                <ul class="dropdown-menu dropdown-menu-dark">


                    <!-- =================================================
                         FACTURACIÓN
                         ADMINISTRADOR / FACTURACIÓN
                         ================================================= -->
                    <?php if (
                        $esAdministrador ||
                        $esFacturacion
                    ): ?>

                    <li>

                        <a
                            class="dropdown-item"
                            href="<?= url('index.php?controller=factura&action=index') ?>"
                        >
                            <i class="bi bi-receipt"></i>
                            Facturación
                        </a>

                    </li>

                    <?php endif; ?>


                    <!-- =================================================
                         MUESTRAS
                         ADMINISTRADOR / BACTERIÓLOGO / AUXILIAR
                         ================================================= -->
                    <?php if (
                        $esAdministrador ||
                        $esBacteriologo ||
                        $esAuxiliar
                    ): ?>

                    <li>

                        <a
                            class="dropdown-item"
                            href="<?= url('index.php?controller=muestra&action=index') ?>"
                        >
                            <i class="bi bi-droplet"></i>
                            Muestras
                        </a>

                    </li>

                    <?php endif; ?>


                    <?php if (
                        $esAdministrador ||
                        $esBacteriologo
                    ): ?>

                    <li>
                        <hr class="dropdown-divider">
                    </li>


                    <!-- =================================================
                         RESULTADOS
                         ADMINISTRADOR / BACTERIÓLOGO
                         ================================================= -->
                    <li>

                        <a
                            class="dropdown-item"
                            href="<?= url('index.php?controller=resultado&action=index') ?>"
                        >
                            <i class="bi bi-clipboard2-pulse"></i>
                            Resultados
                        </a>

                    </li>


                    <!-- =================================================
                         RESULTADOS DE MÁQUINA
                         ADMINISTRADOR / BACTERIÓLOGO
                         ================================================= -->
                    <li>

                        <a
                            class="dropdown-item"
                            href="<?= url('index.php?controller=resultado&action=maquina') ?>"
                        >
                            <i class="bi bi-cpu"></i>
                            Resultados de máquina
                        </a>

                    </li>


                    <li>
                        <hr class="dropdown-divider">
                    </li>


                    <!-- =================================================
                         IMPRIMIR RESULTADOS
                         ADMINISTRADOR / BACTERIÓLOGO
                         ================================================= -->
                    <li>

                        <a
                            class="dropdown-item"
                            href="<?= url('index.php?controller=resultadoListo&action=index') ?>"
                        >
                            <i class="bi bi-printer"></i>
                            Imprimir resultados
                        </a>

                    </li>

                    <?php endif; ?>


                </ul>

            </li>

            <?php endif; ?>


            <!-- =====================================================
                 REPORTES
                 ADMINISTRADOR
                 ===================================================== -->
            <?php if ($esReportes): ?>

            <li class="nav-item menu-item">

                <a
                    class="nav-link"
                    href="<?= url('index.php?controller=reporte&action=index') ?>"
                >
                    <i class="bi bi-bar-chart-line"></i>
                    Reportes
                </a>

            </li>

            <?php endif; ?>


            <!-- =====================================================
                 ADMINISTRACIÓN
                 ADMINISTRADOR
                 ===================================================== -->
            <?php if ($esAdministrador): ?>

            <li class="nav-item dropdown menu-item">

                <a
                    class="nav-link dropdown-toggle"
                    href="#"
                    role="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                >
                    <i class="bi bi-gear"></i>
                    Administración
                </a>


                <ul class="dropdown-menu dropdown-menu-dark">


                    <!-- EMPRESAS -->
                    <li>

                        <a
                            class="dropdown-item"
                            href="<?= url('index.php?controller=empresa&action=index') ?>"
                        >
                            <i class="bi bi-building"></i>
                            Empresas
                        </a>

                    </li>


                    <!-- CONTRATOS -->
                    <li>

                        <a
                            class="dropdown-item"
                            href="<?= url('index.php?controller=contrato&action=index') ?>"
                        >
                            <i class="bi bi-file-earmark-text"></i>
                            Contratos
                        </a>

                    </li>


                    <!-- ACUERDOS -->
                    <li>

                        <a
                            class="dropdown-item"
                            href="<?= url('index.php?controller=acuerdo&action=index') ?>"
                        >
                            <i class="bi bi-file-earmark-check"></i>
                            Acuerdos

                        </a>

                    </li>


                    <li>
                        <hr class="dropdown-divider">
                    </li>


                    <!-- SERVICIOS -->
                    <li>

                        <a
                            class="dropdown-item"
                            href="<?= url('index.php?controller=servicio&action=index') ?>"
                        >
                            <i class="bi bi-diagram-3"></i>
                            Servicios
                        </a>

                    </li>


                    <!-- CUPS -->
                    <li>

                        <a
                            class="dropdown-item"
                            href="<?= url('index.php?controller=cups&action=index') ?>"
                        >
                            <i class="bi bi-card-list"></i>
                            CUPS
                        </a>

                    </li>


                    <!-- PROCEDIMIENTOS -->
                    <li>

                        <a
                            class="dropdown-item"
                            href="<?= url('index.php?controller=procedimiento&action=index') ?>"
                        >
                            <i class="bi bi-list-check"></i>
                            Procedimientos
                        </a>

                    </li>


                    <!-- SEDES -->
                    <li>

                        <a
                            class="dropdown-item"
                            href="<?= url('index.php?controller=sede&action=index') ?>"
                        >
                            <i class="bi bi-geo-alt"></i>
                            Sedes
                        </a>

                    </li>

                </ul>

            </li>

            <?php endif; ?>


            <!-- =====================================================
                 CONFIGURACIÓN
                 ADMINISTRADOR
                 ===================================================== -->
            <?php if ($esAdministrador): ?>

            <li class="nav-item dropdown menu-item">

                <a
                    class="nav-link dropdown-toggle"
                    href="#"
                    role="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                >
                    <i class="bi bi-sliders2"></i>
                    Configuración
                </a>


                <ul class="dropdown-menu dropdown-menu-dark">


                    <!-- USUARIOS -->
                    <li>

                        <a
                            class="dropdown-item"
                            href="<?= url('index.php?controller=usuario&action=index') ?>"
                        >
                            <i class="bi bi-people"></i>
                            Usuarios
                        </a>

                    </li>


                    <!-- ROLES -->
                    <li>

                        <a
                            class="dropdown-item"
                            href="<?= url('index.php?controller=rol&action=index') ?>"
                        >
                            <i class="bi bi-person-badge"></i>
                            Roles
                        </a>

                    </li>


                    <!-- CONFIGURACIÓN -->
                    <li>

                        <a
                            class="dropdown-item"
                            href="<?= url('index.php?controller=configuracion&action=index') ?>"
                        >
                            <i class="bi bi-gear-wide-connected"></i>
                            Configuración
                        </a>

                    </li>

                </ul>

            </li>

            <?php endif; ?>


            <!-- =====================================================
                 USUARIO AUTENTICADO
                 FUNCIONARIO / PACIENTE / EMPRESA
                 ===================================================== -->

            <li class="nav-item dropdown menu-item usuario-menu">

                <a
                    class="nav-link dropdown-toggle"
                    href="#"
                    role="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                >

                    <i class="bi bi-person-circle"></i>

                    <span class="nombre-usuario">
                        <?= e(Auth::nombre()) ?>
                    </span>

                </a>


                <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end">


                    <!-- =================================================
                         MI PERFIL
                         TODOS LOS USUARIOS AUTENTICADOS
                         ================================================= -->

                    <li>

                        <a
                            class="dropdown-item"
                            href="#"
                            data-bs-toggle="modal"
                            data-bs-target="#modalPerfil"
                        >

                            <i class="bi bi-person"></i>

                            Mi perfil

                        </a>

                    </li>


                    <li>
                        <hr class="dropdown-divider">
                    </li>


                    <!-- =================================================
                         CERRAR SESIÓN
                         TODOS LOS USUARIOS AUTENTICADOS
                         ================================================= -->

                    <li>

                        <a
                            class="dropdown-item"
                            href="<?= url('index.php?controller=auth&action=logout') ?>"
                        >

                            <i class="bi bi-box-arrow-right"></i>

                            Cerrar sesión

                        </a>

                    </li>


                </ul>

            </li>


        </ul>

    </div>

</div>

</nav>


<!-- =========================================================
     MODAL MI PERFIL
     ========================================================= -->

<?php

require_once __DIR__ . '/../perfil/modal.php';

?>