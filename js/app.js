document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("registro");

  form.addEventListener("submit", (event) => {
    const password = document.getElementById("password").value;

    if (password.length < 6) {
      event.preventDefault();
      alert("La contraseña debe tener al menos 6 caracteres.");
    }
  });
});
