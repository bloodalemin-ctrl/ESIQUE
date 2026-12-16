// Funciones para el formulario de administración

// Función para mostrar/ocultar campo de carrera personalizada
function checkOtraCarrera(selectElement) {
    const parent = selectElement.closest('.form-group');
    const otraInput = parent.querySelector('input[name="autores_carrera_otra[]"]');
    
    if (selectElement.value === 'otra') {
        otraInput.style.display = 'block';
        otraInput.required = true;
    } else {
        otraInput.style.display = 'none';
        otraInput.required = false;
        otraInput.value = '';
    }
}

// Agregar nuevo autor
function addAutor() {
    const container = document.getElementById('autoresContainer');
    const carrerasOptions = getCarrerasOptions();
    
    const autorHTML = `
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
                        ${carrerasOptions}
                        <option value="otra">Otra (especificar)</option>
                    </select>
                    <input type="text" name="autores_carrera_otra[]" class="form-control" placeholder="Especificar carrera" style="display:none; margin-top:0.5rem;">
                </div>
                <button type="button" class="btn-remove" onclick="removeItem(this)">×</button>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', autorHTML);
}

// Agregar nuevo director
function addDirector() {
    const container = document.getElementById('directoresContainer');
    
    const directorHTML = `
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
    `;
    
    container.insertAdjacentHTML('beforeend', directorHTML);
}

// Obtener opciones de carreras del select existente
function getCarrerasOptions() {
    const firstSelect = document.querySelector('select[name="autores_carrera[]"]');
    if (!firstSelect) return '';
    
    let options = '';
    const originalOptions = firstSelect.querySelectorAll('option');
    originalOptions.forEach(option => {
        // Excluir la opción vacía y "Otra (especificar)" para evitar duplicación
        if (option.value && option.value !== 'otra') {
            options += `<option value="${option.value}">${option.textContent}</option>`;
        }
    });
    
    return options;
}

// Validación de formulario
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.trabajo-form');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            // Validar que haya al menos un autor
            const autoresNombres = document.querySelectorAll('input[name="autores_nombres[]"]');
            let hasAutor = false;
            
            autoresNombres.forEach(input => {
                if (input.value.trim() !== '') {
                    hasAutor = true;
                }
            });
            
            if (!hasAutor) {
                e.preventDefault();
                alert('Debe agregar al menos un autor');
                return false;
            }
            
            // Validar que haya al menos un director
            const directoresNombre = document.querySelectorAll('input[name="directores_nombre[]"]');
            let hasDirector = false;
            
            directoresNombre.forEach(input => {
                if (input.value.trim() !== '') {
                    hasDirector = true;
                }
            });
            
            if (!hasDirector) {
                e.preventDefault();
                alert('Debe agregar al menos un director');
                return false;
            }
        });
    }
});
