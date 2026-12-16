<?php $pageTitle = 'CTTST - ESIQIE'; ?>
<?php require_once __DIR__ . '/partials/head.php'; ?>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <img src="imagenes/ipn.png" alt="IPN Logo" class="logo-ipn">
                <div class="header-text">
                    <h1>Instituto Politécnico Nacional</h1>
                    <h5>Escuela Superior de Ingeniería Química e Industrias Extractivas</h5>
                </div>
                <img src="imagenes/escudo.png" alt="ESIQIE Logo" class="logo-esiqie">
                <div class="header-spacer"></div>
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
                    <a href="login.php" class="btn-admin">Administración</a>
                </div>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            <section class="hero">
                <h2>Catálogo de trabajos terminales</h2>
                <p>Explora los trabajos de titulación de los seminarios de ESIQIE</p>
            </section>

            <section class="search-section">
                <form action="busqueda.php" method="GET" class="search-form">
                    <div class="search-bar">
                        <input type="text" name="q" placeholder="Buscar por título, resumen o palabras clave..." class="search-input">
                        <button type="submit" class="btn-search">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="m21 21-4.35-4.35"></path>
                            </svg>
                            Buscar
                        </button>
                    </div>
                    <button type="button" class="btn-advanced" id="toggleAdvanced">Búsqueda avanzada</button>
                    
                    <div class="advanced-search" id="advancedSearch" style="display: none;">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="autor">Autor</label>
                                <input type="text" id="autor" name="autor" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="director">Director</label>
                                <input type="text" id="director" name="director" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="area">Área</label>
                                <select id="area" name="area" class="form-control">
                                    <option value="">Todas las áreas</option>
                                    <?php
                                    require_once __DIR__ . '/../models/Area.php';
                                    $areaModel = new Area();
                                    $areas = $areaModel->getAll();
                                    foreach ($areas as $area) {
                                        echo '<option value="' . $area['id'] . '">' . htmlspecialchars($area['nombre']) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="anio">Año</label>
                                <input type="number" id="anio" name="anio" class="form-control" min="1980" max="<?php echo date('Y'); ?>">
                            </div>
                        </div>
                    </div>
                </form>
            </section>

            <div class="view-controls">
                <button id="viewGrid" class="view-btn active" title="Vista en tarjetas">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                    </svg>
                </button>
                <button id="viewList" class="view-btn" title="Vista en lista">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="8" y1="6" x2="21" y2="6"></line>
                        <line x1="8" y1="12" x2="21" y2="12"></line>
                        <line x1="8" y1="18" x2="21" y2="18"></line>
                        <line x1="3" y1="6" x2="3.01" y2="6"></line>
                        <line x1="3" y1="12" x2="3.01" y2="12"></line>
                        <line x1="3" y1="18" x2="3.01" y2="18"></line>
                    </svg>
                </button>
            </div>

            <section class="trabajos-grid" id="trabajosContainer">
                <?php if (empty($trabajos)): ?>
                    <p class="no-results">No se encontraron trabajos registrados.</p>
                <?php else: ?>
                    <?php foreach ($trabajos as $trabajo): ?>
                        <article class="trabajo-card" data-id="<?php echo $trabajo['id']; ?>" data-titulo="<?php echo htmlspecialchars($trabajo['titulo']); ?>" data-fecha="<?php echo date('d/m/Y', strtotime($trabajo['fecha_titulacion'])); ?>">
                            <div class="trabajo-header">
                                <h3 class="trabajo-titulo">
                                    <a href="detalle.php?id=<?php echo $trabajo['id']; ?>">
                                        <?php echo htmlspecialchars($trabajo['titulo']); ?>
                                    </a>
                                </h3>
                                <?php if ($trabajo['area_nombre']): ?>
                                    <span class="trabajo-area"><?php echo htmlspecialchars($trabajo['area_nombre']); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="trabajo-body">
                                <p class="trabajo-resumen">
                                    <?php echo htmlspecialchars(substr($trabajo['resumen'], 0, 200)) . '...'; ?>
                                </p>
                                <div class="trabajo-meta">
                                    <span class="meta-item">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                            <line x1="16" y1="2" x2="16" y2="6"></line>
                                            <line x1="8" y1="2" x2="8" y2="6"></line>
                                            <line x1="3" y1="10" x2="21" y2="10"></line>
                                        </svg>
                                        <?php echo date('d/m/Y', strtotime($trabajo['fecha_titulacion'])); ?>
                                    </span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>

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

    <?php require_once __DIR__ . '/partials/footer.php'; ?>

</body>
</html>
