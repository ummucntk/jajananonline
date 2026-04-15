<?php
session_start();
require_once 'config.php';
require_once 'functions.php';

/* ===== HANDLER FORM ===== */

// 1. TAMBAH MENU BARU
if (isset($_POST['add_menu'])) {
    if (!$_SESSION['admin_logged_in']) {
        header("Location: ?page=login");
        exit;
    }
    $new_id = getNextId($_SESSION['menu']);
    
    // Upload gambar
    $gambar_path = 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=500&q=80'; // default
    
    if (isset($_FILES['gambar_file']) && $_FILES['gambar_file']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['gambar_file']['name'], PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            if (!is_dir('uploads')) mkdir('uploads', 0755, true);
            $filename = 'uploads/menu_' . $new_id . '_' . time() . '.' . $ext;
            
            if (move_uploaded_file($_FILES['gambar_file']['tmp_name'], $filename)) {
                $gambar_path = $filename;
            }
        }
    }
    
    $_SESSION['menu'][] = [
        'id' => $new_id,
        'nama' => sanitizeInput($_POST['nama']),
        'harga' => (int)$_POST['harga'],
        'gambar' => $gambar_path,
        'kategori' => $_POST['kategori'],
        'deskripsi' => sanitizeInput($_POST['deskripsi'] ?? ''),
        'stok' => (int)($_POST['stok'] ?? 0),
        'tersedia' => isset($_POST['tersedia']) ? true : false
    ];
    
    $_SESSION['flash_message'] = [
        'type' => 'success',
        'text' => 'Menu berhasil ditambahkan!'
    ];
    
    header("Location: ?page=admin");
    exit;
}

// 2. UPDATE MENU
if (isset($_POST['update_menu'])) {
    if (!$_SESSION['admin_logged_in']) {
        header("Location: ?page=login");
        exit;
    }
    $id = (int)$_POST['id'];
    
    foreach ($_SESSION['menu'] as $key => $item) {
        if ($item['id'] == $id) {
            $_SESSION['menu'][$key]['nama'] = sanitizeInput($_POST['nama']);
            $_SESSION['menu'][$key]['harga'] = (int)$_POST['harga'];
            $_SESSION['menu'][$key]['kategori'] = $_POST['kategori'];
            $_SESSION['menu'][$key]['deskripsi'] = sanitizeInput($_POST['deskripsi'] ?? '');
            $_SESSION['menu'][$key]['stok'] = (int)($_POST['stok'] ?? 0);
            $_SESSION['menu'][$key]['tersedia'] = isset($_POST['tersedia']) ? true : false;
            
            // Upload gambar baru jika ada
            if (isset($_FILES['gambar_file']) && $_FILES['gambar_file']['error'] == 0) {
                $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                $ext = strtolower(pathinfo($_FILES['gambar_file']['name'], PATHINFO_EXTENSION));
                
                if (in_array($ext, $allowed)) {
                    if (!is_dir('uploads')) mkdir('uploads', 0755, true);
                    $filename = 'uploads/menu_' . $id . '_' . time() . '.' . $ext;
                    
                    // Hapus gambar lama jika bukan default
                    if (file_exists($item['gambar']) && strpos($item['gambar'], 'uploads/') === 0) {
                        unlink($item['gambar']);
                    }
                    
                    if (move_uploaded_file($_FILES['gambar_file']['tmp_name'], $filename)) {
                        $_SESSION['menu'][$key]['gambar'] = $filename;
                    }
                }
            }
            
            break;
        }
    }
    
    $_SESSION['flash_message'] = [
        'type' => 'success',
        'text' => 'Menu berhasil diperbarui!'
    ];
    
    header("Location: ?page=admin");
    exit;
}

// 3. HAPUS MENU
if (isset($_POST['delete_menu'])) {
    if (!$_SESSION['admin_logged_in']) {
        header("Location: ?page=login");
        exit;
    }
    $id = (int)$_POST['id'];
    
    foreach ($_SESSION['menu'] as $key => $item) {
        if ($item['id'] == $id) {
            // Hapus file gambar jika bukan default
            if (file_exists($item['gambar']) && strpos($item['gambar'], 'uploads/') === 0) {
                unlink($item['gambar']);
            }
            unset($_SESSION['menu'][$key]);
            break;
        }
    }
    
    // Hapus juga dari cart jika ada
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['id'] == $id) {
                unset($_SESSION['cart'][$key]);
            }
        }
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    
    $_SESSION['menu'] = array_values($_SESSION['menu']);
    
    $_SESSION['flash_message'] = [
        'type' => 'success',
        'text' => 'Menu berhasil dihapus!'
    ];
    
    header("Location: ?page=admin");
    exit;
}

// 4. TAMBAH KE KERANJANG
if (isset($_POST['add_to_cart'])) {
    $id = (int)$_POST['id'];
    $qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;
    $qty = max(1, min($qty, 99)); // Batasi 1-99
    
    foreach ($menu as $item) {
        if ($item['id'] == $id) {
            if (!$item['tersedia'] || $item['stok'] < $qty) {
                $_SESSION['flash_message'] = [
                    'type' => 'error',
                    'text' => 'Maaf, stok tidak mencukupi!'
                ];
                break;
            }
            
            $found = false;
            
            // Cek apakah item sudah ada di cart
            if (isset($_SESSION['cart'])) {
                foreach ($_SESSION['cart'] as $key => $cartItem) {
                    if ($cartItem['id'] == $id) {
                        $new_qty = $cartItem['qty'] + $qty;
                        if ($new_qty <= $item['stok']) {
                            $_SESSION['cart'][$key]['qty'] = $new_qty;
                        } else {
                            $_SESSION['flash_message'] = [
                                'type' => 'error',
                                'text' => 'Jumlah melebihi stok yang tersedia!'
                            ];
                        }
                        $found = true;
                        break;
                    }
                }
            }
            
            // Jika belum ada, tambahkan baru
            if (!$found) {
                $_SESSION['cart'][] = [
                    'id' => $id,
                    'nama' => $item['nama'],
                    'harga' => $item['harga'],
                    'gambar' => $item['gambar'],
                    'qty' => $qty,
                    'catatan' => sanitizeInput($_POST['catatan'] ?? '')
                ];
            }
            
            break;
        }
    }
    
    $_SESSION['flash_message'] = [
        'type' => 'success',
        'text' => 'Menu berhasil ditambahkan ke keranjang!'
    ];
    
    // Redirect dengan parameter
    $redirectParams = '?page=' . ($_POST['from_page'] ?? 'menu');
    
    if (!empty($_POST['search_query'])) {
        $redirectParams .= '&search=' . urlencode($_POST['search_query']);
    }
    
    if (!empty($_POST['category_query']) && $_POST['category_query'] != 'all') {
        $redirectParams .= '&category=' . urlencode($_POST['category_query']);
    }
    
    header("Location: " . $redirectParams);
    exit;
}

// 5. UPDATE KERANJANG
if (isset($_POST['update_cart'])) {
    $valid = true;
    
    foreach ($_POST['qty'] as $key => $value) {
        $qty = (int)$value;
        $item_id = $_SESSION['cart'][$key]['id'] ?? 0;
        
        // Cek stok
        foreach ($menu as $menu_item) {
            if ($menu_item['id'] == $item_id) {
                if ($qty > $menu_item['stok']) {
                    $valid = false;
                    $_SESSION['flash_message'] = [
                        'type' => 'error',
                        'text' => 'Jumlah pesanan melebihi stok untuk ' . $menu_item['nama']
                    ];
                    break 2;
                }
                break;
            }
        }
        
        if ($qty <= 0) {
            unset($_SESSION['cart'][$key]);
        } else {
            $_SESSION['cart'][$key]['qty'] = $qty;
        }
    }
    
    if ($valid) {
        $_SESSION['flash_message'] = [
            'type' => 'success',
            'text' => 'Keranjang berhasil diperbarui!'
        ];
    }
    
    $_SESSION['cart'] = array_values($_SESSION['cart'] ?? []);
    header("Location: ?page=cart");
    exit;
}

// 6. KOSONGKAN KERANJANG
if (isset($_GET['clear_cart'])) {
    $_SESSION['cart'] = [];
    $_SESSION['flash_message'] = [
        'type' => 'success',
        'text' => 'Keranjang berhasil dikosongkan!'
    ];
    header("Location: ?page=cart");
    exit;
}

// 7. HAPUS ITEM DARI KERANJANG
if (isset($_POST['remove_from_cart'])) {
    $key = (int)$_POST['key'];
    
    if (isset($_SESSION['cart'][$key])) {
        unset($_SESSION['cart'][$key]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
        
        $_SESSION['flash_message'] = [
            'type' => 'success',
            'text' => 'Item berhasil dihapus dari keranjang!'
        ];
    }
    
    header("Location: ?page=cart");
    exit;
}

// 8. PROSES CHECKOUT (DENGAN NOTIFIKASI WHATSAPP)
if (isset($_POST['process_checkout'])) {
    if (empty($_SESSION['cart'])) {
        header("Location: ?page=cart");
        exit;
    }
    
    // Validasi input
    $nama = sanitizeInput($_POST['nama'] ?? '');
    $hp = sanitizeInput($_POST['hp'] ?? '');
    $alamat = sanitizeInput($_POST['alamat'] ?? '');
    $metode_pembayaran = $_POST['metode_pembayaran'] ?? 'tunai';
    
    if (empty($nama) || empty($hp) || empty($alamat)) {
        $_SESSION['flash_message'] = [
            'type' => 'error',
            'text' => 'Semua data harus diisi!'
        ];
        header("Location: ?page=checkout");
        exit;
    }
    
    // Hitung total
    $total = 0;
    $items = [];
    $order_valid = true;
    
    foreach ($_SESSION['cart'] as $cart_item) {
        // Cek stok lagi sebelum checkout
        foreach ($menu as $menu_item) {
            if ($menu_item['id'] == $cart_item['id']) {
                if ($menu_item['stok'] < $cart_item['qty']) {
                    $order_valid = false;
                    $_SESSION['flash_message'] = [
                        'type' => 'error',
                        'text' => 'Stok ' . $menu_item['nama'] . ' tidak mencukupi!'
                    ];
                    break 2;
                }
                break;
            }
        }
        
        $subtotal = $cart_item['harga'] * $cart_item['qty'];
        $total += $subtotal;
        
        $items[] = [
            'id' => $cart_item['id'],
            'nama' => $cart_item['nama'],
            'harga' => $cart_item['harga'],
            'qty' => $cart_item['qty'],
            'subtotal' => $subtotal,
            'catatan' => $cart_item['catatan'] ?? ''
        ];
    }
    
    if ($order_valid) {
        // Kurangi stok
        foreach ($_SESSION['cart'] as $cart_item) {
            foreach ($_SESSION['menu'] as $key => $menu_item) {
                if ($menu_item['id'] == $cart_item['id']) {
                    $_SESSION['menu'][$key]['stok'] -= $cart_item['qty'];
                    break;
                }
            }
        }
        
        // Buat order
        $order = [
            'order_id' => generateOrderId(),
            'tanggal' => date('Y-m-d H:i:s'),
            'customer' => [
                'nama' => $nama,
                'hp' => $hp,
                'alamat' => $alamat
            ],
            'items' => $items,
            'total' => $total,
            'metode_pembayaran' => $metode_pembayaran,
            'status' => 'pending',
            'catatan' => sanitizeInput($_POST['catatan'] ?? '')
        ];
        
        $_SESSION['order_history'][] = $order;
        
        // Kirim notifikasi WhatsApp ke admin
        $wa_url = sendWaNotification($order, ADMIN_WA_NUMBER);
        
        // Kosongkan keranjang
        $_SESSION['cart'] = [];
        
        $_SESSION['flash_message'] = [
            'type' => 'success',
            'text' => 'Pesanan berhasil dibuat! Notifikasi telah dikirim ke admin.'
        ];
        
        $_SESSION['last_order'] = $order['order_id'];
        $_SESSION['last_wa_url'] = $wa_url;
        
        header("Location: ?page=order_success&order_id=" . urlencode($order['order_id']));
        exit;
    }
    
    header("Location: ?page=checkout");
    exit;
}

// 9. UPDATE STATUS PESANAN (Admin)
if (isset($_POST['update_order_status']) && isset($_GET['page']) && $_GET['page'] == 'admin_orders') {
    if (!$_SESSION['admin_logged_in']) {
        header("Location: ?page=login");
        exit;
    }
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];
    
    foreach ($_SESSION['order_history'] as $key => $order) {
        if ($order['order_id'] == $order_id) {
            $_SESSION['order_history'][$key]['status'] = $new_status;
            break;
        }
    }
    
    $_SESSION['flash_message'] = [
        'type' => 'success',
        'text' => 'Status pesanan berhasil diperbarui!'
    ];
    
    header("Location: ?page=admin_orders");
    exit;
}

// 10. LOGIN HANDLER
if (isset($_POST['login'])) {
    $username = sanitizeInput($_POST['username']);
    $password = sanitizeInput($_POST['password']);
    
    if ($username === ADMIN_USERNAME && $password === ADMIN_PASSWORD) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['flash_message'] = [
            'type' => 'success',
            'text' => 'Login berhasil! Selamat datang Admin.'
        ];
        header("Location: ?page=admin");
        exit;
    } else {
        $_SESSION['flash_message'] = [
            'type' => 'error',
            'text' => 'Username atau password salah!'
        ];
        header("Location: ?page=login");
        exit;
    }
}

if (isset($_GET['logout'])) {
    $_SESSION['admin_logged_in'] = false;
    $_SESSION['flash_message'] = [
        'type' => 'success',
        'text' => 'Logout berhasil!'
    ];
    header("Location: ?page=menu");
    exit;
}

/* ===== FILTER MENU BERDASARKAN KATEGORI ===== */
$activeCategory = $_GET['category'] ?? 'all';
$filteredMenu = $menu;

// Filter hanya menu yang tersedia
$filteredMenu = array_filter($filteredMenu, function($item) {
    return $item['tersedia'] === true;
});

if ($activeCategory != 'all') {
    $filteredMenu = array_filter($filteredMenu, function($item) use ($activeCategory) {
        return $item['kategori'] == $activeCategory;
    });
}

/* ===== FITUR PENCARIAN ===== */
$searchQuery = $_GET['search'] ?? '';
if ($searchQuery !== '') {
    $filteredMenu = array_filter($filteredMenu, function($item) use ($searchQuery) {
        return stripos($item['nama'], $searchQuery) !== false || 
               stripos($item['deskripsi'] ?? '', $searchQuery) !== false;
    });
}

/* ===== GET HALAMAN AKTIF ===== */
$page = $_GET['page'] ?? 'menu';

// Proteksi halaman admin
if (in_array($page, ['admin', 'admin_orders']) && !$_SESSION['admin_logged_in']) {
    $page = 'login';
}

// Tampilkan flash message
$flash_message = $_SESSION['flash_message'] ?? null;
unset($_SESSION['flash_message']);

// Ambil URL WhatsApp untuk notifikasi
$last_wa_url = $_SESSION['last_wa_url'] ?? null;
unset($_SESSION['last_wa_url']);

// Include header
require_once 'header.php';

// Load page content
$pageFile = $page . '.php';
if (file_exists($pageFile) && $page != 'header' && $page != 'footer' && $page != 'config' && $page != 'functions') {
    require_once $pageFile;
} else if ($page == 'menu' || $page == 'minuman') {
    require_once 'menu.php';
} else {
    require_once 'menu.php';
}

// Include footer
require_once 'footer.php';
?>