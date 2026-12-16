<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'ESIQIE'; ?></title>
    <link rel="icon" type="image/png" href="imagenes/escudo.png">
    <script>
        // Aplicar tema inmediatamente ANTES de cargar CSS
        (function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>
    <link rel="stylesheet" href="public/css/styles.css">
</head>
