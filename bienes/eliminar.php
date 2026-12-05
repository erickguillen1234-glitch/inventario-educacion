<?php
require_once __DIR__ . '/../config/db.php';

$pdo = getDB();
$id = (int) ($_GET['id'] ?? 0);

if ($id > 0) {
    try {
        $stmt = $pdo->prepare('DELETE FROM tbl_bienes WHERE id_bien = :id');
        $stmt->execute([':id' => $id]);
        header('Location: index.php?msg=' . urlencode('Bien eliminado correctamente.'));
        exit;
    } catch (PDOException $e) {
        header('Location: index.php?err=' . urlencode('Error al eliminar: ' . $e->getMessage()));
        exit;
    }
}

header('Location: index.php');
exit;
