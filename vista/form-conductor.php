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
  <h2>Formulario - Conductor</h2>

  <form method="POST" enctype="multipart/form-data">
    <fieldset>
      <legend>Datos del Conductor</legend>
      <div class="field-column">
        <div class="field-row">
          <input type="text" name="nombre" placeholder="Nombre">
          <input type="text" name="apellido" placeholder="Apellido">
        </div>
        <input type="text" name="dni" placeholder="DNI">
        <input type="text" name="telefono" placeholder="Teléfono">
        <label>Foto del Conductor:</label>
        <label>Subir Foto:</label>
        <input type="file" name="fotoConductor1" accept="image/*">
        <input type="file" name="fotoConductor2" accept="image/*">
      </div>
    </fieldset>

    <div class="btn-foot">
      <button type="submit" class="submit-btn" name="registrar-conductor">Guardar Conductor</button>
      <a href="./index.php" class="nuevo-btn">Inicio</a>
    </div>

  </form>
  <?php
  include("../controlador/registrar-conductor.php");
  ?>
</main>

</body>

</html>