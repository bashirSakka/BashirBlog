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
    if (pageTitle) pageTitle.textContent = btn.textContent.trim();
  });
});

// ── Cover image: click or drag & drop, with preview ──
const input = document.getElementById("imageInput");
const preview = document.getElementById("container");
const dropZone = document.getElementById("dropZone");

if (input && preview && dropZone) {
  const placeholder = preview.innerHTML;

  const showPreview = () => {
    const file = input.files[0];
    if (!file || !file.type.startsWith("image/")) {
      preview.innerHTML = placeholder;
      return;
    }
    const reader = new FileReader();
    reader.onload = () => {
      const img = document.createElement("img");
      img.src = reader.result;
      img.alt = "Cover preview";
      img.style.maxWidth = "100%";
      preview.replaceChildren(img);
    };
    reader.readAsDataURL(file);
  };

  input.addEventListener("change", showPreview);
  input.form.addEventListener("reset", () => {
    preview.innerHTML = placeholder;
  });
  dropZone.addEventListener("click", (e) => {
    if (e.target !== input) input.click();
  });

  ["dragenter", "dragover", "dragleave", "drop"].forEach((event) => {
    dropZone.addEventListener(event, (e) => {
      e.preventDefault();
      const over = event === "dragenter" || event === "dragover";
      dropZone.style.borderColor = over ? "var(--blue-mid)" : "var(--rule)";
      dropZone.style.background = over ? "var(--blue-glow)" : "var(--blue-light)";
    });
  });

  dropZone.addEventListener("drop", (e) => {
    const file = e.dataTransfer.files[0];
    if (!file || !file.type.startsWith("image/")) return;
    // Put the dropped file in the real input so it is submitted with the form.
    const transfer = new DataTransfer();
    transfer.items.add(file);
    input.files = transfer.files;
    showPreview();
  });
}
