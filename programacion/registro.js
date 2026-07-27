document.addEventListener("DOMContentLoaded", () => {

  const form = document.getElementById("formRegistro");

  form.addEventListener("submit", (e) => {
    e.preventDefault();

    Swal.fire({
      icon: "success",
      title: "Registro exitoso",
      text: "Tu cuenta fue creada correctamente",
      confirmButtonText: "sizas",
      confirmButtonColor: "#28abe7ea"
    }).then(() => {
  window.location.href = "inicio.html";
});
  });
});
