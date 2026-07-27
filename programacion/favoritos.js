function agregarFavorito(pelicula, imagen) {
  fetch("programacion/agregar_favorito.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body: `pelicula=${pelicula}&imagen=${imagen}`
  })
  .then(res => res.text())
  .then(msg => {
    Swal.fire("Listo", msg, "success");
  });
}
