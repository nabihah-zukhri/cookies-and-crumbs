<?php
// create_bill.php
session_start();

if (empty($_SESSION['user_name'])) {
    header('Location: index.php?error=login_required');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Your ToyyibPay Sandbox credentials
$secretKey    = getenv('TOYYIBPAY_SECRET_KEY') ?: 'a35ofqev-o3d9-6f3p-eksj-4rodpiqog3sp';
$categoryCode = getenv('TOYYIBPAY_CATEGORY_CODE') ?: '8p6c8hwd';

// Collect order details from the checkout modal
$orderId  = trim($_POST['order_id'] ?? ('CC' . time()));
$name     = trim($_POST['name'] ?? 'Customer');
$email    = trim($_POST['email'] ?? 'customer@example.com');
$phone    = trim($_POST['phone'] ?? '0123456789');
$amountRM = (float) ($_POST['amount'] ?? 0);

if ($amountRM <= 0) {
    die('Invalid order amount.');
}

// ToyyibPay expects amount in SEN (RM 10.50 -> 1050)
$amountInSen = (int) round($amountRM * 100);

// Build your site's base URL automatically (works on localhost AND Render)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$baseUrl  = $protocol . '://' . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['PHP_SELF']), '/\\');

$billData = [
    'userSecretKey'           => $secretKey,
    'categoryCode'            => $categoryCode,
    'billName' 				  => substr('Cookies and Crumbs', 0, 30),
    'billDescription'         => 'Cookie order payment for ' . $name,
    'billPriceSetting'        => 1,
    'billPayorInfo'           => 1,
    'billAmount'              => $amountInSen,
    'billReturnUrl'           => $baseUrl . '/payment_status.php',
    'billCallbackUrl'         => $baseUrl . '/payment_callback.php',
    'billExternalReferenceNo' => $orderId,
    'billTo'                  => $name,
    'billEmail'               => $email,
    'billPhone'               => $phone,
    'billPaymentChannel'      => 0, // 0 = FPX
];

$ch = curl_init('https://dev.toyyibpay.com/index.php/api/createBill');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($billData));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 20);
$response = curl_exec($ch);
$curlErr  = curl_error($ch);
curl_close($ch);

if ($curlErr) {
    die('Payment gateway connection error: ' . htmlspecialchars($curlErr));
}

$result = json_decode($response, true);

if (!empty($result[0]['BillCode'])) {
    $billCode = $result[0]['BillCode'];
    header('Location: https://dev.toyyibpay.com/' . $billCode);
    exit;
}

echo 'Failed to create payment bill. Response: ' . htmlspecialchars($response);
