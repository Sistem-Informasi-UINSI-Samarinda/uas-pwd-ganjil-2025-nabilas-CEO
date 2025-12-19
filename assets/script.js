// Keranjang belanja
let cart = [];

// Load cart dari localStorage
function loadCart() {
    const savedCart = localStorage.getItem('cart');
    if (savedCart) {
        cart = JSON.parse(savedCart);
        updateCartCount();
    }
}

// Save cart ke localStorage
function saveCart() {
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount();
}

// Update jumlah item di cart badge
function updateCartCount() {
    const count = cart.reduce((total, item) => total + item.quantity, 0);
    document.querySelector('.cart-count').textContent = count;
}

// Tambah produk ke keranjang
function addToCart(product) {
    const existingItem = cart.find(item => item.id === product.id);
    
    if (existingItem) {
        if (existingItem.quantity < product.stok) {
            existingItem.quantity++;
            showNotification('Produk berhasil ditambahkan ke keranjang', 'success');
        } else {
            showNotification('Stok tidak mencukupi', 'error');
            return;
        }
    } else {
        cart.push({
            id: product.id,
            nama: product.nama,
            harga: product.harga,
            stok: product.stok,
            quantity: 1
        });
        showNotification('Produk berhasil ditambahkan ke keranjang', 'success');
    }
    
    saveCart();
}

// Tampilkan modal keranjang
function showCart() {
    const modal = document.getElementById('cartModal');
    const cartItems = document.getElementById('cartItems');
    
    if (cart.length === 0) {
        cartItems.innerHTML = '<p style="text-align: center; padding: 20px;">Keranjang belanja kosong</p>';
        document.getElementById('cartTotal').textContent = 'Rp 0';
    } else {
        let html = '';
        let total = 0;
        
        cart.forEach(item => {
            const subtotal = item.harga * item.quantity;
            total += subtotal;
            
            html += `
                <div class="cart-item">
                    <div class="cart-item-info">
                        <h4>${item.nama}</h4>
                        <p>${formatRupiah(item.harga)} x ${item.quantity}</p>
                        <p><strong>${formatRupiah(subtotal)}</strong></p>
                    </div>
                    <div class="cart-item-controls">
                        <button class="qty-btn" onclick="decreaseQty(${item.id})">-</button>
                        <span>${item.quantity}</span>
                        <button class="qty-btn" onclick="increaseQty(${item.id})">+</button>
                        <button class="btn btn-danger btn-sm" onclick="removeFromCart(${item.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;
        });
        
        cartItems.innerHTML = html;
        document.getElementById('cartTotal').textContent = formatRupiah(total);
    }
    
    modal.style.display = 'block';
}

// Tutup modal keranjang
function closeCart() {
    document.getElementById('cartModal').style.display = 'none';
}

// Tambah quantity
function increaseQty(productId) {
    const item = cart.find(i => i.id === productId);
    if (item && item.quantity < item.stok) {
        item.quantity++;
        saveCart();
        showCart();
    } else {
        showNotification('Stok tidak mencukupi', 'error');
    }
}

// Kurangi quantity
function decreaseQty(productId) {
    const item = cart.find(i => i.id === productId);
    if (item && item.quantity > 1) {
        item.quantity--;
        saveCart();
        showCart();
    }
}

// Hapus item dari keranjang
function removeFromCart(productId) {
    cart = cart.filter(item => item.id !== productId);
    saveCart();
    showCart();
    showNotification('Produk dihapus dari keranjang', 'success');
}

// Tampilkan modal checkout
function showCheckout() {
    if (cart.length === 0) {
        showNotification('Keranjang belanja kosong', 'error');
        return;
    }
    
    closeCart();
    const modal = document.getElementById('checkoutModal');
    const summary = document.getElementById('checkoutSummary');
    
    let html = '<h3>Ringkasan Pesanan:</h3>';
    let total = 0;
    
    cart.forEach(item => {
        const subtotal = item.harga * item.quantity;
        total += subtotal;
        html += `<p>${item.nama} (${item.quantity}x) - ${formatRupiah(subtotal)}</p>`;
    });
    
    summary.innerHTML = html;
    document.getElementById('checkoutTotal').textContent = formatRupiah(total);
    modal.style.display = 'block';
}

// Tutup modal checkout
function closeCheckout() {
    document.getElementById('checkoutModal').style.display = 'none';
    document.getElementById('checkoutForm').reset();
}

// Submit pesanan
function submitOrder() {
    const form = document.getElementById('checkoutForm');
    const nama = form.nama_pembeli.value.trim();
    const hp = form.no_hp.value.trim();
    
    if (!nama || !hp) {
        showNotification('Mohon lengkapi data pembeli', 'error');
        return;
    }
    
    const total = cart.reduce((sum, item) => sum + (item.harga * item.quantity), 0);
    
    // Kirim data ke server
    const formData = new FormData();
    formData.append('nama_pembeli', nama);
    formData.append('no_hp', hp);
    formData.append('total', total);
    formData.append('items', JSON.stringify(cart));
    
    fetch('process_order.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Pesanan berhasil diproses!', 'success');
            cart = [];
            saveCart();
            closeCheckout();
            
            // Tampilkan informasi pesanan
            setTimeout(() => {
                alert(`Terima kasih ${nama}!\n\nPesanan Anda telah diterima.\nTotal: ${formatRupiah(total)}\n\nSilakan lakukan pembayaran dan hubungi kami di WhatsApp untuk konfirmasi.`);
                location.reload();
            }, 1000);
        } else {
            showNotification(data.message || 'Terjadi kesalahan', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Terjadi kesalahan saat memproses pesanan', 'error');
    });
}

// Format rupiah
function formatRupiah(angka) {
    return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

// Tampilkan notifikasi
function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 25px;
        background: ${type === 'success' ? '#4caf50' : '#f44336'};
        color: white;
        border-radius: 5px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 10000;
        animation: slideInRight 0.3s ease-out;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease-in';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// CSS untuk animasi notifikasi
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Close modal saat klik di luar
window.onclick = function(event) {
    const cartModal = document.getElementById('cartModal');
    const checkoutModal = document.getElementById('checkoutModal');
    
    if (event.target === cartModal) {
        closeCart();
    }
    if (event.target === checkoutModal) {
        closeCheckout();
    }
}

// Load cart saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    loadCart();
});