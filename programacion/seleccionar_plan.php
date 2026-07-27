<?php
session_start();
require "conexion.php";


if (!isset($_SESSION['id']) || !isset($_POST['plan_id'])) {
  die("Acceso inválido");
}

$plan_id = intval($_POST['plan_id']);
$usuario_id = $_SESSION['id'];


//BUSCAR PLAN REAL
$stmt = $conexion->prepare("
  SELECT nombre, precio 
  FROM planes 
  WHERE id = ?
");
$stmt->bind_param("i", $plan_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  die("Plan no existe");
}

$plan = $result->fetch_assoc();
$plan_nombre = $plan['nombre'];
$total = $plan['precio'];


// save fact
$stmt = $conexion->prepare("
  INSERT INTO facturas (usuario_id, plan_id, total)
  VALUES (?, ?, ?)
");
$stmt->bind_param("iii", $usuario_id, $plan_id, $total);
$stmt->execute();

$factura_id = $stmt->insert_id;


// envio correo
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../PHPMailer/src/Exception.php';
require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/src/SMTP.php';


$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = "smtp.gmail.com";
    $mail->SMTPAuth = true;
    $mail->Username = "joedpalacio2007@gmail.com";
    $mail->Password = "gcjm dddn gkdi vslt";
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom("joedpalacio2007@gmail.com", "ChamosPlus");
    $mail->addAddress($_SESSION['correo'], $_SESSION['nombre']);

    $mail->isHTML(true);
    $mail->Subject = "Factura de tu plan";

    $mail->Body = "
      <h3>Gracias por tu compra</h3>
      <p><strong>Plan:</strong> $plan_nombre</p>
      <p><strong>Total:</strong> $" . number_format($total) . "</p>
      <p><strong>Fecha:</strong> " . date("Y-m-d H:i") . "</p>
    ";

    $mail->send();
} catch (Exception $e) {
    // si falla el correo
}


// REDIRIGIR A FACTURA
header("Location: ../facturav.php?id=" . $factura_id);
exit;
