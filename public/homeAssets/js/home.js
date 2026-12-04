document.addEventListener("DOMContentLoaded", () => {
  // ---- ticker (doubled for a seamless CSS scroll loop) ----
  const doubledTicker = [...tickerList, ...tickerList];
  document.getElementById("ticker-track").innerHTML = doubledTicker
    .map(
      (item) => `
      <span class="mu-tick-item">
        <span class="mu-tick-num">${item.n}</span>
        ${item.t} <span class="mu-tick-artist">${item.a}</span>
      </span>`
    )
    .join("");

  // ---- trending tracks ----
  document.getElementById("trending-tracks-grid").innerHTML = trendingTracks
    .map((t) => `<div class="col-6 col-lg-3">${trackCardHTML(t)}</div>`)
    .join("");

  // ---- featured artists ----
  document.getElementById("artists-grid").innerHTML = homeArtists
    .map(
      (a) => `
      <div class="col-6 col-lg-3">
        <div class="artist-card">
          <div class="artist-avatar"><img src="${a.img}" alt="${a.name}"></div>
          <div class="artist-name">${a.name}</div>
          <div class="artist-meta">${a.meta}</div>
          <button class="btn-mu-dark">View Profile</button>
        </div>
      </div>`
    )
    .join("");

  // ---- news teaser (3 latest blog posts) ----
  const homeNews = getArticlesBySection("blog").slice(0, 3);
  document.getElementById("home-news-grid").innerHTML = homeNews
    .map((a) => `<div class="col-md-4">${articleCardHTML(a)}</div>`)
    .join("");

  // ---- service teasers ----
  document.getElementById("service-teasers-row").innerHTML = homeServiceTeasers
    .map(
      (s) => `
      <div class="col-6 col-lg">
        <div class="service-chip">
          <h6>${s.title}</h6>
          <p>${s.desc}</p>
        </div>
      </div>`
    )
    .join("");

  // ---- why choose features ----
  document.getElementById("features-grid").innerHTML = homeFeatures
    .map(
      (f) => `
      <div class="col-md-6 col-lg-4">
        <div class="feature-card">
          <div class="feature-icon"></div>
          <h6>${f.title}</h6>
          <p>${f.desc}</p>
        </div>
      </div>`
    )
    .join("");

  // ---- EPK checklist ----
  const epkChecks = [
    "AI-generated biography",
    "Shareable profile — musicuntamed.com/artist/you",
    "Download as PDF",
    "Media-ready presentation"
  ];
  const checkIcon = `<svg width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path d="M13.485 1.431a1.5 1.5 0 0 1 .084 2.118l-7.5 8.25a1.5 1.5 0 0 1-2.15.048l-3.75-3.75a1.5 1.5 0 1 1 2.122-2.122l2.628 2.628 6.447-7.088a1.5 1.5 0 0 1 2.119-.084Z"/></svg>`;
  document.getElementById("epk-checks").innerHTML = epkChecks
    .map((c) => `<div class="epk-check">${checkIcon}${c}</div>`)
    .join("");

  // ---- lifestyle category pills (just links, no filtering here) ----
  document.getElementById("lifestyle-pills").innerHTML = lifestyleCategories
    .filter((c) => c !== "All")
    .map((c) => `<a href="lifestyle.html" class="lifestyle-pill">${c}</a>`)
    .join("");

  // ---- merch teaser ----
  document.getElementById("home-merch-grid").innerHTML = products
    .slice(0, 4)
    .map((p) => `<div class="col-6 col-lg-3">${productCardHTML(p)}</div>`)
    .join("");

  // ---- success stories ----
  document.getElementById("stories-grid").innerHTML = homeStories
    .map(
      (s) => `
      <div class="col-md-4">
        <div class="quote-card">
          <div class="quote-mark">&ldquo;</div>
          <p class="quote-text">"${s.text}"</p>
          <div class="quote-source">— ${s.source}</div>
        </div>
      </div>`
    )
    .join("");

  // ---- partners ----
  document.getElementById("partners-row").innerHTML = homePartners
    .map((p) => `<span class="partner-name">${p}</span>`)
    .join("");
});
