document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("formLogin");

  form.addEventListener("submit", (e) => {
    e.preventDefault();

    Swal.fire({
      icon: "success",
      title: "¡Bienvenido!",
      text: "Sesión iniciada correctamente.",
      timer: 2000,
      showConfirmButton: false
    }).then(() => {
  window.location.href = "plan.php";
});

    
  });
});

