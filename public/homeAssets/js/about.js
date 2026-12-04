document.addEventListener("DOMContentLoaded", () => {
  document.getElementById("about-stats-grid").innerHTML = aboutStats
    .map(
      (s) => `
      <div class="col-6 col-lg-3">
        <div class="stat-card">
          <div class="stat-value">${s.value}</div>
          <div class="stat-label">${s.label}</div>
        </div>
      </div>`
    )
    .join("");

  document.getElementById("about-pillars-grid").innerHTML = aboutPillars
    .map(
      (p) => `
      <div class="col-6 col-lg-3">
        <div class="feature-card">
          <div class="feature-icon"></div>
          <h6>${p.title}</h6>
          <p>${p.desc}</p>
        </div>
      </div>`
    )
    .join("");
});
