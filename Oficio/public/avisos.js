const caja = document.querySelector('#avisos');
let anterior = '';

// Consultamos solo los avisos de la cuenta activa sin recargar los formularios.
async function actualizarAvisos() {
    try {
        const respuesta = await fetch('/avisos', {headers: {Accept: 'application/json'}, cache: 'no-store'});
        if (!respuesta.ok) return;
        const avisos = await respuesta.json();
        if (JSON.stringify(avisos) === anterior) return;

        caja.replaceChildren();
        for (const aviso of avisos) {
            const fila = document.createElement('div');
            const enlace = document.createElement('a');
            const cerrar = document.createElement('button');
            const mensaje = aviso.estado === 'pendiente'
                ? 'Nueva solicitud para'
                : 'Tu solicitud fue ' + aviso.estado + ' para';

            // textContent muestra el título como texto aunque contenga etiquetas.
            enlace.textContent = mensaje + ' «' + aviso.titulo + '» →';
            enlace.href = '/panel?ver=' + aviso.id + '#pedido-' + aviso.id;
            enlace.onclick = function (evento) {
                // Si ya estamos en el mismo pedido, refrescamos su estado.
                if (enlace.href === location.href) {
                    evento.preventDefault();
                    location.reload();
                }
            };
            cerrar.textContent = 'Marcar como leída';
            cerrar.onclick = async function () {
                try {
                    const resultado = await fetch('/avisos/' + aviso.id, {
                        method: 'POST',
                        headers: {'X-CSRF-TOKEN': caja.dataset.token, Accept: 'application/json'}
                    });
                    if (!resultado.ok) throw new Error();
                    actualizarAvisos();
                } catch {
                    cerrar.textContent = 'Reintentar';
                }
            };
            fila.append(enlace, cerrar);
            caja.append(fila);
        }
        anterior = JSON.stringify(avisos);
    } catch {
        // Si se corta la conexión, el próximo intervalo vuelve a intentar.
    }
}

actualizarAvisos();
setInterval(actualizarAvisos, 5000);
