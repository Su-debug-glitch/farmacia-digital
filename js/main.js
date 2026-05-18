// main.js

// BOTONES DE LA LANDING
const btnCita = document.getElementById('btnCita');

// ELEMENTOS DEL MODAL CITA
const modalCita = document.getElementById('modalCita');
const closeCitaBtn = document.getElementById('closeCitaBtn');
const cancelCitaBtn = document.getElementById('cancelCitaBtn');
const closeCitaBackdrop = document.getElementById('closeCitaBackdrop');

const formCita = document.getElementById('formCita');
const errorCita = document.getElementById('errorCita');

// Mostrar modal de cita al pulsar el botón principal
// Limpia errores previos y fuerza que la fecha no sea anterior a hoy.
btnCita.addEventListener('click', () => {
    errorCita.textContent = '';
    errorCita.classList.remove('form__error--visible');
    formCita.reset();
    // establecer fecha mínima a hoy
    const hoy = new Date().toISOString().split('T')[0];
    document.getElementById('fechaCita').setAttribute('min', hoy);

    modalCita.classList.add('modal--visible');
});

// Cerrar modal (3 formas: botón cerrar, cancelar o backdrop)
function cerrarModalCita() {
    modalCita.classList.remove('modal--visible');
}

closeCitaBtn.addEventListener('click', cerrarModalCita);
cancelCitaBtn.addEventListener('click', cerrarModalCita);
closeCitaBackdrop.addEventListener('click', cerrarModalCita);

// ENVÍO REAL DEL FORMULARIO DE CITA
// Valida los campos, construye el payload y lo envía a PHP.
formCita.addEventListener('submit', async (event) => {
    event.preventDefault();

    errorCita.textContent = '';
    errorCita.classList.remove('form__error--visible');

    const nombre = document.getElementById('nombreCita').value.trim();
    const telefono = document.getElementById('telefonoCita').value.trim();
    const motivo = document.getElementById('motivoCita').value;
    const fecha = document.getElementById('fechaCita').value;
    const hora = document.getElementById('horaCita').value;
    const comentarios = document.getElementById('comentariosCita').value.trim();

    // Validaciones básicas: campos obligatorios
    if (!nombre || !telefono || !motivo || !fecha || !hora) {
        errorCita.textContent = 'Por favor, rellena todos los campos obligatorios.';
        errorCita.classList.add('form__error--visible');
        return;
    }

    // Teléfono sencillo: eliminar caracteres no numéricos y comprobar longitud
    const telefonoLimpio = telefono.replace(/\D/g, '');
    if (telefonoLimpio.length < 9) {
        errorCita.textContent = 'Introduce un teléfono válido (mínimo 9 dígitos).';
        errorCita.classList.add('form__error--visible');
        return;
    }

    // Fecha hoy o posterior: impedir citas en días pasados
    const hoy = new Date();
    const fechaSeleccionada = new Date(fecha + 'T00:00:00');

    if (fechaSeleccionada < new Date(hoy.getFullYear(), hoy.getMonth(), hoy.getDate())) {
        errorCita.textContent = 'La fecha debe ser hoy o posterior.';
        errorCita.classList.add('form__error--visible');
        return;
    }

    // Combinar fecha + hora para enviarlo al PHP en un solo campo
    const fechaHora = `${fecha} ${hora}:00`;

    const formData = new FormData();
    formData.append('nombre', nombre);
    formData.append('telefono', telefono);
    formData.append('motivo', motivo);
    formData.append('fecha_hora', fechaHora);
    formData.append('comentarios', comentarios);

    try {
        const respuesta = await fetch('procesar/guardar_cita.php', {
            method: 'POST',
            body: formData
        });

        const textoRespuesta = await respuesta.text();
        console.log('Respuesta PHP cita:', textoRespuesta);

        // Intentar parsear JSON devuelto por el servidor
        let data;
        try {
            data = JSON.parse(textoRespuesta);
        } catch (e) {
            errorCita.textContent = 'La respuesta del servidor no es JSON válido. Revisa guardar_cita.php.';
            errorCita.classList.add('form__error--visible');
            return;
        }

        if (data.ok) {
            cerrarModalCita();
            formCita.reset();

            Swal.fire({
                icon: 'success',
                title: 'Solicitud enviada',
                text: data.mensaje || 'Tu cita ha sido guardada correctamente.',
                confirmButtonText: 'Aceptar',
                heightAuto: false
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'No se pudo guardar la cita',
                text: data.mensaje || 'Ocurrió un error al guardar la cita.',
                confirmButtonText: 'Entendido',
                heightAuto: false
            });
        }
    } catch (error) {
        errorCita.textContent = 'Error de conexión al guardar la cita.';
        errorCita.classList.add('form__error--visible');
    }
});

// MODAL MEDICACIÓN
// Maneja la consulta de medicación con TSI y el envío de pedidos.

const btnMedicacion = document.getElementById('btnMedicacion');
const modalMedicacion = document.getElementById('modalMedicacion');
const closeMedicacionBtn = document.getElementById('closeMedicacionBtn');
const closeMedicacionBackdrop = document.getElementById('closeMedicacionBackdrop');
const cancelMedicacionBtn = document.getElementById('cancelMedicacionBtn');

const buscarMedicacionBtn = document.getElementById('buscarMedicacionBtn');

const tsiMedicacion = document.getElementById('tsiMedicacion');
const errorMedicacion = document.getElementById('errorMedicacion');
const resultadoMedicacion = document.getElementById('resultadoMedicacion');
const formMedicacion = document.getElementById('formMedicacion');

function abrirModalMedicacion() {
    modalMedicacion.classList.add('modal--visible');
    resultadoMedicacion.style.display = 'none';
    resultadoMedicacion.innerHTML = '';
    formMedicacion.style.display = 'block';
    tsiMedicacion.value = '';
    errorMedicacion.textContent = '';
    errorMedicacion.classList.remove('form__error--visible');
}

// Configura el modal para buscar medicación por TSI y reinicia el estado previo

function cerrarModalMedicacion() {
    modalMedicacion.classList.remove('modal--visible');
}

btnMedicacion?.addEventListener('click', abrirModalMedicacion);
closeMedicacionBtn?.addEventListener('click', cerrarModalMedicacion);
closeMedicacionBackdrop?.addEventListener('click', cerrarModalMedicacion);
cancelMedicacionBtn?.addEventListener('click', cerrarModalMedicacion);

buscarMedicacionBtn?.addEventListener('click', async () => {
    const tsi = tsiMedicacion.value.trim();

    errorMedicacion.textContent = '';
    errorMedicacion.classList.remove('form__error--visible');

    // Validar el formato del TSI antes de consultar al servidor

    if (!tsi) {
        errorMedicacion.textContent = 'Introduce tu TSI.';
        errorMedicacion.classList.add('form__error--visible');
        return;
    }

    if (tsi.length < 20 || tsi.length > 30) {
        errorMedicacion.textContent = 'El TSI debe tener entre 20 y 30 caracteres.';
        errorMedicacion.classList.add('form__error--visible');
        return;
    }

    try {
        const respuesta = await fetch('procesar/ver_medicacion.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'tsi=' + encodeURIComponent(tsi)
        });

        const html = await respuesta.text();
        resultadoMedicacion.innerHTML = html;
        resultadoMedicacion.style.display = 'block';

        // Agregar clases CSS a los botones devueltos en el HTML de la respuesta
        const volverBtn = document.getElementById('volverMedicacionBtn');
        if (volverBtn) {
            volverBtn.classList.add('btn', 'btn__secondary');
        }

        const enviarBtn = document.getElementById('enviarPedidoBtn');
        if (enviarBtn) {
            enviarBtn.classList.add('btn', 'btn__primary');
        }

    } catch (error) {
        errorMedicacion.textContent = 'No se pudo consultar la medicación.';
        errorMedicacion.classList.add('form__error--visible');
    }
});

resultadoMedicacion?.addEventListener('click', async (e) => {
    if (e.target && e.target.id === 'volverMedicacionBtn') {
        // Volver al formulario de búsqueda desde la vista de resultados
        resultadoMedicacion.style.display = 'none';

        return;
    }

    if (e.target && e.target.id === 'enviarPedidoBtn') {
        const seleccionados = document.querySelectorAll('input[name="tratamientos[]"]:checked');

        if (seleccionados.length === 0) {
            // Mostrar mensaje de error si no se selecciona ningún tratamiento
            const errorDiv = document.createElement('div');
            errorDiv.className = 'form__error form__error--visible';
            errorDiv.textContent = 'Debes seleccionar al menos un tratamiento disponible.';
            errorDiv.style.marginBottom = '10px';
            const comentarios = document.getElementById('comentariosPedido');
            if (comentarios && comentarios.nextSibling) {
                comentarios.parentNode.insertBefore(errorDiv, comentarios.nextSibling);
            } else if (comentarios) {
                comentarios.parentNode.appendChild(errorDiv);
            } else {
                const enviarBtn = document.getElementById('enviarPedidoBtn');
                if (enviarBtn) {
                    enviarBtn.parentNode.insertBefore(errorDiv, enviarBtn);
                } else {
                    const labelComentarios = document.querySelector('label[for="comentariosPedido"]');
                    if (labelComentarios) {
                        labelComentarios.parentNode.insertBefore(errorDiv, labelComentarios);
                    } else {
                        resultadoMedicacion.insertBefore(errorDiv, resultadoMedicacion.firstChild);
                    }
                }
            }
            return;
        }

        const formData = new FormData();
        formData.append('tsi', tsiMedicacion.value.trim());

        const comentarios = document.getElementById('comentariosPedido');
        formData.append('comentarios', comentarios ? comentarios.value.trim() : '');

        seleccionados.forEach((checkbox) => {
            formData.append('tratamientos[]', checkbox.value);
        });

        try {
            const respuesta = await fetch('procesar/guardar_pedido.php', {
                method: 'POST',
                body: formData
            });

            const data = await respuesta.json();

            if (data.ok) {
                Swal.fire({
                    icon: 'success',
                    title: 'Pedido registrado',
                    text: data.mensaje || 'Tu pedido ha sido registrado correctamente.',
                    confirmButtonText: 'Aceptar',
                    heightAuto: false
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'No se pudo enviar el pedido',
                    text: data.mensaje || 'Ocurrió un error al guardar el pedido. Inténtalo de nuevo más tarde.',
                    confirmButtonText: 'Entendido',
                    heightAuto: false
                });
            }
            cerrarModalMedicacion();

        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'Error de conexión',
                text: 'No se pudo conectar con el servidor para guardar el pedido. Revisa tu conexión e inténtalo de nuevo.',
                confirmButtonText: 'Entendido',
                heightAuto: false
            });
        }
    }
});

