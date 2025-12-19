<?php
require_once '../includes/header.php';
?>

<section class="produk">
    <div class="container">
        <h2>Checkout</h2>

        <!-- Ringkasan Keranjang -->
        <div id="cart-summary"></div>

        <!-- Form Pembeli -->
        <form id="checkoutForm">
            <div class="form-group">
                <label>Nama Pembeli</label>
                <input type="text" id="nama_pembeli" required>
            </div>

            <div class="form-group">
                <label>No HP</label>
                <input type="text" id="no_hp" required>
            </div>

            <button type="submit">Proses Checkout</button>
        </form>
    </div>
</section>

<script>
/* =========================
   CART (LOCAL STORAGE)
   ========================= */
let cart = JSON.parse(localStorage.getItem('cart')) || [];

const cartSummary = document.getElementById('cart-summary');

function renderCart() {
    if (cart.length === 0) {
        cartSummary.innerHTML = '<p>Keranjang kosong</p>';
        return;
    }

    let html = '<div class="cart-summary"><ul>';
    let total = 0;

    cart.forEach(item => {
        let subtotal = item.harga * item.quantity;
        total += subtotal;

        html += `
            <li>
                ${item.nama} 
                (${item.quantity} x Rp ${item.harga.toLocaleString()})
                = <strong>Rp ${subtotal.toLocaleString()}</strong>
            </li>
        `;
    });

    html += `
        </ul>
        <hr>
        <p><strong>Total: Rp ${total.toLocaleString()}</strong></p>
        </div>
    `;

    cartSummary.innerHTML = html;
}

renderCart();

/* =========================
   SUBMIT CHECKOUT
   ========================= */
document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    e.preventDefault();

    if (cart.length === 0) {
        alert('Keranjang kosong');
        return;
    }

    const nama = document.getElementById('nama_pembeli').value;
    const hp   = document.getElementById('no_hp').value;

    let total = 0;
    cart.forEach(item => total += item.harga * item.quantity);

    fetch('checkout.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: new URLSearchParams({
            nama_pembeli: nama,
            no_hp: hp,
            total: total,
            items: JSON.stringify(cart)
        })
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);

        if (data.success) {
            localStorage.removeItem('cart');
            window.location.href = 'index.php';
        }
    })
    .catch(() => alert('Terjadi kesalahan'));
});
</script>

<?php require_once '../includes/footer.php'; ?>
