<?php
// Default username & password admin
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'admin123');

// Nomor WhatsApp Admin untuk notifikasi
define('ADMIN_WA_NUMBER', '087731951640'); // Ganti dengan nomor admin

// Inisialisasi data session jika belum ada
if (!isset($_SESSION['menu'])) {
    $_SESSION['menu'] = [
    ];
}

// Inisialisasi riwayat pesanan jika belum ada
if (!isset($_SESSION['order_history'])) {
    $_SESSION['order_history'] = [];
}

// Inisialisasi admin login
if (!isset($_SESSION['admin_logged_in'])) {
    $_SESSION['admin_logged_in'] = false;
}

// Variabel global
$menu = $_SESSION['menu'];
$cart = $_SESSION['cart'] ?? [];
$order_history = $_SESSION['order_history'];
?>