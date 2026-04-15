<?php if(!$_SESSION['admin_logged_in']): ?>
    <?php header("Location: ?page=login"); ?>
<?php else: ?>
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-user-cog"></i> Panel Admin
    </h1>
</div>

<!-- Stats Cards -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 25px; margin-bottom: 40px;">
    <div style="background: white; padding: 25px; border-radius: 30px; box-shadow: var(--box-shadow); text-align: center; border: 1px solid var(--pink-blush);">
        <i class="fas fa-utensils" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 15px;"></i>
        <div style="font-size: 2.5rem; font-weight: 800; color: var(--dark);"><?= count($menu) ?></div>
        <div style="color: var(--gray); font-weight: 500;">Total Menu</div>
    </div>
    <div style="background: white; padding: 25px; border-radius: 30px; box-shadow: var(--box-shadow); text-align: center; border: 1px solid var(--pink-blush);">
        <i class="fas fa-shopping-cart" style="font-size: 2.5rem; color: var(--success); margin-bottom: 15px;"></i>
        <div style="font-size: 2.5rem; font-weight: 800; color: var(--dark);"><?= count($cart) ?></div>
        <div style="color: var(--gray); font-weight: 500;">Item di Keranjang</div>
    </div>
    <div style="background: white; padding: 25px; border-radius: 30px; box-shadow: var(--box-shadow); text-align: center; border: 1px solid var(--pink-blush);">
        <i class="fas fa-history" style="font-size: 2.5rem; color: var(--info); margin-bottom: 15px;"></i>
        <div style="font-size: 2.5rem; font-weight: 800; color: var(--dark);"><?= count($order_history) ?></div>
        <div style="color: var(--gray); font-weight: 500;">Total Pesanan</div>
    </div>
    <div style="background: white; padding: 25px; border-radius: 30px; box-shadow: var(--box-shadow); text-align: center; border: 1px solid var(--pink-blush);">
        <i class="fas fa-clock" style="font-size: 2.5rem; color: var(--warning); margin-bottom: 15px;"></i>
        <div style="font-size: 2.5rem; font-weight: 800; color: var(--dark);">
            <?php 
            $pending = array_filter($order_history, function($o) {
                return $o['status'] == 'pending';
            });
            echo count($pending);
            ?>
        </div>
        <div style="color: var(--gray); font-weight: 500;">Pesanan Pending</div>
    </div>
    <div style="background: white; padding: 25px; border-radius: 30px; box-shadow: var(--box-shadow); text-align: center; border: 1px solid var(--pink-blush);">
        <i class="fab fa-whatsapp" style="font-size: 2.5rem; color: #25d366; margin-bottom: 15px;"></i>
        <div style="font-size: 1.5rem; font-weight: 700; color: var(--dark);">0877-3195-1640</div>
        <div style="color: var(--gray); font-weight: 500;">Notifikasi Admin</div>
    </div>
</div>

<div class="admin-panel">
    <div>
        <h3 style="margin-bottom: 25px; color: var(--dark); font-size: 1.5rem; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-list" style="color: var(--primary);"></i> Daftar Menu
        </h3>
        
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($menu)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 50px;">
                            <i class="fas fa-utensils" style="font-size: 3rem; color: var(--gray);"></i>
                            <p style="margin-top: 15px; font-size: 1.1rem;">Belum ada menu</p>
                        </td>
                    </tr>
                    <?php else: ?>
                        <?php foreach($menu as $item): ?>
                        <tr>
                            <td>
                                <img src="<?= htmlspecialchars($item['gambar']) ?>" 
                                     alt="<?= htmlspecialchars($item['nama']) ?>" 
                                     style="width: 60px; height: 60px; object-fit: cover; border-radius: 15px; border: 3px solid var(--pink-blush);">
                            </td>
                            <td>
                                <div style="font-weight: 700;"><?= htmlspecialchars($item['nama']) ?></div>
                                <?php if(!empty($item['deskripsi'])): ?>
                                    <small style="color: var(--gray);"><?= htmlspecialchars($item['deskripsi']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td style="font-weight: 600;"><?= formatRupiah($item['harga']) ?></td>
                            <td>
                                <span class="card-category <?= $item['kategori'] ?>" style="font-size: 0.8rem;">
                                    <?= ucfirst($item['kategori']) ?>
                                </span>
                            </td>
                            <td>
                                <span style="font-weight: 700; <?= $item['stok'] <= 5 ? 'color: var(--danger);' : '' ?>">
                                    <?= (int)$item['stok'] ?>
                                </span>
                                <?php if(!$item['tersedia']): ?>
                                    <br><small style="color: var(--danger); background: #ffe6e6; padding: 3px 10px; border-radius: 50px;">Tidak tersedia</small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="display: flex; gap: 8px;">
                                    <button class="btn btn-info btn-sm" 
                                            onclick="editMenu(<?= htmlspecialchars(json_encode($item)) ?>)"
                                            style="border-radius: 50px;">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <form method="post" style="margin: 0;">
                                        <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                        <button type="submit" name="delete_menu" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin hapus menu <?= htmlspecialchars($item['nama']) ?>?')"
                                                style="border-radius: 50px;">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div>
        <h3 style="margin-bottom: 25px; color: var(--dark); font-size: 1.5rem; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-plus-circle" style="color: var(--primary);"></i> <span id="formTitle">Tambah Menu</span>
        </h3>
        
        <form id="menuForm" method="post" enctype="multipart/form-data" 
              style="background: white; padding: 30px; border-radius: 40px; box-shadow: var(--box-shadow); border: 1px solid var(--pink-blush);">
            <input type="hidden" name="id" id="menuId" value="">
            
            <div class="form-group">
                <label class="form-label">Nama Menu <span style="color: var(--danger);">*</span></label>
                <input type="text" name="nama" id="menuNama" class="form-control" 
                       placeholder="Contoh: Es Cendol Special" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" id="menuDeskripsi" class="form-control" 
                          placeholder="Deskripsi menu..." rows="2"></textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label">Harga <span style="color: var(--danger);">*</span></label>
                <input type="number" name="harga" id="menuHarga" class="form-control" 
                       placeholder="Contoh: 10000" required min="1000" step="500">
            </div>
            
            <div class="form-group">
                <label class="form-label">Kategori <span style="color: var(--danger);">*</span></label>
                <select name="kategori" id="menuKategori" class="form-control" required>
                    <option value="">Pilih Kategori</option>
                    <option value="makanan">🍚 Makanan</option>
                    <option value="minuman">🥤 Minuman</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" id="menuStok" class="form-control" 
                       value="0" min="0" max="999">
            </div>
            
            <div class="form-group">
                <label class="form-label" style="display: flex; align-items: center; gap: 10px;">
                    <input type="checkbox" name="tersedia" id="menuTersedia" value="1" checked style="width: 18px; height: 18px;">
                    Tersedia
                </label>
            </div>
            
            <div class="form-group">
                <label class="form-label">Gambar Menu</label>
                <input type="file" name="gambar_file" id="menuGambar" class="form-control" accept="image/*">
                <small style="color: var(--gray); display: block; margin-top: 8px;">
                    Kosongkan untuk menggunakan gambar default
                </small>
                <div id="currentImage" style="margin-top: 15px;"></div>
            </div>
            
            <div style="display: flex; gap: 15px; margin-top: 30px; flex-wrap: wrap;">
                <button type="submit" name="add_menu" id="submitAdd" class="btn btn-primary" style="flex: 1; border-radius: 50px;">
                    <i class="fas fa-save"></i> Tambah Menu
                </button>
                <button type="submit" name="update_menu" id="submitUpdate" class="btn btn-success" style="display: none; flex: 1; border-radius: 50px;">
                    <i class="fas fa-save"></i> Update Menu
                </button>
                <button type="button" id="cancelEdit" class="btn btn-outline" style="display: none; flex: 1; border-radius: 50px;">
                    <i class="fas fa-times"></i> Batal
                </button>
            </div>
        </form>
        
        <div style="margin-top: 30px; background: linear-gradient(145deg, #fff0f5, #ffe6ec); padding: 25px; border-radius: 30px; border: 2px dashed var(--primary-light);">
            <h4 style="display: flex; align-items: center; gap: 10px; color: var(--primary); margin-bottom: 15px;">
                <i class="fab fa-whatsapp"></i> Status Notifikasi WhatsApp
            </h4>
            <p style="margin-bottom: 10px;">
                <i class="fas fa-check-circle" style="color: #25d366;"></i> Notifikasi otomatis aktif ke nomor: 
                <strong style="background: white; padding: 8px 20px; border-radius: 50px; margin-left: 10px;">0877-3195-1640</strong>
            </p>
            <p style="color: var(--gray); font-size: 0.9rem;">
                Setiap ada pesanan baru, admin akan menerima notifikasi WhatsApp secara otomatis.
            </p>
        </div>
    </div>
</div>
<?php endif; ?>