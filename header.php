<?php $current_page = basename($_SERVER["PHP_SELF"]); ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Haven Bookstore | Literary Discovery</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            midnight: '#2E2E4E', // Midnight Manuscript
            quill: '#5C2E5C', // Regal Quill
            literature: '#3F5461', // Literature Blue
            worm: '#3E5641', // Book Worm
            romantic: '#742C36', // Romantic Red
            paper: '#C1CFD6', // Vintage Paper
            ink: '#131C26', // Bookish Black
          },
          fontFamily: {
            sans: ['Trebuchet MS', 'ui-sans-serif', 'system-ui'],
            serif: ['Times New Roman', 'ui-serif', 'Georgia'],
            impact: ['Impact', 'Charcoal', 'sans-serif'],
            body: ['Calibri', 'Roboto', 'sans-serif'],
            caption: ['Comfortaa', 'cursive'],
          }
        }
      }
    }
    </script>
    <style type="text/css">
    body { font-family: 'Calibri', 'Roboto', sans-serif; color: #131C26; background-color: #FDFCFB; }
    h1 { font-family: 'Trebuchet MS', sans-serif; font-weight: bold; }
    .title-large { font-family: 'Times New Roman', serif; font-weight: bold; }
    .title-impact { font-family: 'Impact', sans-serif; text-transform: uppercase; }
    .caption-text { font-family: 'Comfortaa', cursive; font-size: 0.75rem; }
    </style>
  </head>
  <body class="flex flex-col min-h-screen">

    <!-- Navigation -->
    <nav class="bg-midnight sticky top-0 z-50 shadow-lg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
          <div class="flex items-center">
            <a href="index.php" class="flex items-center bg-white rounded overflow-hidden px-2 space-x-2">
              <img class="w-12 h-12 object-cover" src="images/logo-romantic-red.png" />
              <span class="text-romantic font-sans text-2xl font-bold tracking-tighter">Book Haven</span>
            </a>
          </div>
          <div class="md:hidden flex items-center">
            <button class="bg-white text-romantic font-impact font-bold p-1 rounded">Menu</button>
          </div>
          <div class="hidden md:flex items-center space-x-8">
            <a href="index.php" class="transition-colors <?php echo $current_page
              == "index.php"
              ? "text-white border-b-2 border-romantic"
              : "text-paper hover:text-white"; ?>">Home</a>
            <a href="gallery.php" class="transition-colors <?php echo $current_page
              == "gallery.php"
              ? "text-white border-b-2 border-romantic"
              : "text-paper hover:text-white"; ?>">Gallery</a>
            <a href="about.php" class="transition-colors <?php echo $current_page
              == "about.php"
              ? "text-white border-b-2 border-romantic"
              : "text-paper hover:text-white"; ?>">About Us</a>
            <a href="testimonies.php" class="transition-colors <?php echo $current_page
              == "testimonies.php"
              ? "text-white border-b-2 border-romantic"
              : "text-paper hover:text-white"; ?>">Testimonies</a>

            <!-- Cart Button -->
            <button onclick="toggleCart()" class="relative p-2 text-paper hover:text-white">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
              <span id="cartCount" class="absolute top-0 right-0 bg-romantic text-white text-[10px] rounded-full h-4 w-4 flex items-center justify-center">0</span>
            </button>
          </div>
        </div>
      </div>
    </nav>
