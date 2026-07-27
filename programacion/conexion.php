<?php
$host = "localhost";
$user = "root";
$pass = ""; // en XAMPP normalmente está vacío
$db   = "cine";
$port = 3306; // cambia a 3307 si aplica

$conexion = new mysqli($host, $user, $pass, $db, $port);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>
