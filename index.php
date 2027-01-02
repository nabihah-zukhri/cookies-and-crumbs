<?php
session_start();
require_once 'db_connect.php';

// Fetch all cookies from phpMyAdmin database
$cookies = [];
$result = $conn->query("SELECT * FROM cookies ORDER BY cookie_id ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $cookies[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cookies & Crumbs - Fresh Homemade Cookies</title>
  <meta name="description" content="Order freshly baked homemade cookies from Cookies & Crumbs.">
  <meta name="google-site-verification" content="kmlYH8AYfKtJ-ioj0dWDIQHPlokKoN_E8WGPsbTWLZU" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="antialiased">

  <!-- Top Announcement Bar -->
  <div class="bg-[#52301C] text-[#FDEFD9] text-xs py-2 px-4">
    <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
      <span>🍪 Freshly baked daily in small batches! Free Klang Valley delivery on orders above <strong>RM 60.00</strong>.</span>
      <a href="mailto:cookiescrumbs.hq@gmail.com" class="underline hover:text-[#F9C5D1]">cookiescrumbs.hq@gmail.com</a>
    </div>
  </div>

  <!-- Navigation Bar -->
  <header class="sticky top-0 z-40 bg-[#FDEFD9]/95 backdrop-blur-md border-b border-[#F9C5D1]">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 min-h-[5rem] flex flex-wrap items-center justify-between gap-3">
    
    <!-- 1. Left: Brand Logo & Name (Closes </a> right after tagline!) -->
    <a href="index.php" class="flex items-center gap-3 shrink-0">
      <img src="logo.jpg" alt="Cookies & Crumbs Logo" class="w-14 h-14 rounded-full object-cover border-2 border-[#F47A8A] shadow-sm">
      <div>
        <span class="font-serif-brand text-xl sm:text-2xl font-bold text-[#52301C] block leading-none">
          Cookies <span class="text-[#F47A8A]">&amp;</span> Crumbs
        </span>
        <span class="text-xs italic text-[#8D5B4C]">your dessert partner</span>
      </div>
    </a>

    <!-- 2. Center: Navigation Links -->
    <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-[#52301C] whitespace-nowrap">
      <a href="#menu" class="hover:text-[#F47A8A] transition">Cookie Menu</a>
      <a href="#story" class="hover:text-[#F47A8A] transition">Our Story</a>
      <a href="about.php">About Us</a>
    </nav>

    <!-- 3. Right: User Auth, Cart & Admin Buttons (Outside <a>!) -->
    <div class="flex items-center gap-2.5 shrink-0">
      <?php if (isset($_SESSION['user_name'])): ?>
        <span class="hidden sm:inline-block px-3.5 py-2 rounded-full bg-white border border-[#F9C5D1] text-[#52301C] text-xs sm:text-sm font-semibold">
          Hi, <?= htmlspecialchars($_SESSION['user_name']) ?>
        </span>
        <button type="button" onclick="openMyOrders()" class="px-4 py-2 rounded-full bg-[#FDEFD9] border border-[#F47A8A]/40 text-[#52301C] hover:bg-[#F9C5D1] text-xs sm:text-sm font-bold transition whitespace-nowrap">
          📦 My Orders
        </button>
        <a href="logout.php" class="px-4 py-2 rounded-full border border-[#F47A8A] bg-white text-[#F47A8A] hover:bg-[#F47A8A] hover:text-white text-xs sm:text-sm font-bold transition whitespace-nowrap">
          Log Out
        </a>
      <?php else: ?>
        <button onclick="openModal('authModal')" class="px-4 py-2 rounded-full border border-[#52301C]/20 bg-white text-[#52301C] hover:bg-[#F9C5D1]/40 text-xs sm:text-sm font-semibold transition whitespace-nowrap">
          Sign In / Join
        </button>
      <?php endif; ?>

      <button onclick="toggleCart()" class="flex items-center gap-2 px-4 py-2 rounded-full bg-[#F9C5D1]/60 border border-[#F47A8A]/40 text-[#52301C] hover:bg-[#F9C5D1] text-xs sm:text-sm font-bold transition whitespace-nowrap">
        <span>🛍️ Cart</span>
        <span id="cartCount" class="px-2 py-0.5 text-xs bg-[#52301C] text-[#FDEFD9] rounded-full">0</span>
      </button>

      <a href="admin.php" class="px-4 py-2 rounded-full bg-[#52301C] text-[#FDEFD9] hover:bg-[#F47A8A] text-xs sm:text-sm font-semibold transition whitespace-nowrap">
        Admin Panel
      </a>
    </div>

  </div>

  <style>
  @media print {
    @page {
      size: A4 portrait;
      margin: 0;
    }

    body > *:not(#receiptModal) {
      display: none !important;
    }

    html, body {
      width: 100% !important;
      height: 100% !important;
      margin: 0 !important;
      padding: 0 !important;
      background: #ffffff !important;
    }

    #receiptModal {
      position: fixed !important;
      inset: 0 !important;
      width: 100vw !important;
      height: 100vh !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      background: #ffffff !important;
      padding: 0 !important;
    }

    #receiptModal > div {
      box-shadow: none !important;
      border: 2px solid #52301C !important;
      max-width: 460px !important;
      width: 90% !important;
      margin: auto !important;
    }

    #receiptModal button {
      display: none !important;
    }
  }
</style>
</header>

  <!-- Hero Section -->
  <section class="bg-gradient-to-b from-[#FDEFD9] to-[#FFF9F5] py-12 sm:py-16 border-b border-[#F9C5D1]/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-6 space-y-5">
        <span class="inline-block px-3.5 py-1 rounded-full bg-[#F9C5D1]/60 text-[#52301C] text-xs font-bold tracking-wide uppercase">
          Handcrafted Small-Batch Bakery
        </span>
        <h1 class="font-serif-brand text-4xl sm:text-5xl font-extrabold text-[#52301C] leading-tight">
          Freshly Baked Cookies <span class="text-[#F47A8A]">&amp;</span> Crumbs.
        </h1>
        <p class="text-base text-[#8D5B4C] leading-relaxed max-w-xl">
          Welcome to <strong>Cookies &amp; Crumbs</strong>—where French cultured butter, Belgian couverture chocolate, and playful pink-frosted creations come together as your favorite dessert partner.
        </p>
        <div class="flex flex-wrap gap-3 pt-2">
          <a href="#menu" class="px-6 py-3 rounded-full bg-[#F47A8A] text-white font-bold text-sm shadow-md hover:bg-[#e06374] transition">
            Explore Cookie Menu ↓
          </a>
          <button type="button" onclick="handleVipClub()" class="px-6 py-3 rounded-full bg-white border border-[#52301C]/20 text-[#52301C] font-bold text-sm hover:bg-[#FDEFD9] transition">
            Join VIP Club (Get 15% Off)
          </button>
        </div>
      </div>

      <!-- Horizontal Featured Cookie Card (Exact Image & Container Fit) -->
      <?php if (!empty($cookies)): $feat = $cookies[0]; ?>
      <div class="lg:col-span-6">
        <div class="w-full bg-white rounded-3xl p-4 sm:p-5 shadow-xl border-2 border-[#F9C5D1] flex flex-col sm:flex-row items-center gap-5">
          <div class="relative w-full sm:w-52 h-48 shrink-0 rounded-2xl overflow-hidden bg-[#FDEFD9]">
            <img src="<?= htmlspecialchars($feat['image_url']) ?>" alt="<?= htmlspecialchars($feat['name']) ?>" class="w-full h-full object-cover">
            <span class="absolute top-2.5 left-2.5 px-3 py-1 rounded-full bg-[#52301C]/90 text-[#FDEFD9] text-[11px] font-semibold">
              Your Dessert Partner
            </span>
          </div>
          <div class="flex-1 w-full flex flex-col justify-between gap-3">
            <div>
              <span class="text-xs font-bold uppercase tracking-wider text-[#F47A8A]"><?= htmlspecialchars($feat['badge']) ?></span>
              <h3 class="font-serif-brand text-xl sm:text-2xl font-bold text-[#52301C] mt-0.5"><?= htmlspecialchars($feat['name']) ?></h3>
              <p class="text-sm text-[#8D5B4C] mt-1.5 leading-relaxed"><?= htmlspecialchars($feat['description']) ?></p>
            </div>
            <div class="flex items-center justify-between pt-3 border-t border-[#F9C5D1]/50">
              <span class="text-xs text-[#8D5B4C]">Freshly baked daily</span>
              <button onclick='addToCart(<?= json_encode($feat) ?>)' class="px-5 py-2.5 rounded-full bg-[#52301C] text-[#FDEFD9] hover:bg-[#F47A8A] text-sm font-bold whitespace-nowrap transition">
                + RM <?= number_format($feat['price'], 2) ?>
              </button>
            </div>
          </div>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- Cookie Catalogue Section -->
  <main id="menu" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
      <div>
        <h2 class="font-serif-brand text-3xl font-bold text-[#52301C]">Our Cookie Catalogue</h2>
        <p class="text-sm text-[#8D5B4C] mt-1">Every cookie includes full allergen transparency. Select your favorites below.</p>
      </div>
      <div class="flex flex-wrap gap-2.5">
        <input type="text" id="searchInput" oninput="filterCookies()" placeholder="Search flavors..." class="px-4 py-2 rounded-full border border-[#F9C5D1] bg-white text-sm focus:outline-none focus:border-[#F47A8A]">
        <select id="allergenFilter" onchange="filterCookies()" class="px-4 py-2 rounded-full border border-[#F9C5D1] bg-white text-sm text-[#52301C] focus:outline-none">
          <option value="all">All Allergens Shown</option>
          <option value="nut-free">Nut-Free Only</option>
          <option value="soy-free">Soy-Free Only</option>
        </select>
      </div>
    </div>

    <!-- Cookie Grid -->
    <div id="cookieGrid" class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <?php foreach ($cookies as $c): ?>
      <div class="cookie-card bg-white rounded-3xl border border-[#F9C5D1] shadow-sm overflow-hidden flex flex-col"
           data-name="<?= strtolower(htmlspecialchars($c['name'])) ?>"
           data-allergens="<?= strtolower(htmlspecialchars($c['allergens'])) ?>">
        <div class="relative h-52 bg-[#FDEFD9] overflow-hidden">
          <img src="<?= htmlspecialchars($c['image_url']) ?>" alt="<?= htmlspecialchars($c['name']) ?>" class="w-full h-full object-cover">
          <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-[#F47A8A] text-white text-xs font-bold shadow-xs">
            <?= htmlspecialchars($c['badge']) ?>
          </span>
        </div>
        <div class="p-5 flex-1 flex flex-col justify-between gap-4">
          <div>
            <div class="flex items-start justify-between gap-2">
              <h3 class="font-serif-brand text-lg font-bold text-[#52301C]"><?= htmlspecialchars($c['name']) ?></h3>
              <span class="font-bold text-[#F47A8A] whitespace-nowrap">RM <?= number_format($c['price'], 2) ?></span>
            </div>
            <p class="text-xs text-[#8D5B4C] mt-2 leading-relaxed"><?= htmlspecialchars($c['description']) ?></p>
            <div class="mt-3 p-2.5 rounded-xl bg-[#FDEFD9]/70 border border-[#F9C5D1]/60">
              <span class="block text-[10px] font-bold uppercase tracking-wider text-[#52301C]">⚠️ Allergens:</span>
              <span class="text-xs text-[#8D5B4C]"><?= htmlspecialchars($c['allergens']) ?></span>
            </div>
          </div>
          <button onclick='addToCart(<?= json_encode($c) ?>)' class="w-full py-2.5 rounded-full bg-[#52301C] text-[#FDEFD9] hover:bg-[#F47A8A] text-sm font-bold transition">
            + Add to Cookie Box
          </button>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </main>

  <!-- About Us & VIP Newsletter -->
  <section id="story" class="bg-[#FDEFD9]/60 border-y border-[#F9C5D1] py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-2 gap-10 items-center">
      <div class="bg-white p-7 rounded-3xl border border-[#F9C5D1] shadow-sm space-y-4">
        <div class="flex items-center gap-4">
          <img src="logo.jpg" alt="Logo" class="w-16 h-16 rounded-full border-2 border-[#F47A8A] object-cover">
          <div>
            <h3 class="font-serif-brand text-2xl font-bold text-[#52301C]">About Cookies &amp; Crumbs</h3>
            <p class="text-xs italic text-[#8D5B4C]">Your dessert partner since day one</p>
          </div>
        </div>
        <p class="text-sm text-[#8D5B4C] leading-relaxed">
          Born from a love for thick, chewy New York-style cookies and playful pink aesthetic packaging, <strong>Cookies &amp; Crumbs</strong> bakes every batch fresh to order using premium halal-certified ingredients.
        </p>
        <div class="flex flex-wrap gap-3 pt-2 text-xs font-bold">
          <a href="https://www.instagram.com/c00kiescrumbswithl0ve?fqnt=MTRnYjByM2Y4dHAwMA==" class="px-4 py-2 rounded-full bg-[#F9C5D1]/50 text-[#52301C] hover:bg-[#F47A8A] hover:text-white transition">📸 Instagram</a>
          <a href="https://www.tiktok.com/@cookiescrumbs01?_r=1&_t=ZS-9CYRBTkE6OF" class="px-4 py-2 rounded-full bg-[#F9C5D1]/50 text-[#52301C] hover:bg-[#F47A8A] hover:text-white transition">🎵 TikTok</a>
          <a href="mailto:cookiescrumbs.hq@gmail.com" class="px-4 py-2 rounded-full bg-[#52301C] text-[#FDEFD9] hover:bg-[#F47A8A] transition">✉️ Email Us</a>
        </div>
      </div>

      <div id="vip" class="bg-[#52301C] text-[#FDEFD9] p-7 rounded-3xl shadow-lg space-y-4">
        <span class="px-3 py-1 rounded-full bg-[#F47A8A] text-white text-xs font-bold">VIP Crumbs Club</span>
        <h3 class="font-serif-brand text-2xl font-bold">Get Secret Menu Drops &amp; Promo Codes</h3>
        <p class="text-sm text-[#FDEFD9]/85">
          Register as a member to receive exclusive seasonal cookie promos directly from <strong>cookiescrumbs.hq@gmail.com</strong>.
        </p>
        <button type="button" onclick="handleVipClub()" class="px-6 py-3 rounded-full bg-[#F47A8A] text-white font-bold text-sm hover:bg-[#e06374] transition">
          <?= isset($_SESSION['user_name']) ? 'Claim Your 15% VIP Code →' : 'Register & Subscribe Now →' ?>
        </button>
      </div>
    </div>
  </section>

  <!-- Slide-Over Cart Drawer (With Quantity Controls, Select All & Promo Code) -->
<div id="cartDrawer" class="fixed inset-0 z-50 hidden">
  <div onclick="toggleCart()" class="absolute inset-0 bg-black/40 backdrop-blur-xs"></div>
  <div class="absolute right-0 top-0 h-full w-full max-w-md bg-white shadow-2xl flex flex-col">
    
    <!-- Drawer Header -->
    <div class="p-5 bg-[#FDEFD9] border-b border-[#F9C5D1] flex items-center justify-between">
      <div>
        <h3 class="font-serif-brand text-xl font-bold text-[#52301C]">Your Cookie Box</h3>
        <p class="text-xs text-[#8D5B4C]">Adjust quantities &amp; tick items to pay for</p>
      </div>
      <button type="button" onclick="toggleCart()" class="w-8 h-8 rounded-full bg-white text-[#52301C] font-bold hover:bg-[#F47A8A] hover:text-white transition">✕</button>
    </div>

    <!-- Select All Bar -->
    <div class="px-5 py-2.5 bg-[#FFF9F5] border-b border-[#F9C5D1]/60 flex items-center justify-between text-xs">
      <label class="flex items-center gap-2 font-semibold text-[#52301C] cursor-pointer">
        <input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll(this.checked)" class="w-4 h-4 accent-[#F47A8A]">
        Select All Items
      </label>
      <button type="button" onclick="clearCart()" class="text-[#8D5B4C] hover:text-red-600 font-semibold">
        Clear All
      </button>
    </div>

    <!-- Cart Items List -->
    <div id="cartItemsContainer" class="flex-1 overflow-y-auto p-5 space-y-3"></div>

    <!-- Cart Footer: Promo Code + Totals + Checkout -->
    <div class="p-5 bg-[#FFF9F5] border-t border-[#F9C5D1] space-y-3">
      <!-- VIP Promo Code Input -->
      <div class="flex gap-2">
        <input type="text" id="promoCodeInput" placeholder="Promo code (e.g. CRUMBS15)" class="flex-1 px-3.5 py-2 rounded-xl border border-[#F9C5D1] bg-white text-xs uppercase focus:outline-none focus:border-[#F47A8A]">
        <button type="button" onclick="applyPromoCode()" class="px-4 py-2 rounded-xl bg-[#52301C] text-[#FDEFD9] hover:bg-[#F47A8A] text-xs font-bold transition">
          Apply
        </button>
      </div>
      <p id="promoStatusMsg" class="text-[11px] font-semibold text-emerald-700 hidden"></p>

      <div class="space-y-1 text-xs text-[#8D5B4C]">
        <div class="flex justify-between">
          <span>Selected Items (<span id="selectedCount">0</span>):</span>
          <span id="cartSubtotal">RM 0.00</span>
        </div>
        <div id="discountRow" class="flex justify-between text-emerald-700 font-semibold hidden">
          <span>VIP Discount (15% OFF):</span>
          <span id="cartDiscount">- RM 0.00</span>
        </div>
      </div>

      <div class="flex justify-between items-center pt-2 border-t border-[#F9C5D1]/60 text-sm font-bold text-[#52301C]">
        <span>Total Payable:</span>
        <span id="cartTotal" class="text-lg text-[#F47A8A]">RM 0.00</span>
      </div>

        <?php if (!isset($_SESSION['user_name'])): ?>
          <p class="text-[11px] text-center text-[#8D5B4C] bg-[#FDEFD9]/60 rounded-xl py-1.5 px-3 border border-[#F9C5D1]/70">
            🔒 Sign in or create an account required to check out.
          </p>
        <?php endif; ?>
        
      <button type="button" onclick="openCheckout()" class="w-full py-3 rounded-full bg-[#F47A8A] text-white font-bold text-sm hover:bg-[#e06374] shadow-md transition">
        Proceed to Checkout →
      </button>
    </div>

  </div>
</div>

 <!-- Interactive Multi-Method Payment Modal -->
<div id="checkoutModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
  <div class="bg-white rounded-3xl max-w-lg w-full p-6 border-2 border-[#F9C5D1] shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto">
    <div class="flex justify-between items-center border-b border-[#F9C5D1]/60 pb-3">
      <div>
        <h3 class="font-serif-brand text-xl font-bold text-[#52301C]">Secure Checkout &amp; Payment</h3>
        <p class="text-xs text-[#8D5B4C]">Review your selected cookies &amp; complete payment</p>
      </div>
      <button type="button" onclick="closeModal('checkoutModal')" class="w-8 h-8 rounded-full bg-[#FDEFD9] text-[#52301C] font-bold hover:bg-[#F47A8A] hover:text-white transition">✕</button>
    </div>

      <form id="toyyibPayForm" method="POST" action="create_bill.php" class="hidden">
          <input type="hidden" name="order_id" id="tp_order_id">
          <input type="hidden" name="name" id="tp_name">
          <input type="hidden" name="email" id="tp_email">
          <input type="hidden" name="phone" id="tp_phone" value="0123456789">
          <input type="hidden" name="amount" id="tp_amount">
        </form>

    <!-- Order Item Summary Preview -->
    <div id="checkoutSummaryList" class="p-3 rounded-2xl bg-[#FFF9F5] border border-[#F9C5D1]/70 space-y-1.5 text-xs text-[#52301C] max-h-28 overflow-y-auto"></div>

    <form id="checkoutForm" onsubmit="submitOrder(event)" class="space-y-3">
      <div class="grid sm:grid-cols-2 gap-3">
        <input type="text" id="custName" required placeholder="Recipient Full Name" value="<?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>" class="w-full px-4 py-2.5 rounded-xl border border-[#F9C5D1] text-sm focus:outline-none focus:border-[#F47A8A]">
        <input type="email" id="custEmail" required placeholder="Email for Receipt" value="<?= htmlspecialchars($_SESSION['user_email'] ?? '') ?>" class="w-full px-4 py-2.5 rounded-xl border border-[#F9C5D1] text-sm focus:outline-none focus:border-[#F47A8A]">
      </div>
      <textarea id="custAddress" required rows="2" placeholder="Full Delivery Address (House/Unit No, Street, Postcode, City)" class="w-full px-4 py-2.5 rounded-xl border border-[#F9C5D1] text-sm focus:outline-none focus:border-[#F47A8A]"></textarea>

      <!-- Payment Method Selector -->
      <div>
        <label class="block text-xs font-bold text-[#52301C] mb-1.5">Select Payment Method:</label>
        <select id="paymentMethod" onchange="togglePaymentDetails()" class="w-full px-4 py-2.5 rounded-xl border border-[#F9C5D1] text-sm bg-[#FDEFD9]/40 font-semibold text-[#52301C] focus:outline-none">
          <option value="FPX Online Banking">🏦 FPX Online Banking (Maybank2u, CIMB, Public Bank)</option>
          <option value="Credit / Debit Card">💳 Credit / Debit Card (Visa / Mastercard)</option>
          <option value="Touch 'n Go eWallet">📱 Touch 'n Go eWallet / DuitNow QR</option>
          <option value="Cash on Delivery (COD)">💵 Cash on Delivery (COD)</option>
        </select>
      </div>

      <!-- Dynamic Payment Sub-Panels -->
      <div id="payPanelFPX" class="p-3.5 rounded-2xl bg-[#FDEFD9]/50 border border-[#F9C5D1] space-y-2">
        <label class="block text-xs font-bold text-[#52301C]">Choose Your Bank:</label>
        <select id="fpxBank" class="w-full px-3.5 py-2 rounded-xl border border-[#F9C5D1] bg-white text-xs text-[#52301C]">
          <option value="Maybank2u">Maybank2u</option>
          <option value="CIMB Clicks">CIMB Clicks</option>
          <option value="Public Bank">Public Bank (PBe)</option>
          <option value="RHB Now">RHB Now</option>
          <option value="Hong Leong Connect">Hong Leong Connect</option>
          <option value="Bank Islam">Bank Islam</option>
        </select>
      </div>

      <div id="payPanelCard" class="hidden p-3.5 rounded-2xl bg-[#FDEFD9]/50 border border-[#F9C5D1] space-y-2.5">
        <input type="text" id="cardNumber" maxlength="19" placeholder="Card Number (e.g. 4532 •••• •••• 8890)" class="w-full px-3.5 py-2 rounded-xl border border-[#F9C5D1] bg-white text-xs">
        <div class="grid grid-cols-2 gap-2.5">
          <input type="text" id="cardExpiry" maxlength="5" placeholder="MM/YY" class="w-full px-3.5 py-2 rounded-xl border border-[#F9C5D1] bg-white text-xs">
          <input type="password" id="cardCvv" maxlength="3" placeholder="CVV" class="w-full px-3.5 py-2 rounded-xl border border-[#F9C5D1] bg-white text-xs">
        </div>
      </div>

      <div id="payPanelEwallet" class="hidden p-4 rounded-2xl bg-[#FDEFD9]/50 border border-[#F9C5D1] flex flex-col sm:flex-row items-center gap-4">
        <div class="w-32 h-32 p-1.5 rounded-xl bg-white border-2 border-[#F47A8A] flex items-center justify-center shrink-0 shadow-xs">
          <!-- Replace src with your real DuitNow QR image (e.g. duitnow-qr.png) -->
          <img src="duitnow-qr.jpg" alt="DuitNow QR Code" class="w-full h-full object-contain">
        </div>
        <div class="text-xs text-[#8D5B4C] text-center sm:text-left space-y-1">
          <span class="inline-block px-2 py-0.5 rounded-full bg-[#F47A8A] text-white text-[10px] font-bold uppercase">DuitNow QR Pay</span>
          <p class="font-bold text-sm text-[#52301C]">Cookies &amp; Crumbs Bakery HQ</p>
          <p>Scan via TNG eWallet, MAE, or any banking app, then click <strong>Confirm &amp; Pay Now</strong> below.</p>
        </div>
      </div>

      <div id="payPanelCOD" class="hidden p-3.5 rounded-2xl bg-[#FDEFD9]/50 border border-[#F9C5D1] text-xs text-[#8D5B4C]">
        💵 Please prepare exact cash upon rider arrival. Available within Klang Valley.
      </div>

      <!-- Total Breakdown -->
      <div class="p-3.5 rounded-2xl bg-[#52301C] text-[#FDEFD9] space-y-1 text-xs">
        <div class="flex justify-between opacity-85">
          <span>Delivery Fee:</span>
          <span id="modalDeliveryFee">FREE</span>
        </div>
        <div class="flex justify-between items-center text-sm font-bold pt-1 border-t border-[#FDEFD9]/20">
          <span>Total Payable:</span>
          <span id="modalPayTotal" class="text-lg text-[#F9C5D1]">RM 0.00</span>
        </div>
      </div>

      <button type="submit" id="paySubmitBtn" class="w-full py-3 rounded-full bg-[#F47A8A] text-white hover:bg-[#e06374] font-bold text-sm shadow-md transition">
        Confirm &amp; Pay Now →
      </button>
    </form>
  </div>
</div>

<!-- Official Order Receipt Modal -->
<div id="receiptModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
  <div class="bg-white rounded-3xl max-w-md w-full p-6 border-2 border-[#F9C5D1] shadow-2xl space-y-4 text-center">
    <div class="w-14 h-14 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-2xl mx-auto font-bold">
      ✓
    </div>
    <div>
      <span class="px-3 py-1 rounded-full bg-[#FDEFD9] text-[#52301C] text-xs font-bold">Payment Successful</span>
      <h3 class="font-serif-brand text-2xl font-bold text-[#52301C] mt-2">Thank You for Your Order!</h3>
      <p class="text-xs text-[#8D5B4C] mt-1">Our bakers are preheating the ovens for your fresh batch.</p>
    </div>

    <div id="receiptDetailsBox" class="p-4 rounded-2xl bg-[#FFF9F5] border border-[#F9C5D1] text-left text-xs space-y-2 text-[#52301C]"></div>

    <div class="flex gap-2.5 pt-2">
      <button type="button" onclick="window.print()" class="flex-1 py-2.5 rounded-full border border-[#52301C]/20 text-[#52301C] hover:bg-[#FDEFD9] text-xs font-bold transition">
        🖨️ Print Receipt
      </button>
      <button type="button" onclick="closeModal('receiptModal')" class="flex-1 py-2.5 rounded-full bg-[#52301C] text-[#FDEFD9] hover:bg-[#F47A8A] text-xs font-bold transition">
        Done
      </button>
    </div>
  </div>
</div>

<!-- Customer My Orders History Modal -->
<div id="myOrdersModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
  <div class="bg-white rounded-3xl max-w-2xl w-full p-6 border-2 border-[#F9C5D1] shadow-2xl space-y-4 max-h-[85vh] flex flex-col">
    <div class="flex justify-between items-center border-b border-[#F9C5D1]/60 pb-3">
      <div>
        <h3 class="font-serif-brand text-xl font-bold text-[#52301C]">My Cookie Orders</h3>
        <p class="text-xs text-[#8D5B4C]">Your past orders, itemized boxes, and live baking status</p>
      </div>
      <button type="button" onclick="closeModal('myOrdersModal')" class="w-8 h-8 rounded-full bg-[#FDEFD9] text-[#52301C] font-bold hover:bg-[#F47A8A] hover:text-white transition">✕</button>
    </div>

    <div id="myOrdersContainer" class="flex-1 overflow-y-auto space-y-3 pr-1">
      <p class="text-center text-sm text-[#8D5B4C] py-8">Loading your orders...</p>
    </div>
  </div>
</div>

<!-- VIP Promo Code Reveal Modal (For Logged-In Members) -->
<div id="vipModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
  <div class="bg-white rounded-3xl max-w-md w-full p-6 border-2 border-[#F9C5D1] shadow-2xl space-y-4 text-center relative">
    <button type="button" onclick="closeModal('vipModal')" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-[#FDEFD9] text-[#52301C] font-bold hover:bg-[#F47A8A] hover:text-white transition">✕</button>

    <div class="w-14 h-14 rounded-full bg-[#F9C5D1]/50 text-[#F47A8A] flex items-center justify-center text-2xl mx-auto">
      🎟️
    </div>
    <div>
      <span class="px-3 py-1 rounded-full bg-[#FDEFD9] text-[#52301C] text-xs font-bold">VIP Crumbs Member Perk</span>
      <h3 class="font-serif-brand text-2xl font-bold text-[#52301C] mt-2">Here is Your 15% Off Code!</h3>
      <p class="text-xs text-[#8D5B4C] mt-1">
        Thank you for being part of the Cookies &amp; Crumbs family, <strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'Cookie Lover') ?></strong>!
      </p>
    </div>

    <!-- Promo Code Box -->
    <div class="p-4 rounded-2xl bg-[#FFF9F5] border-2 border-dashed border-[#F47A8A] space-y-1">
      <span class="text-[11px] uppercase tracking-wider font-bold text-[#8D5B4C]">Your Exclusive Promo Code</span>
      <div id="vipCodeText" class="font-serif-brand text-3xl font-extrabold tracking-widest text-[#52301C]">
        CRUMBS15
      </div>
    </div>

    <button type="button" onclick="claimAndApplyVipCode()" class="w-full py-3 rounded-full bg-[#F47A8A] text-white hover:bg-[#e06374] font-bold text-sm shadow-md transition">
      Copy &amp; Apply 15% Off to My Cart →
    </button>
  </div>
</div>

  <!-- Sign In / Register Modal -->
<div id="authModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
  <div class="bg-white rounded-3xl max-w-md w-full p-6 border-2 border-[#F9C5D1] shadow-2xl space-y-4">
    <div class="flex justify-between items-center border-b border-[#F9C5D1]/60 pb-3">
      <div class="flex gap-2">
        <button type="button" id="tabLoginBtn" onclick="switchAuthTab('login')" class="px-4 py-1.5 rounded-full bg-[#52301C] text-[#FDEFD9] text-xs font-bold transition">
          Sign In
        </button>
        <button type="button" id="tabRegBtn" onclick="switchAuthTab('register')" class="px-4 py-1.5 rounded-full bg-[#FDEFD9] text-[#52301C] text-xs font-bold transition">
          Create Account
        </button>
      </div>
      <button type="button" onclick="closeModal('authModal')" class="w-8 h-8 rounded-full bg-[#FDEFD9] text-[#52301C] font-bold hover:bg-[#F47A8A] hover:text-white transition">✕</button>
    </div>

      <div id="authCheckoutBanner" class="hidden p-3 rounded-2xl bg-amber-50 border border-amber-300 text-amber-900 text-xs font-semibold flex items-center gap-2">
          <span class="text-base">🔒</span>
          <span>Please sign in or create an account to complete your cookie order and proceed to payment.</span>
        </div>
      
    <!-- Login Form -->
    <form id="loginForm" onsubmit="handleLogin(event)" class="space-y-3">
      <h3 class="font-serif-brand text-xl font-bold text-[#52301C]">Welcome Back!</h3>
      <p class="text-xs text-[#8D5B4C]">Sign in to access your cookie orders and VIP perks.</p>
      <input type="email" name="email" required placeholder="Email Address" class="w-full px-4 py-2.5 rounded-xl border border-[#F9C5D1] text-sm focus:outline-none focus:border-[#F47A8A]">
      <input type="password" name="password" required placeholder="Password" class="w-full px-4 py-2.5 rounded-xl border border-[#F9C5D1] text-sm focus:outline-none focus:border-[#F47A8A]">
      <button type="submit" class="w-full py-3 rounded-full bg-[#52301C] text-[#FDEFD9] hover:bg-[#F47A8A] font-bold text-sm transition">
        Log In →
      </button>
    </form>

    <!-- Register Form -->
    <form id="registerForm" onsubmit="handleRegister(event)" class="space-y-3 hidden">
      <h3 class="font-serif-brand text-xl font-bold text-[#52301C]">Join Cookies &amp; Crumbs</h3>
      <p class="text-xs text-[#8D5B4C]">Create an account and get 15% off VIP promo drops.</p>
      <input type="text" name="full_name" required placeholder="Your Full Name" class="w-full px-4 py-2.5 rounded-xl border border-[#F9C5D1] text-sm focus:outline-none focus:border-[#F47A8A]">
      <input type="email" name="email" required placeholder="Your Email Address" class="w-full px-4 py-2.5 rounded-xl border border-[#F9C5D1] text-sm focus:outline-none focus:border-[#F47A8A]">
      <input type="password" name="password" required placeholder="Create Password" class="w-full px-4 py-2.5 rounded-xl border border-[#F9C5D1] text-sm focus:outline-none focus:border-[#F47A8A]">
      <label class="flex items-center gap-2 text-xs text-[#8D5B4C]">
        <input type="checkbox" name="subscribe_ads" checked class="accent-[#F47A8A]">
        Send me exclusive cookie promos from <strong>cookiescrumbs.hq@gmail.com</strong>
      </label>
      <button type="submit" class="w-full py-3 rounded-full bg-[#F47A8A] text-white font-bold text-sm hover:bg-[#e06374] transition">
        Create Account &amp; Subscribe
      </button>
    </form>
  </div>
</div>

<!-- Subtle Toast Notification -->
<div id="cartToast" class="fixed bottom-6 right-6 z-50 hidden items-center gap-3 px-5 py-3.5 rounded-2xl bg-[#52301C] text-[#FDEFD9] shadow-xl border border-[#F47A8A] text-sm font-semibold transition">
  <span>🍪</span>
  <span id="cartToastMsg">Added to your Cookie Box!</span>
  <button type="button" onclick="toggleCart(true)" class="ml-2 underline text-[#F9C5D1] hover:text-white text-xs font-bold">
    View Cart
  </button>
</div>

  <script>
  const IS_LOGGED_IN = <?= isset($_SESSION['user_name']) ? 'true' : 'false' ?>;
</script>
<script src="app.js"></script>

    <!-- Floating WhatsApp Live Chat Widget -->
<div id="liveChatWidget" class="fixed bottom-5 right-5 z-50 flex flex-col items-end gap-3 font-sans">
  
  <!-- Chat Popup Box (hidden by default) -->
  <div id="chatBox" class="hidden w-72 sm:w-80 bg-white rounded-3xl border-2 border-[#F9C5D1] shadow-2xl overflow-hidden transition-all">
    <!-- Header -->
    <div class="bg-[#52301C] text-[#FDEFD9] px-4 py-3 flex items-center justify-between">
      <div class="flex items-center gap-2.5">
        <span class="relative flex h-2.5 w-2.5">
          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
          <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
        </span>
        <div>
          <p class="text-sm font-bold leading-tight">Cookies &amp; Crumbs Support</p>
          <p class="text-[10px] text-[#F9C5D1]">Typically replies within minutes</p>
        </div>
      </div>
      <button type="button" onclick="toggleLiveChat()" class="text-[#FDEFD9] hover:text-[#F47A8A] text-lg font-bold leading-none px-1" aria-label="Close chat">
        &times;
      </button>
    </div>

    <!-- Body -->
    <div class="p-4 bg-[#FFF9F5] space-y-3">
      <div class="bg-white border border-[#F9C5D1] rounded-2xl rounded-tl-none p-3 text-xs text-[#52301C] shadow-xs">
        Hi there! Need help with a cookie order, allergens, or custom Sanrio box? Pick a quick topic or type your message below.
      </div>

      <!-- Quick Questions -->
      <div class="flex flex-wrap gap-1.5">
        <button type="button" onclick="sendWhatsApp('Hi Cookies & Crumbs! I want to ask about custom Sanrio/Kunafa cookie orders.')" class="text-[11px] px-2.5 py-1 rounded-full border border-[#F9C5D1] bg-white text-[#52301C] hover:bg-[#F9C5D1]/40 transition">
          Custom Order
        </button>
        <button type="button" onclick="sendWhatsApp('Hi! I would like to check delivery coverage and halal status.')" class="text-[11px] px-2.5 py-1 rounded-full border border-[#F9C5D1] bg-white text-[#52301C] hover:bg-[#F9C5D1]/40 transition">
          Delivery &amp; Halal
        </button>
        <button type="button" onclick="sendWhatsApp('Hi! I would like to check the status of my order.')" class="text-[11px] px-2.5 py-1 rounded-full border border-[#F9C5D1] bg-white text-[#52301C] hover:bg-[#F9C5D1]/40 transition">
          Order Status
        </button>
      </div>

      <!-- Custom Message Input -->
      <form onsubmit="handleChatSubmit(event)" class="flex gap-2 pt-1">
        <input id="chatInput" type="text" placeholder="Type a message..." class="flex-1 px-3 py-2 rounded-full border border-[#F9C5D1] bg-white text-xs text-[#52301C] focus:outline-none focus:border-[#F47A8A]">
        <button type="submit" class="px-3.5 py-2 rounded-full bg-[#F47A8A] text-white hover:bg-[#e06374] text-xs font-bold transition">
          Send
        </button>
      </form>
    </div>
  </div>

  <!-- Floating Toggle Button -->
  <button type="button" onclick="toggleLiveChat()" class="flex items-center gap-2 px-4 py-3 rounded-full bg-[#52301C] text-[#FDEFD9] hover:bg-[#F47A8A] shadow-xl border-2 border-[#F9C5D1] transition transform hover:scale-105">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
      <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
    </svg>
    <span class="text-xs font-bold">Chat with Us</span>
  </button>
</div>

<script>
  const WHATSAPP_NUMBER = '601131439834'; // Replace with your number (no +, spaces, or dashes)

  function toggleLiveChat() {
    const box = document.getElementById('chatBox');
    box.classList.toggle('hidden');
  }

  function sendWhatsApp(message) {
    const url = `https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(message)}`;
    window.open(url, '_blank', 'noopener,noreferrer');
  }

  function handleChatSubmit(event) {
    event.preventDefault();
    const input = document.getElementById('chatInput');
    const msg = input.value.trim();
    if (!msg) return;
    sendWhatsApp(msg);
    input.value = '';
  }
</script>
</body>
</html>
