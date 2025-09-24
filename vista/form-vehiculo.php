<?php
include("./header.php");
?>

<main class="container">
  <div class="btn-foot">
    <a href="./form-conductor.php" class="sig-btn">Conductor</a>
    <a href="./form-vehiculo.php" class="sig-btn">vehiculo</a>
    <a href="./form-propietario.php" class="sig-btn">Propietario</a>
  </div>
  <br>
  <h2>Formulario - Vehículo</h2>

  <form method="POST" enctype="multipart/form-data">
    <fieldset>
      <legend>Datos del Vehículo</legend>
      <div class="field-column">
        <input type="text" name="placa" placeholder="Placa 1">
        <input type="text" name="placa_opcional" placeholder="Placa 2">
        <select name="tipo_vehiculo" id="tipo_vehiculo">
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
        <label>Subir foto del Vehiculo :</label>
        <input type="file" name="fotoVehiculo1" accept="image/*">
        <input type="file" name="fotoVehiculo2" accept="image/*">
      </div>
    </fieldset>

    <div class="btn-foot">
      <button type="submit" class="submit-btn" name="registrar-vehiculo">Guardar Vehículo</button>
      <a href="./index.php" class="nuevo-btn">Inicio</a>
    </div>
  </form>
  <?php
  include("../controlador/registrar-vehiculo.php");
  ?>
</main>

</body>

</html>