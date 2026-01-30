<?php include "header.php"; ?>

<!-- Hero Section -->
<section class="relative bg-ink overflow-hidden">
  <div class="max-w-7xl mx-auto px-4 py-20 sm:px-6 lg:px-8 relative z-10">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">

      <div class="order-2 md:order-1">
        <h1 class="text-5xl md:text-7xl text-paper mb-6 leading-tight">
          Where Every Page <br><span class="text-white">Is A Discovery</span>
        </h1>
        <p class="text-xl text-white/80 mb-8 max-w-xl">
          Lorem ipsum dolor sit amet consectetur adipiscing elit. Dolor sit amet consectetur adipiscing elit quisque faucibus.
        </p>
        <div class="flex flex-wrap gap-4">
          <a href="gallery.php" class="bg-romantic hover:bg-red-900 text-white px-8 py-3 rounded-md font-bold text-lg transition-all shadow-xl">
            Shop Collection
          </a>
          <a href="about.php" class="bg-paper hover:bg-white text-midnight px-8 py-3 rounded-md font-bold text-lg transition-all">
            Our Hours
          </a>
        </div>
      </div>

      <div class="order-1 md:order-2">
        <div class="relative">
          <div class="absolute -top-4 -right-4 w-full h-full border-2 border-paper/20 rounded-2xl hidden md:block"></div>
          <img src="images/Hero.png"
            alt="Cozy Bookstore Interior"
            class="relative z-10 rounded-2xl shadow-2xl border-4 border-paper/10 object-cover h-[300px] md:h-[450px] w-full" >
        </div>
      </div>

    </div>
  </div>
</section>

<main class="max-w-7xl mx-auto px-4 py-16 sm:px-6 lg:px-8">

  <!-- Selling fast -->
  <div class="mb-20 flex flex-col items-center">
    <h2 class="title-large text-3xl text-center mb-12">Selling Fast</h2>
    <div class="grid grid-cols-2 gap-6 w-full max-w-xl">
      <?php

      $products = [
      [
      "name" => "Brie Mine 4Ever",
      "desc" => "Lorem ipsum dolor sit amet consectetur adipiscing elit.",
      "img" => "images/Client3_Book1.png",
      ],
      [
      "name" => "Glory Riders",
      "desc" => "Faucibus ex sapien vitae pellentesque sem placerat in.",
      "img" => "images/Client3_Book2.png",
      ]
      ];
      foreach ($products as $p): ?>
      <a tabindex="0" onclick="addToCart('<?php echo $p["name"]; ?>'); document.location.href = '/gallery.php'">
        <div class="group relative overflow-hidden rounded-xl bg-paper flex items-center justify-center text-white p-4 flex-col space-y-4 text-center cursor-pointer">
          <img class="w-full h-full object-cover rounded-lg aspect-square" src="<?php echo $p[
            "img"
            ]; ?>" alt="<?php echo $p["desc"]; ?>" />

          <span class="font-bold text-xl text-ink group-hover:scale-110 transition-transform"><?php echo $p['name'] ?></span>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>


  <!-- Curated collections -->
  <div class="mb-20">
    <h2 class="title-large text-3xl text-center mb-12">Curated Collections</h2>
    <ul class="grid grid-cols-2 md:grid-cols-4 gap-6">
      <li tabindex="0" class="group relative overflow-hidden rounded-lg aspect-square bg-quill flex items-center justify-center text-white p-4 text-center cursor-pointer">
        <span class="font-impact text-xl group-hover:scale-110 transition-transform">ROMANCE<br>NOVELS</span>
      </li>
      <li tabindex="0" class="group relative overflow-hidden rounded-lg aspect-square bg-worm flex items-center justify-center text-white p-4 text-center cursor-pointer">
        <span class="font-impact text-xl group-hover:scale-110 transition-transform">AMET<br>CONSECTETUR</span>
      </li>
      <li tabindex="0" class="group relative overflow-hidden rounded-lg aspect-square bg-literature flex items-center justify-center text-white p-4 text-center cursor-pointer">
        <span class="font-impact text-xl group-hover:scale-110 transition-transform">ADIPISCING<br>ELIT</span>
      </li>
      <li tabindex="0" class="group relative overflow-hidden rounded-lg aspect-square bg-romantic flex items-center justify-center text-white p-4 text-center cursor-pointer">
        <span class="font-impact text-xl group-hover:scale-110 transition-transform">QUISQUE<br>FAUCIBUS</span>
      </li>
    </ul>
  </div>

  <!-- Various perks and features -->
  <div class="grid md:grid-cols-3 gap-12 py-16 border-y border-gray-100">
    <div class="text-center">
      <div class="bg-paper/30 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
        <span class="text-romantic font-bold text-2xl">01</span>
      </div>
      <h3 class="font-bold text-xl mb-1">Shopping Perks</h3>
      <p class="text-sm text-gray-600">Lorem dolor sit amet consectetur adipiscing elit. Sit amet consectetur adipiscing elit quisque faucibus ex.</p>
    </div>
    <div class="text-center">
      <div class="bg-paper/30 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
        <span class="text-romantic font-bold text-2xl">02</span>
      </div>
      <h3 class="font-bold text-xl mb-1">Staff Recommendations</h3>
      <p class="text-sm text-gray-600">Sit amet consectetur adipiscing elit quisque faucibus ex. Adipiscing elit ex sapien vitae pellentesque.</p>
    </div>
    <div class="text-center">
      <div class="bg-paper/30 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
        <span class="text-romantic font-bold text-2xl">03</span>
      </div>
      <h3 class="font-bold text-xl mb-1">Member Discounts</h3>
      <p class="text-sm text-gray-600">Adipiscing elit quisque faucibus ex sapien vitae pellentesque.</p>
    </div>
  </div>

  <!-- Randomly generated quote about books-->
  <div class="mt-14 py-16 bg-paper rounded-3xl text-center px-6">
    <?php
    // Quotes generated with ChatGPT
    $bookQuotes = [
    [
    "name" => "Sarah J.",
    "quote" => "The curated selections are incredible. I found my new favorite author through their monthly recommendations!",
    ],
    [
    "name" => "David M.",
    "quote" => "Lightning-fast shipping. My books arrived in pristine condition, wrapped with actual care.",
    ],
    [
    "name" => "Elena R.",
    "quote" => "Finally, an online bookstore that feels like a local shop. Their customer service is top-notch.",
    ],
    [
    "name" => "Marcus T.",
    "quote" => "The loyalty rewards program makes it way too easy to justify adding 'just one more' book to my cart.",
    ],
    [
    "name" => "Jessica L.",
    "quote" => "I love the 'blind date with a book' feature. It's the highlight of my reading year every time.",
    ],
    [
    "name" => "Dr. Aris V.",
    "quote" => "Their collection of rare editions and hard-to-find academic titles is truly impressive.",
    ],
    [
    "name" => "Tom H.",
    "quote" => "Searching for specific genres is a breeze here. The interface is clean, fast, and very user-friendly.",
    ],
    [
    "name" => "Chloe B.",
    "quote" => "I've tried the big retailers, but I keep coming back here for the personal touch and the community feel.",
    ],
    [
    "name" => "Franklin S.",
    "quote" => "Great prices and an even better selection. This is the only place I buy my hardcovers now.",
    ],
    [
    "name" => "Maya K.",
    "quote" => "Beautifully packaged, expertly curated, and delivered right to my door. What more could a bookworm ask for?",
    ],
    ];
    $length = count($bookQuotes);
    $randIndex = mt_rand(0, $length - 1);
    $bookQuote = $bookQuotes[$randIndex];
    ?>
    <p class="title-large text-2xl italic text-midnight max-w-2xl mx-auto mb-6">"<?php echo $bookQuote[
      "quote"
      ]; ?>"</p>
    <span class="font-impact tracking-widest text-romantic">— <?php echo $bookQuote[
      "name"
      ]; ?></span>
  </div>
</main>

<?php include "footer.php"; ?>
