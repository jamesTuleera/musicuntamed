let productState = { activeImage: 0, color: null, size: null, qty: 1 };

// Turns a plain color name into something visible on a small round swatch.
function swatchColor(name) {
  const map = {
    Black: "#1a1a1a", Red: "#c0392b", White: "#f2f2f2", Navy: "#1b2a4a",
    Maroon: "#5a1f2e", Yellow: "#e8c547", Natural: "#d8cdb8", Rust: "#a4522a",
    Olive: "#5c5c3f", Purple: "#4c2a8c", Orange: "#ff7a3d"
  };
  return map[name] || "#ccc";
}

function renderProductGallery(product) {
  const thumbs = product.images.length > 1
    ? `<div class="product-thumb-row">${product.images
        .map(
          (img, i) => `
        <button type="button" class="product-thumb ${i === productState.activeImage ? "active" : ""}" onclick="selectProductImage(${i})">
          <img src="${img}" alt="${product.name} view ${i + 1}">
        </button>`
        )
        .join("")}</div>`
    : "";

  return `
    <div class="product-main-image"><img src="${product.images[productState.activeImage]}" alt="${product.name}"></div>
    ${thumbs}
  `;
}

function selectProductImage(index) {
  productState.activeImage = index;
  const product = getProductBySlug(getQueryParam("slug"));
  document.getElementById("product-gallery").innerHTML = renderProductGallery(product);
}

function renderProductPanel(product) {
  const colorPicker = product.colors.length > 1 ? `
    <div class="mb-3">
      <div class="product-option-label">Color: ${productState.color}</div>
      <div class="d-flex gap-2">
        ${product.colors
          .map(
            (c) => `<button type="button" title="${c}" class="color-swatch ${productState.color === c ? "active" : ""}" style="background:${swatchColor(c)}" onclick="selectProductColor('${c}')"></button>`
          )
          .join("")}
      </div>
    </div>` : "";

  const sizePicker = product.sizes.length > 1 ? `
    <div class="mb-3">
      <div class="product-option-label">Size</div>
      <div class="d-flex gap-2 flex-wrap">
        ${product.sizes
          .map((s) => `<button type="button" class="size-btn ${productState.size === s ? "active" : ""}" onclick="selectProductSize('${s.replace(/'/g, "\\'")}')">${s}</button>`)
          .join("")}
      </div>
    </div>` : "";

  return `
    <span class="mu-eyebrow" style="color:var(--mu-purple-700);">${product.category}</span>
    <h1 class="single-service-title" style="font-size:clamp(1.6rem, 3vw, 2.1rem);">${product.name}</h1>
    <div class="product-price-row">${formatNaira(product.price)} <span class="in-stock">In Stock</span></div>
    <p class="single-service-desc">${product.desc}</p>
    ${colorPicker}
    ${sizePicker}
    <div class="d-flex gap-3 align-items-center flex-wrap">
      <div class="qty-stepper">
        <button type="button" onclick="changeProductQty(-1)">&minus;</button>
        <span>${productState.qty}</span>
        <button type="button" onclick="changeProductQty(1)">+</button>
      </div>
      <button class="btn-mu-solid" id="product-add-btn" style="width:auto;" onclick="addProductToCart()">
        Add to Cart — ${formatNaira(product.price * productState.qty)}
      </button>
    </div>
  `;
}

function refreshProductPanel(product) {
  document.getElementById("product-panel").innerHTML = renderProductPanel(product);
}

function selectProductColor(color) {
  productState.color = color;
  refreshProductPanel(getProductBySlug(getQueryParam("slug")));
}

function selectProductSize(size) {
  productState.size = size;
  refreshProductPanel(getProductBySlug(getQueryParam("slug")));
}

function changeProductQty(delta) {
  productState.qty = Math.max(1, productState.qty + delta);
  refreshProductPanel(getProductBySlug(getQueryParam("slug")));
}

function addProductToCart() {
  const product = getProductBySlug(getQueryParam("slug"));
  const meta = [productState.size, productState.color !== "One Size" ? productState.color : null]
    .filter(Boolean)
    .join(" · ");
  for (let i = 0; i < productState.qty; i++) {
    addToCart(product, meta || undefined);
  }
  const btn = document.getElementById("product-add-btn");
  const original = btn.textContent;
  btn.textContent = "✓ Added to Cart";
  setTimeout(() => { btn.textContent = original; }, 1800);
}

function renderProductPage() {
  const product = getProductBySlug(getQueryParam("slug"));
  const content = document.getElementById("product-content");

  if (!product) {
    window.location.href = "shop.html";
    return;
  }

  productState = {
    activeImage: 0,
    color: product.colors[0],
    size: product.sizes[Math.min(2, product.sizes.length - 1)],
    qty: 1
  };

  const related = getRelatedProducts(product);

  content.innerHTML = `
    <section class="track-hero">
      <div class="container">
        <nav class="track-breadcrumb">
          <a href="shop.html">Shop</a>
          <span>/</span>
          <a href="shop.html">${product.category}</a>
          <span>/</span>
          <span class="current">${product.name}</span>
        </nav>
        <div class="row g-5">
          <div class="col-lg-6" id="product-gallery">${renderProductGallery(product)}</div>
          <div class="col-lg-6" id="product-panel">${renderProductPanel(product)}</div>
        </div>
      </div>
    </section>

    <div class="container">
      <div class="product-info-strip">
        <div><div class="product-info-label">Material</div><div class="product-info-value">${product.material}</div></div>
        <div><div class="product-info-label">Care Instructions</div><div class="product-info-value">${product.care}</div></div>
        <div><div class="product-info-label">Shipping</div><div class="product-info-value">${product.shipping}</div></div>
        <div><div class="product-info-label">Returns</div><div class="product-info-value">${product.returns}</div></div>
      </div>
    </div>

    <section class="mu-section pt-0">
      <div class="container">
        <h2 class="section-title mb-4">You Might Also Like</h2>
        <div class="row g-4">${related.map((p) => `<div class="col-6 col-lg-3">${productCardHTML(p)}</div>`).join("")}</div>
      </div>
    </section>
  `;
}

document.addEventListener("DOMContentLoaded", renderProductPage);
