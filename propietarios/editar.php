<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/validaciones.php';

$pdo = getDB();
$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM tbl_propietario_educacion WHERE id_propietario = :id');
$stmt->execute([':id' => $id]);
$propietario = $stmt->fetch();

if (!$propietario) {
    header('Location: index.php?err=' . urlencode('Propietario no encontrado.'));
    exit;
}

$errores = [];
$datos = $propietario;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos['ced_propietario'] = trim($_POST['ced_propietario'] ?? '');
    $datos['ape_propietario'] = trim($_POST['ape_propietario'] ?? '');
    $datos['nom_propietario'] = trim($_POST['nom_propietario'] ?? '');
    $datos['cor_propietario'] = trim($_POST['cor_propietario'] ?? '');
    $datos['tel_propietario'] = trim($_POST['tel_propietario'] ?? '');

    if (!validarCedulaEcuatoriana($datos['ced_propietario'])) {
        $errores[] = 'La cédula ingresada no es una cédula ecuatoriana válida.';
    }
    if ($datos['ape_propietario'] === '') {
        $errores[] = 'Los apellidos son obligatorios.';
    }
    if ($datos['nom_propietario'] === '') {
        $errores[] = 'Los nombres son obligatorios.';
    }
    if ($datos['cor_propietario'] !== '' && !filter_var($datos['cor_propietario'], FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El correo electrónico no tiene un formato válido.';
    }

    if (empty($errores)) {
        try {
            $upd = $pdo->prepare(
                'UPDATE tbl_propietario_educacion
                 SET ced_propietario = :ced,
                     ape_propietario = :ape,
                     nom_propietario = :nom,
                     cor_propietario = :cor,
                     tel_propietario = :tel
                 WHERE id_propietario = :id'
            );
            $upd->execute([
                ':ced' => $datos['ced_propietario'],
                ':ape' => $datos['ape_propietario'],
                ':nom' => $datos['nom_propietario'],
                ':cor' => $datos['cor_propietario'] !== '' ? $datos['cor_propietario'] : null,
                ':tel' => $datos['tel_propietario'] !== '' ? $datos['tel_propietario'] : null,
                ':id'  => $id,
            ]);
            header('Location: index.php?msg=' . urlencode('Propietario actualizado correctamente.'));
            exit;
        } catch (PDOException $e) {
            $errores[] = ($e->getCode() === '23000')
                ? 'Ya existe otro propietario con esa cédula.'
                : 'Error al actualizar: ' . $e->getMessage();
        }
    }
}

$pageTitle = 'Editar Propietario - Inventario Educativo';
$basePath = '..';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h2 class="h5 mb-0">Editar Propietario</h2>
            </div>
            <div class="card-body">
                <?php if (!empty($errores)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errores as $err): ?>
                                <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form id="formPropietario" method="POST" novalidate>
                    <div class="mb-3">
                        <label for="ced_propietario" class="form-label">Cédula *</label>
                        <input type="text" class="form-control" id="ced_propietario" name="ced_propietario"
                               maxlength="10" pattern="\d{10}" required value="<?= e($datos['ced_propietario']) ?>">
                        <div class="invalid-feedback">Ingrese una cédula ecuatoriana válida de 10 dígitos.</div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="ape_propietario" class="form-label">Apellidos *</label>
                            <input type="text" class="form-control" id="ape_propietario" name="ape_propietario"
                                   maxlength="100" required value="<?= e($datos['ape_propietario']) ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="nom_propietario" class="form-label">Nombres *</label>
                            <input type="text" class="form-control" id="nom_propietario" name="nom_propietario"
                                   maxlength="100" required value="<?= e($datos['nom_propietario']) ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="cor_propietario" class="form-label">Correo</label>
                            <input type="email" class="form-control" id="cor_propietario" name="cor_propietario"
                                   maxlength="150" value="<?= e($datos['cor_propietario']) ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tel_propietario" class="form-label">Teléfono</label>
                            <input type="text" class="form-control" id="tel_propietario" name="tel_propietario"
                                   maxlength="15" value="<?= e($datos['tel_propietario']) ?>">
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="index.php" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
