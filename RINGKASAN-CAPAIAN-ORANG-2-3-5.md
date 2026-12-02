# Ringkasan Capaian Orang 2, 3, dan 5

Proyek Menora — ringkasan fitur dan alur integrasi untuk dibagikan ke tim.

## Status singkat

- Modul Orang 2 menyediakan menu pelanggan melalui QR meja.
- Modul Orang 3 menyediakan keranjang, checkout, penyimpanan pesanan, dan halaman status/riwayat.
- Modul Orang 5 menyediakan pembayaran simulasi, status pembayaran, transaksi admin, laporan, dan ekspor CSV.
- Ketiga modul terhubung melalui session meja, nomor pesanan, tabel pesanan, dan tabel pembayaran.
- Pemeriksaan integrasi sejauh ini berdasarkan pembacaan kode. Tes otomatis dan alur manual belum dijalankan karena PHP/Artisan dilewati.

## Orang 2 — menu pelanggan dan QR meja

- Menu pelanggan diakses melalui `/menu/{qrToken}`; detail menu melalui `/menu/{qrToken}/item/{id}`.
- Token QR harus cocok dengan meja aktif.
- Saat halaman menu dibuka, `table_id` dan `qr_token` meja disimpan ke session.
- Halaman menu menampilkan daftar menu, pencarian, filter kategori, dan detail menu.
- Form detail menu mengirim `menu_item_id` dan `quantity` ke `POST /cart/add`. Harga dan nama menu tetap diambil oleh backend Orang 3 dari database.

## Orang 3 — keranjang, checkout, dan pesanan

- Keranjang memakai session `cart` berbentuk ID menu dan jumlah; harga tidak disimpan di session.
- Menambah menu, mengubah jumlah, menghapus menu, dan menampilkan subtotal/total tersedia melalui rute `/cart`.
- Jumlah per menu dibatasi 1–99. Menu yang tidak tersedia atau sudah terhapus ditandai dan memblokir checkout.
- Checkout memvalidasi ulang meja terhadap `table_id`, `qr_token`, dan status aktif; data harga dan nama dibaca kembali dari database.
- Saat checkout, pesanan, snapshot rincian menu, dan riwayat status awal disimpan dalam satu transaksi. Nomor pesanan menggunakan format `MNR-YYYYMMDD-XXXXXX`.
- Setelah pesanan tersimpan, keranjang dikosongkan dan nomor pesanan dimasukkan ke session `pesanan_saya`.
- Orang 3 tidak membuat baris pembayaran. Pelanggan diarahkan ke `/payment/{order_number}` untuk melanjutkan ke Orang 5.
- Detail/status pesanan (`/order/{orderNumber}`) hanya dapat dilihat jika nomor ada di session pengunjung; selain itu respons 404. Riwayat tersedia di `/orders`.
- Halaman status membaca status pembayaran dari tabel `payments` dan riwayat perubahan dari `status_histories`.

## Orang 5 — pembayaran, transaksi, dan laporan

- Halaman pembayaran tersedia di `/payment/{orderNumber}` dengan simulasi QRIS dan transfer bank.
- Pembayaran dibuat atau digunakan ulang saat pelanggan mengirim pembayaran; status `paid` menandai pembayaran berhasil.
- Setelah pembayaran berhasil, pesanan `pending` berubah menjadi `confirmed` dan riwayat status mencatat “Pembayaran berhasil”.
- Endpoint `/payment/{orderNumber}/status` menyediakan status pembayaran dalam JSON.
- Halaman transaksi admin menyediakan filter, ringkasan, paginasi, dan ekspor CSV.
- Laporan admin mendukung ringkasan harian/bulanan, menu terlaris, dan ekspor CSV.

## Alur integrasi

1. Pelanggan membuka menu dengan QR meja. Orang 2 menyimpan identitas meja di session.
2. Pelanggan mengirim menu ke `POST /cart/add`. Orang 3 membentuk keranjang dan menghitung nilai dari database.
3. Saat checkout, Orang 3 memvalidasi meja/menu kembali, menyimpan pesanan beserta snapshot dan riwayat awal, lalu mengarahkan pelanggan ke halaman pembayaran Orang 5.
4. Orang 5 memproses simulasi pembayaran. Jika berhasil, status pesanan menjadi `confirmed` dan status pembayaran menjadi `paid`.
5. Halaman status Orang 3 membaca hasil pembayaran dan riwayat tersebut. Halaman pembayaran juga memiliki tautan “Lihat status pesanan” untuk pesanan di session yang sama.

Rute ketiga modul dimuat dari `routes/web.php` melalui `customer.php`, `payments.php`, dan `orders.php`. Pemeriksaan statis tidak menemukan bentrok path rute.

## Batas verifikasi

- Tes feature yang sudah ditulis belum dijalankan.
- Alur penuh browser/QR sampai pembayaran belum diuji manual.
- Karena itu, integrasi di atas menjelaskan koneksi yang terlihat di kode; belum menjadi klaim bahwa seluruh alur telah lulus runtime test.
- Pembayaran yang tersedia adalah simulasi, bukan pemrosesan uang sungguhan.

## Commit Orang 3 terkait

- `8b4a78c` — helper keranjang, tambah menu, dan halaman keranjang.
- `ea1696a` — ubah jumlah dan hapus menu.
- `fe69fde` — checkout dan validasi meja/keranjang.
- `6047c96` — simpan pesanan transaksional dan nomor unik.
- `412033d` — detail, status, dan riwayat pesanan.
- `a186904` — memulihkan file bersama yang sebelumnya terhapus dari branch.
- `8d54f51` — tautan dari halaman pembayaran ke status pesanan.

Status saat dokumen ini dibuat: branch lokal `Orang3Pesanan` berada satu commit di depan `origin/Orang3Pesanan`; commit `8d54f51` belum di-push.
