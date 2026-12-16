// Modo claro/oscuro
document.addEventListener('DOMContentLoaded', function() {
    console.log('Script main.js cargado correctamente');
    
    const themeToggle = document.getElementById('themeToggle');
    const html = document.documentElement;
    
    console.log('themeToggle encontrado:', themeToggle);
    console.log('Tema actual:', html.getAttribute('data-theme'));
    
    // Toggle theme
    if (themeToggle) {
        themeToggle.addEventListener('click', function() {
            console.log('Click en botón de tema detectado');
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            
            console.log('Cambiando de', currentTheme, 'a', newTheme);
            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
        });
    } else {
        console.error('Botón themeToggle no encontrado');
    }
    
    // Búsqueda avanzada toggle
    const toggleAdvanced = document.getElementById('toggleAdvanced');
    const advancedSearch = document.getElementById('advancedSearch');
    
    if (toggleAdvanced && advancedSearch) {
        toggleAdvanced.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            if (advancedSearch.style.display === 'none' || advancedSearch.style.display === '') {
                advancedSearch.style.display = 'block';
                toggleAdvanced.textContent = 'Ocultar Búsqueda Avanzada';
            } else {
                advancedSearch.style.display = 'none';
                toggleAdvanced.textContent = 'Búsqueda Avanzada';
            }
        });
    }

    // View mode toggle
    const viewGridBtn = document.getElementById('viewGrid');
    const viewListBtn = document.getElementById('viewList');
    const trabajosContainer = document.getElementById('trabajosContainer');
    
    if (viewGridBtn && viewListBtn && trabajosContainer) {
        // Load saved view preference
        const savedView = localStorage.getItem('trabajosView') || 'grid';
        if (savedView === 'list') {
            switchToListView();
        }

        viewGridBtn.addEventListener('click', function() {
            switchToGridView();
            localStorage.setItem('trabajosView', 'grid');
        });

        viewListBtn.addEventListener('click', function() {
            switchToListView();
            localStorage.setItem('trabajosView', 'list');
        });

        function switchToGridView() {
            viewGridBtn.classList.add('active');
            viewListBtn.classList.remove('active');
            trabajosContainer.classList.remove('trabajos-list');
            trabajosContainer.classList.add('trabajos-grid');
            
            // Restore card view
            const trabajos = trabajosContainer.querySelectorAll('.trabajo-card, .trabajo-item');
            trabajos.forEach(trabajo => {
                if (trabajo.classList.contains('trabajo-item')) {
                    trabajo.classList.remove('trabajo-item');
                    trabajo.classList.add('trabajo-card');
                    
                    // Show all elements and restore styles
                    const header = trabajo.querySelector('.trabajo-header');
                    const body = trabajo.querySelector('.trabajo-body');
                    const area = trabajo.querySelector('.trabajo-area');
                    const tituloEl = trabajo.querySelector('.trabajo-titulo');
                    
                    // Remove inline styles added for list view
                    if (header) {
                        header.style.display = '';
                        header.style.justifyContent = '';
                        header.style.alignItems = '';
                        header.style.width = '';
                        header.style.padding = '';
                        header.style.border = '';
                    }
                    
                    if (tituloEl) {
                        tituloEl.classList.remove('trabajo-item-title');
                        tituloEl.style.fontSize = '';
                        tituloEl.style.marginBottom = '';
                    }
                    
                    if (body) body.style.display = '';
                    if (area) area.style.display = '';
                    
                    // Remove the date element added for list view
                    const dateEl = header?.querySelector('.trabajo-item-date');
                    if (dateEl) {
                        dateEl.remove();
                    }
                }
            });
        }

        function switchToListView() {
            viewGridBtn.classList.remove('active');
            viewListBtn.classList.add('active');
            trabajosContainer.classList.remove('trabajos-grid');
            trabajosContainer.classList.add('trabajos-list');
            
            // Convert to list view
            const trabajos = trabajosContainer.querySelectorAll('.trabajo-card');
            trabajos.forEach(trabajo => {
                trabajo.classList.remove('trabajo-card');
                trabajo.classList.add('trabajo-item');
                
                const id = trabajo.dataset.id;
                const titulo = trabajo.dataset.titulo;
                const fecha = trabajo.dataset.fecha;
                
                // Hide card sections except title and date
                const body = trabajo.querySelector('.trabajo-body');
                const area = trabajo.querySelector('.trabajo-area');
                
                if (body) body.style.display = 'none';
                if (area) area.style.display = 'none';
                
                // Update structure for list view
                const header = trabajo.querySelector('.trabajo-header');
                if (header) {
                    header.style.display = 'flex';
                    header.style.justifyContent = 'space-between';
                    header.style.alignItems = 'center';
                    header.style.width = '100%';
                    header.style.padding = '0';
                    header.style.border = 'none';
                    
                    const tituloEl = header.querySelector('.trabajo-titulo');
                    if (tituloEl) {
                        tituloEl.classList.add('trabajo-item-title');
                        tituloEl.style.fontSize = '1rem';
                        tituloEl.style.marginBottom = '0';
                    }
                    
                    // Add or update date display
                    let dateEl = header.querySelector('.trabajo-item-date');
                    if (!dateEl) {
                        dateEl = document.createElement('div');
                        dateEl.className = 'trabajo-item-date';
                        dateEl.innerHTML = `
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                            <span>${fecha}</span>
                        `;
                        header.appendChild(dateEl);
                    }
                }
            });
        }
    }
});

// Funciones globales para remover items
function removeItem(button) {
    const item = button.closest('.autor-item, .director-item');
    if (item) {
        item.remove();
    }
}
