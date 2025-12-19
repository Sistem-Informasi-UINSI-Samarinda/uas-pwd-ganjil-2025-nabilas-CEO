<?php require_once '../includes/header.php'; ?>

<section class="produk">
    <div class="container">
        <h2>Tambah Produk</h2>

        <form 
            action="prosesproduk.php" 
            method="post" 
            enctype="multipart/form-data"
        >
            <input type="text" name="nama" placeholder="Nama Produk" required>
            <input type="number" name="harga" placeholder="Harga" required>
            <input type="number" name="stok" placeholder="Stok" required>

            <input 
                type="file" 
                name="file" 
                accept=".jpg,.jpeg,.png,.pdf"
                required
            >

            <button type="submit" name="tambah">Simpan</button>
        </form>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
