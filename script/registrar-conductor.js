document.getElementById("principalForm").addEventListener("submit", async function (e) {
  e.preventDefault();

  const dni = document.getElementById("dniConductor").value;
  const nombre = document.getElementById("nombreConductor").value;
  const apellido = document.getElementById("apellidoConductor").value;
  const telefono = document.getElementById("telefonoConductor").value;

  // 1. Verificar si ya existe el conductor por DNI
  const buscarConductor = await fetch('../controlador/buscar-conductor.php?dni=' + dni);
  const dataConductor = await buscarConductor.json();

  let idConductor = dataConductor.id_conductor;

  // 2. Si no existe, registrarlo
  if (!idConductor) {
    const formConductor = new FormData();
    formConductor.append("nombre", nombre);
    formConductor.append("apellido", apellido);
    formConductor.append("dni", dni);
    formConductor.append("telefono", telefono);

    const registrar = await fetch('../controlador/registrar-conductor-ajax.php', {
      method: 'POST',
      body: formConductor
    });

    const respuesta = await registrar.json();

    if (respuesta.success) {
      idConductor = respuesta.id_conductor;
    } else {
      alert("Error al registrar conductor: " + respuesta.message);
      return;
    }
  }

  // 3. Asignar el ID al campo oculto
  document.getElementById("idConductor").value = idConductor;

  // 4. Enviar formulario completo
  const formData = new FormData(this);
  fetch('./registrar-cochera.php', {
    method: 'POST',
    body: formData
  })
    .then(res => res.text())
    .then(respuesta => {
      document.getElementById("respuestaRegistro").innerHTML = respuesta;
    })
    .catch(error => {
      console.error("Error al registrar cochera:", error);
    });
});
