<?php
include "../config/koneksi.php";
include "../includes/header.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    if (!isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] = 1;
    } else {<?php
session_start();
require_once "../config/koneksi.php";
require_once "../includes/header.php";

/* =========================
   TAMBAH PRODUK KE CART
   ========================= */
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    if (!isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] = 1;
    } else {
        $_SESSION['cart'][$id]++;
    }

    // Hindari double insert saat refresh
    header("Location: cart.php");
    exit;
}
?>

<section class="produk">
    <div class="container">
        <h2>Keranjang Belanja</h2>

        <?php
        $total = 0;

        if (!empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $id => $qty) {

                $data = mysqli_query($conn, "SELECT * FROM produk WHERE id=$id");
                $p = mysqli_fetch_assoc($data);

                if (!$p) continue;

                $subtotal = $p['harga'] * $qty;
                $total += $subtotal;
        ?>
            <p>
                <?= htmlspecialchars($p['nama']); ?>
                (<?= $qty; ?>)
                - Rp <?= number_format($subtotal); ?>
            </p>
        <?php } ?>

            <hr>
            <h3>Total: Rp <?= number_format($total); ?></h3>

            <a href="checkout.php">
                <button>Checkout</button>
            </a>

        <?php } else { ?>
            <p>Keranjang masih kosong</p>
            <a href="products.php">← Kembali belanja</a>
        <?php } ?>
    </div>
</section>

<?php require_once "../includes/footer.php"; ?>

        $_SESSION['cart'][$id]++;
    }
}
?>

<h2>Keranjang Belanja</h2>

<?php
$total = 0;

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $id => $qty) {
        $data = mysqli_query($conn, "SELECT * FROM produk WHERE id=$id");
        $p = mysqli_fetch_assoc($data);

        $subtotal = $p['harga'] * $qty;
        $total += $subtotal;
?>
<p>
<?= $p['nama']; ?> (<?= $qty; ?>) - Rp <?= number_format($subtotal); ?>
</p>
<?php } ?>

<h3>Total: Rp <?= number_format($total); ?></h3>
<a href="checkout.php">Checkout</a>

<?php } else { ?>
<p>Keranjang masih kosong</p>
<?php } ?>

<?php include "../includes/footer.php"; ?>