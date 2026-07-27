<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>final</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="vista/cine.css">
</head>

<body>
  <!-- VIDEO DE FONDO -->
  <div class="video-fondo">
    <video id="videocd" video autoplay muted loop playsinline>
      <source src="vista/img/fondovidreal.mp4" type="video/mp4">
    </video>
  </div>
  <div class="cuadro">
    <img src="vista/img/avengers.png" alt="Título película" class="joed">
    <p class="desc fw-lighter">
      Cuando la Tierra se enfrenta a una amenaza sin precedentes, un nuevo héroe inesperado se une a los Avengers. Don
      Ramón
    </p>
    <button class="btn btn-danger btn-ver">
      ▶ Empezar a ver
    </button>
  </div>
  <header>
    <!-- CONTENIDO SOBRE EL VIDEO -->

    <!-- BARRA -->

    <nav class="navbar navbar-expand-lg navbar-dark navbar-transparente fixed-top">

      <div class="container">
        <a class="navbar-brand" href="#">
          <img src="vista/img/logo3.png" alt="LOGO img" class="LOGO" height="40">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="#">Inicio</a></li>
            <li class="nav-item">
              <a class="nav-link" href="programacion/mi_listas.php">⭐ Mi Lista</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Estrenos</a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                aria-expanded="false">Géneros</a>
              <ul class="dropdown-menu dropdown-menu-dark">
                <li><a class="dropdown-item" href="#animada">Animadas</a></li>
                <li><a class="dropdown-item" href="#accion">Acción</a></li>
                <li><a class="dropdown-item" href="#terror">Terror</a></li>
                <li><a class="dropdown-item" href="#romantico">Romántico</a></li>
                <li><a class="dropdown-item" href="#suspenso">Suspenso</a></li>
              </ul>
            </li>

            <li class="nav-item buscador-nav">
              <i id="btn-buscador" class="bi bi-search nav-link lupa"></i>
              <input type="search" id="input-buscador" placeholder="Buscar película...">
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown"
                aria-expanded="false">
                👤
                <!--?php echo $_SESSION['nombre']; ?-->
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <a class="dropdown-item text-danger" href="programacion/logout.php">
                    Cerrar sesión
                  </a>
                </li>
              </ul>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>
  <!--populares-->
  <main class="contenido">
    <section class="container mt-5">
      <h4 class="text-white mb-3 titulo-peliculas">Películas populares</h4>

      <div id="carouselPeliculas" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">

          <div class="carousel-item active">
            <div class="d-flex gap-3">
              <img src="vista/img/soyleyenda.jpg" class="poster">
              <img src="vista/img/teyompo.jpg" class="poster">
              <img src="vista/img/duro.jpg" class="poster">
              <img src="vista/img/elmas.jpg" class="poster">
            </div>
          </div>

          <div class="carousel-item">
            <div class="d-flex gap-3">
              <img src="vista/img/ben.jpg" class="poster">
              <img src="vista/img/manu.jpg" class="poster">
              <img src="vista/img/crespos.jpg" class="poster">
              <img src="vista/img/vicio.jpg" class="poster">
            </div>
          </div>

        </div>

        <!-- Flechas -->
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselPeliculas" data-bs-slide="prev">
          <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#carouselPeliculas" data-bs-slide="next">
          <span class="carousel-control-next-icon"></span>
        </button>

      </div>
    </section>
  </main>
  <main class="contenido2">
    <section class="container mt-5">
      <h4 class="text-white mb-3 titulo-peliculas">Películas Especiales</h4>

      <div id="carouselPeliculas2" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">

          <div class="carousel-item active">
            <div class="d-flex gap-3">
              <img src="vista/img/slow.png" class="poster" data-titulo="en busca de la seriedad">
              <img src="vista/img/DOWN.png" class="poster" data-titulo="avatard">
              <img src="vista/img/ST.jpg" class="poster" data-titulo="special things">
              <img src="vista/img/MC.png" class="poster">
            </div>
          </div>

          <div class="carousel-item">
            <div class="d-flex gap-3">
              <img src="vista/img/coco.jpg" class="poster">
              <img src="vista/img/comotanmuchacho.jpg" class="poster">
              <img src="vista/img/torres.jpg" class="poster">
              <img src="vista/img/combs.jpg" class="poster">
            </div>
          </div>

        </div>

        <!-- Flechas -->
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselPeliculas" data-bs-slide="prev">
          <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#carouselPeliculas2" data-bs-slide="next">
          <span class="carousel-control-next-icon"></span>
        </button>
      </div>
    </section>
  </main>
  <!-- generos -->
  <main class="animada">
    <!-- COMEDIA -->
    <section id="animada" class="container mb-5">
      <h4 class="text-white mb-3 titulo-peliculas">🎨 Animada</h4>

      <div id="carouselanimada" class="carousel slide">
        <div class="carousel-inner">

          <div class="carousel-item active">
            <div class="d-flex gap-3">
              <div class="peliculadesc">
                <img src="vista/img/losjovenes.jpg" class="poster" data-titulo="los jovenes tetones">
                <form action="programacion/agregar_lista.php" method="POST">
                  <input type="hidden" name="pelicula_id" value="1">
                  <button type="submit" class="btn btn-warning btn-sm mt-1">
                    ⭐ Mi Lista
                  </button>
                </form>
                <div class="descripcion">
                  <h3><strong> Los Jovenes Tetones</strong><br></h3>
                  Un grupo de muchachos con grandes talentos descubre que crecer no es tan fácil.

                </div>
              </div>
              <div class="peliculadesc">
                <img src="vista/img/teyompo.jpg" class="poster" data-titulo="teyompo el cuyo">
                <form action="programacion/agregar_lista.php" method="POST">
                  <input type="hidden" name="pelicula_id" value="2">
                  <button type="submit" class="btn btn-warning btn-sm mt-1">
                    ⭐ Mi Lista
                  </button>
                </form>
                <div class="descripcion">
                  <h3><strong> Teyompo el Cuyo</strong><br></h3>
                  Pequeño, curioso y siempre a punto de meterse en problemas inesperados.

                </div>
              </div>
              <div class="peliculadesc">
                <img src="vista/img/ben.jpg" class="poster" data-titulo="ben y sana mi dolor">
                <form action="programacion/agregar_lista.php" method="POST">
                  <input type="hidden" name="pelicula_id" value="3">
                  <button type="submit" class="btn btn-warning btn-sm mt-1">
                    ⭐ Mi Lista
                  </button>
                </form>
                <div class="descripcion">
                  <h3><strong> Ben y sana mi dolor</strong><br></h3>
                  Un héroe aparece cuando más se le necesita… aunque no siempre sepa cómo ayudar.

                </div>
              </div>
              <div class="peliculadesc">
                <img src="vista/img/elmas.jpg" class="poster" data-titulo="el mas capito">
                <form action="programacion/agregar_lista.php" method="POST">
                  <input type="hidden" name="pelicula_id" value="4">
                  <button type="submit" class="btn btn-warning btn-sm mt-1">
                    ⭐ Mi Lista
                  </button>
                </form>
                <div class="descripcion">
                  <h3><strong> El mas Capito</strong><br></h3>
                  En el barrio, destacar no es cuestión de tamaño sino de actitud.

                </div>
              </div>
            </div>
          </div>

          <div class="carousel-item">
            <div class="d-flex gap-3">
              <div class="peliculadesc">
                <img src="vista/img/poly.jpg" class="poster" data-titulo=" my little poly">
                <form action="programacion/agregar_lista.php" method="POST">
                  <input type="hidden" name="pelicula_id" value="5">
                  <button type="submit" class="btn btn-warning btn-sm mt-1">
                    ⭐ Mi Lista
                  </button>
                </form>
                <div class="descripcion">
                  <h3><strong> My little poly</strong><br></h3>
                  Una aventura colorida donde la amistad siempre salva el día.

                </div>
              </div>
              <div class="peliculadesc">
                <img src="vista/img/elpisoeschamba.jpg" class="poster" data-titulo="el piso es chamba">
                <form action="programacion/agregar_lista.php" method="POST">
                  <input type="hidden" name="pelicula_id" value="6">
                  <button type="submit" class="btn btn-warning btn-sm mt-1">
                    ⭐ Mi Lista
                  </button>
                </form>
                <div class="descripcion">
                  <h3><strong> El piso es chamba</strong><br></h3>
                  Saltar obstáculos nunca fue tan agotador… ni tan gracioso.

                </div>
              </div>
              <div class="peliculadesc">
                <img src="vista/img/manu.jpg" class="poster" data-titulo="manuela">
                <form action="programacion/agregar_lista.php" method="POST">
                  <input type="hidden" name="pelicula_id" value="7">
                  <button type="submit" class="btn btn-warning btn-sm mt-1">
                    ⭐ Mi Lista
                  </button>
                </form>
                <div class="descripcion">
                  <h3><strong> Manuela</strong><br></h3>
                  Una historia sencilla que demuestra que todos tienen algo especial.

                </div>
              </div>
              <div class="peliculadesc">
                <img src="vista/img/vicio.jpg" class="poster" data-titulo="vicio intenso 2">
                <form action="programacion/agregar_lista.php" method="POST">
                  <input type="hidden" name="pelicula_id" value="8">
                  <button type="submit" class="btn btn-warning btn-sm mt-1">
                    ⭐ Mi Lista
                  </button>
                </form>
                <div class="descripcion">
                  <h3><strong> Vicio intenso 2</strong><br></h3>
                  Cuando la diversión se sale de control, solo queda reír y seguir.

                </div>
              </div>
            </div>
          </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselanimada" data-bs-slide="prev">
          <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#carouselanimada" data-bs-slide="next">
          <span class="carousel-control-next-icon"></span>
        </button>

      </div>

    </section>

  </main>

  <main class="accion">
    <!-- ACCIÓN -->
    <section id="accion" class="container mb-5 ">
      <h4 class="text-white mb-3 titulo-peliculas">🔥 Acción</h4>

      <div id="carouselAccion" class="carousel slide">
        <div class="carousel-inner">

          <div class="carousel-item active">
            <div class="d-flex gap-3">
              <div class="peliculadesc">
                <img src="vista/img/ryf19.jpg" class="poster" data-titulo="rapidos y furiosos 19">
                <form action="programacion/agregar_lista.php" method="POST">
                  <input type="hidden" name="pelicula_id" value="9">
                  <button type="submit" class="btn btn-warning btn-sm mt-1">
                    ⭐ Mi Lista
                  </button>
                </form>
                <div class="descripcion">
                  <h4><strong>Rápidos y Furiosos 19: La Pensión de Toretto</strong><br></h4>
                  Ya no corren por dinero ni familia… ahora corren porque sí, cada vez más rápido y sin frenos.
                </div>
              </div>
              <div class="peliculadesc">
                <img src="vista/img/duro.jpg" class="poster" data-titulo="duro de cobrar">
                <form action="programacion/agregar_lista.php" method="POST">
                  <input type="hidden" name="pelicula_id" value="10">
                  <button type="submit" class="btn btn-warning btn-sm mt-1">
                    ⭐ Mi Lista
                  </button>
                </form>
                <div class="descripcion">
                  <h3><strong>Duro de Cobrar</strong><br></h3>
                  Don Ramón se cansó de esperar el pago y ahora cobra intereses… a los golpes.
                </div>
              </div>
              <div class="peliculadesc">
                <img src="vista/img/deadpoh.jpg" class="poster" data-titulo="deadpoh">
                <form action="programacion/agregar_lista.php" method="POST">
                  <input type="hidden" name="pelicula_id" value="11">
                  <button type="submit" class="btn btn-warning btn-sm mt-1">
                    ⭐ Mi Lista
                  </button>
                </form>
                <div class="descripcion">
                  <h3><strong>Deadpoh</strong><br></h3>
                  Un héroe que habla más de lo que pelea, pero igual termina salvando el día a su manera.
                </div>
              </div>
              <div class="peliculadesc">
                <img src="vista/img/rondamon.jpg" class="poster" data-titulo="ronda mon">
                <form action="programacion/agregar_lista.php" method="POST">
                  <input type="hidden" name="pelicula_id" value="12">
                  <button type="submit" class="btn btn-warning btn-sm mt-1">
                    ⭐ Mi Lista
                  </button>
                </form>
                <div class="descripcion">
                  <h3><strong>Ronda Mon</strong><br></h3>
                  Entrena duro, pega fuerte y demuestra que no todo se gana con músculos… pero ayudan.
                </div>
              </div>
            </div>
          </div>

          <div class="carousel-item">
            <div class="d-flex gap-3">
              <div class="peliculadesc">
                <img src="vista/img/combs.jpg" class="poster" data-titulo="game of combs">
                <form action="programacion/agregar_lista.php" method="POST">
                  <input type="hidden" name="pelicula_id" value="13">
                  <button type="submit" class="btn btn-warning btn-sm mt-1">
                    ⭐ Mi Lista
                  </button>
                </form>
                <div class="descripcion">
                  <h3><strong>Game of Combs</strong><br></h3>
                  Todos quieren el trono, nadie sabe gobernar y todo se decide a traición limpia.
                </div>
              </div>

              <div class="peliculadesc">
                <img src="vista/img/soyleyenda.jpg" class="poster" data-titulo="soy leyenda">
                <form action="programacion/agregar_lista.php" method="POST">
                  <input type="hidden" name="pelicula_id" value="14">
                  <button type="submit" class="btn btn-warning btn-sm mt-1">
                    ⭐ Mi Lista
                  </button>
                </form>
                <div class="descripcion">
                  <h3><strong>Soy Leyenda</strong><br></h3>
                  El último humano vivo… porque los demás se cansaron y se fueron.
                </div>
              </div>
              <div class="peliculadesc">
                <img src="vista/img/bts.jpg" class="poster" data-titulo="bts vs ozuna">
                <form action="programacion/agregar_lista.php" method="POST">
                  <input type="hidden" name="pelicula_id" value="15">
                  <button type="submit" class="btn btn-warning btn-sm mt-1">
                    ⭐ Mi Lista
                  </button>
                </form>
                <div class="descripcion">
                  <h3><strong>BTS vs Ozuna</strong><br></h3>
                  Cuando el baile ya no alcanza y el flow se resuelve a pasos prohibidos.
                </div>
              </div>
              <div class="peliculadesc">
                <img src="vista/img/capitan.jpg" class="poster" data-titulo="capitan jamaica">
                <form action="programacion/agregar_lista.php" method="POST">
                  <input type="hidden" name="pelicula_id" value="16">
                  <button type="submit" class="btn btn-warning btn-sm mt-1">
                    ⭐ Mi Lista
                  </button>
                </form>
                <div class="descripcion">
                  <h3><strong>Capitan Jamaica</strong><br></h3>
                  No tiene superpoderes, pero sí una actitud que intimida… o eso cree él.
                </div>
              </div>
            </div>
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselAccion" data-bs-slide="prev">
          <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#carouselAccion" data-bs-slide="next">
          <span class="carousel-control-next-icon"></span>
        </button>
      </div>
    </section>
  </main>
  <main class="terror">
    <!-- TERROR -->
    <section id="terror" class="container mb-5">
      <h4 class="text-white mb-3 titulo-peliculas">👻 Terror</h4>

      <div id="carouselTerror" class="carousel slide">
        <div class="carousel-inner">

          <div class="carousel-item active">
            <div class="d-flex gap-3">
              <div class="peliculadesc">
                <img src="vista/img/murderverse.jpg" class="poster" data-titulo="murderverse">
                <form action="programacion/agregar_lista.php" method="POST">
                  <input type="hidden" name="pelicula_id" value="17">
                  <button type="submit" class="btn btn-warning btn-sm mt-1">
                    ⭐ Mi Lista
                  </button>
                </form>
                <div class="descripcion">
                  <h3><strong>Murderverse</strong><br></h3>
                  Todos los asesinos famosos juntos… porque separados no daban miedo ni para un corto.
                </div>
              </div>
              <div class="peliculadesc">
                <img src="vista/img/didididi.jpg" class="poster" data-titulo="diddy did it">
                <form action="programacion/agregar_lista.php" method="POST">
                  <input type="hidden" name="pelicula_id" value="18">
                  <button type="submit" class="btn btn-warning btn-sm mt-1">
                    ⭐ Mi Lista
                  </button>
                </form>
                <div class="descripcion">
                  <h3><strong>Diddy it</strong><br></h3>
                  El payaso volvió, pero esta vez da más risa que sustos… aunque igual nadie quiere acercarse.
                </div>
              </div>
              <div class="peliculadesc">
                <img src="vista/img/hallowed.jpg" class="poster" data-titulo="halloweed">
                <form action="programacion/agregar_lista.php" method="POST">
                  <input type="hidden" name="pelicula_id" value="19">
                  <button type="submit" class="btn btn-warning btn-sm mt-1">
                    ⭐ Mi Lista
                  </button>
                </form>
                <div class="descripcion">
                  <h3><strong>Halloween</strong><br></h3>
                  Un rostro inexpresivo, muchos silencios incómodos y cero ganas de correr.
                </div>
              </div>

              <div class="peliculadesc">
                <img src="vista/img/walking.jpg" class="poster" data-titulo="the walking toys">
                <form action="programacion/agregar_lista.php" method="POST">
                  <input type="hidden" name="pelicula_id" value="20">
                  <button type="submit" class="btn btn-warning btn-sm mt-1">
                    ⭐ Mi Lista
                  </button>
                </form>
                <div class="descripcion">
                  <h3><strong>The Walking Toys</strong><br></h3>
                  Los juguetes cobraron vida… y ahora quieren traumas en lugar de abrazos.
                </div>
              </div>

            </div>
          </div>

          <div class="carousel-item">
            <div class="d-flex gap-3">

              <div class="peliculadesc">
                <img src="vista/img/MC.png" class="poster" data-titulo="merry creepmas">
                <form action="programacion/agregar_lista.php" method="POST">
                  <input type="hidden" name="pelicula_id" value="21">
                  <button type="submit" class="btn btn-warning btn-sm mt-1">
                    ⭐ Mi Lista
                  </button>
                </form>
                <div class="descripcion">
                  <h3><strong>Merry Creepmas</strong><br></h3>
                  Navidad llegó con gorrito, villancicos… y uno que otro susto mal intencionado.
                </div>
              </div>

              <div class="peliculadesc">
                <img src="vista/img/cream.jpg" class="poster" data-titulo="scream">
                <form action="programacion/agregar_lista.php" method="POST">
                  <input type="hidden" name="pelicula_id" value="22">
                  <button type="submit" class="btn btn-warning btn-sm mt-1">
                    ⭐ Mi Lista
                  </button>
                </form>
                <div class="descripcion">
                  <h3><strong>Scream</strong><br></h3>
                  Gritan, corren y tropiezan, pero nadie aprende la lección nunca.
                </div>
              </div>

              <div class="peliculadesc">
                <img src="vista/img/srek.png" class="poster" data-titulo="shit">
                <form action="programacion/agregar_lista.php" method="POST">
                  <input type="hidden" name="pelicula_id" value="23">
                  <button type="submit" class="btn btn-warning btn-sm mt-1">
                    ⭐ Mi Lista
                  </button>
                </form>
                <div class="descripcion">
                  <h3><strong>ShIt</strong><br></h3>
                  El ogro volvió, más oscuro, más raro y con menos presupuesto que nunca.
                </div>
              </div>

              <div class="peliculadesc">
                <img src="vista/img/ytoys scary.jpg" class="poster" data-titulo="toys scary">
                <form action="programacion/agregar_lista.php" method="POST">
                  <input type="hidden" name="pelicula_id" value="24">
                  <button type="submit" class="btn btn-warning btn-sm mt-1">
                    ⭐ Mi Lista
                  </button>
                </form>
                <div class="descripcion">
                  <h3><strong>Toys Scary</strong><br></h3>
                  Muñecos, risas falsas y una infancia arruinada en hora y media.
                </div>
              </div>
            </div>
          </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselTerror" data-bs-slide="prev">
          <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#carouselTerror" data-bs-slide="next">
          <span class="carousel-control-next-icon"></span>
        </button>
      </div>
    </section>
  </main>
  <main class="romantico">
    <!-- ROMÁNTICO -->
    <section id="romantico" class="container mb-5 ">
      <h4 class="text-white mb-3 titulo-peliculas">❤️ romantico</h4>

      <div id="carouselromantico" class="carousel slide">
        <div class="carousel-inner">

          <div class="carousel-item active">
            <div class="d-flex gap-3">
              <img src="vista/img/crespos.jpg" class="poster" data-titulo="crepusculo al amanecer">
              <img src="vista/img/cristo.jpg" class="poster" data-titulo="el mas capito">
              <img src="vista/img/ST.jpg" class="poster" data-titulo="el mas capito">
              <img src="vista/img/MC.png" class="poster" data-titulo="el mas capito">
            </div>
          </div>

          <div class="carousel-item">
            <div class="d-flex gap-3">
              <img src="vista/img/comotanmuchacho.jpg" class="poster" data-titulo="como tan muchacho">
              <img src="vista/img/anu.jpg" class="poster" data-titulo="el mas capito">
              <img src="vista/img/crspos.jpg" class="poster" data-titulo="el mas capito">
              <img src="vista/img/viio.jpg" class="poster" data-titulo="el mas capito">
            </div>
          </div>

        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselromantico" data-bs-slide="prev">
          <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#carouselromantico" data-bs-slide="next">
          <span class="carousel-control-next-icon"></span>
        </button>
      </div>
    </section>
  </main>
  <main class="suspenso">
    <!-- SUSPENSO -->
    <section id="suspenso" class="container mb-5 ">
      <h4 class="text-white mb-3 titulo-peliculas">😱 suspenso</h4>

      <div id="carouselsuspenso" class="carousel slide">
        <div class="carousel-inner">

          <div class="carousel-item active">
            <div class="d-flex gap-3">
              <img src="vista/img/torres.jpg" class="poster" data-titulo="caracas">
              <img src="vista/img/cristo.jpg" class="poster" data-titulo="transformados en cristo">
              <img src="vista/img/home.jpg" class="poster" data-titulo="mi pobre Pelaito">
              <img src="vista/img/MC.png" class="poster" data-titulo="el mas capito">
            </div>
          </div>

          <div class="carousel-item">
            <div class="d-flex gap-3">
              <img src="vista/img/bn.jpg" class="poster" data-titulo="el mas capito">
              <img src="vista/img/anu.jpg" class="poster" data-titulo="el mas capito">
              <img src="vista/img/crspos.jpg" class="poster" data-titulo="el mas capito">
              <img src="vista/img/viio.jpg" class="poster" data-titulo="el mas capito">
            </div>
          </div>

        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselsuspenso" data-bs-slide="prev">
          <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#carouselsuspenso" data-bs-slide="next">
          <span class="carousel-control-next-icon"></span>
        </button>
      </div>
    </section>
  </main>
  <!--parte de abajo-->
  <footer>
    <footer class="bg-black text-secondary pt-5 pb-4">
      <div class="container">
        <div class="row mb-4">
          <div class="col-md-3 col-4">
            <a href="#" class="text-secondary d-block mb-2">Términos de uso</a>
            <a href="#" class="text-secondary d-block mb-2">Preferencias de cookies</a>
            <a href="#" class="text-secondary d-block mb-2">Preguntas frecuentes</a>
          </div>

          <div class="col-md-3 col-6">
            <a href="#" target="_blank" class="text-secondary d-block mb-2">Centro de ayuda</a>
            <a href="#" class="text-secondary d-block mb-2">Privacidad</a>
            <a href="#" class="text-secondary d-block mb-2">Información empresarial</a>
          </div>

          <div class="col-md-4 mt-4 mt-md-0">
            <h5 class="text-white mb-3">Recomendaciones</h5>

            <form>
              <input type="text" class="form-control mb-2" placeholder="Tu nombre">

              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="accion">
                <label class="form-check-label" id="accion">Acción</label>
              </div>

              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="comedia">
                <label class="form-check-label" id="comedia">Comedia</label>
              </div>

              <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" id="terror">
                <label class="form-check-label" id="terror">Terror</label>
              </div>

              <select class="form-select mb-3">
                <option>Chamosplus</option>
                <option>Cuvanas</option>
                <option>AmazonasPrime</option>
              </select>

              <button type="button" class="btn btn-light w-100 btn-recomiendame">
                Recomiendame
              </button>
            </form>
          </div>
        </div>

        <!-- Idioma -->
        <select id="idioma" name="idioma" class="form-select bg-dark text-white w-auto">
          <option value="" disabled selected>Seleccione un idioma</option>
          <option value="es">Español</option>
          <option value="en">Inglés</option>
          <option value="fr">Francés</option>
          <option value="de">Alemán</option>
          <option value="pt">Portugués</option>
          <option value="it">Italiano</option>
        </select>

      </div>
    </footer>
  </footer>
  <!-- Contenedor flotante -->
  <div class="cont-flotante">
    <div class="dropdown">
      <a class="btn btn-success dropdown-toggle nada-ref" href="#" role="button" id="dropdownContacto"
        data-bs-toggle="dropdown" aria-expanded="false">
        <img src="vista/img/desplegable.png" alt="Contacto">
      </a>

      <ul class="dropdown-menu" aria-labelledby="dropdownContacto">
        <li><a class="dropdown-item" href="https://wa.me/573204813022?text=Hola%20quiero%20info"
            target="_blank">WhatsApp</a></li>
        <li><a class="dropdown-item" href="https://instagram.com/tuusuario" target="_blank">Instagram</a></li>
        <li><a class="dropdown-item" href="https://m.me/tuusuario" target="_blank">Messenger</a></li>
        <li><a class="dropdown-item"
            href="https://mail.google.com/mail/?view=cm&fs=1&to=joedpalacio2007@gmail.com.com&su=Quiero%20ver%20esa%20peli&body=Hola,%0AVi%20la%20peli%20y%20estaba%20chimba,%20teyompo%20el%20cuyo%20fue%20la%20mejor%20😂"
            target="_blank">contactar soporte</a></li>
      </ul>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="programacion/video.js"></script>
  <script src="programacion/buscador.js"></script>
  <script src="programacion/favoritos.js"></script>


</body>