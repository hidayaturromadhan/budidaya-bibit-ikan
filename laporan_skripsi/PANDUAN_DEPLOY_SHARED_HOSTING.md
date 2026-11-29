# Panduan Deployment ke Shared Hosting (cPanel)
## Sistem Website Penjualan Budidaya Ikan (Gopal Fish)

Panduan ringkas ini disiapkan untuk memindahkan sistem dari localhost (`http://127.0.0.1:8000`) ke layanan **Shared Hosting (cPanel)** beserta langkah pengujian pasca-hosting.

---

### 1. Persiapan Berkas & Database
1. Pastikan seluruh aset frontend sudah terkompilasi pada folder `public/build/` (sudah dijalankan via `npm run build`, sehingga Shared Hosting **tidak perlu Node.js**).
2. Ekspor database lokal (`budidaya_bibit.sql`) melalui phpMyAdmin atau gunakan file `budidaya_bibit.sql` yang sudah tersedia.
3. Kompres folder proyek (kecuali folder `.git` dan `node_modules`) menjadi `.zip` (pastikan folder `vendor/` ikut disertakan jika shared hosting tidak menyediakan akses Terminal/Composer).

---

### 2. Upload & Setup Database di cPanel
1. Buka **MySQL Databases** di cPanel:
   - Buat database baru (misal: `usercpanel_budidaya`).
   - Buat user MySQL dan berikan **All Privileges** ke database tersebut.
2. Buka **phpMyAdmin** di cPanel, pilih database baru tersebut, lalu klik tab **Import** dan unggah `budidaya_bibit.sql`.
3. Buka **File Manager** di cPanel:
   - Buat folder di luar `public_html`, misal `/home/usercpanel/budidaya-app`, lalu ekstrak proyek ke sana.
   - Pindahkan seluruh **isi** folder `public/` ke dalam `/home/usercpanel/public_html/`.
   - Edit file `/home/usercpanel/public_html/index.php`:
     - Ubah path `__DIR__.'/../storage/...'`, `__DIR__.'/../vendor/autoload.php'`, dan `__DIR__.'/../bootstrap/app.php'` agar mengarah ke `../budidaya-app/...`.
   - Pastikan folder `/home/usercpanel/public_html/storage/fish_seeds/` memiliki isi gambar produk (atau buat symlink dari `/home/usercpanel/budidaya-app/storage/app/public` ke `/home/usercpanel/public_html/storage`).

---

### 3. Pengaturan File `.env` Produksi
Edit file `.env` di `/home/usercpanel/budidaya-app/.env`:
```env
APP_NAME="Gopal Fish"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=usercpanel_budidaya
DB_USERNAME=usercpanel_dbuser
DB_PASSWORD=password_kuat_anda

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true

GOOGLE_CLIENT_ID=isi_client_id_anda
GOOGLE_CLIENT_SECRET=isi_client_secret_anda
GOOGLE_REDIRECT_URI=https://domain-anda.com/auth/google/callback

MIDTRANS_MERCHANT_ID=isi_merchant_id
MIDTRANS_CLIENT_KEY=isi_client_key
MIDTRANS_SERVER_KEY=isi_server_key
MIDTRANS_IS_PRODUCTION=false
```
> *Catatan:* Aplikasi sudah dikonfigurasi menggunakan `URL::forceScheme('https')` saat `APP_ENV=production` pada `app/Providers/AppServiceProvider.php`, sehingga seluruh aset CSS/JS dan URL callback otomatis menggunakan HTTPS.

---

### 4. Konfigurasi Callback Google SSO & Midtrans
1. **Google Cloud Console (OAuth 2.0 Client IDs):**
   - Tambahkan **Authorized JavaScript origins**: `https://domain-anda.com`
   - Tambahkan **Authorized redirect URIs**: `https://domain-anda.com/auth/google/callback`
2. **Midtrans Dashboard (Sandbox/Production):**
   - Masuk ke menu **Settings > Configuration**.
   - Isi **Payment Notification URL** dengan: `https://domain-anda.com/api/midtrans/webhook`
   - Dengan URL HTTPS publik ini, webhook Midtrans akan langsung mengirim notifikasi settlement secara otomatis tanpa perlu menekan tombol refresh manual.

---

### 5. Daftar Uji Pasca-Hosting (Checklist Skripsi)
Setelah live di domain shared hosting, uji dan verifikasi:
- [ ] Akses `https://domain-anda.com` tampil ikon gembok HTTPS tanpa error mixed content.
- [ ] Klik **Lanjutkan dengan Google** berhasil login dan redirect kembali ke domain Anda.
- [ ] Akses `https://domain-anda.com/admin/dashboard` dengan akun pelanggan mengembalikan **HTTP 403 Unauthorized Access**.
- [ ] Checkout & bayar via Midtrans Sandbox Simulator memicu webhook ke `/api/midtrans/webhook` dan otomatis mengubah status pesanan menjadi **Diproses** serta mengurangi stok.
