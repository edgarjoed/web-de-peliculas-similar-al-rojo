const video = document.getElementById("videocd");

  function activarSonido() {
    video.muted = false;
    document.removeEventListener("click", activarSonido);
    document.removeEventListener("keydown", activarSonido);
    document.removeEventListener("touchstart", activarSonido);
  }

  document.addEventListener("click", activarSonido);
  document.addEventListener("keydown", activarSonido);
  document.addEventListener("touchstart", activarSonido);
  