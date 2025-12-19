<?php
require_once '../config/koneksi.php';

// Ambil semua produk
$query = "SELECT * FROM produk ORDER BY id DESC";
$result = mysqli_query($conn, $query);
$total_produk = mysqli_num_rows($result);

require_once '../includes/header.php';
?>

<section class="produk">
    <div class="container">
        <h2>Produk Bunga</h2>

        <!-- Tombol Tambah -->
        <div style="text-align:right; margin-bottom:15px;">
            <a href="tambahproduk.php">
                <button>+ Tambah Produk</button>
            </a>
        </div>

        <?php if ($total_produk == 0) { ?>
            <p style="text-align:center;">Produk belum tersedia.</p>
        <?php } else { ?>
            <div class="produk-list">
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <div class="produk-card">

                        <!-- FILE / GAMBAR PRODUK -->
                        <div class="produk-img">
                            <?php if (!empty($row['file'])) { ?>

                                <?php 
                                $ext = strtolower(pathinfo($row['file'], PATHINFO_EXTENSION));
                                ?>

                                <?php if ($ext === 'pdf') { ?>
                                    <a href="../assets/files/<?= $row['file']; ?>" target="_blank">
                                        📄 Lihat File PDF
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
                        <p>Harga: <strong>Rp <?= number_format($row['harga']); ?></strong></p>
                        <p>Stok: <?= $row['stok']; ?></p>

                        <button
                            onclick="addToCart(this)"
                            data-id="<?= $row['id']; ?>"
                            data-nama="<?= htmlspecialchars($row['nama']); ?>"
                            data-harga="<?= $row['harga']; ?>"
                        >
                            Tambah ke Keranjang
                        </button>

                        <!-- CRUD -->
                        <div style="margin-top:10px;">
                            <a href="editproduk.php?id=<?= $row['id']; ?>">
                                <button>Edit</button>
                            </a>
                            <a href="hapusproduk.php?id=<?= $row['id']; ?>"
                               onclick="return confirm('Yakin hapus produk?')">
                                <button>Hapus</button>
                            </a>
                        </div>

                    </div>

                <?php } ?>
            </div>
        <?php } ?>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
