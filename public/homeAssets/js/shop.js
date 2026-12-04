const SHOP_PAGE_SIZE = 8;

let shopState = { category: "All", visibleCount: SHOP_PAGE_SIZE };

function selectShopCategory(category) {
  shopState.category = category;
  shopState.visibleCount = SHOP_PAGE_SIZE;
  renderShopPills();
  renderShopGrid();
}

function getFilteredProducts() {
  if (shopState.category === "All") return products;
  return products.filter((p) => p.category === shopState.category);
}

function renderShopPills() {
  document.getElementById("shop-category-pills").innerHTML =
    pillsHTML(productCategories, shopState.category, "selectShopCategory");
}

function renderShopGrid() {
  const filtered = getFilteredProducts();
  const visible = filtered.slice(0, shopState.visibleCount);

  document.getElementById("shop-product-count").textContent = `${filtered.length} Products`;

  document.getElementById("shop-grid").innerHTML = `<div class="row g-4">${visible
    .map((p) => `<div class="col-6 col-lg-3">${productCardHTML(p)}</div>`)
    .join("")}</div>`;

  const loadMoreWrap = document.getElementById("shop-load-more-wrap");
  if (shopState.visibleCount < filtered.length) {
    loadMoreWrap.innerHTML = `<button class="btn-mu-outline" onclick="loadMoreShopProducts()">Load More Products</button>`;
  } else {
    loadMoreWrap.innerHTML = "";
  }
}

function loadMoreShopProducts() {
  shopState.visibleCount += SHOP_PAGE_SIZE;
  renderShopGrid();
}

document.addEventListener("DOMContentLoaded", () => {
  renderShopPills();
  renderShopGrid();
});
