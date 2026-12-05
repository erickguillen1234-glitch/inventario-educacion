<?php
require_once __DIR__ . '/../config/db.php';

$pdo = getDB();
$id = (int) ($_GET['id'] ?? 0);

if ($id > 0) {
    try {
        $stmt = $pdo->prepare('DELETE FROM tbl_propietario_educacion WHERE id_propietario = :id');
        $stmt->execute([':id' => $id]);
        header('Location: index.php?msg=' . urlencode('Propietario eliminado correctamente.'));
        exit;
    } catch (PDOException $e) {
        $mensaje = ($e->getCode() === '23000')
            ? 'No se puede eliminar el propietario porque tiene bienes asignados.'
            : 'Error al eliminar: ' . $e->getMessage();
        header('Location: index.php?err=' . urlencode($mensaje));
        exit;
    }
}

header('Location: index.php');
exit;
