<?php
session_start();
if (!isset($_SESSION['id'])) {
  header("Location: login.php");
  exit;
}
?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Planes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="vista/pla.css">
</head>
<header>
    <div class="container">
        <a class="navbar-brand" href="#">
            <img src="vista/img/logo3.png" alt="LOGOimg" class="LOGO">
        </a>
    </div>
</header>

<body class="cuerpo">

    <div class="container py-5">
        <h2 class="text-center mb-5">Elige tu plan</h2>

        <div class="row g-4 justify-content-center">

            <!-- PLAN 1 -->
            <div class="col-md-3 carta-1">
                <div class="plan-card">
                    <h4>Básico</h4>
                    <p class="precio">$18.000</p>
                    <ul>
                        <li>HD</li>
                        <li>1 pantalla</li>
                    </ul>
                    <form action="programacion/seleccionar_plan.php" method="POST">
                        <input type="hidden" name="plan_id" value="1">
                        <button class="btn w-100">Elegir</button>
                    </form>
                </div>
            </div>

            <!-- PLAN 2 -->
            <div class="col-md-3 carta-2">
                <div class="plan-card">
                    <h4>Estándar</h4>
                    <p class="precio">$25.000</p>
                    <ul>
                        <li>Full HD</li>
                        <li>2 pantallas</li>
                    </ul>
                    <form action="programacion/seleccionar_plan.php" method="POST">
                        <input type="hidden" name="plan_id" value="2">
                        <button class="btn w-100">Elegir</button>
                    </form>

                </div>
            </div>

            <!-- PLAN 3 -->
            <div class="col-md-3 carta-3">
                <div class="plan-card">
                    <h4>Plan Especial</h4>
                    <p class="precio">$35.000</p>
                    <ul>
                        <li>4K + HDR</li>
                        <li>4 pantallas</li>
                    </ul>
                    <form action="programacion/seleccionar_plan.php" method="POST">
                        <input type="hidden" name="plan_id" value="3">
                        <button class="btn w-100">Elegir</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>