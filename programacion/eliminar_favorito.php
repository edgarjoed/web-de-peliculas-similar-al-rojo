<?php
session_start();
require "conexion.php";

$id = $_POST['id'];

$sql = "DELETE FROM favoritos WHERE id=?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i",$id);
$stmt->execute();

header("Location: ../mi_lista.php");
