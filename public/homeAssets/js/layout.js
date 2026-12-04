// Every page has two empty containers in its HTML:
//   <div id="site-navbar"></div>
//   <div id="site-footer"></div>
// This file fills them in on page load, so the navbar/footer only need to
// be written once here instead of copy-pasted into every .html file.

function currentPageFile() {
  const path = window.location.pathname;
  return path.substring(path.lastIndexOf("/") + 1) || "index.html";
}

function renderNavbar() {
  const container = document.getElementById("site-navbar");
  if (!container) return;

  const current = currentPageFile();

  const linksHtml = navLinks
    .map((link) => {
      const isActive = link.href === current;
      return `<li class="nav-item">
        <a class="nav-link ${isActive ? "active" : ""}" href="${link.href}">${link.label}</a>
      </li>`;
    })
    .join("");

  container.innerHTML = `
    <nav class="navbar navbar-expand-lg mu-navbar">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.html">
          <div class="mu-brand-mark">M</div>
          <div class="mu-brand-text">Music<span>Untamed</span></div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
          <ul class="navbar-nav mx-auto my-2 my-lg-0">${linksHtml}</ul>
          <div class="d-flex align-items-center gap-3">
            <a href="cart.html" class="navbar-cart-link">
              <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path d="M3 3h2l2.4 12.4a2 2 0 0 0 2 1.6h8.4a2 2 0 0 0 2-1.6L22 8H6" stroke-linecap="round" stroke-linejoin="round" />
                <circle cx="9" cy="21" r="1.4" />
                <circle cx="18" cy="21" r="1.4" />
              </svg>
              <span id="navbar-cart-badge" class="navbar-cart-badge d-none"></span>
            </a>
            <a href="#login" class="fw-semibold" style="color:var(--mu-ink); font-size:.92rem;">Log In</a>
            <a href="#create-account" class="btn-mu-outline">Create Account</a>
          </div>
        </div>
      </div>
    </nav>
  `;

  if (typeof updateCartBadge === "function") updateCartBadge();
}

function renderFooter() {
  const container = document.getElementById("site-footer");
  if (!container) return;

  container.innerHTML = `
    <footer class="mu-footer" id="contact">
      <div class="container">
        <div class="row g-4">
          <div class="col-lg-4 col-md-12">
            <a class="navbar-brand d-flex align-items-center gap-2 mb-3" href="index.html">
              <div class="mu-brand-mark">M</div>
              <div class="mu-brand-text" style="color:#fff;">Music<span style="color:var(--mu-orange);">Untamed</span></div>
            </a>
            <p class="desc">
              MusicUntamed is where music, culture and creativity connect. We empower
              artists, inspire fans, and celebrate the voices shaping entertainment worldwide.
            </p>
          </div>

          <div class="col-lg-2 col-6 col-md-3">
            <h6>Quick Links</h6>
            <a href="index.html">Home</a>
            <a href="music.html">Music</a>
            <a href="services.html">Services</a>
            <a href="lifestyle.html">Fashion</a>
            <a href="blog.html">Blog</a>
            <a href="about.html">About</a>
            <a href="contact.html">Contact</a>
          </div>

          <div class="col-lg-2 col-6 col-md-3">
            <h6>Artist Resources</h6>
            <a href="service.html?slug=music-distribution">Music Distribution</a>
            <a href="service.html?slug=music-promotion">Music Promotion</a>
            <a href="index.html#epk">AI EPK</a>
            <a href="music.html">Submit Music</a>
            <a href="services.html">Pricing</a>
          </div>

          <div class="col-lg-2 col-6 col-md-3">
            <h6>Support</h6>
            <a href="faq.html">Help Center</a>
            <a href="faq.html">FAQs</a>
            <a href="privacy.html">Privacy Policy</a>
            <a href="terms.html">Terms &amp; Conditions</a>
            <a href="privacy.html">Cookie Policy</a>
          </div>

          <div class="col-lg-2 col-6 col-md-3">
            <h6>Contact</h6>
            <a href="mailto:hello@musicuntamed.com">hello@musicuntamed.com</a>
            <a href="tel:+2340000000000">+234 (000) 000-0000</a>
            <div class="mt-2">
              <a href="#facebook" class="footer-social">
                <svg width="15" height="15" fill="currentColor" viewBox="0 0 16 16"><path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951Z"/></svg>
              </a>
              <a href="#twitter" class="footer-social">
                <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.6.75Zm-.86 13.028h1.36L4.323 2.145H2.865l8.875 11.633Z"/></svg>
              </a>
              <a href="#instagram" class="footer-social">
                <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708C16 15.487 15.474 16 14.825 16H1.175A1.15 1.15 0 0 1 0 14.854V1.146zm4.943 12.248V6.169H2.542v7.225h2.401zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248-.822 0-1.359.54-1.359 1.248 0 .694.521 1.248 1.327 1.248h.016zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016l.016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225h2.4z"/></svg>
              </a>
            </div>
          </div>
        </div>

        <div class="footer-bottom">
          <span>&copy; 2026 MusicUntamed. All rights reserved.</span>
          <span class="tagline">LET THE MUSIC RUN WILD.</span>
        </div>
      </div>
    </footer>
  `;
}

document.addEventListener("DOMContentLoaded", () => {
  renderNavbar();
  renderFooter();
});
