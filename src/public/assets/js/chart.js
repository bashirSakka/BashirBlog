const ctx = document.getElementById("myChart");

new Chart(ctx, {
  type: "bar",
  data: {
    labels: ["Red", "Blue", "Yellow", "Green", "Purple", "Orange"],
    datasets: [
      {
        label: "# of comments",

        backgroundColor: ["#ff6384", "#36a2eb", "#ffce56", "#4bc0c0"],
        borderRadius: 8, // rounded bars 🔥
        borderWidth: 0,
        data: [12, 19, 3, 5, 2, 3],
        borderWidth: 1,
      },
      {
        label: "# of likes",

        backgroundColor: ["#ff6384", "#36a2eb", "#ffce56", "#4bc0c0"],
        borderRadius: 8, // rounded bars 🔥
        borderWidth: 0,
        data: [12, 19, 3, 5, 2, 3],
        borderWidth: 1,
      },
      {
        label: "# of posts",

        backgroundColor: ["#ff6384", "#36a2eb", "#ffce56", "#4bc0c0"],
        borderRadius: 8, // rounded bars 🔥
        borderWidth: 0,
        data: [12, 19, 3, 5, 2, 3],
        borderWidth: 1,
      },
    ],
  },

  options: {
    scales: {
      x: {
        grid: { display: false },
      },
      y: {
        grid: { display: false },
        ticks: {
          stepSize: 5,
        },
      },
    },
  },
});
