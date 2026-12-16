<?php $pageTitle = 'Recuperar Contraseña - ESIQIE'; ?>
<?php 
require_once __DIR__ . '/partials/head.php';
require_once __DIR__ . '/../../config/email.php';
?>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <img src="imagenes/escudo.png" alt="ESIQIE Logo" class="login-logo">
                <h2>Recuperar Contraseña</h2>
                <p>Ingresa tu correo electrónico</p>
            </div>

            <?php
            session_start();
            if (isset($_SESSION['error'])):
            ?>
                <div class="alert alert-error">
                    <?php 
                    echo htmlspecialchars($_SESSION['error']); 
                    unset($_SESSION['error']);
                    ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?php 
                    echo htmlspecialchars($_SESSION['success']); 
                    unset($_SESSION['success']);
                    ?>
                </div>
            <?php endif; ?>

            <form action="forgot_password.php" method="POST" class="login-form">
                <input type="hidden" name="action" value="forgot_password">
                
                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" id="email" name="email" class="form-control" required autofocus placeholder="tu@correo.com">
                    <small class="form-text">Ingresa el correo asociado a tu cuenta de administrador</small>
                </div>

                <div class="form-group recaptcha-container">
                    <div class="g-recaptcha" data-sitekey="<?php echo RECAPTCHA_SITE_KEY; ?>"></div>
                </div>

                <button type="submit" class="btn-primary btn-block">Enviar instrucciones</button>
            </form>

            <div class="login-footer">
                <a href="login.php" class="btn-link">← Volver al inicio de sesión</a>
            </div>
        </div>
    </div>

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script>
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>
</body>
</html>
