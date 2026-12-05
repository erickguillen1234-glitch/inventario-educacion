<?php
if (!isset($pageTitle)) {
    $pageTitle = 'Inventario Educativo';
}
if (!isset($basePath)) {
    $basePath = '..';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <style>
        .uppercase-input {
            text-transform: uppercase;
        }
    </style>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="<?= $basePath ?>/index.php">Inventario Educativo</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?= $basePath ?>/propietarios/index.php">Propietarios</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $basePath ?>/bienes/index.php">Bienes</a>
                </li>
            </ul>
            <span class="navbar-text text-white small">
                Usuario activo: <strong><?= htmlspecialchars($_SESSION['usu_cedula'] ?? 'N/A', ENT_QUOTES, 'UTF-8') ?></strong>
            </span>
        </div>
    </div>
</nav>
<div class="container pb-5">
