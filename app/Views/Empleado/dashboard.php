<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template-free">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
    <title>Asistencia</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../assets/img/favicon/favicon.ico">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&amp;display=swap" rel="stylesheet">

    <!-- Icons. Uncomment required icon fonts -->
    <!-- <link rel="stylesheet" href="../assets/vendor/fonts/boxicons.css"> -->
    <link rel="stylesheet" href="<?= empresa_url('assets/css/fonts/boxicons.css') ?>">

    <!-- Core CSS -->
    <link rel="stylesheet" href="<?= empresa_url('assets/css/core') ?>">
    <link rel="stylesheet" href="<?= empresa_url('assets/css/theme-default') ?>" class="template-customizer-theme-css">
    <link rel="stylesheet" href="<?= empresa_url('assets/css/demo') ?>">

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="<?= empresa_url('assets/css/libs/perfect-scrollbar/perfect-scrollbar.css') ?>">

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="<?= empresa_url('assets/js/helpers') ?>"></script>
    <style>
        .app-wrapper {
            min-width: 320px;
            max-width: 420px;
            /* móvil grande */
            min-height: 100vh;
            margin: 0 auto;
            background: #fff;
            box-shadow: 0 0 20px rgba(0, 0, 0, .1);
        }

        @media (min-width: 768px) {
            .app-wrapper {
                max-width: 480px;
            }
        }
    </style>
    <style type="text/css">
        .layout-menu-fixed .layout-navbar-full .layout-menu,
        .layout-page {
            padding-top: 0px !important;
        }

        .content-wrapper {
            padding-bottom: 0px !important;
        }
    </style>
    <!-- Sneat / Bootstrap ya deben estar cargados -->
    <style>
        canvas {
            width: 100%;
            height: 180px;
            /* border: 1px solid #dcdcdc; */
            border-radius: 6px;
            touch-action: none;
            background-color: #fafafa;
            border: 2px dashed #ced4da;
            background-image: linear-gradient(to bottom, transparent 95%, rgba(0, 0, 0, 0.05) 100%);
        }

        .border-danger {
            border: 2px dashed #dc3545;
        }

        .firma-bloqueada {
            pointer-events: none;
            opacity: 0.6;
        }
    </style>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <!-- <script src="../assets/js/config.js"></script> -->
</head>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper app-wrapper layout-content-navbar layout-without-menu">
        <div class="layout-container">
            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar -->
                <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
                    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
                        <!-- Search -->
                        <div class="navbar-nav align-items-center">
                            <div class="nav-item d-flex align-items-center">
                                <div class="d-flex" style="gap: 10px">
                                    <span style="line-height: 3">🕒</span>
                                    <div class="d-flex" style="flex-direction: column;">
                                        <span id="fecha"><?= $fechaAhora ?? '' ?></span>
                                        <span id="hora"><?= $horaAhora ?? '- - : - -' ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /Search -->

                        <ul class="navbar-nav flex-row align-items-center ms-auto">
                            <!-- User -->
                            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                                    <div class="avatar avatar-online">
                                        <img src="<?= empresa_url('assets/img/personalized/avatar_1.jpg') ?>" alt="avatar_1.jpg" class="w-px-40 h-auto rounded-circle" style="border: 1px solid black">
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0 me-3">
                                                    <div class="avatar avatar-online">
                                                        <img src="<?= empresa_url('assets/img/personalized/avatar_1.jpg') ?>" alt="avatar_1.jpg" class="w-px-40 h-auto rounded-circle" style="border: 1px solid black">
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <span class="fw-semibold d-block">
                                                        <?= esc($empleado['nombres']) ?>
                                                    </span>
                                                    <small class="text-muted">
                                                        <?= session()->get('auth.rol') ?? '' ?>
                                                    </small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider"></div>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="<?= empresa_url('empleado/logout') ?>">
                                            <i class="bx bx-power-off me-2"></i>
                                            <span class="align-middle">Cerrar sesión</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <!--/ User -->
                        </ul>
                    </div>
                </nav>
                <!-- / Navbar -->
                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->
                    <!-- <div class="container-xxl flex-grow-1 container-p-y"> -->
                    <div class="container-xxl flex-grow-1 pt-3">
                        <div class="card mb-3">
                            <div class="card-header">
                                <h4 class="fw-bold mb-0">Registrar Asistencia</h4>
                            </div>
                            <div class="card-body">
                                <p class="mb-0 text-muted"><strong>Empresa:</strong> <?= $empresa['razon_social'] ?></p>
                                <p class="mb-2 text-muted"><strong>Trabajador:</strong> <?= $empleado['nombres'] . " " . $empleado['apellidos'] ?></p>
                                <form id="formAsistencia" method="post" action="" class="mb-0">
                                    <div class="alert alert-secondary text-center">
                                        Seleccione ENTRADA o SALIDA
                                    </div>
                                    <div class="d-grid gap-2">
                                        <div id="entrada" class="d-flex">
                                            <button id="btn_entrada" type="button" class="btn btn-primary w-50" <?= !isset($date_entrada) ? '' : 'disabled' ?>>
                                                🕘 ENTRADA
                                            </button>
                                            <span id="span_entrada" class="w-50" style="align-self: center;text-align: right;font-size: 0.95rem;font-weight: 500;">
                                                <?= isset($date_entrada) ? (new DateTime($date_entrada))->format('d/m/Y, h:i a') : '— — : — —' ?>
                                            </span>
                                        </div>
                                        <div id="salida" class="d-flex">
                                            <button id="btn_salida" type="button" class="btn btn-danger w-50" <?= !isset($date_entrada) ? 'disabled' : (!isset($date_salida) ? '' : 'disabled') ?>>
                                                🕘 SALIDA
                                            </button>
                                            <span id="span_salida" class="w-50" style="align-self: center;text-align: right;font-size: 0.95rem;font-weight: 500;">
                                                <?= isset($date_salida) ? (new DateTime($date_salida))->format('d/m/Y, h:i a') : '— — : — —' ?>
                                            </span>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="card mb-3">
                            <div class="card-header">
                                <h4>✍️ Firma del trabajador <span class="text-danger">*</span></h4>
                                <small class="text-danger">
                                    Obligatoria para registrar la salida
                                </small>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <canvas id="signature-pad" class="<?= isset($date_salida) ? 'firma-bloqueada' : '' ?>"></canvas>
                                    <small class="text-muted" style="display: flex;justify-content: center;">
                                        Firme dentro del recuadro
                                    </small>
                                </div>
                                <div class="d-grid gap-2 mb-3">
                                    <button type="button" id="btn_limpiarFirma" class="btn btn-outline-secondary" onclick="limpiarFirma()" <?= isset($date_salida) ? 'disabled' : '' ?>>
                                        Limpiar firma
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- / Content -->

                    <!-- Footer -->
                    <!-- <footer class="content-footer footer bg-footer-theme">
                        <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
                            <div class="mb-2 mb-md-0">
                                ©
                                <script>
                                    document.write(new Date().getFullYear());
                                </script>2025
                                , made with ❤️ by
                                <a href="https://themeselection.com" target="_blank" class="footer-link fw-bolder">ThemeSelection</a>
                            </div>
                            <div>
                                <a href="https://themeselection.com/license/" class="footer-link me-4" target="_blank">License</a>
                                <a href="https://themeselection.com/" target="_blank" class="footer-link me-4">More Themes</a>

                                <a href="https://themeselection.com/demo/sneat-bootstrap-html-admin-template/documentation/" target="_blank" class="footer-link me-4">Documentation</a>

                                <a href="https://github.com/themeselection/sneat-html-admin-template-free/issues" target="_blank" class="footer-link me-4">Support</a>
                            </div>
                        </div>
                    </footer> -->
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>
    </div>
    <!-- / Layout wrapper -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?= empresa_url('assets/js/libs/jquery/jquery') ?>"></script>
    <script src="<?= empresa_url('assets/js/libs/popper/popper') ?>"></script>
    <script src="<?= empresa_url('assets/js/bootstrap') ?>"></script>
    <script src="<?= empresa_url('assets/js/libs/perfect-scrollbar/perfect-scrollbar') ?>"></script>
    <script src="<?= empresa_url('assets/js/menu') ?>"></script>
    <script src="<?= empresa_url('assets/js/main') ?>"></script>
    <script src="<?= empresa_url('assets/js/personalized/script') ?>"></script>
</body>

</html>