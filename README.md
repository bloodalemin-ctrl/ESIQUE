# Catálogo de Trabajos Terminales - ESIQIE

Sistema web para el catálogo de trabajos terminales de los seminarios de titulación de la Escuela Superior de Ingeniería Química e Industrias Extractivas (ESIQIE).

## ✨ Novedades - Versión 2.0

### 🔐 Sistema de Gestión de Administradores
- **Verificación de Email**: Cada administrador debe verificar su cuenta por email
- **Recuperación de Contraseña**: Sistema completo con reCAPTCHA
- **Gestión de Usuarios**: Panel para crear, ver y eliminar administradores
- **Perfil de Usuario**: Cambiar nombre de usuario y contraseña desde el panel

👉 **[Ver Guía de Configuración Completa](CONFIGURACION.md)**  
👉 **[Ver Guía de Uso](GUIA_DE_USO.md)**  
👉 **[Ver Checklist de Implementación](CHECKLIST.md)**

## Características

### Sistema Principal
- **Arquitectura MVC**: Modelo-Vista-Controlador para organización del código
- **CRUD Completo**: Alta, edición, consulta y eliminación de registros
- **Búsqueda Avanzada**: Filtrado por autor, año, área, palabras clave o director
- **Modo Claro/Oscuro**: Interfaz adaptable con persistencia de preferencia
- **Diseño Responsivo**: Adaptable a diferentes dispositivos
- **Gestión de PDFs**: Carga y descarga de archivos PDF

### Gestión de Administradores (v2.0) 🆕
- **Sistema de Emails**: Verificación de cuenta y recuperación de contraseña
- **Seguridad Mejorada**: Tokens de verificación y reCAPTCHA
- **Panel de Usuarios**: Crear, listar y eliminar administradores
- **Gestión de Perfil**: Cambiar credenciales desde el panel de control

## Tecnologías

- **Frontend**: HTML5, CSS3, JavaScript
- **Backend**: PHP 7.4+
- **Base de Datos**: MySQL 5.7+
- **Arquitectura**: MVC (Modelo-Vista-Controlador)

## Requisitos del Sistema

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Servidor web (Apache/Nginx)
- Extensiones PHP requeridas:
  - PDO
  - PDO_MySQL
  - mbstring
  - fileinfo
- **Para funcionalidades v2.0**:
  - Función `mail()` de PHP habilitada (o PHPMailer)
  - Cuenta de Google reCAPTCHA (gratuita)
  - Servidor SMTP o Gmail con contraseña de aplicación

## Instalación

### 1. Configurar el servidor web

Si estás usando **XAMPP**, **WAMP** o **MAMP**:

1. Copia la carpeta del proyecto a la carpeta `htdocs` (XAMPP) o `www` (WAMP)
2. Inicia Apache y MySQL desde el panel de control

### 2. Crear la base de datos

1. Accede a phpMyAdmin (http://localhost/phpmyadmin)
2. Crea una nueva base de datos llamada `esiqie_catalogo`
3. **Opción A - Base de datos nueva**: Importa el archivo `database.sql`
4. **Opción B - Actualizar BD existente**: Ejecuta `update_database.sql`

O desde la línea de comandos:

```bash
# Opción A - Nueva instalación
mysql -u root -p < database.sql

# Opción B - Actualizar BD existente
mysql -u root -p esiqie_catalogo < update_database.sql
```

### 3. Configurar la conexión a la base de datos

Edita el archivo `config/database.php` y ajusta las credenciales:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'esiqie_catalogo');
define('DB_USER', 'root');        // Tu usuario de MySQL
define('DB_PASS', '');            // Tu contraseña de MySQL
```

### 4. Configurar permisos

Asegúrate de que la carpeta `uploads/` tenga permisos de escritura:

**En Windows**: Click derecho → Propiedades → Seguridad → Editar

**En Linux/Mac**:
```bash
chmod 755 uploads/
```

### 5. Configurar Email y reCAPTCHA (v2.0) 🆕

**📧 Configuración de Email:**

Edita `config/email.php`:

```php
define('SMTP_USERNAME', 'tu_correo@gmail.com');
define('SMTP_PASSWORD', 'tu_contraseña_app');  // Contraseña de aplicación
define('SITE_URL', 'http://localhost/Proyecto_Repositorio');
```

**🤖 Configuración de reCAPTCHA:**

1. Obtén claves en: https://www.google.com/recaptcha/admin
2. Edita `config/email.php`:

```php
define('RECAPTCHA_SITE_KEY', 'tu_site_key');
define('RECAPTCHA_SECRET_KEY', 'tu_secret_key');
```

👉 **[Ver instrucciones detalladas en CONFIGURACION.md](CONFIGURACION.md)**

### 6. Acceder al sistema

Abre tu navegador y visita:

```
http://localhost/Proyecto_Repositorio/
```

## Credenciales de Administrador

Por defecto, el sistema incluye un usuario administrador:

- **Usuario**: admin
- **Contraseña**: admin123
- **Email**: admin@esiqie.ipn.mx

**⚠️ IMPORTANTE**: 
- Cambia esta contraseña inmediatamente en producción
- Verifica el email si usas las nuevas funcionalidades v2.0

## Estructura del Proyecto

```
Proyecto_Repositorio/
├── app/
│   ├── controllers/          # Controladores
│   │   ├── TrabajoController.php
│   │   └── AuthController.php
│   ├── models/              # Modelos
│   │   ├── Trabajo.php
│   │   ├── Autor.php
│   │   ├── Director.php
│   │   ├── Area.php
│   │   ├── Carrera.php
│   │   ├── Usuario.php
│   │   └── Email.php        # 🆕 Envío de correos
│   └── views/               # Vistas
│       ├── index.php
│       ├── detalle.php
│       ├── busqueda.php
│       ├── login.php
│       ├── forgot_password.php  # 🆕 Recuperación
│       ├── reset_password.php   # 🆕 Restablecimiento
│       ├── verify_email.php     # 🆕 Verificación
│       └── admin/
│           ├── dashboard.php
│           ├── form.php
│           └── usuarios.php     # 🆕 Gestión de usuarios
├── config/
│   ├── database.php         # Configuración de BD
│   └── email.php            # 🆕 Config de email y reCAPTCHA
├── public/
│   ├── css/
│   │   └── styles.css       # Estilos con modo claro/oscuro
│   └── js/
│       ├── main.js          # JavaScript principal
│       └── form.js          # Funciones de formularios
├── uploads/                 # Archivos PDF subidos
├── imagenes/
│   └── escudo.png          # Logo de ESIQIE
├── index.php               # Página principal
├── busqueda.php            # Búsqueda avanzada
├── detalle.php             # Detalle de trabajo
├── download.php            # Descarga de PDF
├── login.php               # Inicio de sesión
├── logout.php              # Cerrar sesión
├── admin.php               # Panel administrativo
├── forgot_password.php     # 🆕 Recuperación de contraseña
├── reset_password.php      # 🆕 Restablecimiento
├── verify_email.php        # 🆕 Verificación de email
├── database.sql            # Script de base de datos
├── update_database.sql     # 🆕 Script de actualización
├── README.md              # Este archivo
├── CONFIGURACION.md       # 🆕 Guía de configuración
├── GUIA_DE_USO.md         # 🆕 Guía de uso
└── CHECKLIST.md           # 🆕 Checklist de implementación
```

## Uso del Sistema

### Para Usuarios Públicos

1. **Ver catálogo**: Accede a la página principal para ver todos los trabajos
2. **Buscar**: Usa la barra de búsqueda o búsqueda avanzada
3. **Ver detalles**: Click en cualquier trabajo para ver información completa
4. **Descargar PDF**: Desde la página de detalles

### Para Administradores

1. **Iniciar sesión**: Click en "Administración" → Ingresar credenciales
2. **Gestionar trabajos**: 
   - Click en "Nuevo Trabajo" → Llenar formulario
   - Editar: Click en el icono de editar
   - Eliminar: Click en el icono de eliminar
3. **Gestionar usuarios** (v2.0): 🆕
   - Ir a pestaña "Usuarios"
   - Crear nuevos administradores
   - Ver estado de verificación
   - Eliminar usuarios inactivos
4. **Perfil de usuario** (v2.0): 🆕
   - Click en "Mi Perfil"
   - Cambiar nombre de usuario y nombre
   - Cambiar contraseña

## Funcionalidades Principales

### Búsqueda Avanzada

Filtra trabajos por:
- Texto libre (título, resumen, palabras clave)
- Autor (nombre)
- Director (nombre)
- Área de conocimiento
- Año de titulación

### Gestión de Trabajos

Cada trabajo incluye:
- Título
- Resumen
- Palabras clave
- Fecha de titulación
- Área de conocimiento
- Uno o más autores (con boleta y carrera)
- Uno o más directores/codirectores
- Archivo PDF

### Modo Claro/Oscuro

- Switch en el header para cambiar tema
- Preferencia guardada en localStorage
- Paleta de colores universitaria sin degradados

## Base de Datos

### Tablas Principales

- `trabajos`: Información de trabajos terminales
- `autores`: Datos de autores
- `directores`: Datos de directores
- `areas`: Áreas de conocimiento
- `carreras`: Carreras disponibles
- `usuarios`: Administradores del sistema
- `trabajo_autor`: Relación muchos a muchos
- `trabajo_director`: Relación muchos a muchos

## Seguridad

- Contraseñas hasheadas con `password_hash()` (bcrypt)
- Preparación de consultas (prepared statements) para prevenir SQL injection
- Validación de tipos de archivo en uploads
- Sesiones para control de acceso
- Sanitización de datos de entrada
- **v2.0** 🆕:
  - Verificación de email obligatoria
  - Tokens de verificación aleatorios (64 caracteres)
  - Tokens de recuperación con expiración (1 hora)
  - Protección reCAPTCHA contra bots
  - Validación de contraseña actual al cambiar

## Personalización

### Cambiar colores

Edita las variables CSS en `public/css/styles.css`:

```css
:root[data-theme="light"] {
    --primary-color: #6d1f3a;  /* Color principal */
    --secondary-color: #8b4513; /* Color secundario */
    /* ... */
}
```

### Agregar áreas de conocimiento

Inserta directamente en la base de datos:

```sql
INSERT INTO areas (nombre, descripcion) VALUES 
('Nueva Área', 'Descripción de la nueva área');
```

## Solución de Problemas

### Error de conexión a la base de datos

- Verifica que MySQL esté ejecutándose
- Revisa las credenciales en `config/database.php`
- Asegúrate de que la base de datos `esiqie_catalogo` exista

### Error al subir PDF

- Verifica permisos de la carpeta `uploads/`
- Revisa el tamaño máximo de archivo en `php.ini`:
  - `upload_max_filesize = 20M`
  - `post_max_size = 20M`

### Sesión no se mantiene

- Verifica que las cookies estén habilitadas
- Revisa la configuración de sesiones en `php.ini`

### No llegan correos (v2.0) 🆕

- Verifica configuración SMTP en `config/email.php`
- Para Gmail: usa contraseña de aplicación, no tu contraseña normal
- Revisa logs de PHP para errores
- **[Ver solución completa](GUIA_DE_USO.md#si-no-llega-el-email-de-verificación)**

### reCAPTCHA no funciona (v2.0) 🆕

- Verifica claves en `config/email.php`
- Asegúrate de tener `localhost` en dominios permitidos
- Revisa consola del navegador para errores

## Documentación Adicional

- **[CONFIGURACION.md](CONFIGURACION.md)**: Guía completa de configuración del sistema v2.0
- **[GUIA_DE_USO.md](GUIA_DE_USO.md)**: Casos de uso y ejemplos prácticos
- **[IMPLEMENTACION.md](IMPLEMENTACION.md)**: Resumen rápido de implementación
- **[CHECKLIST.md](CHECKLIST.md)**: Lista de verificación de la implementación

## Soporte

Para reportar problemas o sugerencias, contacta al administrador del sistema.

## Licencia

Sistema desarrollado para uso académico de ESIQIE - IPN.

## Historial de Versiones

### Versión 2.0 (Enero 2026) 🆕
- ✅ Sistema de verificación de email para administradores
- ✅ Recuperación de contraseña con reCAPTCHA
- ✅ Panel de gestión de usuarios
- ✅ Modal de perfil de usuario
- ✅ Cambio de contraseña desde el panel
- ✅ Tokens de verificación y recuperación con expiración

### Versión 1.0
- Sistema base de catálogo de trabajos terminales
- CRUD completo de trabajos
- Búsqueda avanzada
- Gestión de PDFs
- Modo claro/oscuro

---

Desarrollado con ❤️ para ESIQIE - IPN

**Última actualización**: Enero 2026
