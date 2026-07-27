<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../g.php");
    exit;
}

$usuario_id = $_SESSION['id'];

$sql = "
SELECT p.titulo, p.imagen, ml.id AS lista_id
FROM mi_lista ml
JOIN peliculas p ON p.id = ml.pelicula_id
WHERE ml.usuario_id = '$usuario_id'
";

$resultado = mysqli_query($conexion, $sql);

include("../mi_listav.php");

