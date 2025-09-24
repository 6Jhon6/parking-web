<?php
include("conexion.php");

if (isset($_GET['placa'])) {
    $placa = strtoupper(trim($_GET['placa']));

    $query = "SELECT v.id_vehiculo, v.placa, v.placa2, 
                     p.vehiculo, p.diario, p.horas, 
                     v.empresa, v.numero
              FROM vehiculo v 
              JOIN precio p ON v.id_precio = p.id_precio 
              WHERE v.placa LIKE :placa
              LIMIT 1";

    $stmt = $pdo->prepare($query);
    $stmt->execute([':placa' => $placa . '%']);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        echo json_encode([
            'success'   => true,
            'id_vehiculo' => $row['id_vehiculo'],
            'placa1'    => $row['placa'],
            'placa2'    => $row['placa2'],
            'tipo'      => $row['vehiculo'],
            'precioD'   => $row['diario'],
            'precioH'   => $row['horas'],
            'empresa'   => $row['empresa'],
            'numero'    => $row['numero']
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Vehículo no encontrado'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Parámetro no recibido'
    ]);
}
?>
