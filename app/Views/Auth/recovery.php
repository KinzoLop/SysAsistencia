<!DOCTYPE html>
<html lang="en" class="light-style customizer-hide" dir="ltr" data-theme="theme-default" data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
    <title>Recupera tu contraseña</title>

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
    </style>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <!-- <script src="../assets/js/config.js"></script> -->
</head>

<body>
    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner">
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
                        <p class="mb-4">Ingrese los datos para reestablecer su contraseña</p>

                        <?php if (session()->get('error')) : ?>
                            <div class="alert alert-danger alert-dismissible" role="alert">
                                <?= session()->get('error') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <?php if (session()->get('_ci_validation_errors')) : ?>
                            <?php
                            $errores = session()->get('_ci_validation_errors');
                            foreach ($errores as $error): ?>
                                <div class="alert alert-danger alert-dismissible" role="alert">
                                    <?= $error ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <?php if (session()->get('success')): ?>
                            <div class="alert alert-success alert-dismissible" role="alert">
                                <?= session()->get('success') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php else: ?>
                            <form id="formRecovery" class="mb-3" action="<?= empresa_url('recovery') ?>" method="POST">
                                <div class="mb-3">
                                    <label for="recovery_nickname" class="form-label">Username</label>
                                    <input type="text" class="form-control" id="recovery_nickname" name="recovery_nickname" placeholder="Ingrese su usuario" value="<?= old('recovery_nickname') ?>" autofocus="">
                                </div>
                                <div class="mb-3">
                                    <label for="recovery_email" class="form-label">Email</label>
                                    <input type="text" class="form-control" id="recovery_email" name="recovery_email" placeholder="Ingrese su correo" value="<?= old('recovery_email') ?>">
                                </div>
                                <div class="mb-3 form-password-toggle">
                                    <label class="form-label" for="recovery_password">Nueva contraseña</label>
                                    <div class="input-group input-group-merge">
                                        <input type="password" id="recovery_password" class="form-control" name="recovery_password" placeholder="············" aria-describedby="password">
                                        <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                    </div>
                                </div>
                                <div class="mb-3 form-password-toggle">
                                    <label class="form-label" for="recovery_repeat_password">Repite la contraseña</label>
                                    <div class="input-group input-group-merge">
                                        <input type="password" id="recovery_repeat_password" class="form-control" name="recovery_repeat_password" placeholder="············" aria-describedby="password">
                                        <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                    </div>
                                </div>
                                <!-- <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="terms-conditions" name="terms">
                                            <label class="form-check-label" for="terms-conditions">
                                                I agree to
                                                <a href="javascript:void(0);">privacy policy &amp; terms</a>
                                            </label>
                                        </div>
                                    </div> -->
                                <button type="submit" class="btn btn-primary d-grid w-100">Actualizar contraseña</button>
                            </form>
                        <?php endif; ?>
                        <p class="text-center">
                            <span>Si has actualizado tu contraseña, puedes iniciar sesión desde,</span>
                            <a href="<?= empresa_url('login') ?>">
                                <b>aquí</b>
                            </a>
                        </p>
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