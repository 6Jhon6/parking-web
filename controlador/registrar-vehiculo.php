<?php
include("conexion.php");

if (!empty($_POST['placa']) && !empty($_POST['tipo_vehiculo'])) {
    $placa          = mb_strtoupper(trim($_POST['placa']), 'UTF-8');
    $placaOpcional  = mb_strtoupper(trim($_POST['placa_opcional'] ?? ''), 'UTF-8');
    $tipoVehiculo   = $_POST['tipo_vehiculo'];

    // Función para dar formato a la placa
    function formatearPlaca($placa)
    {
        // Convertir todo a mayúsculas
        $placa = mb_strtoupper($placa, 'UTF-8');

        // Mantenemos solo letras, Ñ y números
        $placa = preg_replace('/[^A-Z0-9ñÑ]/u', '', $placa);

        // Corregimos la codificación
        $placa = str_replace('Ñ', 'Ñ', $placa);

        // Añadimos el guión si la longitud es mayor a 3
        if (strlen($placa) > 3) {
            return substr($placa, 0, 3) . '-' . substr($placa, 3);
        }

        return $placa;
    }

    // Aplicar formato
    $placa         = formatearPlaca($placa);
    $placaOpcional = $placaOpcional !== '' ? formatearPlaca($placaOpcional) : $placa;

    // Convertir tipo de vehículo a ID
    $tipos = [
        'semi_trailer'    => 1,
        'camion_remolque' => 2,
        'tracto'          => 3,
        'semi_remolque'   => 4,
        'camion_furgon'   => 5,
        'remolque'        => 6,
        'camion_mediano'  => 7,
        'camion_chico'    => 8,
        'camioneta'       => 9,
        'auto'            => 10
    ];
    $tipoVehiculo = $tipos[$tipoVehiculo] ?? 0;

    // Validar si la placa ya existe
    $checkQuery = "SELECT id_vehiculo FROM vehiculo WHERE placa = :placa LIMIT 1";
    $stmtCheck  = $pdo->prepare($checkQuery);
    $stmtCheck->execute([':placa' => $placa]);

    if ($stmtCheck->rowCount() > 0) {
        echo "<p class='alert'>⚠️ Este vehículo ya está registrado</p>";
    } else {
        $empresa    = $_POST['empresa']    ?? 'PARTICULAR';
        $subNumero  = $_POST['subNumero']  ?? null;
        $subNombre  = $_POST['subNombre']  ?? null;

        if ($empresa === 'SHON') {
            $sql = "INSERT INTO vehiculo (placa, placa2, empresa, numero, id_precio) 
                    VALUES (:placa, :placa2, 'SHON', :numero, :tipoVehiculo)";
            $params = [
                ':placa'        => $placa,
                ':placa2'       => $placaOpcional,
                ':numero'       => $subNumero,
                ':tipoVehiculo' => $tipoVehiculo
            ];
        } elseif ($empresa === 'OTROS') {
            $sql = "INSERT INTO vehiculo (placa, placa2, empresa, id_precio) 
                    VALUES (:placa, :placa2, :empresa, :tipoVehiculo)";
            $params = [
                ':placa'        => $placa,
                ':placa2'       => $placaOpcional,
                ':empresa'      => $subNombre,
                ':tipoVehiculo' => $tipoVehiculo
            ];
        } else {
            $sql = "INSERT INTO vehiculo (placa, placa2, id_precio) 
                    VALUES (:placa, :placa2, :tipoVehiculo)";
            $params = [
                ':placa'        => $placa,
                ':placa2'       => $placaOpcional,
                ':tipoVehiculo' => $tipoVehiculo
            ];
        }

        $stmt = $pdo->prepare($sql);
        $success = $stmt->execute($params);

        if ($success) {
            echo "<p class='succefull'>✅ Vehículo registrado con éxito</p>";
        } else {
            echo "<p class='alert'>❌ Error al registrar el vehículo</p>";
        }
    }
} else {
    echo "<p class='alert'>⚠️ Llena todos los campos requeridos</p>";
}
