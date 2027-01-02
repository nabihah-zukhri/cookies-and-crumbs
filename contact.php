<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Point directly to your existing PHPMailer-master folder
require __DIR__ . '/PHPMailer-master/src/Exception.php';
require __DIR__ . '/PHPMailer-master/src/PHPMailer.php';
require __DIR__ . '/PHPMailer-master/src/SMTP.php';

$messageSent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? 'New Contact Form Message');
    $message = trim($_POST['message'] ?? '');

    if ($name !== '' && $email !== '' && $message !== '') {
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'cookiescrumbs.hq@gmail.com';
            $mail->Password   = 'slpz dnrx knkw nrnc'; // 16-character App Password, NOT your normal password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            $mail->Timeout = 10;

            $mail->setFrom('cookiescrumbs.hq@gmail.com', 'Cookies & Crumbs Website');
            $mail->addAddress('cookiescrumbs.hq@gmail.com'); // Where you want to receive it
            $mail->addReplyTo($email, $name); // Lets you hit "Reply" straight to the customer

            $mail->isHTML(false);
            $mail->Subject = "Website Inquiry: $subject";
            $mail->Body    = "Name: $name\nEmail: $email\n\nMessage:\n$message";

            $mail->send();
            $messageSent = true;
        } catch (Exception $e) {
            $errorMessage = "Message could not be sent. Error: {$mail->ErrorInfo}";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us | Cookies &amp; Crumbs</title>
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
        <a href="contact.php" class="text-[#F47A8A] font-bold">Contact</a>
        <a href="policy.php" class="hover:text-[#F47A8A] transition">Policies</a>
      </nav>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="bg-gradient-to-b from-[#FDEFD9] to-[#FFF9F5] py-12 sm:py-16 border-b border-[#F9C5D1]/50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center space-y-4">
      <span class="inline-block px-4 py-1.5 rounded-full bg-[#F9C5D1]/60 text-[#52301C] text-xs font-bold tracking-wide uppercase">
        Get In Touch
      </span>
      <h1 class="font-serif-brand text-4xl sm:text-5xl font-extrabold text-[#52301C]">
        Contact <span class="text-[#F47A8A]">Us</span>
      </h1>
      <p class="text-sm sm:text-base text-[#8D5B4C] max-w-xl mx-auto">
        Have a question about custom gift boxes, bulk orders, allergens, or Klang Valley delivery? Drop us a message below!
      </p>
    </div>
  </section>

  <!-- Main Content -->
  <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="grid md:grid-cols-12 gap-8 items-start">

      <!-- Left: Contact Details -->
      <div class="md:col-span-5 bg-white rounded-3xl p-6 sm:p-8 border border-[#F9C5D1] shadow-sm space-y-6">
        <h2 class="font-serif-brand text-2xl font-bold text-[#52301C]">Bakery Details</h2>

        <div class="space-y-5 text-sm">
          <div class="flex items-start gap-3">
            <span class="text-xl shrink-0">📍</span>
            <div>
              <h3 class="font-bold text-[#52301C]">Address</h3>
              <p class="text-[#8D5B4C] leading-relaxed">
                G-11, Residensi Trofi 1, 1, Jalan Dua,<br>
                Sungai Besi, 55200 Kuala Lumpur,<br>
                Federal Territory of Kuala Lumpur
              </p>
            </div>
          </div>

          <div class="flex items-start gap-3">
            <span class="text-xl shrink-0">📞</span>
            <div>
              <h3 class="font-bold text-[#52301C]">Phone</h3>
              <p class="text-[#8D5B4C]">+60 11-3143 9834</p>
            </div>
          </div>

          <div class="flex items-start gap-3">
            <span class="text-xl shrink-0">📠</span>
            <div>
              <h3 class="font-bold text-[#52301C]">Fax</h3>
              <p class="text-[#8D5B4C]">+60 3-9221 0000</p>
            </div>
          </div>

          <div class="flex items-start gap-3">
            <span class="text-xl shrink-0">✉️</span>
            <div>
              <h3 class="font-bold text-[#52301C]">Email</h3>
              <a href="mailto:cookiescrumbs.hq@gmail.com" class="text-[#F47A8A] hover:underline break-all">
                cookiescrumbs.hq@gmail.com
              </a>
            </div>
          </div>

          <div class="flex items-start gap-3">
            <span class="text-xl shrink-0">🕒</span>
            <div>
              <h3 class="font-bold text-[#52301C]">Operating Hours</h3>
              <p class="text-[#8D5B4C]">Daily: 9:00 AM – 7:00 PM</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Right: Contact Form -->
      <div class="md:col-span-7 bg-white rounded-3xl p-6 sm:p-8 border border-[#F9C5D1] shadow-sm">
        <h2 class="font-serif-brand text-2xl font-bold text-[#52301C] mb-2">Send Us a Message</h2>
        <p class="text-sm text-[#8D5B4C] mb-6">Fill in the form below and our team will get back to you shortly.</p>

        <?php if ($messageSent): ?>
          <div class="mb-6 p-4 rounded-2xl bg-green-50 border border-green-200 text-green-800 text-sm">
            <strong>Thank you, <?= htmlspecialchars($name) ?>!</strong> Your message has been received. We will reply to <strong><?= htmlspecialchars($email) ?></strong> soon.
          </div>
        <?php endif; ?>

        <?php if (!empty($errorMessage)): ?>
          <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm">
            <?= htmlspecialchars($errorMessage) ?>
          </div>
        <?php endif; ?>

        <form method="POST" action="contact.php" class="space-y-4">
          <div class="grid sm:grid-cols-2 gap-4">
            <div>
              <label for="name" class="block text-xs font-bold uppercase tracking-wider text-[#52301C] mb-1.5">Full Name</label>
              <input type="text" id="name" name="name" required placeholder="e.g. Aina Rahman"
                class="w-full px-4 py-2.5 rounded-xl border border-[#F9C5D1] bg-[#FFF9F5] text-sm focus:outline-none focus:border-[#F47A8A]">
            </div>
            <div>
              <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#52301C] mb-1.5">Email Address</label>
              <input type="email" id="email" name="email" required placeholder="you@example.com"
                class="w-full px-4 py-2.5 rounded-xl border border-[#F9C5D1] bg-[#FFF9F5] text-sm focus:outline-none focus:border-[#F47A8A]">
            </div>
          </div>

          <div>
            <label for="subject" class="block text-xs font-bold uppercase tracking-wider text-[#52301C] mb-1.5">Subject</label>
            <input type="text" id="subject" name="subject" placeholder="Custom Order / Delivery / General Inquiry"
              class="w-full px-4 py-2.5 rounded-xl border border-[#F9C5D1] bg-[#FFF9F5] text-sm focus:outline-none focus:border-[#F47A8A]">
          </div>

          <div>
            <label for="message" class="block text-xs font-bold uppercase tracking-wider text-[#52301C] mb-1.5">Message</label>
            <textarea id="message" name="message" rows="5" required placeholder="Tell us how we can help..."
              class="w-full px-4 py-2.5 rounded-xl border border-[#F9C5D1] bg-[#FFF9F5] text-sm focus:outline-none focus:border-[#F47A8A]"></textarea>
          </div>

          <button type="submit" class="w-full sm:w-auto px-8 py-3 rounded-full bg-[#52301C] text-[#FDEFD9] hover:bg-[#F47A8A] text-sm font-bold shadow-md transition">
            Send Message →
          </button>
        </form>
      </div>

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
