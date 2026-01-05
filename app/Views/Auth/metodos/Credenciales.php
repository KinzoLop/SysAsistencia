<div class="card">
    <div class="card-body">
        <!-- Logo -->
        <div class="app-brand justify-content-center">
            <a href="index.html" class="app-brand-link gap-2" style="display: flex;flex-direction: column;">
                <span class="app-brand-logo demo">
                    <img src="<?= empresa_url($logo) ?>" alt="<?= esc($nombre_empresa) ?>">
                </span>
                <span class="app-brand-text demo text-body fw-bolder">
                    <?= esc($nombre_empresa) ?>
                </span>
            </a>
        </div>
        <!-- /Logo -->
        <h4 class="mb-2">¡Bienvenido! 👋</h4>
        <p class="mb-4">Por favor, ingresa con tu cuenta para registrar tu asistencia</p>

        <?php if (session()->get('error')) : ?>
            <div class="alert alert-danger alert-dismissible" role="alert">
                Credenciales incorrectas. Inténtalo de nuevo.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php //if (session()->get('procesoAsistencia')) : 
        ?>
        <!-- <div class="alert alert-success alert-dismissible" role="alert">
                <strong>¡Registro de asistencia completado!</strong> Gracias.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div> -->
        <?php //endif; 
        ?>

        <form id="formAuthCredenciales" class="my-3" action="<?= base_url('login/credenciales') ?>" method="POST">
            <div class="mb-3">
                <label for="nickname" class="form-label">Usuario</label>
                <input type="text" class="form-control" id="nickname" name="nickname" placeholder="Ingresa tu nombre de usuario" autofocus="">
            </div>
            <div class="mb-3 form-password-toggle">
                <div class="d-flex justify-content-between">
                    <label class="form-label" for="password">Contraseña</label>
                    <!-- <a href="auth-forgot-password-basic.html">
                        <small>Forgot Password?</small>
                    </a> -->
                </div>
                <div class="input-group input-group-merge">
                    <input type="Cre_password" id="Cre_password" class="form-control" name="Cre_password" placeholder="Contraseña" aria-describedby="Cre_password">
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