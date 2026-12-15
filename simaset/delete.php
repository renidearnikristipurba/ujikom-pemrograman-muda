<?php
require_once __DIR__ . '/config/database.php';

$table = $_GET['table'] ?? '';
$id    = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!in_array($table, ['pengguna', 'produk'], true) || !$id || $id <= 0) {
    set_flash('error', 'Error', 'Akses tidak valid: parameter table atau id tidak lengkap.');
    header('Location: index.php');
    exit;
}

$pkColumn = $table === 'pengguna' ? 'id_pengguna' : 'id_produk';
$sql      = "DELETE FROM {$table} WHERE {$pkColumn} = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    set_flash('success', 'Terhapus!', 'Data berhasil dihapus dari database.');
} else {
    set_flash('error', 'Gagal Menghapus!', 'Data tidak ditemukan atau gagal dihapus.');
}

$stmt->close();
header('Location: index.php');
exit;
