</div>

<!-- Footer -->
<div class="footer">
    <p style="font-size: 1.1rem;">&copy; <?= date('Y') ?> HELFINAJAYA_Jajanan Online</p>
    <p style="margin-top: 10px; font-size: 0.95rem;">
        <i class="fas fa-phone" style="color: var(--primary);"></i> 0877-3195-1640 | 
        <i class="fab fa-whatsapp" style="color: #25d366;"></i> 0877-3195-1640 |
        <i class="fas fa-map-marker-alt" style="color: var(--primary);"></i> JL.Raya Dumajah Tanah Merah 
    </p>
    <p style="margin-top: 15px; font-size: 0.9rem; color: var(--gray);">
      
    </p>
</div>

<!-- Floating WhatsApp Button Permanent -->
<a href="https://wa.me/6287731951640?text=Halo%20HELFINAJAYA%2C%20saya%20ingin%20memesan" 
   target="_blank" class="wa-float" title="Chat via WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>

<!-- JavaScript -->
<script>
// Fungsi untuk edit menu
function editMenu(menu) {
    document.getElementById('menuId').value = menu.id;
    document.getElementById('menuNama').value = menu.nama;
    document.getElementById('menuDeskripsi').value = menu.deskripsi || '';
    document.getElementById('menuHarga').value = menu.harga;
    document.getElementById('menuKategori').value = menu.kategori;
    document.getElementById('menuStok').value = menu.stok || 0;
    document.getElementById('menuTersedia').checked = menu.tersedia || false;
    
    // Tampilkan gambar saat ini
    const currentImageDiv = document.getElementById('currentImage');
    currentImageDiv.innerHTML = `
        <div style="background: var(--pink-soft); padding: 15px; border-radius: 20px;">
            <strong style="color: var(--primary);">📸 Gambar Saat Ini:</strong><br>
            <img src="${menu.gambar}" alt="${menu.nama}" 
                 style="width: 120px; height: 120px; object-fit: cover; border-radius: 15px; margin-top: 10px; border: 4px solid var(--primary); box-shadow: 0 10px 25px rgba(255,133,162,0.3);">
        </div>
    `;
    
    // Ganti judul form
    document.getElementById('formTitle').textContent = 'Edit Menu';
    
    // Tampilkan tombol update, sembunyikan tombol add
    document.getElementById('submitAdd').style.display = 'none';
    document.getElementById('submitUpdate').style.display = 'block';
    document.getElementById('cancelEdit').style.display = 'block';
    
    // Scroll ke form
    document.getElementById('menuForm').scrollIntoView({ behavior: 'smooth' });
}

// Fungsi untuk batal edit
document.addEventListener('DOMContentLoaded', function() {
    const cancelBtn = document.getElementById('cancelEdit');
    if (cancelBtn) {
        cancelBtn.onclick = function() {
            resetForm();
        };
    }
});

function resetForm() {
    document.getElementById('menuId').value = '';
    document.getElementById('menuNama').value = '';
    document.getElementById('menuDeskripsi').value = '';
    document.getElementById('menuHarga').value = '';
    document.getElementById('menuKategori').value = '';
    document.getElementById('menuStok').value = '0';
    document.getElementById('menuTersedia').checked = true;
    document.getElementById('currentImage').innerHTML = '';
    document.getElementById('menuGambar').value = '';
    
    document.getElementById('formTitle').textContent = 'Tambah Menu';
    document.getElementById('submitAdd').style.display = 'block';
    document.getElementById('submitUpdate').style.display = 'none';
    document.getElementById('cancelEdit').style.display = 'none';
}

// Auto-hide flash message setelah 5 detik
document.addEventListener('DOMContentLoaded', function() {
    const flashMessage = document.querySelector('.flash-message');
    if (flashMessage) {
        setTimeout(function() {
            flashMessage.style.opacity = '0';
            flashMessage.style.transition = 'opacity 0.5s';
            setTimeout(function() {
                flashMessage.remove();
            }, 500);
        }, 5000);
    }
});

// Konfirmasi sebelum menghapus item dari cart
document.querySelectorAll('button[name="remove_from_cart"]').forEach(btn => {
    btn.addEventListener('click', function(e) {
        if (!confirm('Hapus item ini dari keranjang?')) {
            e.preventDefault();
        }
    });
});

// Validasi form checkout
document.addEventListener('DOMContentLoaded', function() {
    const checkoutForm = document.querySelector('form[action*="process_checkout"]');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function(e) {
            const hp = this.querySelector('input[name="hp"]');
            if (hp) {
                const hpValue = hp.value.replace(/\D/g, '');
                if (hpValue.length < 10 || hpValue.length > 13) {
                    e.preventDefault();
                    alert('❌ Nomor WhatsApp harus 10-13 digit');
                }
            }
        });
    }
});

// Preview gambar sebelum upload
document.getElementById('menuGambar')?.addEventListener('change', function(e) {
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const currentImageDiv = document.getElementById('currentImage');
            currentImageDiv.innerHTML = `
                <div style="background: var(--pink-soft); padding: 15px; border-radius: 20px;">
                    <strong style="color: var(--primary);">✨ Preview Gambar Baru:</strong><br>
                    <img src="${e.target.result}" alt="Preview" 
                         style="width: 120px; height: 120px; object-fit: cover; border-radius: 15px; margin-top: 10px; border: 4px solid var(--primary); box-shadow: 0 10px 25px rgba(255,133,162,0.3);">
                </div>
            `;
        };
        reader.readAsDataURL(this.files[0]);
    }
});

// Reset form setelah submit
document.getElementById('menuForm')?.addEventListener('submit', function() {
    setTimeout(resetForm, 500);
});

// Animasi untuk flash message
document.querySelectorAll('.flash-close').forEach(btn => {
    btn.addEventListener('click', function() {
        this.parentElement.style.opacity = '0';
        setTimeout(() => this.parentElement.remove(), 300);
    });
});
</script>

</body>
</html>