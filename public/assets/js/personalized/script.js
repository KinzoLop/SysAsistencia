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
    async function obtenerPerfilDispositivoJSON() {

        const perfil = {
            device: {
                type: "Desconocido",
                isTouch: false,
                isMobile: false
            },
            os: {
                name: "Desconocido",
                version: "N/A",
                platform: "Desconocida"
            },
            architecture: {
                cpu: "Desconocida"
            },
            browser: {
                name: "Desconocido",
                version: "Desconocida",
                engine: "Desconocido"
            },
            screen: {
                width: screen.width,
                height: screen.height,
                pixelRatio: window.devicePixelRatio
            },
            hardware: {
                memoryGB: navigator.deviceMemory ?? "N/A",
                cpuCores: navigator.hardwareConcurrency ?? "N/A"
            },
            network: {
                type:
                    navigator.connection?.effectiveType ??
                    navigator.mozConnection?.effectiveType ??
                    navigator.webkitConnection?.effectiveType ??
                    "unknown"
            },
            locale: {
                language: navigator.language,
                timezone: Intl.DateTimeFormat().resolvedOptions().timeZone
            },
            capabilities: {
                cookiesEnabled: navigator.cookieEnabled,
                javaEnabled: navigator.javaEnabled?.() ?? false
            },
            source: {
                clientHints: false,
                userAgentFallback: true
            }
        };

        // 🧠 Señales base
        perfil.device.isTouch =
            navigator.maxTouchPoints > 0 || 'ontouchstart' in window;

        // 🟢 Client Hints
        if (navigator.userAgentData?.getHighEntropyValues) {

            const ch = await navigator.userAgentData.getHighEntropyValues([
                "mobile",
                "platform",
                "platformVersion",
                "architecture",
                "bitness",
                "fullVersionList"
            ]);

            perfil.source.clientHints = true;
            perfil.source.userAgentFallback = false;

            // OS + plataforma
            perfil.os.name = ch.platform;
            perfil.os.platform = ch.platform;

            if (ch.platform === "Windows") {
                const v = parseFloat(ch.platformVersion);
                perfil.os.version = v >= 13 ? "11" : "10";
            }

            // Arquitectura
            if (ch.architecture === "x86") {
                perfil.architecture.cpu =
                    ch.bitness === "64" ? "x64" : "x86";
            } else {
                perfil.architecture.cpu = ch.architecture.toUpperCase();
            }

            // Navegador
            const browser = ch.fullVersionList.find(b => b.brand !== "Chromium");

            perfil.browser.name = browser?.brand ?? "Chromium";
            perfil.browser.version = browser?.version ?? "N/A";
            perfil.browser.engine =
                perfil.browser.name.includes("Chrome") ||
                    perfil.browser.name.includes("Edge")
                    ? "Chromium"
                    : "Other";

            // Tipo de dispositivo
            const anchoMin = Math.min(screen.width, screen.height);

            if (ch.mobile) {
                perfil.device.type = "Smartphone";
                perfil.device.isMobile = true;
            } else if (!ch.mobile && perfil.device.isTouch && anchoMin <= 1024) {
                perfil.device.type = "Tablet";
            } else if (!ch.mobile && perfil.device.isTouch) {
                perfil.device.type = "Desktop táctil";
            } else {
                perfil.device.type = "Desktop";
            }

        }
        // 🔴 Fallback User-Agent
        else {

            const ua = navigator.userAgent;

            // OS
            if (/Windows NT/.test(ua)) perfil.os.name = "Windows";
            else if (/Mac OS X/.test(ua)) perfil.os.name = "macOS";
            else if (/Linux/.test(ua)) perfil.os.name = "Linux";
            else if (/Android/.test(ua)) perfil.os.name = "Android";
            else if (/iPhone|iPad/.test(ua)) perfil.os.name = "iOS";

            perfil.os.platform = navigator.platform;

            // Arquitectura
            if (/arm|aarch64/i.test(ua)) perfil.architecture.cpu = "ARM64";
            else if (/WOW64|Win64|x64|amd64/.test(ua)) perfil.architecture.cpu = "x64";
            else perfil.architecture.cpu = "x86";

            // Navegador + versión
            if (/Chrome/.test(ua) && !/Edg/.test(ua)) perfil.browser.name = "Chrome";
            else if (/Edg/.test(ua)) perfil.browser.name = "Edge";
            else if (/Firefox/.test(ua)) perfil.browser.name = "Firefox";
            else if (/Safari/.test(ua) && !/Chrome/.test(ua)) perfil.browser.name = "Safari";

            perfil.browser.version =
                ua.match(/(Chrome|Edg|Firefox|Version)\/([\d.]+)/)?.[2] ?? "N/A";

            perfil.browser.engine =
                perfil.browser.name === "Firefox"
                    ? "Gecko"
                    : perfil.browser.name === "Safari"
                        ? "WebKit"
                        : "Chromium";

            // Tipo de dispositivo
            const anchoMin = Math.min(screen.width, screen.height);

            if (/Mobi|Android/i.test(ua)) {
                perfil.device.type = "Smartphone";
                perfil.device.isMobile = true;
            } else if (perfil.device.isTouch && anchoMin <= 1024) {
                perfil.device.type = "Tablet";
            } else {
                perfil.device.type = "Desktop";
            }
        }
        // console.log("Perfil de dispositivo (JSON):", perfil);
        return perfil;
    }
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
        let deviceProfile;

        try {
            // 📍 Ubicación
            ubicacion = await obtenerUbicacion();
            // 🧠 Perfil del dispositivo
            deviceProfile = await obtenerPerfilDispositivoJSON();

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
                dispositivo_origen: deviceProfile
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