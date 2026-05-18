<?php
define("DB_HOST", "localhost"); //constante para el servidor
define("DB_USER", "root"); //constante para el usuario
define("DB_PASS", "root"); //constante para la contraseña
define("DB_NAME", "farmacia_digital_db"); //constante para la base de datos

//conexión
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

//validación de error de conexión
if ($conn -> connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

//caracteres tipo UTF-8
$conn->set_charset("utf8mb4");
?>