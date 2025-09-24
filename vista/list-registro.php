<?php
include("./header.php");
include("../controlador/conexion.php");
?>

<section id="listaBase">
    <div class="tabBase">
        <span id="tabConductor" onclick="showContentBase('listaConductor')">Lista de Conductores</span>
        <span>/</span>
        <span id="tabVehiculo" onclick="showContentBase('listaVehiculo')">Lista de Vehículos</span>
    </div>

    <!-- LISTA DE CONDUCTORES -->
    <div id="listaConductor" class="listas">
        <?php
        $sql = "SELECT * FROM conductor WHERE id_conductor != 1 LIMIT 50";
        $stmt = $pdo->query($sql);
        $conductores = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($stmt->rowCount() > 0) {
            echo '<div class="table-scroll">';
            echo '<table>';
            echo '<thead>
                <tr>
                    <th>DNI</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Teléfono</th>
                    <th class="thAccion" colspan="2">Acción</th>
                </tr>
            </thead>';
            echo '<tbody>';

            foreach ($conductores as $row) {
                echo '<tr>
                    <td>' . htmlspecialchars($row['dni']) . '</td>
                    <td>' . htmlspecialchars($row['nombre']) . '</td>
                    <td>' . htmlspecialchars($row['apellido']) . '</td>
                    <td>' . htmlspecialchars($row['telefono']) . '</td>
                    <td>
                        <button type="button" class="btn-modificar" onclick="abrirModal(' . $row['id_conductor'] . ')"><i class="fa-solid fa-images"></i></button>
                    </td>
                    <td>
                        <form action="profile-conductor.php" method="POST">
                            <input type="hidden" name="id_conductor" value="' . $row['id_conductor'] . '">
                            <button type="submit" class="btn-modificar"><i class="fa-solid fa-pencil"></i></button>
                        </form>
                    </td>
                </tr>';
            }

            echo '</tbody></table></div>';
        } else {
            echo '<p>No hay conductores registrados.</p>';
        }
        ?>
    </div>

    <!-- LISTA DE VEHÍCULOS -->
    <div id="listaVehiculo" class="listas">
        <?php
        $sql = "SELECT v.id_vehiculo, v.placa, v.placa2, p.vehiculo, v.fechaCreacion, v.empresa, v.fechaActualizacion
                FROM vehiculo v 
                JOIN precio p ON v.id_precio = p.id_precio 
                LIMIT 50";
        $stmt = $pdo->query($sql);
        $vehiculos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($stmt->rowCount() > 0) {
            echo '<div class="table-scroll">';
            echo '<table>';
            echo '<thead>
                <tr>
                    <th>Placa</th>
                    <th>Placa Op</th>
                    <th>Tipo Vehiculo</th>
                    <th>Empresa</th>
                    <th>Acción</th>
                </tr>
              </thead>';
            echo '<tbody>';

            foreach ($vehiculos as $row) {
                echo '<tr>
                    <td>' . htmlspecialchars($row['placa']) . '</td>
                    <td>' . htmlspecialchars($row['placa2']) . '</td>
                    <td>' . htmlspecialchars(mb_strtoupper($row['vehiculo'])) . '</td>
                    <td>' . htmlspecialchars($row['empresa']) . '</td>
                    <td>
                        <form action="profile-vehiculo.php" method="POST">
                            <input type="hidden" name="id_vehiculo" value="' . $row['id_vehiculo'] . '">
                            <button type="submit" class="btn-modificar"><i class="fa-solid fa-pencil"></i></button>
                        </form>
                    </td>
                </tr>';
            }

            echo '</tbody></table></div>';
        } else {
            echo '<p>No hay vehículos registrados.</p>';
        }
        ?>
    </div>
</section>

<div id="modalSubida" class="modal">
    <div class="modal-contenido">
        <span class="cerrar" onclick="cerrarModal()">&times;</span>
        <h3>Subir Imagen</h3>
        <form id="formSubida" enctype="multipart/form-data">
            <input type="hidden" name="id_conductor" id="idConductorModal">
            <input type="file" name="imagenes[]" multiple accept="image/*">
            <br><br>
            <button type="submit" class="btn-modificar">Subir</button>
        </form>
        <div id="mensajeSubida" style="margin-top: 10px; font-weight: bold;"></div>
    </div>
</div>

</main>
<script>
    function abrirModal(idConductor) {
        document.getElementById("idConductorModal").value = idConductor;
        document.getElementById("modalSubida").style.display = "block";
    }

    function cerrarModal() {
        document.getElementById("modalSubida").style.display = "none";
        location.reload();
    }

    document.getElementById('formSubida').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch('../controlador/procesar-img-conductor.php', {
                method: 'POST',
                body: formData
            })
            .then(resp => resp.text())
            .then(data => {
                document.getElementById('mensajeSubida').innerHTML = data;
                document.getElementById('formSubida').reset();
            })
            .catch(error => {
                document.getElementById('mensajeSubida').innerHTML = '<span style="color:red">Error al subir imágenes.</span>';
            });
    });

    function showContentBase(sectionIdBase) {
        document.getElementById('listaConductor').style.display = 'none';
        document.getElementById('listaVehiculo').style.display = 'none';

        document.getElementById(sectionIdBase).style.display = 'block';

        document.getElementById('tabConductor').classList.remove('active-tab');
        document.getElementById('tabVehiculo').classList.remove('active-tab');

        if (sectionIdBase === 'listaConductor') {
            document.getElementById('tabConductor').classList.add('active-tab');
        } else {
            document.getElementById('tabVehiculo').classList.add('active-tab');
        }
    }

    window.onload = function() {
        showContentBase('listaConductor');
    };
</script>
</body>
<?php
// cerrar conexión PDO
$pdo = null;
?>
</html>
