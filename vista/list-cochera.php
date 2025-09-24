<?php
include("./header.php");
require_once("../controlador/conexion.php");
?>

<section id="listaCochera">
    <div class="tabBase">
        <span id="tabEntrada" onclick="showContent('listaEntrada')">Ingreso de Vehiculos</span>
        <span>/</span>
        <span id="tabSalida" onclick="showContent('listaSalida')">Salida de Vehiculos</span>
    </div>
    <form method="GET" class="search-form">
        <input type="hidden" name="tipoLista" id="tipoLista"
            value="<?php echo isset($_GET['tipoLista']) ? htmlspecialchars($_GET['tipoLista']) : 'entrada'; ?>">
        <select name="filtroTipo" id="filtroTipo">
            <option value="dni" <?php if (isset($_GET['filtroTipo']) && $_GET['filtroTipo'] == 'dni') echo 'selected'; ?>>DNI</option>
            <option value="placa" <?php if (isset($_GET['filtroTipo']) && $_GET['filtroTipo'] == 'placa') echo 'selected'; ?>>Placa</option>
            <option value="fecha" <?php if (isset($_GET['filtroTipo']) && $_GET['filtroTipo'] == 'fecha') echo 'selected'; ?>>Fecha</option>
        </select>
        <input style="max-width: 150px;" type="text" name="filtroValor" id="filtroValor" placeholder="Ingrese DNI"
            value="<?php echo isset($_GET['filtroValor']) ? htmlspecialchars($_GET['filtroValor']) : ''; ?>"
            <?php if (isset($_GET['filtroTipo']) && $_GET['filtroTipo'] == 'fecha') echo 'style="display:none;"'; ?>>
        <input type="date" name="filtroFecha" id="filtroFecha" style="height: 30px; <?php if (!isset($_GET['filtroTipo']) || $_GET['filtroTipo'] != 'fecha') echo 'display:none;'; ?>"
            value="<?php echo isset($_GET['filtroFecha']) ? htmlspecialchars($_GET['filtroFecha']) : ''; ?>">
        <button type="submit">Buscar</button>
        <a href="list-cochera.php">Limpiar</a>
    </form>

    <div id="listaEntrada" class="listas">
        <?php
        $where = "WHERE R.salida = 0";
        $params = [];

        if (isset($_GET['filtroTipo'])) {
            $tipo = $_GET['filtroTipo'];
            if ($tipo == 'dni' && !empty($_GET['filtroValor'])) {
                $where .= " AND C.dni LIKE :dni";
                $params[':dni'] = "%" . $_GET['filtroValor'] . "%";
            } elseif ($tipo == 'placa' && !empty($_GET['filtroValor'])) {
                $where .= " AND V.placa LIKE :placa";
                $params[':placa'] = "%" . $_GET['filtroValor'] . "%";
            } elseif ($tipo == 'fecha' && !empty($_GET['filtroFecha'])) {
                $where .= " AND DATE(R.fechaInicio) = :fecha";
                $params[':fecha'] = $_GET['filtroFecha'];
            }
        }

        $sql = "SELECT R.id_reserva,
                       DATE_FORMAT(R.fechaInicio, '%d/%m/%Y') AS fechaFormateadaIni,
                       DATE_FORMAT(R.fechaSalida, '%d/%m/%Y') AS fechaFormateadaSal,
                       R.horaInicio, R.dias, R.precio, 
                       C.dni, P.vehiculo, V.empresa, 
                       C.nombre, V.placa, C.id_conductor
                FROM reserva R
                JOIN conductor C ON R.id_conductor = C.id_conductor
                JOIN vehiculo V ON R.id_vehiculo = V.id_vehiculo
                JOIN precio P ON V.id_precio = P.id_precio
                $where
                ORDER BY R.fechaCreacion DESC LIMIT 50";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($rows) {
            echo '<div class="table-scroll">';
            echo '<table>';
            echo '<thead>
            <tr>
                <th>Add</th>
                <th>Ticket</th>
                <th>Fecha Inicio</th>
                <th>Ingreso</th>
                <th>DNI</th>
                <th>Nombre</th>
                <th>Placa</th>
                <th>Vehiculo</th>
                <th>Empresa</th>
                <th class="thAccion" colspan="3">Acción</th>
            </tr>
          </thead><tbody>';

            foreach ($rows as $row) {
                echo '<tr>';

                // Columna acción de conductor
                echo '<td>';
                if ($row['id_conductor'] == 1) {
                    echo '<button type="button" class="btn-modificar" 
                             onclick="abrirModalConductor(\'' . htmlspecialchars($row['id_reserva'], ENT_QUOTES, 'UTF-8') . '\')">
                             <i class="fa-solid fa-user-plus"></i>
                          </button>';
                } else {
                    echo '<div style="text-align: center; color: green; border: 1px solid green; border-radius: 5px; padding: 3px 0px; width: 40px;">
                             <i class="fa-solid fa-user-check"></i>
                          </div>';
                }
                echo '</td>';

                // Demás columnas
                echo '<td>' . htmlspecialchars($row['id_reserva']) . '</td>';
                echo '<td>' . htmlspecialchars($row['fechaFormateadaIni']) . '</td>';
                echo '<td>' . htmlspecialchars(date('h:i A', strtotime($row['horaInicio']))) . '</td>';
                echo '<td>' . htmlspecialchars($row['dni']) . '</td>';
                echo '<td>' . htmlspecialchars($row['nombre']) . '</td>';
                echo '<td>' . htmlspecialchars($row['placa']) . '</td>';
                echo '<td>' . htmlspecialchars(mb_strtoupper($row['vehiculo'])) . '</td>';
                echo '<td>' . htmlspecialchars(mb_strtoupper($row['empresa'])) . '</td>';

                // Botón para subir imágenes
                echo '<td><button type="button" class="btn-modificar" 
                          onclick="abrirModal(' . $row['id_reserva'] . ', \'entrada\')">
                          <i class="fa-solid fa-image"></i>
                      </button></td>';

                // Botón para editar reserva
                echo '<td>
                        <form action="profile-ingreso-reserva.php" method="POST">
                            <input type="hidden" name="id_reserva" value="' . $row['id_reserva'] . '">
                            <button type="submit" class="btn-modificar"><i class="fa-solid fa-pencil"></i></button>
                        </form>
                      </td>';

                // Botón para salida de vehículo
                echo '<td>
                        <form action="../controlador/salida-vehiculo.php" method="POST">
                            <input type="hidden" name="id_reserva" value="' . $row['id_reserva'] . '">
                            <input type="hidden" name="precioSalida" value="' . $row['precio'] . '">
                            <input type="hidden" name="diasSalida" value="' . $row['dias'] . '">';
                if ($row['id_conductor'] != 1) {
                    echo '<button type="submit" name="salida" class="alert">
                                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                                  </button>';
                } else {
                    echo '<button type="button" class="alert" disabled style="opacity:0.6;cursor:not-allowed;" title="Actualiza el conductor primero">
                                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                                  </button>';
                }
                echo '</form></td>';

                echo '</tr>';
            }

            echo '</tbody></table></div>';
        } else {
            echo '<p>No hay ingreso de vehiculos registrados.</p>';
        }
        ?>
    </div>

    <div id="listaSalida" class="listas">
        <?php
        $where2 = "WHERE R.salida = 1";
        $params2 = [];

        if (isset($_GET['filtroTipo'])) {
            $tipo = $_GET['filtroTipo'];
            if ($tipo == 'dni' && !empty($_GET['filtroValor'])) {
                $where2 .= " AND C.dni LIKE :dni";
                $params2[':dni'] = "%" . $_GET['filtroValor'] . "%";
            } elseif ($tipo == 'placa' && !empty($_GET['filtroValor'])) {
                $where2 .= " AND V.placa LIKE :placa";
                $params2[':placa'] = "%" . $_GET['filtroValor'] . "%";
            } elseif ($tipo == 'fecha' && !empty($_GET['filtroFecha'])) {
                $where2 .= " AND DATE(R.fechaSalida) = :fecha";
                $params2[':fecha'] = $_GET['filtroFecha'];
            }
        }

        $sql2 = "SELECT R.id_reserva,
                        DATE_FORMAT(R.fechaInicio, '%d/%m/%Y') AS fechaFormateadaIni,
                        DATE_FORMAT(R.fechaSalida, '%d/%m/%Y') AS fechaFormateadaSal,
                        TIME(R.horaSalida) AS horaSalida,
                        R.dias, R.precio, 
                        C.dni, C.nombre, V.placa
                 FROM reserva R
                 JOIN conductor C ON R.id_conductor = C.id_conductor
                 JOIN vehiculo V ON R.id_vehiculo = V.id_vehiculo
                 JOIN precio P ON V.id_precio = P.id_precio
                 $where2
                 ORDER BY R.fechaCreacion DESC LIMIT 50";

        $stmt2 = $pdo->prepare($sql2);
        $stmt2->execute($params2);
        $rows2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);

        if ($rows2) {
            echo '<div class="table-scroll">';
            echo '<table>';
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
                <th class="thAccion" colspan="2">Acción</th>
            </tr>
          </thead><tbody>';

            foreach ($rows2 as $row) {
                echo '<tr>
                    <td>' . htmlspecialchars($row['fechaFormateadaIni']) . '</td>
                    <td>' . htmlspecialchars($row['fechaFormateadaSal']) . '</td>
                    <td>' . htmlspecialchars(date('h:i A', strtotime($row['horaSalida']))) . '</td>
                    <td>' . htmlspecialchars($row['dias']) . '</td>
                    <td>' . htmlspecialchars($row['precio']) . '</td>
                    <td>' . htmlspecialchars($row['dni']) . '</td>
                    <td>' . htmlspecialchars($row['nombre']) . '</td>
                    <td>' . htmlspecialchars($row['placa']) . '</td>
                    <td><button type="button" class="btn-modificar" onclick="abrirModal(' . $row['id_reserva'] . ', \'salida\')"><i class="fa-solid fa-images"></i></button></td>
                    <td>
                        <form action="profile-salida-reserva.php" method="POST">
                            <input type="hidden" name="id_reserva" value="' . $row['id_reserva'] . '">
                            <button type="submit" class="btn-modificar"><i class="fa-solid fa-pencil"></i></button>
                        </form>
                    </td>
                </tr>';
            }

            echo '</tbody></table></div>';
        } else {
            echo '<p>No hay salida de vehiculos registrados.</p>';
        }
        ?>
    </div>
</section>

<!-- Modal -->
<div id="modalSubida" class="modal">
    <div class="modal-contenido">
        <span class="cerrar" onclick="cerrarModal()">&times;</span>
        <h3>Subir Imagen</h3>
        <form id="formSubida" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_reserva" id="idReservaModal">
            <input type="file" name="imagenes[]" multiple accept="image/*">
            <br><br>
            <button type="submit" class="btn-modificar">Subir</button>
        </form>
        <div id="mensajeSubida" style="margin-top: 10px; font-weight: bold;"></div>
    </div>
</div>

<!-- Modal Conductor -->
<div id="modalConductor" class="modal-conductor">
    <div class="modal-contenido-conductor">
        <span class="cerrar" onclick="cerrarModalConductor()">&times;</span>
        <h3>Datos del Conductor</h3>
        <form id="formConductor" class="container" method="POST">
            <fieldset>
                <legend>Conductor</legend>
                <div class="search-row">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" id="buscarDniConductor" name="buscarDniConductor" placeholder="Buscar por DNI...">
                    <button type="button" id="btnBuscarConductor" class="buscar-btn">Buscar</button>
                </div>
                <div class="field-column">
                    <div class="input-icon">
                        <i class="fa-solid fa-id-card"></i>
                        <input type="text" id="dniConductor" name="dni" placeholder="DNI">
                    </div>
                    <input type="hidden" name="id_conductor" id="idConductor">
                    <div class="input-icon">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" id="nombreConductor" name="nombre" placeholder="Nombre">
                    </div>
                    <div class="input-icon">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" id="apellidoConductor" name="apellido" placeholder="Apellido">
                    </div>
                    <div class="input-icon">
                        <i class="fa-solid fa-phone"></i>
                        <input type="text" id="telefonoConductor" name="telefono" placeholder="Celular">
                    </div>
                </div>
            </fieldset>
            <button type="submit" class="btn-modificar" style="width: 100%;">Guardar</button>
        </form>
        <p id="mensaje"></p>
    </div>
</div>

<script>
    function abrirModal(idReserva, tipo) {
        document.getElementById("idReservaModal").value = idReserva;
        document.getElementById("modalSubida").style.display = "block";
        if (tipo === 'salida') {
            document.getElementById('formSubida').setAttribute('action', '../controlador/procesar-subida-salida.php');
        } else {
            document.getElementById('formSubida').setAttribute('action', '../controlador/procesar-subida.php');
        }
    }

    function cerrarModal() {
        document.getElementById("modalSubida").style.display = "none";
    }

    document.getElementById('formSubida').addEventListener('submit', function(e) {
        e.preventDefault();

        const mensaje = document.getElementById('mensajeSubida');
        const btn = this.querySelector('button[type="submit"]');

        // Mensaje mientras carga
        mensaje.innerHTML = '<span style="color:blue">Cargando imágenes, por favor espere...</span>';

        if (btn) {
            btn.disabled = true;
            btn.style.opacity = "0.6"; // Visualmente deshabilitado
            btn.style.pointerEvents = "none"; // No clickeable
        }

        const formData = new FormData(this);
        const actionUrl = this.getAttribute('action');

        fetch(actionUrl, {
                method: 'POST',
                body: formData
            })
            .then(resp => resp.text())
            .then(data => {
                mensaje.innerHTML = data;

                if (btn) {
                    btn.disabled = false;
                    btn.style.opacity = "1";
                    btn.style.pointerEvents = "auto";
                }

                this.reset();
            })
            .catch(error => {
                mensaje.innerHTML = '<span style="color:red">Error al subir imágenes.</span>';

                if (btn) {
                    btn.disabled = false;
                    btn.style.opacity = "1";
                    btn.style.pointerEvents = "auto";
                }
            });
    });

    let idReservaActual = null;

    function abrirModalConductor(id_reserva, dni, nombre, apellido, telefono) {
        document.getElementById("modalConductor").style.display = "block";
        document.getElementById("dniConductor").value = dni || "";
        document.getElementById("nombreConductor").value = nombre || "";
        document.getElementById("apellidoConductor").value = apellido || "";
        document.getElementById("telefonoConductor").value = telefono || "";
        idReservaActual = id_reserva || null;
    }

    function cerrarModalConductor() {
        document.getElementById("modalConductor").style.display = "none";
    }

    function showContent(sectionId) {
        document.getElementById('listaEntrada').style.display = 'none';
        document.getElementById('listaSalida').style.display = 'none';
        document.getElementById(sectionId).style.display = 'block';
        document.getElementById('tabEntrada').classList.remove('active-tab');
        document.getElementById('tabSalida').classList.remove('active-tab');
        if (sectionId === 'listaEntrada') {
            document.getElementById('tabEntrada').classList.add('active-tab');
        } else {
            document.getElementById('tabSalida').classList.add('active-tab');
        }
        document.getElementById('tipoLista').value = (sectionId === 'listaEntrada') ? 'entrada' : 'salida';
    }

    window.onload = function() {
        const tipoLista = document.getElementById("tipoLista").value;
        showContent(tipoLista === 'entrada' ? 'listaEntrada' : 'listaSalida');
    };

    document.getElementById('filtroTipo').addEventListener('change', function() {
        if (this.value === 'fecha') {
            document.getElementById('filtroValor').style.display = 'none';
            document.getElementById('filtroFecha').style.display = '';
        } else {
            document.getElementById('filtroValor').style.display = '';
            document.getElementById('filtroFecha').style.display = 'none';
            document.getElementById('filtroValor').placeholder = this.value === 'dni' ? 'Ingrese DNI' : 'Ingrese Placa';
        }
    });

    const form = document.getElementById("formConductor");

    form.addEventListener("submit", async function(e) {
        e.preventDefault();

        // 1. Datos del conductor
        const dni = document.getElementById("dniConductor").value.trim();
        const nombre = document.getElementById("nombreConductor").value.trim();
        const apellido = document.getElementById("apellidoConductor").value.trim();
        const telefono = document.getElementById("telefonoConductor").value.trim();

        try {
            // Registrar conductor
            const resConductor = await fetch("../controlador/registrar-conductor.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: `dni=${encodeURIComponent(dni)}&nombre=${encodeURIComponent(nombre)}&apellido=${encodeURIComponent(apellido)}&telefono=${encodeURIComponent(telefono)}`
            });

            const dataConductor = await resConductor.text();
            console.log("Respuesta conductor:", dataConductor);


            // Verifica si ambos fueron exitosos
            if (dataConductor.includes("Registro exitoso")) {
                document.getElementById("buscarDniConductor").value = document.getElementById("dniConductor").value;
                await buscarConductor();
            }

            if (dataConductor.includes("Ya Registrado")) {
                document.getElementById("buscarDniConductor").value = document.getElementById("dniConductor").value;
                await buscarConductor();
            }

            const id_conductor = document.getElementById("idConductor").value;

            // Actualizar el id_conductor en la reserva
            if (idReservaActual && id_conductor != 1) {
                await fetch("../controlador/add-conductor-cochera.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded"
                    },
                    body: `id_reserva=${encodeURIComponent(idReservaActual)}&id_conductor=${encodeURIComponent(id_conductor)}`
                });
            }

            // Opcional: mostrar mensaje y cerrar modal
            document.getElementById("mensaje").textContent = "Conductor actualizado correctamente.";
            setTimeout(() => {
                cerrarModalConductor();
                document.getElementById("mensaje").textContent = "";
                document.getElementById("mensaje").remove("alert", "succefull");
                location.reload(); // Recarga la página para ver el cambio
            }, 1500);

        } catch (err) {
            alert(err);
            console.error("Error al registrar:", err);
            alert("Error en la conexión");
        }
    });

    async function buscarConductor() {
        const dni = document.getElementById('buscarDniConductor').value;
        try {
            const response = await fetch(`../controlador/buscar-conductor.php?dni=${encodeURIComponent(dni)}`);
            const data = await response.json();
            if (data && data.nombre) {
                document.getElementById('idConductor').value = data.id_conductor;
                document.getElementById('nombreConductor').value = data.nombre;
                document.getElementById('apellidoConductor').value = data.apellido;
                document.getElementById('dniConductor').value = data.dni;
                document.getElementById('telefonoConductor').value = data.telefono;
            } else {
                document.getElementById('idConductor').value = "";
                document.getElementById('nombreConductor').value = "";
                document.getElementById('apellidoConductor').value = "";
                document.getElementById('dniConductor').value = dni;
                document.getElementById('telefonoConductor').value = "";
            }
            return data;
        } catch (error) {
            console.error('Error:', error);
        }
    }

    function debounce(fn, delay = 300) {
        let timer;
        return function(...args) {
            clearTimeout(timer);
            timer = setTimeout(() => fn.apply(this, args), delay);
        };
    }

    document.getElementById('buscarDniConductor').addEventListener('input', debounce(function() {
        const valor = this.value.trim();
        if (valor.length >= 2) {
            buscarConductor();
        }
    }));
    document.getElementById('btnBuscarConductor').addEventListener('click', buscarConductor);
</script>
</body>

</html>