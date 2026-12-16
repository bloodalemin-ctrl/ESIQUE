<?php $pageTitle = htmlspecialchars($trabajo['titulo']) . ' - ESIQIE'; ?>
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
                    <a href="index.php" class="btn-secondary">Volver al catálogo</a>
                </div>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            <article class="detalle-trabajo">
                <div class="detalle-header">
                    <h2><?php echo htmlspecialchars($trabajo['titulo']); ?></h2>
                    <?php if (!empty($trabajo['area_nombre'])): ?>
                        <span class="detalle-area"><?php echo htmlspecialchars($trabajo['area_nombre']); ?></span>
                    <?php endif; ?>
                </div>

                <?php if (!empty($trabajo['fecha_titulacion'])): ?>
                    <div class="detalle-meta">
                        <div class="meta-item">
                            <strong>Fecha de publicación:</strong>
                            <?php echo date('d/m/Y', strtotime($trabajo['fecha_titulacion'])); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($trabajo['autores'])): ?>
                    <div class="detalle-section">
                        <h3>Autores</h3>
                        <ul class="autores-list">
                            <?php foreach ($trabajo['autores'] as $autor): ?>
                                <li>
                                    <strong><?php echo htmlspecialchars(trim($autor['nombre'] . ' ' . ($autor['apellidos'] ?? ''))); ?></strong>
                                    <?php if (!empty($autor['boleta'])): ?>
                                        <span>Boleta: <?php echo htmlspecialchars($autor['boleta']); ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($autor['carrera_nombre'])): ?>
                                        <span> - <?php echo htmlspecialchars($autor['carrera_nombre']); ?></span>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (!empty($trabajo['directores'])): ?>
                    <div class="detalle-section">
                        <h3>Directores</h3>
                        <ul class="directores-list">
                            <?php foreach ($trabajo['directores'] as $director): ?>
                                <li>
                                    <?php echo $director['tipo'] == 'director' ? 'Director: ' : 'Codirector: '; ?>
                                    <strong><?php echo htmlspecialchars($director['nombre']); ?></strong>
                                    <?php if (!empty($director['grado_academico'])): ?>
                                        <span> - <?php echo htmlspecialchars($director['grado_academico']); ?></span>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (!empty($trabajo['numero_registro'])): ?>
                    <div class="detalle-section">
                        <h3>Número de Registro</h3>
                        <p class="numero-registro"><strong><?php echo htmlspecialchars($trabajo['numero_registro']); ?></strong></p>
                    </div>
                <?php endif; ?>

                <?php if (!empty($trabajo['palabras_clave'])): ?>
                    <div class="detalle-section">
                        <h3>Palabras clave</h3>
                        <div class="palabras-clave">
                            <?php
                            $palabras = explode(',', $trabajo['palabras_clave']);
                            foreach ($palabras as $palabra):
                                if (!empty(trim($palabra))):
                            ?>
                                <span class="palabra-tag"><?php echo htmlspecialchars(trim($palabra)); ?></span>
                            <?php
                                endif;
                            endforeach;
                            ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Tabla de resumen y visualización previa -->
                <table class="detalle-table">
                    <tr>
                        <td class="detalle-resumen-cell">
                            <?php if (!empty($trabajo['resumen'])): ?>
                                <h3>Resumen</h3>
                                <div class="resumen-text">
                                    <?php 
                                    // Dividir el resumen en párrafos por saltos de línea dobles o simples
                                    $resumen = trim($trabajo['resumen']);
                                    // Primero normalizar los saltos de línea
                                    $resumen = str_replace(["\r\n", "\r"], "\n", $resumen);
                                    // Dividir por dobles saltos de línea (párrafos)
                                    $parrafos = preg_split('/\n\s*\n/', $resumen);
                                    
                                    foreach ($parrafos as $parrafo):
                                        $parrafo = trim($parrafo);
                                        if (!empty($parrafo)):
                                            // Reemplazar saltos de línea simples dentro del párrafo por espacios
                                            $parrafo = preg_replace('/\n/', ' ', $parrafo);
                                            // Limpiar múltiples espacios
                                            $parrafo = preg_replace('/\s+/', ' ', $parrafo);
                                    ?>
                                        <p><?php echo htmlspecialchars($parrafo); ?></p>
                                    <?php 
                                        endif;
                                    endforeach; 
                                    ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="detalle-pdf-cell">
                            <?php if (!empty($trabajo['archivo_pdf'])): ?>
                                <iframe 
                                    src="uploads/<?php echo htmlspecialchars($trabajo['archivo_pdf']); ?>#page=1&view=FitH" 
                                    class="pdf-viewer"
                                    title="Vista previa del PDF">
                                </iframe>
                            <?php else: ?>
                                <div class="pdf-not-available">
                                    <p>Vista previa no disponible</p>
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>

                <!-- Botón de descarga al final -->
                <div class="detalle-actions">
                    <a href="download.php?id=<?php echo $trabajo['id']; ?>" class="btn-primary" target="_blank">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" y1="15" x2="12" y2="3"></line>
                        </svg>
                        Descargar PDF
                    </a>
                </div>
            </article>
        </div>
    </main>

    <?php require_once __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
