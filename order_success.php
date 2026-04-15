<?php
$order_id = $_GET['order_id'] ?? '';
$order = null;

foreach ($order_history as $o) {
    if ($o['order_id'] == $order_id) {
        $order = $o;
        break;
    }
}
?>

<div class="empty-state" style="max-width: 650px; margin: 50px auto;">
    <i class="fas fa-check-circle" style="color: var(--primary); font-size: 6rem;"></i>
    <h2 style="margin: 25px 0 15px; font-size: 2.2rem; font-family: 'Dancing Script', cursive;">Pesanan Berhasil Dibuat!</h2>
    <p style="color: var(--gray); margin-bottom: 30px; font-size: 1.1rem;">
        Terima kasih telah memesan di HELFINAJAYA <br> Admin akan segera memproses pesanan Anda
    </p>
    
    <?php if($order): ?>
    <div style="background: var(--pink-soft); padding: 30px; border-radius: 30px; margin: 25px 0; text-align: left; border: 2px solid var(--pink-blush);">
        <div style="display: flex; justify-content: space-between; margin-bottom: 15px; align-items: center;">
            <span style="font-weight: 700; color: var(--dark);">ID Pesanan:</span>
            <span style="font-family: monospace; font-size: 1.3rem; font-weight: 800; color: var(--primary); background: white; padding: 8px 25px; border-radius: 50px;">
                <?= htmlspecialchars($order['order_id']) ?>
            </span>
        </div>
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <span style="font-weight: 700; color: var(--dark);">Status:</span>
            <span class="badge badge-pending" style="font-size: 0.9rem; padding: 10px 25px;">Menunggu Konfirmasi</span>
        </div>
    </div>
    <?php endif; ?>
    
    <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap; margin-top: 30px;">
        <a href="?page=orders" class="btn btn-primary" style="padding: 16px 35px;">
            <i class="fas fa-history"></i> Lihat Riwayat Pesanan
        </a>
        <a href="?page=menu" class="btn btn-outline" style="padding: 16px 35px;">
            <i class="fas fa-bars"></i> Pesan Lagi
        </a>
    </div>
    
    <div style="margin-top: 35px; padding: 20px; background: linear-gradient(145deg, #e8f5e9, #c8e6c9); border-radius: 30px;">
        <a href="<?= sendWaNotification($order, ADMIN_WA_NUMBER) ?>" target="_blank" class="btn btn-success" style="background: #25d366; color: white; border: none; padding: 15px 30px;">
            <i class="fab fa-whatsapp"></i> Kirim Ulang Notifikasi ke Admin
        </a>
        <p style="margin-top: 15px; color: #2e7d32; font-size: 0.9rem;">
            <i class="fas fa-check-circle"></i> Notifikasi telah dikirim ke nomor 0877-3195-1640
        </p>
    </div>
</div>