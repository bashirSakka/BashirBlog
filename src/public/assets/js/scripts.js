(function () {
  const btn = document.getElementById("go-top");
  if (!btn) return;
  window.addEventListener(
    "scroll",
    function () {
      btn.classList.toggle("visible", window.scrollY > 300);
    },
    { passive: true },
  );
  btn.addEventListener("click", function () {
    window.scrollTo({ top: 0, behavior: "smooth" });
  });
})();

document.addEventListener("DOMContentLoaded", function () {
  function setThemeIcon(theme) {
    document.querySelectorAll(".theme-toggle-btn i").forEach(function (icon) {
      icon.classList.toggle("ti-sun", theme === "light");
      icon.classList.toggle("ti-moon", theme === "dark");
    });
  }

  setThemeIcon(localStorage.getItem("theme") || "light");

  document.querySelectorAll(".theme-toggle-btn").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var next = localStorage.getItem("theme") === "dark" ? "light" : "dark";
      localStorage.setItem("theme", next);
      document.documentElement.setAttribute("data-bs-theme", next);
      setThemeIcon(next);
    });
  });
});

function togglePassword() {
  const passwordInput = document.getElementById("password");
  const toggleButton = document.getElementById("togglePassword");
  const type =
    passwordInput.getAttribute("type") === "password" ? "text" : "password";
  passwordInput.setAttribute("type", type);
  toggleButton.textContent = type === "password" ? "Show" : "Hide";
}
