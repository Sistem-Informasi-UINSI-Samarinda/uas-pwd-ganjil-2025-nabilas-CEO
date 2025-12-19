<?php
require_once '../config/koneksi.php';
$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM produk WHERE id=$id");
$p = mysqli_fetch_assoc($data);

require_once '../includes/header.php';
?>

<section class="produk">
    <div class="container">
        <h2>Edit Produk</h2>

        <form action="prosesproduk.php" method="post">
            <input type="hidden" name="id" value="<?= $p['id']; ?>">

            <input type="text" name="nama" value="<?= $p['nama']; ?>" required>
            <input type="number" name="harga" value="<?= $p['harga']; ?>" required>
            <input type="number" name="stok" value="<?= $p['stok']; ?>" required>

            <button type="submit" name="update">Update</button>
        </form>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
