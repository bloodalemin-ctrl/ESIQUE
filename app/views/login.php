<?php $pageTitle = 'Iniciar Sesión - ESIQIE'; ?>
<?php require_once __DIR__ . '/partials/head.php'; ?>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <img src="imagenes/escudo.png" alt="ESIQIE Logo" class="login-logo">
                <h2>Panel Administrativo</h2>
                <p>Catálogo de Trabajos Terminales ESIQIE</p>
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

            <form action="login.php" method="POST" class="login-form">
                <input type="hidden" name="action" value="login">
                
                <div class="form-group">
                    <label for="username">Usuario</label>
                    <input type="text" id="username" name="username" class="form-control" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>

                <button type="submit" class="btn-primary btn-block">Iniciar sesión</button>
                
                <div class="forgot-password-link">
                    <a href="forgot_password.php">¿Olvidaste tu contraseña?</a>
                </div>
            </form>

            <div class="login-footer">
                <a href="index.php" class="btn-link">← Volver al catálogo</a>
            </div>
        </div>
    </div>

    <script>
        // Theme handling for login page
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>
</body>
</html>
