<?php
function getNextId($array) {
    if (empty($array)) return 1;
    return max(array_column($array, 'id')) + 1;
}

function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function generateOrderId() {
    return 'ORD-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
}

function sanitizeInput($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function sendWaNotification($order, $adminNumber) {
    // Format nomor WhatsApp (hapus 0 di depan, tambah 62)
    $adminNumber = preg_replace('/[^0-9]/', '', $adminNumber);
    if (substr($adminNumber, 0, 1) == '0') {
        $adminNumber = '62' . substr($adminNumber, 1);
    }
    
    // Buat pesan notifikasi
    $message = "🛍️ *PESANAN BARU MASUK!* 🛍️\n\n";
    $message .= "┌─────────────────────┐\n";
    $message .= "   *" . $order['order_id'] . "*   \n";
    $message .= "└─────────────────────┘\n\n";
    $message .= "📅 *Tanggal:* " . date('d/m/Y H:i', strtotime($order['tanggal'])) . "\n";
    $message .= "👤 *Pelanggan:* " . $order['customer']['nama'] . "\n";
    $message .= "📱 *No. HP:* " . $order['customer']['hp'] . "\n";
    $message .= "📍 *Alamat:* " . $order['customer']['alamat'] . "\n\n";
    $message .= "📋 *Detail Pesanan:*\n";
    $message .= "─────────────────────\n";
    
    foreach ($order['items'] as $item) {
        $message .= "• " . $item['nama'] . "\n";
        $message .= "  " . $item['qty'] . " x " . formatRupiah($item['harga']) . " = " . formatRupiah($item['subtotal']) . "\n";
        if (!empty($item['catatan'])) {
            $message .= "  📝 Catatan: " . $item['catatan'] . "\n";
        }
    }
    
    $message .= "─────────────────────\n";
    $message .= "💳 *Pembayaran:* " . ucfirst($order['metode_pembayaran'] ?? 'Tunai') . "\n";
    $message .= "💰 *Total:* " . formatRupiah($order['total']) . "\n\n";
    
    if (!empty($order['catatan'])) {
        $message .= "📌 *Catatan Pesanan:*\n" . $order['catatan'] . "\n\n";
    }
    
    $message .= "✅ *Status:* Pending (Menunggu Konfirmasi)\n\n";
    $message .= "─────────────────────\n";
    $message .= "🔗 *Link Admin:* https://" . $_SERVER['HTTP_HOST'] . "/?page=admin_orders\n";
    $message .= "─────────────────────\n\n";
    $message .= "🙏 _Silakan segera proses pesanan ini._\n";
    $message .= "⭐ *HELFINAJAYA - Jajanan Online* ⭐";
    
    // URL WhatsApp API
    $url = "https://api.whatsapp.com/send?phone=" . $adminNumber . "&text=" . urlencode($message);
    
    return $url;
}
?>