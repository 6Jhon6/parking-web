<?php
include("conexion.php");

$id_reserva = $_POST['id_reserva'] ?? null;
$empresa    = $_POST['empresa'] ?? null;

if ($id_reserva !== null) {
    // 🔹 Actualizar un solo registro
    $stmt = $pdo->prepare("UPDATE reserva SET pagado = 1 WHERE id_reserva = :id_reserva");
    $stmt->execute([':id_reserva' => $id_reserva]);

} elseif ($empresa !== null) {
    // 🔹 Actualizar todos los registros pendientes de una empresa
    $stmt = $pdo->prepare("
        UPDATE reserva R
        JOIN vehiculo V ON R.id_vehiculo = V.id_vehiculo
        SET R.pagado = 1
        WHERE V.empresa = :empresa
          AND R.pagado = 0
          AND R.salida = 1
    ");
    $stmt->execute([':empresa' => $empresa]);
}

header("Location: ../vista/cajero.php");
exit;
