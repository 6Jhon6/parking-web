<?php
include("../controlador/conexion.php");
include("./header.php");
?>

<main class="container">
  <h2>Formulario - Propietario</h2>

  <form method="POST" enctype="multipart/form-data">
    <fieldset>
      <legend>Datos del Propietario</legend>
      <div class="field-column">
        <div class="field-row">
          <div class="input-icon">
            <i class="fa-solid fa-user"></i>
            <input type="text" name="nombre" placeholder="Nombre">
          </div>
          <div class="input-icon">
            <i class="fa-solid fa-user"></i>
            <input type="text" name="apellido" placeholder="Apellido">
          </div>
        </div>
        <div class="input-icon">
          <i class="fa-solid fa-id-card"></i>
          <input type="text" name="dni" placeholder="DNI">
        </div>
        <div class="input-icon">
          <i class="fa-solid fa-phone"></i>
          <input type="text" name="telefono" placeholder="Telefono">
        </div>

        <!-- Input para placa con autocompletado -->
        <label for="placa">Placa del Vehículo:</label>
        <input type="hidden" name="vehiculo_id" id="vehiculo_id">
        <div class="input-icon">
          <i class="fa-solid fa-car"></i>
          <input type="text" id="placa" name="placa" placeholder="Escribe la placa" autocomplete="off">
        </div>
        <div id="sugerencias"></div>

        <label>Foto del Propietario:</label>
        <label>Subir Foto:</label>
        <input type="file" name="fotoPropietario1" accept="image/*">
        <input type="file" name="fotoPropietario2" accept="image/*">
      </div>
    </fieldset>

    <div class="btn-foot">
      <button type="submit" class="submit-btn" name="registrar-propietario">Guardar Propietario</button>
      <a href="./index.php" class="nuevo-btn">Inicio</a>
    </div>
  </form>

  <?php
  include("../controlador/registrar-propietario.php");
  ?>
</main>

<!-- Agregamos el script para autocompletar -->
<script>
  const inputPlaca = document.getElementById('placa');
  const sugerencias = document.getElementById('sugerencias');

  // Posicionar el contenedor de sugerencias debajo del input
  inputPlaca.style.position = 'relative';

  inputPlaca.addEventListener('input', function() {
    const texto = this.value.trim();

    if (texto.length === 0) {
      sugerencias.innerHTML = '';
      sugerencias.style.display = 'none';
      return;
    }

    fetch('../controlador/buscar-placas.php?query=' + encodeURIComponent(texto))
      .then(response => response.json())
      .then(data => {
        sugerencias.innerHTML = '';
        if (data.length === 0) {
          sugerencias.style.display = 'none';
          return;
        }
        data.forEach(item => {
          const div = document.createElement('div');
          div.textContent = item.placa;
          div.style.padding = '5px';
          div.style.cursor = 'pointer';
          div.addEventListener('click', () => {
            inputPlaca.value = item.placa;
            document.getElementById('vehiculo_id').value = item.id_vehiculo;
            sugerencias.innerHTML = '';
            sugerencias.style.display = 'none';
          });
          sugerencias.appendChild(div);
        });
        sugerencias.style.display = 'block';
      })
      .catch(err => {
        console.error('Error al buscar placas:', err);
        sugerencias.innerHTML = '';
        sugerencias.style.display = 'none';
      });
  });

  // Ocultar sugerencias si se hace clic fuera
  document.addEventListener('click', function(e) {
    if (e.target !== inputPlaca) {
      sugerencias.innerHTML = '';
      sugerencias.style.display = 'none';
    }
  });
</script>


</body>

</html>