<?php
require_once __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    set_flash('error', 'Error', 'Metode permintaan tidak valid.');
    header('Location: index.php');
    exit;
}

$aksi       = $_POST['aksi'] ?? 'create';
$namaProduk = trim((string)($_POST['nama_produk'] ?? ''));
$hargaRaw   = trim((string)($_POST['harga'] ?? ''));
$stokRaw    = trim((string)($_POST['stok'] ?? ''));

if ($namaProduk === '' || $hargaRaw === '' || $stokRaw === '') {
    set_flash('error', 'Gagal!', 'Nama produk, harga, dan stok wajib diisi.');
    header('Location: index.php');
    exit;
}

if (!preg_match('/^\d+$/', $hargaRaw) || !preg_match('/^\d+$/', $stokRaw)) {
    set_flash('error', 'Gagal!', 'Harga dan stok harus berupa angka bulat >= 0.');
    header('Location: index.php');
    exit;
}

$harga = (int)$hargaRaw;
$stok  = (int)$stokRaw;

if ($harga < 0 || $stok < 0) {
    set_flash('error', 'Gagal!', 'Harga dan stok tidak boleh negatif.');
    header('Location: index.php');
    exit;
}

if ($aksi === 'update') {
    $id = filter_input(INPUT_POST, 'id_produk', FILTER_VALIDATE_INT);
    if (!$id || $id <= 0) {
        set_flash('error', 'Gagal!', 'ID produk tidak valid.');
        header('Location: index.php');
        exit;
    }

    $stmt = $conn->prepare("UPDATE produk SET nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?");
    $stmt->bind_param('siii', $namaProduk, $harga, $stok, $id);

    if ($stmt->execute()) {
        set_flash('success', 'Berhasil', 'Data produk berhasil diperbarui.');
    } else {
        set_flash('error', 'Gagal!', 'Gagal memperbarui data produk.');
    }
    $stmt->close();
    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare("INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)");
$stmt->bind_param('sii', $namaProduk, $harga, $stok);

if ($stmt->execute()) {
    set_flash('success', 'Berhasil', 'Data produk berhasil ditambahkan.');
} else {
    set_flash('error', 'Gagal!', 'Gagal menyimpan data produk.');
}
$stmt->close();
header('Location: index.php');
exit;
