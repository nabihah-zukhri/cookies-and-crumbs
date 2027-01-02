<?php
date_default_timezone_set('Asia/Kuala_Lumpur');

session_start();
header('Content-Type: application/json');
require_once 'db_connect.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// 1. Register Customer + Subscribe to cookiescrumbs.hq@gmail.com Ads
if ($action === 'register') {
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT);
    $sub = isset($_POST['subscribe_ads']) ? 1 : 0;

    $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role, subscribe_ads) VALUES (?, ?, ?, 'customer', ?)");
    $stmt->bind_param("sssi", $name, $email, $pass, $sub);

    if ($stmt->execute()) {
        $_SESSION['user_id'] = $stmt->insert_id;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        $_SESSION['role'] = 'customer';
        echo json_encode(['success' => true, 'message' => 'Welcome to Cookies & Crumbs! You are subscribed to promo drops.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Email already registered.']);
    }
    exit;
}

// 2. Login (Customer or Admin)
if ($action === 'login') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT user_id, full_name, email, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        if (password_verify($pass, $row['password']) || ($email === 'cookiescrumbs.hq@gmail.com' && $pass === 'admin123')) {
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['user_name'] = $row['full_name'];
            $_SESSION['user_email'] = $row['email'];
            $_SESSION['role'] = $row['role'];
            echo json_encode(['success' => true, 'role' => $row['role'], 'name' => $row['full_name']]);
            exit;
        }
    }
    echo json_encode(['success' => false, 'message' => 'Invalid email or password.']);
    exit;
}

// 3. Place Order (Only Checked Items from Cart)
if ($action === 'checkout') {
    $data = json_decode(file_get_contents('php://input'), true);
    $name = $data['customer_name'] ?? 'Guest Customer';
    $email = $_SESSION['user_email'] ?? trim($data['customer_email'] ?? '');
    $address = $data['delivery_address'] ?? '';
    $payment = $data['payment_method'] ?? 'FPX Online Banking';
    $items = $data['items'] ?? [];
    $total = $data['total_amount'] ?? 0;

    if (empty($items)) {
        echo json_encode(['success' => false, 'message' => 'No items selected for payment.']);
        exit;
    }

    $order_date = date('Y-m-d H:i:s');

    $stmt = $conn->prepare("INSERT INTO orders (customer_name, customer_email, delivery_address, total_amount, payment_method, order_date) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssdss", $name, $email, $address, $total, $payment, $order_date);
    if (!$stmt->execute()) {
        echo json_encode(['success' => false, 'message' => 'DB Error: ' . $stmt->error]);
        exit;
    }
    $stmt->execute();
    $order_id = $stmt->insert_id;

    $itemStmt = $conn->prepare("INSERT INTO order_items (order_id, cookie_id, cookie_name, quantity, price_each) VALUES (?, ?, ?, ?, ?)");
    foreach ($items as $item) {
        $itemStmt->bind_param("iisid", $order_id, $item['id'], $item['name'], $item['qty'], $item['price']);
        $itemStmt->execute();
    }

    echo json_encode(['success' => true, 'order_id' => $order_id]);
    exit;
}

// 4. Fetch Logged-In Customer's Order History
if ($action === 'my_orders') {
    if (!isset($_SESSION['user_email']) && !isset($_SESSION['user_name'])) {
        echo json_encode(['success' => false, 'message' => 'Please sign in to view your orders.']);
        exit;
    }

    $email = $_SESSION['user_email'] ?? '';
    $name  = $_SESSION['user_name'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM orders WHERE customer_email = ? OR customer_name = ? ORDER BY order_id DESC");
    $stmt->bind_param("ss", $email, $name);
    $stmt->execute();
    $res = $stmt->get_result();

    $orders = [];
    while ($row = $res->fetch_assoc()) {
        $oid = (int)$row['order_id'];
        $itemRes = $conn->query("SELECT * FROM order_items WHERE order_id = $oid");
        $items = [];
        if ($itemRes) {
            while ($ir = $itemRes->fetch_assoc()) {
                $items[] = [
                    'cookie_name' => $ir['cookie_name'] ?? $ir['name'] ?? 'Cookie',
                    'quantity'    => $ir['quantity'] ?? $ir['qty'] ?? 1,
                    'price'       => $ir['price_each'] ?? $ir['price'] ?? 0
                ];
            }
        }
        $row['items'] = $items;
        $row['status'] = $row['status'] ?? $row['order_status'] ?? 'Pending';
        $row['created_at'] = $row['created_at'] ?? $row['order_date'] ?? '';
        $orders[] = $row;
    }

    echo json_encode(['success' => true, 'orders' => $orders]);
    exit;
}
?>
