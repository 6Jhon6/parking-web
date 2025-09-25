<?php
include("./vista/header.php");
include("./controlador/conexion.php");
date_default_timezone_set('America/Lima');


try {
  $stmt = $pdo->query("SELECT DISTINCT empresa 
      FROM vehiculo 
      WHERE empresa IS NOT NULL 
        AND empresa != '' 
        AND empresa REGEXP '[A-Za-z]'  
      ORDER BY empresa ASC");

  $empresas = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
  die("Error en la consulta: " . $e->getMessage());
}
?>


<div class="container">
  <h2>COCHERA LOS ROSALES</h2>

  <form method="POST" id="form-principal">
    <div class="section-row">
      <!-- Conductor -->
      <fieldset id="fieldsetConductor" style="display:none;">
        <legend></legend>
        <div id="conductorFormContent" class="field-column">
          <div class="search-row">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="search" id="buscarDniConductor" name="buscarDniConductor" placeholder="Buscar por DNI...">
            <button type="button" id="btnBuscarConductor" class="buscar-btn">Buscar</button>
          </div>
          <div class="input-icon">
            <i class="fa-solid fa-id-card"></i>
            <input type="text" id="dniConductor" name="dni" placeholder="DNI">
          </div>
          <div class="field-row">
            <input type="hidden" name="id_conductor" id="idConductor">
            <div class="input-icon">
              <i class="fa-solid fa-user"></i>
              <input type="text" id="nombreConductor" placeholder="Nombre">
            </div>
            <div class="input-icon">
              <i class="fa-solid fa-user"></i>
              <input type="text" id="apellidoConductor" placeholder="Apellido">
            </div>
          </div>
          <div class="input-icon">
            <i class="fa-solid fa-phone"></i>
            <input type="text" id="telefonoConductor" placeholder="Celular">
          </div>
        </div>
      </fieldset>

      <button type="button" id="toggleFormBtn" style="position: absolute;">Ver Conductor</button>
      <!-- Vehículo -->
      <fieldset id="fieldsetVehiculo">
        <legend style="display:flex;align-items:center;justify-content:space-between;">
          
        </legend>
        <div id="vehiculoFormContent">
          <div style="align-items: center;">
            <select id="empresaCombo" style="margin-bottom: 10px;">
              <option value="PARTICULAR">Particular</option>
              <option value="SHON">Shon</option>
              <option value="OTROS">Otros</option>
            </select>
            <div class="input-icon">
              <i class="fa-solid fa-arrow-up-9-1"></i>
              <input type="text" id="inputShon" placeholder="Número" style="display:none;">
            </div>
            <div class="input-icon">
              <i class="fa-solid fa-truck"></i>
              <input list="listaEmpresas" id="inputOtros" placeholder="Nombre empresa" style="display:none;">
              <datalist id="listaEmpresas">
                <?php foreach ($empresas as $empresa): ?>
                  <option value="<?php echo htmlspecialchars($empresa); ?>"></option>
                <?php endforeach; ?>
              </datalist>
            </div>
          </div>
          <div class="field-column">
            <div class="search-row">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="search" id="buscarPlaca" name="buscarPlaca" placeholder="Buscar por placa...">
              <button type="button" id="btnBuscarVehiculo" class="buscar-btn">Buscar</button>
            </div>
            <input type="hidden" name="id_vehiculo" id="idVehiculo">
            <div class="field-row">
              <div class="input-icon">
                <i class="fa-solid fa-car"></i>
                <input type="text" id="placa1" name="placa" placeholder="Placa 1" required>
              </div>
              <div class="input-icon">
                <i class="fa-solid fa-car"></i>
                <input type="text" id="placa2" placeholder="Placa Opcional">
              </div>
            </div>
            <div class="input-icon">
              <i class="fa-solid fa-car-side"></i>
              <select id="tipoVehiculo" style="width: 100%; padding-left: 35px;">
                <option value="semi_trailer">Semi Trailer</option>
                <option value="camion_remolque">Camion y Remolque</option>
                <option value="tracto">Tracto</option>
                <option value="semi_remolque">Semi Remolque</option>
                <option value="camion_furgon">Camion Furgon</option>
                <option value="remolque">Remolque</option>
                <option value="camion_mediano">Camion Mediano</option>
                <option value="camion_chico">Camion Chico</option>
                <option value="camioneta">Camioneta</option>
                <option value="auto">Auto</option>
              </select>
            </div>
            <div class="field-row">

              <div class="input-icon">
                <i class="fa-solid fa-dollar-sign"></i>
                <input type="text" id="precioVehiculo" placeholder="Precio" required readonly>
              </div>
              <input type="hidden" id="precioDiario">
            </div>
          </div>
        </div>
      </fieldset>
    </div>

    <!-- Fechas -->
    <fieldset>
      <legend>Fechas</legend>
      <div class="fecha-row">
        <!-- Fecha de Ingreso -->
        <div class="fecha-bloque">
          <label>Fecha de Ingreso
            <button type="button" id="btnFechaActual" style="margin-left: 10px;">🔃</button>
          </label>
          <div class="input-icon">
            <i class="fa-solid fa-calendar-days"></i>
            <input type="date" id="fechaInicioId" name="fechaInicio">
          </div>
          <div class="input-icon">
            <i class="fa-solid fa-clock"></i>
            <input type="time" name="horaInicio" id="horaInicioId">
          </div>
        </div>

        <!-- Fecha de Salida con habilitador -->
        <div class="fecha-bloque">
          <label>
            Fecha de Salida
            <input type="checkbox" id="toggleSalida" style="margin-left: 10px;">
          </label>
          <div class="input-icon">
            <i class="fa-solid fa-calendar-days"></i>
            <input type="date" id="fechaSalidaId" name="fechaSalida" disabled>
          </div>
          <div style="margin-top: 5px;">
            <input type="hidden" id="resultadoFinal" readonly>
          </div>
        </div>
      </div>
    </fieldset>

    <input type="hidden" id="diasDetalles" name="resultadoDias" readonly>
    <input type="hidden" id="precioDetalle" name="resultadoPrecio" readonly>
    <div class="btn-foot">
      <button type="submit" class="submit-btn" name="registrar-cochera">Registrar</button>
      <button type="button" class="submit-btn" id="btnAgregarEspera"><i class="fa-solid fa-bookmark"></i></button>
    </div>
    <p id="mensaje"></p>
  </form>

</div>

<div class="table-scroll" style="width: 700px;">
  <h3 class="thAccion" style="padding: 10px;">Lista de Espera</h3>
  <table id="tablaEspera">
    <thead>
      <tr>
        <th>Placa</th>
        <th>Fecha</th>
        <th>Hora</th>
        <th colspan="2" class="thAccion">Acción</th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>
</div>

<script>
  const form = document.getElementById("form-principal");

  form.addEventListener("submit", async function(e) {
    e.preventDefault();
    fechaActual();

    // 1. Datos del conductor
    /* const dni = document.getElementById("dniConductor").value.trim();
    const nombre = document.getElementById("nombreConductor").value.trim();
    const apellido = document.getElementById("apellidoConductor").value.trim();
    const telefono = document.getElementById("telefonoConductor").value.trim(); */

    // 2. Datos del vehículo
    const placa1 = document.getElementById("placa1").value.trim();
    const placa2 = document.getElementById("placa2").value.trim();
    const tipoVehiculo = document.getElementById("tipoVehiculo").value.trim();

    try {
      // Registrar conductor
      /* const resConductor = await fetch("./controlador/registrar-conductor.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded"
        },
        body: `dni=${encodeURIComponent(dni)}&nombre=${encodeURIComponent(nombre)}&apellido=${encodeURIComponent(apellido)}&telefono=${encodeURIComponent(telefono)}`
      });

      const dataConductor = await resConductor.text();
      console.log("Respuesta conductor:", dataConductor); */

      // Registrar vehículo
      const empresaCombo = document.getElementById("empresaCombo").value;
      let subNombre = "";
      let subNumero = "";
      if (empresaCombo === "SHON") {
        subNombre = "SHON";
        subNumero = document.getElementById("inputShon").value.trim();
      } else if (empresaCombo === "OTROS") {
        subNombre = document.getElementById("inputOtros").value.trim();
      }

      const resVehiculo = await fetch("./controlador/registrar-vehiculo.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded"
        },
        body: `placa=${encodeURIComponent(placa1)}&placa_opcional=${encodeURIComponent(placa2)}&tipo_vehiculo=${encodeURIComponent(tipoVehiculo)}&empresa=${encodeURIComponent(empresaCombo)}&subNombre=${encodeURIComponent(subNombre)}&subNumero=${encodeURIComponent(subNumero)}`
      });

      const dataVehiculo = await resVehiculo.text();
      console.log("Respuesta vehículo:", dataVehiculo);


      // Verifica si ambos fueron exitosos
      /* if (dataConductor.includes("Registro exitoso")) {
        document.getElementById("buscarDniConductor").value = document.getElementById("dniConductor").value;
        await buscarConductor();
      } */
      /* if (dataConductor.includes("Ya Registrado")) {
         document.getElementById("buscarDniConductor").value = document.getElementById("dniConductor").value;
         await buscarConductor();
       } */

      if (dataVehiculo.includes("Registro exitoso")) {
        let placaSinGuion = document.getElementById("placa1").value.replace(/-/g, "").toUpperCase();
        let placaFormateada = placaSinGuion.slice(0, 3) + "-" + placaSinGuion.slice(3);
        document.getElementById("buscarPlaca").value = placaFormateada;
        await buscarVehiculo();
      }

      if (dataVehiculo.includes("Ya Registrado")) {
        let placaSinGuion = document.getElementById("placa1").value.replace(/-/g, "").toUpperCase();
        let placaFormateada = placaSinGuion.slice(0, 3) + "-" + placaSinGuion.slice(3);
        document.getElementById("buscarPlaca").value = placaFormateada;
        await buscarVehiculo();
      }

      /* const id_conductor = document.getElementById("idConductor").value; */
      const id_vehiculo = document.getElementById("idVehiculo").value;

      if ( /* id_conductor != 0 && */ id_vehiculo != 0) {
        const formData = new FormData(form);
        fetch("./controlador/registrar-cochera.php", {
            method: "POST",
            body: formData
          })
          .then(res => res.text())
          .then(data => {
            const mensajeElem = document.getElementById("mensaje");
            mensajeElem.textContent = data;
            mensajeElem.classList.remove("alert", "succefull");
            if (data.toLowerCase().includes("exitoso")) {
              mensajeElem.classList.add("succefull");
              form.reset(); // limpia el formulario
              id_conductor.value = 0;
              id_vehiculo.value = 0;
            } else {
              mensajeElem.classList.add("alert");
            }

            // Borrar mensaje después de 3 segundos
            setTimeout(() => {
              mensajeElem.textContent = "";
              mensajeElem.classList.remove("alert", "succefull");
            }, 3000);
          })
          .catch(err => console.error("Error:", err));
      }

    } catch (err) {
      alert(err);
      console.error("Error al registrar:", err);
      alert("Error en la conexión");
    }
  });

  function guardarListaEspera() {
    const filas = Array.from(document.querySelectorAll("#tablaEspera tbody tr"));
    const datos = filas.map(fila => ({
      placa: fila.children[0].textContent,
      fecha: fila.children[1].textContent,
      hora: fila.children[2].textContent
    }));
    localStorage.setItem("listaEspera", JSON.stringify(datos));
  }

  function cargarListaEspera() {
    const datos = JSON.parse(localStorage.getItem("listaEspera") || "[]");
    const tabla = document.getElementById("tablaEspera").querySelector("tbody");
    tabla.innerHTML = ""; // Limpiar antes de cargar

    datos.forEach(({
      placa,
      fecha,
      hora
    }) => {
      const fila = document.createElement("tr");
      fila.innerHTML = `
        <td>${placa}</td>
        <td>${fecha}</td>
        <td>${hora}</td>
        <td><button type="button" class="sig-btn"><i class="fa-solid fa-check"></i></button></td>
        <td><button type="button" class="alert"><i class="fa-solid fa-xmark"></i></button></td>
      `;
      tabla.appendChild(fila);
    });
  }

  document.getElementById("btnAgregarEspera").addEventListener("click", function() {
    fechaActual();
    const placa = document.getElementById("placa1").value;
    const fecha = document.getElementById("fechaInicioId").value;
    const hora = document.querySelector("input[name='horaInicio']").value;

    const tabla = document.getElementById("tablaEspera").querySelector("tbody");

    const fila = document.createElement("tr");
    fila.innerHTML = `
      <td>${placa}</td>
      <td>${fecha}</td>
      <td>${hora}</td>
      <td><button type="button" class="sig-btn"><i class="fa-solid fa-check"></i></button></td>
      <td><button type="button" class="alert"><i class="fa-solid fa-xmark"></i></button></td>
    `;

    tabla.appendChild(fila);
    guardarListaEspera(); // Guardar en localStorage
  });

  document.getElementById("tablaEspera").addEventListener("click", function(event) {
    const btnUsar = event.target.closest(".sig-btn");
    const btnEliminar = event.target.closest(".alert");

    if (btnUsar) {
      const fila = btnUsar.closest("tr");
      let placa = fila.children[0].textContent;
      const fecha = fila.children[1].textContent;
      const hora = fila.children[2].textContent;

      // Formatear placa si no tiene guion
      if (!placa.includes("-")) {
        placa = placa.slice(0, 3) + "-" + placa.slice(3);
      }

      document.getElementById("buscarPlaca").value = placa.toUpperCase();
      document.getElementById("fechaInicioId").value = fecha;
      document.getElementById("horaInicioId").value = hora;

      buscarVehiculo();
      fila.remove();
      guardarListaEspera();
    }

    if (btnEliminar) {
      const fila = btnEliminar.closest("tr");
      let listaEspera = JSON.parse(localStorage.getItem("listaEspera")) || [];
      const index = fila.rowIndex - 1; // Resta 1 si tu tabla tiene encabezado
      listaEspera.splice(index, 1);
      fila.remove();
      localStorage.setItem("listaEspera", JSON.stringify(listaEspera));
    }
  });

  /* async function buscarConductor() {
    const dni = document.getElementById('buscarDniConductor').value;
    try {
      const response = await fetch(`./controlador/buscar-conductor.php?dni=${encodeURIComponent(dni)}`);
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
  } */

  async function buscarVehiculo() {
    const placa = document.getElementById('buscarPlaca').value;
    try {
      const response = await fetch(`./controlador/buscar-vehiculo.php?placa=${encodeURIComponent(placa)}`);
      const data = await response.json();

      const empresaCombo = document.getElementById('empresaCombo');
      const inputShon = document.getElementById('inputShon');
      const inputOtros = document.getElementById('inputOtros');
      const iconNumber = document.querySelector('.fa-arrow-up-9-1');
      const iconTruck = document.querySelector('.fa-truck');


      if (data && data.success) {
        document.getElementById('precioDiario').value = data.precioD;
        document.getElementById('idVehiculo').value = data.id_vehiculo;
        document.getElementById('placa1').value = data.placa1;
        document.getElementById('placa2').value = data.placa2;
        document.getElementById('tipoVehiculo').value = data.tipo.replace(/\s+/g, "_");
        document.getElementById('precioVehiculo').value = "Diario:S/." + data.precioD + " - 12H:S/." + data.precioH;
        // --- Manejo del combo empresa ---
        if (data.empresa === "SHON") {
          empresaCombo.value = "SHON";
          inputShon.style.display = "block";
          inputOtros.style.display = "none";
          iconNumber.style.display = "";
          iconTruck.style.display = "none";
          inputShon.value = data.numero;
        } else if (data.empresa && data.empresa !== "PARTICULAR") {
          // Si es distinto de PARTICULAR y SHON => OTROS
          empresaCombo.value = "OTROS";
          inputShon.style.display = "none";
          inputOtros.style.display = "block";
          iconTruck.style.display = "";
          iconNumber.style.display = "none";
          inputOtros.value = data.empresa; // aquí llenamos el nombre de la empresa
        } else {
          empresaCombo.value = "PARTICULAR";
          inputShon.style.display = "none";
          inputOtros.style.display = "none";
          iconNumber.style.display = "none";
          iconTruck.style.display = "none";
          inputOtros.value = "";
          inputShon.value = "";
        }
      } else {
        document.getElementById('precioDiario').value = "";
        document.getElementById('idVehiculo').value = "";
        document.getElementById('placa1').value = placa;
        document.getElementById('placa2').value = "";
        document.getElementById('tipoVehiculo').value = "";
        document.getElementById('precioVehiculo').value = "";
        inputShon.style.display = "none";
        inputOtros.style.display = "none";
        iconNumber.style.display = "none";
        iconTruck.style.display = "none";
        inputOtros.value = "";
        inputShon.value = "";
        empresaCombo.value = "PARTICULAR";
      }
    } catch (error) {
      console.error('Error:', error);
      alert('Error al buscar el vehículo.');
    }
  }

  // Función debounce
  function debounce(fn, delay = 300) {
    let timer;
    return function(...args) {
      clearTimeout(timer);
      timer = setTimeout(() => fn.apply(this, args), delay);
    };
  }

  // Lógica para buscar conductor
  /* document.getElementById('buscarDniConductor').addEventListener('input', debounce(function() {
    const valor = this.value.trim();
    if (valor.length >= 2) {
      buscarConductor();
    }
  })); */

  // Lógica para buscar vehículo
  document.getElementById('buscarPlaca').addEventListener('input', debounce(function() {
    const valor = this.value.trim();
    if (valor.length >= 2) {
      buscarVehiculo();
    }
  }));

  document.getElementById('btnBuscarVehiculo').addEventListener('click', buscarVehiculo);
  /* document.getElementById('btnBuscarConductor').addEventListener('click', buscarConductor); */

  document.getElementById('toggleFormBtn').addEventListener('click', function() {
    const vehiculoFieldset = document.getElementById('fieldsetVehiculo');
    const conductorFieldset = document.getElementById('fieldsetConductor');
    if (vehiculoFieldset.style.display !== 'none') {
      vehiculoFieldset.style.display = 'none';
      conductorFieldset.style.display = '';
      this.textContent = 'Ver Vehículo';
    } else {
      vehiculoFieldset.style.display = '';
      conductorFieldset.style.display = 'none';
      this.textContent = 'Ver Conductor';
    }
  });

  // Poner hora y fecha actual
  function fechaActual() {
    const ahora = new Date();

    // Formatea la fecha como "YYYY-MM-DD"
    const fecha = ahora.toISOString().split("T")[0];

    // Formatea la hora como "HH:MM"
    const hora = ahora.toTimeString().split(":").slice(0, 2).join(":");

    document.getElementById("fechaInicioId").value = fecha;
    document.getElementById("horaInicioId").value = hora;
  };

  document.getElementById("btnFechaActual").addEventListener("click", fechaActual);

  // Script para habilitar/deshabilitar los inputs de salida
  document.getElementById('toggleSalida').addEventListener('change', function() {
    const habilitado = this.checked;
    document.getElementById('fechaSalidaId').disabled = !habilitado;

    const resultadoInput = document.getElementById('resultadoFinal');
    resultadoInput.type = habilitado ? 'text' : 'hidden';

    const diasDetalles = document.getElementById('diasDetalles');
    const precioDetalle = document.getElementById('precioDetalle');

    // Si está deshabilitado, poner en 0 los valores
    if (!habilitado) {
      diasDetalles.value = 0;
      precioDetalle.value = 0;
      resultadoInput.value = '';
    }
  });

  const inputShon = document.getElementById('inputShon');
  const inputOtros = document.getElementById('inputOtros');
  const iconNumber = document.querySelector('.fa-arrow-up-9-1');
  const iconTruck = document.querySelector('.fa-truck');

  // Mostrar input según la empresa seleccionada
  document.getElementById('empresaCombo').addEventListener('change', function() {

    if (this.value === 'SHON') {
      inputShon.style.display = '';
      inputOtros.style.display = 'none';
      iconNumber.style.display = '';
      iconTruck.style.display = 'none';
    } else if (this.value === 'OTROS') {
      inputShon.style.display = 'none';
      inputOtros.style.display = '';
      iconNumber.style.display = 'none';
      iconTruck.style.display = '';
    } else {
      inputShon.style.display = 'none';
      inputOtros.style.display = 'none';
      iconNumber.style.display = 'none';
      iconTruck.style.display = 'none';
    }
  });

  function calcularDiasDetalles() {
    let fechaInicio = document.getElementById("fechaInicioId").value;
    let fechaSalida = document.getElementById("fechaSalidaId").value;
    let inputDias = document.getElementById("diasDetalles");

    let precioDiario = parseFloat(document.getElementById("precioDiario").value);
    let precioInput = document.getElementById("precioDetalle");

    let resultadoFinal = document.getElementById("resultadoFinal");

    if (fechaInicio && fechaSalida && precioDiario) {
      let inicio = new Date(fechaInicio);
      let salida = new Date(fechaSalida);
      let diferencia = (salida - inicio) / (1000 * 60 * 60 * 24);

      if (diferencia >= 0) {
        let precioTotal = diferencia * precioDiario;

        inputDias.value = diferencia;
        precioInput.value = precioTotal;
        resultadoFinal.setAttribute('type', 'text');
        resultadoFinal.value = "Dias: " + diferencia + "      Precio: " + precioTotal.toFixed(2);

      } else {
        resultadoFinal.value = "La fecha inicial debe ser posterior a la final";
      }
    }
  }

  document.getElementById("fechaSalidaId").addEventListener("change", calcularDiasDetalles);
  document.getElementById("fechaInicioId").addEventListener("change", calcularDiasDetalles);

  window.addEventListener("DOMContentLoaded", () => {
    cargarListaEspera();
    inputShon.style.display = 'none';
    inputOtros.style.display = 'none';
    iconNumber.style.display = 'none';
    iconTruck.style.display = 'none';
  });
</script>
</body>

</html>