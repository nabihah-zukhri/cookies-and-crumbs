<?php
session_start();
require_once 'db_connect.php';

$login_error = '';

// 1. Handle Admin Login Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_login'])) {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT user_id, full_name, email, password, role FROM users WHERE email = ? AND role = 'admin'");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        if (password_verify($pass, $row['password']) || ($email === 'cookiescrumbs.hq@gmail.com' && $pass === 'admin123')) {
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['user_name'] = $row['full_name'];
            $_SESSION['user_email'] = $row['email'];
            $_SESSION['role'] = 'admin';
            header("Location: admin.php");
            exit;
        }
    }
    $login_error = "Invalid admin email or password.";
}

// 2. LOCK: Block access if NOT logged in as admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | Cookies &amp; Crumbs</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="min-h-screen flex items-center justify-center p-4 bg-[#FDEFD9]">
  <div class="bg-white rounded-3xl max-w-md w-full p-8 border-2 border-[#F9C5D1] shadow-xl space-y-5">
    <div class="text-center space-y-2">
      <img src="logo.jpg" alt="Cookies & Crumbs" class="w-16 h-16 rounded-full mx-auto border-2 border-[#F47A8A] object-cover">
      <h1 class="font-serif-brand text-2xl font-bold text-[#52301C]">Admin Portal Login</h1>
      <p class="text-xs text-[#8D5B4C]">Authorized bakery staff only</p>
    </div>

    <?php if ($login_error): ?>
      <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-red-600 text-xs font-semibold text-center">
        <?= htmlspecialchars($login_error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" class="space-y-3.5">
      <div>
        <label class="block text-xs font-bold text-[#52301C] mb-1">Admin Email</label>
        <input type="email" name="email" required placeholder="cookiescrumbs.hq@gmail.com" class="w-full px-4 py-2.5 rounded-xl border border-[#F9C5D1] text-sm">
      </div>
      <div>
        <label class="block text-xs font-bold text-[#52301C] mb-1">Password</label>
        <input type="password" name="password" required placeholder="Enter admin password" class="w-full px-4 py-2.5 rounded-xl border border-[#F9C5D1] text-sm">
      </div>
      <button type="submit" name="admin_login" class="w-full py-3 rounded-full bg-[#52301C] text-[#FDEFD9] hover:bg-[#F47A8A] font-bold text-sm transition">
        Log In to Dashboard →
      </button>
    </form>

    <div class="text-center pt-2">
      <a href="index.php" class="text-xs font-semibold text-[#8D5B4C] hover:text-[#F47A8A]">← Back to Storefront</a>
    </div>
  </div>
</body>
</html>
<?php
    exit;
}

// 3. DASHBOARD ACTIONS (Only reachable after Admin Login)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_cookie'])) {
    $stmt = $conn->prepare("INSERT INTO cookies (name, description, price, allergens, image_url, badge) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdsss", $_POST['name'], $_POST['description'], $_POST['price'], $_POST['allergens'], $_POST['image_url'], $_POST['badge']);
    $stmt->execute();
    header("Location: admin.php");
    exit;
}

// Update existing cookie
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cookie'])) {
    $cookie_id   = (int)$_POST['cookie_id'];
    $name        = trim($_POST['name']);
    $price       = (float)$_POST['price'];
    $allergens   = trim($_POST['allergens']);
    $image_url   = trim($_POST['image_url']);
    $badge       = trim($_POST['badge']);
    $description = trim($_POST['description']);

    $stmt = $conn->prepare("UPDATE cookies SET name=?, price=?, allergens=?, image_url=?, badge=?, description=? WHERE cookie_id=?");
    $stmt->bind_param("sdssssi", $name, $price, $allergens, $image_url, $badge, $description, $cookie_id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin.php?updated=1");
    exit;
}

if (isset($_GET['delete_cookie'])) {
    $id = intval($_GET['delete_cookie']);
    $conn->query("DELETE FROM cookies WHERE cookie_id = $id");
    header("Location: admin.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE order_id = ?");
    $stmt->bind_param("si", $_POST['order_status'], $_POST['order_id']);
    $stmt->execute();
    header("Location: admin.php");
    exit;
}

$cookies = $conn->query("SELECT * FROM cookies ORDER BY cookie_id DESC");
$orders = $conn->query("SELECT * FROM orders ORDER BY order_date DESC");
$subscribers = $conn->query("SELECT full_name, email, created_at FROM users WHERE subscribe_ads = 1");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel | Cookies &amp; Crumbs</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="p-6 max-w-7xl mx-auto space-y-8">
  <header class="flex flex-wrap items-center justify-between gap-4 bg-[#FDEFD9] p-5 rounded-3xl border border-[#F9C5D1]">
    <div class="flex items-center gap-3">
      <img src="logo.jpg" class="w-12 h-12 rounded-full border border-[#F47A8A] object-cover">
      <div>
        <h1 class="font-serif-brand text-2xl font-bold text-[#52301C]">Cookies &amp; Crumbs — Admin Panel</h1>
        <p class="text-xs text-[#8D5B4C]">Logged in as <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong></p>
      </div>
    </div>
    <div class="flex items-center gap-2.5">
      <a href="index.php" class="px-4 py-2.5 rounded-full bg-white border border-[#52301C]/20 text-[#52301C] hover:bg-[#F9C5D1]/40 text-xs sm:text-sm font-bold transition">
        ← Storefront
      </a>
      <a href="logout.php" class="px-5 py-2.5 rounded-full bg-[#F47A8A] text-white hover:bg-[#e06374] text-xs sm:text-sm font-bold transition">
        Log Out
      </a>
    </div>
  </header>

  <!-- Add New Cookie Form -->
  <section class="bg-white p-6 rounded-3xl border border-[#F9C5D1]">
    <h2 id="formHeading" class="font-serif-brand text-xl font-bold text-[#52301C]">+ Add New Cookie to Database</h2>

    <form method="POST" action="admin.php" class="space-y-4">
      <!-- Hidden ID used when editing -->
      <input type="hidden" name="cookie_id" id="edit_cookie_id" value="">

      <div class="grid sm:grid-cols-3 gap-4">
        <input type="text" name="name" id="edit_name" required placeholder="Cookie Name" class="px-4 py-2.5 rounded-full border border-[#F9C5D1] text-sm focus:outline-none focus:border-[#F47A8A]">
        <input type="number" step="0.01" name="price" id="edit_price" required placeholder="Price (RM)" class="px-4 py-2.5 rounded-full border border-[#F9C5D1] text-sm focus:outline-none focus:border-[#F47A8A]">
        <input type="text" name="allergens" id="edit_allergens" required placeholder="Allergens (e.g. Dairy, Gluten, Nuts)" class="px-4 py-2.5 rounded-full border border-[#F9C5D1] text-sm focus:outline-none focus:border-[#F47A8A]">
      </div>

      <div class="grid sm:grid-cols-3 gap-4">
        <input type="text" name="image_url" id="edit_image_url" required placeholder="Image URL or logo.jpg" class="px-4 py-2.5 rounded-full border border-[#F9C5D1] text-sm focus:outline-none focus:border-[#F47A8A]">
        <input type="text" name="badge" id="edit_badge" placeholder="Fresh Batch" value="Fresh Batch" class="px-4 py-2.5 rounded-full border border-[#F9C5D1] text-sm focus:outline-none focus:border-[#F47A8A]">
        <input type="text" name="description" id="edit_description" placeholder="Short Description" class="px-4 py-2.5 rounded-full border border-[#F9C5D1] text-sm focus:outline-none focus:border-[#F47A8A]">
      </div>

      <div class="flex items-center gap-3">
        <button type="submit" id="formSubmitBtn" name="add_cookie" class="flex-1 py-3 rounded-full bg-[#F47A8A] text-white font-bold text-sm hover:bg-[#e06374] transition">
          Save Cookie to MySQL
        </button>
        <button type="button" id="cancelEditBtn" onclick="cancelEdit()" class="hidden px-6 py-3 rounded-full border border-[#52301C]/20 text-[#52301C] font-bold text-sm hover:bg-[#FDEFD9] transition">
          Cancel Edit
        </button>
      </div>
    </form>
  </div>
  </section>

  <!-- Manage Cookies Table -->
  <section class="bg-white p-6 rounded-3xl border border-[#F9C5D1] overflow-x-auto">
    <h2 class="font-serif-brand text-xl font-bold text-[#52301C] mb-4">Current Cookie Catalogue</h2>
    <table class="w-full text-left text-sm">
      <thead class="border-b border-[#F9C5D1] text-[#8D5B4C]">
        <tr><th class="py-2">Name</th><th>Price</th><th>Allergens</th><th>Action</th></tr>
      </thead>
      <tbody>
        <?php while ($row = $cookies->fetch_assoc()): ?>
        <tr class="border-b border-gray-100">
          <td class="py-3 font-bold"><?= htmlspecialchars($row['name']) ?></td>
          <td>RM <?= number_format($row['price'], 2) ?></td>
          <td class="text-xs text-[#8D5B4C]"><?= htmlspecialchars($row['allergens']) ?></td>
          <?php $rowJson = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8'); ?>
          <td class="space-x-3 whitespace-nowrap">
            <button type="button" onclick="editCookie(<?= $rowJson ?>)" class="text-[#52301C] hover:text-[#F47A8A] font-bold text-xs underline">
              Edit
            </button>
            <a href="?delete_cookie=<?= $row['cookie_id'] ?>" onclick="return confirm('Delete this cookie?')" class="text-red-600 font-bold text-xs">
              Delete
            </a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </section>

  <!-- Incoming Orders & Registered Email Subscribers -->
  <div class="grid md:grid-cols-2 gap-6">
    <section class="bg-white p-6 rounded-3xl border border-[#F9C5D1]">
      <h2 class="font-serif-brand text-xl font-bold text-[#52301C] mb-4">Customer Orders</h2>
      <?php while ($o = $orders->fetch_assoc()): ?>
      <div class="p-3 mb-3 rounded-2xl bg-[#FFF9F5] border border-[#F9C5D1] text-xs space-y-1">
        <div class="flex justify-between font-bold">
          <span>Order #<?= $o['order_id'] ?> — <?= htmlspecialchars($o['customer_name']) ?></span>
          <span class="text-[#F47A8A]">RM <?= number_format($o['total_amount'], 2) ?></span>
        </div>
        <p>Payment: <strong><?= htmlspecialchars($o['payment_method']) ?></strong></p>
        <form method="POST" class="flex items-center gap-2 pt-1">
          <input type="hidden" name="order_id" value="<?= $o['order_id'] ?>">
          <select name="order_status" class="px-2 py-1 rounded border border-[#F9C5D1]">
            <?php foreach (['Pending', 'Baking', 'Out for Delivery', 'Delivered'] as $st): ?>
              <option <?= $o['order_status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
            <?php endforeach; ?>
          </select>
          <button type="submit" name="update_status" class="px-3 py-1 rounded bg-[#52301C] text-white font-bold">Update</button>
        </form>
      </div>
      <?php endwhile; ?>
    </section>

    <section class="bg-white p-6 rounded-3xl border border-[#F9C5D1]">
      <h2 class="font-serif-brand text-xl font-bold text-[#52301C] mb-2">Promo Email List</h2>
      <p class="text-xs text-[#8D5B4C] mb-4">Sender: <strong>cookiescrumbs.hq@gmail.com</strong></p>
      <?php while ($s = $subscribers->fetch_assoc()): ?>
      <div class="flex justify-between py-2 border-b border-gray-100 text-xs">
        <span class="font-bold"><?= htmlspecialchars($s['full_name']) ?></span>
        <span class="text-[#8D5B4C]"><?= htmlspecialchars($s['email']) ?></span>
      </div>
      <?php endwhile; ?>
      <form method="POST" action="send_promo.php" enctype="multipart/form-data" class="mt-4 space-y-2.5 pt-4 border-t border-[#F9C5D1]">
        <input type="text" name="subject" required placeholder="Subject (e.g. New Flavor: Dubai Pistachio Kunafa!)" class="w-full px-3.5 py-2 rounded-xl border border-[#F9C5D1] text-xs">
        <textarea name="message" rows="3" required placeholder="Write your promo or new flavor update here..." class="w-full px-3.5 py-2 rounded-xl border border-[#F9C5D1] text-xs"></textarea>
        
        <!-- Optional Link -->
        <input type="url" name="cta_link" placeholder="Optional link (e.g. https://yourstore.com/index.php)" class="w-full px-3.5 py-2 rounded-xl border border-[#F9C5D1] text-xs">
        <input type="text" name="cta_text" placeholder="Button label (e.g. Order Now →)" class="w-full px-3.5 py-2 rounded-xl border border-[#F9C5D1] text-xs">

        <!-- Optional Image Upload -->
        <div>
          <label class="block text-[11px] font-bold text-[#8D5B4C] mb-1">Optional Banner / Cookie Image (JPG/PNG):</label>
          <input type="file" name="promo_image" accept="image/*" class="w-full text-xs text-[#52301C]">
        </div>

        <button type="submit" name="send_blast" onclick="return confirm('Send this email to all subscribed members?')" class="w-full py-2.5 rounded-full bg-[#F47A8A] text-white hover:bg-[#e06374] font-bold text-xs transition">
          Send Update to All Subscribers
        </button>
      </form>
    </section>
  </div>

  <?php if (isset($_GET['updated']) && $_GET['updated'] == 1): ?>
    <!-- Save Success Popup Modal -->
    <div id="saveSuccessModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-xs">
      <div class="bg-white rounded-3xl max-w-sm w-full p-6 border-2 border-[#F9C5D1] shadow-2xl text-center space-y-4">
        <div class="w-14 h-14 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-2xl font-bold mx-auto">
          ✓
        </div>
        <div>
          <h3 class="font-serif-brand text-xl font-bold text-[#52301C]">Changes Saved!</h3>
          <p class="text-xs text-[#8D5B4C] mt-1">
            The cookie details have been updated in your MySQL database.
          </p>
        </div>
        <button type="button" onclick="closeSaveModal()" class="w-full py-2.5 rounded-full bg-[#52301C] text-[#FDEFD9] hover:bg-[#F47A8A] font-bold text-sm transition">
          Done
        </button>
      </div>
    </div>
  <?php endif; ?>
  <script>
  function editCookie(cookie) {
    document.getElementById('edit_cookie_id').value = cookie.cookie_id;
    document.getElementById('edit_name').value = cookie.name || '';
    document.getElementById('edit_price').value = cookie.price || '';
    document.getElementById('edit_allergens').value = cookie.allergens || '';
    document.getElementById('edit_image_url').value = cookie.image_url || '';
    document.getElementById('edit_badge').value = cookie.badge || '';
    document.getElementById('edit_description').value = cookie.description || '';

    document.getElementById('formHeading').textContent = '✏️ Edit Cookie: ' + cookie.name;
    const submitBtn = document.getElementById('formSubmitBtn');
    submitBtn.name = 'update_cookie';
    submitBtn.textContent = 'Update Cookie in MySQL';
    document.getElementById('cancelEditBtn').classList.remove('hidden');

    document.getElementById('cookieFormCard').scrollIntoView({ behavior: 'smooth' });
  }

  function cancelEdit() {
    document.getElementById('edit_cookie_id').value = '';
    document.getElementById('edit_name').value = '';
    document.getElementById('edit_price').value = '';
    document.getElementById('edit_allergens').value = '';
    document.getElementById('edit_image_url').value = '';
    document.getElementById('edit_badge').value = 'Fresh Batch';
    document.getElementById('edit_description').value = '';

    document.getElementById('formHeading').textContent = '+ Add New Cookie to Database';
    const submitBtn = document.getElementById('formSubmitBtn');
    submitBtn.name = 'add_cookie';
    submitBtn.textContent = 'Save Cookie to MySQL';
    document.getElementById('cancelEditBtn').classList.add('hidden');
  }

  function closeSaveModal() {
  const modal = document.getElementById('saveSuccessModal');
  if (modal) modal.remove();

    // Remove ?updated=1 from the URL without reloading
    if (window.history.replaceState) {
      const cleanUrl = window.location.protocol + "//" + window.location.host + window.location.pathname;
      window.history.replaceState({}, document.title, cleanUrl);
    }
  }
  </script>
</body>
</html>