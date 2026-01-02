<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template-free">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
    <title>Asistencia administrador</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../assets/img/favicon/favicon.ico">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&amp;display=swap" rel="stylesheet">

    <!-- Icons. Uncomment required icon fonts -->
    <!-- <link rel="stylesheet" href="../assets/vendor/fonts/boxicons.css"> -->
    <link rel="stylesheet" href="<?= base_url('assets/css/fonts/boxicons.css') ?>">

    <!-- Core CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/core') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/theme-default') ?>" class="template-customizer-theme-css">
    <link rel="stylesheet" href="<?= base_url('assets/css/demo') ?>">

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/libs/perfect-scrollbar/perfect-scrollbar.css') ?>">

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="<?= base_url('assets/js/helpers') ?>"></script>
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
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->
            <?= $this->include('Layout/Partial/aside') ?>
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">
                <!-- NavBar -->
                <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
                    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
                        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                            <i class="bx bx-menu bx-sm"></i>
                        </a>
                    </div>

                    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
                        <!-- Search -->

                        <!-- /Search -->

                        <ul class="navbar-nav flex-row align-items-center ms-auto">
                            <!-- Place this tag where you want the button to render. -->
                            <li class="nav-item lh-1 me-3">
                                <span><template shadowrootmode="closed">
                                        <style type="text/css">
                                            body {
                                                margin: 0
                                            }

                                            a {
                                                text-decoration: none;
                                                outline: 0
                                            }

                                            .widget {
                                                display: inline-block;
                                                overflow: hidden;
                                                font-family: -apple-system, BlinkMacSystemFont, Segoe UI, Helvetica, Arial, sans-serif;
                                                font-size: 0;
                                                line-height: 0;
                                                white-space: nowrap
                                            }

                                            .btn,
                                            .social-count {
                                                position: relative;
                                                display: inline-block;
                                                display: inline-flex;
                                                height: 14px;
                                                padding: 2px 5px;
                                                font-size: 11px;
                                                font-weight: 600;
                                                line-height: 14px;
                                                vertical-align: bottom;
                                                cursor: pointer;
                                                -webkit-user-select: none;
                                                -moz-user-select: none;
                                                -ms-user-select: none;
                                                user-select: none;
                                                background-repeat: repeat-x;
                                                background-position: -1px -1px;
                                                background-size: 110% 110%;
                                                border: 1px solid
                                            }

                                            .btn {
                                                border-radius: .25em
                                            }

                                            .btn:not(:last-child) {
                                                border-radius: .25em 0 0 .25em
                                            }

                                            .social-count {
                                                border-left: 0;
                                                border-radius: 0 .25em .25em 0
                                            }

                                            .widget-lg .btn,
                                            .widget-lg .social-count {
                                                height: 16px;
                                                padding: 5px 10px;
                                                font-size: 12px;
                                                line-height: 16px
                                            }

                                            .octicon {
                                                display: inline-block;
                                                vertical-align: text-top;
                                                fill: currentColor;
                                                overflow: visible
                                            }

                                            .btn:focus-visible,
                                            .social-count:focus-visible {
                                                outline: 2px solid #0969da;
                                                outline-offset: -2px
                                            }

                                            .btn {
                                                color: #25292e;
                                                background-color: #ebf0f4;
                                                border-color: #d1d9e0;
                                                background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg'%3e%3clinearGradient id='o' x2='0' y2='1'%3e%3cstop stop-color='%23f6f8fa'/%3e%3cstop offset='90%25' stop-color='%23ebf0f4'/%3e%3c/linearGradient%3e%3crect width='100%25' height='100%25' fill='url(%23o)'/%3e%3c/svg%3e");
                                                background-image: -moz-linear-gradient(top, #f6f8fa, #ebf0f4 90%);
                                                background-image: linear-gradient(180deg, #f6f8fa, #ebf0f4 90%);
                                                filter: progid:DXImageTransform.Microsoft.Gradient(startColorstr='#FFF6F8FA', endColorstr='#FFEAEFF3')
                                            }

                                            :root .btn {
                                                filter: none
                                            }

                                            .btn:hover,
                                            .btn:focus {
                                                background-color: #e5eaee;
                                                background-position: 0 -0.5em;
                                                border-color: #d1d9e0;
                                                background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg'%3e%3clinearGradient id='o' x2='0' y2='1'%3e%3cstop stop-color='%23eff2f5'/%3e%3cstop offset='90%25' stop-color='%23e5eaee'/%3e%3c/linearGradient%3e%3crect width='100%25' height='100%25' fill='url(%23o)'/%3e%3c/svg%3e");
                                                background-image: -moz-linear-gradient(top, #eff2f5, #e5eaee 90%);
                                                background-image: linear-gradient(180deg, #eff2f5, #e5eaee 90%);
                                                filter: progid:DXImageTransform.Microsoft.Gradient(startColorstr='#FFEFF2F5', endColorstr='#FFE4E9ED')
                                            }

                                            :root .btn:hover,
                                            :root .btn:focus {
                                                filter: none
                                            }

                                            .btn:active {
                                                background-color: #e6eaef;
                                                border-color: #d1d9e0;
                                                background-image: none;
                                                filter: none
                                            }

                                            .social-count {
                                                color: #25292e;
                                                background-color: #fff;
                                                border-color: #d1d9e0
                                            }

                                            .social-count:hover,
                                            .social-count:focus {
                                                color: #0969da
                                            }

                                            .octicon-heart {
                                                color: #bf3989
                                            }
                                        </style>
                                        <div class="widget widget-lg"><a class="btn" href="https://github.com/themeselection/sneat-html-admin-template-free" rel="noopener" target="_blank" aria-label="Star themeselection/sneat-html-admin-template-free on GitHub">
                                                <svg viewBox="0 0 16 16" width="16" height="16" class="octicon octicon-star" aria-hidden="true">
                                                    <path d="M8 .25a.75.75 0 0 1 .673.418l1.882 3.815 4.21.612a.75.75 0 0 1 .416 1.279l-3.046 2.97.719 4.192a.751.751 0 0 1-1.088.791L8 12.347l-3.766 1.98a.75.75 0 0 1-1.088-.79l.72-4.194L.818 6.374a.75.75 0 0 1 .416-1.28l4.21-.611L7.327.668A.75.75 0 0 1 8 .25Zm0 2.445L6.615 5.5a.75.75 0 0 1-.564.41l-3.097.45 2.24 2.184a.75.75 0 0 1 .216.664l-.528 3.084 2.769-1.456a.75.75 0 0 1 .698 0l2.77 1.456-.53-3.084a.75.75 0 0 1 .216-.664l2.24-2.183-3.096-.45a.75.75 0 0 1-.564-.41L8 2.694Z"></path>
                                                </svg>&nbsp;<span>Star</span></a><a class="social-count" href="https://github.com/themeselection/sneat-bootstrap-html-admin-template-free/stargazers" rel="noopener" target="_blank" aria-label="1175 stargazers on GitHub">1,175</a></div>
                                    </template></span>
                            </li>

                            <!-- User -->
                            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                                    <div class="avatar avatar-online">
                                        <img src="../assets/img/avatars/1.png" alt="" class="w-px-40 h-auto rounded-circle">
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0 me-3">
                                                    <div class="avatar avatar-online">
                                                        <img src="../assets/img/avatars/1.png" alt="" class="w-px-40 h-auto rounded-circle">
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <span class="fw-semibold d-block">
                                                        <!-- John Doe -->
                                                        <?= esc(session()->get('auth.nickname') ?? '') ?>
                                                    </span>
                                                    <small class="text-muted"><?= esc(session()->get('auth.rol') ?? '') ?></small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider"></div>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="<?= base_url('admin/logout') ?>">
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
                <!-- / Navar -->
                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->

                    <div class="container-xxl flex-grow-1 container-p-y">
                        <!-- Layout Demo -->
                        <?= $this->renderSection('contenido') ?>
                        <!--/ Layout Demo -->
                    </div>
                    <!-- / Content -->

                    <!-- Footer -->
                    <footer class="content-footer footer bg-footer-theme">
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
                    </footer>
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->

    <script src="<?= base_url('assets/js/libs/jquery/jquery') ?>"></script>
    <script src="<?= base_url('assets/js/libs/popper/popper') ?>"></script>
    <script src="<?= base_url('assets/js/bootstrap') ?>"></script>
    <script src="<?= base_url('assets/js/libs/perfect-scrollbar/perfect-scrollbar') ?>"></script>
    <script src="<?= base_url('assets/js/menu') ?>"></script>
    <script src="<?= base_url('assets/js/main') ?>"></script>
</body>

</html>