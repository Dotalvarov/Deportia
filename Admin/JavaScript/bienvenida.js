function actualizarFechaHora() {
    const ahora = new Date();

    const opcionesFecha = {
        day: '2-digit',
        month: 'long',
        year: 'numeric'
    };

    const fecha = ahora.toLocaleDateString('es-ES', opcionesFecha);
    const hora = ahora.toLocaleTimeString('es-ES');

    document.getElementById('fechaHora').textContent =
        `Fecha: ${fecha} | Hora: ${hora}`;
}


actualizarFechaHora();


setInterval(actualizarFechaHora, 1000);
