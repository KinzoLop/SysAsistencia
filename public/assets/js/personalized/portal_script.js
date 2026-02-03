// let tablaReporte;
$(document).ready(function () {
    tablaReporte = $('#reporteAsistencia').DataTable({
        dom: '<"top-controls d-flex flex-wrap justify-content-between mb-2"lB>' +
            '<"export-info text-end mb-2">rtip',
        pageLength: 20,
        lengthMenu: [10, 20, 50, 100],
        order: [[2, 'asc']],
        buttons: [
            {
                extend: 'excelHtml5',
                text: '📊 Excel',
                className: 'btn btn-outline-secondary',
                exportOptions: { columns: [0, 1, 2, 3] }
            },
            {
                extend: 'pdfHtml5',
                text: '📄 PDF',
                className: 'btn btn-outline-secondary',
                exportOptions: { columns: [0, 1, 2, 3] }
            },
            {
                extend: 'print',
                text: '🖨️ Imprimir',
                className: 'btn btn-outline-secondary',
                exportOptions: { columns: [0, 1, 2, 3] }
            }
        ],
        initComplete: function () {
            $('.export-info').html(
                '<span class="badge bg-warning text-dark">' +
                'ℹ️ La exportación con los botones <b>"Excel", "PDF", "Imprimir"</b> incluyen solo datos. (sin firmas)</small>'
            );
        },
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json'
        }
    });

    const filtrosAsistencia = {
        nombre: '',
        area: '',
        evento: '',
        fecha: ''
    };

    $('#asistencia_nombre').on('keyup', function () {
        filtrosAsistencia.nombre = this.value.toLowerCase();
        tablaReporte.draw();
    });

    $('#asistencia_area').on('change', function () {
        filtrosAsistencia.area = this.value;
        tablaReporte.draw();
    });

    $('#asistencia_evento').on('change', function () {
        filtrosAsistencia.evento = this.value;
        tablaReporte.draw();
    });

    $('#asistencia_fecha').on('change', function () {
        filtrosAsistencia.fecha = this.value;
        tablaReporte.draw();
    });

    function filtroAsistencia(data) {
        const nombre = (data[0] || '').toLowerCase();
        const area = data[1] || '';
        const fecha = data[2] || '';
        const evento = data[3] || '';

        if (filtrosAsistencia.nombre && !nombre.includes(filtrosAsistencia.nombre)) return false;
        if (filtrosAsistencia.area && area !== filtrosAsistencia.area) return false;
        if (filtrosAsistencia.evento && evento !== filtrosAsistencia.evento) return false;

        if (filtrosAsistencia.fecha && fecha) {
            const fechaTabla = fecha.split(',')[0].split('/').reverse().join('-');
            if (fechaTabla !== filtrosAsistencia.fecha) return false;
        }

        return true;
    }

    $.fn.dataTable.ext.search.push(function (settings, data) {

        if (settings.nTable.id === 'reporteAsistencia') {
            return filtroAsistencia(data);
        }

        return true; // TODAS las demás tablas
    });

    $('#btnLimpiarFiltros').on('click', function () {

        filtrosAsistencia.nombre = '';
        filtrosAsistencia.area = '';
        filtrosAsistencia.evento = '';
        filtrosAsistencia.fecha = '';

        $('#asistencia_nombre, #asistencia_area, #asistencia_evento, #asistencia_fecha')
            .val('');

        tablaReporte.search('').page('first').draw();
    });

    document.querySelectorAll('.btn-ver-mapa').forEach(button => {
        button.addEventListener('click', (event) => {
            const lat = parseFloat(event.target.getAttribute('data-lat'));
            const lon = parseFloat(event.target.getAttribute('data-lon'));

            const dataInfo = event.target.getAttribute('data-info');

            // Limpiar los elementos previos
            const mapElement = document.getElementById('map');
            const mapLinkElement = document.getElementById('map_link');
            const deviceInfoElement = document.getElementById('device-info');
            mapElement.innerHTML = '';
            mapLinkElement.innerHTML = '';
            deviceInfoElement.innerHTML = '';
            // const offcanvas = new bootstrap.Offcanvas(document.getElementById('offcanvasBottom'));
            // offcanvas.show();

            // Validar y obtener el mapa si las coordenadas son válidas
            const mapImage = getMapImage(lat, lon);
            if (!mapImage) {
                deviceInfoElement.innerHTML = `<p><strong>Error:</strong> Las coordenadas no son válidas.</p>`;
                return; // No continuar si hay un error con las coordenadas
            }

            // Agregar el mapa
            mapElement.appendChild(mapImage);

            // Validar y agregar el enlace de Google Maps
            const mapLink = getMapLink(lat, lon);
            mapLinkElement.appendChild(mapLink); // Colocarlo en el div adecuado

            // Validar y mostrar los datos del dispositivo
            const deviceInfo = getDeviceInfo(dataInfo);
            if (!deviceInfo) {
                deviceInfoElement.innerHTML = `<p><strong>Error:</strong> No se pudieron cargar los datos del dispositivo.</p>`;
                return;
            }

            // Mostrar la información del dispositivo
            displayDeviceInfo(deviceInfo, deviceInfoElement);
        });
    });

    // Función para obtener la imagen del mapa
    function getMapImage(lat, lon) {
        if (isNaN(lat) || isNaN(lon)) return null;

        const googleMapsEmbedUrl = `https://www.google.com/maps/api/staticmap?center=${lat},${lon}&zoom=15&size=300x300&markers=color:red|${lat},${lon}&key=AIzaSyAhZs_i8zknrim8wJ7sT7e9Xt-TjrOj3z0`;

        const img = document.createElement('img');
        img.src = googleMapsEmbedUrl;
        img.width = '350';
        img.height = '300';
        img.frameborder = '0';
        img.style.border = '1';
        img.allowfullscreen = '';
        return img;
    }

    // Función para obtener el enlace a Google Maps
    function getMapLink(lat, lon) {
        const mapLink = document.createElement('a');
        mapLink.href = `https://www.google.com/maps?q=${lat},${lon}`;
        mapLink.target = "_blank";  // Abrir en nueva pestaña
        mapLink.className = "btn btn-outline-primary mt-2";  // Estilo para el enlace
        mapLink.textContent = "Ver en Google Maps";  // Texto del enlace
        return mapLink;
    }

    // Función para obtener la información del dispositivo
    function getDeviceInfo(dataInfo) {
        if (!dataInfo) return null;

        try {
            return JSON.parse(dataInfo); // Parsear a JSON
        } catch (e) {
            return null;
        }
    }

    // Función para mostrar la información del dispositivo
    function displayDeviceInfo(deviceInfo, deviceInfoElement) {
        deviceInfoElement.innerHTML = `
        <h5>Información del dispositivo</h5>
        <ul>
            <li><strong>Tipo de dispositivo:</strong> ${deviceInfo.device.type}</li>
            <li><strong>Touch:</strong> ${deviceInfo.device.istouch ? 'Sí' : 'No'}</li>
            <li><strong>Móvil:</strong> ${deviceInfo.device.ismobile ? 'Sí' : 'No'}</li>
            <li><strong>Sistema operativo:</strong> ${deviceInfo.os.name} (${deviceInfo.os.version})</li>
            <li><strong>Plataforma:</strong> ${deviceInfo.os.platform}</li>
            <li><strong>Arquitectura del CPU:</strong> ${deviceInfo.architecture.cpu || 'Desconocido'}</li>
            <li><strong>Navegador:</strong> ${deviceInfo.browser.name} (${deviceInfo.browser.version})</li>
            <li><strong>Motor del navegador:</strong> ${deviceInfo.browser.engine}</li>
            <li><strong>Ancho de pantalla:</strong> ${deviceInfo.screen.width} px</li>
            <li><strong>Alto de pantalla:</strong> ${deviceInfo.screen.height} px</li>
            <li><strong>Relación de píxeles:</strong> ${deviceInfo.screen.pixelratio}</li>
            <li><strong>Tipo de red:</strong> ${deviceInfo.network.type}</li>
        </ul>
    `;
    }

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-editar');
        if (!btn) return;
        console.log(btn.dataset)
        document.getElementById('editEmpleado_dni').value = btn.dataset.dni;
        document.getElementById('editEmpleado_nombre').value = btn.dataset.nombre;
        document.getElementById('editEmpleado_email').value = btn.dataset.email !== "" ? btn.dataset.email : "";
        document.getElementById('editEmpleado_telef').value = btn.dataset.telefono !== "" ? btn.dataset.telefono : "";
        document.getElementById('editEmpleado_area').value = btn.dataset.area;
    });
    /**
     * Alertas
     */
    // Alerta Empelado
    const alertaE = document.getElementById('alertaEmpleado');
    if (alertaE) {
        const tipo = alertaE.getAttribute('data-tipo');
        const mensaje = alertaE.getAttribute('data-mensaje');
        if (mensaje && mensaje.trim() !== "" && tipo && tipo.trim() !== "") {
            Swal.fire({
                position: "top-end",
                icon: tipo,
                title: mensaje,
                showConfirmButton: false,
                timer: 2500,
                timerProgressBar: true,
                toast: true,
                didOpen: (toast) => {
                    const container = toast.closest('.swal2-container');
                    if (container) {
                        container.style.zIndex = '20000';
                    }
                }
            });
            alertaE.setAttribute('data-tipo', '');
            alertaE.setAttribute('data-mensaje', '');
        }
    }
    // Alerta Asistencia
    const alertaA = document.getElementById('alertaAsistencia');
    if (alertaA) {
        const tipo = alertaA.getAttribute('data-tipo');
        const mensaje = alertaA.getAttribute('data-mensaje');
        if (mensaje && mensaje.trim() !== "" && tipo && tipo.trim() !== "") {
            Swal.fire({
                position: "top-end",
                icon: tipo,
                title: mensaje,
                showConfirmButton: false,
                timer: 2500,
                timerProgressBar: true,
                toast: true,
                didOpen: (toast) => {
                    const container = toast.closest('.swal2-container');
                    if (container) {
                        container.style.zIndex = '20000';
                    }
                }
            });
            alertaA.setAttribute('data-tipo', '');
            alertaA.setAttribute('data-mensaje', '');
        }
    }
})
