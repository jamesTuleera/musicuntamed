document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("contact-prompt-form");
  if (!form) return;

  const button = form.querySelector("button[type='submit']");
  const originalLabel = button.textContent;

  form.addEventListener("submit", (e) => {
    e.preventDefault();
    button.textContent = "✓ Message Sent";
    form.reset();
    setTimeout(() => { button.textContent = originalLabel; }, 2200);
  });
});
