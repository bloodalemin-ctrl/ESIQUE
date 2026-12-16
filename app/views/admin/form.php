<?php $pageTitle = (isset($trabajo) ? 'Editar' : 'Nuevo') . ' Trabajo - ESIQIE'; ?>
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
                        <p><?php echo isset($trabajo) ? 'Editar' : 'Nuevo'; ?> Trabajo Terminal</p>
                    </div>
                </div>
                <div class="header-spacer-admin"></div>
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
                    <a href="admin.php" class="btn-secondary">Regresar</a>
                </div>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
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

            <div class="form-container">
                <form action="<?php echo isset($trabajo) ? 'admin.php?action=update&id=' . $trabajo['id'] : 'admin.php?action=store'; ?>" 
                      method="POST" 
                      enctype="multipart/form-data" 
                      class="trabajo-form">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
                    
                    <section class="form-section">
                        <h3>Información General</h3>
                        
                        <div class="form-group">
                            <label for="titulo">Título del Trabajo *</label>
                            <input type="text" 
                                   id="titulo" 
                                   name="titulo" 
                                   class="form-control" 
                                   value="<?php echo isset($trabajo) ? htmlspecialchars($trabajo['titulo']) : ''; ?>" 
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="resumen">Resumen *</label>
                            <textarea id="resumen" 
                                      name="resumen" 
                                      class="form-control" 
                                      rows="8" 
                                      required><?php echo isset($trabajo) ? htmlspecialchars($trabajo['resumen']) : ''; ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="palabras_clave">Palabras Clave (separadas por comas)</label>
                            <input type="text" 
                                   id="palabras_clave" 
                                   name="palabras_clave" 
                                   class="form-control" 
                                   value="<?php echo isset($trabajo) ? htmlspecialchars($trabajo['palabras_clave']) : ''; ?>" 
                                   placeholder="química, procesos, análisis">
                        </div>

                        <div class="form-group">
                            <label for="numero_registro">Número de Registro *</label>
                            <input type="text" 
                                   id="numero_registro" 
                                   name="numero_registro" 
                                   class="form-control" 
                                   value="<?php echo isset($trabajo) ? htmlspecialchars($trabajo['numero_registro']) : ''; ?>" 
                                   placeholder="DES/ESIQIE/S/XXX-XX/XXXX-XXXX"
                                   style="text-transform: uppercase;"
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="area_id">Área de conocimiento</label>
                            <select id="area_id" name="area_id" class="form-control">
                                <option value="">Sin área</option>
                                <?php foreach ($areas as $area): ?>
                                    <option value="<?php echo (int)$area['id']; ?>"
                                        <?php echo (isset($trabajo) && (int)($trabajo['area_id'] ?? 0) === (int)$area['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($area['nombre']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="fecha_titulacion">Fecha de Publicación *</label>
                                <input type="date" 
                                       id="fecha_titulacion" 
                                       name="fecha_titulacion" 
                                       class="form-control" 
                                       value="<?php echo isset($trabajo) ? $trabajo['fecha_titulacion'] : ''; ?>" 
                                       required>
                            </div>

                            <div class="form-group">
                                <label for="archivo_pdf">Archivo PDF <?php echo !isset($trabajo) ? '*' : '(opcional)'; ?></label>
                                <input type="file" 
                                       id="archivo_pdf" 
                                       name="archivo_pdf" 
                                       class="form-control" 
                                       accept=".pdf" 
                                       <?php echo !isset($trabajo) ? 'required' : ''; ?>>
                                <?php if (isset($trabajo) && $trabajo['archivo_pdf']): ?>
                                    <small class="form-help">Archivo actual: <?php echo htmlspecialchars($trabajo['archivo_pdf']); ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </section>

                    <section class="form-section">
                        <h3>Autores</h3>
                        <div id="autoresContainer">
                            <?php 
                            if (isset($trabajo) && !empty($trabajo['autores'])): 
                                foreach ($trabajo['autores'] as $index => $autor):
                            ?>
                                <div class="autor-item">
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Nombre(s)</label>
                                            <input type="text" name="autores_nombres[]" class="form-control" value="<?php echo htmlspecialchars($autor['nombre']); ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Apellido(s)</label>
                                            <input type="text" name="autores_apellidos[]" class="form-control" value="<?php echo htmlspecialchars($autor['apellidos'] ?? ''); ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Boleta</label>
                                            <input type="text" name="autores_boleta[]" class="form-control" value="<?php echo htmlspecialchars($autor['boleta']); ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>Carrera</label>
                                            <select name="autores_carrera[]" class="form-control" onchange="checkOtraCarrera(this)" required>
                                                <option value="">Seleccionar</option>
                                                <?php foreach ($carreras as $carrera): ?>
                                                    <option value="<?php echo $carrera['id']; ?>" <?php echo $autor['carrera_id'] == $carrera['id'] ? 'selected' : ''; ?>>
                                                        <?php echo htmlspecialchars($carrera['nombre']); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                                <option value="otra">Otra (especificar)</option>
                                            </select>
                                            <input type="text" name="autores_carrera_otra[]" class="form-control" placeholder="Especificar carrera" style="display:none; margin-top:0.5rem;">
                                        </div>
                                        <button type="button" class="btn-remove" onclick="removeItem(this)">×</button>
                                    </div>
                                </div>
                            <?php 
                                endforeach;
                            else: 
                            ?>
                                <div class="autor-item">
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Nombre(s)</label>
                                            <input type="text" name="autores_nombres[]" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Apellido(s)</label>
                                            <input type="text" name="autores_apellidos[]" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Boleta</label>
                                            <input type="text" name="autores_boleta[]" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Carrera</label>
                                            <select name="autores_carrera[]" class="form-control" onchange="checkOtraCarrera(this)" required>
                                                <option value="">Seleccionar</option>
                                                <?php foreach ($carreras as $carrera): ?>
                                                    <option value="<?php echo $carrera['id']; ?>">
                                                        <?php echo htmlspecialchars($carrera['nombre']); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                                <option value="otra">Otra (especificar)</option>
                                            </select>
                                            <input type="text" name="autores_carrera_otra[]" class="form-control" placeholder="Especificar carrera" style="display:none; margin-top:0.5rem;">
                                        </div>
                                        <button type="button" class="btn-remove" onclick="removeItem(this)">×</button>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <button type="button" class="btn-secondary" onclick="addAutor()">+ Agregar Autor</button>
                    </section>

                    <section class="form-section">
                        <h3>Directores</h3>
                        <div id="directoresContainer">
                            <?php 
                            if (isset($trabajo) && !empty($trabajo['directores'])): 
                                foreach ($trabajo['directores'] as $index => $director):
                            ?>
                                <div class="director-item">
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Nombre Completo</label>
                                            <input type="text" name="directores_nombre[]" class="form-control" value="<?php echo htmlspecialchars($director['nombre']); ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Email</label>
                                            <input type="email" name="directores_email[]" class="form-control" value="<?php echo htmlspecialchars($director['email']); ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>Tipo</label>
                                            <select name="directores_tipo[]" class="form-control" required>
                                                <option value="director" <?php echo $director['tipo'] == 'director' ? 'selected' : ''; ?>>Director</option>
                                                <option value="codirector" <?php echo $director['tipo'] == 'codirector' ? 'selected' : ''; ?>>Codirector</option>
                                            </select>
                                        </div>
                                        <button type="button" class="btn-remove" onclick="removeItem(this)">×</button>
                                    </div>
                                </div>
                            <?php 
                                endforeach;
                            else: 
                            ?>
                                <div class="director-item">
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Nombre Completo</label>
                                            <input type="text" name="directores_nombre[]" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Email</label>
                                            <input type="email" name="directores_email[]" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Tipo</label>
                                            <select name="directores_tipo[]" class="form-control" required>
                                                <option value="director">Director</option>
                                                <option value="codirector">Codirector</option>
                                            </select>
                                        </div>
                                        <button type="button" class="btn-remove" onclick="removeItem(this)">×</button>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <button type="button" class="btn-secondary" onclick="addDirector()">+ Agregar Director</button>
                    </section>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">
                            <?php echo isset($trabajo) ? 'Actualizar' : 'Guardar'; ?> Trabajo
                        </button>
                        <a href="admin.php" class="btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> ESIQIE - Instituto Politécnico Nacional</p>
        </div>
    </footer>

    <script src="public/js/main.js"></script>
    <script src="public/js/form.js"></script>
</body>
</html>
