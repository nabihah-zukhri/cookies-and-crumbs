<?php
date_default_timezone_set('Asia/Kuala_Lumpur');

$host = "9kia-c.h.filess.io";
$user = "cookies_and_crumbs_db_08a5e0219c";
$pass = "ac64978f0476759bb22f5e1cd3146051bdaa4299";
$dbname = "cookies_and_crumbs_db_08a5e0219c";
$port = "3307";

$conn = new mysqli(
    "9kia-c.h.filess.io",           // Host
    "cookies_and_crumbs_db_08a5e0219c", // Username
    "ac64978f0476759bb22f5e1cd3146051bdaa4299",           // Password from Credentials tab
    "cookies_and_crumbs_db_08a5e0219c", // Database name
    3307                            // Port
);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

date_default_timezone_set('Asia/Kuala_Lumpur');
$conn->query("SET time_zone = '+08:00'");
?>
