<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-history"></i> Riwayat Pesanan
    </h1>
</div>

<?php if(empty($order_history)): ?>
    <div class="empty-state">
        <i class="fas fa-history"></i>
        <h3>Belum Ada Riwayat Pesanan</h3>
        <p>Anda belum melakukan pemesanan apapun</p>
        <a href="?page=menu" class="btn btn-primary" style="margin-top: 25px;">
            <i class="fas fa-bars"></i> Mulai Pesan
        </a>
    </div>
<?php else: ?>
    <?php 
    // Urutkan dari yang terbaru
    $sorted_orders = array_reverse($order_history);
    ?>
    
    <?php foreach($sorted_orders as $order): ?>
    <div class="order-card">
        <div class="order-header">
            <div>
                <span class="order-id">
                    <i class="fas fa-receipt"></i> <?= htmlspecialchars($order['order_id']) ?>
                </span>
                <div class="order-date">
                    <i class="fas fa-calendar"></i> <?= date('d/m/Y H:i', strtotime($order['tanggal'])) ?>
                </div>
            </div>
            <div>
                <?php
                $status_class = '';
                $status_text = '';
                switch($order['status']) {
                    case 'pending':
                        $status_class = 'badge-pending';
                        $status_text = '⏳ Menunggu Konfirmasi';
                        break;
                    case 'processed':
                        $status_class = 'badge-processed';
                        $status_text = '🔄 Diproses';
                        break;
                    case 'completed':
                        $status_class = 'badge-completed';
                        $status_text = '✅ Selesai';
                        break;
                    case 'cancelled':
                        $status_class = 'badge-cancelled';
                        $status_text = '❌ Dibatalkan';
                        break;
                    default:
                        $status_class = 'badge-pending';
                        $status_text = '⏳ Menunggu';
                }
                ?>
                <span class="badge <?= $status_class ?>" style="font-size: 0.85rem;">
                    <?= $status_text ?>
                </span>
            </div>
        </div>
        
        <div class="order-items">
            <?php foreach($order['items'] as $item): ?>
            <div class="order-item">
                <div>
                    <span style="font-weight: 700;"><?= htmlspecialchars($item['nama']) ?></span>
                    <span style="color: var(--gray);"> (<?= $item['qty'] ?>x)</span>
                    <?php if(!empty($item['catatan'])): ?>
                    <div style="font-size: 0.85rem; color: var(--primary); margin-top: 5px;">
                        <i class="fas fa-sticky-note"></i> <?= htmlspecialchars($item['catatan']) ?>
                    </div>
                    <?php endif; ?>
                </div>
                <div style="font-weight: 700; color: var(--primary);">
                    <?= formatRupiah($item['subtotal']) ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px; flex-wrap: wrap; gap: 15px;">
            <div style="background: var(--pink-soft); padding: 10px 20px; border-radius: 50px;">
                <span style="color: var(--gray);">💳 Pembayaran: </span>
                <span style="font-weight: 700; text-transform: capitalize;"><?= $order['metode_pembayaran'] ?? 'Tunai' ?></span>
            </div>
            <div class="order-total">
                🧾 Total: <?= formatRupiah($order['total']) ?>
            </div>
        </div>
        
        <!-- Tombol QRIS -->
        <div style="margin-top: 20px; text-align: center;">
            <button class="btn btn-qris" onclick="openQRISModal('<?= $order['order_id'] ?>', <?= $order['total'] ?>)" style="background: linear-gradient(135deg, #00A86B 0%, #1B8C4E 100%); color: white; border: none; padding: 12px 30px; border-radius: 50px; font-weight: 700; cursor: pointer; transition: transform 0.2s;">
                <i class="fas fa-qrcode"></i> Bayar dengan QRIS
            </button>
        </div>
        <?php if(!empty($order['customer'])): ?>
        <div style="margin-top: 20px; padding-top: 20px; border-top: 2px dashed var(--pink-blush); font-size: 0.95rem; background: var(--pink-soft); padding: 15px 25px; border-radius: 50px;">
            <i class="fas fa-user" style="color: var(--primary);"></i> <?= htmlspecialchars($order['customer']['nama']) ?> |
            <i class="fas fa-phone" style="color: var(--primary);"></i> <?= htmlspecialchars($order['customer']['hp']) ?> |
            <i class="fas fa-map-marker-alt" style="color: var(--primary);"></i> <?= htmlspecialchars($order['customer']['alamat']) ?>
        </div>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
<?php endif; ?>

<!-- Modal QRIS -->
<div id="qrisModal" class="qris-modal" style="display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.7);">
    <div class="qris-modal-content" style="background-color: white; margin: 10% auto; padding: 30px; border-radius: 20px; width: 90%; max-width: 400px; text-align: center; position: relative;">
        <span class="close-qris" onclick="closeQRISModal()" style="position: absolute; right: 20px; top: 15px; font-size: 28px; font-weight: bold; cursor: pointer; color: #999;">&times;</span>
        <h2 style="color: #00A86B; margin-bottom: 20px;">
            <i class="fas fa-qrcode"></i> Scan QRIS
        </h2>
        <div id="qrisAmount" style="font-size: 24px; font-weight: bold; color: #333; margin-bottom: 15px;">
            Rp 0
        </div>
        <div id="qrisOrderId" style="color: #666; margin-bottom: 20px; font-size: 14px;">
            Order: -
        </div>
        
        <!-- QRIS IMAGE - UBAH INI SESUAI LOKASI GAMBAR ANDA -->
        <img id="qrisImage" 
             src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=087731951649" 
             alt="QRIS Dana 087731951649" 
             style="width: 100%; max-width: 250px; margin: 20px auto; display: block; border-radius: 10px;">
        
        <p style="color: #666; margin-top: 15px; font-size: 14px;">
            <i class="fas fa-phone-alt"></i> No. Dana: <strong>0877-3195-1649</strong>
        </p>
        <p style="color: #999; font-size: 12px; margin-top: 20px;">
            Scan QR code di atas menggunakan aplikasi DANA, OVO, GoPay, atau LinkAja
        </p>
        <button onclick="confirmPayment()" style="background: #00A86B; color: white; border: none; padding: 12px 30px; border-radius: 50px; font-weight: 700; cursor: pointer; margin-top: 15px; width: 100%;">
            <i class="fas fa-check-circle"></i> Saya Sudah Bayar
        </button>
    </div>
</div>
<!-- Style untuk modal dan tombol QRIS -->
<style>
    .btn-qris:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,168,107,0.3);
    }
    
    .qris-modal {
        animation: fadeIn 0.3s ease;
    }
    
    .qris-modal-content {
        animation: slideDown 0.3s ease;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    @keyframes slideDown {
        from {
            transform: translateY(-50px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
    
    @media (max-width: 768px) {
        .qris-modal-content {
            margin: 30% auto !important;
            width: 95% !important;
            padding: 20px !important;
        }
    }
</style>

<!-- Script untuk QRIS -->
<script>
    let currentOrderId = '';
    let currentAmount = 0;
    
    function openQRISModal(orderId, amount) {
        currentOrderId = orderId;
        currentAmount = amount;
        
        document.getElementById('qrisOrderId').innerHTML = 'Order: ' + orderId;
        document.getElementById('qrisAmount').innerHTML = 'Rp ' + formatNumber(amount);
        document.getElementById('qrisModal').style.display = 'block';
        
        // Mencegah scroll body saat modal terbuka
        document.body.style.overflow = 'hidden';
    }
    
    function closeQRISModal() {
        document.getElementById('qrisModal').style.display = 'none';
        document.body.style.overflow = 'auto';
    }
    
    function formatNumber(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
    
    function confirmPayment() {
        // Konfirmasi pembayaran
        if(confirm('Apakah Anda sudah melakukan pembayaran sebesar Rp ' + formatNumber(currentAmount) + '?\n\nSetelah dikonfirmasi, pesanan akan segera diproses.')) {
            // Kirim notifikasi ke WhatsApp (opsional)
            let message = `*KONFIRMASI PEMBAYARAN QRIS*\n\nOrder ID: ${currentOrderId}\nTotal Bayar: Rp ${formatNumber(currentAmount)}\nMetode: QRIS Dana\n\nStatus: Menunggu konfirmasi admin`;
            
            // Bisa ditambahkan pengiriman ke WhatsApp admin
            // window.open(`https://wa.me/6287731951649?text=${encodeURIComponent(message)}`, '_blank');
            alert('Terima kasih! Pembayaran Anda akan segera dikonfirmasi oleh admin.\n\nSilakan kirimkan bukti pembayaran ke nomor 0877-3195-1649');
            
            // Tutup modal
            closeQRISModal();
            
            // Redirect ke halaman konfirmasi atau refresh
            // location.reload();
        }
    }
    
    // Tutup modal jika klik di luar modal
    window.onclick = function(event) {
        const modal = document.getElementById('qrisModal');
        if (event.target === modal) {
            closeQRISModal();
        }
    }
</script>