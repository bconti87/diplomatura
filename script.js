const form = document.getElementById("loginForm");
const modal = document.getElementById("modal");
const closeBtn = document.querySelector(".close");

// Validación usuario numérico
form.addEventListener("submit", function(event) {
  event.preventDefault(); // prevenimos envío inmediato
  const usuario = document.getElementById("usuario").value;
  if (!/^[0-9]+$/.test(usuario)) {
    alert("El usuario debe ser numérico.");
    return;
  }

  // Mostrar modal
  modal.style.display = "block";

  // Redirigir después de 2 segundos
  setTimeout(() => {
    form.submit();
  }, 2000);
});

// Función limpiar
function limpiarCampos() {
  document.getElementById("usuario").value = "";
  document.getElementById("password").value = "";
}

// Cerrar modal al hacer click en la X
closeBtn.onclick = function() {
  modal.style.display = "none";
}

// Cerrar modal si se hace click fuera del contenido
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }
}