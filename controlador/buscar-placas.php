<?php
header('Content-Type: application/json');

include("conexion.php");

if (!isset($_GET['query'])) {
    echo json_encode([]);
    exit;
}

$busqueda = trim($_GET['query']);

// Usamos parámetros en lugar de concatenar para evitar inyección SQL
$sql = "SELECT id_vehiculo, placa 
        FROM vehiculo 
        WHERE placa LIKE :busqueda 
        LIMIT 5";
$stmt = $pdo->prepare($sql);
$stmt->execute([':busqueda' => "%$busqueda%"]);

$placas = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($placas);
?>
