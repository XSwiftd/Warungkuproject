<p align="center">
  <img src="public/images/warungku-logo.png" alt="Logo WarungKu" width="200">
</p>

<p align="center">
  <strong>Kasir, bon, dan stok untuk warung kelontong.</strong><br>
  Catat penjualan, pantau stok, kelola bon pelanggan, dan lihat laba dari satu aplikasi web.
</p>

<p align="center">
  <img alt="PHP 8.3+" src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white">
  <img alt="Laravel 13" src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white">
  <img alt="Bootstrap 5.3" src="https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white">
</p>

<p align="center">
  <img src="docs/preview.png" alt="Tampilan halaman depan WarungKu" width="100%">
</p>

---

## Daftar isi

- [Apa itu WarungKu](#apa-itu-warungku)
- [Manfaat](#manfaat)
- [Fitur](#fitur)
- [Alur pemakaian](#alur-pemakaian)
- [Siapa yang cocok memakainya](#siapa-yang-cocok-memakainya)

---

## Apa itu WarungKu

WarungKu adalah aplikasi web untuk pemilik warung kelontong dan toko sembako. Tempat mencatat jualan, bon, dan stok, supaya kamu tidak perlu membuka buku tulis dan kalkulator setiap kali ada yang belanja.

Ada tiga pekerjaan harian yang paling sering bikin repot:

1. Mencatat barang yang terjual, baik dibayar tunai maupun bon.
2. Menghitung sisa stok setelah jualan dan setelah kulakan.
3. Mengingat siapa yang masih punya bon dan berapa sisanya.

WarungKu menyimpan ketiganya di satu tempat. Buka lewat browser di HP atau komputer, tanpa memasang aplikasi tambahan. Setiap akun terhubung ke satu toko, dan data toko lain tidak bisa kamu lihat.

Pembayaran dicatat sebagai tunai atau bon, sesuai kebiasaan jualan di warung.

## Manfaat

| Kalau masih manual | Dengan WarungKu |
|---|---|
| Bon ditulis di buku, cicilan harus dihitung ulang setiap kali | Sisa bon dan riwayat cicilan tersimpan rapi |
| Stok dihitung satu per satu, kadang baru sadar barang habis | Stok berkurang otomatis setelah transaksi |
| Laba ditebak dari omzet dan harga kulakan yang berubah | Laba kotor dihitung dari harga beli saat barang terjual |
| Belanja kulakan mengandalkan ingatan | Rekomendasi barang dan jumlah belanja dari riwayat penjualan |
| Catatan toko tercampur dengan urusan lain | Data tiap toko terpisah di akunnya sendiri |

Yang kamu dapat setiap hari:

- Rekap jualan hari ini tanpa menghitung manual.
- Daftar bon yang belum lunas dan yang sudah lewat jatuh tempo.
- Peringatan barang yang stoknya habis atau menipis.
- Gambaran laba kotor per hari, minggu, atau bulan.
- Saran barang yang perlu dibeli sebelum belanja.

## Fitur

### Kasir yang merapikan stok

- Satu nota bisa berisi banyak barang.
- Pembayaran tunai atau bon. Kembalian dihitung otomatis.
- Jumlah yang melebihi stok ditolak sebelum transaksi tersimpan.
- Uang tunai yang kurang dari total belanja juga ditolak.
- Setiap nota punya nomor dan bisa dibuka lagi sebagai rincian.

### Bon yang tidak lupa ditagih

- Bon dari kasir tercatat otomatis. Bon lama bisa dimasukkan manual.
- Cicilan dan pelunasan tersimpan sebagai riwayat.
- Status bon jelas: belum dibayar, dicicil, atau lunas.
- Sisa bon berkurang setiap kali pembayaran masuk.
- Bon yang lewat jatuh tempo ditandai.

### Stok yang berhenti dihitung manual

- Catat barang masuk dari supplier, lengkap dengan harga beli, jumlah, dan tanggal.
- Harga beli produk bisa ikut diperbarui saat kulakan dicatat.
- Koreksi stok manual dengan alasan yang tersimpan.
- Riwayat mutasi mencatat stok sebelum dan sesudah perubahan.
- Barang dengan stok habis atau menipis muncul di daftar sendiri, lengkap dengan penanda di sidebar.

### Laporan untuk mengambil keputusan

- Laporan harian, mingguan, bulanan, atau rentang tanggal pilihan sendiri.
- Omzet tunai dan omzet bon dipisah.
- Modal dan laba kotor dihitung dari harga beli saat barang terjual.
- Cicilan bon yang masuk pada periode itu ikut terlihat.
- Lima produk terlaris beserta omzet dan labanya.

### Rekomendasi kulakan

- Analisis penjualan 7, 14, atau 30 hari terakhir.
- Perkiraan kapan stok habis berdasarkan rata-rata jual per hari.
- Jumlah belanja yang disarankan, lengkap dengan prioritas dan estimasi biaya.
- Filter berdasarkan kategori, prioritas, atau nama barang.
- Pintasan ke form barang masuk dengan produk dan jumlah yang sudah terisi.

### Akun dan data toko

- Daftar sekali untuk membuat data toko sekaligus akun pemilik.
- Login memakai username, bukan email.
- Lupa password bisa diatasi dengan pertanyaan keamanan.
- Data kategori, produk, transaksi, dan bon dipisah per toko.

## Alur pemakaian

1. **Daftarkan toko.** Isi nama pemilik, nama toko, username, dan password.
2. **Masukkan barang.** Catat harga beli, harga jual, stok awal, dan batas stok minimum.
3. **Mulai jualan.** Pilih barang di kasir, lalu tentukan tunai atau bon.
4. **Urus bon.** Catat cicilan dan lihat siapa yang belum lunas.
5. **Cek laporan dan rencanakan kulakan.** Lihat laba, barang terlaris, dan saran belanja berikutnya.

## Siapa yang cocok memakainya

- Pemilik warung kelontong yang menjual kebutuhan harian.
- Toko sembako yang melayani bon pelanggan.
- Satu pemilik yang mengelola barang, kasir, dan tagihan sendiri.
- Pemilik yang ingin tahu laba kotor tanpa menghitung ulang setiap malam.

WarungKu dibuat untuk pekerjaan seperti itu: satu toko, satu pengelola, dan catatan yang bisa dicek kapan saja.

---

Kalau repo ini berguna, beri bintang supaya lebih banyak pemilik warung menemukannya.
