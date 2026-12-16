<?php $pageTitle = 'Restablecer Contraseña - ESIQIE'; ?>
<?php require_once __DIR__ . '/partials/head.php'; ?>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <img src="imagenes/escudo.png" alt="ESIQIE Logo" class="login-logo">
                <h2>Restablecer Contraseña</h2>
                <p>Ingresa tu nueva contraseña</p>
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

            <form action="reset_password.php" method="POST" class="login-form">
                <input type="hidden" name="action" value="reset_password">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($_GET['token'] ?? ''); ?>">
                
                <div class="form-group">
                    <label for="password">Nueva Contraseña</label>
                    <input type="password" id="password" name="password" class="form-control" required autofocus minlength="6">
                    <small class="form-text">Mínimo 6 caracteres</small>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirmar Contraseña</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required minlength="6">
                </div>

                <button type="submit" class="btn-primary btn-block">Restablecer Contraseña</button>
            </form>

            <div class="login-footer">
                <a href="login.php" class="btn-link">← Volver al inicio de sesión</a>
            </div>
        </div>
    </div>

    <script>
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
        
        // Validar que las contraseñas coincidan
        const form = document.querySelector('.login-form');
        form.addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Las contraseñas no coinciden');
            }
        });
    </script>
</body>
</html>
