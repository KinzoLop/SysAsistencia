<?= $this->extend('Layout/LayoutAdmin') ?>
<?= $this->section('contenido') ?>
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Empleados /</span> Listado</h4>
<div class="card">
    <!-- <h5 class="card-header">Lista de empleados</h5> -->
    <div class="table-responsive text-nowrap">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nombres y apellidos</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Área</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                <?php foreach ($listaEmpleados as $key => $valor): ?>
                    <tr>
                        <td><strong><?= $valor['empleado'] ?></strong></td>
                        <td><?= $valor['email'] ?></td>
                        <td><?= $valor['telefono'] ?></td>
                        <td><?= $valor['area'] ?></td>
                        <td>
                            <!-- <span class="badge bg-label-primary me-1">Activo</span> -->
                            <span class="badge bg-label-info me-1">Scheduled</span>
                            <!-- <span class="badge bg-label-success me-1">Deshabilitado</span> -->
                            <!-- <span class="badge bg-label-warning me-1">Pending</span> -->
                        </td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu" style="position: unset !important;">
                                    <a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-edit-alt me-1"></i> Generar usuario</a>
                                    <a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-edit-alt me-1"></i> Edit</a>
                                    <a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-trash me-1"></i> Delete</a>
                                </div>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>