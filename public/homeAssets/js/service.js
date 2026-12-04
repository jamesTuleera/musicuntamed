const svcCheckIconSVG = `<svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M13.485 1.431a1.5 1.5 0 0 1 .084 2.118l-7.5 8.25a1.5 1.5 0 0 1-2.15.048l-3.75-3.75a1.5 1.5 0 1 1 2.122-2.122l2.628 2.628 6.447-7.088a1.5 1.5 0 0 1 2.119-.084Z"/></svg>`;

let chosenPricingOption = null;

function choosePricingOption(name) {
  chosenPricingOption = name;
  renderPricingOptions();
}

function renderPricingOptions() {
  const service = getServiceBySlug(getQueryParam("slug"));
  const wrap = document.getElementById("service-pricing-grid");
  if (!wrap) return;

  wrap.innerHTML = service.pricingOptions
    .map((plan) => {
      const features = plan.features.map((f) => `<li>${svcCheckIconSVG}${f}</li>`).join("");
      const isChosen = chosenPricingOption === plan.name;
      return `
        <div class="col-md-4">
          <div class="plan-card ${plan.badge ? "plan-card-popular" : ""}">
            ${plan.badge ? `<span class="plan-badge">${plan.badge}</span>` : ""}
            <div class="plan-name">${plan.name}</div>
            <div class="plan-price">${plan.price}<span>/${plan.period}</span></div>
            <ul class="plan-features">${features}</ul>
            <button class="${plan.badge ? "btn-mu-dark plan-btn" : "btn-mu-dark plan-btn plan-btn-alt"}" onclick="choosePricingOption('${plan.name}')">
              ${isChosen ? "✓ Plan Selected" : "Choose Plan"}
            </button>
          </div>
        </div>
      `;
    })
    .join("");
}

function renderServicePage() {
  const service = getServiceBySlug(getQueryParam("slug"));
  const content = document.getElementById("service-content");

  if (!service) {
    window.location.href = "services.html";
    return;
  }

  content.innerHTML = `
    <header class="single-service-hero">
      <div class="container">
        <nav class="track-breadcrumb">
          <a href="services.html">Services</a>
          <span>/</span>
          <span class="current">${service.title}</span>
        </nav>
        <div class="row g-4 align-items-center">
          <div class="col-lg-7">
            <div class="service-card-icon mb-3"></div>
            <h1 class="single-service-title">${service.title}</h1>
            <p class="single-service-desc">${service.desc}</p>
            <div class="d-flex gap-3 flex-wrap">
              <a href="#pricing" class="btn-mu-solid">Get Started &mdash; From ${service.price}</a>
              <a href="services.html" class="btn-mu-outline">+ All Services</a>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="single-service-image"><img src="${service.heroImage}" alt="${service.title}"></div>
          </div>
        </div>
      </div>
    </header>

    <section class="whats-included-section">
      <div class="container">
        <div class="mu-eyebrow" style="color:var(--mu-purple-700);">The Details</div>
        <h2 class="section-title mb-4">What's Included</h2>
        <div class="row g-3">
          ${service.whatsIncluded
            .map(
              (item) => `
            <div class="col-md-4">
              <div class="included-card">
                <div class="service-card-icon"></div>
                <h6>${item.title}</h6>
                <p>${item.desc}</p>
              </div>
            </div>`
            )
            .join("")}
        </div>
      </div>
    </section>

    <section class="mu-section how-it-works-section">
      <div class="container text-center">
        <div class="mu-eyebrow" style="color:var(--mu-purple-700);">Simple Process</div>
        <h2 class="section-title mb-4">How It Works</h2>
        <div class="row g-3">
          ${service.howItWorks
            .map(
              (step, i) => `
            <div class="col-6 col-lg-3">
              <div class="step-card">
                <span class="step-number">${i + 1}</span>
                <h6>${step.title}</h6>
                <p>${step.desc}</p>
              </div>
            </div>`
            )
            .join("")}
        </div>
      </div>
    </section>

    <section class="pricing-section" id="pricing">
      <div class="container text-center">
        <div class="mu-eyebrow on-purple">Distribution Pricing</div>
        <h2 class="section-title" style="color:#fff;">${service.pricingHeadline}</h2>
        <div class="row g-4 justify-content-center mt-4" id="service-pricing-grid"></div>
      </div>
    </section>

    <section class="mu-section">
      <div class="container">
        <div class="mb-4">
          <div class="mu-eyebrow" style="color:var(--mu-purple-700);">Questions</div>
          <h2 class="section-title">${service.faqHeading}</h2>
        </div>
        <div class="accordion-mu" id="service-faq-accordion"></div>
      </div>
    </section>
  `;

  chosenPricingOption = null;
  renderPricingOptions();
  renderAccordion(document.getElementById("service-faq-accordion"), service.faq, 0);
}

document.addEventListener("DOMContentLoaded", renderServicePage);
