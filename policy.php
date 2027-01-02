<?php
// policy.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Privacy &amp; Return Policy | Cookies &amp; Crumbs</title>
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
        <a href="about.php" class="hover:text-[#F47A8A] transition">About Us</a>
        <a href="contact.php" class="hover:text-[#F47A8A] transition">Contact</a>
        <a href="policy.php" class="text-[#F47A8A] font-bold">Policies</a>
      </nav>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="bg-gradient-to-b from-[#FDEFD9] to-[#FFF9F5] py-12 sm:py-16 border-b border-[#F9C5D1]/50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center space-y-4">
      <span class="inline-block px-4 py-1.5 rounded-full bg-[#F9C5D1]/60 text-[#52301C] text-xs font-bold tracking-wide uppercase">
        Legal &amp; Store Policies
      </span>
      <h1 class="font-serif-brand text-4xl sm:text-5xl font-extrabold text-[#52301C]">
        Privacy &amp; <span class="text-[#F47A8A]">Return Policy</span>
      </h1>
      <p class="text-sm sm:text-base text-[#8D5B4C] max-w-xl mx-auto">
        Last updated: <?= date('F Y') ?>. Please review how we protect your personal information and handle order issues.
      </p>
    </div>
  </section>

  <!-- Policy Content -->
  <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-8">

    <!-- Privacy Policy Card -->
    <section id="privacy" class="bg-white rounded-3xl p-6 sm:p-10 border border-[#F9C5D1] shadow-sm space-y-6">
      <div class="border-b border-[#F9C5D1]/60 pb-4">
        <h2 class="font-serif-brand text-2xl sm:text-3xl font-bold text-[#52301C]">1. Privacy Policy</h2>
        <p class="text-xs text-[#8D5B4C] mt-1">How Cookies &amp; Crumbs collects, uses, and protects your data.</p>
      </div>

      <div class="space-y-5 text-sm sm:text-base text-[#8D5B4C] leading-relaxed text-justify">
        <div>
          <h3 class="font-bold text-[#52301C] mb-1">Information We Collect</h3>
          <p>When you place an order, create an account, or contact us through our website, we may collect personal information including your full name, email address, phone number, delivery address within the Klang Valley, and order details.</p>
        </div>

        <div>
          <h3 class="font-bold text-[#52301C] mb-1">How We Use Your Information</h3>
          <ul class="list-disc pl-5 space-y-1.5">
            <li>To process, bake, and deliver your cookie orders accurately.</li>
            <li>To send order confirmations, delivery updates, and customer support replies.</li>
            <li>To share VIP Club promotions and seasonal flavor drops (only if you opt in).</li>
            <li>To improve our menu, website functionality, and overall customer experience.</li>
          </ul>
        </div>

        <div>
          <h3 class="font-bold text-[#52301C] mb-1">Data Protection &amp; Third Parties</h3>
          <p>We take reasonable measures to keep your personal data secure and do not sell, rent, or trade your information to third parties. Information is only shared when necessary to fulfill your order (such as with delivery riders or payment providers).</p>
        </div>

        <div>
          <h3 class="font-bold text-[#52301C] mb-1">Cookies &amp; Local Storage</h3>
          <p>Our website uses basic browser storage and session cookies to keep items in your shopping cart and remember your login session while you browse.</p>
        </div>
      </div>
    </section>

    <!-- Return & Refund Policy Card -->
    <section id="returns" class="bg-white rounded-3xl p-6 sm:p-10 border border-[#F9C5D1] shadow-sm space-y-6">
      <div class="border-b border-[#F9C5D1]/60 pb-4">
        <h2 class="font-serif-brand text-2xl sm:text-3xl font-bold text-[#52301C]">2. Return &amp; Refund Policy</h2>
        <p class="text-xs text-[#8D5B4C] mt-1">Policy for freshly baked, perishable food items.</p>
      </div>

      <div class="space-y-5 text-sm sm:text-base text-[#8D5B4C] leading-relaxed text-justify">
        <div>
          <h3 class="font-bold text-[#52301C] mb-1">Perishable Goods Policy</h3>
          <p>Because our cookies are freshly baked daily in small batches without artificial preservatives, we generally <strong>do not accept returns or exchanges</strong> once an order has been delivered, for food safety and hygiene reasons.</p>
        </div>

        <div>
          <h3 class="font-bold text-[#52301C] mb-1">Damaged, Missing, or Wrong Orders</h3>
          <p>If your order arrives damaged, incomplete, or with the wrong flavor, please contact us within <strong>24 hours of delivery</strong> with your order number and clear photos of the items. Depending on the issue, we will gladly offer:</p>
          <ul class="list-disc pl-5 space-y-1.5 mt-2">
            <li>A complimentary replacement batch on the next available delivery slot, <strong>or</strong></li>
            <li>A partial or full refund/store credit for the affected items.</li>
          </ul>
        </div>

        <div>
          <h3 class="font-bold text-[#52301C] mb-1">Order Cancellations</h3>
          <p>Orders may be modified or cancelled at least <strong>24 hours before</strong> your scheduled baking or delivery date. Cancellations requested after baking has started are not eligible for a refund.</p>
        </div>

        <div>
          <h3 class="font-bold text-[#52301C] mb-1">Allergen Disclaimer</h3>
          <p>Every cookie in our catalogue lists its known allergens. While we take care to prevent cross-contamination, all cookies are baked in a kitchen that handles wheat, dairy, eggs, soy, and tree nuts.</p>
        </div>
      </div>
    </section>

    <!-- Contact Box -->
    <div class="bg-[#FDEFD9] rounded-3xl p-6 border border-[#F9C5D1] text-center space-y-2">
      <h3 class="font-serif-brand text-xl font-bold text-[#52301C]">Questions about our policies?</h3>
      <p class="text-sm text-[#8D5B4C]">
        Reach out via our <a href="contact.php" class="text-[#F47A8A] font-semibold hover:underline">Contact Us</a> page or email us at
        <a href="mailto:cookiescrumbs.hq@gmail.com" class="text-[#F47A8A] font-semibold hover:underline">cookiescrumbs.hq@gmail.com</a>.
      </p>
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
