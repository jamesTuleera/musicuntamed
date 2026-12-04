// Simple cart "engine" built on localStorage so the cart survives from page
// to page (a plain multi-page site reloads JS on every navigation, so we
// can't just keep this in a JS variable like the React version did).

const CART_STORAGE_KEY = "mu_cart_items";

// Demo starting cart so /cart.html has something to show on a first visit.
// Once the user changes anything, their own version is what gets saved.
const DEFAULT_CART_ITEMS = [
  { id: 1, slug: "untamed-logo-hoodie", name: "Untamed Logo Hoodie", meta: "Size L · Black",
    price: 50000, img: "https://picsum.photos/seed/mu-hoodie-main/200/200", qty: 1 },
  { id: 2, slug: "rema-calm-down-tour-tee", name: 'Rema "Calm Down" Tour Tee', meta: "Size M",
    price: 42000, img: "https://picsum.photos/seed/mu-tour-tee/200/200", qty: 2 },
  { id: 3, slug: "culture-snapback-cap", name: "Culture Snapback Cap", meta: "One Size",
    price: 20000, img: "https://picsum.photos/seed/mu-merch-cap/200/200", qty: 1 }
];

const CART_SHIPPING = 1400;
const CART_TAX = 500;

function getCart() {
  const raw = localStorage.getItem(CART_STORAGE_KEY);
  if (raw === null) {
    // First time this browser has visited — seed the demo cart.
    saveCart(DEFAULT_CART_ITEMS);
    return DEFAULT_CART_ITEMS;
  }
  try {
    return JSON.parse(raw);
  } catch (e) {
    return [];
  }
}

function saveCart(items) {
  localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(items));
  updateCartBadge();
}

function addToCart(product, meta = "") {
  const items = getCart();
  const existing = items.find((i) => i.slug === product.slug && i.meta === meta);

  if (existing) {
    existing.qty += 1;
  } else {
    items.push({
      id: Date.now(),
      slug: product.slug,
      name: product.name,
      meta,
      price: product.price,
      img: product.images ? product.images[0] : product.img,
      qty: 1
    });
  }

  saveCart(items);
}

function removeFromCart(id) {
  const items = getCart().filter((i) => i.id !== id);
  saveCart(items);
}

function updateCartQty(id, qty) {
  const items = getCart().map((i) => (i.id === id ? { ...i, qty: Math.max(1, qty) } : i));
  saveCart(items);
}

function getCartTotals() {
  const items = getCart();
  const subtotal = items.reduce((sum, i) => sum + i.price * i.qty, 0);
  const itemCount = items.reduce((sum, i) => sum + i.qty, 0);
  const shipping = items.length ? CART_SHIPPING : 0;
  const tax = items.length ? CART_TAX : 0;
  const total = subtotal + shipping + tax;
  return { subtotal, shipping, tax, total, itemCount };
}

// Keeps the little badge on the navbar cart icon in sync. Safe to call on
// any page — it just no-ops if the badge element isn't on the page.
function updateCartBadge() {
  const badge = document.getElementById("navbar-cart-badge");
  if (!badge) return;
  const { itemCount } = getCartTotals();
  if (itemCount > 0) {
    badge.textContent = itemCount;
    badge.classList.remove("d-none");
  } else {
    badge.classList.add("d-none");
  }
}
