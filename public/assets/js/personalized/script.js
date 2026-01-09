$(document).ready(function () {
    btnEntrada = document.getElementById('btn_entrada');
    spanEntrada = document.getElementById('span_entrada');
    btnSalida = document.getElementById('btn_salida');
    spanSalida = document.getElementById('span_salida');
    btnLimpiarFirma = document.getElementById('btn_limpiarFirma');
    const canvas = document.getElementById('signature-pad');

    function actualizarHora() {
        const ahora = new Date();
        const opciones = {
            timeZone: 'America/Lima',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        };
        const hora = new Intl.DateTimeFormat('es-PE', opciones).format(ahora);
        document.getElementById('hora').innerText = hora;
    }
    actualizarHora();
    setInterval(actualizarHora, 1000);

    async function registrarAsistencia(tipo) {
        let firma = null;

        if (tipo === 'salida') {
            firma = obtenerFirmaBase64();
            if (!firma) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Firma requerida',
                    text: 'Debe firmar dentro del recuadro para poder registrar su salida.',
                }).then(() => {
                    canvas.classList.add('border-danger');
                    canvas.scrollIntoView({ behavior: 'smooth' });
                });
                return;
            }
        }

        // ?? Mostrar cargando
        Swal.fire({
            title: 'Registrando asistencia',
            text: 'Obteniendo ubicación...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        let ubicacion;

        try {
            ubicacion = await obtenerUbicacion();
        } catch (err) {
            Swal.fire({
                icon: 'error',
                title: 'Ubicación requerida',
                html: `
                    <p>${err}</p>
                    <p>Por favor, revisa los permisos de ubicación y asegúrate de que el GPS esté encendido.</p>
                    <p>Si el problema persiste, puedes intentar nuevamente.</p>
                `,
                showCancelButton: true,
                confirmButtonText: 'Reintentar',
                cancelButtonText: 'Cerrar',
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    // Reintentar obtener la ubicación
                    registrarAsistencia(tipo);
                }
            });
            return;
        }

        fetch('registrar', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                tipo: tipo,
                firma: firma,
                lat: ubicacion.lat,
                lon: ubicacion.lon,
                accuracy: ubicacion.accuracy,
            })
        })
            .then(res => res.json())
            .then(data => {
                console.log(data);
                if (!data.ok) {
                    alert(data.mensaje);
                    return;
                }
                if (data.tipo === 'entrada') {
                    btnEntrada.disabled = true;
                    btnSalida.disabled = false;
                    spanEntrada.innerText = data.fecha_hora;

                    Swal.fire({
                        icon: 'success',
                        title: 'Entrada registrada',
                        text: `Hora de entrada: ${data.hora}`,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                }
                if (data.tipo === 'salida' && data.cerrar_sesion) {
                    btnSalida.disabled = true;
                    spanSalida.innerText = data.fecha_hora;

                    canvas.classList.add('firma-bloqueada');
                    btnLimpiarFirma.disabled = true;

                    Swal.fire({
                        icon: 'success',
                        title: 'Asistencia completada',
                        text: `Su salida fue registrada correctamnte. Hora de salida: ${data.hora}`,
                        confirmButtonText: 'Cerrar sesión',
                        allowOutsideClick: false
                    }).then(() => {
                        window.location.href = 'logout';
                    });
                }
            })
            .catch(() => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error al registrar asistencia'
                });
            });
    }
    btnEntrada?.addEventListener('click', () => registrarAsistencia('entrada'));
    btnSalida?.addEventListener('click', () => registrarAsistencia('salida'));

    // const canvas = document.getElementById('signature-pad');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    let dibujando = false;

    /* ===== Ajuste retina ===== */
    function resizeCanvas() {
        const ratio = Math.max(window.devicePixelRatio || 1, 1);
        canvas.width = canvas.offsetWidth * ratio;
        canvas.height = canvas.offsetHeight * ratio;
        ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
        ctx.lineWidth = 2;
        ctx.lineCap = 'round';
    }
    resizeCanvas();

    /* ===== Mouse ===== */
    canvas.addEventListener('mousedown', e => {
        dibujando = true;
        ctx.beginPath();
        ctx.moveTo(e.offsetX, e.offsetY);
    });
    canvas.addEventListener('mousemove', e => {
        if (!dibujando) return;
        ctx.lineTo(e.offsetX, e.offsetY);
        ctx.stroke();
    });
    canvas.addEventListener('mouseup', () => dibujando = false);
    canvas.addEventListener('mouseleave', () => dibujando = false);

    /* ===== Touch ===== */
    canvas.addEventListener('touchstart', e => {
        e.preventDefault();
        dibujando = true;
        const t = e.touches[0];
        const r = canvas.getBoundingClientRect();
        ctx.beginPath();
        ctx.moveTo(t.clientX - r.left, t.clientY - r.top);
    });
    canvas.addEventListener('touchmove', e => {
        e.preventDefault();
        if (!dibujando) return;
        const t = e.touches[0];
        const r = canvas.getBoundingClientRect();
        ctx.lineTo(t.clientX - r.left, t.clientY - r.top);
        ctx.stroke();
    });
    canvas.addEventListener('touchend', () => dibujando = false);

    /* ===== Helpers ===== */
    function canvasVacio() {
        const blank = document.createElement('canvas');
        blank.width = canvas.width;
        blank.height = canvas.height;
        return canvas.toDataURL() === blank.toDataURL();
    }

    window.limpiarFirma = function () {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
    };

    function obtenerFirmaBase64() {
        if (canvasVacio()) {
            // alert('Debe firmar antes de registrar la salida');
            return null;
        }
        return canvas.toDataURL('image/png');
    }
    // function registrarSalida() {
    //     const firma = obtenerFirmaBase64();
    //     if (!firma) return;

    //     fetch('registrar-salida', {
    //         method: 'POST',
    //         headers: { 'Content-Type': 'application/json' },
    //         body: JSON.stringify({ firma })
    //     })
    //         .then(r => r.json())
    //         .then(resp => {
    //             if (resp.ok) {
    //                 alert('Salida registrada');
    //                 location.reload();
    //             } else {
    //                 alert(resp.error);
    //             }
    //         });
    // }
});