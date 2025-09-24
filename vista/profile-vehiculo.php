<?php
include("./header.php");
include("../controlador/conexion.php");

$id_vehiculo = $_POST['id_vehiculo'] ?? null;

if ($id_vehiculo) {
    $stmt = $pdo->prepare("
        SELECT v.placa, v.placa2, p.vehiculo, p.diario, p.horas, pr.nombre, pr.apellido 
        FROM vehiculo v 
        JOIN precio p ON v.id_precio = p.id_precio 
        LEFT JOIN propietario pr ON v.id_vehiculo = pr.id_vehiculo
        WHERE v.id_vehiculo = ?
    ");
    $stmt->execute([$id_vehiculo]); 
    $vehiculo = $stmt->fetch(PDO::FETCH_ASSOC);
} else {
    echo "Id no encontrado";
}

?>
<div class="perfil">
    <h2>Perfil del Vehículo</h2>

    <?php if ($vehiculo): ?>
        <div class="dato">
            <label>Placa:</label>
            <span><?= htmlspecialchars($vehiculo['placa']) ?></span>
        </div>
        <div class="dato">
            <label>Placa Opcional:</label>
            <span><?= htmlspecialchars($vehiculo['placa2']) ?></span>
        </div>
        <div class="dato">
            <label>Costo por día:</label>
            <span><?= htmlspecialchars($vehiculo['diario']) ?></span>
        </div>
        <div class="dato">
            <label>Costo por 12 horas:</label>
            <span><?= htmlspecialchars($vehiculo['horas']) ?></span>
        </div>
        <?php if ($vehiculo['nombre']): ?>
            <div class="dato">
                <label>Propietario:</label>
                <span><?= htmlspecialchars($vehiculo['nombre']) ?>
                <?= htmlspecialchars($vehiculo['apellido']) ?>
                </span>
            </div>
        <?php endif; ?>

        <a class="volver" href="./list-registro.php"><i class="fa-solid fa-backward"></i> Volver</a>
    <?php else: ?>
        <p>No se encontró el vehiculo.</p>
    <?php endif; ?>
</div>

<script>
    let slideIndex = 0;
    const slides = document.querySelectorAll(".slide");
    const contador = document.getElementById("contadorCarrusel");

    let escala = 1;

    const img = document.getElementById('imgAmpliada');

    img.addEventListener('wheel', function(e) {
        e.preventDefault();
        if (e.deltaY < 0) {
            // Zoom in
            escala += 0.1;
        } else {
            // Zoom out
            escala = Math.max(0.5, escala - 0.1); // Límite mínimo
        }
        img.style.transform = `scale(${escala})`;
    });

    // Reset zoom al cerrar el modal
    function cerrarModalImagen() {
        document.getElementById('modalImagen').style.display = 'none';
        escala = 1;
        img.style.transform = 'scale(1)';
    }

    function mostrarSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.toggle("active", i === index);
        });
        actualizarContador();
    }

    function moverCarrusel(direccion) {
        slideIndex = (slideIndex + direccion + slides.length) % slides.length;
        mostrarSlide(slideIndex);
    }

    function actualizarContador() {
        if (contador && slides.length > 0) {
            contador.textContent = `${slideIndex + 1}/${slides.length}`;
        }
    }

    function abrirModalImagen(src) {
        const modal = document.getElementById('modalImagen');
        const img = document.getElementById('imgAmpliada');
        img.src = src;
        modal.style.display = 'flex';
    }

    mostrarSlide(slideIndex);
</script>

</body>

</html>