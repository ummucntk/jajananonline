<?php 


$pageTitle = ($page == 'minuman') ? 'Daftar Minuman' : 'Daftar Menu';
$pageIcon = ($page == 'minuman') ? 'fas fa-glass-martini-alt' : 'fas fa-bars';
$defaultCategory = ($page == 'minuman') ? 'minuman' : 'all';
$activeCategory = $_GET['category'] ?? $defaultCategory;
?>

<div class="page-header">
    <h1 class="page-title">
        <i class="<?= $pageIcon ?>"></i> <?= $pageTitle ?>
    </h1>
    
    <!-- Info Hasil Pencarian -->
    <?php if($searchQuery !== ''): ?>
    <div class="search-info">
        <div class="search-results">
            <i class="fas fa-search"></i>
            <?php if(empty($filteredMenu)): ?>
                Tidak ditemukan menu dengan kata kunci "<strong><?= htmlspecialchars($searchQuery) ?></strong>"
            <?php else: ?>
                Menampilkan <?= count($filteredMenu) ?> hasil untuk "<strong><?= htmlspecialchars($searchQuery) ?></strong>"
            <?php endif; ?>
        </div>
        <a href="?page=<?= urlencode($page) ?>" class="clear-search-btn">
            <i class="fas fa-times"></i> Hapus Pencarian
        </a>
    </div>
    <?php endif; ?>
    
    <div class="category-filter">
        <?php if($page == 'menu'): ?>
            <a href="?page=menu&category=all<?= $searchQuery !== '' ? '&search=' . urlencode($searchQuery) : '' ?>" 
               class="category-btn <?= $activeCategory == 'all' ? 'active' : '' ?>">
                <i class="fas fa-utensils"></i> Semua
            </a>
        <?php endif; ?>
        <a href="?page=<?= urlencode($page) ?>&category=makanan<?= $searchQuery !== '' ? '&search=' . urlencode($searchQuery) : '' ?>" 
           class="category-btn <?= $activeCategory == 'makanan' ? 'active' : '' ?>">
            <i class="fas fa-hamburger"></i> Makanan
        </a>
        <a href="?page=<?= urlencode($page) ?>&category=minuman<?= $searchQuery !== '' ? '&search=' . urlencode($searchQuery) : '' ?>" 
           class="category-btn <?= $activeCategory == 'minuman' ? 'active' : '' ?>">
            <i class="fas fa-glass-martini-alt"></i> Minuman
        </a>
    </div>
</div>

<?php if(empty($filteredMenu)): ?>
    <div class="empty-state">
        <i class="fas fa-search"></i>
        <h3>Menu Tidak Ditemukan</h3>
        <p>Tidak ada menu dalam kategori ini</p>
        <a href="?page=<?= urlencode($page) ?>" class="btn btn-primary" style="margin-top: 25px;">
            <i class="fas fa-sync-alt"></i> Reset Filter
        </a>
    </div>
<?php else: ?>
    <div class="grid">
        <?php foreach($filteredMenu as $item): ?>
        <div class="card">
            <div class="card-img-container">
                <img src="<?= htmlspecialchars($item['gambar']) ?>" 
                     alt="<?= htmlspecialchars($item['nama']) ?>" 
                     class="card-img"
                     loading="lazy">
                <?php if(!$item['tersedia'] || $item['stok'] <= 0): ?>
                    <div class="card-out-of-stock">
                        <i class="fas fa-times-circle"></i> Habis
                    </div>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <span class="card-category <?= $item['kategori'] ?>">
                    <?= ucfirst($item['kategori']) ?>
                </span>
                <h3 class="card-title"><?= htmlspecialchars($item['nama']) ?></h3>
                <?php if(!empty($item['deskripsi'])): ?>
                <p class="card-description"><?= htmlspecialchars($item['deskripsi']) ?></p>
                <?php endif; ?>
                <div class="card-price"><?= formatRupiah($item['harga']) ?></div>
                <div class="card-stock">
                    <i class="fas fa-box"></i> Stok: <?= (int)$item['stok'] ?>
                </div>
                
                <?php if($item['tersedia'] && $item['stok'] > 0): ?>
                <form method="post" style="margin-top: auto;">
                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                    <input type="hidden" name="from_page" value="<?= htmlspecialchars($page) ?>">
                    <input type="hidden" name="search_query" value="<?= htmlspecialchars($searchQuery) ?>">
                    <input type="hidden" name="category_query" value="<?= htmlspecialchars($activeCategory) ?>">
                    <div style="display: flex; gap: 8px; margin-bottom: 12px;">
                        <input type="number" name="qty" value="1" min="1" max="<?= $item['stok'] ?>" 
                               class="form-control" style="width: 85px; text-align: center; border-radius: 50px;">
                        <input type="text" name="catatan" placeholder="Catatan (opsional)" 
                               class="form-control" style="flex: 1; border-radius: 50px;">
                    </div>
                    <button type="submit" name="add_to_cart" class="btn btn-primary btn-block">
                        <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                    </button>
                </form>
                <?php else: ?>
                <button class="btn btn-block" disabled style="background: #ffe0e0; color: #999;">
                    <i class="fas fa-times-circle"></i> Stok Habis
                </button>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>