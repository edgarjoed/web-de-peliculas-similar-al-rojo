<?php
if (!isset($_GET['id'])) {
  die("Factura inválida");
}
$id = intval($_GET['id']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Factura</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="vista/fac.css">

</head>

<body class="bg-dark text-white">

<div class="container mt-5" id="factura"></div>

<script>
fetch("programacion/factura.php?id=<?= $id ?>")
.then(res => res.json())
.then(res => {
  if (!res.ok) {
    document.body.innerHTML = "<h3>Error cargando factura</h3>";
    return;
  }

  const f = res.data;

  document.getElementById("factura").innerHTML = `
    <div class="card bg-black shadow-lg">
      <div class="card-body">
        <h3>🧾 Factura #${f.id}</h3>
        <p><strong>Cliente:</strong> ${f.usuario}</p>
        <p><strong>Correo:</strong> ${f.correo}</p>
        <p><strong>Fecha:</strong> ${f.fecha}</p>

        <table class="table table-dark mt-4">
          <tr>
            <th>Plan</th>
            <th>Total</th>
          </tr>
          <tr>
            <td>${f.plan}</td>
            <td>$${Number(f.total).toLocaleString()}</td>
          </tr>
        </table>

        <div class="text-end">
          <h4>Total: $${Number(f.total).toLocaleString()}</h4>
        </div>

        <div class="text-center mt-3">
          <a href="g.php" class="btn btn-success">ir a chamosplus</a>
        </div>
      </div>
    </div>
  `;
});
</script>

</body>
</html>
