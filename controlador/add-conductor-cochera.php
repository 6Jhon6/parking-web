<?php
include("conexion.php");

$id_reserva = $_POST['id_reserva'] ?? null;
$id_conductor = $_POST['id_conductor'] ?? null;

if ($id_reserva && $id_conductor) {
    $stmt = $pdo->prepare("UPDATE reserva SET id_conductor = :id_conductor WHERE id_reserva = :id_reserva");
    $stmt->execute([
        ':id_conductor' => $id_conductor,
        ':id_reserva' => $id_reserva
    ]);
    echo "Actualizado";
} else {
    echo "Datos incompletos";
}
?>