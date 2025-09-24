<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Los Rosales</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="/php/Parking/vista/style.css">
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const toggleButton = document.getElementById('menu-toggle');
      const navLinks = document.getElementById('nav-links');

      toggleButton.addEventListener('click', () => {
        navLinks.classList.toggle('show');
      });
    });
  </script>

</head>

<body>

  <header>
    <nav>
      <button class="menu-toggle" id="menu-toggle">&#9776; Menu</button> <!-- Botón hamburguesa -->
      <ul id="nav-links">
        <li><a href="/php/Parking/index.php">Inicio</a></li>
        <li><a href="/php/Parking/vista/list-cochera.php">Lista Cochera</a></li>
        <li><a href="/php/Parking/vista/cajero.php">Cajero</a></li>
        <li><a href="/php/Parking/vista/list-registro.php">Lista de Registros</a></li>
        <li><a href="/php/Parking/vista/form-propietario.php">Registrar Propietario</a></li>
      </ul>
    </nav>
  </header>