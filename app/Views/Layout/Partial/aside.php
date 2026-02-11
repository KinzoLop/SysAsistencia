<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme" data-bg-class="bg-menu-theme">
    <div class="app-brand demo" style="justify-content: center;">
        <a href="#" class="app-brand-link">
            <span class="app-brand-logo demo">
                <img src="<?= empresa_url(session()->get('empresa_contexto.logo') ?? '') ?>" alt="<?= session()->get('auth.razon_social') ?>">
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2">
            </span>
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1 overflow-auto">
        <li>
            <div class="dropdown-divider"></div>
        </li>
        <li class="menu-item">
            <a href="javascript:void(0);" class="menu-link">
                <i class="menu-icon tf-icons bx bx-buildings"></i>
                <div data-i18n="Layouts">
                    <b><?= esc(session()->get('auth.razon_social') ?? '') ?></b>
                </div>
            </a>
        </li>
        <li>
            <div class="dropdown-divider"></div>
        </li>
        <!-- Dashboard -->
        <li class="menu-item <?= uri_string() == 'Portal/dashboard' ? "active" : "" ?>">
            <a href="<?= empresa_url('Portal/dashboard') ?>" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Dashboard</div>
            </a>
        </li>
        <!-- Configuración -->
        <li class="menu-item">
            <a href="cards-basic.html" class="menu-link">
                <i class='menu-icon tf-icons bx bx-cog'></i>
                <div data-i18n="Basic">Configuración</div>
            </a>
        </li>
        <!-- Reportes -->
        <!-- <li class="menu-item active open"> -->
        <li class="menu-item <?= (uri_string() == 'Portal/asistencias' || uri_string() == 'Portal/jornadas') ? "active open" : "" ?>">
            <a href="javascript:void(0)" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-detail"></i>
                <div data-i18n="User interface">Reportes</div>
            </a>
            <ul class="menu-sub">
                <!-- <li class="menu-item active"> -->
                <li class="menu-item <?= uri_string() == 'Portal/asistencias' ? "active" : "" ?>">
                    <a href="<?= empresa_url('Portal/asistencias') ?>" class="menu-link">
                        <div data-i18n="Without menu">Asistencia</div>
                    </a>
                </li>
                <li class="menu-item <?= uri_string() == 'Portal/jornadas' ? "active" : "" ?>">
                    <a href="<?= empresa_url('Portal/jornadas') ?>" class="menu-link">
                        <div data-i18n="Without navbar">Horas Trabajadas</div>
                    </a>
                </li>
                <!--
                <li class="menu-item">
                    <a href="layouts-container.html" class="menu-link">
                        <div data-i18n="Container">Container</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="layouts-fluid.html" class="menu-link">
                        <div data-i18n="Fluid">Fluid</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="layouts-blank.html" class="menu-link">
                        <div data-i18n="Blank">Blank</div>
                    </a>
                </li> -->
            </ul>
        </li>
        <!-- Empleados -->
        <li class="menu-item <?= uri_string() == 'Portal/empleados' ? "active" : "" ?>">
            <a href="<?= empresa_url('Portal/empleados') ?>" class="menu-link">
                <i class="menu-icon tf-icons bx bx-group"></i>
                <div data-i18n="Basic">Empleados</div>
            </a>
        </li>
        <!-- Usuarios -->
        <li class="menu-item <?= uri_string() == 'Portal/usuarios' ? "active" : "" ?>">
            <a href="<?= empresa_url('Portal/usuarios') ?>" class="menu-link">
                <!-- <i class="menu-icon tf-icons bx bx-group"></i> -->
                <i class='menu-icon tf-icons bx bx-user-circle'></i>
                <div data-i18n="Basic">Usuarios</div>
            </a>
        </li>
    </ul>
</aside>