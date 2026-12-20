// Adds a formatting toolbar above every <textarea data-markdown>.
(function () {
  const tools = [
    { icon: "ti-bold", label: "Bold", wrap: "**", sample: "bold text" },
    { icon: "ti-italic", label: "Italic", wrap: "*", sample: "italic text" },
    { icon: "ti-heading", label: "Heading", prefix: "## " },
    { icon: "ti-list", label: "Bulleted list", prefix: "- " },
    { icon: "ti-list-numbers", label: "Numbered list", prefix: "1. " },
    { icon: "ti-quote", label: "Quote", prefix: "> " },
    { icon: "ti-code", label: "Code", wrap: "`", sample: "code" },
    { icon: "ti-link", label: "Link", link: true },
  ];

  function apply(area, tool) {
    const { value } = area;
    let start = area.selectionStart;
    const end = area.selectionEnd;
    let text;
    let from; // what stays selected afterwards, relative to start
    let to;

    if (tool.prefix) {
      start = start > 0 ? value.lastIndexOf("\n", start - 1) + 1 : 0;
      text = value
        .slice(start, end)
        .split("\n")
        .map((line) => tool.prefix + line)
        .join("\n");
      from = to = text.length;
    } else if (tool.link) {
      const label = value.slice(start, end) || "link text";
      text = `[${label}](https://)`;
      from = to = text.length - 1;
    } else {
      const inner = value.slice(start, end) || tool.sample;
      text = tool.wrap + inner + tool.wrap;
      from = tool.wrap.length;
      to = from + inner.length;
    }

    area.focus();
    area.setRangeText(text, start, end);
    area.setSelectionRange(start + from, start + to);
  }

  document.querySelectorAll("textarea[data-markdown]").forEach((area) => {
    const bar = document.createElement("div");
    bar.className = "d-flex flex-wrap gap-1 mb-2";
    bar.setAttribute("role", "toolbar");
    bar.setAttribute("aria-label", "Text formatting");
    tools.forEach((tool) => {
      const btn = document.createElement("button");
      btn.type = "button";
      btn.className = "btn btn-sm btn-outline-secondary";
      btn.title = tool.label;
      btn.setAttribute("aria-label", tool.label);
      btn.innerHTML = `<i class="ti ${tool.icon}" aria-hidden="true"></i>`;
      btn.addEventListener("click", () => apply(area, tool));
      bar.append(btn);
    });
    area.before(bar);
  });
})();
