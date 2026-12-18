PROJECT UAS REKAYASA WEB - PENJUALAN PRODUK

Folder ini berisi struktur dan file awal aplikasi Laravel untuk:
- Menampilkan daftar produk dari API.
- Menambahkan produk ke keranjang.
- Membuat transaksi penjualan.
- Menampilkan dan mencetak bukti transaksi.

CARA MEMASANG:
1. Ekstrak folder/ZIP ini.
2. Salin isi folder "uas rekayasa" ke project Laravel baru bernama "uas-rekayasa"
   atau salin folder-folder di dalamnya ke project Laravel yang sudah dibuat.
3. Buka terminal VS Code pada folder project Laravel.
4. Pastikan database sudah dibuat dan pengaturan DB di file .env sudah benar.
5. Jalankan:
   php artisan migrate
   php artisan db:seed
   php artisan optimize:clear
   php artisan serve
6. Buka http://127.0.0.1:8000

CATATAN PENTING:
- Jangan menimpa folder vendor, node_modules, .env, atau file bawaan Laravel.
- Buat backup sebelum mengganti routes/web.php atau routes/api.php.
- Nama dan harga contoh produk dapat diubah di database/seeders/ProductSeeder.php.
- Ganti tulisan "UAS_NAMA" pada tampilan dengan nama usaha/identitas aplikasi.
- Sistem ini mencetak bukti transaksi dari browser. Fitur upload bukti transfer bank
  belum dibuat karena perlu ditentukan apakah transaksi dibayar melalui transfer
  dan perlu menyimpan file gambar bukti transfer.
