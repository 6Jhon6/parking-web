<?php
include("conexion.php");

$id_reserva = $_POST['id_reserva'] ?? null;

if (!$id_reserva || !isset($_FILES['imagenes']) || empty($_FILES['imagenes']['name'][0])) {
    echo "<p style='color:red'>Debes seleccionar al menos una imagen.</p>";
    exit;
}

if (count($_FILES['imagenes']['name']) > 15) {
    echo "<p style='color:red'>Solo puedes subir máximo 15 imágenes.</p>";
    exit;
}

$carpetaDestino = "../img-reserva-ingreso/";
$totalSubidas   = 0;


// Verificar si ya existen imágenes en la BD para ese id_reserva
$stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM imagenes_reserva WHERE id_reserva = :id_reserva");
$stmtCheck->execute([':id_reserva' => $id_reserva]);
$existen = $stmtCheck->fetchColumn();

if ($existen > 0) {
    // Si existen, elimina los registros de la BD (no borra archivos)
    $stmtDelete = $pdo->prepare("DELETE FROM imagenes_reserva WHERE id_reserva = :id_reserva");
    $stmtDelete->execute([':id_reserva' => $id_reserva]);
}

$total = count($_FILES['imagenes']['name']); 
// Insertar las nuevas imágenes

for ($i = 0; $i < $total; $i++) {
    if ($_FILES['imagenes']['error'][$i] === UPLOAD_ERR_OK) {
        $extension = strtolower(pathinfo($_FILES['imagenes']['name'][$i], PATHINFO_EXTENSION));
        $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($extension, $extensionesPermitidas)) {
            echo "<p style='color:red'>Formato no permitido: $extension</p>";
            exit;
        }

        $nombreSeguro = uniqid("img_", true) . "." . $extension;
        $rutaRelativa = "../img-reserva-ingreso/" . $nombreSeguro;
        $rutaCompleta = __DIR__ . "/" . $rutaRelativa;

        if (move_uploaded_file($_FILES['imagenes']['tmp_name'][$i], $rutaCompleta)) {
            $stmt = $pdo->prepare("INSERT INTO imagenes_reserva (id_reserva, ruta_imagen) VALUES (:id_reserva, :ruta)");
            $stmt->execute([
                ':id_reserva' => $id_reserva,
                ':ruta'       => $rutaRelativa
            ]);
            $totalSubidas++;
        }
    }
}

echo "<span style='color:green'>✅ Se subieron correctamente $totalSubidas imagen(es).</span>";
?>
