<?php
include("conexion.php");
date_default_timezone_set('America/Lima'); // para que tome el día de Lima y no se adelante

if (isset($_POST['salida']) && isset($_POST['id_reserva'])) {
    $id_reserva   = $_POST['id_reserva'];
    $precioSalida = $_POST['precioSalida'];
    $diasSalida   = $_POST['diasSalida'];

    // === Obtener información de la reserva ===
    $sql_info = "
        SELECT r.fechaInicio, r.id_vehiculo, r.horaInicio, p.diario, p.horas, r.dias
        FROM reserva r 
        JOIN vehiculo v ON r.id_vehiculo = v.id_vehiculo 
        JOIN precio p ON v.id_precio = p.id_precio
        WHERE r.id_reserva = ?
    ";

    $stmt_info = $pdo->prepare($sql_info);
    $stmt_info->execute([$id_reserva]);
    $row = $stmt_info->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        die("Error: reserva no encontrada");
    }

    $fechaInicio   = $row['fechaInicio'];
    $precioPorDia  = $row['diario'];
    $horaInicio    = $row['horaInicio'];
    $diasRegistrados = $row['dias'];

    // === Calcular diferencia de tiempo ===
    $fechaHoraActual  = date('Y-m-d H:i:s');
    $fechaHoraInicio  = $fechaInicio . ' ' . $horaInicio;
    $diferenciaSegundos = strtotime($fechaHoraActual) - strtotime($fechaHoraInicio);

    $restoSegundos = $diferenciaSegundos % 86400;
    $horasPasadas  = floor($restoSegundos / 3600);
    $minutosPasados = floor(($restoSegundos % 3600) / 60);
    $tiempoExtra = sprintf("%02d:%02d", $horasPasadas, $minutosPasados);

    if ($precioSalida == "Proceso.." && $diasSalida == "Proceso..") {
        if ($diferenciaSegundos < 86400) {
            // --- Menos de 24h: cobrar por horas ---
            $precioHora = $row['horas'];
            $horaActual = date('H:i:s');

            $segundosInicio = strtotime($horaInicio);
            $segundosActual = strtotime($horaActual);
            if ($segundosActual < $segundosInicio) {
                $segundosActual += 86400; // cruce de medianoche
            }

            $diferenciaHoras = $segundosActual - $segundosInicio;
            $horasTranscurridas = gmdate("H:i", $diferenciaHoras);

            if ($diferenciaHoras > 12) {
                // --- Más de 12h pero menos de 24h → Cobrar un día ---
                $precioCobro = $precioPorDia;
            } else {
                // --- Hasta 12h → Cobrar tarifa de horas ---
                $precioCobro = $row['horas'];
            }

            $sql_update = "
                UPDATE reserva 
                SET salida = 1, dias = 0, precio = ?, horaTranscurrida = ?, 
                    fechaSalida = CURRENT_DATE, horaSalida = CURRENT_TIMESTAMP 
                WHERE id_reserva = ?
            ";
            $stmt_update = $pdo->prepare($sql_update);
            $stmt_update->execute([$precioCobro, $horasTranscurridas, $id_reserva]);
        } else {
            // --- Más de 24h: cobrar por días ---
            $dias = max(1, floor($diferenciaSegundos / 86400));
            $precioTotal = $dias * $precioPorDia;
            $diasVista = max(1, floor($diferenciaSegundos / 86400));

            $partesHora = explode(':', $tiempoExtra);
            $horasExtra = intval($partesHora[0]);

            $precioExtra = 0;
            // Si pasó más de 12h -> otro día completo
            if ($horasExtra >= 12) {
                $dias++;
                $precioExtra = $precioPorDia;
                $precioTotal = $dias * $precioPorDia;
            } elseif ($horasExtra > 0) {
                // Si quieres cobrar fracción por horas menores a 12h
                $precioExtra = $row['horas'];
                $precioTotal += $precioExtra;
            }

            $sql_update = "
                UPDATE reserva 
                SET salida = 1, dias = ?, precio = ?, horaExtra = ?, precioExtra = ?, 
                    fechaSalida = CURRENT_DATE, horaSalida = CURRENT_TIMESTAMP 
                WHERE id_reserva = ?
            ";
            $stmt_update = $pdo->prepare($sql_update);
            $stmt_update->execute([$diasVista, $precioTotal, $tiempoExtra, $precioExtra, $id_reserva]);
        }
    } else {
        // --- Si ya había días registrados ---
        $numero_dias = intval($diasRegistrados);
        $dias = max(1, floor($diferenciaSegundos / 86400));

        if ($numero_dias < $dias) {
            $precioTotal = $dias * $precioPorDia;

            $sql_update = "
                UPDATE reserva 
                SET salida = 1, dias = ?, precio = ?, horaExtra = ?, 
                    fechaSalida = CURRENT_DATE, horaSalida = CURRENT_TIMESTAMP 
                WHERE id_reserva = ?
            ";
            $stmt_update = $pdo->prepare($sql_update);
            $stmt_update->execute([$dias, $precioTotal, $tiempoExtra, $id_reserva]);
        } else {
            $sql_update = "
                UPDATE reserva 
                SET salida = 1, horaExtra = ? 
                WHERE id_reserva = ?
            ";
            $stmt_update = $pdo->prepare($sql_update);
            $stmt_update->execute([$tiempoExtra, $id_reserva]);
        }
    }

    header("Location: ../vista/list-Cochera.php");
    exit();
} else {
    echo "Error: No se ha recibido el id_reserva.";
}
