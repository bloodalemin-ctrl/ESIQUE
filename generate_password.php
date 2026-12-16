<?php
// Generar hash para la contraseña 'admin123'
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);
echo "Hash generado: " . $hash . "<br>";
echo "Ejecuta este SQL:<br>";
echo "UPDATE usuarios SET password = '" . $hash . "' WHERE username = 'admin';";
?>