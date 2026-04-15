<?php if(!$_SESSION['admin_logged_in']): ?>
    <?php header("Location: ?page=login"); ?>
<?php else: ?>
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-truck"></i> Manajemen Pesanan
    </h1>
</div>

<div style="display: flex; gap: 15px; margin-bottom: 30px; flex-wrap: wrap;">
    <a href="?page=admin_orders&filter=pending" class="category-btn <?= ($_GET['filter'] ?? '') == 'pending' ? 'active' : '' ?>">
        <i class="fas fa-clock"></i> Pending
    </a>
    <a href="?page=admin_orders&filter=processed" class="category-btn <?= ($_GET['filter'] ?? '') == 'processed' ? 'active' : '' ?>">
        <i class="fas fa-spinner"></i> Diproses
    </a>
    <a href="?page=admin_orders&filter=completed" class="category-btn <?= ($_GET['filter'] ?? '') == 'completed' ? 'active' : '' ?>">
        <i class="fas fa-check"></i> Selesai
    </a>
    <a href="?page=admin_orders&filter=cancelled" class="category-btn <?= ($_GET['filter'] ?? '') == 'cancelled' ? 'active' : '' ?>">
        <i class="fas fa-times"></i> Dibatalkan
    </a>
    <a href="?page=admin_orders" class="category-btn <?= !isset($_GET['filter']) ? 'active' : '' ?>">
        <i class="fas fa-list"></i> Semua
    </a>
</div>

<?php 
$filter = $_GET['filter'] ?? '';
$filtered_orders = $order_history;

if($filter) {
    $filtered_orders = array_filter($order_history, function($order) use ($filter) {
        return $order['status'] == $filter;
    });
}

// Urutkan dari yang terbaru
$filtered_orders = array_reverse($filtered_orders);
?>

<?php if(empty($filtered_orders)): ?>
    <div class="empty-state">
        <i class="fas fa-truck"></i>
        <h3>Tidak Ada Pesanan</h3>
        <p>Belum ada pesanan dengan status ini</p>
    </div>
<?php else: ?>
    <?php foreach($filtered_orders as $order): ?>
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
            <div style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
                <form method="post" style="display: inline-block;">
                    <input type="hidden" name="order_id" value="<?= htmlspecialchars($order['order_id']) ?>">
                    <select name="status" class="form-control" style="width: auto; display: inline-block; padding: 10px 20px; border-radius: 50px; background: var(--pink-soft); border: 2px solid var(--pink-blush); font-weight: 600;" onchange="this.form.submit()">
                        <option value="pending" <?= $order['status'] == 'pending' ? 'selected' : '' ?>>⏳ Menunggu</option>
                        <option value="processed" <?= $order['status'] == 'processed' ? 'selected' : '' ?>>🔄 Diproses</option>
                        <option value="completed" <?= $order['status'] == 'completed' ? 'selected' : '' ?>>✅ Selesai</option>
                        <option value="cancelled" <?= $order['status'] == 'cancelled' ? 'selected' : '' ?>>❌ Dibatalkan</option>
                    </select>
                    <input type="hidden" name="update_order_status" value="1">
                </form>
                
                <a href="https://wa.me/62<?= substr($order['customer']['hp'], 1) ?>?text=Halo%20<?= urlencode($order['customer']['nama']) ?>%2C%0A%0AKami%20dari%20HELFINAJAYA%2C%0APesanan%20Anda%20dengan%20ID%20*<?= urlencode($order['order_id']) ?>*%20sedang%20dalam%20status%20*<?= urlencode($order['status']) ?>*.%0A%0ATerima%20kasih%20telah%20memesan%20di%20HELFINAJAYA%20🌸%0A%0A🙏%20HELFINAJAYA%20-%20Jajanan%20Online" 
                   target="_blank" class="btn btn-success btn-sm">
                    <i class="fab fa-whatsapp"></i> Hubungi Pelanggan
                </a>
                
                <a href="<?= sendWaNotification($order, ADMIN_WA_NUMBER) ?>" target="_blank" class="btn btn-info btn-sm">
                    <i class="fas fa-bell"></i> Kirim Notifikasi Ulang
                </a>
            </div>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 20px;">
            <div style="background: var(--pink-soft); padding: 20px; border-radius: 20px;">
                <h4 style="font-size: 1.1rem; margin-bottom: 15px; color: var(--primary); display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-user"></i> Data Pelanggan
                </h4>
                <p><strong>Nama:</strong> <?= htmlspecialchars($order['customer']['nama']) ?></p>
                <p><strong>No. HP:</strong> <?= htmlspecialchars($order['customer']['hp']) ?></p>
                <p><strong>Alamat:</strong> <?= htmlspecialchars($order['customer']['alamat']) ?></p>
            </div>
            <div style="background: var(--pink-soft); padding: 20px; border-radius: 20px;">
                <h4 style="font-size: 1.1rem; margin-bottom: 15px; color: var(--primary); display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-credit-card"></i> Pembayaran
                </h4>
                <p><strong>Metode:</strong> <?= ucfirst($order['metode_pembayaran'] ?? 'Tunai') ?></p>
                <p><strong>Total:</strong> <?= formatRupiah($order['total']) ?></p>
                <?php if(!empty($order['catatan'])): ?>
                <p><strong>Catatan:</strong> <?= htmlspecialchars($order['catatan']) ?></p>
                <?php endif; ?>
            </div>
        </div>
        
        <h4 style="font-size: 1.1rem; margin-bottom: 15px; color: var(--primary); display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-shopping-bag"></i> Detail Pesanan
        </h4>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Menu</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($order['items'] as $item): ?>
                    <tr>
                        <td style="font-weight: 600;"><?= htmlspecialchars($item['nama']) ?></td>
                        <td><?= formatRupiah($item['harga']) ?></td>
                        <td><?= $item['qty'] ?></td>
                        <td style="font-weight: 700; color: var(--primary);"><?= formatRupiah($item['subtotal']) ?></td>
                        <td><?= htmlspecialchars($item['catatan'] ?? '-') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div style="margin-top: 20px; text-align: right;">
            <small style="color: var(--gray);">
                <i class="fas fa-clock"></i> Pesanan dibuat: <?= date('d/m/Y H:i:s', strtotime($order['tanggal'])) ?>
            </small>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>
<?php endif; ?>