<?php
include("conexion.php");

if (isset($_POST['registrar-propietario'])) {
    if (
        !empty($_POST['dni']) &&
        !empty($_POST['nombre']) &&
        !empty($_POST['apellido'])
    ) {
        $dni         = mb_strtoupper(trim($_POST['dni']), 'UTF-8');
        $nombre      = mb_strtoupper(trim($_POST['nombre']), 'UTF-8');
        $apellido    = mb_strtoupper(trim($_POST['apellido']), 'UTF-8');
        $telefono    = trim($_POST['telefono'] ?? '');
        $vehiculo_id = $_POST['vehiculo_id'];

        // Verificar si el propietario ya está registrado
        $checkQuery = "SELECT id_propietario FROM propietario WHERE dni = :dni LIMIT 1";
        $stmtCheck  = $pdo->prepare($checkQuery);
        $stmtCheck->execute([':dni' => $dni]);

        if ($stmtCheck->rowCount() > 0) {
            echo "<p class='alert'>⚠️ Este Propietario ya ha sido registrado</p>";
        } else {
            $carpetaDestino = "../img-propietario/";
            $rutaArchivo1   = null;
            $rutaArchivo2   = null;

            // Subir foto 1
            if (isset($_FILES['fotoPropietario1']) && $_FILES['fotoPropietario1']['error'] == UPLOAD_ERR_OK) {
                $foto1          = $_FILES['fotoPropietario1'];
                $nombreArchivo1 = uniqid("p1_", true) . "-" . basename($foto1['name']);
                $rutaArchivo1   = $carpetaDestino . $nombreArchivo1;
                move_uploaded_file($foto1['tmp_name'], $rutaArchivo1);
            }

            // Subir foto 2 (opcional)
            if (isset($_FILES['fotoPropietario2']) && $_FILES['fotoPropietario2']['error'] == UPLOAD_ERR_OK) {
                $foto2          = $_FILES['fotoPropietario2'];
                $nombreArchivo2 = uniqid("p2_", true) . "-" . basename($foto2['name']);
                $rutaArchivo2   = $carpetaDestino . $nombreArchivo2;
                move_uploaded_file($foto2['tmp_name'], $rutaArchivo2);
            }

            // Insertar en la BD
            $sql = "INSERT INTO propietario 
                        (nombre, apellido, dni, telefono, ruta_foto_p1, ruta_foto_p2, id_vehiculo) 
                    VALUES 
                        (:nombre, :apellido, :dni, :telefono, :foto1, :foto2, :vehiculo_id)";
            $stmt = $pdo->prepare($sql);

            $success = $stmt->execute([
                ':nombre'     => $nombre,
                ':apellido'   => $apellido,
                ':dni'        => $dni,
                ':telefono'   => $telefono,
                ':foto1'      => $rutaArchivo1,
                ':foto2'      => $rutaArchivo2,
                ':vehiculo_id'=> $vehiculo_id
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
}
