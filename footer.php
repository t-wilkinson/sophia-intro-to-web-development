<footer class="bg-literature text-white mt-auto">
  <div class="max-w-7xl mx-auto px-4 py-12 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
      <!-- Book haven -->
      <div class="space-y-4">
        <h3 class="text-paper font-sans font-bold text-xl">Book Haven</h3>
        <p class="text-sm opacity-80">
          We are a long-standing bookstore that has adapted to new times. It provides a diverse selection of reading materials and services that can be purchased from the website.
        </p>
      </div>

      <!-- Page links -->
      <div>
        <h4 class="font-impact text-paper mb-4">Explore</h4>
        <ul class="space-y-2 text-sm">
          <li><a href="index.php" class="hover:underline">Home</a></li>
          <li><a href="gallery.php" class="hover:underline">Gallary</a></li>
          <li><a href="about.php" class="hover:underline">About Us</a></li>
          <li><a href="testimonies.php" class="hover:underline">Testimonies</a></li>
        </ul>
      </div>

      <!-- Social media-->
      <div>
        <h4 class="font-impact text-paper mb-4">Connect</h4>
        <ul class="space-y-2">
          <li><a href="#" class="hover:text-paper transition-colors">Facebook</a> </li>
          <li><a href="#" class="hover:text-paper transition-colors">Instagram</a></li>
        </ul>
      </div>

      <!-- Subscribe -->
      <div id="subscribe-section">
        <h4 class="font-impact text-paper mb-4">Newsletter</h4>
        <p class="text-xs mb-3">Join our newsletter for exclusive promos and litterary news.</p>
        <form id="newsletterForm" class="flex flex-col space-y-2">
          <input type="email" id="subEmail" placeholder="Enter your email" required
            class="px-3 py-2 text-ink rounded focus:outline-none focus:ring-2 focus:ring-romantic">
          <button type="submit" class="bg-romantic hover:bg-red-900 text-white font-bold py-2 px-4 rounded transition-colors">
            Subscribe
          </button>
        </form>
      </div>
    </div>
    <div class="border-t border-white/10 mt-12 pt-8 text-center">
      <p class="caption-text opacity-60">&copy; 2026 Book Haven Bookstore.</p>
    </div>
  </div>
</footer>

<!-- Shopping cart -->
<div id="cartDrawer" class="fixed inset-0 z-[100] hidden overflow-hidden">
  <div class="absolute inset-0 bg-black/50" onclick="toggleCart()"></div>
  <div class="absolute inset-y-0 right-0 max-w-sm w-full bg-white shadow-xl flex flex-col">
    <div class="p-6 bg-midnight text-white flex justify-between items-center">
      <h2 class="title-large text-xl">Your Cart</h2>
      <button onclick="toggleCart()" class="text-paper hover:text-white text-2xl">&times;</button>
    </div>
    <div class="flex-1 overflow-y-auto p-6" id="cartItemsList">
      <!-- (Items injected by JS) -->
      <p class="text-center text-gray-500 italic mt-10">Your cart is empty.</p>
    </div>
    <div class="p-6 border-t space-y-3">
      <button onclick="clearCart()" class="w-full border border-literature text-literature font-bold py-2 rounded hover:bg-gray-50 transition-colors">Clear Cart</button>
      <button onclick="processOrder()" class="w-full bg-romantic text-white font-bold py-3 rounded hover:bg-red-900 transition-colors shadow-lg">Process Order</button>
    </div>
  </div>
</div>

<script src="script.js"></script>
</body>
</html>
