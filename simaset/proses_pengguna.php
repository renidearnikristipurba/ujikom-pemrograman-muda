<?php
require_once __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    set_flash('error', 'Error', 'Metode permintaan tidak valid.');
    header('Location: index.php');
    exit;
}

$aksi  = $_POST['aksi'] ?? 'create';
$nama  = trim((string)($_POST['nama'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));

if ($nama === '' || $email === '') {
    set_flash('error', 'Gagal!', 'Nama dan email wajib diisi.');
    header('Location: index.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_flash('error', 'Gagal!', 'Format email tidak valid.');
    header('Location: index.php');
    exit;
}

if (mb_strlen($nama) > 100 || mb_strlen($email) > 100) {
    set_flash('error', 'Gagal!', 'Panjang input melebihi batas maksimal (100 karakter).');
    header('Location: index.php');
    exit;
}

if ($aksi === 'update') {
    $id = filter_input(INPUT_POST, 'id_pengguna', FILTER_VALIDATE_INT);
    if (!$id || $id <= 0) {
        set_flash('error', 'Gagal!', 'ID pengguna tidak valid.');
        header('Location: index.php');
        exit;
    }

    $stmt = $conn->prepare("UPDATE pengguna SET nama = ?, email = ? WHERE id_pengguna = ?");
    $stmt->bind_param('ssi', $nama, $email, $id);

    if ($stmt->execute()) {
        set_flash('success', 'Berhasil', 'Data pengguna berhasil diperbarui.');
    } else {
        $msg = $conn->errno === 1062 ? 'Email sudah digunakan oleh pengguna lain.' : 'Gagal memperbarui data pengguna.';
        set_flash('error', 'Gagal!', $msg);
    }
    $stmt->close();
    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare("INSERT INTO pengguna (nama, email) VALUES (?, ?)");
$stmt->bind_param('ss', $nama, $email);

if ($stmt->execute()) {
    set_flash('success', 'Berhasil', 'Data pengguna berhasil ditambahkan.');
} else {
    $msg = $conn->errno === 1062 ? 'Email sudah terdaftar.' : 'Gagal menyimpan data pengguna.';
    set_flash('error', 'Gagal!', $msg);
}
$stmt->close();
header('Location: index.php');
exit;
