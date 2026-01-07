<!DOCTYPE html>
<html lang="en" class="light-style customizer-hide" dir="ltr" data-theme="theme-default" data-template="vertical-menu-template-free">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso | <?= esc($nombre_empresa) ?></title>

    <!-- Favicon -->
    <!-- <link rel="icon" type="image/x-icon" href="../assets/img/favicon/favicon.ico"> -->

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&amp;display=swap" rel="stylesheet">

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="<?= empresa_url('assets/css/fonts/boxicons.css') ?>">

    <!-- Core CSS -->
    <link rel="stylesheet" href="<?= empresa_url('assets/css/core.css') ?>">
    <link rel="stylesheet" href="<?= empresa_url('assets/css/theme-default.css') ?>" class="template-customizer-theme-css">

    <!-- Vendors CSS -->
    <link rel="stylesheet" href=<?= empresa_url('assets/css/libs/perfect-scrollbar/perfect-scrollbar.css') ?>">

    <!-- Page CSS -->
    <!-- Page -->
    <link rel="stylesheet" href="<?= empresa_url('assets/css/pages/page-auth.css') ?>">
    <!-- Helpers -->
    <script src="<?= empresa_url('assets/js/helpers.js') ?>"></script>
    <style type="text/css">
        .layout-menu-fixed .layout-navbar-full .layout-menu,
        .layout-page {
            padding-top: 0px !important;
        }

        .content-wrapper {
            padding-bottom: 0px !important;
        }

        .alert-success {
            background-color: #d4edda !important;
            border-color: #c3e6cb !important;
            color: #155724 !important;
        }
    </style>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <!-- <script src="../assets/js/config.js"></script> -->
</head>

<body id="alerta_login" data-proceso="<?= session('procesoAsistencia') ?? '' ?>">
    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner">
                <div class="demo-inline-spacing mt-3">
                    <div class="list-group list-group-horizontal-sm text-sm-center" style="background: #fff; font-weight: 600;">
                        <a class="list-group-item list-group-item-action <?= !session()->has('active_tab') || session()->get('active_tab') === 'loginEmpleado' ? 'active' : '' ?>" id="trabajador-list-item" data-bs-toggle="list" href="#horizontal-trabajador">Trabajador</a>
                        <a class="list-group-item list-group-item-action <?= session()->get('active_tab') === 'loginAdministrador' ? 'active' : '' ?>" id="administrador-list-item" data-bs-toggle="list" href="#horizontal-administrador">Administrador</a>
                    </div>
                    <div class="tab-content px-0 mt-0">
                        <div class="tab-pane fade <?= !session()->has('active_tab') || session()->get('active_tab') === 'loginEmpleado' ? 'show active' : '' ?>" id="horizontal-trabajador">
                            <?php if (empty($metodos_auth)): ?>
                                <p>No hay métodos de autenticación disponibles.</p>
                            <?php endif; ?>
                            <?php foreach ($metodos_auth as $metodo): ?>
                                <?= $this->include('Auth/metodos/' . ucfirst($metodo['metodo'])) ?>
                            <?php endforeach; ?>
                        </div>
                        <div class="tab-pane fade <?= session()->get('active_tab') === 'loginAdministrador' ? 'show active' : '' ?>" id="horizontal-administrador">
                            <div class="card">
                                <div class="card-body">
                                    <!-- Logo -->
                                    <div class="app-brand justify-content-center">
                                        <a href="#" class="app-brand-link gap-2" style="display: flex;flex-direction: column;">
                                            <span class="app-brand-logo demo">
                                                <img src="<?= empresa_url($logo) ?>" alt="<?= esc($nombre_empresa) ?>">
                                            </span>
                                            <span class="app-brand-text demo text-body fw-bolder">
                                                <?= esc($nombre_empresa) ?>
                                            </span>
                                        </a>
                                    </div>
                                    <!-- /Logo -->
                                    <h4 class="mb-2">Administración de asistencia</h4>
                                    <p class="mb-4">Accede con tus credenciales para gestionar la asistencia del personal</p>

                                    <?php if (session()->get('errorAdministrador')) : ?>
                                        <div class="alert alert-danger alert-dismissible" role="alert">
                                            Credenciales incorrectas. Inténtalo de nuevo.
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    <?php endif; ?>

                                    <form id="formAuthentication" class="mb-3" action="<?= empresa_url('admin/login') ?>" method="POST">
                                        <input type="hidden" name="active_tab" value="loginAdministrador">
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="text" class="form-control" id="email" name="email" placeholder="Ingresa tu email" autofocus="">
                                        </div>
                                        <div class="mb-3 form-password-toggle">
                                            <div class="d-flex justify-content-between">
                                                <label class="form-label" for="password">Password</label>
                                                <!-- <a href="auth-forgot-password-basic.html">
                                                    <small>Forgot Password?</small>
                                                </a> -->
                                            </div>
                                            <div class="input-group input-group-merge">
                                                <input type="password" id="password" class="form-control" name="password" placeholder="Ingresa tu contraseña" aria-describedby="password">
                                                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                            </div>
                                        </div>
                                        <!-- <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="remember-me">
                                                <label class="form-check-label" for="remember-me"> Remember Me </label>
                                            </div>
                                        </div> -->
                                        <div class="mb-3">
                                            <button class="btn btn-primary d-grid w-100" type="submit">Inicio de sesión</button>
                                        </div>
                                    </form>
                                    <!-- <p class="text-center">
                                        <span>New on our platform?</span>
                                        <a href="auth-register-basic.html">
                                            <span>Create an account</span>
                                        </a>
                                    </p> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= empresa_url('assets/js/libs/jquery/jquery.js') ?>"></script>
    <script src="<?= empresa_url('assets/js/libs/popper/popper.js') ?>"></script>
    <script src="<?= empresa_url('assets/js/bootstrap.js') ?>"></script>
    <!-- <script <?= empresa_url('src="assets/js/libs/perfect-scrollbar/perfect-scrollbar.js') ?>"></script> -->
    <script src="<?= empresa_url('assets/js/menu.js') ?>"></script>
    <script src="<?= empresa_url('assets/js/main.js') ?>"></script>
    <script src="<?= empresa_url('assets/js/personalized/login_script.js') ?>"></script>
</body>

</html>