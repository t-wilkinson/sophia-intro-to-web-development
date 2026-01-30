<?php include "header.php"; ?>

<main class="max-w-7xl mx-auto px-4 py-12 sm:px-6 lg:px-8">
  <div class="flex flex-col md:flex-row md:items-center justify-between mb-12">
    <div>
      <h1 class="text-4xl text-midnight">Inventory Gallery</h1>
      <p class="text-gray-500">Bibendum egestas iaculis massa nisl malesu</p>
    </div>
    <button onclick="toggleCart()" class="mt-4 md:mt-0 bg-paper hover:bg-literature hover:text-white px-6 py-3 rounded-full font-bold transition-all flex items-center space-x-2">
      <span>View Shopping Cart</span>
      <span class="bg-romantic text-white px-2 py-0.5 rounded-full text-xs" id="cartCountBtn">0</span>
    </button>
  </div>

  <!-- Product Grid 3x3 -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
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
    ],
    [
    "name" => "Sorcerer Chronicles",
    "desc" => "Cursus mi pretium tellus duis convallis tempus leo.",
    "img" => "images/Client3_Book3.png",
    ],
    [
    "name" => "Ball Magazine",
    "desc" => "Aenean sed diam urna tempor pulvinar vivamus fringilla.",
    "img" => "images/Client3_Magazine1.png",
    ],
    [
    "name" => "Travel Magazine",
    "desc" => "Nec metus bibendum egestas iaculis massa nisl malesuada.",
    "img" => "images/Client3_Magazine2.png",
    ],
    [
    "name" => "Eat Magazine",
    "desc" => "Integer nunc posuere ut hendrerit semper vel class.",
    "img" => "images/Client3_Magazine3.png",
    ],
    [
    "name" => "Haven Notebook",
    "desc" => "Taciti sociosqu ad litora torquent per conubia nostra.",
    "img" => "images/Client3_Notebook.png",
    ],
    [
    "name" => "Literary Stickers",
    "desc" => "Himenaeos orci varius natoque penatibus et magnis dis.",
    "img" => "images/Client3_Stickers.png",
    ],
    [
    "name" => "Read Tote Bag",
    "desc" => "Montes nascetur ridiculus mus donec rhoncus eros lobortis.",
    "img" => "images/Client3_ToteBag.png",
    ],
    ];

    foreach ($products as $p): ?>
    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow border border-gray-100 flex flex-col">
      <div class="aspect-[4/3] bg-gray-200">
        <img class="w-full h-full object-cover" src="<?php echo $p[
          "img"
          ]; ?>" alt="<?php echo $p["desc"]; ?>" />
      </div>
      <div class="p-6 flex-1 flex flex-col">
        <h3 class="title-large text-xl text-midnight mb-2"><?php echo $p[
          "name"
          ]; ?></h3>
        <p class="text-sm text-gray-600 mb-6 flex-1"><?php echo $p[
          "desc"
          ]; ?></p>
        <button onclick="addToCart('<?php echo $p["name"]; ?>')"
          class="w-full bg-worm text-white font-bold py-3 rounded hover:bg-literature transition-colors uppercase tracking-widest text-xs">
          Add to Cart
        </button>
      </div>
    </div>
    <?php endforeach;
    ?>
  </div>
</main>

<?php include "footer.php"; ?>
