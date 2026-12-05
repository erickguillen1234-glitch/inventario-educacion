<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Inicio - Inventario Educativo';
$basePath = '.';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title">Módulo de Propietarios</h5>
                <p class="card-text text-muted">Gestión de propietarios con validación oficial de cédula ecuatoriana.</p>
                <a href="propietarios/index.php" class="btn btn-primary">Ir a Propietarios</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title">Módulo de Bienes</h5>
                <p class="card-text text-muted">Registro de bienes con código autogenerado, mayúsculas forzadas y asignación.</p>
                <a href="bienes/index.php" class="btn btn-success">Ir a Bienes</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
