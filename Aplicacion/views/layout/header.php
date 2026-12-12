<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<meta name="description" content="Aplicación web desarrollada en PHP con arquitectura MVC">

<title><?= e($titulo ?? 'Mi Proyecto') ?></title>

<!-- Bootstrap -->
<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
>

<!-- Bootstrap Icons -->
<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
>

<!-- CSS principal -->
<link
    rel="stylesheet"
    href="<?= url('public/css/style.css') ?>"
>


</head>

<body>

<?php require __DIR__ . '/navbar.php'; ?>

<main class="container-fluid py-4">