// ---- track cards -----------------------------------------------------

function trackCardHTML(t) {
  return `
    <a href="track.html?slug=${t.slug}" class="track-card-link">
      <div class="track-card">
        <div class="track-art">
          <img src="${t.img}" alt="${t.title}">
          <div class="vinyl"><div class="vinyl-disc"></div></div>
          <span class="track-genre-badge">${t.genre}</span>
        </div>
        <div class="track-info">
          <div class="track-title">${t.title}</div>
          <div class="track-meta">${t.artist}${t.releaseDate ? " · " + t.releaseDate : ""}</div>
        </div>
      </div>
    </a>
  `;
}

function releaseCardHTML(t) {
  return `
    <a href="track.html?slug=${t.slug}" class="release-card">
      <div class="release-art">
        <img src="${t.img}" alt="${t.title}">
        <span class="track-genre-badge">${t.genre}</span>
      </div>
      <div class="track-info">
        <div class="track-title">${t.title}</div>
        <div class="track-meta">${t.artist}</div>
      </div>
    </a>
  `;
}

// ---- article cards -----------------------------------------------------

function articleCardHTML(a) {
  return `
    <a href="story.html?slug=${a.slug}" class="track-card-link">
      <div class="news-card">
        <div class="news-thumb"><img src="${a.heroImage}" alt="${a.title}"></div>
        <div class="news-body">
          <span class="news-tag">${a.tag}</span>
          <div class="news-title">${a.title}</div>
          <p class="news-excerpt">${a.excerpt}</p>
          <div class="news-meta">${a.date} &middot; ${a.readTime}</div>
        </div>
      </div>
    </a>
  `;
}

function featuredPostHTML(a) {
  return `
    <a href="story.html?slug=${a.slug}" class="featured-post">
      <img src="${a.heroImage}" alt="${a.title}">
      <div class="featured-post-body">
        <span class="news-tag">${a.tag}</span>
        <h3>${a.title}</h3>
        <p>${a.excerpt}</p>
        <span class="btn-mu-solid d-inline-block">Read the Story &rarr;</span>
      </div>
    </a>
  `;
}

// ---- product cards -----------------------------------------------------

function productCardHTML(p) {
  return `
    <div class="merch-card">
      <a href="product.html?slug=${p.slug}">
        <div class="merch-thumb">
          ${p.isNew ? '<span class="merch-badge-new">New</span>' : ""}
          <img src="${p.images[0]}" alt="${p.name}">
        </div>
      </a>
      <div class="merch-body">
        <a href="product.html?slug=${p.slug}" class="merch-name-link">
          <div class="merch-name">${p.name}</div>
        </a>
        <div class="merch-size">${p.sizes.join(" · ")}</div>
        <div class="merch-price">${formatNaira(p.price)}</div>
        <button class="btn-mu-dark" onclick="handleQuickAddToCart('${p.slug}', event)">Add to Cart</button>
      </div>
    </div>
  `;
}

// Used by the "Add to Cart" button on a product *card* (not the full
// product page, which has its own size/color/quantity picker).
function handleQuickAddToCart(slug, evt) {
  evt.preventDefault();
  evt.stopPropagation();
  const product = getProductBySlug(slug);
  if (!product) return;
  addToCart(product, product.sizes[0]);
  const btn = evt.currentTarget;
  const original = btn.textContent;
  btn.textContent = "✓ Added";
  setTimeout(() => { btn.textContent = original; }, 1200);
}

// ---- pill filters (category / genre) ------------------------------------

// `onSelectFn` is the *name* of a page-level function to call on click,
// e.g. pillsHTML(genres, activeGenre, "selectGenre").
function pillsHTML(items, active, onSelectFn) {
  return items
    .map(
      (item) =>
        `<button type="button" class="genre-pill ${item === active ? "active" : ""}" onclick="${onSelectFn}('${item}')">${item}</button>`
    )
    .join("");
}

// ---- accordion (FAQ) -----------------------------------------------------

// Renders a list of {q, a} items into `container` as an accordion, with
// `openIndex` starting open (pass -1 for none open).
function renderAccordion(container, items, openIndex = 0) {
  container.innerHTML = items
    .map((item, i) => {
      const isOpen = i === openIndex;
      return `
        <div class="accordion-item-mu ${isOpen ? "open" : ""}">
          <button type="button" class="accordion-item-mu-header" onclick="toggleAccordionItem(this)">
            <span>${item.q}</span>
            <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16" class="accordion-chevron">
              <path d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708Z" />
            </svg>
          </button>
          <p class="accordion-item-mu-body">${item.a}</p>
        </div>
      `;
    })
    .join("");
}

function toggleAccordionItem(headerEl) {
  const item = headerEl.closest(".accordion-item-mu");
  const wasOpen = item.classList.contains("open");
  const container = item.closest(".accordion-mu");
  container.querySelectorAll(".accordion-item-mu.open").forEach((el) => el.classList.remove("open"));
  if (!wasOpen) item.classList.add("open");
}

// ---- misc helpers -----------------------------------------------------

// Reads a query-string parameter, e.g. getQueryParam("slug") on
// track.html?slug=calm-down-1 returns "calm-down-1".
function getQueryParam(name) {
  return new URLSearchParams(window.location.search).get(name);
}
