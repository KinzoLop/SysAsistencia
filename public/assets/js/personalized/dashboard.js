$(document).ready(function () {
    function decimalAHorasMin(horasDecimal) {
        const totalMin = Math.round(parseFloat(horasDecimal) * 60);
        const h = Math.floor(totalMin / 60);
        const m = totalMin % 60;
        return `${h} h ${m} min`;
    }
    function inicioSemana(fecha = new Date()) {
        const d = new Date(fecha);
        const day = d.getDay() || 7;
        d.setDate(d.getDate() - day + 1);
        return d.toISOString().slice(0, 10);
    }
    function resumenPorTrabajador(data) {
        const hoy = new Date();
        const fechaHoy = hoy.getFullYear() + '-' +
            String(hoy.getMonth() + 1).padStart(2, '0') + '-' +
            String(hoy.getDate()).padStart(2, '0');
        const inicioSemanaStr = inicioSemana();

        const resumen = {};

        data.forEach(r => {
            const dni = r.empleado_dni;
            if (!resumen[dni]) {
                resumen[dni] = { dni: dni, nombre_trabajador: r.nombre_trabajador, hoy: 0, semana: 0, mes: 0 };
            }

            const horas = parseFloat(r.horas);
            const fecha = r.fecha;

            if (fecha === fechaHoy) resumen[dni].hoy += horas;
            if (fecha >= inicioSemanaStr && fecha <= fechaHoy) resumen[dni].semana += horas;

            const f = new Date(fecha);
            const now = new Date();
            if (f.getMonth() === now.getMonth() && f.getFullYear() === now.getFullYear()) {
                resumen[dni].mes += horas;
            }
        });

        return Object.values(resumen).map(r => ({
            empleado_dni: r.dni,
            nombre_trabajador: r.nombre_trabajador,
            horas_hoy: decimalAHorasMin(r.hoy),
            horas_semana: decimalAHorasMin(r.semana),
            horas_mes: decimalAHorasMin(r.mes)
        }));
    }

    /**
     * Tabla de horas trabajadas por trabajador
    */
    const tbl_HorasTrabajador = $('#tbl_horasTrabajador').DataTable({
        dom: 't',
        ajax: {
            url: '/dashboard/getHorasTrabajadasJSON',
            dataSrc: function (json) {
                // console.log(json); Visualizar las horas trabajadas en JSON
                return resumenPorTrabajador(json.data);
            }
        },
        columns: [
            { data: 'nombre_trabajador', title: 'Trabajador' },
            { data: 'horas_hoy', title: 'Horas Hoy' },
            { data: 'horas_semana', title: 'Horas Semana' },
            { data: 'horas_mes', title: 'Horas Mes' }
        ],
        order: [[0, 'asc']], // orden por fecha
        ordering: false,
        pageLength: 15,
        // lengthMenu: [5, 10, 20, 50],
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json'
        }
    });
    setInterval(function () {
        tbl_HorasTrabajador.ajax.reload(null, false);
    }, 60000);
    /**
     * Refresco automático a la hora exacta
     */
    function refrescarEnHoraExacta() {
        const ahora = new Date();
        const min = ahora.getMinutes();
        const seg = ahora.getSeconds();
        const msHastaProximaHora = ((60 - min - 1) * 60 + (60 - seg)) * 1000;
        setTimeout(() => {
            tbl_HorasTrabajador.ajax.reload(null, false); // recarga sin resetear paginación
            setInterval(() => tbl_HorasTrabajador.ajax.reload(null, false), 3600 * 1000); // cada hora
        }, msHastaProximaHora);
    }
    refrescarEnHoraExacta();
    /**
     * Tabla de actividad de trabajadores activos hoy
     */
    const tbl_TrabajadoresActivos = $('#tbl_Activos').DataTable({
        dom: 't',
        ajax: {
            url: '/dashboard/getActivosJSON',
            dataSrc: function (json) {
                return json.data;
            }
        },
        columns: [
            { data: 'nombre_trabajador', title: 'Trabajador' },
            {
                data: null,
                title: 'Estado',
                orderable: false,
                className: 'text-center',
                render: function () {
                    return '<span class="estado-activo">Activo</span>';
                }
            },
            {
                data: 'fecha_entrada',
                title: 'Entrada',
                render: function (data) {

                    if (!data) return '';

                    const fecha = new Date(data);
                    const ahora = new Date();

                    const diffDias = Math.floor((ahora - fecha) / (1000 * 60 * 60 * 24));

                    let badgeClass = 'bg-success';
                    let textoEstado = 'Hoy';

                    if (diffDias === 1) {
                        badgeClass = 'bg-warning';
                        textoEstado = 'Ayer';
                    } else if (diffDias >= 2 && diffDias <= 3) {
                        badgeClass = 'bg-info';
                        textoEstado = '2–3 días';
                    } else if (diffDias > 3) {
                        badgeClass = 'bg-danger';
                        textoEstado = '+3 días';
                    }

                    const fechaFormateada = fecha.toLocaleString('es-PE', {
                        day: '2-digit',
                        month: '2-digit',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    });

                    return `<span class="badge ${badgeClass} tooltip-css tooltip-top">
                                ${fechaFormateada}
                                <span class="tooltip-box">
                                    Ingresó hace ${diffDias} días
                                </span>
                            </span>`;
                }
            }
        ],
        order: [[0, 'asc']],
        ordering: false,
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json'
        }
    });
    setInterval(function () {
        tbl_TrabajadoresActivos.ajax.reload(null, false);
    }, 60000);
    /**
     * Indicadores KPIs - activos, salidas, entradas, pendientes
     */
    $.getJSON('/dashboard/getActivosJSON', function (response) {
        const activos = Number(response.data.length);
        $('#kpi-activos').text(activos);

        // Ahora que ya tenemos "activos", hacemos el segundo AJAX
        $.getJSON('/dashboard/entradasSalidasJSON', function (response) {
            const entradas = Number(response.data.ingresos || 0);
            const salidas = Number(response.data.salidas || 0);
            const pendientes = Number(response.data.pendientes || 0);
            $('#kpi-entradas').text(entradas);
            $('#kpi-salidas').text(salidas);
            $('#kpi-pendientes').text(pendientes);

            // Gráfico
            const canvas = document.getElementById('chartEntradasSalidas');
            if (canvas) {
                const ctx = canvas.getContext('2d');
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Entradas', 'Salidas', 'Pendientes', 'Activos'],
                        datasets: [{
                            data: [entradas, salidas, pendientes, activos],
                            backgroundColor: ['#007bff', '#ffc107', '#dc3545', '#28a745'],
                            borderColor: ['#0056b3', '#b38600', '#a71d2a', '#1c7b2e'],
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: { font: { size: 14 }, color: '#333' }
                            },
                            tooltip: {
                                callbacks: {
                                    label: (ctx) => {
                                        const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                        const percent = ((ctx.raw / total) * 100).toFixed(1);
                                        return `${ctx.label}: ${ctx.raw} (${percent}%)`;
                                    }
                                }
                            },
                            datalabels: {
                                color: '#fff',
                                font: {
                                    weight: 'bold',
                                    size: 12
                                },
                                backgroundColor: (ctx) => ctx.dataset.backgroundColor[ctx.dataIndex],
                                borderRadius: 4,
                                padding: 4
                            }
                        },
                        // cutout: '50%',
                    },
                    plugins: [ChartDataLabels]
                });
            }
        });
    });
    /**
     * Indicadores KPIs - Horas trabajadas en la semana
     */
    let chartHorasSemana;
    let dataGlobal = [];
    $.getJSON('/dashboard/getHorasTrabajadasJSON', function (response) {
        dataGlobal = response.data;
        cargarTrabajadores(dataGlobal);
        renderChart();
    });
    function cargarTrabajadores(data) {
        const select = $('#filtrotrabajador_chathorastrabajadas');
        const trabajadores = [...new Set(data.map(d => d.empleado_dni))];

        trabajadores.forEach(dni => {
            const nombre = data.find(d => d.empleado_dni === dni).nombre_trabajador;
            select.append(`<option value="${dni}">${nombre}</option>`);
        });
    }

    $('#filtrotrabajador_chathorastrabajadas').on('change', renderChart);

    function decimalAHorasMin(decimal) {
        const totalMin = Math.round(Number(decimal) * 60);
        const h = Math.floor(totalMin / 60);
        const m = totalMin % 60;
        return `${h}h ${m}m`;
    }
    function renderChart() {
        const dni = $('#filtrotrabajador_chathorastrabajadas').val();
        const datos = dataGlobal.filter(d => d.empleado_dni == dni);

        // Obtener lunes y domingo de la semana en curso
        const hoy = new Date();
        const diaHoy = hoy.getDay() || 7; // Domingo = 7
        const lunes = new Date(hoy);
        lunes.setDate(hoy.getDate() - diaHoy + 1);
        lunes.setHours(0, 0, 0, 0);
        const domingo = new Date(lunes);
        domingo.setDate(lunes.getDate() + 6);

        // Inicializamos array de horas y labels
        const horas = Array(7).fill(0);
        const labels = [];

        for (let i = 0; i < 7; i++) {
            const dia = new Date(lunes);
            dia.setDate(lunes.getDate() + i);
            const diaStr = `${dia.getDate().toString().padStart(2, '0')}/${(dia.getMonth() + 1).toString().padStart(2, '0')}`;
            labels.push(diaStr);
        }
        // Llenar horas según la fecha
        datos.forEach(d => {
            // Convertir string a fecha local sin ajustar zona horaria
            const [y, m, day] = d.fecha.split('-').map(Number);
            const fechaRegistro = new Date(y, m - 1, day);
            if (fechaRegistro >= lunes && fechaRegistro <= domingo) {
                const diffDias = Math.floor((fechaRegistro - lunes) / (1000 * 60 * 60 * 24));
                horas[diffDias] = Number(d.horas);
            }
        });

        // Convertir a horas:minutos para tooltip
        const horasTooltip = horas.map(decimalAHorasMin);

        if (chartHorasSemana) chartHorasSemana.destroy();

        chartHorasSemana = new Chart(document.getElementById('chartHorasSemana'), {
            type: 'line',
            data: {
                labels,
                datasets: [{
                    label: 'Horas trabajadas',
                    data: horas,
                    borderColor: '#007bff',
                    backgroundColor: 'rgba(0,123,255,0.3)',
                    tension: 0.3,
                    fill: true,
                    pointRadius: 5,
                    pointBackgroundColor: '#007bff'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: true },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                // return decimalAHorasMin(context.raw);
                                const index = context.dataIndex;
                                return `Horas: ${horasTooltip[index]}`;
                            }
                        }
                    }
                },
                scales: {
                    y: { beginAtZero: true, title: { display: true, text: 'Horas' } }
                }
            }
        });
    }
});