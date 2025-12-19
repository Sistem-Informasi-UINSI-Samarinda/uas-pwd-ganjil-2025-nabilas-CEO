<?php
include "../config/koneksi.php";
include "../includes/header.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
}
?>

<h2>Tentang Kami</h2>
<p>Toko bunga online terpercaya.</p>
<p>Kami menyediakan berbagai jenis bunga yang sangat cantik dan segar untuk berbagai acara.</p>

<? include "../includes/footer.php"; ?>