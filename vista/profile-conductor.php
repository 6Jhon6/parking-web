<?php
include("./header.php");
include("../controlador/conexion.php");

$id_conductor = $_POST['id_conductor'] ?? null;

$conductor = null;

if ($id_conductor) {
    $stmt = $pdo->prepare("SELECT * FROM conductor WHERE id_conductor = ?");
    $stmt->execute([$id_conductor]);
    $conductor = $stmt->fetch(PDO::FETCH_ASSOC);
} else {
    echo "Id no encontrado";
}
?>
<div class="perfil">
    <h2>Perfil del Conductor</h2>

    <?php if ($conductor): ?>
        <?php if (!empty($conductor['ruta_foto_c1']) || !empty($conductor['ruta_foto_c2'])): ?>
            <div class="dato">
                <label>Imágenes:</label>
                <div class="carrusel">
                    <?php
                    $imagenes_conductor = [];
                    if (!empty($conductor['ruta_foto_c1'])) {
                        $imagenes_conductor[] = $conductor['ruta_foto_c1'];
                    }
                    if (!empty($conductor['ruta_foto_c2'])) {
                        $imagenes_conductor[] = $conductor['ruta_foto_c2'];
                    }
                    ?>
                    <?php foreach ($imagenes_conductor as $index => $ruta): ?>
                        <img class="slide <?= $index === 0 ? 'active' : '' ?>"
                             src="<?= htmlspecialchars($ruta) ?>"
                             alt="Imagen conductor"
                             onclick="abrirModalImagen(this.src)">
                    <?php endforeach; ?>
                    <?php if (count($imagenes_conductor) > 1): ?>
                        <button onclick="moverCarrusel(-1)">⟨</button>
                        <button onclick="moverCarrusel(1)">⟩</button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="dato">
            <label>DNI:</label>
            <span><?= htmlspecialchars($conductor['dni']) ?></span>
        </div>
        <div class="dato">
            <label>Nombre:</label>
            <span><?= htmlspecialchars($conductor['nombre']) ?></span>
        </div>
        <div class="dato">
            <label>Apellido:</label>
            <span><?= htmlspecialchars($conductor['apellido']) ?></span>
        </div>
        <div class="dato">
            <label>Teléfono:</label>
            <span><?= htmlspecialchars($conductor['telefono']) ?></span>
        </div>

        <a class="volver" href="./list-registro.php"><i class="fa-solid fa-backward"></i> Volver</a>
    <?php else: ?>
        <p>No se encontró el conductor.</p>
    <?php endif; ?>
</div>

<script>
    let slideIndex = 0;
    const slides = document.querySelectorAll(".slide");
    const contador = document.getElementById("contadorCarrusel");

    let escala = 1;
    const img = document.getElementById('imgAmpliada');

    if (img) {
        img.addEventListener('wheel', function(e) {
            e.preventDefault();
            if (e.deltaY < 0) {
                escala += 0.1; // Zoom in
            } else {
                escala = Math.max(0.5, escala - 0.1); // Zoom out con límite
            }
            img.style.transform = `scale(${escala})`;
        });
    }

    function cerrarModalImagen() {
        document.getElementById('modalImagen').style.display = 'none';
        escala = 1;
        if (img) img.style.transform = 'scale(1)';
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
        if (img) img.src = src;
        modal.style.display = 'flex';
    }

    mostrarSlide(slideIndex);
</script>

</body>
</html>
