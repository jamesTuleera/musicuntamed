let faqState = { category: "General" };

function selectFaqCategory(category) {
  faqState.category = category;
  renderFaqSidebar();
  renderFaqAccordion();
}

function renderFaqSidebar() {
  document.getElementById("faq-sidebar").innerHTML = `
    <h6>Table of Content</h6>
    ${faqCategories
      .map(
        (c) =>
          `<button type="button" class="faq-toc-link ${c === faqState.category ? "active" : ""}" onclick="selectFaqCategory('${c.replace(/'/g, "\\'")}')">${c}</button>`
      )
      .join("")}
  `;
}

function renderFaqAccordion() {
  const filtered = faqItems.filter((item) => item.category === faqState.category);
  const container = document.getElementById("faq-accordion");

  if (filtered.length === 0) {
    container.innerHTML = `<p class="section-sub">We don't have questions filed under this category yet — try Contact if yours isn't covered.</p>`;
    return;
  }

  renderAccordion(container, filtered, 0);
}

document.addEventListener("DOMContentLoaded", () => {
  renderFaqSidebar();
  renderFaqAccordion();
});
