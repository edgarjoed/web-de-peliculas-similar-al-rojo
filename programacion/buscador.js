document.addEventListener("DOMContentLoaded", () => {
  const btnBuscador = document.getElementById("btn-buscador");
  const inputBuscador = document.getElementById("input-buscador");

  btnBuscador.addEventListener("click", () => {
    inputBuscador.classList.toggle("activo");
    inputBuscador.focus();
  });

  inputBuscador.addEventListener("keydown", (e) => {
    if (e.key === "Enter") {
      e.preventDefault();

      const texto = inputBuscador.value.toLowerCase().trim();
      if (!texto) return;

      const posters = document.querySelectorAll(".poster");
      let encontrado = false;

      posters.forEach(poster => {
        const titulo = poster.dataset.titulo?.toLowerCase();
        if (!titulo || encontrado) return;

        if (titulo.includes(texto)) {
          encontrado = true;

          const slide = poster.closest(".carousel-item");
          if (slide) {
            slide.parentElement
              .querySelectorAll(".carousel-item")
              .forEach(i => i.classList.remove("active"));
            slide.classList.add("active");
          }

          setTimeout(() => {
            poster.scrollIntoView({ behavior: "smooth", block: "center" });
            poster.classList.add("resaltado");

            setTimeout(() => {
              poster.classList.remove("resaltado");
            }, 3000);
          }, 300);
        }
      });
    }
  });
});
