const BLOG_PAGE_SIZE = 9;

let blogState = { category: "All", visibleCount: BLOG_PAGE_SIZE };

function selectBlogCategory(category) {
  blogState.category = category;
  blogState.visibleCount = BLOG_PAGE_SIZE;
  renderBlogPills();
  renderBlogGrid();
}

function renderBlogPills() {
  document.getElementById("blog-category-pills").innerHTML =
    pillsHTML(blogCategories, blogState.category, "selectBlogCategory");
}

function renderBlogGrid() {
  const all = getArticlesBySection("blog");
  const filtered = blogState.category === "All" ? all : all.filter((a) => a.tag === blogState.category);
  const visible = filtered.slice(0, blogState.visibleCount);

  const grid = document.getElementById("blog-grid");
  if (visible.length === 0) {
    grid.innerHTML = `<p class="section-sub">No stories match this category yet — check back soon.</p>`;
  } else {
    grid.innerHTML = `<div class="row g-4">${visible
      .map((a) => `<div class="col-md-6 col-lg-4">${articleCardHTML(a)}</div>`)
      .join("")}</div>`;
  }

  const loadMoreWrap = document.getElementById("blog-load-more-wrap");
  loadMoreWrap.innerHTML = blogState.visibleCount < filtered.length
    ? `<button class="btn-mu-outline" onclick="loadMoreBlogPosts()">Load More Posts</button>`
    : "";
}

function loadMoreBlogPosts() {
  blogState.visibleCount += BLOG_PAGE_SIZE;
  renderBlogGrid();
}

document.addEventListener("DOMContentLoaded", () => {
  document.getElementById("blog-featured-post").innerHTML = featuredPostHTML(getArticleBySlug("new-wave-lagos-fashion"));
  renderBlogPills();
  renderBlogGrid();
});
