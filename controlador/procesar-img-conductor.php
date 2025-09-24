<?php
include("conexion.php");

$id_conductor = $_POST['id_conductor'] ?? null;

if (!$id_conductor || !isset($_FILES['imagenes']) || empty($_FILES['imagenes']['name'][0])) {
    echo "<p style='color:red'>Debes seleccionar al menos una imagen.</p>";
    exit;
}

if (count($_FILES['imagenes']['name']) > 2) {
    echo "<p style='color:red'>Solo puedes subir máximo 2 imágenes.</p>";
    exit;
}

$carpetaDestino = "../img-conductor/";

// Variables para guardar rutas (pueden ser null)
$ruta1 = null;
$ruta2 = null;

foreach ($_FILES['imagenes']['tmp_name'] as $index => $tmpName) {
    if ($_FILES['imagenes']['error'][$index] === UPLOAD_ERR_OK) {
        $extension = strtolower(pathinfo($_FILES['imagenes']['name'][$index], PATHINFO_EXTENSION));

        // Validar extensión de imagen
        $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array($extension, $extensionesPermitidas)) {
            echo "<p style='color:red'>Formato no permitido: $extension</p>";
            exit;
        }

        // Nombre seguro y ruta
        $nombreSeguro = uniqid("img_", true) . "." . $extension;
        $rutaRelativa = $carpetaDestino . $nombreSeguro;
        $rutaCompleta = __DIR__ . "/" . $rutaRelativa;

        if (move_uploaded_file($tmpName, $rutaCompleta)) {
            if ($ruta1 === null) {
                $ruta1 = $rutaRelativa;
            } elseif ($ruta2 === null) {
                $ruta2 = $rutaRelativa;
            }
        }
    }
}

// Actualizar con PDO
$stmt = $pdo->prepare("UPDATE conductor SET ruta_foto_c1 = :ruta1, ruta_foto_c2 = :ruta2 WHERE id_conductor = :id");
$exito = $stmt->execute([
    ':ruta1' => $ruta1,
    ':ruta2' => $ruta2,
    ':id'    => $id_conductor
]);

if ($exito) {
    echo "<span style='color:green'>✅ Imagen(es) guardada(s) correctamente.</span>";
} else {
    echo "<span style='color:red'>❌ Error al guardar en la base de datos.</span>";
}
?>
