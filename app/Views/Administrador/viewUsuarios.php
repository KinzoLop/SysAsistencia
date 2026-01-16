<?= $this->extend('Layout/LayoutAdmin') ?>
<?= $this->section('contenido') ?>
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Usuarios /</span> Listado</h4>
<div class="row mb-3" id="alertaEmpleado" data-tipo="" data-mensaje="">
    <div class="col d-flex" style="justify-content: right;">
        <div class="mt-3">
            <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd">
                <i class='bx bx-user-plus me-1'></i> Nuevo empleado
            </button>
            <div class="offcanvas offcanvas-end <?= session()->get('msg_new_empleado') ? "show" : "" ?>" tabindex="-1" id="offcanvasEnd" aria-labelledby="offcanvasEndLabel" style="visibility: hidden;" aria-hidden="true">
                <div class="offcanvas-header">
                    <h5 id="offcanvasEndLabel" class="offcanvas-title">Registrar nuevo empleado</h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body mx-0 flex-grow-0">
                    <form id="formAddEmpl" action="<?= empresa_url('Empleado/registrar') ?>" method="post">
                        <div class="mb-3">
                            <label for="nuevoEmpleado_dni" class="form-label">dni</label>
                            <input type="text" class="form-control" id="nuevoEmpleado_dni" name="nuevoEmpleado_dni" placeholder="Documento nacional de identidad" value="<?= old('nuevoEmpleado_dni') ?>" maxlength="8" pattern="[0-9]{8}">
                            <small class="text-danger"><?= session()->get('_ci_validation_errors.nuevoEmpleado_dni') ?? "" ?></small>
                        </div>
                        <div class="mb-3">
                            <label for="nuevoEmpleado_nombre" class="form-label">Nombres</label>
                            <input type="text" class="form-control" id="nuevoEmpleado_nombre" name="nuevoEmpleado_nombre" placeholder="Ingresa tus nombres" value="<?= old('nuevoEmpleado_nombre') ?>">
                            <small class="text-danger"><?= session()->get('_ci_validation_errors.nuevoEmpleado_nombre') ?? "" ?></small>
                        </div>
                        <div class="mb-3">
                            <label for="nuevoEmpleado_apellido" class="form-label">Apellidos</label>
                            <input type="text" class="form-control" id="nuevoEmpleado_apellido" name="nuevoEmpleado_apellido" placeholder="Ingresa tus apellidos" value="<?= old('nuevoEmpleado_apellido') ?>">
                            <small class="text-danger"><?= session()->get('_ci_validation_errors.nuevoEmpleado_apellido') ?? "" ?></small>
                        </div>
                        <div class="mb-3">
                            <label for="nuevoEmpleado_email" class="form-label">Correo</label><small> (opcional)</small>
                            <input type="email" class="form-control" id="nuevoEmpleado_email" name="nuevoEmpleado_email" placeholder="name@ejemplo.com" value="<?= old('nuevoEmpleado_email') ?>">
                            <small class="text-danger"><?= session()->get('_ci_validation_errors.nuevoEmpleado_email') ?? "" ?></small>
                        </div>
                        <div class="mb-3">
                            <label for="nuevoEmpleado_telef" class="form-label">Teléfono</label><small> (opcional)</small>
                            <input type="text" class="form-control" id="nuevoEmpleado_telef" name="nuevoEmpleado_telef" placeholder="name@example.com" value="<?= old('nuevoEmpleado_telef') ?>" pattern="[0-9]{9}" maxlength="9">
                            <small class="text-danger"><?= session()->get('_ci_validation_errors.nuevoEmpleado_telef') ?? "" ?></small>
                        </div>
                        <div class="mb-3">
                            <label for="nuevoEmpleado_area" class="form-label">Área</label>
                            <select class="form-select" id="nuevoEmpleado_area" name="nuevoEmpleado_area" aria-label="Default select example">
                                <option value="" <?= old('nuevoEmpleado_area') ?? "selected" ?> hidden>Seleccione área</option>
                                <option value="Gerencia" <?= old('nuevoEmpleado_area') == 'Gerencia' ? 'selected' : '' ?>>Gerencia</option>
                                <option value="Operaciones" <?= old('nuevoEmpleado_area') == 'Operaciones' ? 'selected' : '' ?>>Operaciones</option>
                            </select>
                            <small class="text-danger"><?= session()->get('_ci_validation_errors.nuevoEmpleado_area') ?? "" ?></small>
                        </div>
                        <button type="submit" class="btn btn-primary mb-2 d-grid w-100">Guardar</button>
                        <button type="button" class="btn btn-outline-secondary d-grid w-100" data-bs-dismiss="offcanvas">
                            Cerrar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col">
        <div class="nav-align-top mb-4">
            <ul class="nav nav-tabs nav-fill" role="tablist">
                <li class="nav-item">
                    <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-habilitado" aria-controls="navs-justified-habilitado" aria-selected="false">
                        <i class='bx bx-user-check me-1'></i> Empleados habilitados
                        <!-- <span class="badge rounded-pill badge-center h-px-20 w-px-20 bg-label-danger">3</span> -->
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-pendiente" aria-controls="navs-justified-pendiente" aria-selected="true">
                        <i class='bx bx-user-x me-1'></i> Sin configuración
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-deshabilitado" aria-controls="navs-justified-deshabilitado" aria-selected="true">
                        <i class='bx bx-user-x me-1'></i> Deshabilitados
                    </button>
                </li>
            </ul>
            <div class="tab-content px-0 pb-0">
                <div class="tab-pane fade active show" id="navs-justified-habilitado" role="tabpanel">
                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover m-0">
                            <thead style="border-top: 2px solid #d9dee3;">
                                <tr>
                                    <th>DNI</th>
                                    <th>Nombres y apellidos</th>
                                    <th>Nickname</th>
                                    <!-- <th>Contraseña</th> -->
                                    <!-- <th>Área</th> -->
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                <?php foreach ($listaUsuarios as $key => $valor):
                                    if ($valor['nickname']) {
                                ?>
                                        <tr>
                                            <td><strong><?= $valor['dni'] ?></strong></td>
                                            <td><strong><?= $valor['nombre_empleado'] ?></strong></td>
                                            <td><?= $valor['nickname'] ?></td>
                                            <!-- <td><?= "" ?></td>
                                            <td><?= "" ?></td> -->
                                            <td>
                                                <span class="badge bg-success me-1" style="text-transform: unset;"><?= ($valor['nickname']) ? "Habilitado" : "" ?></span>
                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                        <i class="bx bx-dots-vertical-rounded"></i>
                                                    </button>
                                                    <div class="dropdown-menu" style="position: unset !important;">
                                                        <?php if (is_null($valor['nickname'])): ?>
                                                            <a class="dropdown-item" href="<?= empresa_url('Portal/generarUsuario/' . $valor['dni']) ?>" target="_blank">
                                                                <i class='bx bx-user-plus me-1'></i> Generar usuario
                                                            </a>
                                                        <?php endif; ?>
                                                        <!-- <a class="dropdown-item" href="javascript:void(0);">
                                                            <i class="bx bx-edit-alt me-1"></i> Editar
                                                        </a> -->
                                                        <!-- <div class="mt-3"> -->
                                                        <a class="dropdown-item btn-editar" href="javascript:void(0);" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd1" aria-controls="offcanvasEnd"
                                                            data-dni="<?= $valor['dni'] ?>"
                                                            data-nombre="<?= esc($valor['nombre_empleado']) ?>"
                                                            data-telefono="<?= esc($valor['telefono'] ?? '') ?>"
                                                            data-email="<?= esc($valor['email'] ?? '') ?>"
                                                            data-area="<?= "" ?>">
                                                            <i class="bx bx-edit-alt me-1"></i> Editar
                                                        </a>
                                                        <!-- </div> -->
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
                <div class="tab-pane fade" id="navs-justified-pendiente" role="tabpanel">
                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover m-0">
                            <thead style="border-top: 2px solid #d9dee3;">
                                <tr>
                                    <th>DNI</th>
                                    <th>Nombres y apellidos</th>
                                    <th>Nickname</th>
                                    <!-- <th>Teléfono</th>
                                    <th>Área</th> -->
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                <?php foreach ($listaUsuarios as $key => $valor):
                                    if (is_null($valor['nickname'])) {
                                ?>
                                        <tr>
                                            <td><strong><?= $valor['dni'] ?></strong></td>
                                            <td><strong><?= $valor['nombre_empleado'] ?></strong></td>
                                            <td><?= $valor['nickname'] ?></td>
                                            <!-- <td><?= "" ?></td>
                                            <td><?= "" ?></td> -->
                                            <td>
                                                <span class="badge bg-warning me-1" style="text-transform: unset;"><?= is_null($valor['nickname']) ? "Pendiente" : "" ?></span>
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
                <div class="tab-pane fade" id="navs-justified-deshabilitado" role="tabpanel">
                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover m-0">
                            <thead style="border-top: 2px solid #d9dee3;">
                                <tr>
                                    <th>DNI</th>
                                    <th>Nombres y apellidos</th>
                                    <th>Nickname</th>
                                    <!-- <th>Teléfono</th>
                                    <th>Área</th> -->
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                <?php foreach ($listaUsuarios as $key => $valor):
                                    if ($valor['nickname'] && $valor['estado'] === "0") {
                                ?>
                                        <tr>
                                            <td><strong><?= $valor['dni'] ?></strong></td>
                                            <td><strong><?= $valor['nombre_empleado'] ?></strong></td>
                                            <td><?= $valor['nickname'] ?></td>
                                            <!-- <td><?= "" ?></td>
                                            <td><?= "" ?></td> -->
                                            <td>
                                                <span class="badge bg-danger me-1" style="text-transform: unset;"><?= $valor['nickname'] && $valor['estado'] === "0" ? "Deshabilitado" : "" ?></span>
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