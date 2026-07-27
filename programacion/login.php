<?php
session_start();
require "conexion.php";

$correo = trim($_POST['correo']);
$password = trim($_POST['password']);

$sql = "SELECT * FROM usuarios WHERE correo = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $correo);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado && $resultado->num_rows === 1) {

    $usuario = $resultado->fetch_assoc();

    if (password_verify($password, $usuario['password'])) {

        // GUARDAR SESIÓN
        $_SESSION['id'] = $usuario['id'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['correo'] = $usuario['correo'];

        // 🔍 VER SI YA TIENE PLAN
        $stmt = $conexion->prepare("
          SELECT id FROM facturas
          WHERE usuario_id = ?
          LIMIT 1
        ");
        $stmt->bind_param("i", $_SESSION['id']);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // YA TIENE PLAN
            header("Location: ../g.php");
        } else {
            // NO TIENE PLAN
            header("Location: ../plan.php");
        }
        exit;
    }
}

// LOGIN FALLIDO
header("Location: ../login.html?error=1");
exit;
