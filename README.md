# Cozy Cafe • Menu dan agenda

Halaman kedai menggabungkan menu pilihan, acara mendatang, dan kabar operasional. Buka Menu untuk mengurutkan harga atau Acara untuk menyaring berdasarkan kategori. Konten berasal dari SQLite.

![Cozy Cafe • Menu dan agenda pada desktop](docs/desktop.png)

[Lihat tampilan ponsel](docs/mobile.png)

Tujuh menu, dua acara dan satu pengumuman memakai ilustrasi SVG baru. Jadwal acara dihitung relatif terhadap hari seeding.

## Demo lokal

Diuji dengan Laravel 13, PHP 8.4, Composer dan SQLite. Jika konfigurasi dan database demo sudah tersedia, langsung jalankan server dari direktori proyek.

```sh
php artisan serve --host=127.0.0.1 --port=8514
```

[Buka demo](http://127.0.0.1:8514/). Halaman publik terbuka tanpa akun. Admin melalui `/login-admin` dengan pengguna `demo` dan nilai `P5_DEMO_PASSWORD` dari .env lokal.

## Persiapan salinan baru

Untuk salinan baru tanpa .env dan tanpa database, aktifkan ekstensi PHP pdo_sqlite. Buat .env khusus lokal dengan pengaturan berikut. Ganti lokasi SQLite dengan jalur absolut ke berkas di folder database proyek dan gunakan sandi acak yang berbeda di setiap proyek. Jangan bagikan .env atau database lokal.

```dotenv
APP_ENV=local
APP_DEBUG=false
APP_URL=http://127.0.0.1:8514
APP_KEY=
DB_CONNECTION=sqlite
DB_DATABASE=/jalur/absolut/cozycafee/database/p5_demo.sqlite
DB_FOREIGN_KEYS=true
SESSION_DRIVER=file
SESSION_COOKIE=cozycafee_demo
CACHE_DRIVER=file
CACHE_STORE=file
MAIL_MAILER=log
QUEUE_CONNECTION=sync
P5_DEMO_PASSWORD=
```

Sesudah mengisi .env, jalankan perintah berikut di macOS atau Linux. Seeder hanya untuk database demo baru dan dapat memperbarui baris contoh yang sudah ada.

```sh
composer install
php artisan key:generate
touch database/p5_demo.sqlite
php artisan migrate
php artisan db:seed --class='App\Seeders\PortfolioDemoSeeder'
```

## Verifikasi dan batasan

Jalankan `vendor/bin/phpunit --do-not-cache-result`. Sebanyak 4 tes lulus. Halaman utama diperiksa pada lebar 320, 390 dan 1360 piksel di Chrome lokal. Acara lama tetap dapat dilihat di halaman Acara. Katalog ini tidak memproses pembelian atau pembayaran.

## Penulis dan lisensi

Muhammad Rizky Yusfian Yusuf ([@rizkyyusfian](https://github.com/rizkyyusfian)). Karya asli proyek ini menggunakan [Lisensi MIT](LICENSE). Hak cipta, lisensi dan kredit pustaka, templat, gambar serta kontribusi pihak lain tetap berlaku.

## Komponen antarmuka

Halaman pengelolaan menggunakan Blade dan CSS khusus kedai. Pencarian, pengurutan dan paginasi menggunakan [jQuery](public/cafe/jquery-LICENSE.txt), [DataTables](public/cafe/datatables.net-LICENSE.txt) dan [gaya DataTables](public/cafe/datatables.net-dt-LICENSE.txt). Lisensi MIT masing-masing disertakan. Templat Otika dan Electro dari versi terdahulu tidak disertakan.
