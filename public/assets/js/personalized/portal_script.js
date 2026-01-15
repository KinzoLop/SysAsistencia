let tablaReporte;
$(document).ready(function () {
    tablaReporte = $('#reporteAsistencia').DataTable({
        // dom: '<"top d-flex justify-content-between mb-2"lB>rtip',
        dom: '<"top-controls d-flex flex-wrap justify-content-between mb-2"lB>rtip',
        pageLength: 20,
        lengthMenu: [10, 20, 50, 100],
        order: [
            [2, 'asc']
        ],
        stateSave: true,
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
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json'
        }
    });
    $.fn.dataTable.ext.search = $.fn.dataTable.ext.search.filter(
        fn => !fn.name || fn.name !== 'filtroPersonalizado'
    );
    $.fn.dataTable.ext.search.push(function filtroPersonalizado(settings, data) {

        // Columnas (según tu tabla)
        const nombre = data[0].toLowerCase();
        const area = data[1];
        const fecha = data[2]; // dd/mm/yyyy, hh:mm
        const evento = data[3];

        // Inputs
        const filtroNombre = $('#asistencia_nombre').val().toLowerCase();
        const filtroArea = $('#asistencia_area').val();
        const filtroEvento = $('#asistencia_evento').val();
        const filtroFecha = $('#asistencia_fecha').val(); // yyyy-mm-dd

        /* ===== Nombre ===== */
        if (filtroNombre && !nombre.includes(filtroNombre)) return false;
        /* ===== Área ===== */
        if (filtroArea && area !== filtroArea) return false;
        /* ===== Evento ===== */
        if (filtroEvento && evento !== filtroEvento) return false;
        /* ===== Fecha ===== */
        if (filtroFecha) {
            const fTabla = fecha.split(',')[0].split('/').reverse().join('-');
            if (fTabla !== filtroFecha) return false;
        }
        return true; // pasa todos los filtros
    });
    $('#asistencia_nombre, #asistencia_area, #asistencia_evento, #asistencia_fecha')
        .on('keyup change', function () {
            tablaReporte.draw();
        });
    $('#btnLimpiarFiltros').on('click', function () {
        $('#asistencia_nombre').val('');
        $('#asistencia_area').val('');
        $('#asistencia_evento').val('');
        $('#asistencia_fecha').val('');
        tablaReporte.search('');
        tablaReporte.page('first').draw('page');
    });
    document.querySelectorAll('.btn-ver-mapa').forEach(button => {
        button.addEventListener('click', (event) => {
            const lat = parseFloat(event.target.getAttribute('data-lat'));
            const lon = parseFloat(event.target.getAttribute('data-lon'));

            // const offcanvas = new bootstrap.Offcanvas(document.getElementById('offcanvasBottom'));
            // offcanvas.show();

            // Generar la URL de Google Maps Embed para el mapa interactivo
            const googleMapsEmbedUrl = `https://www.google.com/maps/embed/v1/place?key=AIzaSyAhZs_i8zknrim8wJ7sT7e9Xt-TjrOj3z0&q=${lat},${lon}&zoom=15`;

            // Crear el iframe y añadirlo al offcanvas
            const mapElement = document.getElementById('map');
            mapElement.innerHTML = `
            <iframe 
                src="${googleMapsEmbedUrl}" 
                width="100%" 
                height="300" 
                frameborder="0" 
                style="border:0;" 
                allowfullscreen=""
            ></iframe>
        `;
        });
    });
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