<?php
declare(strict_types=1);

/**
 * Valida una cédula ecuatoriana de 10 dígitos mediante módulo 10.
 */
function validarCedulaEcuatoriana(string $cedula): bool
{
    if (!preg_match('/^\d{10}$/', $cedula)) {
        return false;
    }

    $provincia = (int) substr($cedula, 0, 2);
    if ($provincia < 1 || $provincia > 24) {
        return false;
    }

    $tercerDigito = (int) $cedula[2];
    if ($tercerDigito >= 6) {
        return false;
    }

    $coeficientes = [2, 1, 2, 1, 2, 1, 2, 1, 2];
    $suma = 0;

    for ($i = 0; $i < 9; $i++) {
        $valor = ((int) $cedula[$i]) * $coeficientes[$i];
        if ($valor >= 10) {
            $valor -= 9;
        }
        $suma += $valor;
    }

    $digitoVerificador = (10 - ($suma % 10)) % 10;
    return $digitoVerificador === (int) $cedula[9];
}

/**
 * Genera el siguiente código único para tbl_bienes con formato BIEN-0001.
 */
function generarCodigoBien(PDO $pdo): string
{
    $stmt = $pdo->query('SELECT MAX(id_bien) AS max_id FROM tbl_bienes');
    $row = $stmt->fetch();
    $siguiente = ((int) ($row['max_id'] ?? 0)) + 1;
    return sprintf('BIEN-%04d', $siguiente);
}

/**
 * Lista cerrada de estados permitidos para un bien.
 */
function estadosBienPermitidos(): array
{
    return ['BUENO', 'MALO', 'REGULAR', 'EXCELENTE'];
}

function e(?string $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}
