let tablaReporte;
$(document).ready(function () {
    tablaReporte = $('#reporteAsistencia').DataTable({
        // dom: '<"top d-flex justify-content-between mb-2"lB>rtip',
        dom: '<"top-controls d-flex flex-wrap justify-content-between mb-2"lB>rtip',
        pageLength: 10,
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
})