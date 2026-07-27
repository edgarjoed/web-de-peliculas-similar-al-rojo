<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Mi Lista</title>
  <link rel="stylesheet" href="../vista/cine.css">
</head>

<body class="sutio">

<div class="container mt-5">
  <h2 class="mb-4"> 👍🏿 Mi Lista de Peliculas Chimbas</h2>

  <?php if (mysqli_num_rows($resultado) == 0) { ?>
    <p class="text-secondary">No tienes películas en tu lista todavía.</p>
  <?php } ?>

  <div class="row g-4">
    <?php while ($peli = mysqli_fetch_assoc($resultado)) { ?>
      <div class="col-md-3">
        <div class="peliculadesc">

          <img src="/final2/<?= $peli['imagen'] ?>" class="poster w-100">


          <div class="descripcion">
            <h3><?= $peli['titulo'] ?></h3>
          </div>

          <form action="/final2/programacion/eliminar_lista.php" method="POST">
            <input type="hidden" name="id" value="<?= $peli['lista_id'] ?>">
            <button class="btn btn-danger btn-sm w-100 mt-1">❌ Quitar</button>
          </form>

        </div>
      </div>
    <?php } ?>
  </div>
</div>

</body>
</html>
