<?= $this->extend('Layout/LayoutAdmin') ?>
<?php
function alertaAsistencia()
{
    $alerta = session()->get('alerta');
    return $alerta ? $alerta : ['tipo' => '', 'mensaje' => ''];
}
?>
<?= $this->section('contenido') ?>
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Historial /</span> Asistencia</h4>
<div class="card" id="alertaAsistencia" data-tipo="<?= alertaAsistencia()['tipo'] ?>" data-mensaje="<?= alertaAsistencia()['mensaje'] ?>">
    <div class="card-header">
        <h5>Filtros de búsqueda</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <form action="<?= empresa_url('asistencia/exportar') ?>" method="get">
                    <div class="row g-3">
                        <div class="col-12 col-sm-6 col-lg-4">
                            <label for="asistencia_nombre" class="form-label">Nombre de trabajador:</label>
                            <input class="form-control" list="datalistOptions" id="asistencia_nombre" placeholder="Escriba para buscar...">
                            <datalist id="datalistOptions">
                                <?php foreach ($empleados as $empleado): ?>
                                    <option value="<?= $empleado['nombre_completo'] ?>"></option>
                                <?php endforeach; ?>
                            </datalist>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-4">
                            <label for="asistencia_area" class="form-label">Área:</label>
                            <select id="asistencia_area" class="form-select">
                                <option value="">-- Seleccionar --</option>
                                <?php foreach ($areas as $area): ?>
                                    <option value="<?= $area['nombre'] ?>">
                                        <?= $area['nombre'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-4">
                            <label for="asistencia_evento" class="form-label">Evento:</label>
                            <select id="asistencia_evento" class="form-select">
                                <option value="">-- Seleccionar --</option>
                                <option value="entrada">Entrada</option>
                                <option value="salida">Salida</option>
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-4">
                            <label for="asistencia_fecha" class="form-label">Fecha:</label>
                            <input class="form-control" type="date" value="" id="asistencia_fecha">
                        </div>
                        <div class="col-12 col-sm-6 col-lg-4 d-flex align-items-end">
                            <button type="button" id="btnLimpiarFiltros" class="btn btn-outline-danger w-100">
                                <i class="bx bx-x-circle me-1"></i> Limpiar filtros
                            </button>
                        </div>
                        <!--
                        <div class="btn-group col-12 col-sm-6 col-lg-4 d-flex align-items-end">
                            <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                📊 Exportar ( .xlsx )
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" data-popper-placement="bottom-end" style="position: absolute; inset: 0px 0px auto auto; margin: 0px; transform: translate(0px, 41px);padding: 0 !important;">
                                <li>
                                    <a href="<?= empresa_url('asistencia/exportar') ?>" class="dropdown-item btn btn-outline-primary">
                                        Reporte general
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= empresa_url('asistencia/exportarMesActual') ?>" class="dropdown-item btn btn-outline-primary">
                                        Reporte mensual
                                    </a>
                                </li>
                            </ul>
                        </div>
                        -->
                        <div class="col-12 col-sm-6 col-lg-4 d-flex align-items-end">
                            <button class="btn btn-outline-primary w-100" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExport" aria-controls="offcanvasStart">
                                📊 Exportar (xlsx) <i class='bx bx-arrow-from-right'></i>
                            </button>
                            <div class="offcanvas offcanvas-start <?= session()->get('alerta.mensaje') ? "show" : "" ?>" tabindex="-1" id="offcanvasExport" aria-labelledby="offcanvasStartLabel" style="visibility: hidden;" aria-hidden="true">
                                <div class="offcanvas-header">
                                    <h4 id="offcanvasStartLabel" class="offcanvas-title">Panel de exportación</h4>
                                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                                </div>
                                <div class="offcanvas-body my-auto mx-0 flex-grow-0" style="display: flex; height: 100%; flex-direction: column; justify-content: space-evenly">
                                    <div class="card" style="box-shadow: none;">
                                        <div class="card-body px-0">
                                            <h5 class="card-title">Reporte por trabajador (mes actual)</h5>
                                            <div class="mt-3">
                                                <label for="trabajadorSelect1">Trabajador</label>
                                                <select id="trabajadorSelect1" class="form-select w-100">
                                                    <option value="" hidden selected>-- Seleccionar --</option>
                                                    <option value="all">Todos</option>
                                                    <?php foreach ($empleadosExport as $empleadoE): ?>
                                                        <option value="<?= $empleadoE['dni'] ?>"><?= $empleadoE['nombre_completo'] ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="mt-3">
                                                <a id="btnDescargar1" href="#" class="btn btn-outline-primary w-100 disabled">
                                                    Descargar
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <script>
                                        (() => {
                                            const select1 = document.getElementById('trabajadorSelect1');
                                            const btn1 = document.getElementById('btnDescargar1');
                                            select1.addEventListener('change', function() {
                                                const dni = this.value;
                                                if (dni) {
                                                    if (dni === 'all') {
                                                        btn1.href = '/asistencia/exportarMesActual';
                                                    } else {
                                                        btn1.href = `/asistencia/exportarDNImes/${dni}`;
                                                    }
                                                    btn1.classList.remove('disabled');
                                                    btn1.style.pointerEvents = 'auto';
                                                } else {
                                                    resetear();
                                                }
                                            });

                                            btn1.addEventListener('click', function() {
                                                if (btn1.classList.contains('disabled')) return;

                                                // Espera corta para permitir que inicie la descarga
                                                setTimeout(() => {
                                                    resetear();
                                                }, 500);
                                            });

                                            function resetear() {
                                                btn1.href = '#';
                                                btn1.classList.add('disabled');
                                                btn1.style.pointerEvents = 'none';

                                                select1.value = ''; // valor por defecto
                                            }
                                        })();
                                    </script>
                                    <hr>
                                    <div class="card" style="box-shadow: none;">
                                        <div class="card-body px-0">
                                            <h5 class="card-title">Reporte mensual por trabajador</h5>
                                            <div class="mt-3">
                                                <label for="trabajadorSelect2">Trabajador</label>
                                                <select id="trabajadorSelect2" class="form-select w-100">
                                                    <option value="" hidden selected>-- Seleccionar --</option>
                                                    <!-- <option value="all">Todos</option> -->
                                                    <?php foreach ($empleadosExport as $empleadoE): ?>
                                                        <option value="<?= $empleadoE['dni'] ?>"><?= $empleadoE['nombre_completo'] ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="mt-3">
                                                <label for="mes_anio1">Mes y año</label>
                                                <input type="month" name="mes_anio1" id="mes_anio1" class="form-control" min="2026-01" disabled>
                                            </div>
                                            <div class="mt-3">
                                                <a id="btnDescargar2" href="#" class="btn btn-outline-primary w-100 disabled">
                                                    Descargar
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <script>
                                        (() => {
                                            const select2 = document.getElementById('trabajadorSelect2');
                                            const btn2 = document.getElementById('btnDescargar2');
                                            const anio_mes1 = document.getElementById('mes_anio1');

                                            let dni = '';
                                            let anio_mes = '';

                                            select2.addEventListener('change', () => {
                                                anio_mes1.disabled = !select2.value;
                                                actualizarBtn();
                                            });

                                            anio_mes1.addEventListener('change', () => {
                                                actualizarBtn();
                                            });

                                            function actualizarBtn() {
                                                dni = select2.value;
                                                anio_mes = anio_mes1.value;

                                                if (dni && anio_mes) {
                                                    btn2.href = `/asistencia/exportarDNIAnioMes/${dni}/${anio_mes}`;
                                                    btn2.classList.remove('disabled');
                                                    btn2.style.pointerEvents = 'auto';
                                                } else {
                                                    resetearBtn();
                                                }
                                            }

                                            btn2.addEventListener('click', (e) => {
                                                if (!dni || !anio_mes) {
                                                    console.log(`Faltan parámetros → DNI: ${dni}, Fecha: ${anio_mes}`);
                                                    e.preventDefault();
                                                    return;
                                                }

                                                setTimeout(resetearTodo, 500);
                                            });

                                            function resetearBtn() {
                                                btn2.href = '#';
                                                btn2.classList.add('disabled');
                                                btn2.style.pointerEvents = 'none';
                                            }

                                            function resetearTodo() {
                                                resetearBtn();
                                                anio_mes1.value = '';
                                                anio_mes1.disabled = true;
                                                select2.value = '';
                                                dni = '';
                                                anio_mes = '';
                                            }
                                        })();
                                    </script>
                                    <hr>
                                    <div class="card" style="box-shadow: none;">
                                        <div class="card-body px-0">
                                            <h5 class="card-title"><s>Reporte anual por trabajador</s></h5>
                                            <div class="mt-3">
                                                <label for="trabajadorSelect3"><s>Trabajador</s></label>
                                                <select id="trabajadorSelect3" class="form-select w-100" disabled>
                                                    <option value="" hidden selected>-- Seleccionar --</option>
                                                    <?php foreach ($empleadosExport as $empleadoE): ?>
                                                        <option value="<?= $empleadoE['dni'] ?>"><?= $empleadoE['nombre_completo'] ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="mt-3">
                                                <label for="anio1"><s>Año</s></label>
                                                <select id="anio1" class="form-control w-100" disabled>
                                                    <option value="" hidden selected>-- Seleccionar --</option>
                                                </select>
                                            </div>
                                            <div class="mt-3">
                                                <a id="btnDescargar3" href="#" class="btn btn-outline-primary w-100 disabled" disabled>
                                                    Descargar
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <script>
                                        // (() => {
                                        //     const select3 = document.getElementById('trabajadorSelect3');
                                        //     const btn3 = document.getElementById('btnDescargar3');
                                        //     const anio1 = document.getElementById('anio1');

                                        //     let dni = '';
                                        //     let anio = '';

                                        //     select3.addEventListener('change', () => {
                                        //         const dni = select3.value;

                                        //         while (anio1.options.length > 1) {
                                        //             anio1.remove(1);
                                        //         }

                                        //         anio1.disabled = !dni;

                                        //         resetearBtn();

                                        //         if (!dni) return;

                                        //         $.getJSON('/asistencia/aniosPorTrabajador/' + dni, function(response) {
                                        //             response.data.forEach(item => {
                                        //                 const option = document.createElement('option');
                                        //                 option.value = item.anio;
                                        //                 option.textContent = item.anio;
                                        //                 anio1.appendChild(option);
                                        //             });

                                        //             anio1.disabled = false;
                                        //             actualizarBtn();
                                        //         });
                                        //     });

                                        //     anio1.addEventListener('change', () => {
                                        //         actualizarBtn();
                                        //     });

                                        //     function actualizarBtn() {
                                        //         anio = anio1.value;

                                        //         if (dni && anio) {
                                        //             btn3.href = `${dni}/${anio}`;
                                        //             btn3.classList.remove('disabled');
                                        //             btn3.style.pointerEvents = 'auto';
                                        //         } else {
                                        //             resetearBtn();
                                        //         }
                                        //     }

                                        //     btn3.addEventListener('click', (e) => {
                                        //         if (!dni || !anio) {
                                        //             console.log(`Faltan parámetros → DNI: ${dni}, Fecha: ${anio}`);
                                        //             e.preventDefault();
                                        //             return;
                                        //         }
                                        //         setTimeout(resetearTodo, 500);
                                        //     });

                                        //     function resetearBtn() {
                                        //         btn3.href = '#';
                                        //         btn3.classList.add('disabled');
                                        //         btn3.style.pointerEvents = 'none';
                                        //     }

                                        //     function resetearTodo() {
                                        //         resetearBtn();
                                        //         anio1.value = '';
                                        //         anio1.disabled = true;
                                        //         select3.value = '';
                                        //         dni = '';
                                        //         anio = '';
                                        //     }
                                        // })()
                                    </script>
                                    <hr>
                                    <button type="button" class="btn btn-secondary d-grid w-100" data-bs-dismiss="offcanvas">
                                        Cerrar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive text-nowrap">
            <table id="reporteAsistencia" class="table table-hover table-bordered">
                <thead>
                    <tr>
                        <th style="text-align:center">Empleado</th>
                        <th style="text-align:center">Área</th>
                        <th style="text-align:center">Fecha y hora</th>
                        <th style="text-align:center">Evento</th>
                        <th>Ubicación</th>
                        <th style="text-align:center">Firma</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($asistencia as $key => $valor): ?>
                        <tr>
                            <td><span><?= $valor['nombre_completo'] ?></span></td>
                            <td style="text-align:center"><?= $valor['area'] ?></td>
                            <td style="text-align:center">
                                <?= date("d/m/Y, h:i a", strtotime($valor['fechahora_registro'])) ?>
                            </td>
                            <td><?= $valor['tipo_evento'] ?></td>
                            <td>
                                <button class="btn btn-primary btn-sm btn-ver-mapa" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasStart" aria-controls="offcanvasStart"
                                    data-info='<?= str_replace("'", "&#39;", $valor['dispositivo_origen']) ?>'
                                    data-lat="<?= $valor['latitud'] ?>"
                                    data-lon="<?= $valor['longitud'] ?>">
                                    Ver mapa
                                </button>
                            </td>
                            <td style="text-align: center;">
                                <?php if ($valor['firma_path']): ?>
                                    <img src="<?= empresa_url('firma/' . $valor['firma_path']) ?>" alt="" srcset="" width="60" height="25">
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasStart" aria-labelledby="offcanvasStartLabel" style="visibility: hidden;" aria-hidden="true">
                <div class="offcanvas-header">
                    <h5 id="offcanvasBottomLabel" class="offcanvas-title">Ubicación registrada</h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <div id="map"></div>
                    <div id="map_link"></div>
                    <div id="device-info" style="padding: 10px; font-size: 14px;text-wrap: auto;"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>