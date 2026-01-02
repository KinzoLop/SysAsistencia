<div class="card">
    <div class="card-body">
        <!-- Logo -->
        <div class="app-brand justify-content-center">
            <a href="index.html" class="app-brand-link gap-2">
                <span class="app-brand-logo demo">
                    Logo/imagen/svg
                </span>
                <span class="app-brand-text demo text-body fw-bolder">
                    <?= esc($nombre_empresa) ?>
                </span>
            </a>
        </div>
        <!-- /Logo -->
        <h4 class="mb-2">¡Bienvenido! 👋</h4>
        <p class="mb-4">Por favor, utiliza tu correo registrado para tu asistencia</p>

        <?php if (session()->get('procesoAsistencia')) : ?>
            <div class="alert alert-success alert-dismissible" role="alert">
                <strong>¡Registro de asistencia completado!</strong> Gracias.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if (isset(session()->get('_ci_validation_errors')['otp_email'])) : ?>
            <div class="alert alert-danger alert-dismissible" role="alert">
                <strong><?= session('_ci_validation_errors')['otp_email'] ?></strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->get('validacion')): ?>
            <div class="alert alert-danger alert-dismissible" role="alert">
                <strong><?= session()->get('validacion') ?></strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->get('correo')): ?>
            <div class="alert alert-success alert-dismissible" role="alert">
                <strong><?= session()->get('correo') ?></strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->get('error')): ?>
            <div class="alert alert-success alert-dismissible" role="alert">
                <strong><?= session()->get('error') ?></strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <form id="formAuthSendEmail" class="my-3" action="<?= base_url('otp/sendCode') ?>" method="POST">
            <div class="mb-3">
                <label for="otp_email" class="form-label">Email</label>
                <div class="input-group">
                    <input type="text" id="otp_email" name="otp_email" class="form-control" placeholder="Ingresa tu correo" <?= session()->get('correo') ? "disabled" : "" ?>>
                    <button type="submit" id="btn_sendCode" name="btn_sendCode" class="btn btn-outline-primary" <?= session()->get('correo') ? "disabled" : "" ?>>Enviar código</button>
                </div>
            </div>
        </form>

        <form id="formAuthEmail" class="my-3" action="<?= base_url('login/email') ?>" method="POST">
            <div class="mb-3">
                <label for="otp_codigo" class="form-label">Código</label>
                <input type="text" id="otp_codigo" name="otp_codigo" class="form-control" maxlength="6" placeholder="______" style="font-size: 1.1rem;text-align: center;letter-spacing: 10px;text-transform: uppercase;">
                <small>Si ya cuentas con un código generado hace en los últimos 5 minutos, puedes utilizarlo para iniciar sesión.</small>
            </div>
            <div class="mb-3">
                <button type="submit" id="btn_signin" name="btn_signin" class="btn btn-primary d-grid w-100">Iniciar sesión</button>
            </div>
        </form>
    </div>
</div>