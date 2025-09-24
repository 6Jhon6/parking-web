<?php
include("conexion.php");

if (
    !empty($_POST['placa']) &&
    /* !empty($_POST['dni']) && */
    !empty($_POST['fechaInicio']) &&
    !empty($_POST['horaInicio'])
) {
    /* $idConductor  = trim($_POST['id_conductor']); */
    $idVehiculo   = trim($_POST['id_vehiculo']);
    $fechaInicio  = trim($_POST['fechaInicio']);
    $horaInicio   = trim($_POST['horaInicio']);

    if (
        isset($_POST['fechaSalida'], $_POST['resultadoDias'], $_POST['resultadoPrecio']) &&
        !empty($_POST['fechaSalida']) &&
        $_POST['resultadoDias'] > 0 &&
        $_POST['resultadoPrecio'] > 0
    ) {
        $fechaSalida     = trim($_POST['fechaSalida']);
        $horaSalida      = !empty($_POST['horaSalida']) ? trim($_POST['horaSalida']) : '0000-00-00 00:00:00';
        $resultadoDias   = trim($_POST['resultadoDias']);
        $resultadoPrecio = trim($_POST['resultadoPrecio']);

        $sql = "INSERT INTO reserva 
                (fechaInicio, fechaSalida, horaInicio, horaSalida, dias, precio, id_vehiculo, id_conductor) 
                VALUES (:fechaInicio, :fechaSalida, :horaInicio, :horaSalida, :dias, :precio, :idVehiculo, :idConductor)";

        $stmt = $pdo->prepare($sql);
        $success = $stmt->execute([
            ':fechaInicio'  => $fechaInicio,
            ':fechaSalida'  => $fechaSalida,
            ':horaInicio'   => $horaInicio,
            ':horaSalida'   => $horaSalida,
            ':dias'         => $resultadoDias,
            ':precio'       => $resultadoPrecio,
            ':idVehiculo'   => $idVehiculo,
            ':idConductor'  => 1
        ]);

    } else {
        $sql = "INSERT INTO reserva 
                (fechaInicio, fechaSalida, horaInicio, horaSalida, id_vehiculo, id_conductor) 
                VALUES (:fechaInicio, '0000-00-00', :horaInicio, '0000-00-00 00:00:00', :idVehiculo, :idConductor)";

        $stmt = $pdo->prepare($sql);
        $success = $stmt->execute([
            ':fechaInicio'  => $fechaInicio,
            ':horaInicio'   => $horaInicio,
            ':idVehiculo'   => $idVehiculo,
            ':idConductor'  => 1
        ]);
    }

    if ($success) {
        echo "✅ Registro exitoso";
    } else {
        echo "❌ Error al registrar la reserva.";
    }
} else {
    echo "⚠️ Llena todos los campos requeridos";
}
