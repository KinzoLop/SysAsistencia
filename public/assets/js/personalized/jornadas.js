$(document).ready(function () {
    function formatearFechaHora(fechaStr) {
        if (!fechaStr) return '-';
        const fecha = new Date(fechaStr.replace(' ', 'T'));
        const dia = String(fecha.getDate()).padStart(2, '0');
        const mes = String(fecha.getMonth() + 1).padStart(2, '0');
        const anio = fecha.getFullYear();

        let horas = fecha.getHours();
        const minutos = String(fecha.getMinutes()).padStart(2, '0');
        const ampm = horas >= 12 ? 'PM' : 'AM';

        horas = horas % 12;
        horas = horas ? horas : 12; // 0 → 12

        return `${dia}-${mes}-${anio} ${horas}:${minutos} ${ampm}`;
    }
    function formatearPeriodo(periodo) {
        if (!periodo) return '';
        const [anio, mes] = periodo.split('-');
        const meses = [
            'Enero', 'Febrero', 'Marzo', 'Abril',
            'Mayo', 'Junio', 'Julio', 'Agosto',
            'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
        ];
        return `${meses[parseInt(mes) - 1]} ${anio}`;
    }
    function calcularMinutosTotales(data) {
        let total = 0;

        data.forEach(row => {
            if (row.salida) {
                const inicio = new Date(row.entrada);
                const fin = new Date(row.salida);
                total += Math.round((fin - inicio) / 60000);
            }
        });

        return total;
    }
    function limpiarNombreArchivo(texto) {
        return texto
            .normalize("NFD").replace(/[\u0300-\u036f]/g, "")
            .replace(/\s+/g, "_")
            .replace(/[^\w\-]/g, "");
    }
    const tbl_jornada = $('#tbl_jornadasTrabajadas').DataTable({
        // dom: 'Bt',
        dom:
            "<'row mb-3'<'col-md-6'><'col-md-6 text-end fila-boton-align'B>>" +
            "rt",
        processing: true,
        deferLoading: 0, // 👈 evita carga automática
        ajax: {
            url: '/jornadas/getJornadasPeriodoJSON',
            type: 'POST',
            data: function (d) {
                d.dni = $('#jornada_dni').val();
                d.periodo = $('#jornada_periodo').val();
            },
            error: function (xhr) {
                console.error('❌ AJAX error:', xhr.status);
                Swal.fire({
                    icon: 'error',
                    title: 'Error al cargar datos',
                    text: 'No se pudieron obtener las jornadas'
                });
                tbl_jornada.clear().draw();
            }
        },
        columns: [
            {
                data: null,
                render: function (data, type, row, meta) {
                    return meta.row + 1; // 1, 2, 3...
                }
            },
            {
                data: 'entrada',
                render: function (data) {
                    return formatearFechaHora(data);
                }
            },
            {
                data: 'salida',
                render: function (data) {
                    return formatearFechaHora(data);
                }
            },
            {
                data: null,
                render: function (row) {
                    if (!row.salida) return '-';

                    const inicio = new Date(row.entrada);
                    const fin = new Date(row.salida);
                    const min = Math.round((fin - inicio) / 60000);

                    return `${Math.floor(min / 60)}h ${min % 60}m`;
                }
            }
        ],
        buttons: [
            {
                extend: 'excelHtml5',
                text: 'Exportar Excel',
                filename: function () {
                    const nombre = $('#jornada_dni option:selected').text();
                    const periodo = $('#jornada_periodo').val();
                    return `Jornadas_${limpiarNombreArchivo(nombre)}_${periodo}`;
                },
                title: function () {
                    const nombre = $('#jornada_dni option:selected').text();
                    return `Reporte de Jornadas - ${nombre}`;
                },
                customizeData: function (data) {
                    const json = tbl_jornada.ajax.json().data;
                    const totalMin = calcularMinutosTotales(json);
                    const horas = Math.floor(totalMin / 60);
                    const minutos = totalMin % 60;
                    data.body.push([
                        '',
                        '',
                        'Total horas trabajadas:',
                        `${horas}h ${minutos}m`
                    ]);
                }
            },
            {
                extend: 'pdfHtml5',
                text: 'Exportar PDF',
                filename: function () {
                    const nombre = $('#jornada_dni option:selected').text();
                    const periodo = $('#jornada_periodo').val();
                    return `Jornadas_${limpiarNombreArchivo(nombre)}_${periodo}`;
                },
                title: function () {
                    const nombre = $('#jornada_dni option:selected').text();
                    return `Reporte de Jornadas - ${nombre}`;
                },
                customize: function (doc) {
                    const json = tbl_jornada.ajax.json().data;
                    const totalMin = calcularMinutosTotales(json);
                    const horas = Math.floor(totalMin / 60);
                    const minutos = totalMin % 60;
                    doc.content.push({
                        text: `\nTotal horas trabajadas: ${horas}h ${minutos}m`,
                        bold: true,
                        margin: [0, 20, 0, 0]
                    });
                }
            }
        ],
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json'
        }
    });
    function cargarTablaConFiltros() {
        const dni = $('#jornada_dni').val();
        const periodo = $('#jornada_periodo').val();

        if (!dni || !periodo) {
            tbl_jornada.clear().draw();
            return;
        }

        // 🔥 AQUÍ recién se dispara el AJAX
        tbl_jornada.ajax.reload();
    }
    $('#jornada_dni, #jornada_periodo').on('change', cargarTablaConFiltros);
    tbl_jornada.on('preXhr.dt', function (e, settings, data) {
        console.log('➡️ Enviando:', data);
    });

    const jornadaBtnLimpiar = $('#jornada_btnLimpiarFiltros');
    if (jornadaBtnLimpiar.length) {
        jornadaBtnLimpiar.on('click', function () {
            $('#jornada_dni').val('');
            $('#jornada_periodo').val('');
            if (typeof tbl_jornada !== 'undefined') {
                tbl_jornada.clear().draw();
            }
        });
    }
});
