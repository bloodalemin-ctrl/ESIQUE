<?php $pageTitle = 'Verificar Email - ESIQIE'; ?>
<?php require_once __DIR__ . '/partials/head.php'; ?>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <img src="imagenes/escudo.png" alt="ESIQIE Logo" class="login-logo">
                <h2>Verificación de Cuenta</h2>
            </div>

            <div class="verification-message">
                <?php if ($success): ?>
                    <div class="alert alert-success" style="text-align: center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-bottom: 20px;">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        <h3>¡Cuenta Verificada!</h3>
                        <p><?php echo htmlspecialchars($message); ?></p>
                    </div>
                <?php else: ?>
                    <div class="alert alert-error" style="text-align: center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-bottom: 20px;">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        <h3>Error de Verificación</h3>
                        <p><?php echo htmlspecialchars($message); ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="login-footer" style="text-align: center; margin-top: 30px;">
                <a href="login.php" class="btn-primary">Ir al inicio de sesión</a>
            </div>
        </div>
    </div>

    <script>
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>
</body>
</html>
