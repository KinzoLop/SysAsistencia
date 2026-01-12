<?= $this->extend('Layout/LayoutAdmin') ?>
<?= $this->section('contenido') ?>
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Empleados /</span> Listado</h4>
<div class="card mb-4">
    <!-- <h5 class="card-header">Lista de empleados</h5> -->
    <div class="table-responsive text-nowrap">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>DNI</th>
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
                        <td><strong><?= $valor['dni'] ?></strong></td>
                        <td><strong><?= $valor['nombre_empleado'] ?></strong></td>
                        <td><?= $valor['telefono'] ?></td>
                        <td><?= $valor['email'] ?></td>
                        <td><?= $valor['area'] ?></td>
                        <td>
                            <?= $valor['estado'] == 1 ? "Habilitado" : ($valor['estado'] == 0 ? "Deshabilitado" : "Procesando") ?>
                            <?php
                            $estado = [
                                1 => ["Habilitado", "success"],
                                0 => ["Deshabilitado", "danger"],
                                2 => ["Pendiente", "warning"]
                            ]
                            ?>
                            <span class="badge bg-label-<?= $estado[$valor['estado']][1] ?> me-1"><?= $estado[$valor['estado']][0] ?></span>
                            <!-- <span class="badge bg-label-info me-1">Scheduled</span> -->
                            <!-- <span class="badge bg-label-success me-1">Habilitado</span> -->
                            <!-- <span class="badge bg-label-warning me-1">Pending</span> -->
                        </td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu" style="position: unset !important;">
                                    <a class="dropdown-item" href="javascript:void(0);">
                                        <i class='bx bx-user-plus me-1'></i> Generar usuario
                                    </a>
                                    <a class="dropdown-item" href="javascript:void(0);">
                                        <i class="bx bx-edit-alt me-1"></i> Editar
                                    </a>
                                    <a class="dropdown-item" href="<?= empresa_url('Portal/deshabilitar/' . $valor['dni']) ?>">
                                        <i class='bx bx-user-x me-1'></i> Deshabilitar
                                    </a>
                                    <a class="dropdown-item" href="javascript:void(0);">
                                        <i class="bx bx-trash me-1"></i> Eliminar
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<div class="row">
    <div class="col">
        <div class="nav-align-top mb-4">
            <ul class="nav nav-tabs nav-fill" role="tablist">
                <li class="nav-item">
                    <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-home" aria-controls="navs-justified-home" aria-selected="false">
                        <i class='bx bx-user-check me-1'></i> Empleados activos
                        <!-- <span class="badge rounded-pill badge-center h-px-20 w-px-20 bg-label-danger">3</span> -->
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-messages" aria-controls="navs-justified-messages" aria-selected="true">
                        <i class='bx bx-user-x me-1'></i> Deshabilitados
                    </button>
                </li>
            </ul>
            <div class="tab-content px-0 pb-0">
                <div class="tab-pane fade active show" id="navs-justified-home" role="tabpanel">
                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover m-0">
                            <thead style="border-top: 2px solid #d9dee3;">
                                <tr>
                                    <th>DNI</th>
                                    <th>Nombres y apellidos</th>
                                    <th>Email</th>
                                    <th>Teléfono</th>
                                    <th>Área</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                <?php foreach ($listaEmpleados as $key => $valor):
                                    if ($valor['estado'] == 1) {
                                ?>
                                        <tr>
                                            <td><strong><?= $valor['dni'] ?></strong></td>
                                            <td><strong><?= $valor['nombre_empleado'] ?></strong></td>
                                            <td><?= $valor['telefono'] ?></td>
                                            <td><?= $valor['email'] ?></td>
                                            <td><?= $valor['area'] ?></td>
                                            <td>
                                                <span class="badge bg-label-success me-1"><?= $valor['estado'] == 1 ? "Habilitado" : "" ?></span>
                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                        <i class="bx bx-dots-vertical-rounded"></i>
                                                    </button>
                                                    <div class="dropdown-menu" style="position: unset !important;">
                                                        <a class="dropdown-item" href="javascript:void(0);">
                                                            <i class='bx bx-user-plus me-1'></i> Generar usuario
                                                        </a>
                                                        <a class="dropdown-item" href="javascript:void(0);">
                                                            <i class="bx bx-edit-alt me-1"></i> Editar
                                                        </a>
                                                        <a class="dropdown-item" href="<?= empresa_url('Portal/deshabilitar/' . $valor['dni']) ?>">
                                                            <i class='bx bx-user-x me-1'></i> Deshabilitar
                                                        </a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                <?php
                                    }
                                endforeach;
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade" id="navs-justified-messages" role="tabpanel">
                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover m-0">
                            <thead style="border-top: 2px solid #d9dee3;">
                                <tr>
                                    <th>DNI</th>
                                    <th>Nombres y apellidos</th>
                                    <th>Email</th>
                                    <th>Teléfono</th>
                                    <th>Área</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                <?php foreach ($listaEmpleados as $key => $valor):
                                    if ($valor['estado'] == 0) {
                                ?>
                                        <tr>
                                            <td><strong><?= $valor['dni'] ?></strong></td>
                                            <td><strong><?= $valor['nombre_empleado'] ?></strong></td>
                                            <td><?= $valor['telefono'] ?></td>
                                            <td><?= $valor['email'] ?></td>
                                            <td><?= $valor['area'] ?></td>
                                            <td>
                                                <span class="badge bg-label-danger me-1"><?= $valor['estado'] == 0 ? "Deshabilitado" : "" ?></span>
                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                        <i class="bx bx-dots-vertical-rounded"></i>
                                                    </button>
                                                    <div class="dropdown-menu" style="position: unset !important;">
                                                        <a class="dropdown-item" href="<?= empresa_url('Portal/habilitar/' . $valor['dni']) ?>">
                                                            <i class='bx bx-user-check me-1'></i> Habilitar
                                                        </a>
                                                        <a class="dropdown-item" href="<?= empresa_url('Portal/eliminar/' . $valor['dni']) ?>">
                                                            <i class="bx bx-trash me-1"></i> Eliminar
                                                        </a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                <?php
                                    }
                                endforeach;
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>