<?php
require_once '../config/koneksi.php';

// Ambil semua produk yang masih tersedia
$query = "SELECT * FROM produk WHERE stok > 0 ORDER BY id DESC";
$result = mysqli_query($conn, $query);
$total_produk = mysqli_num_rows($result);

require_once '../includes/header.php';
?>

<!-- Produk -->
<section id="produk" class="produk">
    <div class="container">
        <h2>Produk Bunga</h2>

        <?php if ($total_produk == 0) { ?>
            <p style="text-align:center;">Produk belum tersedia.</p>
        <?php } else { ?>
            <div class="produk-list">
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <div class="produk-card">

                        <!-- GAMBAR / FILE PRODUK -->
                        <div class="produk-img">
                            <?php if (!empty($row['file'])) { ?>

                                <?php
                                $ext = strtolower(pathinfo($row['file'], PATHINFO_EXTENSION));
                                ?>

                                <?php if ($ext === 'pdf') { ?>
                                    <a href="../assets/files/<?= $row['file']; ?>" target="_blank">
                                        📄 Lihat Detail Produk
                                    </a>
                                <?php } else { ?>
                                    <img
                                        src="../assets/files/<?= $row['file']; ?>"
                                        alt="<?= htmlspecialchars($row['nama']); ?>"
                                        style="width:100%; height:200px; object-fit:cover;"
                                    >
                                <?php } ?>

                            <?php } else { ?>
                                <img
                                    src="../assets/files/default.png"
                                    alt="No Image"
                                    style="width:100%; height:200px; object-fit:cover;"
                                >
                            <?php } ?>
                        </div>

                        <h3><?= htmlspecialchars($row['nama']); ?></h3>

                        <p>
                            Harga:
                            <strong>Rp <?= number_format($row['harga']); ?></strong>
                        </p>

                        <p>
                            Stok tersedia: <?= $row['stok']; ?>
                        </p>

                        <button
                            onclick="addToCart(this)"
                            data-id="<?= $row['id']; ?>"
                            data-nama="<?= htmlspecialchars($row['nama']); ?>"
                            data-harga="<?= $row['harga']; ?>"
                        >
                            Tambah ke Keranjang
                        </button>

                    </div>

                <?php } ?>
            </div>
        <?php } ?>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
