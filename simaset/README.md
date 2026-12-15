# SIMASET — Sistem Manajemen Multi-Tabel

Aplikasi web manajemen data multi-tabel (**Data Pengguna** dan **Data Produk**) dengan operasi **CRUD** (Create, Read, Update, Delete), validasi input, notifikasi **SweetAlert2**, antarmuka **Bootstrap 5**, dan penyimpanan data persisten menggunakan **`LocalStorage`** (`simaset_pengguna` dan `simaset_produk`).

## Fitur Utama
- **Manajemen Data Pengguna**: Tambah, tampilkan, ubah, dan hapus data (`id`, `nama`, `email`) dengan validasi wajib isi dan format email.
- **Manajemen Data Produk**: Tambah, tampilkan, ubah, dan hapus data (`id`, `nama`, `harga`, `stok`) dengan validasi wajib isi dan nilai angka `>= 0`.
- **Notifikasi & Konfirmasi Interaktif**: Menggunakan SweetAlert2 untuk pop-up sukses, gagal validasi, konfirmasi hapus, dan pembatalan hapus.
- **Persistensi Data**: Data tersimpan otomatis di `LocalStorage` browser dalam format JSON.

## Cara Menjalankan
1. Unduh atau *clone* repositori ini.
2. Buka file `index.html` langsung di browser (Chrome, Edge, Firefox, dll.) — tidak memerlukan server lokal.
