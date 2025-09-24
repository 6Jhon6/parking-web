<?php
include("conexion.php");

if (isset($_GET['dni'])) {
    $dni = strtoupper(trim($_GET['dni']));
    
    // Usamos LIKE con el parámetro
    $sql = "SELECT id_conductor, nombre, apellido, dni, telefono 
            FROM conductor 
            WHERE dni LIKE :dni 
            LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':dni' => $dni . '%']);
    $conductor = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($conductor) {
        echo json_encode($conductor);
    } else {
        echo json_encode(null);
    }
} else {
    echo json_encode(null);
}
?>
