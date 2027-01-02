<?php
// payment_status.php
$statusId = $_GET['status_id'] ?? '';
$billCode = $_GET['billcode'] ?? '';
$orderId  = $_GET['order_id'] ?? '';

if ($statusId == '1') {
    $title = 'Payment Successful!';
    $message = 'Thank you for your order. Our bakers are preheating the ovens for your fresh batch!';
    $color = 'emerald';
    $icon = '✓';
} elseif ($statusId == '2') {
    $title = 'Payment Pending';
    $message = 'Your payment is currently being processed. Please check back shortly.';
    $color = 'amber';
    $icon = '⏳';
} else {
    $title = 'Payment Failed or Cancelled';
    $message = 'Your payment was not completed. Please try again.';
    $color = 'red';
    $icon = '✕';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title) ?> | Cookies &amp; Crumbs</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@700;800&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-[#FFF9F5] min-h-screen flex items-center justify-center p-4 font-['Plus_Jakarta_Sans']">
  <div class="bg-white rounded-3xl max-w-md w-full p-8 border-2 border-[#F9C5D1] shadow-xl text-center space-y-5">
    <div class="w-16 h-16 rounded-full bg-<?= $color ?>-100 text-<?= $color ?>-700 flex items-center justify-center text-3xl mx-auto font-bold">
      <?= $icon ?>
    </div>
    <div>
      <h1 class="font-['Fraunces'] text-2xl font-bold text-[#52301C]"><?= htmlspecialchars($title) ?></h1>
      <p class="text-sm text-[#8D5B4C] mt-2"><?= htmlspecialchars($message) ?></p>
    </div>

    <div class="p-4 rounded-2xl bg-[#FFF9F5] border border-[#F9C5D1] text-left text-xs space-y-2 text-[#52301C]">
      <div class="flex justify-between">
        <span class="text-[#8D5B4C]">Order Reference:</span>
        <span class="font-bold"><?= htmlspecialchars($orderId ?: 'N/A') ?></span>
      </div>
      <div class="flex justify-between">
        <span class="text-[#8D5B4C]">ToyyibPay Bill Code:</span>
        <span class="font-bold"><?= htmlspecialchars($billCode ?: 'N/A') ?></span>
      </div>
    </div>

    <a href="index.php" class="inline-block w-full py-3 rounded-full bg-[#52301C] text-[#FDEFD9] hover:bg-[#F47A8A] font-bold text-sm transition">
      ← Back to Cookies &amp; Crumbs
    </a>
  </div>
</body>
</html>
