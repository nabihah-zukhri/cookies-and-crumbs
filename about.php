<?php
// about.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us | Cookies &amp; Crumbs</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
    .font-serif-brand { font-family: 'Playfair Display', serif; }
  </style>
</head>
<body class="bg-[#FFF9F5] text-[#52301C] overflow-x-hidden">

  <!-- Top Announcement Bar -->
  <div class="bg-[#52301C] text-[#FDEFD9] text-xs py-2 px-4 text-center">
    🍪 Freshly baked daily in small batches! Free Klang Valley delivery on orders above <strong>RM 60.00</strong>.
  </div>

  <!-- Navigation Bar -->
  <header class="sticky top-0 z-40 bg-[#FDEFD9]/95 backdrop-blur-md border-b border-[#F9C5D1]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 min-h-[5rem] flex flex-wrap items-center justify-between gap-3">
      <a href="index.php" class="flex items-center gap-3 shrink-0">
        <img src="logo.jpg" alt="Cookies & Crumbs Logo" class="w-12 h-12 sm:w-14 sm:h-14 rounded-full object-cover border-2 border-[#F47A8A] shadow-sm">
        <div>
          <span class="font-serif-brand text-xl sm:text-2xl font-bold text-[#52301C] block leading-none">
            Cookies <span class="text-[#F47A8A]">&amp;</span> Crumbs
          </span>
          <span class="text-xs italic text-[#8D5B4C]">your dessert partner</span>
        </div>
      </a>

      <nav class="flex flex-wrap items-center gap-4 text-sm font-semibold">
        <a href="index.php" class="hover:text-[#F47A8A] transition">Home</a>
        <a href="index.php#menu" class="hover:text-[#F47A8A] transition">Menu</a>
        <a href="about.php" class="text-[#F47A8A] font-bold">About Us</a>
        <a href="contact.php" class="hover:text-[#F47A8A] transition">Contact</a>
        <a href="policy.php" class="hover:text-[#F47A8A] transition">Policies</a>
      </nav>
    </div>
  </header>

  <!-- Hero / Tagline & Mission -->
  <section class="bg-gradient-to-b from-[#FDEFD9] to-[#FFF9F5] py-14 sm:py-20 border-b border-[#F9C5D1]/50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center space-y-5">
      <span class="inline-block px-4 py-1.5 rounded-full bg-[#F9C5D1]/60 text-[#52301C] text-xs font-bold tracking-wide uppercase">
        Our Story &amp; Mission
      </span>
      <h1 class="font-serif-brand text-4xl sm:text-5xl font-extrabold text-[#52301C] leading-tight">
        Your Dessert <span class="text-[#F47A8A]">Partner.</span>
      </h1>
      <p class="text-base sm:text-lg text-[#8D5B4C] leading-relaxed max-w-2xl mx-auto">
        To craft small-batch, bakery-quality cookies using honest, premium ingredients—bringing warmth, sweetness, and full allergen transparency to every doorstep in the Klang Valley.
      </p>
    </div>
  </section>

  <!-- Tell Your Story (3 Paragraphs) -->
  <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-12">
    <div class="grid md:grid-cols-12 gap-8 items-center">
      <div class="md:col-span-5">
        <div class="rounded-3xl overflow-hidden border-2 border-[#F9C5D1] shadow-lg bg-[#FDEFD9] aspect-square">
          <img src="logo.jpg" alt="Cookies & Crumbs Bakery" class="w-full h-full object-cover">
        </div>
      </div>
      <div class="md:col-span-7 space-y-4 text-justify">
        <h2 class="font-serif-brand text-2xl sm:text-3xl font-bold text-[#52301C]">
          How It All Started
        </h2>
        <p class="text-sm sm:text-base text-[#8D5B4C] leading-relaxed">
          <strong>Cookies &amp; Crumbs</strong> began as a humble home-baking passion project in the Klang Valley, driven by a simple craving for thick, gooey cookies made with real French cultured butter and 70% Belgian couverture chocolate—without shortcuts or artificial preservatives. What started with weekend batches shared among friends and family quickly grew into a beloved small-batch bakery.
        </p>
        <p class="text-sm sm:text-base text-[#8D5B4C] leading-relaxed">
          Our goal has always been to make indulgent desserts accessible, convenient, and safe to enjoy. That is why every single cookie on our online catalogue includes clear allergen transparency, freshly baked daily scheduling, and easy Klang Valley delivery—so whether you are treating yourself or sending a gift box, you can order with total confidence.
        </p>
        <p class="text-sm sm:text-base text-[#8D5B4C] leading-relaxed">
          Today, we are proud to serve a growing community of cookie lovers across the Klang Valley with signature creations like our <em>Classic Belgian Choc Chip</em>, <em>Pink Velvet Cream Cheese</em>, and <em>Matcha White Choc Macadamia</em>. As we continue to grow, we remain committed to quality craftsmanship, warm customer service, and bringing joyful moments in every cookie box.
        </p>
      </div>
    </div>

    <!-- Highlights / Values -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pt-4">
      <div class="bg-white rounded-3xl p-6 border border-[#F9C5D1] shadow-sm text-center space-y-2">
        <span class="text-3xl">🧈</span>
        <h3 class="font-serif-brand text-lg font-bold text-[#52301C]">Premium Ingredients</h3>
        <p class="text-xs text-[#8D5B4C] leading-relaxed">Baked fresh in small batches using French cultured butter and rich Belgian chocolate.</p>
      </div>
      <div class="bg-white rounded-3xl p-6 border border-[#F9C5D1] shadow-sm text-center space-y-2">
        <span class="text-3xl">⚠️</span>
        <h3 class="font-serif-brand text-lg font-bold text-[#52301C]">Allergen Transparency</h3>
        <p class="text-xs text-[#8D5B4C] leading-relaxed">Every flavor clearly lists its allergens so you can filter and choose safely.</p>
      </div>
      <div class="bg-white rounded-3xl p-6 border border-[#F9C5D1] shadow-sm text-center space-y-2">
        <span class="text-3xl">🚚</span>
        <h3 class="font-serif-brand text-lg font-bold text-[#52301C]">Klang Valley Delivery</h3>
        <p class="text-xs text-[#8D5B4C] leading-relaxed">Enjoy free delivery across the Klang Valley on all orders above RM 60.00.</p>
      </div>
    </div>

    <!-- CTA -->
    <div class="text-center pt-4">
      <a href="index.php#menu" class="inline-flex items-center px-8 py-3.5 rounded-full bg-[#52301C] text-[#FDEFD9] hover:bg-[#F47A8A] text-sm font-bold shadow-md transition">
        Explore Our Cookie Menu →
      </a>
    </div>
  </main>

  <!-- Simple Footer -->
  <footer class="bg-[#52301C] text-[#FDEFD9] py-8 mt-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
      <p>&copy; <?= date('Y') ?> Cookies &amp; Crumbs. All rights reserved.</p>
      <div class="flex flex-wrap gap-4">
        <a href="index.php" class="hover:text-[#F9C5D1]">Home</a>
        <a href="about.php" class="hover:text-[#F9C5D1]">About Us</a>
        <a href="contact.php" class="hover:text-[#F9C5D1]">Contact Us</a>
        <a href="policy.php" class="hover:text-[#F9C5D1]">Privacy &amp; Return Policy</a>
      </div>
    </div>
  </footer>

</body>
</html>
