const NEWSLETTER_DEFAULT_MSG =
  "By subscribing, you agree to receive updates from MusicUntamed. You can unsubscribe at any time.";
const NEWSLETTER_EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

// Renders the newsletter card into #newsletter-root (if present on the page)
// and wires up its submit handling.
function renderNewsletter() {
  const root = document.getElementById("newsletter-root");
  if (!root) return;

  root.innerHTML = `
    <div class="newsletter-wrap">
      <div class="newsletter-card">
        <h2>Stay in the Loop</h2>
        <p>
          Be the first to hear about new music, exclusive interviews, artist releases, events,
          promotions, and cultural stories delivered straight to your inbox.
        </p>
        <form class="newsletter-form d-flex" id="newsletter-form" novalidate>
          <input type="email" class="form-control" id="newsletter-email" placeholder="Enter your email address" required>
          <button type="submit" class="btn">Subscribe</button>
        </form>
        <div class="newsletter-fine" id="newsletter-fine">${NEWSLETTER_DEFAULT_MSG}</div>
      </div>
    </div>
  `;

  const form = document.getElementById("newsletter-form");
  const fine = document.getElementById("newsletter-fine");
  const emailInput = document.getElementById("newsletter-email");

  form.addEventListener("submit", (e) => {
    e.preventDefault();
    const email = emailInput.value.trim();

    if (NEWSLETTER_EMAIL_PATTERN.test(email)) {
      fine.textContent = "You're in! Thanks for subscribing — check your inbox to confirm.";
      fine.style.color = "#2b1656";
      fine.style.fontWeight = "600";
      emailInput.value = "";
    } else {
      fine.textContent = "Please enter a valid email address.";
      fine.style.color = "#5a2c14";
      fine.style.fontWeight = "600";
      setTimeout(() => {
        fine.textContent = NEWSLETTER_DEFAULT_MSG;
        fine.style.color = "#5a2c14";
        fine.style.fontWeight = "400";
      }, 2500);
    }
  });
}

document.addEventListener("DOMContentLoaded", renderNewsletter);
