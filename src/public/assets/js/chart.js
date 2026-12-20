// Overview chart: posts, comments and likes per day. The data is printed by overview.view.php.
(function () {
  const canvas = document.getElementById("myChart");
  const source = document.getElementById("activityData");
  if (!canvas || !source || typeof Chart === "undefined") return;

  const days = JSON.parse(source.textContent);
  const series = [
    { key: "posts", label: "Posts", light: "#257de0", dark: "#338ced" },
    { key: "comments", label: "Comments", light: "#f47230", dark: "#e76624" },
    { key: "likes", label: "Likes", light: "#00b894", dark: "#00a888" },
  ];

  const theme = () =>
    document.documentElement.getAttribute("data-bs-theme") === "dark" ? "dark" : "light";
  const textColor = () => (theme() === "dark" ? "#adb5bd" : "#666666");
  const gridColor = () => (theme() === "dark" ? "rgba(255,255,255,.1)" : "rgba(0,0,0,.07)");

  const chart = new Chart(canvas, {
    type: "bar",
    data: {
      labels: days.map((d) => d.label),
      datasets: series.map((s) => ({
        label: s.label,
        data: days.map((d) => d[s.key]),
        backgroundColor: s[theme()],
        borderRadius: 4,
        maxBarThickness: 16,
        barPercentage: 0.85,
        categoryPercentage: 0.7,
      })),
    },
    options: {
      maintainAspectRatio: false,
      interaction: { mode: "index", intersect: false },
      plugins: {
        legend: { align: "start", labels: { color: textColor(), boxWidth: 10, boxHeight: 10 } },
      },
      scales: {
        x: { grid: { display: false }, ticks: { color: textColor() } },
        y: {
          beginAtZero: true,
          suggestedMax: 4,
          border: { display: false },
          grid: { color: gridColor() },
          ticks: { color: textColor(), precision: 0, maxTicksLimit: 6 },
        },
      },
    },
  });

  // Recolor when the reader switches between light and dark.
  new MutationObserver(() => {
    chart.data.datasets.forEach((d, i) => (d.backgroundColor = series[i][theme()]));
    chart.options.plugins.legend.labels.color = textColor();
    chart.options.scales.x.ticks.color = textColor();
    chart.options.scales.y.ticks.color = textColor();
    chart.options.scales.y.grid.color = gridColor();
    chart.update("none");
  }).observe(document.documentElement, { attributes: true, attributeFilter: ["data-bs-theme"] });
})();
