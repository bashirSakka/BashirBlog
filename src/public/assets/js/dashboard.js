// ── Sidebar navigation ──
const btns = document.querySelectorAll(".nav-btn[data-target]");
const sections = document.querySelectorAll(".section");
const pageTitle = document.getElementById("pageTitle");

btns.forEach((btn) => {
  btn.addEventListener("click", () => {
    btns.forEach((b) => b.classList.remove("active"));
    sections.forEach((s) => s.classList.remove("show"));
    btn.classList.add("active");
    const target = document.getElementById(btn.dataset.target);
    if (target) target.classList.add("show");
    pageTitle.textContent = btn.textContent.trim();
  });
});

const input = document.getElementById("imageInput");
const preview = document.getElementById("container");

function loadFile() {
  preview.innerHTML += `<img src="${this.result}" style="max-width: 100%; max-height: 100%; "> `;
}

function addSingleFile() {
  preview.innerHTML = "";
  let reader = new FileReader();
  reader.addEventListener("load", loadFile);
  reader.readAsDataURL(this.files[0]);
  console.log(this.files[0]);
}

if (input) {
  document.addEventListener("DOMContentLoaded", () => {
    input.addEventListener("change", addSingleFile);
  });
}

const dropZone = document.getElementById("dropZone");
if (dropZone) {
  dropZone.addEventListener("click", () => input.click());
  // Prevent default drag behavior
  ["dragenter", "dragover", "dragleave", "drop"].forEach((event) => {
    dropZone.addEventListener(event, (e) => e.preventDefault());
  });

  // Highlight on drag
  ["dragenter", "dragover"].forEach((event) => {
    dropZone.addEventListener(event, () => {
      dropZone.style.borderColor = "var(--blue-mid)";
      dropZone.style.background = "var(--blue-glow)";
    });
  });

  // Remove highlight
  ["dragleave", "drop"].forEach((event) => {
    dropZone.addEventListener(event, () => {
      dropZone.style.borderColor = "var(--rule)";
      dropZone.style.background = "var(--blue-light)";
    });
  });

  // Handle drop
  dropZone.addEventListener("drop", (e) => {
    const file = e.dataTransfer.files[0];
    handleFile(file);
  });
}
// Click = open file picker

// Handle manual selection
if (input) {
  input.addEventListener("change", () => {
    handleFile(input.files[0]);
  });
}
// Shared logic
function handleFile(file) {
  if (!file || !file.type.startsWith("image/")) return;

  const reader = new FileReader();
  reader.onload = (e) => {
    preview.src = e.target.result;
    preview.style.display = "block";
  };
  reader.readAsDataURL(file);
}
