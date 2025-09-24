<?php
include("conexion.php");

if (
    !empty($_POST['dni']) &&
    !empty($_POST['nombre']) &&
    !empty($_POST['apellido'])
) {
    $dni      = mb_strtoupper(trim($_POST['dni']), 'UTF-8');
    $nombre   = mb_strtoupper(trim($_POST['nombre']), 'UTF-8');
    $apellido = mb_strtoupper(trim($_POST['apellido']), 'UTF-8');
    $telefono = !empty(trim($_POST['telefono'] ?? '')) ? strtoupper(trim($_POST['telefono'])) : null;

    // Verificar si el conductor ya está registrado
    $checkQuery = "SELECT id_conductor FROM conductor WHERE dni = :dni LIMIT 1";
    $stmtCheck  = $pdo->prepare($checkQuery);
    $stmtCheck->execute([':dni' => $dni]);

    if ($stmtCheck->rowCount() > 0) {
        echo "<p class='alert'>Ya Registrado</p>";
    } else {
        $carpetaDestino = "../img-conductor/";
        $rutaArchivo1   = null;
        $rutaArchivo2   = null;

        // Subir foto 1
        if (isset($_FILES['fotoConductor1']) && $_FILES['fotoConductor1']['error'] == UPLOAD_ERR_OK) {
            $foto1           = $_FILES['fotoConductor1'];
            $nombreArchivo1  = uniqid("c1_", true) . "-" . basename($foto1['name']);
            $rutaArchivo1    = $carpetaDestino . $nombreArchivo1;
            move_uploaded_file($foto1['tmp_name'], $rutaArchivo1);
        }

        // Subir foto 2 (opcional)
        if (isset($_FILES['fotoConductor2']) && $_FILES['fotoConductor2']['error'] == UPLOAD_ERR_OK) {
            $foto2           = $_FILES['fotoConductor2'];
            $nombreArchivo2  = uniqid("c2_", true) . "-" . basename($foto2['name']);
            $rutaArchivo2    = $carpetaDestino . $nombreArchivo2;
            move_uploaded_file($foto2['tmp_name'], $rutaArchivo2);
        }

        // Insertar en la BD
        $sql = "INSERT INTO conductor (dni, nombre, apellido, telefono, ruta_foto_c1, ruta_foto_c2) 
                VALUES (:dni, :nombre, :apellido, :telefono, :foto1, :foto2)";
        $stmt = $pdo->prepare($sql);

        $success = $stmt->execute([
            ':dni'      => $dni,
            ':nombre'   => $nombre,
            ':apellido' => $apellido,
            ':telefono' => $telefono,
            ':foto1'    => $rutaArchivo1,
            ':foto2'    => $rutaArchivo2
        ]);

        if ($success) {
            echo "<p class='succefull'>✅ Registro exitoso</p>";
        } else {
            echo "<p class='alert'>❌ Ocurrió un error al registrar</p>";
        }
    }
} else {
    echo "<p class='alert'>⚠️ Llena todos los campos</p>";
}
