<?php
session_start();
include("conexion.php");

$id = $_POST['id'];

mysqli_query($conexion, "DELETE FROM mi_lista WHERE id='$id'");

header("Location: mi_lista.php");
exit;
