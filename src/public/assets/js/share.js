// Share button: the device's share sheet where there is one, otherwise copy the link.
document.querySelectorAll(".btn-share[data-url]").forEach((btn) => {
  const label = btn.querySelector(".btn-share-label");
  const original = label.textContent;
  let timer;

  const copyLink = async (url) => {
    try {
      await navigator.clipboard.writeText(url);
    } catch {
      // The clipboard is blocked on plain http sites; let the reader copy by hand.
      window.prompt("Copy this link:", url);
      return;
    }
    label.textContent = "Link copied";
    clearTimeout(timer);
    timer = setTimeout(() => (label.textContent = original), 2000);
  };

  btn.addEventListener("click", async () => {
    const { url, title } = btn.dataset;
    if (navigator.share) {
      try {
        await navigator.share({ title, url });
        return;
      } catch (error) {
        if (error.name === "AbortError") return; // the reader closed the share sheet
      }
    }
    copyLink(url);
  });
});
