<?php
include("./header.php");
include("../controlador/conexion.php");

$id_reserva = $_POST['id_reserva'] ?? null;
$horaTranscurrida = 0;

if ($id_reserva) {
    // Consulta principal
    $stmt = $pdo->prepare("SELECT R.id_reserva,
        DATE_FORMAT(R.fechaInicio, '%d/%m/%Y') AS fechaFormateadaIni, 
        DATE_FORMAT(R.fechaSalida, '%d/%m/%Y') AS fechaFormateadaSal, 
        TIME(R.horaSalida) AS horaSalida,
        R.horaInicio, R.dias, R.precio, R.horaTranscurrida, R.horaExtra, R.precioExtra, 
        C.dni, C.nombre, V.placa, P.vehiculo 
        FROM reserva R 
        JOIN conductor C ON R.id_conductor = C.id_conductor 
        JOIN vehiculo V ON R.id_vehiculo = V.id_vehiculo 
        JOIN precio P ON V.id_precio = P.id_precio
        WHERE R.id_reserva = ?");
    $stmt->execute([$id_reserva]);
    $reserva = $stmt->fetch(PDO::FETCH_ASSOC);

    // Traer imágenes asociadas
    $imgStmt = $pdo->prepare("SELECT ruta_imagen FROM imagenes_reserva_salida WHERE id_reserva = ?");
    $imgStmt->execute([$id_reserva]);
    $imagenes = $imgStmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    echo "Id no encontrado";
    exit;
}
?>

<div class="perfil">
    <h2>Perfil de Reserva</h2>
    <div class="ticket-numero">
        🎟️ Ticket Nº: <?= htmlspecialchars($reserva['id_reserva']) ?>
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

    <div class="dato">
        <label>Nombre del Conductor:</label>
        <span><?= htmlspecialchars($reserva['nombre']) ?> (DNI: <?= htmlspecialchars($reserva['dni']) ?>)</span>
    </div>
    <div class="dato">
        <label>Placa del Vehículo:</label>
        <span><?= htmlspecialchars($reserva['placa']) ?></span>
    </div>

    <div class="dato">
        <label>Tipo de Vehículo:</label>
        <span><?= strtoupper(htmlspecialchars($reserva['vehiculo'])) ?></span>
    </div>

    <?php if ($reserva): ?>
        <div class="dato">
            <label>Fecha de Inicio:</label>
            <span><?= htmlspecialchars($reserva['fechaFormateadaIni']) ?></span>
        </div>
        <div class="dato">
            <label>Hora de Inicio:</label>
            <span><?= date('h:i A', strtotime($reserva['horaInicio'])) ?></span>
        </div>
        <div class="dato">
            <label>Fecha de Salida:</label>
            <span><?= htmlspecialchars($reserva['fechaFormateadaSal']) ?></span>
        </div>
        <div class="dato">
            <label>Hora de Salida:</label>
            <span><?= date('h:i A', strtotime($reserva['horaSalida'])) ?></span>
        </div>

        <?php if (empty($reserva['dias']) || $reserva['dias'] == 0): ?>
            <?php
            // Separar horas y minutos desde el campo TIME
            list($horas, $minutos, $segundos) = explode(':', $reserva['horaTranscurrida']);
            $horas = ltrim($horas, '0');
            $minutos = ltrim($minutos, '0');

            $textoHoras = ($horas == 1) ? "1 hora" : "$horas horas";
            $textoMinutos = ($minutos == 1) ? "1 minuto" : "$minutos minutos";
            ?>
            <div class="dato">
                <label>Tiempo en cochera:</label>
                <span><?= "$textoHoras y $textoMinutos" ?></span>
            </div>
        <?php endif; ?>

        <?php if (!empty($reserva['dias']) && $reserva['dias'] > 0): ?>
            <?php
            $partes = explode(':', $reserva['horaExtra']);
            $horas = ltrim($partes[0], '0');
            $minutos = ltrim($partes[1], '0');
            $horas = $horas === '' ? '0' : $horas;
            $minutos = $minutos === '' ? '0' : $minutos;
            ?>
            <div class="dato">
                <label>Días transcurridos:</label>
                <span><?= $reserva['dias'] . " días con " . $horas . " horas y " . $minutos . " minuto(s)" ?></span>
            </div>
        <?php endif; ?>

        <div class="dato">
            <label>Precio Extra:</label>
            <span>S/ <?= number_format($reserva['precioExtra'], 2) ?></span>
        </div>
        <div class="dato">
            <label>Precio Total:</label>
            <span>S/ <?= number_format($reserva['precio'], 2) ?></span>
        </div>
        <a class="volver" href="list-Cochera.php"><i class="fa-solid fa-backward"></i> Volver</a>
    <?php else: ?>
        <p>No se encontró la reserva solicitada.</p>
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
                escala += 0.1;
            } else {
                escala = Math.max(0.5, escala - 0.1);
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
        img.src = src;
        modal.style.display = 'flex';
    }

    mostrarSlide(slideIndex);
</script>
</body>
</html>
