function cartItemHTML(item) {
  return `
    <div class="cart-item">
      <img src="${item.img}" alt="${item.name}" class="cart-item-img">
      <div class="cart-item-body">
        <div class="cart-item-name">${item.name}</div>
        ${item.meta ? `<div class="cart-item-meta">${item.meta}</div>` : ""}
        <div class="qty-stepper qty-stepper-sm">
          <button type="button" onclick="changeCartItemQty(${item.id}, -1)">&minus;</button>
          <span>${item.qty}</span>
          <button type="button" onclick="changeCartItemQty(${item.id}, 1)">+</button>
        </div>
      </div>
      <div class="cart-item-side">
        <div class="cart-item-price">${formatNaira(item.price * item.qty)}</div>
        <button type="button" class="cart-item-remove" onclick="removeCartItem(${item.id})">Remove</button>
      </div>
    </div>
  `;
}

function orderSummaryHTML() {
  const { subtotal, shipping, tax, total } = getCartTotals();
  const isEmpty = getCart().length === 0;

  return `
    <div class="order-summary-card">
      <h5>Order Summary</h5>
      <div class="order-summary-row"><span>Subtotal</span><span>${formatNaira(subtotal)}</span></div>
      <div class="order-summary-row"><span>Shipping</span><span>${formatNaira(shipping)}</span></div>
      <div class="order-summary-row"><span>Tax</span><span>${formatNaira(tax)}</span></div>
      <div class="order-summary-row order-summary-total"><span>Total</span><span>${formatNaira(total)}</span></div>
      <div class="promo-row">
        <input type="text" placeholder="Promo code" id="promo-code-input">
        <button type="button" class="btn-mu-outline" onclick="applyPromoCode()">Apply</button>
      </div>
      <button type="button" class="btn-mu-solid w-100 mt-3" ${isEmpty ? "disabled" : ""}>Proceed to Checkout &rarr;</button>
    </div>
  `;
}

function applyPromoCode() {
  const input = document.getElementById("promo-code-input");
  if (!input.value.trim()) return;
  input.placeholder = "No active promotions right now";
  input.value = "";
}

function renderCartPage() {
  const items = getCart();
  document.getElementById("cart-item-count").textContent = `${items.length} item${items.length === 1 ? "" : "s"} in your cart`;

  const content = document.getElementById("cart-content");

  if (items.length === 0) {
    content.innerHTML = `
      <div class="text-center py-5">
        <p class="section-sub mx-auto mb-4">Your cart is empty. Let's fix that.</p>
        <a href="shop.html" class="btn-mu-solid">Browse the Shop &rarr;</a>
      </div>
    `;
    return;
  }

  content.innerHTML = `
    <div class="row g-4">
      <div class="col-lg-8">${items.map(cartItemHTML).join("")}</div>
      <div class="col-lg-4">${orderSummaryHTML()}</div>
    </div>
  `;
}

function changeCartItemQty(id, delta) {
  const items = getCart();
  const item = items.find((i) => i.id === id);
  if (!item) return;
  updateCartQty(id, item.qty + delta);
  renderCartPage();
}

function removeCartItem(id) {
  removeFromCart(id);
  renderCartPage();
}

document.addEventListener("DOMContentLoaded", renderCartPage);
