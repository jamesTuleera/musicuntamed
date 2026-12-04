const checkIconSVG = `<svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M13.485 1.431a1.5 1.5 0 0 1 .084 2.118l-7.5 8.25a1.5 1.5 0 0 1-2.15.048l-3.75-3.75a1.5 1.5 0 1 1 2.122-2.122l2.628 2.628 6.447-7.088a1.5 1.5 0 0 1 2.119-.084Z"/></svg>`;

function serviceCardHTML(s) {
  return `
    <a href="service.html?slug=${s.slug}" class="service-card">
      <div class="service-card-icon"></div>
      <h3 class="service-card-title">${s.title}</h3>
      <p class="service-card-desc">${s.desc}</p>
      <div class="service-card-footer">
        <span class="service-card-price">${s.price} ${s.priceNote}</span>
        <span class="btn-mu-outline">View Details &rarr;</span>
      </div>
    </a>
  `;
}

function planCardHTML(plan) {
  const features = plan.features.map((f) => `<li>${checkIconSVG}${f}</li>`).join("");
  return `
    <div class="col-md-4">
      <div class="plan-card ${plan.popular ? "plan-card-popular" : ""}">
        ${plan.popular ? '<span class="plan-badge">Most Popular</span>' : ""}
        <div class="plan-name">${plan.name}</div>
        <div class="plan-price">${plan.price}<span>/${plan.period}</span></div>
        <ul class="plan-features">${features}</ul>
        <button class="${plan.popular ? "btn-mu-dark plan-btn" : "btn-mu-dark plan-btn plan-btn-alt"}">Get Started</button>
      </div>
    </div>
  `;
}

document.addEventListener("DOMContentLoaded", () => {
  document.getElementById("services-grid").innerHTML = services
    .map((s) => `<div class="col-md-6 col-lg-4">${serviceCardHTML(s)}</div>`)
    .join("");

  document.getElementById("plans-grid").innerHTML = plans.map(planCardHTML).join("");

  renderAccordion(document.getElementById("services-faq-accordion"), servicesFaq, 0);
});
