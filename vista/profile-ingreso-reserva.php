<?php
include("./header.php");
include("../controlador/conexion.php");

$id_reserva = $_POST['id_reserva'] ?? null;

if ($id_reserva) {
    // Consulta principal de la reserva
    $stmt = $pdo->prepare("SELECT R.id_reserva, 
                            DATE_FORMAT(R.fechaInicio, '%d/%m/%Y') AS fechaFormateada, 
                            R.horaInicio,
                            C.dni, C.nombre, V.placa, P.vehiculo
                            FROM reserva R
                            JOIN conductor C ON R.id_conductor = C.id_conductor
                            JOIN vehiculo V ON R.id_vehiculo = V.id_vehiculo
                            JOIN precio P ON V.id_precio = P.id_precio
                            WHERE R.id_reserva = ?");
    $stmt->execute([$id_reserva]);
    $reserva = $stmt->fetch(PDO::FETCH_ASSOC);

    // Traer imágenes asociadas
    $imgStmt = $pdo->prepare("SELECT ruta_imagen FROM imagenes_reserva WHERE id_reserva = ?");
    $imgStmt->execute([$id_reserva]);
    $imagenes = $imgStmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    echo "Id no encontrado";
    exit;
}
?>

<div class="perfil">
    <h2>Perfil de Reserva</h2>

    <?php if ($reserva): ?>
        <div class="ticket-numero">
            Ticket Nº: <?= htmlspecialchars($reserva['id_reserva']) ?>
        </div>

        <?php if (!empty($imagenes)): ?>
            <div class="carrusel">
                <?php foreach ($imagenes as $index => $img): ?>
                    <img class="slide <?= $index === 0 ? 'active' : '' ?>"
                        src="../uploads/<?= htmlspecialchars($img['ruta_imagen']) ?>"
                        alt="Imagen de reserva"
                        onclick="abrirModalImagen(this.src)">
                <?php endforeach; ?>
                <button onclick="moverCarrusel(-1)">⟨</button>
                <button onclick="moverCarrusel(1)">⟩</button>
                <div id="contadorCarrusel"><?= count($imagenes) > 0 ? '1/' . count($imagenes) : '' ?></div>
            </div>
        <?php endif; ?>
        <div class="dato dni-conductor">
            <label>DNI del Conductor:</label>
            <span><?= htmlspecialchars($reserva['dni']) ?></span>
        </div>
        <div class="dato nombre-conductor">
            <label>Nombre del Conductor:</label>
            <span><?= htmlspecialchars($reserva['nombre']) ?></span>
        </div>
        <div class="dato placa-vehiculo">
            <label>Placa del Vehículo:</label>
            <span><?= htmlspecialchars($reserva['placa']) ?></span>
        </div>
        <div class="dato placa-vehiculo">
            <label>Placa del Vehículo:</label>
            <span><?= strtoupper(htmlspecialchars($reserva['vehiculo'])) ?></span>
        </div>
        <div class="dato fecha-inicio">
            <label>Fecha de Inicio:</label>
            <span><?= htmlspecialchars($reserva['fechaFormateada']) ?></span>
        </div>
        <div class="dato hora-inicio">
            <label>Hora de Inicio:</label>
            <span><?= date('h:i A', strtotime($reserva['horaInicio'])) ?></span>
        </div>
        <div class="acciones">
            <a class="volver" href="./list-cochera.php">Volver<i class="fa-solid fa-backward"></i></a>
            <a class="nuevo-btn" onclick="generarPDF()">Exportar PDF<i class="fa-solid fa-file-pdf"></i></a>
        </div>

    <?php else: ?>
        <p>No se encontró la reserva solicitada.</p>
    <?php endif; ?>

</div>


<div id="modalImagen" class="modal-imagen" onclick="cerrarModalImagen()">
    <span class="cerrar-modal-imagen">&times;</span>
    <img class="modal-contenido" id="imgAmpliada">
</div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/3.0.1/jspdf.umd.min.js"></script>
<script>

    let slideIndex = 0;
    const slides = document.querySelectorAll(".slide");
    const contador = document.getElementById("contadorCarrusel");

    let escala = 1;

    const img = document.getElementById('imgAmpliada');

    img.addEventListener('wheel', function(e) {
        e.preventDefault();
        if (e.deltaY < 0) {
            escala += 0.1;
        } else {
            escala = Math.max(0.5, escala - 0.1);
        }
        img.style.transform = `scale(${escala})`;
    });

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

    async function generarPDF() {
        const {
            jsPDF
        } = window.jspdf;
        const doc = new jsPDF();

        const ticket = document.querySelector('.ticket-numero')?.innerText || '';
        const dni = document.querySelector('.dni-conductor')?.innerText || '';
        const nombre = document.querySelector('.nombre-conductor')?.innerText || '';
        const placa = document.querySelector('.placa-vehiculo')?.innerText || '';
        const fecha = document.querySelector('.fecha-inicio')?.innerText || '';
        const hora = document.querySelector('.hora-inicio')?.innerText || '';

        let y = 20;
        doc.setFontSize(16);
        doc.text("LOS ROSALES", 20, y);

        y += 10;
        doc.setFontSize(12);
        doc.text(ticket, 20, y);

        y += 10;
        doc.text(dni, 20, y);

        y += 10;
        doc.text(nombre, 20, y);

        y += 10;
        doc.text(placa, 20, y);

        y += 10;
        doc.text(fecha, 20, y);

        y += 10;
        doc.text(hora, 20, y);

        doc.save("perfil_reserva.pdf");
    }
</script>

</body>

</html>