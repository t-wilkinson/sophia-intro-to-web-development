document.addEventListener("DOMContentLoaded", () => {
  updateCartCount();
  checkSubscribedState();
});

// Shopping cart
function getCart() {
  return JSON.parse(sessionStorage.getItem("bookHavenCart")) || [];
}

function saveCart(cart) {
  sessionStorage.setItem("bookHavenCart", JSON.stringify(cart));
  updateCartCount();
}

function addToCart(itemName) {
  const cart = getCart();
  cart.push(itemName);
  saveCart(cart);
  alert("Item added.");
}

function updateCartCount() {
  const count = getCart().length;
  const badge = document.getElementById("cartCount");
  const badgeBtn = document.getElementById("cartCountBtn");
  if (badge) badge.innerText = count;
  if (badgeBtn) badgeBtn.innerText = count;
}

function toggleCart() {
  const drawer = document.getElementById("cartDrawer");
  if (drawer.classList.contains("hidden")) {
    renderCart();
    drawer.classList.remove("hidden");
  } else {
    drawer.classList.add("hidden");
  }
}

function renderCart() {
  const cart = getCart();
  const list = document.getElementById("cartItemsList");
  list.innerHTML = "";

  if (cart.length === 0) {
    list.innerHTML =
      '<p class="text-center text-gray-400 italic mt-10">Your cart is empty.</p>';
  } else {
    const itemsWrapper = document.createElement("div");
    itemsWrapper.className = "space-y-4";

    cart.forEach((item, index) => {
      const row = document.createElement("div");
      row.className =
        "flex justify-between items-center p-3 bg-gray-50 rounded-lg border";
      row.innerHTML = `
<span class="font-bold text-midnight text-sm">${item}</span>
<span class="text-xs text-gray-400">Qty: 1</span>
`;
      itemsWrapper.appendChild(row);
    });
    list.appendChild(itemsWrapper);
  }
}

function clearCart() {
  sessionStorage.removeItem("bookHavenCart");
  alert("Cart is cleared");
  renderCart();
  updateCartCount();
}

function processOrder() {
  const cart = getCart();
  if (cart.length === 0) {
    alert("Your cart is empty");
    return;
  }
  alert("Thanks for your order.");
  clearCart();
  toggleCart();
}

// Form web storage
const feedbackForm = document.getElementById("feedbackForm");
if (feedbackForm) {
  feedbackForm.addEventListener("submit", function (e) {
    e.preventDefault();
    const data = {
      name: document.getElementById("formName").value,
      email: document.getElementById("formEmail").value,
      subject: document.getElementById("formPhone").value,
      subject: document.getElementById("formSubject").value,
      message: document.getElementById("formMessage").value,
      timestamp: new Date().toISOString(),
    };

    let logs = JSON.parse(sessionStorage.getItem("bh_inquiries")) || [];
    logs.push(data);
    sessionStorage.setItem("bh_inquiries", JSON.stringify(logs));

    alert(`Thank you ${data.name}! Your form has been stored and received.`);
    feedbackForm.reset();
  });
}

// Subscription
const newsletterForm = document.getElementById("newsletterForm");
if (newsletterForm) {
  newsletterForm.addEventListener("submit", function (e) {
    e.preventDefault();
    const email = document.getElementById("subEmail").value;

    // Save to web storage
    sessionStorage.setItem("bh_subscribed_email", email);
    alert("Successfully subscribed to the Book Haven newsletter!");
    checkSubscribedState();
  });
}

function checkSubscribedState() {
  const subEmail = sessionStorage.getItem("bh_subscribed_email");
  const section = document.getElementById("subscribe-section");
  if (subEmail && section) {
    section.innerHTML = `
<h4 class="font-impact text-paper mb-4">Stay Inspired</h4>
<div class="bg-white/10 p-4 rounded-lg">
  <p class="text-xs text-paper mb-1">Subscribed as:</p>
  <p class="text-sm font-bold truncate">${subEmail}</p>
  <button onclick="unsubscribe()" class="text-[10px] underline mt-2 opacity-50 hover:opacity-100">Unsubscribe</button>
</div>
`;
  }
}

function unsubscribe() {
  sessionStorage.removeItem("bh_subscribed_email");
  location.reload(); // Refresh the footer UI
}
