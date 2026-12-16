<?php $pageTitle = 'Gestión de Usuarios - ESIQIE'; ?>
<?php require_once __DIR__ . '/../partials/head.php'; ?>
<body>
    <?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
    ?>

    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo-section">
                    <img src="imagenes/escudo.png" alt="ESIQIE Logo" class="logo-esiqie">
                    <div class="header-text">
                        <h1>Panel Administrativo</h1>
                        <p>Usuario: <?php echo htmlspecialchars($_SESSION['nombre']); ?></p>
                    </div>
                </div>
                <div class="header-actions">
                    <button id="themeToggle" class="theme-toggle" aria-label="Cambiar tema">
                        <svg class="sun-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="5"></circle>
                            <line x1="12" y1="1" x2="12" y2="3"></line>
                            <line x1="12" y1="21" x2="12" y2="23"></line>
                            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                            <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                            <line x1="1" y1="12" x2="3" y2="12"></line>
                            <line x1="21" y1="12" x2="23" y2="12"></line>
                            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                            <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                        </svg>
                        <svg class="moon-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                        </svg>
                    </button>
                    <button id="openProfileModal" class="btn-secondary">Mi Perfil</button>
                    <a href="index.php" class="btn-secondary">Ver catálogo</a>
                    <a href="logout.php" class="btn-danger">Cerrar sesión</a>
                </div>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            <!-- Navegación de secciones -->
            <div class="admin-navigation">
                <a href="admin.php?section=trabajos" class="nav-tab">Trabajos</a>
                <a href="admin.php?section=usuarios" class="nav-tab active">Usuarios</a>
            </div>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?php 
                    echo htmlspecialchars($_SESSION['success']); 
                    unset($_SESSION['success']);
                    ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <?php 
                    echo htmlspecialchars($_SESSION['error']); 
                    unset($_SESSION['error']);
                    ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['errors'])): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($_SESSION['errors'] as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php unset($_SESSION['errors']); ?>
                </div>
            <?php endif; ?>

            <div class="admin-header">
                <h2>Gestión de Administradores</h2>
                <button id="openNewUserModal" class="btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Nuevo Administrador
                </button>
            </div>

            <div class="table-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Verificado</th>
                            <th>Fecha Creación</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($usuarios)): ?>
                            <tr>
                                <td colspan="7" class="text-center">No hay usuarios registrados</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($usuarios as $usuario): ?>
                                <tr>
                                    <td><?php echo $usuario['id']; ?></td>
                                    <td><?php echo htmlspecialchars($usuario['username']); ?></td>
                                    <td><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                                    <td>
                                        <?php if ($usuario['email_verified']): ?>
                                            <span class="badge badge-success">✓ Verificado</span>
                                        <?php else: ?>
                                            <span class="badge badge-warning">⚠ Pendiente</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($usuario['fecha_creacion'])); ?></td>
                                    <td>
                                        <?php if ($usuario['id'] != $_SESSION['user_id']): ?>
                                            <form method="POST" action="admin.php?section=usuarios&action=delete&id=<?php echo (int)$usuario['id']; ?>" style="display:inline" onsubmit="return confirm('¿Estás seguro de eliminar este usuario?')">
                                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
                                                <button type="submit" class="btn-danger btn-small">Eliminar</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="badge badge-info">Tu cuenta</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Modal para nuevo usuario -->
    <div id="newUserModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Crear Nuevo Administrador</h3>
                <button class="modal-close" onclick="closeNewUserModal()">&times;</button>
            </div>
            <form method="POST" action="admin.php?section=usuarios">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
                <input type="hidden" name="action" value="register">
                
                <div class="form-group">
                    <label for="username">Nombre de Usuario *</label>
                    <input type="text" id="username" name="username" class="form-control" required minlength="3">
                </div>

                <div class="form-group">
                    <label for="nombre">Nombre Completo *</label>
                    <input type="text" id="nombre" name="nombre" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="email">Correo Electrónico *</label>
                    <input type="email" id="email" name="email" class="form-control" required>
                    <small class="form-text">Se enviará un correo de verificación a esta dirección</small>
                </div>

                <div class="form-group">
                    <label for="password">Contraseña *</label>
                    <input type="password" id="password" name="password" class="form-control" required minlength="6">
                    <small class="form-text">Mínimo 6 caracteres</small>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeNewUserModal()">Cancelar</button>
                    <button type="submit" class="btn-primary">Crear Administrador</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal de Perfil -->
    <div id="profileModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Mi Perfil</h3>
                <button class="modal-close" onclick="closeProfileModal()">&times;</button>
            </div>
            
            <div class="profile-tabs">
                <button class="tab-button active" onclick="showTab('profile')">Información</button>
                <button class="tab-button" onclick="showTab('password')">Cambiar Contraseña</button>
            </div>

            <!-- Tab de Información -->
            <div id="profile-tab" class="tab-content active">
                <form method="POST" action="admin.php">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
                    <input type="hidden" name="action" value="update_profile">
                    
                    <div class="form-group">
                        <label for="profile_username">Nombre de Usuario</label>
                        <input type="text" id="profile_username" name="username" class="form-control" 
                               value="<?php echo htmlspecialchars($_SESSION['username']); ?>" required minlength="3">
                    </div>

                    <div class="form-group">
                        <label for="profile_nombre">Nombre Completo</label>
                        <input type="text" id="profile_nombre" name="nombre" class="form-control" 
                               value="<?php echo htmlspecialchars($_SESSION['nombre']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Correo Electrónico</label>
                        <input type="email" class="form-control" 
                               value="<?php echo htmlspecialchars($_SESSION['email']); ?>" disabled>
                        <small class="form-text">El correo electrónico no se puede cambiar</small>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-secondary" onclick="closeProfileModal()">Cancelar</button>
                        <button type="submit" class="btn-primary">Guardar Cambios</button>
                    </div>
                </form>
            </div>

            <!-- Tab de Contraseña -->
            <div id="password-tab" class="tab-content">
                <form method="POST" action="admin.php">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
                    <input type="hidden" name="action" value="change_password">
                    
                    <div class="form-group">
                        <label for="current_password">Contraseña Actual *</label>
                        <input type="password" id="current_password" name="current_password" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="new_password">Nueva Contraseña *</label>
                        <input type="password" id="new_password" name="new_password" class="form-control" required minlength="6">
                        <small class="form-text">Mínimo 6 caracteres</small>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirmar Nueva Contraseña *</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" required minlength="6">
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-secondary" onclick="closeProfileModal()">Cancelar</button>
                        <button type="submit" class="btn-primary">Cambiar Contraseña</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="public/js/main.js"></script>
    <script>
        // Modal de nuevo usuario
        const newUserModal = document.getElementById('newUserModal');
        const openNewUserBtn = document.getElementById('openNewUserModal');
        
        openNewUserBtn.addEventListener('click', () => {
            newUserModal.style.display = 'flex';
        });
        
        function closeNewUserModal() {
            newUserModal.style.display = 'none';
        }

        // Modal de perfil
        const profileModal = document.getElementById('profileModal');
        const openProfileBtn = document.getElementById('openProfileModal');
        
        openProfileBtn.addEventListener('click', () => {
            profileModal.style.display = 'flex';
        });
        
        function closeProfileModal() {
            profileModal.style.display = 'none';
        }

        // Tabs del perfil
        function showTab(tabName) {
            const tabs = document.querySelectorAll('.tab-content');
            const buttons = document.querySelectorAll('.tab-button');
            
            tabs.forEach(tab => tab.classList.remove('active'));
            buttons.forEach(btn => btn.classList.remove('active'));
            
            document.getElementById(tabName + '-tab').classList.add('active');
            event.target.classList.add('active');
        }

        // Cerrar modales al hacer clic fuera
        window.addEventListener('click', (e) => {
            if (e.target === newUserModal) {
                closeNewUserModal();
            }
            if (e.target === profileModal) {
                closeProfileModal();
            }
        });
    </script>
</body>
</html>
