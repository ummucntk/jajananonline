<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-shopping-cart"></i> Keranjang Belanja
    </h1>
</div>

<?php if(empty($cart)): ?>
    <div class="empty-state">
        <i class="fas fa-shopping-cart"></i>
        <h3>Keranjang Belanja Kosong</h3>
        <p>Tambahkan beberapa item dari menu untuk melanjutkan</p>
        <a href="?page=menu" class="btn btn-primary" style="margin-top: 25px;">
            <i class="fas fa-bars"></i> Lihat Menu
        </a>
    </div>
<?php else: ?>
    <form method="post">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Menu</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Catatan</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total = 0; 
                    foreach($cart as $key => $item): 
                        $subtotal = $item['harga'] * $item['qty']; 
                        $total += $subtotal;
                        
                        // Cek stok
                        $stok_cukup = true;
                        foreach($menu as $menu_item) {
                            if($menu_item['id'] == $item['id']) {
                                $stok_cukup = $menu_item['stok'] >= $item['qty'];
                                break;
                            }
                        }
                    ?>
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 15px;">
                                <img src="<?= htmlspecialchars($item['gambar']) ?>" 
                                     alt="<?= htmlspecialchars($item['nama']) ?>" 
                                     style="width: 60px; height: 60px; object-fit: cover; border-radius: 15px; border: 2px solid var(--pink-blush);">
                                <div>
                                    <div style="font-weight: 700;"><?= htmlspecialchars($item['nama']) ?></div>
                                    <?php if(!$stok_cukup): ?>
                                        <span style="color: var(--danger); font-size: 0.8rem; background: #ffe6e6; padding: 4px 12px; border-radius: 50px; display: inline-block; margin-top: 5px;">
                                            <i class="fas fa-exclamation-triangle"></i> Stok tidak cukup
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td style="font-weight: 600;"><?= formatRupiah($item['harga']) ?></td>
                        <td>
                            <input type="number" name="qty[<?= $key ?>]" value="<?= $item['qty'] ?>" 
                                   min="1" max="99" class="form-control" style="width: 85px; text-align: center; border-radius: 50px;">
                        </td>
                        <td>
                            <?= htmlspecialchars($item['catatan'] ?? '-') ?>
                        </td>
                        <td style="font-weight: 700; color: var(--primary); font-size: 1.1rem;">
                            <?= formatRupiah($subtotal) ?>
                        </td>
                        <td>
                            <button type="submit" name="remove_from_cart" value="1" 
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus item ini dari keranjang?')">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                            <input type="hidden" name="key" value="<?= $key ?>">
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <tr style="background-color: var(--pink-soft);">
                        <td colspan="4" style="text-align: right; font-weight: 800; font-size: 1.2rem;">Total:</td>
                        <td style="font-size: 1.5rem; font-weight: 800; color: var(--primary);">
                            <?= formatRupiah($total) ?>
                        </td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div style="display: flex; gap: 18px; margin-top: 35px; flex-wrap: wrap; justify-content: center;">
            <button type="submit" name="update_cart" class="btn btn-warning">
                <i class="fas fa-sync-alt"></i> Update Keranjang
            </button>
            <a href="?clear_cart=true&page=cart" class="btn btn-danger" 
               onclick="return confirm('Yakin ingin mengosongkan keranjang?')">
                <i class="fas fa-trash"></i> Kosongkan Keranjang
            </a>
            <a href="?page=checkout" class="btn btn-success">
                <i class="fas fa-check-circle"></i> Lanjut ke Checkout
            </a>
            <a href="?page=menu" class="btn btn-outline">
                <i class="fas fa-arrow-left"></i> Lanjut Belanja
            </a>
        </div>
    </form>
<?php endif; ?>