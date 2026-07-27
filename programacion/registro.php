<?php
require "conexion.php";

$nombre    = $_POST["nombre"];
$correo    = $_POST["correo"];
$correo2   = $_POST["correo2"];
$password  = $_POST["password"];
$password2 = $_POST["password2"];

// VALIDACIONES
if ($correo !== $correo2) {
  die("Los correos no coinciden");
}

if ($password !== $password2) {
  die("Las contraseñas no coinciden");
}

// Encriptar contraseña
$clave = password_hash($password, PASSWORD_DEFAULT);

// Insertar en BD
$sql = "INSERT INTO usuarios (nombre, correo, password)
        VALUES ('$nombre', '$correo', '$clave')";

if ($conexion->query($sql)) {
    header("Location: ../inicio.html");
    exit;
} else {
    echo"no se logro el registro";
    exit;
}
