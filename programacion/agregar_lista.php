<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['id'])) {
    header("Location: /final2/login.html");
    exit;
}

$usuario_id = $_SESSION['id'];
$pelicula_id = $_POST['pelicula_id'];

// (opcional) evitar duplicados
$check = mysqli_query(
    $conexion,
    "SELECT id FROM mi_lista 
     WHERE usuario_id='$usuario_id' 
     AND pelicula_id='$pelicula_id'"
);

if (mysqli_num_rows($check) == 0) {
    mysqli_query(
        $conexion,
        "INSERT INTO mi_lista (usuario_id, pelicula_id)
         VALUES ('$usuario_id', '$pelicula_id')"
    );
}

header("Location: mi_lista.php");
exit;
