<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-check-circle"></i> Checkout Pesanan
    </h1>
</div>

<?php if(empty($cart)): ?>
    <div class="empty-state">
        <i class="fas fa-shopping-bag"></i>
        <h3>Tidak Ada Pesanan</h3>
        <p>Keranjang belanja Anda kosong</p>
        <a href="?page=menu" class="btn btn-primary" style="margin-top: 25px;">
            <i class="fas fa-bars"></i> Kembali ke Menu
        </a>
    </div>
<?php else: ?>
    <?php
    $total = 0;
    foreach($cart as $item){
        $total += $item['harga'] * $item['qty'];
    }
    ?>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
        <!-- Form Checkout -->
        <div style="background: white; padding: 35px; border-radius: 40px; box-shadow: var(--box-shadow); border: 1px solid var(--pink-blush);">
            <h3 style="margin-bottom: 25px; color: var(--dark); font-size: 1.5rem; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-truck" style="color: var(--primary);"></i> Data Pengiriman
            </h3>
            
            <form method="post">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap <span style="color: var(--danger);">*</span></label>
                    <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Nomor WhatsApp <span style="color: var(--danger);">*</span></label>
                    <input type="tel" name="hp" class="form-control" 
                           placeholder="Contoh: 081234567890" required 
                           pattern="[0-9]{10,13}" title="Masukkan nomor telepon yang valid">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Alamat Lengkap <span style="color: var(--danger);">*</span></label>
                    <textarea name="alamat" class="form-control" rows="4" 
                              placeholder="Masukkan alamat lengkap untuk pengiriman" required></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Metode Pembayaran</label>
                    <select name="metode_pembayaran" class="form-control">
                        <option value="tunai">💰 Tunai (Bayar di Tempat)</option>
                        <option value="qris">📱 Dana</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Catatan Pesanan (Opsional)</label>
                    <textarea name="catatan" class="form-control" rows="3" 
                              placeholder="Contoh: Tidak pakai pedas, tambah saus, dll."></textarea>
                </div>
                
                <div style="display: flex; gap: 18px; margin-top: 35px;">
                    <a href="?page=cart" class="btn btn-outline" style="flex: 1;">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" name="process_checkout" class="btn btn-success" style="flex: 1;">
                        <i class="fas fa-check-circle"></i> Buat Pesanan
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Ringkasan Pesanan -->
        <div style="background: white; padding: 35px; border-radius: 40px; box-shadow: var(--box-shadow); border: 1px solid var(--pink-blush);">
            <h3 style="margin-bottom: 25px; color: var(--dark); font-size: 1.5rem; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-receipt" style="color: var(--primary);"></i> Ringkasan Pesanan
            </h3>
            
            <div style="margin-bottom: 25px;">
                <?php foreach($cart as $item): ?>
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 15px 0; border-bottom: 1px dashed var(--pink-blush);">
                    <div>
                        <div style="font-weight: 700; color: var(--dark);"><?= htmlspecialchars($item['nama']) ?></div>
                        <div style="font-size: 0.9rem; color: var(--gray);">
                            <?= $item['qty'] ?> x <?= formatRupiah($item['harga']) ?>
                        </div>
                        <?php if(!empty($item['catatan'])): ?>
                            <div style="font-size: 0.8rem; color: var(--primary); margin-top: 5px;">
                                <i class="fas fa-sticky-note"></i> <?= htmlspecialchars($item['catatan']) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div style="font-weight: 700; color: var(--primary); font-size: 1.2rem;">
                        <?= formatRupiah($item['harga'] * $item['qty']) ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div style="border-top: 3px solid var(--primary); padding-top: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; font-size: 1.4rem;">
                    <span style="font-weight: 800; color: var(--dark);">Total</span>
                    <span style="font-weight: 900; color: var(--primary);"><?= formatRupiah($total) ?></span>
                </div>
            </div>
            
            <div style="margin-top: 25px; padding: 20px; background: var(--pink-soft); border-radius: 20px; border: 1px solid var(--pink-blush);">
                <i class="fas fa-info-circle" style="color: var(--primary); margin-right: 10px;"></i>
                <small style="color: var(--dark);">Pesanan akan diproses setelah konfirmasi. Admin akan menerima notifikasi WhatsApp otomatis.</small>
            </div>
            
            <div style="margin-top: 20px; text-align: center; padding: 15px; background: linear-gradient(145deg, #e8f5e9, #c8e6c9); border-radius: 20px;">
                <i class="fab fa-whatsapp" style="color: #25d366; font-size: 1.2rem; margin-right: 8px;"></i>
                <span style="color: #2e7d32; font-weight: 600;">Notifikasi otomatis akan dikirim ke admin di 0877-3195-1640</span>
            </div>
        </div>
    </div>
<?php endif; ?>