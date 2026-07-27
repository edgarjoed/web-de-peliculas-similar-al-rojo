<?php
session_start();
require "conexion.php";

if (!isset($_SESSION['id'])) {
    echo "Debes iniciar sesión";
    exit;
}

$usuario = $_SESSION['id'];
$pelicula = $_POST['pelicula'];
$imagen = $_POST['imagen'];

$sql = "INSERT INTO favoritos (usuario_id, pelicula, imagen)
        VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iss", $usuario, $pelicula, $imagen);
$stmt->execute();

echo "Película guardada para ver después";
