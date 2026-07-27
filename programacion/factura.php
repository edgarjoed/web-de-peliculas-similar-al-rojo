<?php
session_start();
require "conexion.php";

if (!isset($_SESSION['id'])) {
  echo json_encode(["ok" => false]);
  exit;
}

$id = intval($_GET['id']);

$sql = "
SELECT 
  f.id,
  f.fecha,
  f.total,
  p.nombre AS plan,
  u.nombre AS usuario,
  u.correo
FROM facturas f
JOIN planes p ON f.plan_id = p.id
JOIN usuarios u ON f.usuario_id = u.id
WHERE f.id = ? AND u.id = ?
";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("ii", $id, $_SESSION['id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  echo json_encode(["ok" => false]);
  exit;
}

echo json_encode([
  "ok" => true,
  "data" => $result->fetch_assoc()
]);
