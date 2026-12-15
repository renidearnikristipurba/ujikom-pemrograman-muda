# Dokumentasi Teknis & Pengujian — SIMASET

## 1. Spesifikasi Data & Penyimpanan
- **Kunci `LocalStorage`**:
  - `simaset_pengguna`: array objek `[{ id, nama, email }]`
  - `simaset_produk`: array objek `[{ id, nama, harga, stok }]`
- **Aturan Validasi**:
  - Semua kolom wajib diisi (tidak kosong).
  - Kolom `email` wajib sesuai format email valid.
  - Kolom `harga` dan `stok` wajib bernilai angka `>= 0`.

## 2. Ringkasan 25 Skenario Pengujian
1. Halaman terbuka saat `LocalStorage` kosong dan menampilkan pesan *"Tidak ada data..."*.
2. Tambah pengguna dengan data valid -> tersimpan & muncul notifikasi **Berhasil**.
3. Tambah pengguna dengan nama/email kosong -> gagal & muncul notifikasi **Gagal!**.
4. Tambah pengguna dengan format email tidak valid -> gagal & muncul notifikasi **Gagal!**.
5. Batal/tutup modal tambah pengguna -> data tidak bertambah.
6. Refresh halaman (`F5`) -> data pengguna tetap tampil dari `LocalStorage`.
7. Edit pengguna dengan data valid -> data terbarui & muncul notifikasi **Berhasil**.
8. Edit pengguna dengan field kosong -> gagal & data lama tetap utuh.
9. Edit pengguna dengan email tidak valid -> gagal & data lama tetap utuh.
10. Batal edit pengguna -> perubahan tidak disimpan.
11. Klik hapus pengguna -> muncul dialog konfirmasi SweetAlert2.
12. Konfirmasi hapus pengguna (**Ya, Hapus!**) -> data terhapus & muncul **Terhapus!**.
13. Batalkan hapus pengguna (**Batal**) -> data tetap ada & muncul **Gagal Menghapus!**.
14. Tambah produk dengan data valid (`harga >= 0`, `stok >= 0`) -> tersimpan & muncul **Berhasil**.
15. Tambah produk dengan field kosong -> gagal & muncul **Gagal!**.
16. Tambah produk dengan harga/stok negatif (`< 0`) -> gagal & muncul **Gagal!**.
17. Batal/tutup modal tambah produk -> data tidak bertambah.
18. Refresh halaman (`F5`) -> data produk tetap tampil dari `LocalStorage`.
19. Edit produk dengan data valid -> data terbarui & muncul **Berhasil**.
20. Edit produk dengan field kosong -> gagal & data lama tetap utuh.
21. Edit produk dengan harga/stok negatif (`< 0`) -> gagal & data lama tetap utuh.
22. Batal edit produk -> perubahan tidak disimpan.
23. Klik hapus produk -> muncul dialog konfirmasi SweetAlert2.
24. Konfirmasi hapus produk (**Ya, Hapus!**) -> data terhapus & muncul **Terhapus!**.
25. Batalkan hapus produk (**Batal**) -> data tetap ada & muncul **Gagal Menghapus!**.
