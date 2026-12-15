<?php
require_once __DIR__ . '/config/database.php';

$flash = get_flash();

$penggunaList = [];
$resPengguna = $conn->query("SELECT id_pengguna, nama, email FROM pengguna ORDER BY id_pengguna ASC");
if ($resPengguna) {
    while ($row = $resPengguna->fetch_assoc()) {
        $penggunaList[] = $row;
    }
}

$produkList = [];
$resProduk = $conn->query("SELECT id_produk, nama_produk, harga, stok FROM produk ORDER BY id_produk ASC");
if ($resProduk) {
    while ($row = $resProduk->fetch_assoc()) {
        $produkList[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMASET — Sistem Manajemen Multi-Tabel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1">SIMASET — Sistem Manajemen Multi-Tabel</span>
        </div>
    </nav>

    <div class="container mb-5">
        <div class="row g-4">
            <!-- TABEL PENGGUNA -->
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <h5 class="mb-0 text-primary fw-bold">Data Pengguna</h5>
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPengguna">
                            + Tambah Pengguna
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="8%">ID</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th width="20%" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($penggunaList)): ?>
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-3">Tidak ada data...</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($penggunaList as $u): ?>
                                            <tr>
                                                <td><?= (int)$u['id_pengguna'] ?></td>
                                                <td><?= e($u['nama']) ?></td>
                                                <td><?= e($u['email']) ?></td>
                                                <td class="text-center">
                                                    <a href="update_pengguna.php?id=<?= (int)$u['id_pengguna'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                                    <button type="button" class="btn btn-danger btn-sm btn-hapus"
                                                        data-url="delete.php?table=pengguna&id=<?= (int)$u['id_pengguna'] ?>"
                                                        data-nama="<?= e($u['nama']) ?>">
                                                        Hapus
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TABEL PRODUK -->
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <h5 class="mb-0 text-success fw-bold">Data Produk</h5>
                        <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahProduk">
                            + Tambah Produk
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="8%">ID</th>
                                        <th>Nama Produk</th>
                                        <th>Harga</th>
                                        <th>Stok</th>
                                        <th width="20%" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($produkList)): ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-3">Tidak ada data...</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($produkList as $p): ?>
                                            <tr>
                                                <td><?= (int)$p['id_produk'] ?></td>
                                                <td><?= e($p['nama_produk']) ?></td>
                                                <td>Rp <?= number_format((int)$p['harga'], 0, ',', '.') ?></td>
                                                <td><?= number_format((int)$p['stok'], 0, ',', '.') ?></td>
                                                <td class="text-center">
                                                    <a href="update_produk.php?id=<?= (int)$p['id_produk'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                                    <button type="button" class="btn btn-danger btn-sm btn-hapus"
                                                        data-url="delete.php?table=produk&id=<?= (int)$p['id_produk'] ?>"
                                                        data-nama="<?= e($p['nama_produk']) ?>">
                                                        Hapus
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH PENGGUNA -->
    <div class="modal fade" id="modalTambahPengguna" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="proses_pengguna.php" method="POST">
                    <input type="hidden" name="aksi" value="create">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">Tambah Pengguna</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nama_pengguna" class="form-label">Nama</label>
                            <input type="text" id="nama_pengguna" name="nama" class="form-control" required maxlength="100">
                        </div>
                        <div class="mb-3">
                            <label for="email_pengguna" class="form-label">Email</label>
                            <input type="email" id="email_pengguna" name="email" class="form-control" required maxlength="100">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH PRODUK -->
    <div class="modal fade" id="modalTambahProduk" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="proses_produk.php" method="POST">
                    <input type="hidden" name="aksi" value="create">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">Tambah Produk</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nama_produk" class="form-label">Nama Produk</label>
                            <input type="text" id="nama_produk" name="nama_produk" class="form-control" required maxlength="100">
                        </div>
                        <div class="mb-3">
                            <label for="harga_produk" class="form-label">Harga</label>
                            <input type="number" id="harga_produk" name="harga" class="form-control" required min="0" step="1">
                        </div>
                        <div class="mb-3">
                            <label for="stok_produk" class="form-label">Stok</label>
                            <input type="number" id="stok_produk" name="stok" class="form-control" required min="0" step="1">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        <?php if ($flash): ?>
        Swal.fire({
            icon: <?= json_encode($flash['icon']) ?>,
            title: <?= json_encode($flash['title']) ?>,
            text: <?= json_encode($flash['text']) ?>
        });
        <?php endif; ?>

        document.querySelectorAll('.btn-hapus').forEach((btn) => {
            btn.addEventListener('click', () => {
                const url = btn.dataset.url;
                const nama = btn.dataset.nama;

                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: `Data "${nama}" akan dihapus.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = url;
                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                        Swal.fire('Gagal Menghapus!', 'Penghapusan data dibatalkan.', 'error');
                    }
                });
            });
        });
    </script>
</body>
</html>
