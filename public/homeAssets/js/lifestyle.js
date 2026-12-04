const LIFESTYLE_PAGE_SIZE = 9;

let lifestyleState = { category: "All", visibleCount: LIFESTYLE_PAGE_SIZE };

function selectLifestyleCategory(category) {
  lifestyleState.category = category;
  lifestyleState.visibleCount = LIFESTYLE_PAGE_SIZE;
  renderLifestylePills();
  renderLifestyleGrid();
}

function renderLifestylePills() {
  document.getElementById("lifestyle-category-pills").innerHTML =
    pillsHTML(lifestyleCategories, lifestyleState.category, "selectLifestyleCategory");
}

function renderLifestyleGrid() {
  const all = getArticlesBySection("lifestyle");
  const filtered = lifestyleState.category === "All" ? all : all.filter((a) => a.tag === lifestyleState.category);
  const visible = filtered.slice(0, lifestyleState.visibleCount);

  const grid = document.getElementById("lifestyle-grid");
  if (visible.length === 0) {
    grid.innerHTML = `<p class="section-sub">No stories match this category yet — check back soon.</p>`;
  } else {
    grid.innerHTML = `<div class="row g-4">${visible
      .map((a) => `<div class="col-md-6 col-lg-4">${articleCardHTML(a)}</div>`)
      .join("")}</div>`;
  }

  const loadMoreWrap = document.getElementById("lifestyle-load-more-wrap");
  loadMoreWrap.innerHTML = lifestyleState.visibleCount < filtered.length
    ? `<button class="btn-mu-outline" onclick="loadMoreLifestyleStories()">Load More Stories</button>`
    : "";
}

function loadMoreLifestyleStories() {
  lifestyleState.visibleCount += LIFESTYLE_PAGE_SIZE;
  renderLifestyleGrid();
}

document.addEventListener("DOMContentLoaded", () => {
  document.getElementById("lifestyle-featured-post").innerHTML = featuredPostHTML(getArticleBySlug("new-wave-lagos-fashion"));
  renderLifestylePills();
  renderLifestyleGrid();
});
