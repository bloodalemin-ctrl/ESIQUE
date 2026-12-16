<?php $pageTitle = 'Panel Administrativo - ESIQIE'; ?>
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
                        <h1>Panel administrativo</h1>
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
                <a href="admin.php?section=trabajos" class="nav-tab active">Trabajos</a>
                <a href="admin.php?section=usuarios" class="nav-tab">Usuarios</a>
            </div>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?php 
                    echo htmlspecialchars($_SESSION['success']); 
                    unset($_SESSION['success']);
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
                <h2>Gestión de Trabajos Terminales</h2>
                <a href="admin.php?action=create" class="btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Nuevo Trabajo
                </a>
            </div>

            <div class="table-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Título</th>
                            <th>Área</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($trabajos)): ?>
                            <tr>
                                <td colspan="5" class="text-center">No hay trabajos registrados</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($trabajos as $trabajo): ?>
                                <tr>
                                    <td><?php echo $trabajo['id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($trabajo['titulo']); ?></strong>
                                    </td>
                                    <td><?php echo htmlspecialchars($trabajo['area_nombre'] ?? 'N/A'); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($trabajo['fecha_titulacion'])); ?></td>
                                    <td class="actions">
                                        <a href="detalle.php?id=<?php echo $trabajo['id']; ?>" class="btn-icon" title="Ver">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </a>
                                        <a href="admin.php?action=edit&id=<?php echo $trabajo['id']; ?>" class="btn-icon btn-edit" title="Editar">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                            </svg>
                                        </a>
                                        <form method="POST" action="admin.php?action=delete&id=<?php echo (int)$trabajo['id']; ?>" style="display:inline" onsubmit="return confirm('¿Está seguro de eliminar este trabajo?')">
                                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
                                            <button type="submit" class="btn-icon btn-delete" title="Eliminar" style="background:none;border:none;cursor:pointer">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                            </svg>
                                        </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($totalPages > 1): ?>
                <nav class="pagination">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="?page=<?php echo $i; ?>" class="page-link <?php echo $page == $i ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                </nav>
            <?php endif; ?>
        </div>
    </main>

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

    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> ESIQIE - Instituto Politécnico Nacional</p>
        </div>
    </footer>

    <script src="public/js/main.js"></script>
    <script>
        // Modal de perfil
        const profileModal = document.getElementById('profileModal');
        const openProfileBtn = document.getElementById('openProfileModal');
        
        if (openProfileBtn) {
            openProfileBtn.addEventListener('click', () => {
                profileModal.style.display = 'flex';
            });
        }
        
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

        // Cerrar modal al hacer clic fuera
        window.addEventListener('click', (e) => {
            if (e.target === profileModal) {
                closeProfileModal();
            }
        });
    </script>
</body>
</html>
