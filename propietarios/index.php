<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/validaciones.php';

$pdo = getDB();
$propietarios = $pdo->query('SELECT * FROM tbl_propietario_educacion ORDER BY id_propietario DESC')->fetchAll();

$pageTitle = 'Propietarios - Inventario Educativo';
$basePath = '..';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 mb-0">Listado de Propietarios</h2>
    <a href="crear.php" class="btn btn-primary">+ Nuevo Propietario</a>
</div>

<?php if (!empty($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= e($_GET['msg']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (!empty($_GET['err'])): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= e($_GET['err']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Cédula</th>
                    <th>Apellidos</th>
                    <th>Nombres</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($propietarios)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No hay propietarios registrados.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($propietarios as $p): ?>
                        <tr>
                            <td><?= (int) $p['id_propietario'] ?></td>
                            <td><?= e($p['ced_propietario']) ?></td>
                            <td><?= e($p['ape_propietario']) ?></td>
                            <td><?= e($p['nom_propietario']) ?></td>
                            <td><?= e($p['cor_propietario']) ?></td>
                            <td><?= e($p['tel_propietario']) ?></td>
                            <td class="text-end">
                                <a href="editar.php?id=<?= (int) $p['id_propietario'] ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                                <a href="eliminar.php?id=<?= (int) $p['id_propietario'] ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('¿Seguro que deseas eliminar este propietario?');">
                                    Eliminar
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
