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
    <h5 class="card-header">Filtros de búsqueda</h5>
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
                                    <option value="<?= $empleado['nombre'] ?>"></option>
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
                                    <h5 id="offcanvasStartLabel" class="offcanvas-title">Panel de exportación</h5>
                                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                                </div>
                                <div class="offcanvas-body my-auto mx-0 flex-grow-0" style="display: flex; height: 100%; flex-direction: column; justify-content: space-evenly">
                                    <div class="card" style="box-shadow: none;">
                                        <h5 class="card-header px-0 py-0">Reporte por trabajador (mes actual)</h5>
                                        <div class="card-body p-0">
                                            <div class="mt-3">
                                                <select id="trabajadorSelect" class="form-select w-100">
                                                    <option value="" hidden>-- Seleccione un trabajador --</option>
                                                    <option value="all">Todos</option>
                                                    <?php foreach ($empleadosExport as $empleadoE): ?>
                                                        <option value="<?= $empleadoE['dni'] ?>"><?= $empleadoE['nombre_completo'] ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="mt-3">
                                                <a id="btnDescargar" href="#" class="btn btn-outline-primary w-100 disabled">
                                                    Descargar
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <script>
                                        const select = document.getElementById('trabajadorSelect');
                                        const btn = document.getElementById('btnDescargar');
                                        select.addEventListener('change', function() {
                                            const dni = this.value;
                                            if (dni) {
                                                if (dni === 'all') {
                                                    btn.href = '/asistencia/exportarMesActual';
                                                } else {
                                                    btn.href = `/asistencia/exportarDNImes/${dni}`;
                                                }
                                                btn.classList.remove('disabled');
                                                btn.style.pointerEvents = 'auto';
                                            } else {
                                                resetear();
                                            }
                                        });

                                        btn.addEventListener('click', function() {
                                            if (btn.classList.contains('disabled')) return;

                                            // Espera corta para permitir que inicie la descarga
                                            setTimeout(() => {
                                                resetear();
                                            }, 500);
                                        });

                                        function resetear() {
                                            btn.href = '#';
                                            btn.classList.add('disabled');
                                            btn.style.pointerEvents = 'none';

                                            select.value = ''; // valor por defecto
                                        }
                                    </script>
                                    <hr>
                                    <div class="card" style="box-shadow: none;">
                                        <h5 class="card-header px-0 py-0"><s>Reporte anual por trabajador</s></h5>
                                        <div class="card-body p-0">
                                            <div class="mt-3">
                                                <select id="" class="form-select w-100" disabled>
                                                    <option value="" hidden>-- Seleccione un trabajador --</option>
                                                    <option value="all">Todos</option>
                                                    <?php foreach ($empleadosExport as $empleadoE): ?>
                                                        <option value="<?= $empleadoE['dni'] ?>"><?= $empleadoE['nombre_completo'] ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="mt-3">
                                                <select name="" id="" class="form-select" disabled>
                                                    <option value="" selected hidden>-- Seleccione un año --</option>
                                                </select>
                                            </div>
                                            <div class="mt-3">
                                                <a id="" href="#" class="btn btn-outline-primary w-100 disabled" disabled>
                                                    Descargar
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="card" style="box-shadow: none;">
                                        <h5 class="card-header px-0 py-0"><s>Reporte histórico por trabajador</s></h5>
                                        <div class="card-body p-0">
                                            <div class="mt-3">
                                                <select id="" class="form-select w-100" disabled>
                                                    <option value="" hidden>-- Seleccione un trabajador --</option>
                                                    <option value="all">Todos</option>
                                                    <?php foreach ($empleadosExport as $empleadoE): ?>
                                                        <option value="<?= $empleadoE['dni'] ?>"><?= $empleadoE['nombre_completo'] ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="mt-3">
                                                <select name="" id="" class="form-select" disabled>
                                                    <option value="" selected hidden>Año</option>
                                                </select>
                                            </div>
                                            <div class="mt-3">
                                                <a id="" href="#" class="btn btn-outline-primary w-100 disabled" disabled>
                                                    Descargar
                                                </a>
                                            </div>
                                        </div>
                                    </div>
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
                                <button class="btn btn-primary btn-sm btn-ver-mapa" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasStart" aria-controls="offcanvasStart" data-lat="<?= $valor['latitud'] ?>" data-lon="<?= $valor['longitud'] ?>">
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