# PROJECT UAS AAS
# Sistem POS & Inventory (Laravel 11)

Aplikasi Point of Sale (POS) dan manajemen inventori berbasis web yang dibangun menggunakan **Laravel 11**, **Bootstrap 5 / Tailwind CSS**, dan database **SQLite**.

## Prasyarat Sistem

Pastikan komputer Anda sudah terpasang perangkat lunak berikut sebelum memulai instalasi:
* **PHP** >= 8.2 (dengan ekstensi `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`)
* **Composer**
* **Node.js & NPM** (untuk kompilasi aset frontend Vite)
* **Git**

---

## Panduan Instalasi & Konfigurasi Lokal

1. **Clone repositori ini:**
   ```bash
   git clone [https://github.com/s160425188-dotcom/uas_aas.git](https://github.com/s160425188-dotcom/uas_aas.git)
   cd uas_aas


Install dependensi PHP dan JavaScript:
Bash
composer install
npm install


Salin file konfigurasi .env dan generate application key:
Windows (PowerShell):
PowerShell
Copy-Item .env.example .env
php artisan key:generate


Linux / macOS / Git Bash:
Bash
cp .env.example .env
php artisan key:generate


Buat file database SQLite kosong:
Windows (PowerShell):
PowerShell
New-Item -ItemType File -Path database/database.sqlite -Force


Linux / macOS / Git Bash:
Bash
touch database/database.sqlite


Sesuaikan konfigurasi file .env:
Buka file .env dan pastikan pengaturan berikut sudah sesuai untuk lingkungan lokal (http://127.0.0.1:8000):
Code snippet
DB_CONNECTION=sqlite

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=false

# Kredensial akun Administrator bawaan untuk proses seeding
SEED_ADMIN_EMAIL=admin@toko.test
SEED_ADMIN_PASSWORD="@Admin123"
Catatan: Pastikan nilai SEED_ADMIN_PASSWORD diapit tanda kutip ("...") jika menggunakan karakter spesial seperti @, serta ubah SESSION_SECURE_COOKIE=false agar sesi login berjalan di HTTP lokal.
Jalankan migrasi database dan seeder:
Bash
php artisan migrate --seed


Jalankan server pengembangan lokal:
Buka dua terminal di folder proyek, lalu jalankan perintah berikut:
Terminal 1 (Server Laravel):
Bash
php artisan serve


Terminal 2 (Vite / Aset Frontend):
Bash
npm run dev


Akses Aplikasi
Buka browser dan kunjungi alamat http://127.0.0.1:8000 (atau http://127.0.0.1:8000/dashboard), lalu login menggunakan akun administrator yang telah di-seed:
Email: admin@toko.test
Password: @Admin123




