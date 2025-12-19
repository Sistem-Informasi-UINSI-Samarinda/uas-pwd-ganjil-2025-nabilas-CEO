<?php
include "../config/koneksi.php";
include "../includes/header.php";

// Cek ID
if (!isset($_GET['id'])) {
    echo "<p>Produk tidak ditemukan</p>";
    include "../includes/footer.php";
    exit;
}

$id = intval($_GET['id']);

// Ambil data produk
$query = mysqli_query($conn, "SELECT * FROM produk WHERE id = $id");
$p = mysqli_fetch_assoc($query);

// Jika produk tidak ada
if (!$p) {
    echo "<p>Produk tidak ditemukan</p>";
    include "../includes/footer.php";
    exit;
}
?>

<div class="product-detail"><h2>
    <img src="../uploads/<?= $p['c:\Users\MyBook Hype AMD\Downloads\bunga tulip.jpg']; ?>" alt="<?= $p['nama']; ?>">

    <h2><?= htmlspecialchars($p['nama']); ?></h2>

    <p class="price">
        Rp <?= number_format($p['harga']); ?>
    </p>

    <p class="description">
        <?= nl2br(htmlspecialchars($p['deskripsi'])); ?>
    </p>

    <a href="products.php" class="btn">← Kembali</a>
</div>

<?php include "../includes/footer.php"; ?>