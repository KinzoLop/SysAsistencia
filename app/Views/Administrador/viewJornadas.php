<?= $this->extend('Layout/LayoutAdmin') ?>
<?= $this->section('contenido') ?>
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Reportes /</span> Jornadas</h4>
<div class="card">
    <div class="card-body">
        <h5 class="card-title">Filtros de busqueda</h5>
        <div class="row g-3">
            <div class="col-sm-6 col-xl-3">
                <label for="jornada_dni">Nombre de trabajador</label>
                <select id="jornada_dni" name="jornada_dni" class="form-select">
                    <option value="" hidden selected>-- Seleccionar --</option>
                    <?php foreach ($listaEmpleados as $empleado): ?>
                        <option value="<?= $empleado['dni'] ?>"><?= $empleado['nombre_completo'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-sm-6 col-xl-3">
                <label for="jornada_periodo">Periodo (mes/año)</label>
                <input type="month" name="jornada_periodo" id="jornada_periodo" class="form-control" min="2026-01">
            </div>
            <div class="col-sm-6 col-xl-3 align-items-end">
                <label for="" style="height: 22.94px;"></label>
                <button type="button" id="jornada_btnLimpiarFiltros" class="btn btn-outline-danger w-100">
                    <i class="bx bx-x-circle me-1"></i> Limpiar filtros
                </button>
            </div>
            <div class="col-sm-6 col-xl-3">
                <!-- <div class="col-12 col-sm-6 col-lg-4 d-flex align-items-end"> -->
                <label for="" style="height: 22.94px;"></label>
                <button class="btn btn-outline-primary w-100" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExport" aria-controls="offcanvasStart">
                    📊 Exportar (xlsx) <i class='bx bx-arrow-from-right'></i>
                </button>
            </div>
        </div>
    </div>
    <div class="card-body">
        <table id="tbl_jornadasTrabajadas" class="table" style="width: 100%;">
            <thead>
                <th>N° jornada</th>
                <th>Fecha entrada</th>
                <th>Fecha salida</th>
                <th>Tiempo de trabajo</th>
            </thead>
        </table>
    </div>
</div>
<?= $this->endSection() ?>