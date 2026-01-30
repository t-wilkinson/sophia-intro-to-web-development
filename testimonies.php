<?php include "header.php"; ?>

<main class="max-w-7xl mx-auto px-4 py-16 sm:px-6 lg:px-8 text-center">
  <h1 class="text-5xl text-midnight mb-4">See What People Are Saying</h1>
  <p class="text-xl text-gray-500 max-w-2xl mx-auto mb-16">Taciti sociosqu ad litora torquent per conubia nostra. Himenaeos orci varius natoque penatibus et magnis dis. </p>

  <div class="grid md:grid-cols-3 gap-8">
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
    shuffle($bookQuotes);
    for ($i = 0; $i < 3; $i++) {
    $bookQuote = $bookQuotes[$i];
    ?>
    <div class="p-8 bg-paper/20 rounded-3xl border-2 border-dashed border-paper">
      <h2 class="title-large text-2xl mb-4"><?php echo $bookQuote[ "name" ]; ?></h2>
      <p class="text-sm text-gray-600"><?php echo $bookQuote[ "quote" ]; ?></p>
    </div>
    <?php 
    }
    ?>
  </div>


</main>

<?php include "footer.php"; ?>
