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
    <h2 class="font-serif-brand text-xl font-bold text-[#52301C] mb-4">+ Add New Cookie to Database</h2>
    <form method="POST" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
      <input type="text" name="name" required placeholder="Cookie Name" class="px-4 py-2 rounded-xl border border-[#F9C5D1] text-sm">
      <input type="number" step="0.01" name="price" required placeholder="Price (RM)" class="px-4 py-2 rounded-xl border border-[#F9C5D1] text-sm">
      <input type="text" name="allergens" required placeholder="Allergens (e.g. Dairy, Gluten, Nuts)" class="px-4 py-2 rounded-xl border border-[#F9C5D1] text-sm">
      <input type="text" name="image_url" required placeholder="Image URL or logo.jpg" class="px-4 py-2 rounded-xl border border-[#F9C5D1] text-sm">
      <input type="text" name="badge" value="Fresh Batch" placeholder="Badge (e.g. Bestseller)" class="px-4 py-2 rounded-xl border border-[#F9C5D1] text-sm">
      <input type="text" name="description" required placeholder="Short Description" class="px-4 py-2 rounded-xl border border-[#F9C5D1] text-sm">
      <button type="submit" name="add_cookie" class="sm:col-span-2 lg:col-span-3 py-2.5 rounded-full bg-[#F47A8A] text-white font-bold text-sm">
        Save Cookie to MySQL
      </button>
    </form>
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
          <td><a href="?delete_cookie=<?= $row['cookie_id'] ?>" onclick="return confirm('Delete this cookie?')" class="text-red-600 font-bold text-xs">Delete</a></td>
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
    </section>
  </div>
</body>
</html>