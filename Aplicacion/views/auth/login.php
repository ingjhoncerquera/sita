<?php

$error =
    $error ?? '';

?>

<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Iniciar sesión | Laboratorio
    </title>


    <!-- =====================================================
         BOOTSTRAP
    ====================================================== -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- =====================================================
         BOOTSTRAP ICONS
    ====================================================== -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >


    <!-- =====================================================
         POPPINS
    ====================================================== -->

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet"
    >


    <style>

        * {
            box-sizing: border-box;
        }


        html,
        body {

            margin: 0;

            width: 100%;

            min-height: 100%;

            font-family:
                'Poppins',
                sans-serif;
        }


        body {

            min-height: 100vh;

            background:
                #eef3f7;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 25px;
        }


        /* =====================================================
           CONTENEDOR PRINCIPAL
        ====================================================== */

        .login-principal {

            width: 100%;

            max-width: 1280px;

            min-height: 720px;

            background:
                #ffffff;

            border-radius: 28px;

            overflow: hidden;

            display: grid;

            grid-template-columns:
                44%
                56%;

            box-shadow:
                0 30px 80px
                rgba(
                    15,
                    23,
                    42,
                    0.16
                );
        }


        /* =====================================================
           LADO IZQUIERDO
        ====================================================== */

        .login-izquierda {

            background:
                #ffffff;

            display: flex;

            flex-direction: column;

            justify-content: center;

            padding:
                55px
                70px;

            position: relative;
        }


        /* =====================================================
           MARCA
        ====================================================== */

        .login-marca {

            display: flex;

            align-items: center;

            gap: 13px;

            margin-bottom: 48px;
        }


        .login-marca-icono {

            width: 48px;

            height: 48px;

            border-radius: 14px;

            display: flex;

            align-items: center;

            justify-content: center;

            background:
                linear-gradient(
                    135deg,
                    #0d6efd,
                    #0dcaf0
                );

            color:
                #ffffff;

            font-size: 22px;

            box-shadow:
                0 8px 22px
                rgba(
                    13,
                    110,
                    253,
                    0.22
                );
        }


        .login-marca-texto {

            display: flex;

            flex-direction: column;
        }


        .login-marca-nombre {

            font-size: 17px;

            font-weight: 700;

            color:
                #172033;

            line-height: 1.2;
        }


        .login-marca-subtitulo {

            font-size: 10px;

            color:
                #8a94a6;

            text-transform:
                uppercase;

            letter-spacing:
                1.3px;

            margin-top: 3px;
        }


        /* =====================================================
           ENCABEZADO
        ====================================================== */

        .login-cabecera {

            margin-bottom: 30px;
        }


        .login-bienvenido {

            display: inline-flex;

            align-items: center;

            gap: 7px;

            font-size: 11px;

            font-weight: 600;

            color:
                #0d6efd;

            background:
                rgba(
                    13,
                    110,
                    253,
                    0.08
                );

            border-radius: 30px;

            padding:
                7px
                12px;

            margin-bottom: 16px;
        }


        .login-bienvenido i {

            font-size: 13px;
        }


        .login-titulo {

            font-size: 32px;

            font-weight: 700;

            color:
                #172033;

            margin:
                0
                0
                9px;

            letter-spacing:
                -0.6px;
        }


        .login-subtitulo {

            font-size: 13px;

            line-height: 1.7;

            color:
                #7a8495;

            margin: 0;

            max-width: 390px;
        }


        /* =====================================================
           FORMULARIO
        ====================================================== */

        .login-formulario {

            width: 100%;
        }


        .form-grupo {

            margin-bottom: 21px;
        }


        .form-label {

            font-size: 12px;

            font-weight: 600;

            color:
                #303a4d;

            margin-bottom: 8px;
        }


        .input-icono {

            position: relative;
        }


        .input-icono > i {

            position: absolute;

            left: 16px;

            top: 50%;

            transform:
                translateY(-50%);

            color:
                #8c97a8;

            z-index: 2;

            font-size: 16px;
        }


        .form-control {

            width: 100%;

            min-height: 52px;

            border:
                1px solid
                #e1e6ed;

            border-radius: 12px;

            background:
                #f9fafc;

            color:
                #202939;

            font-size: 13px;

            padding:
                0
                45px;

            transition:
                all 0.2s ease;
        }


        .form-control::placeholder {

            color:
                #a4adba;
        }


        .form-control:hover {

            border-color:
                #cbd3df;
        }


        .form-control:focus {

            background:
                #ffffff;

            border-color:
                #86b7fe;

            box-shadow:
                0 0 0 4px
                rgba(
                    13,
                    110,
                    253,
                    0.09
                );
        }


        /* =====================================================
           CONTRASEÑA
        ====================================================== */

        .password-contenedor {

            position: relative;
        }


        .password-contenedor .form-control {

            padding-right: 50px;
        }


        .btn-mostrar-password {

            position: absolute;

            right: 9px;

            top: 50%;

            transform:
                translateY(-50%);

            width: 36px;

            height: 36px;

            border: 0;

            background:
                transparent;

            color:
                #8994a5;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 9px;

            transition:
                all 0.2s ease;
        }


        .btn-mostrar-password:hover {

            color:
                #0d6efd;

            background:
                rgba(
                    13,
                    110,
                    253,
                    0.08
                );
        }


        /* =====================================================
           ALERTA
        ====================================================== */

        .alert-login {

            border: 0;

            border-radius: 12px;

            background:
                #fff1f2;

            color:
                #b42318;

            font-size: 12px;

            line-height: 1.5;

            padding:
                12px
                14px;

            margin-bottom: 20px;
        }


        .alert-login i {

            font-size: 16px;
        }


        /* =====================================================
           BOTÓN
        ====================================================== */

        .btn-login {

            width: 100%;

            min-height: 52px;

            border: 0;

            border-radius: 12px;

            background:
                linear-gradient(
                    135deg,
                    #0d6efd,
                    #087fce
                );

            color:
                #ffffff;

            font-size: 13px;

            font-weight: 600;

            box-shadow:
                0 10px 22px
                rgba(
                    13,
                    110,
                    253,
                    0.20
                );

            transition:
                all 0.2s ease;
        }


        .btn-login:hover {

            transform:
                translateY(-1px);

            box-shadow:
                0 14px 28px
                rgba(
                    13,
                    110,
                    253,
                    0.28
                );

            color:
                #ffffff;
        }


        .btn-login:active {

            transform:
                translateY(0);
        }


        /* =====================================================
           PIE
        ====================================================== */

        .login-pie {

            margin-top: 32px;

            font-size: 10px;

            color:
                #a1a9b6;

            display: flex;

            align-items: center;

            gap: 6px;
        }


        .login-pie i {

            color:
                #28a745;

            font-size: 11px;
        }


        /* =====================================================
           LADO DERECHO - IMAGEN
        ====================================================== */

        .login-derecha {

            position: relative;

            min-height: 720px;

            background-color:
                #0c2438;

            background-image:
                linear-gradient(
                    135deg,
                    rgba(
                        3,
                        38,
                        68,
                        0.84
                    ),
                    rgba(
                        8,
                        113,
                        145,
                        0.55
                    )
                ),
                url('../public/img/login-laboratorio.jpg');

            background-size:
                cover;

            background-position:
                center;

            overflow: hidden;
        }


        /* =====================================================
           CAPA DECORATIVA
        ====================================================== */

        .login-derecha::before {

            content: '';

            position: absolute;

            width: 420px;

            height: 420px;

            border-radius: 50%;

            background:
                rgba(
                    255,
                    255,
                    255,
                    0.07
                );

            top:
                -180px;

            right:
                -140px;
        }


        .login-derecha::after {

            content: '';

            position: absolute;

            width: 300px;

            height: 300px;

            border-radius: 50%;

            background:
                rgba(
                    13,
                    202,
                    240,
                    0.08
                );

            bottom:
                -130px;

            left:
                -120px;
        }


        /* =====================================================
           CONTENIDO DERECHO
        ====================================================== */

        .laboratorio-contenido {

            position: relative;

            z-index: 2;

            height: 100%;

            min-height: 720px;

            display: flex;

            flex-direction: column;

            justify-content: space-between;

            padding:
                55px
                60px;
        }


        .laboratorio-etiqueta {

            display: inline-flex;

            align-items: center;

            gap: 8px;

            align-self: flex-start;

            color:
                rgba(
                    255,
                    255,
                    255,
                    0.90
                );

            background:
                rgba(
                    255,
                    255,
                    255,
                    0.12
                );

            border:
                1px solid
                rgba(
                    255,
                    255,
                    255,
                    0.16
                );

            backdrop-filter:
                blur(10px);

            -webkit-backdrop-filter:
                blur(10px);

            border-radius: 30px;

            padding:
                9px
                14px;

            font-size: 10px;

            font-weight: 500;

            letter-spacing:
                0.7px;
        }


        .laboratorio-etiqueta i {

            color:
                #5ee7f7;

            font-size: 13px;
        }


        /* =====================================================
           TEXTO PRINCIPAL
        ====================================================== */

        .laboratorio-texto {

            max-width: 560px;
        }


        .laboratorio-titulo {

            color:
                #ffffff;

            font-size: 38px;

            font-weight: 700;

            line-height: 1.2;

            letter-spacing:
                -0.8px;

            margin:
                0
                0
                17px;
        }


        .laboratorio-descripcion {

            color:
                rgba(
                    255,
                    255,
                    255,
                    0.78
                );

            font-size: 13px;

            line-height: 1.8;

            max-width: 510px;

            margin: 0;
        }


        /* =====================================================
           NOTAS
        ====================================================== */

        .laboratorio-notas {

            display: grid;

            grid-template-columns:
                repeat(
                    3,
                    1fr
                );

            gap: 13px;

            max-width: 650px;
        }


        .nota-laboratorio {

            min-height: 130px;

            padding:
                20px
                18px;

            border-radius: 16px;

            background:
                rgba(
                    255,
                    255,
                    255,
                    0.10
                );

            border:
                1px solid
                rgba(
                    255,
                    255,
                    255,
                    0.14
                );

            backdrop-filter:
                blur(12px);

            -webkit-backdrop-filter:
                blur(12px);

            transition:
                transform 0.2s ease,
                background 0.2s ease;
        }


        .nota-laboratorio:hover {

            transform:
                translateY(-4px);

            background:
                rgba(
                    255,
                    255,
                    255,
                    0.15
                );
        }


        .nota-icono {

            width: 34px;

            height: 34px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 10px;

            background:
                rgba(
                    255,
                    255,
                    255,
                    0.13
                );

            color:
                #ffffff;

            margin-bottom: 12px;

            font-size: 15px;
        }


        .nota-titulo {

            color:
                #ffffff;

            font-size: 11px;

            font-weight: 600;

            margin:
                0
                0
                5px;
        }


        .nota-texto {

            color:
                rgba(
                    255,
                    255,
                    255,
                    0.65
                );

            font-size: 9px;

            line-height: 1.6;

            margin: 0;
        }


        /* =====================================================
           PIE DERECHO
        ====================================================== */

        .laboratorio-pie {

            display: flex;

            justify-content: space-between;

            align-items: center;

            color:
                rgba(
                    255,
                    255,
                    255,
                    0.48
                );

            font-size: 9px;

            padding-top:
                20px;
        }


        .laboratorio-pie span {

            display: flex;

            align-items: center;

            gap: 6px;
        }


        .laboratorio-pie i {

            font-size: 11px;

            color:
                #5ee7f7;
        }


        /* =====================================================
           RESPONSIVE
        ====================================================== */

        @media (
            max-width: 1100px
        ) {

            body {

                padding: 15px;
            }


            .login-principal {

                grid-template-columns:
                    48%
                    52%;
            }


            .login-izquierda {

                padding:
                    45px;
            }


            .laboratorio-contenido {

                padding:
                    45px;
            }


            .laboratorio-titulo {

                font-size: 32px;
            }

        }


        @media (
            max-width: 900px
        ) {

            body {

                padding: 0;
            }


            .login-principal {

                min-height: 100vh;

                max-width: none;

                border-radius: 0;

                grid-template-columns:
                    1fr;
            }


            .login-derecha {

                display: none;
            }


            .login-izquierda {

                min-height: 100vh;

                padding:
                    45px
                    30px;

                justify-content: center;
            }


            .login-marca {

                margin-bottom: 55px;
            }


            .login-titulo {

                font-size: 30px;
            }

        }


        @media (
            max-width: 480px
        ) {

            .login-izquierda {

                padding:
                    30px
                    22px;
            }


            .login-marca {

                margin-bottom: 45px;
            }


            .login-marca-icono {

                width: 44px;

                height: 44px;

                font-size: 20px;
            }


            .login-marca-nombre {

                font-size: 15px;
            }


            .login-titulo {

                font-size: 27px;
            }


            .login-subtitulo {

                font-size: 12px;
            }


            .form-control {

                min-height: 50px;
            }


            .btn-login {

                min-height: 50px;
            }


            .login-pie {

                margin-top: 27px;
            }

        }

    </style>

</head>


<body>


<div class="login-principal">


    <!-- =====================================================
         LADO IZQUIERDO
    ====================================================== -->

    <section class="login-izquierda">


        <!-- =================================================
             MARCA
        ================================================== -->

        <div class="login-marca">


            <div class="login-marca-icono">

                <i class="bi bi-droplet-half"></i>

            </div>


            <div class="login-marca-texto">

                <span class="login-marca-nombre">

                    Sistema de Laboratorio

                </span>


                <span class="login-marca-subtitulo">

                    Gestión y resultados

                </span>

            </div>


        </div>


        <!-- =================================================
             CABECERA
        ================================================== -->

        <div class="login-cabecera">


            <div class="login-bienvenido">

                <i class="bi bi-shield-check"></i>

                Acceso seguro

            </div>


            <h1 class="login-titulo">

                Bienvenido

            </h1>


            <p class="login-subtitulo">

                Ingrese sus credenciales para acceder
                al sistema de gestión del laboratorio.

            </p>


        </div>


        <!-- =================================================
             FORMULARIO
        ================================================== -->

        <div class="login-formulario">


            <?php if ($error !== ''): ?>


                <div
                    class="alert alert-login d-flex align-items-center"
                    role="alert"
                >

                    <i
                        class="bi bi-exclamation-circle me-2"
                    ></i>


                    <div>

                        <?= htmlspecialchars(
                            $error,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </div>

                </div>


            <?php endif; ?>


            <form
                method="POST"
                action="index.php?controller=auth&action=autenticar"
                autocomplete="off"
            >


                <!-- =========================================
                     IDENTIFICACIÓN
                ========================================== -->

                <div class="form-grupo">


                    <label
                        for="identificacion"
                        class="form-label"
                    >

                        Identificación

                    </label>


                    <div class="input-icono">


                        <i class="bi bi-person-badge"></i>


                        <input
                            type="text"
                            id="identificacion"
                            name="identificacion"
                            class="form-control"
                            placeholder="Ingrese su identificación"
                            autocomplete="username"
                            maxlength="50"
                            required
                            autofocus
                        >


                    </div>


                </div>


                <!-- =========================================
                     CONTRASEÑA
                ========================================== -->

                <div class="form-grupo">


                    <label
                        for="password"
                        class="form-label"
                    >

                        Contraseña

                    </label>


                    <div class="password-contenedor">


                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            placeholder="Ingrese su contraseña"
                            autocomplete="current-password"
                            maxlength="100"
                            required
                        >


                        <button
                            type="button"
                            class="btn-mostrar-password"
                            id="btnMostrarPassword"
                            aria-label="Mostrar contraseña"
                        >

                            <i
                                class="bi bi-eye"
                                id="iconoPassword"
                            ></i>

                        </button>


                    </div>


                </div>


                <!-- =========================================
                     BOTÓN
                ========================================== -->

                <button
                    type="submit"
                    class="btn btn-login"
                >

                    <i
                        class="bi bi-box-arrow-in-right me-2"
                    ></i>

                    Iniciar sesión

                </button>


            </form>


        </div>


        <!-- =================================================
             PIE
        ================================================== -->

        <div class="login-pie">

            <i class="bi bi-shield-check"></i>

            Sistema de gestión de laboratorio

        </div>


    </section>


    <!-- =====================================================
         LADO DERECHO
    ====================================================== -->

    <section class="login-derecha">


        <div class="laboratorio-contenido">


            <!-- =============================================
                 ETIQUETA
            ============================================== -->

            <div class="laboratorio-etiqueta">

                <i class="bi bi-stars"></i>

                Tecnología y precisión para el diagnóstico

            </div>


            <!-- =============================================
                 TEXTO
            ============================================== -->

            <div class="laboratorio-texto">


                <h2 class="laboratorio-titulo">

                    Ciencia que ayuda
                    a cuidar la vida.

                </h2>


                <p class="laboratorio-descripcion">

                    Un entorno diseñado para gestionar
                    de manera eficiente los procesos del
                    laboratorio, desde la recepción de
                    muestras hasta la entrega de resultados.

                </p>


            </div>


            <!-- =============================================
                 NOTAS
            ============================================== -->

            <div class="laboratorio-notas">


                <!-- NOTA 1 -->

                <div class="nota-laboratorio">


                    <div class="nota-icono">

                        <i class="bi bi-shield-check"></i>

                    </div>


                    <h3 class="nota-titulo">

                        Procesos seguros

                    </h3>


                    <p class="nota-texto">

                        Información organizada y
                        acceso controlado al sistema.

                    </p>


                </div>


                <!-- NOTA 2 -->

                <div class="nota-laboratorio">


                    <div class="nota-icono">

                        <i class="bi bi-cpu"></i>

                    </div>


                    <h3 class="nota-titulo">

                        Tecnología

                    </h3>


                    <p class="nota-texto">

                        Herramientas para facilitar
                        la gestión del laboratorio.

                    </p>


                </div>


                <!-- NOTA 3 -->

                <div class="nota-laboratorio">


                    <div class="nota-icono">

                        <i class="bi bi-clipboard2-pulse"></i>

                    </div>


                    <h3 class="nota-titulo">

                        Resultados

                    </h3>


                    <p class="nota-texto">

                        Seguimiento organizado de
                        muestras y resultados.

                    </p>


                </div>


            </div>


            <!-- =============================================
                 PIE DERECHO
            ============================================== -->

            <div class="laboratorio-pie">


                <span>

                    <i class="bi bi-check-circle"></i>

                    Sistema disponible

                </span>


                <span>

                    Gestión de laboratorio

                </span>


            </div>


        </div>


    </section>


</div>


<!-- =========================================================
     JAVASCRIPT
========================================================== -->

<script>


    const btnMostrarPassword =
        document.getElementById(
            'btnMostrarPassword'
        );


    const password =
        document.getElementById(
            'password'
        );


    const iconoPassword =
        document.getElementById(
            'iconoPassword'
        );


    if (
        btnMostrarPassword &&
        password &&
        iconoPassword
    ) {


        btnMostrarPassword.addEventListener(
            'click',
            function ()
            {


                if (
                    password.type === 'password'
                ) {


                    password.type =
                        'text';


                    iconoPassword.className =
                        'bi bi-eye-slash';


                    btnMostrarPassword.setAttribute(
                        'aria-label',
                        'Ocultar contraseña'
                    );


                } else {


                    password.type =
                        'password';


                    iconoPassword.className =
                        'bi bi-eye';


                    btnMostrarPassword.setAttribute(
                        'aria-label',
                        'Mostrar contraseña'
                    );

                }

            }
        );

    }

</script>


</body>

</html>

