// Attendre que la page soit chargée
document.addEventListener("DOMContentLoaded", function() {
  
  // Animation sur les champs au focus
  const inputs = document.querySelectorAll("input, select");
  inputs.forEach(input => {
    input.addEventListener("focus", () => {
      input.style.transition = "box-shadow 0.3s";
      input.style.boxShadow = "0 0 8px rgba(0, 102, 204, 0.6)";
    });
    input.addEventListener("blur", () => {
      input.style.boxShadow = "none";
    });
  });

  // Vérification du mot de passe
  const password = document.getElementById("password");
  const confirmPassword = document.getElementById("confirm_password");

  confirmPassword.addEventListener("input", () => {
    if (confirmPassword.value !== password.value) {
      confirmPassword.style.borderColor = "red";
    } else {
      confirmPassword.style.borderColor = "green";
    }
  });

  // Animation du bouton lors du clic
  const submitBtn = document.querySelector("input[type='submit']");
  submitBtn.addEventListener("click", (e) => {
    submitBtn.style.transform = "scale(0.95)";
    submitBtn.style.transition = "transform 0.2s";
    setTimeout(() => {
      submitBtn.style.transform = "scale(1)";
    }, 200);
  });
});
