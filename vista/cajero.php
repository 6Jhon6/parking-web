<?php
include("./header.php");
require_once("../controlador/conexion.php");

// Filtro por empresa si se envía
$filtroEmpresa = isset($_GET['empresa']) ? trim($_GET['empresa']) : '';
$whereEmpresa = '';
$params = [];

if ($filtroEmpresa !== '') {
    $whereEmpresa = "AND (V.empresa LIKE :empresa)";
    $params[':empresa'] = "%$filtroEmpresa%";
}
?>

<form method="GET" class="search-form" style="margin-top: 10px;">
    <input type="text" name="empresa" id="empresa" placeholder="Buscar por empresa" 
           value="<?php echo htmlspecialchars($filtroEmpresa); ?>" style="height: 30px;">
    <button type="submit" style="height: 32px;">Buscar</button>
    <a href="cajero.php" style="height: 32px; line-height: 32px; padding: 0 10px; background: #eee; border-radius: 4px; text-decoration: none;">Limpiar</a>
</form>

<div id="listaSalida" class="listas">
<?php
if ($filtroEmpresa !== '') {
    // 📌 Modo AGRUPADO por empresa (solo suma total con pagado=0)
    $sql = "SELECT V.empresa,
                   SUM(R.precio) AS totalPendiente,
                   COUNT(R.id_reserva) AS cantidadPendiente
            FROM reserva R
            JOIN vehiculo V ON R.id_vehiculo = V.id_vehiculo
            WHERE R.salida = 1 
              AND R.pagado = 0 
              $whereEmpresa
            GROUP BY V.empresa
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($rows) {
        echo '<div class="table-scroll">';
        echo '<table><thead>
                <tr>
                    <th>Empresa</th>
                    <th>Total Vehículos</th>
                    <th>Total Pendiente</th>
                    <th>Acción</th>
                </tr>
              </thead><tbody>';

        foreach ($rows as $row) {
            echo '<tr>
                    <td>' . htmlspecialchars($row['empresa']) . '</td>
                    <td>' . htmlspecialchars($row['cantidadPendiente']) . '</td>
                    <td>' . htmlspecialchars(number_format($row['totalPendiente'], 2)) . '</td>
                    <td>
                        <form action="../controlador/proceso-pagado.php" method="POST">
                            <input type="hidden" name="empresa" value="' . htmlspecialchars($row['empresa']) . '">
                            <button type="submit" class="btn-modificar">Pendiente</button>
                        </form>
                    </td>
                  </tr>';
        }

        echo '</tbody></table></div>';
    } else {
        echo '<p>No hay registros pendientes para esa empresa.</p>';
    }

} else {
    // 📌 Modo DETALLADO (todos los registros)
    $sql = "SELECT R.id_reserva, 
                   DATE_FORMAT(R.fechaInicio, '%d/%m/%Y') AS fechaFormateadaIni, 
                   DATE_FORMAT(R.fechaSalida, '%d/%m/%Y') AS fechaFormateadaSal, 
                   R.pagado, 
                   V.empresa,
                   TIME(R.horaSalida) AS horaSalida, 
                   R.dias, 
                   R.precio, 
                   C.dni, 
                   C.nombre, 
                   V.placa
            FROM reserva R 
            JOIN conductor C ON R.id_conductor = C.id_conductor 
            JOIN vehiculo V ON R.id_vehiculo = V.id_vehiculo 
            WHERE R.salida = 1
            ORDER BY R.fechaCreacion DESC 
            LIMIT 50";

    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 📌 Total pagado
    $sqlTotal = "SELECT SUM(R.precio) AS totalPagado 
                 FROM reserva R 
                 JOIN vehiculo V ON R.id_vehiculo = V.id_vehiculo
                 WHERE salida = 1 AND pagado = 1 $whereEmpresa";

    $stmtTotal = $pdo->prepare($sqlTotal);
    $stmtTotal->execute($params);
    $rowTotal = $stmtTotal->fetch(PDO::FETCH_ASSOC);
    $totalPagado = $rowTotal['totalPagado'] ?? 0;

    echo '<div style="margin-bottom:15px;font-size:1.2em; text-align:center;">
        <strong>Total pagado: S/ ' . number_format($totalPagado, 2) . '</strong>
      </div>';

    if ($rows) {
        echo '<div class="table-scroll"><table>';
        echo '<thead>
                <tr>
                    <th>Fecha Inicio</th>
                    <th>Fecha Salida</th>
                    <th>Hora Salida</th>
                    <th>Días</th>
                    <th>Precio</th>
                    <th>DNI</th>
                    <th>Nombre</th>
                    <th>Placa</th>
                    <th>Empresa</th>
                    <th>Acción</th>
                </tr>
              </thead><tbody>';

        foreach ($rows as $row) {
            $pagado = ($row['pagado'] == 0) ? "Pendiente" : "Completado";
            echo '<tr>
                    <td>' . htmlspecialchars($row['fechaFormateadaIni']) . '</td>
                    <td>' . htmlspecialchars($row['fechaFormateadaSal']) . '</td>
                    <td>' . htmlspecialchars(date('h:i A', strtotime($row['horaSalida']))) . '</td>
                    <td>' . htmlspecialchars($row['dias']) . '</td>
                    <td>' . htmlspecialchars($row['precio']) . '</td>
                    <td>' . htmlspecialchars($row['dni']) . '</td>
                    <td>' . htmlspecialchars($row['nombre']) . '</td>
                    <td>' . htmlspecialchars($row['placa']) . '</td>
                    <td>' . htmlspecialchars($row['empresa']) . '</td>
                    <td>
                        <form action="../controlador/proceso-pagado.php" method="POST">
                            <input type="hidden" name="id_reserva" value="' . $row['id_reserva'] . '">
                            <button type="submit" class="btn-modificar">' . $pagado . '</button>
                        </form>
                    </td>            
                  </tr>';
        }

        echo '</tbody></table></div>';
    } else {
        echo '<p>No hay salida de vehículos registrados.</p>';
    }
}
?>
</div>
