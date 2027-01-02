
let cart = [];
let discountRate = 0;
let toastTimer = null;

function saveCart() {
  renderCart();
}

function showToast(message) {
  const toast = document.getElementById('cartToast');
  const msgEl = document.getElementById('cartToastMsg');
  if (!toast || !msgEl) return;

  msgEl.textContent = message;
  toast.classList.remove('hidden');
  toast.classList.add('flex');

  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => {
    toast.classList.add('hidden');
    toast.classList.remove('flex');
  }, 3000);
}

// Add item to cart smoothly without blocking the screen
function addToCart(cookie) {
  const id = parseInt(cookie.cookie_id);
  const existing = cart.find(item => item.id === id);
  if (existing) {
    existing.qty += 1;
    existing.selected = true;
  } else {
    cart.push({
      id: id,
      name: cookie.name,
      price: parseFloat(cookie.price),
      image: cookie.image_url,
      qty: 1,
      selected: true
    });
  }
  saveCart();
  showToast(`Added "${cookie.name}" to your Cookie Box!`);
}

// Increase or decrease quantity inside Cart Drawer
function updateQty(id, delta) {
  const item = cart.find(i => i.id === id);
  if (!item) return;

  item.qty += delta;
  if (item.qty <= 0) {
    cart = cart.filter(i => i.id !== id);
  }
  saveCart();
}

function toggleItemSelect(id) {
  const item = cart.find(i => i.id === id);
  if (item) {
    item.selected = !item.selected;
    saveCart();
  }
}

function toggleSelectAll(checked) {
  cart.forEach(item => item.selected = checked);
  saveCart();
}

function removeFromCart(id) {
  cart = cart.filter(i => i.id !== id);
  saveCart();
}

function clearCart() {
  if (cart.length === 0) return;
  if (confirm('Remove all cookies from your box?')) {
    cart = [];
    saveCart();
  }
}

function applyPromoCode() {
  const input = document.getElementById('promoCodeInput').value.trim().toUpperCase();
  const msgEl = document.getElementById('promoStatusMsg');

  if (input === 'CRUMBS15') {
    discountRate = 0.15;
    msgEl.textContent = '✓ VIP Promo CRUMBS15 applied (15% OFF)!';
    msgEl.className = 'text-[11px] font-semibold text-emerald-700';
    msgEl.classList.remove('hidden');
  } else {
    discountRate = 0;
    msgEl.textContent = '✕ Invalid promo code. Try CRUMBS15.';
    msgEl.className = 'text-[11px] font-semibold text-red-600';
    msgEl.classList.remove('hidden');
  }
  renderCart();
}

function calculateSelectedTotals() {
  const selected = cart.filter(i => i.selected);
  const subtotal = selected.reduce((sum, i) => sum + (i.price * i.qty), 0);
  const discount = subtotal * discountRate;
  const finalTotal = subtotal - discount;
  const selectedQty = selected.reduce((sum, i) => sum + i.qty, 0);
  return { selected, subtotal, discount, finalTotal, selectedQty };
}

function renderCart() {
  const container = document.getElementById('cartItemsContainer');
  const countBadge = document.getElementById('cartCount');
  const selectedCountEl = document.getElementById('selectedCount');
  const subtotalEl = document.getElementById('cartSubtotal');
  const discountRow = document.getElementById('discountRow');
  const discountEl = document.getElementById('cartDiscount');
  const totalEl = document.getElementById('cartTotal');
  const selectAllCb = document.getElementById('selectAllCheckbox');

  if (!container) return;

  const totalQty = cart.reduce((sum, i) => sum + i.qty, 0);
  countBadge.textContent = totalQty;

  if (cart.length === 0) {
    container.innerHTML = '<p class="text-center text-sm text-[#8D5B4C] py-10">Your cookie box is empty. Browse the menu and add some freshly baked treats!</p>';
    selectedCountEl.textContent = '0';
    subtotalEl.textContent = 'RM 0.00';
    totalEl.textContent = 'RM 0.00';
    if (discountRow) discountRow.classList.add('hidden');
    if (selectAllCb) selectAllCb.checked = false;
    return;
  }

  if (selectAllCb) {
    selectAllCb.checked = cart.every(i => i.selected);
  }

  container.innerHTML = cart.map(item => `
    <div class="flex items-center gap-3 p-3 rounded-2xl border ${item.selected ? 'border-[#F47A8A] bg-[#FFF9F5]' : 'border-gray-200 opacity-65'}">
      <input type="checkbox" ${item.selected ? 'checked' : ''} onchange="toggleItemSelect(${item.id})" class="w-4 h-4 accent-[#F47A8A] cursor-pointer">
      <img src="${item.image}" class="w-14 h-14 rounded-xl object-cover shrink-0">
      <div class="flex-1 min-w-0">
        <h4 class="text-sm font-bold text-[#52301C] truncate">${item.name}</h4>
        <p class="text-xs text-[#8D5B4C]">RM ${item.price.toFixed(2)} each</p>
        
        <!-- Quantity - / + Controls -->
        <div class="flex items-center gap-2 mt-1.5">
          <button type="button" onclick="updateQty(${item.id}, -1)" class="w-6 h-6 rounded-full bg-[#FDEFD9] text-[#52301C] hover:bg-[#F47A8A] hover:text-white font-bold text-xs flex items-center justify-center">−</button>
          <span class="text-xs font-bold text-[#52301C] w-5 text-center">${item.qty}</span>
          <button type="button" onclick="updateQty(${item.id}, 1)" class="w-6 h-6 rounded-full bg-[#FDEFD9] text-[#52301C] hover:bg-[#F47A8A] hover:text-white font-bold text-xs flex items-center justify-center">+</button>
        </div>
      </div>
      <div class="text-right space-y-1.5">
        <span class="block text-xs font-bold text-[#52301C]">RM ${(item.price * item.qty).toFixed(2)}</span>
        <button type="button" onclick="removeFromCart(${item.id})" class="text-[11px] px-2 py-0.5 rounded-full bg-red-50 text-red-600 hover:bg-red-100 font-bold">
          Remove
        </button>
      </div>
    </div>
  `).join('');

  const { subtotal, discount, finalTotal, selectedQty } = calculateSelectedTotals();
  selectedCountEl.textContent = selectedQty;
  subtotalEl.textContent = `RM ${subtotal.toFixed(2)}`;
  totalEl.textContent = `RM ${finalTotal.toFixed(2)}`;

  if (discount > 0 && discountRow) {
    discountRow.classList.remove('hidden');
    discountEl.textContent = `- RM ${discount.toFixed(2)}`;
  } else if (discountRow) {
    discountRow.classList.add('hidden');
  }
}

function toggleCart(forceOpen = false) {
  const drawer = document.getElementById('cartDrawer');
  if (!drawer) return;
  if (forceOpen) {
    drawer.classList.remove('hidden');
  } else {
    drawer.classList.toggle('hidden');
  }
}

function togglePaymentDetails() {
  const method = document.getElementById('paymentMethod').value;
  document.getElementById('payPanelFPX').classList.toggle('hidden', method !== 'FPX Online Banking');
  document.getElementById('payPanelCard').classList.toggle('hidden', method !== 'Credit / Debit Card');
  document.getElementById('payPanelEwallet').classList.toggle('hidden', method !== "Touch 'n Go eWallet");
  document.getElementById('payPanelCOD').classList.toggle('hidden', method !== 'Cash on Delivery (COD)');
}

function openCheckout() {
  if (typeof IS_LOGGED_IN === 'undefined' || !IS_LOGGED_IN) {
    toggleCart();
    openModal('authModal');
    switchAuthTab('login');

    const banner = document.getElementById('authCheckoutBanner');
    if (banner) banner.classList.remove('hidden');
    return;
  }

  const { selected, finalTotal } = calculateSelectedTotals();
  if (selected.length === 0) {
    alert('Please tick at least one cookie in your cart before checking out.');
    return;
  }

  // Free Klang Valley delivery on orders >= RM 60.00, else RM 6.00
  const deliveryFee = finalTotal >= 60 ? 0 : 6.00;
  const grandTotal = finalTotal + deliveryFee;

  // Populate item summary list inside checkout modal
  const summaryEl = document.getElementById('checkoutSummaryList');
  summaryEl.innerHTML = selected.map(item => `
    <div class="flex justify-between">
      <span>${item.qty}× ${item.name}</span>
      <span class="font-bold">RM ${(item.price * item.qty).toFixed(2)}</span>
    </div>
  `).join('');

  document.getElementById('modalDeliveryFee').textContent = deliveryFee === 0 ? 'FREE (Above RM 60)' : `RM ${deliveryFee.toFixed(2)}`;
  document.getElementById('modalPayTotal').textContent = `RM ${grandTotal.toFixed(2)}`;
  document.getElementById('modalPayTotal').dataset.grandTotal = grandTotal.toFixed(2);

  togglePaymentDetails();
  toggleCart();
  openModal('checkoutModal');
}

async function submitOrder(e) {
  e.preventDefault();
  const { selected, finalTotal } = calculateSelectedTotals();
  const deliveryFee = finalTotal >= 60 ? 0 : 6.00;
  const grandTotal = finalTotal + deliveryFee;

  let paymentMethod = document.getElementById('paymentMethod').value;

if (paymentMethod === 'FPX Online Banking') {
    if (grandTotal <= 0) {
      alert('Your cart total is invalid.');
      return;
    }

    const customerName = document.getElementById('custName').value.trim();
    const customerEmail = document.getElementById('custEmail').value.trim();
    const deliveryAddress = document.getElementById('custAddress').value.trim();
    const btn = document.getElementById('paySubmitBtn');

    btn.disabled = true;
    btn.textContent = 'Saving Order & Redirecting...';

    try {
      // 1. Save order to database FIRST
      const res = await fetch('api.php?action=checkout', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          customer_name: customerName || 'Customer',
          customer_email: customerEmail || 'customer@example.com',
          delivery_address: deliveryAddress,
          payment_method: 'FPX Online Banking',
          items: selected,
          total_amount: grandTotal
        })
      });
      const data = await res.json();

      if (!data.success) {
        alert(data.message || 'Could not save order. Please try again.');
        btn.disabled = false;
        btn.textContent = 'Confirm & Pay Now →';
        return;
      }

      // 2. Now pass the saved order_id to ToyyibPay
      document.getElementById('tp_order_id').value = 'CC-' + String(data.order_id).padStart(4, '0');
      document.getElementById('tp_name').value = customerName || 'Customer';
      document.getElementById('tp_email').value = customerEmail || 'customer@example.com';
      document.getElementById('tp_amount').value = grandTotal.toFixed(2);

      cart = cart.filter(i => !i.selected);
      saveCart();
      document.getElementById('toyyibPayForm').submit();
      return;
    } catch (err) {
      alert('Something went wrong while processing your order. Please try again.');
      btn.disabled = false;
      btn.textContent = 'Confirm & Pay Now →';
      return;
    }
  }
  else if (paymentMethod === 'Credit / Debit Card') {
    const cardNum = document.getElementById('cardNumber').value.trim();
    if (cardNum.length < 12) {
      alert('Please enter a valid 16-digit card number.');
      return;
    }
    paymentMethod = `Card (•••• ${cardNum.slice(-4)})`;
  }

  const btn = document.getElementById('paySubmitBtn');
  btn.disabled = true;
  btn.textContent = 'Processing Payment...';

  const customerName = document.getElementById('custName').value;
  const customerEmail = document.getElementById('custEmail').value;
  const deliveryAddress = document.getElementById('custAddress').value;

  const payload = {
    customer_name: customerName,
    customer_email: customerEmail,
    delivery_address: deliveryAddress,
    payment_method: paymentMethod,
    items: selected,
    total_amount: grandTotal
  };

  try {
    const res = await fetch('api.php?action=checkout', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const data = await res.json();

    if (data.success) {
      // Remove only paid items, keeping unchecked items in cart
      cart = cart.filter(i => !i.selected);
      saveCart();
      closeModal('checkoutModal');

      // Show Official Receipt Modal
      document.getElementById('receiptDetailsBox').innerHTML = `
        <div class="flex justify-between border-b border-[#F9C5D1] pb-1.5">
          <span class="text-[#8D5B4C]">Order ID:</span>
          <span class="font-bold">#CC-${String(data.order_id).padStart(4, '0')}</span>
        </div>
        <div class="flex justify-between">
          <span class="text-[#8D5B4C]">Customer:</span>
          <span class="font-semibold">${customerName}</span>
        </div>
        <div class="flex justify-between">
          <span class="text-[#8D5B4C]">Payment Method:</span>
          <span class="font-semibold">${paymentMethod}</span>
        </div>
        <div class="flex justify-between">
          <span class="text-[#8D5B4C]">Delivery:</span>
          <span class="font-semibold">${deliveryFee === 0 ? 'FREE' : 'RM ' + deliveryFee.toFixed(2)}</span>
        </div>
        <div class="flex justify-between pt-1.5 border-t border-[#F9C5D1] text-sm font-bold text-[#F47A8A]">
          <span>Amount Paid:</span>
          <span>RM ${grandTotal.toFixed(2)}</span>
        </div>
      `;
      openModal('receiptModal');
    } else {
      alert(data.message || 'Payment failed.');
    }
  } finally {
    btn.disabled = false;
    btn.textContent = 'Confirm & Pay Now →';
  }
}

function openModal(id) {
  const modal = document.getElementById(id);
  if (modal) modal.classList.remove('hidden');
}

function closeModal(id) {
  const modal = document.getElementById(id);
  if (modal) modal.classList.add('hidden');

  if (id === 'authModal') {
    const banner = document.getElementById('authCheckoutBanner');
    if (banner) banner.classList.add('hidden');
  }
}

function switchAuthTab(tab) {
  const loginForm = document.getElementById('loginForm');
  const regForm = document.getElementById('registerForm');
  const tabLogin = document.getElementById('tabLoginBtn');
  const tabReg = document.getElementById('tabRegBtn');

  if (tab === 'login') {
    loginForm.classList.remove('hidden');
    regForm.classList.add('hidden');
    tabLogin.className = 'px-4 py-1.5 rounded-full bg-[#52301C] text-[#FDEFD9] text-xs font-bold transition';
    tabReg.className = 'px-4 py-1.5 rounded-full bg-[#FDEFD9] text-[#52301C] text-xs font-bold transition';
  } else {
    regForm.classList.remove('hidden');
    loginForm.classList.add('hidden');
    tabReg.className = 'px-4 py-1.5 rounded-full bg-[#52301C] text-[#FDEFD9] text-xs font-bold transition';
    tabLogin.className = 'px-4 py-1.5 rounded-full bg-[#FDEFD9] text-[#52301C] text-xs font-bold transition';
  }
}

async function handleLogin(e) {
  e.preventDefault();
  const formData = new FormData(e.target);
  formData.append('action', 'login');

  const res = await fetch('api.php', { method: 'POST', body: formData });
  const data = await res.json();

  if (data.success) {
  localStorage.removeItem('cc_cart');
  closeModal('authModal');
      if (data.role === 'admin') {
        window.location.href = 'admin.php';
      } else {
        location.reload();
      }
  }
  else {
    alert(data.message);
  }
}

async function handleRegister(e) {
  e.preventDefault();
  const formData = new FormData(e.target);
  formData.append('action', 'register');

  const res = await fetch('api.php', { method: 'POST', body: formData });
  const data = await res.json();
  alert(data.message);
  if (data.success) {
      localStorage.removeItem('cc_cart');
      closeModal('authModal');
      location.reload();
    }
}

function filterCookies() {
  const query = document.getElementById('searchInput').value.toLowerCase();
  const allergen = document.getElementById('allergenFilter').value;
  document.querySelectorAll('.cookie-card').forEach(card => {
    const name = card.dataset.name;
    const allg = card.dataset.allergens;
    const matchName = name.includes(query);
    const matchAllergen =
      allergen === 'all' ||
      (allergen === 'nut-free' && !allg.includes('nut')) ||
      (allergen === 'soy-free' && !allg.includes('soy'));
    card.style.display = (matchName && matchAllergen) ? 'flex' : 'none';
  });
}

async function openMyOrders() {
  openModal('myOrdersModal');
  const container = document.getElementById('myOrdersContainer');
  container.innerHTML = '<p class="text-center text-sm text-[#8D5B4C] py-8">Fetching your cookie orders...</p>';

  const res = await fetch('api.php?action=my_orders');
  const data = await res.json();

  if (!data.success) {
    container.innerHTML = `<p class="text-center text-sm text-red-600 py-8">${data.message}</p>`;
    return;
  }

  if (data.orders.length === 0) {
    container.innerHTML = '<p class="text-center text-sm text-[#8D5B4C] py-10">You have not placed any cookie orders yet. Time to fill your first Cookie Box!</p>';
    return;
  }

  const badgeColors = {
    'Pending': 'bg-amber-100 text-amber-800',
    'Baking': 'bg-pink-100 text-[#F47A8A]',
    'Out for Delivery': 'bg-blue-100 text-blue-800',
    'Delivered': 'bg-emerald-100 text-emerald-800'
  };

  container.innerHTML = data.orders.map(order => {
    const status = order.status || 'Pending';
    const badgeClass = badgeColors[status] || 'bg-gray-100 text-gray-800';
    const itemsHtml = order.items.map(it =>
      `<li class="flex justify-between"><span>${it.quantity}× ${it.cookie_name}</span><span>RM ${(parseFloat(it.price) * parseInt(it.quantity)).toFixed(2)}</span></li>`
    ).join('');

    return `
      <div class="p-4 rounded-2xl border border-[#F9C5D1] bg-[#FFF9F5] space-y-2.5">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#F9C5D1]/60 pb-2">
          <div>
            <span class="font-bold text-sm text-[#52301C]">#CC-${String(order.order_id).padStart(4, '0')}</span>
            <span class="text-[11px] text-[#8D5B4C] ml-2">${order.created_at}</span>
          </div>
          <span class="px-3 py-1 rounded-full text-xs font-bold ${badgeClass}">${status}</span>
        </div>

        <ul class="text-xs text-[#52301C] space-y-1">
          ${itemsHtml || '<li class="text-[#8D5B4C] italic">Order items recorded</li>'}
        </ul>

        <div class="flex flex-wrap justify-between items-center pt-2 border-t border-[#F9C5D1]/60 text-xs">
          <span class="text-[#8D5B4C]">Paid via <strong>${order.payment_method}</strong></span>
          <span class="font-bold text-sm text-[#F47A8A]">Total: RM ${parseFloat(order.total_amount).toFixed(2)}</span>
        </div>
      </div>
    `;
  }).join('');
}

async function openMyOrders() {
  openModal('myOrdersModal');
  const container = document.getElementById('myOrdersContainer');
  if (!container) return;

  container.innerHTML = '<p class="text-center text-sm text-[#8D5B4C] py-8">Fetching your cookie orders...</p>';

  try {
    const res = await fetch('api.php?action=my_orders');
    const data = await res.json();

    if (!data.success) {
      container.innerHTML = `<p class="text-center text-sm text-red-600 py-8">${data.message}</p>`;
      return;
    }

    if (!data.orders || data.orders.length === 0) {
      container.innerHTML = '<p class="text-center text-sm text-[#8D5B4C] py-10">You have not placed any cookie orders yet. Time to fill your first Cookie Box!</p>';
      return;
    }

    const badgeColors = {
      'Pending': 'bg-amber-100 text-amber-800',
      'Baking': 'bg-pink-100 text-[#F47A8A]',
      'Out for Delivery': 'bg-blue-100 text-blue-800',
      'Delivered': 'bg-emerald-100 text-emerald-800'
    };

    container.innerHTML = data.orders.map(order => {
      const status = order.status || 'Pending';
      const badgeClass = badgeColors[status] || 'bg-amber-100 text-amber-800';
      const itemsHtml = (order.items || []).map(it =>
        `<li class="flex justify-between">
          <span>${it.quantity}× ${it.cookie_name}</span>
          <span class="font-semibold">RM ${(parseFloat(it.price) * parseInt(it.quantity)).toFixed(2)}</span>
        </li>`
      ).join('');

      return `
        <div class="p-4 rounded-2xl border border-[#F9C5D1] bg-[#FFF9F5] space-y-2.5">
          <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#F9C5D1]/60 pb-2">
            <div>
              <span class="font-bold text-sm text-[#52301C]">#CC-${String(order.order_id).padStart(4, '0')}</span>
              <span class="text-[11px] text-[#8D5B4C] ml-2">${order.created_at || ''}</span>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold ${badgeClass}">${status}</span>
          </div>

          <ul class="text-xs text-[#52301C] space-y-1">
            ${itemsHtml || '<li class="text-[#8D5B4C] italic">Items recorded in order</li>'}
          </ul>

          <div class="flex flex-wrap justify-between items-center pt-2 border-t border-[#F9C5D1]/60 text-xs">
            <span class="text-[#8D5B4C]">Paid via <strong>${order.payment_method}</strong></span>
            <span class="font-bold text-sm text-[#F47A8A]">Total: RM ${parseFloat(order.total_amount).toFixed(2)}</span>
          </div>
        </div>
      `;
    }).join('');
  } catch (err) {
    container.innerHTML = '<p class="text-center text-sm text-red-600 py-8">Error loading orders. Check console for details.</p>';
  }
}

function handleVipClub() {
  if (typeof IS_LOGGED_IN !== 'undefined' && IS_LOGGED_IN) {
    openModal('vipModal');
  } else {
    openModal('authModal');
    switchAuthTab('register');
  }
}

function claimAndApplyVipCode() {
  const code = 'CRUMBS15';
  if (navigator.clipboard) {
    navigator.clipboard.writeText(code).catch(() => {});
  }

  const promoInput = document.getElementById('promoCodeInput');
  if (promoInput) {
    promoInput.value = code;
    applyPromoCode();
  }

  closeModal('vipModal');
  showToast('Promo code CRUMBS15 copied & applied (15% OFF)!');
}

document.addEventListener('DOMContentLoaded', renderCart);
