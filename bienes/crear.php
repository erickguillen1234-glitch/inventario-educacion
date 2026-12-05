<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/validaciones.php';

$pdo = getDB();
$propietarios = $pdo->query(
    'SELECT id_propietario, ced_propietario, ape_propietario, nom_propietario
     FROM tbl_propietario_educacion
     ORDER BY ape_propietario, nom_propietario'
)->fetchAll();

$estados = estadosBienPermitidos();
$codigoGenerado = generarCodigoBien($pdo);
$errores = [];
$datos = [
    'cod_bien' => $codigoGenerado,
    'nom_bien' => '',
    'ubi_bien' => '',
    'est_bien' => '',
    'pro_bien' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos['cod_bien'] = generarCodigoBien($pdo);
    $datos['nom_bien'] = mb_strtoupper(trim($_POST['nom_bien'] ?? ''), 'UTF-8');
    $datos['ubi_bien'] = trim($_POST['ubi_bien'] ?? '');
    $datos['est_bien'] = trim($_POST['est_bien'] ?? '');
    $datos['pro_bien'] = (int) ($_POST['pro_bien'] ?? 0);
    $usuBien = (string) ($_SESSION['usu_cedula'] ?? '');

    if ($datos['nom_bien'] === '') {
        $errores[] = 'El nombre del bien es obligatorio.';
    }
    if ($datos['ubi_bien'] === '') {
        $errores[] = 'La ubicación del bien es obligatoria.';
    }
    if (!in_array($datos['est_bien'], $estados, true)) {
        $errores[] = 'El estado seleccionado no es válido.';
    }
    if ($datos['pro_bien'] <= 0) {
        $errores[] = 'Debe seleccionar un propietario válido.';
    }
    if ($usuBien === '') {
        $errores[] = 'No se pudo identificar al usuario que registra.';
    }

    if (empty($errores)) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO tbl_bienes (cod_bien, nom_bien, ubi_bien, est_bien, usu_bien, pro_bien)
                 VALUES (:cod, :nom, :ubi, :est, :usu, :pro)'
            );
            $stmt->execute([
                ':cod' => $datos['cod_bien'],
                ':nom' => $datos['nom_bien'],
                ':ubi' => $datos['ubi_bien'],
                ':est' => $datos['est_bien'],
                ':usu' => $usuBien,
                ':pro' => $datos['pro_bien'],
            ]);
            header('Location: index.php?msg=' . urlencode('Bien registrado correctamente.'));
            exit;
        } catch (PDOException $e) {
            $errores[] = 'Error al guardar el bien: ' . $e->getMessage();
        }
    }
}

$pageTitle = 'Registrar Bien - Inventario Educativo';
$basePath = '..';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h2 class="h5 mb-0">Registrar Bien</h2>
            </div>
            <div class="card-body">
                <?php if (empty($propietarios)): ?>
                    <div class="alert alert-warning">
                        Primero debes <a href="../propietarios/crear.php">registrar al menos un propietario</a> para asignar bienes.
                    </div>
                <?php endif; ?>

                <?php if (!empty($errores)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errores as $err): ?>
                                <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="cod_bien" class="form-label">Código</label>
                            <input type="text" class="form-control bg-light" id="cod_bien" name="cod_bien"
                                   value="<?= e($datos['cod_bien']) ?>" readonly>
                        </div>
                        <div class="col-md-8 mb-3">
                            <label for="nom_bien" class="form-label">Nombre del Bien *</label>
                            <input type="text" class="form-control uppercase-input" id="nom_bien" name="nom_bien"
                                   maxlength="240" required value="<?= e($datos['nom_bien']) ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="ubi_bien" class="form-label">Ubicación *</label>
                            <input type="text" class="form-control" id="ubi_bien" name="ubi_bien"
                                   maxlength="100" required value="<?= e($datos['ubi_bien']) ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="est_bien" class="form-label">Estado *</label>
                            <select class="form-select" id="est_bien" name="est_bien" required>
                                <option value="">Seleccione...</option>
                                <?php foreach ($estados as $estado): ?>
                                    <option value="<?= e($estado) ?>" <?= $datos['est_bien'] === $estado ? 'selected' : '' ?>>
                                        <?= e($estado) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="pro_bien" class="form-label">Propietario Asignado *</label>
                        <select class="form-select" id="pro_bien" name="pro_bien" required>
                            <option value="">Seleccione un propietario...</option>
                            <?php foreach ($propietarios as $p): ?>
                                <option value="<?= (int) $p['id_propietario'] ?>"
                                    <?= (int) $datos['pro_bien'] === (int) $p['id_propietario'] ? 'selected' : '' ?>>
                                    <?= e($p['ced_propietario'] . ' - ' . $p['ape_propietario'] . ' ' . $p['nom_propietario']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="index.php" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-success" <?= empty($propietarios) ? 'disabled' : '' ?>>Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
