<?php
require_once '../config/koneksi.php';

if (isset($_POST['tambah'])) {

    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga = (int)$_POST['harga'];
    $stok  = (int)$_POST['stok'];

    /* =========================
       VALIDASI FILE
       ========================= */
    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== 0) {
        die('File tidak ditemukan');
    }

    $fileName = $_FILES['file']['name'];
    $tmpFile  = $_FILES['file']['tmp_name'];
    $fileSize = $_FILES['file']['size'];

    $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        die('Format file tidak diizinkan');
    }

    if ($fileSize > 2 * 1024 * 1024) {
        die('Ukuran file maksimal 2MB');
    }

    /* =========================
       SIMPAN FILE
       ========================= */
    $newName = uniqid('produk_', true) . '.' . $ext;
    $folder  = '../assets/files/';

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    if (!move_uploaded_file($tmpFile, $folder . $newName)) {
        die('Upload file gagal');
    }

    /* =========================
       SIMPAN KE DATABASE
       ========================= */
    $query = "
        INSERT INTO produk (nama, harga, stok, file)
        VALUES ('$nama', $harga, $stok, '$newName')
    ";

    if (!mysqli_query($conn, $query)) {
        die('Gagal menyimpan ke database');
    }

    header("Location: products.php");
    exit;
}
