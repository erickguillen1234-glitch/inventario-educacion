<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/validaciones.php';

$pdo = getDB();
$sql = 'SELECT b.*, p.ced_propietario, p.ape_propietario, p.nom_propietario
        FROM tbl_bienes b
        INNER JOIN tbl_propietario_educacion p ON b.pro_bien = p.id_propietario
        ORDER BY b.id_bien DESC';
$bienes = $pdo->query($sql)->fetchAll();

$pageTitle = 'Bienes - Inventario Educativo';
$basePath = '..';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 mb-0">Listado de Bienes</h2>
    <a href="crear.php" class="btn btn-success">+ Nuevo Bien</a>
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
                    <th>Código</th>
                    <th>Nombre del Bien</th>
                    <th>Ubicación</th>
                    <th>Estado</th>
                    <th>Registrado por</th>
                    <th>Propietario</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($bienes)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No hay bienes registrados.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($bienes as $b): ?>
                        <tr>
                            <td><span class="badge bg-secondary"><?= e($b['cod_bien']) ?></span></td>
                            <td><?= e($b['nom_bien']) ?></td>
                            <td><?= e($b['ubi_bien']) ?></td>
                            <td><?= e($b['est_bien']) ?></td>
                            <td><?= e($b['usu_bien']) ?></td>
                            <td><?= e($b['ced_propietario'] . ' - ' . $b['ape_propietario'] . ' ' . $b['nom_propietario']) ?></td>
                            <td class="text-end">
                                <a href="editar.php?id=<?= (int) $b['id_bien'] ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                                <a href="eliminar.php?id=<?= (int) $b['id_bien'] ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('¿Seguro que deseas eliminar este bien?');">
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
