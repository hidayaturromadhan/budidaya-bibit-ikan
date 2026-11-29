# SKRIPSI
## IMPLEMENTASI AUTENTIKASI SINGLE SIGN-ON PADA PERANCANGAN WEBSITE PENJUALAN BUDIDAYA IKAN

**Oleh:** Faldiansyah Kesuma (NIM: 6404221126)  
Program Studi Sarjana Terapan Keamanan Sistem Informasi, Jurusan Teknik Informatika, Politeknik Negeri Bengkalis — Tahun 2026


****

| Pembimbing | Tim Penguji |
| --- | --- |
| Pembimbing Utama   [Nama Dosen Pembimbing Utama] NIP. [NIP Pembimbing Utama] | Anggota Tim Penguji 1   [Nama Penguji 1] NIP. [NIP Penguji 1] |
| Pembimbing Pendamping   [Nama Dosen Pembimbing Pendamping] NIP. [NIP Pembimbing Pendamping] | Anggota Tim Penguji 2   [Nama Penguji 2] NIP. [NIP Penguji 2] |
| Mengetahui, Ketua Jurusan Teknik Informatika | [Nama Ketua Jurusan] NIP. [NIP Ketua Jurusan] |

Saya menyatakan dengan sesungguhnya bahwa Laporan Skripsi yang berjudul "Implementasi Autentikasi Single Sign-On Pada Perancangan Website Penjualan Budidaya Ikan" ini adalah asli hasil karya saya dan tidak terdapat karya yang pernah diajukan untuk memperoleh gelar kesarjanaan di perguruan tinggi mana pun, dan sepanjang pengetahuan saya juga tidak terdapat karya atau pendapat yang pernah ditulis atau dipublikasikan oleh orang lain, kecuali yang secara tertulis disebutkan sumbernya dalam naskah dan tercantum dalam daftar pustaka.

Alhamdulillahirabbil'alamin. Segala puji dan syukur penulis panjatkan ke hadirat Allah SWT atas rahmat dan hidayah-Nya sehingga skripsi ini dapat diselesaikan dengan baik. Shalawat serta salam semoga senantiasa tercurah kepada Nabi Muhammad SAW. Skripsi ini penulis persembahkan untuk:


### Orang Tua dan Keluarga

Skripsi ini penulis persembahkan kepada kedua orang tua tercinta atas doa yang tidak pernah putus, kasih sayang, dukungan moral maupun materil, serta pengorbanan selama penulis menempuh pendidikan.


### Dosen Pembimbing dan Pengampu

Penulis menyampaikan terima kasih kepada Dosen Pembimbing Utama dan Dosen Pembimbing Pendamping atas bimbingan, arahan, dan kesabaran selama penyusunan skripsi, serta kepada seluruh dosen Program Studi Sarjana Terapan Keamanan Sistem Informasi atas ilmu yang telah diberikan.


### Teman-Teman Seperjuangan

Terima kasih kepada sahabat dan rekan-rekan satu angkatan Program Studi Keamanan Sistem Informasi Jurusan Teknik Informatika Politeknik Negeri Bengkalis atas kebersamaan, diskusi, dan semangat selama masa perkuliahan hingga penyelesaian skripsi ini.

Nama Mahasiswa	: Faldiansyah Kesuma
NIM			: 6404221126
Dosen Pembimbing	: 1. [Nama Pembimbing Utama]
			  2. [Nama Pembimbing Pendamping]

Usaha penjualan hasil budidaya bibit ikan yang masih mengelola data bibit, ukuran, stok, transaksi, dan konfirmasi pembayaran secara manual sering mengalami kesalahan pencatatan, keterlambatan pembaruan stok, serta jangkauan pemasaran yang terbatas. Di sisi lain, sistem penjualan berbasis web membutuhkan mekanisme autentikasi yang praktis sekaligus aman dari risiko penyalahgunaan akun. Penelitian ini bertujuan merancang dan membangun website penjualan budidaya bibit ikan (Gopal Fish) dengan mengimplementasikan autentikasi Single Sign-On (SSO) Google berbasis protokol OAuth 2.0/OpenID Connect serta integrasi pembayaran digital menggunakan Payment Gateway Midtrans. Sistem dikembangkan menggunakan metode Waterfall dengan framework Laravel 12 dan basis data MySQL. Aspek keamanan sistem diterapkan melalui autentikasi Google SSO (Laravel Socialite), pembatasan hak akses berbasis peran (RoleMiddleware untuk peran admin dan customer), pembatasan percobaan login (rate limiting), perlindungan kepemilikan transaksi (Anti-IDOR), verifikasi SHA-512 signature serta idempotency pada webhook Midtrans, dan proteksi input terhadap SQL Injection serta XSS. Pengujian menggunakan metode Blackbox dan pengujian otomatis PHPUnit terhadap 47 skenario (serta 19 test cases dengan 150 assertions) menunjukkan seluruh skenario berhasil (100%) pada lingkungan pengembangan dan mode Midtrans Sandbox. Sistem juga telah disiapkan untuk deployment pada layanan shared hosting dengan konfigurasi HTTPS dan parameter lingkungan produksi.

Kata kunci: Budidaya Ikan, E-Commerce, Single Sign-On (SSO), Google OAuth 2.0, Payment Gateway, Midtrans.

Name		: Faldiansyah Kesuma
Student ID	: 6404221126
Supervisor	: 1. [Nama Pembimbing Utama]
		  2. [Nama Pembimbing Pendamping]

Fish seed farming sales businesses that still manage seed data, sizes, stock, transactions, and payment confirmations manually frequently encounter recording errors, delayed stock updates, and limited market reach. On the other hand, web-based sales systems require an authentication mechanism that is both practical and secure against account misuse risks. This study aims to design and build a fish seed farming sales website (Gopal Fish) by implementing Google Single Sign-On (SSO) authentication based on OAuth 2.0/OpenID Connect protocols and digital payment integration using the Midtrans Payment Gateway. The system was developed using the Waterfall method with the Laravel 12 framework and a MySQL database. System security aspects are implemented through Google SSO authentication (Laravel Socialite), role-based access restriction (RoleMiddleware for admin and customer roles), login attempt rate limiting, transaction ownership checks (Anti-IDOR), SHA-512 signature verification and idempotency on Midtrans webhooks, and input protection against SQL Injection and XSS. Blackbox testing and automated PHPUnit testing across 47 scenarios (along with 19 test cases and 150 assertions) showed that all scenarios passed (100%) in the development environment and Midtrans Sandbox mode. The system has also been prepared for deployment on shared hosting with HTTPS configuration and production environment parameters.

Keywords: Fish Farming, E-Commerce, Single Sign-On (SSO), Google OAuth 2.0, Payment Gateway, Midtrans.

Puji dan syukur penulis panjatkan ke hadirat Allah SWT atas segala rahmat dan karunia-Nya, sehingga penulis dapat menyelesaikan skripsi yang berjudul "Implementasi Autentikasi Single Sign-On Pada Perancangan Website Penjualan Budidaya Ikan" dengan baik. Skripsi ini disusun sebagai salah satu syarat untuk menyelesaikan Program Studi Sarjana Terapan Keamanan Sistem Informasi, Jurusan Teknik Informatika, Politeknik Negeri Bengkalis.

Penulis menyadari bahwa penyusunan skripsi ini tidak terlepas dari bantuan, bimbingan, serta dukungan dari berbagai pihak. Oleh karena itu, penulis menyampaikan ucapan terima kasih yang sebesar-besarnya kepada:

1. Bapak Ir. Johny Custer, S.T., M.T. selaku Direktur Politeknik Negeri Bengkalis.
2. Bapak Agus Tedyyana, M.Kom., Ph.D. selaku Ketua Jurusan Teknik Informatika Politeknik Negeri Bengkalis.
3. Ibu Nurmi Hidayasari, S.T., M.Kom. selaku Koordinator Program Studi Sarjana Terapan Keamanan Sistem Informasi.
4. Bapak/Ibu [Nama Pembimbing Utama] selaku Dosen Pembimbing I dan Bapak/Ibu [Nama Pembimbing Pendamping] selaku Dosen Pembimbing II yang telah memberikan arahan, bimbingan, dan masukan selama penyusunan skripsi ini.
5. Bapak dan Ibu dosen penguji yang telah memberikan saran dan masukan demi penyempurnaan skripsi ini.
6. Kedua orang tua tercinta dan keluarga besar atas doa serta dukungan yang senantiasa diberikan.
7. Pihak mitra budidaya ikan Gopal Fish serta rekan-rekan seperjuangan Program Studi Sarjana Terapan Keamanan Sistem Informasi atas bantuan dan kebersamaannya.
Penulis menyadari bahwa skripsi ini masih memiliki keterbatasan, sehingga kritik dan saran yang membangun sangat diharapkan. Semoga skripsi ini dapat memberikan manfaat bagi pembaca dan pengembangan sistem informasi penjualan berbasis web yang aman.


---

# BAB I PENDAHULUAN


## 1.1 Latar Belakang

Perkembangan teknologi informasi dan internet telah membawa perubahan yang signifikan pada berbagai sektor usaha, termasuk sektor perdagangan dan budidaya perikanan. Pemanfaatan teknologi berbasis website melalui konsep electronic commerce (e-commerce) memungkinkan pelaku usaha memasarkan produk secara lebih luas, mempercepat proses transaksi, serta meningkatkan efisiensi dalam pengelolaan data dan pelayanan kepada pelanggan. Penerapan e-commerce juga menjadi salah satu bentuk transformasi digital yang mampu meningkatkan daya saing usaha mikro, kecil, dan menengah (UMKM) [1].

Salah satu sektor yang dapat memanfaatkan perkembangan teknologi tersebut adalah usaha budidaya bibit ikan air tawar. Kegiatan usaha ini tidak hanya mencakup proses pembenihan dan pemeliharaan di kolam, tetapi juga pengelolaan data jenis bibit ikan, variasi ukuran bibit, ketersediaan stok, hingga pemasaran kepada pelanggan. Namun, pada praktiknya masih banyak usaha budidaya ikan yang melakukan pencatatan data secara manual. Pengelolaan data bibit, ukuran, dan stok yang belum terintegrasi sering menyebabkan kesalahan pencatatan, keterlambatan pembaruan stok, serta kesulitan dalam penyusunan laporan penjualan [2].

Selain itu, pelanggan sering mengalami keterbatasan dalam memperoleh informasi jenis bibit ikan, ukuran, harga per ekor, dan ketersediaan stok secara real-time. Metode pembayaran yang masih dilakukan secara tunai atau transfer manual juga membutuhkan verifikasi yang memakan waktu. Seiring berkembangnya layanan pembayaran digital di Indonesia, integrasi payment gateway yang mendukung Quick Response Code Indonesian Standard (QRIS) dan Virtual Account menjadi solusi untuk mempercepat transaksi serta mencatat status pembayaran secara otomatis [3].

Di samping aspek fungsional penjualan, aplikasi berbasis web juga menuntut penerapan keamanan sistem yang baik, khususnya dalam proses autentikasi dan pengendalian hak akses. Pengelolaan akun yang menuntut pengguna membuat banyak kata sandi sering memicu penggunaan password yang lemah atau sama di berbagai layanan. Penerapan mekanisme Single Sign-On (SSO) berbasis Google dengan protokol OAuth 2.0 dan OpenID Connect memungkinkan pelanggan melakukan autentikasi secara praktis dan aman tanpa menyimpan kata sandi tambahan pada sistem lokal [4], [13]. Sementara itu, pemisahan hak akses berbasis peran antara pelanggan dan administrator memastikan fungsi manajemen stok, harga, pesanan, dan laporan hanya dapat diakses oleh pihak yang berwenang. Berdasarkan uraian tersebut, penelitian ini mengangkat judul "Implementasi Autentikasi Single Sign-On Pada Perancangan Website Penjualan Budidaya Ikan".


## 1.2 Permasalahan

Berdasarkan latar belakang yang telah diuraikan, rumusan permasalahan dalam penelitian ini adalah bagaimana merancang, membangun, dan menguji website penjualan budidaya ikan yang mampu mengelola data bibit ikan, variasi ukuran, stok, dan transaksi penjualan secara terintegrasi, memfasilitasi pemesanan dan pembayaran digital melalui payment gateway Midtrans, serta menerapkan sistem autentikasi Single Sign-On (SSO) Google dan kontrol akses guna meningkatkan keamanan serta kemudahan akses pengguna.


## 1.3 Batasan Masalah

Agar penelitian lebih terarah dan sesuai dengan tujuan yang dicapai, batasan masalah dalam penelitian ini ditetapkan sebagai berikut:

1. Sistem yang dibangun merupakan aplikasi berbasis website (studi kasus pada usaha budidaya bibit ikan Gopal Fish).
2. Sistem digunakan untuk mengelola data bibit ikan, variasi ukuran bibit, stok beserta riwayat mutasi stok, alamat pengiriman, dan transaksi penjualan.
3. Pengguna sistem terdiri atas dua peran (role), yaitu Administrator (admin) dan Pelanggan (customer).
4. Sistem menyediakan fitur katalog produk, pencarian, penyaringan kategori, keranjang belanja, pemesanan (checkout), dan riwayat pesanan.
5. Sistem menerapkan autentikasi Single Sign-On (SSO) menggunakan akun Google berbasis protokol OAuth 2.0/OpenID Connect melalui Laravel Socialite, dilengkapi login email dan kata sandi untuk kebutuhan administrator serta demonstrasi pengujian.
6. Sistem menggunakan metode pembayaran digital melalui payment gateway Midtrans (Snap API yang mendukung QRIS, GoPay, dan Virtual Account) dengan verifikasi webhook berbasis SHA-512 signature dan idempotency.
7. Sistem menyediakan fitur pengisian alamat tujuan (provinsi dan kota/kabupaten berbasis dataset lokal) serta pemilihan kurir dan layanan pengiriman dengan simulasi perhitungan tarif ongkos kirim (JNE, TIKI, POS Indonesia, dan Kurir Khusus Bibit Beroksigen) dikarenakan API tarif pengiriman eksternal mengalami kendala keterbatasan kuota kredit layanan.
8. Sistem menghasilkan laporan penjualan dan laporan pergerakan stok berdasarkan rentang tanggal bagi pemilik usaha.
9. Pengujian sistem mencakup pengujian fungsional (black box testing), pengujian proses autentikasi Google SSO dan pembatasan percobaan login (rate limiting), pengujian kontrol akses peran dan keamanan aplikasi web (Anti-IDOR, SQL Injection, XSS, CSRF), serta pengujian integrasi payment gateway Midtrans pada mode sandbox, disertai persiapan konfigurasi deployment ke shared hosting.

## 1.4 Tujuan Penelitian

Tujuan yang ingin dicapai dalam penelitian ini adalah:

1. Merancang dan membangun website penjualan budidaya ikan yang mampu mengelola data bibit ikan, variasi ukuran, stok, serta transaksi penjualan secara terintegrasi.
2. Mempermudah pelanggan dalam memperoleh informasi ketersediaan stok bibit secara real-time dan melakukan pemesanan secara online.
3. Mengimplementasikan pembayaran digital menggunakan payment gateway Midtrans sehingga status pembayaran dan pengurangan stok berjalan otomatis.
4. Menerapkan sistem autentikasi Single Sign-On (SSO) Google serta pembatasan hak akses berbasis peran untuk meningkatkan keamanan dan kenyamanan akses pengguna.
5. Menyediakan laporan penjualan dan mutasi stok serta menguji fungsionalitas dan keamanan sistem sebelum siap dideploy pada layanan shared hosting.

## 1.5 Manfaat Penelitian

Penelitian ini memberikan manfaat bagi pemilik usaha budidaya ikan dalam menata pencatatan stok, pesanan, resi pengiriman, dan laporan keuangan secara terstruktur. Bagi pelanggan, sistem memudahkan pengecekan stok, pemesanan bibit sesuai ukuran, serta pembayaran digital tanpa konfirmasi manual. Secara akademik, penelitian ini mengaplikasikan konsep pengembangan aplikasi web aman, autentikasi OAuth 2.0/OIDC, serta integrasi payment gateway yang dapat menjadi referensi penelitian selanjutnya.


---

# BAB II TINJAUAN PUSTAKA


## 2.1 Kajian Terdahulu

Kajian terhadap penelitian terdahulu dilakukan untuk memetakan kesamaan permasalahan sekaligus menegaskan posisi dan kebaruan penelitian ini. Permasalahan utama yang diangkat memiliki keterkaitan dengan penelitian pengembangan e-commerce produk perikanan, implementasi pembayaran digital QRIS/payment gateway, serta penerapan autentikasi Single Sign-On (SSO). Kebaruan penelitian ini terletak pada integrasi sistem penjualan budidaya bibit ikan dengan variasi ukuran dan mutasi stok real-time, autentikasi Google SSO berbasis OAuth 2.0/OpenID Connect pada framework Laravel 12, pembayaran Midtrans dengan verifikasi SHA-512 signature dan idempotency, serta pengujian keamanan aplikasi web secara langsung pada skenario fungsional dan kontrol akses.


**Tabel 2. 1 Penelitian Terkait**

| No | Peneliti & Tahun | Judul Penelitian | Metode | Hasil dan Kesimpulan |
| --- | --- | --- | --- | --- |
| 1 | D. Susandi dkk. (2022) [1] | Rancang Bangun E-commerce Produk Pertanian dan Perikanan Berbasis Android | Rancang Bangun | Aplikasi membantu promosi dan transaksi digital produk perikanan sehingga memperluas jangkauan pemasaran UMKM. |
| 2 | A. Fakhri & T. Hidayat (2021) [2] | Sistem Informasi Manajemen Pembudidayaan Ikan Lele Menggunakan Metode R&D | Research & Development | Sistem mampu mencatat produksi dan pelaporan budidaya ikan lele lebih efektif dibandingkan pencatatan manual. |
| 3 | Rismayani dkk. (2025) [5] | Perancangan E-Marketspace Teripang dengan Web Information System Development Methodology | WISDM | Website e-marketplace mempermudah promosi produk dan akses pemasaran hasil perikanan secara digital. |
| 4 | A. Kristiyanto dkk. (2025) [6] | Penerapan Website E-commerce Guna Meningkatkan Penjualan Budidaya Ikan Desa Bugel | Implementasi Web | Penerapan website e-commerce berdampak positif terhadap peningkatan penjualan dan jangkauan promosi budidaya ikan. |
| 5 | R. Auliya dkk. (2021) [7] | Perancangan Sistem Informasi Jual Beli Ikan Cupang Berbasis Website | Waterfall | Sistem mempermudah pengelolaan produk, transaksi, dan data penjualan secara terkomputerisasi. |
| 6 | E. Sholihah & R. Nurhapsari (2023) [3] | Percepatan Implementasi Digital Payment Pada UMKM: Intensi Pengguna QRIS Berdasarkan TAM | TAM | Persepsi kemudahan dan manfaat berpengaruh terhadap minat penggunaan QRIS sebagai alat pembayaran UMKM. |
| 7 | I. K. D. Senapartha (2021) [13] | Implementasi Single Sign-On Menggunakan Google Identity, REST dan OAuth 2.0 Berbasis Scrum | Scrum | Pengguna dapat mengakses layanan dengan satu akun Google menggunakan OAuth 2.0, meningkatkan keamanan dan kemudahan login. |
| 8 | T. Mary & N. Febriyani (2025) [4] | Peningkatan Keamanan Sistem Informasi Berbasis Laravel 12 dengan Rate Limiting dan RBAC | Evaluatif Deskriptif | Penerapan rate limiting dan kontrol akses berbasis peran pada Laravel 12 efektif menekan risiko serangan brute force dan akses tidak sah. |


## 2.2 Landasan Teori


### 2.2.1 Website dan E-Commerce Budidaya Ikan

Website merupakan kumpulan halaman digital yang terhubung melalui internet dan diakses menggunakan web browser untuk menyajikan informasi maupun layanan bisnis secara daring [5]. Dalam konteks perdagangan elektronik (e-commerce), website memungkinkan pelaku usaha budidaya ikan menampilkan katalog jenis bibit, variasi ukuran, harga per ekor, dan ketersediaan stok secara langsung kepada pelanggan tanpa dibatasi waktu dan lokasi [6], [10]. Seluruh transaksi tersimpan otomatis di dalam basis data sehingga meminimalisir kesalahan pencatatan manual [8].


### 2.2.2 Payment Gateway Midtrans dan QRIS

Payment gateway merupakan layanan perantara yang menghubungkan sistem e-commerce dengan kanal pembayaran elektronik secara aman dan otomatis. Quick Response Code Indonesian Standard (QRIS) adalah standar kode QR pembayaran nasional Indonesia yang memudahkan transaksi menggunakan berbagai dompet digital dan mobile banking [11]. Pada penelitian ini, payment gateway Midtrans (Snap API) digunakan untuk menangani pembayaran multi-metode termasuk QRIS, GoPay, dan Virtual Account. Pembaruan status pembayaran dikirimkan melalui notifikasi webhook secara asinkron dan diverifikasi menggunakan kunci tanda tangan (signature key) agar terhindar dari pemalsuan bukti bayar.


### 2.2.3 Keamanan Sistem Informasi, Autentikasi, dan Otorisasi

Keamanan sistem informasi berlandaskan pada tiga prinsip utama (CIA Triad), yaitu Confidentiality (kerahasiaan data pengguna dan transaksi), Integrity (keutuhan data stok dan status pembayaran dari manipulasi tidak sah), serta Availability (ketersediaan layanan bagi pengguna yang berhak) [14]. Dalam aplikasi web, ancaman seperti pencurian akun, serangan brute force, SQL Injection, Cross-Site Scripting (XSS), Cross-Site Request Forgery (CSRF), dan Insecure Direct Object Reference (IDOR) harus dicegah melalui validasi sisi server [15]. Authentication memastikan identitas pengguna yang masuk adalah sah, sedangkan Authorization menentukan hak akses sumber daya berdasarkan peran (role) melalui mekanisme Role-Based Access Control (RBAC) [16].


### 2.2.4 Single Sign-On (SSO) Google dengan OAuth 2.0 dan OpenID Connect

Single Sign-On (SSO) merupakan mekanisme autentikasi terpusat yang memungkinkan pengguna masuk ke aplikasi menggunakan satu identitas akun terpercaya tanpa harus membuat atau mengingat kata sandi baru [17]. Implementasi modern memanfaatkan protokol OAuth 2.0 untuk otorisasi akses dan OpenID Connect (OIDC) sebagai lapisan identitas yang memverifikasi profil pengguna melalui Identity Provider (IdP) seperti Google Identity [13], [14]. Pada website ini, Google SSO diintegrasikan menggunakan pustaka resmi Laravel Socialite sehingga data identitas (nama, email, dan google_id) disinkronkan secara aman ke basis data lokal.


### 2.2.5 Framework Laravel 12 dan Basis Data MySQL

Laravel adalah framework PHP berarsitektur Model-View-Controller (MVC) yang memisahkan pengelolaan data (Model), tampilan antarmuka (View/Blade), dan logika kendali (Controller) [19]. Laravel 12 menyediakan fitur keamanan bawaan berupa Eloquent ORM (parameterized queries) untuk mencegah SQL Injection, Blade escaping untuk menangkal XSS, verifikasi token CSRF, hashing password Bcrypt, serta middleware pembatasan peran dan rate limiting [20]. MySQL (MariaDB) berperan sebagai Relational Database Management System (RDBMS) untuk menyimpan data master bibit, variasi ukuran, mutasi stok, alamat, pesanan, dan pembayaran secara terstruktur [23].


---

# BAB III METODE PENELITIAN


## 3.1 Data dan Alat Penelitian

Data penelitian mencakup data jenis bibit ikan air tawar (Ikan Lele Sangkuriang, Ikan Nila Merah Super, Ikan Gurame Soang, Ikan Patin Siam, dan Ikan Mas Punten), variasi ukuran bibit (2-3 cm, 3-5 cm, 5-7 cm), harga jual per ekor, data stok awal dan mutasi stok, data wilayah provinsi dan kabupaten/kota di Indonesia, serta data akun uji dan transaksi simulasi pada mode Midtrans Sandbox. Adapun alat perangkat lunak dan perangkat keras yang digunakan dalam pengembangan dan pengujian dirangkum pada Tabel 3.1.


**Tabel 3. 1 Alat Penelitian**

| Kategori | Nama Alat | Spesifikasi / Versi | Kegunaan |
| --- | --- | --- | --- |
| Bahasa Pemrograman | PHP | Versi 8.2.4 (64-bit) | Bahasa pemrograman sisi server untuk logika bisnis dan keamanan. |
| Framework Web | Laravel | Versi 12.62.0 (Arsitektur MVC) | Kerangka kerja utama aplikasi web, routing, middleware, dan Blade UI. |
| Pustaka Autentikasi | Laravel Socialite | Versi 5.28 | Integrasi autentikasi Single Sign-On (SSO) Google OAuth 2.0 / OIDC. |
| Payment Gateway SDK | Midtrans PHP SDK | Versi 2.6 (Sandbox & Snap API) | Pembuatan Snap Token pembayaran digital dan verifikasi status transaksi. |
| Basis Data | MySQL / MariaDB | MariaDB 10.4.28 (XAMPP) | Penyimpanan data pengguna, bibit, ukuran, stok, pesanan, dan pembayaran. |
| Pengelola Aset UI | Vite, Tailwind CSS, DaisyUI | Node.js + npm run build | Kompilasi CSS dan JavaScript statis siap produksi. |
| Pengujian Otomatis | PHPUnit & Playwright | PHPUnit 11.5.55 & Chrome | Pengujian otomatis fungsional, RBAC, keamanan, webhook, dan uji browser. |
| Perangkat Pendukung | VS Code, Git, XAMPP | Windows 11 64-bit | Penulisan kode program, manajemen versi, dan web server lokal. |


## 3.2 Prosedur Penelitian

Penelitian ini menggunakan metode pengembangan perangkat lunak Waterfall yang berjalan secara berurutan melalui lima tahapan: analisis kebutuhan, perancangan desain, implementasi, pengujian, dan pemeliharaan sebagaimana ditunjukkan pada Gambar 3.1.


![Gambar 3. 1 Tahapan Metode Waterfall](diagrams/fig_3_1_waterfall.png)
*Gambar 3. 1 Tahapan Metode Waterfall*

1. Analisis Kebutuhan (Analysis): Mengidentifikasi masalah pencatatan manual budidaya ikan, kebutuhan katalog real-time, integrasi pembayaran Midtrans, autentikasi Google SSO, serta batasan kontrol akses antara admin dan pelanggan.
2. Desain Sistem (Design): Merancang arsitektur MVC dan lapisan keamanan, alur sistem lama dan baru, Use Case Diagram, alur SSO Google, skema relasi basis data (ERD), serta antarmuka pengguna.
3. Implementasi (Implementation): Membangun aplikasi menggunakan Laravel 12 dan MySQL meliputi modul autentikasi Google SSO & manual, katalog dan pencarian, keranjang, checkout dan ongkos kirim, integrasi Midtrans Snap & Webhook, serta panel admin.
4. Pengujian (Testing): Menguji seluruh fitur menggunakan Black Box Testing, pengujian otomatis PHPUnit pada 19 kasus uji (150 assertions), uji autentikasi SSO, uji pembatasan peran dan Anti-IDOR, uji ketahanan input (SQLi/XSS/Brute Force), serta verifikasi integrasi Midtrans Sandbox.
5. Pemeliharaan & Persiapan Hosting (Maintenance): Memperbaiki temuan bug selama pengujian (seperti penyesuaian tarif ongkos kirim lokal akibat batas kredit API eksternal dan penambahan rate limiting pada login) serta menyiapkan konfigurasi produksi untuk deployment di shared hosting.

## 3.3 Perancangan Sistem


### 3.3.1 Arsitektur Sistem

Aplikasi dibangun dengan pola Model-View-Controller (MVC) pada Laravel 12. Setiap permintaan pengguna melalui peramban terlebih dahulu melewati lapisan keamanan Laravel (CSRF validation, session auth, rate limiter throttle, RoleMiddleware, dan pemeriksaan kepemilikan data) sebelum diproses oleh Controller. Komunikasi ke layanan eksternal Google Identity dan Midtrans dijalankan di sisi server menggunakan kredensial rahasia yang tersimpan pada berkas .env. Arsitektur sistem ditampilkan pada Gambar 3.2.


![Gambar 3. 2 Arsitektur Sistem Website Penjualan Budidaya Ikan](diagrams/fig_3_2_arsitektur.png)
*Gambar 3. 2 Arsitektur Sistem Website Penjualan Budidaya Ikan*


### 3.3.2 Use Case Diagram

Sistem membagi aktor menjadi dua peran utama yaitu Pelanggan (customer) dan Administrator (admin). Pelanggan dapat mengakses katalog, mencari produk, login menggunakan Google SSO maupun akun demo, mengelola keranjang, melakukan checkout dan pembayaran Midtrans, serta memantau riwayat pesanan dan nomor resi. Administrator memiliki hak akses terpisah untuk mengakses dashboard statistik, mengelola data bibit ikan, mengatur variasi ukuran dan harga, mengelola stok dan riwayat mutasi, memproses status pesanan beserta nomor resi, serta melihat laporan penjualan dan stok. Pembagian hak akses tersebut digambarkan pada Gambar 3.3.


![Gambar 3. 3 Use Case Diagram Sistem Penjualan Budidaya Ikan](diagrams/fig_3_3_usecase.png)
*Gambar 3. 3 Use Case Diagram Sistem Penjualan Budidaya Ikan*


### 3.3.3 Alur Autentikasi Single Sign-On (SSO) Google

Alur autentikasi Google SSO memanfaatkan Laravel Socialite dengan protokol OAuth 2.0. Saat pelanggan menekan tombol "Lanjutkan dengan Google" pada halaman /login, sistem mengarahkan ke halaman autentikasi resmi Google. Setelah pengguna menyetujui akses, Google mengirimkan kode otorisasi ke endpoint callback (/auth/google/callback). Server menukar kode tersebut menjadi profil pengguna (google_id, name, email), mencocokkan atau membuat akun baru pada tabel users dengan peran dikunci menjadi customer tanpa menyimpan kata sandi (password = null), lalu menerbitkan sesi terautentikasi. Alur ini ditunjukkan pada Gambar 3.4.


![Gambar 3. 4 Alur Autentikasi Single Sign-On (SSO) Google](diagrams/fig_3_5_sso_flow.png)
*Gambar 3. 4 Alur Autentikasi Single Sign-On (SSO) Google*


### 3.3.4 Perancangan Basis Data

Basis data budidaya_bibit dirancang menggunakan 9 tabel relasional inti aplikasi (ditambah tabel pendukung Laravel seperti sessions, cache, jobs, dan migrations). Rancangan relasi antar tabel (ERD) ditampilkan pada Gambar 3.5 dan ringkasan struktur tabel dirangkum pada Tabel 3.2.


![Gambar 3. 5 Entity Relationship Diagram (ERD) Basis Data Aktual](diagrams/fig_3_4_erd.png)
*Gambar 3. 5 Entity Relationship Diagram (ERD) Basis Data Aktual*


**Tabel 3. 2 Daftar Tabel Utama Basis Data budidaya_bibit**

| No | Nama Tabel | Kolom Utama & Relasi | Fungsi dalam Sistem |
| --- | --- | --- | --- |
| 1 | users | id, name, email (unique), google_id (unique, nullable), password (hashed), role (enum: admin, customer) | Menyimpan identitas pengguna Google SSO maupun akun internal beserta peran akses. |
| 2 | fish_seeds | id, name, description, image, category, is_active | Menyimpan data induk jenis bibit ikan dan status tampil di katalog. |
| 3 | fish_seed_sizes | id, fish_seed_id (FK), size_label, price | Menyimpan variasi ukuran bibit (mis. 2-3 cm) dan harga jual per ekor. |
| 4 | stocks | id, fish_seed_size_id (FK), quantity | Menyimpan jumlah sisa stok terkini untuk setiap variasi ukuran bibit. |
| 5 | stock_movements | id, fish_seed_size_id (FK), type (in/out), quantity, note | Mencatat seluruh riwayat mutasi stok masuk (panen) dan keluar (penjualan). |
| 6 | addresses | id, user_id (FK), recipient_name, phone, full_address, postal_code | Menyimpan alamat pengiriman pelanggan pada setiap transaksi. |
| 7 | orders | id, user_id (FK), shipping_address_id (FK), status, total_amount, shipping_cost, expedition_name, shipping_service, tracking_number | Menyimpan data pesanan pelanggan, kurir, ongkir, status proses, dan resi. |
| 8 | order_items | id, order_id (FK), fish_seed_size_id (FK), quantity, price | Menyimpan rincian item ukuran bibit, jumlah ekor, dan harga terkunci saat checkout. |
| 9 | payments | id, order_id (FK), method, qris_reference, snap_token, midtrans_transaction_id, status, paid_at | Menyimpan token Snap Midtrans, referensi order, dan status verifikasi pembayaran. |


## 3.4 Rencana Pengujian dan Indikator Keberhasilan

Untuk memverifikasi bahwa sistem berjalan sesuai tujuan penelitian sebelum dideploy ke shared hosting, disusun rencana pengujian dan indikator keberhasilan yang terukur sebagaimana tercantum pada Tabel 3.3 dan Tabel 3.4.


**Tabel 3. 3 Rencana Pengujian Sistem**

| Kelompok Uji | Skenario Pengujian | Hasil yang Diharapkan |
| --- | --- | --- |
| Fungsional (Black Box) | Beranda, katalog, cari & filter, detail ukuran, keranjang, ongkir, checkout, dashboard pelanggan & admin, CRUD master, stok, resi, laporan, logout. | Seluruh fitur berjalan sesuai spesifikasi tanpa galat server. |
| Autentikasi SSO & Login | Redirect OAuth Google, callback akun baru & akun lama, penanganan callback gagal, login manual admin/pelanggan, rate limiting brute force. | SSO otomatis membuat/menautkan akun customer; login salah > 5x diblokir HTTP 429. |
| RBAC & Keamanan Web | Akses rute terproteksi tanpa login, pelanggan akses rute admin, admin akses rute pelanggan, uji Anti-IDOR order user lain, SQL Injection, XSS, Hash Bcrypt. | Akses tidak sah ditolak HTTP 403/302; payload SQLi & XSS aman tertangani. |
| Integrasi Midtrans | Generate Snap token, webhook settlement valid (stok berkurang otomatis), pending, expire, cancel, idempotency webhook ganda, signature palsu. | Status terbarui otomatis; webhook ganda tidak memotong stok 2x; signature palsu ditolak 403. |


**Tabel 3. 4 Indikator Keberhasilan Penelitian**

| Aspek / Tujuan | Indikator Keberhasilan |
| --- | --- |
| Transaksi & Manajemen Stok | 100% skenario katalog, checkout, ongkir, dan pengurangan stok otomatis saat lunas berfungsi sesuai alur. |
| Autentikasi Single Sign-On | Autentikasi Google OAuth 2.0 berhasil memetakan google_id dan mengunci peran default sebagai customer. |
| Keamanan & Kontrol Akses | 100% uji akses lintas peran (RoleMiddleware) dan kepemilikan order (Anti-IDOR) mengembalikan HTTP 403. |
| Keandalan Payment Gateway | Verifikasi SHA-512 signature menolak notifikasi palsu (403) dan idempotency mencegah pengurangan stok ganda. |
| Kesiapan Shared Hosting | Aset UI terkompilasi statis (public/build), HTTPS production scheme siap, dan database .sql siap diimpor. |


---

# BAB IV HASIL DAN PENGUJIAN


## 4.1 Hasil Implementasi

Website penjualan budidaya bibit ikan air tawar (Gopal Fish) telah selesai dibangun sesuai rancangan pada Bab III menggunakan framework Laravel 12.62.0, PHP 8.2.4, serta basis data MySQL/MariaDB 10.4.28. Seluruh aset antarmuka berbasis Tailwind CSS dan DaisyUI telah dikompilasi menggunakan Vite ke dalam direktori public/build sehingga dapat langsung dijalankan pada lingkungan lokal maupun shared hosting tanpa ketergantungan Node.js di server produksi.


### 4.1.1 Implementasi Autentikasi Single Sign-On (SSO) Google dan Keamanan Login

Mekanisme autentikasi dikelola oleh AuthController dengan memanfaatkan paket Laravel Socialite untuk protokol OAuth 2.0/OpenID Connect. Halaman masuk (Gambar 4.1) menyediakan tombol utama "Lanjutkan dengan Google" serta formulir login email/kata sandi (termasuk akses cepat akun demo Admin dan Pelanggan untuk keperluan demonstrasi). Ketika tombol Google diklik, pengguna diarahkan menuju halaman otorisasi resmi Google Accounts untuk aplikasi gopal fish (Gambar 4.2).


![Gambar 4. 1 Halaman Login dengan Google SSO dan Form Email](screenshots/01_halaman_login_sso.png)
*Gambar 4. 1 Halaman Login dengan Google SSO dan Form Email*


![Gambar 4. 2 Halaman Autentikasi OAuth 2.0 Google Identity (gopal fish)](screenshots/02_google_oauth_redirect.png)
*Gambar 4. 2 Halaman Autentikasi OAuth 2.0 Google Identity (gopal fish)*

Pada metode handleGoogleCallback(), sistem mencocokkan alamat email Google dengan tabel users. Jika email sudah ada namun belum memiliki google_id, sistem menautkan google_id tersebut secara otomatis; jika belum ada, sistem membuat pengguna baru dengan kolom password bernilai null dan kolom role dikunci menjadi customer. Untuk melindungi rute login manual dari serangan tebak kata sandi (brute force), diterapkan middleware throttle:5,1 yang membatasi maksimal 5 percobaan per menit dan memblokir percobaan berlebih dengan status HTTP 429. Selain itu, setiap proses login memanggil session()->regenerate() dan logout memanggil session()->invalidate() serta regenerateToken() guna mencegah pembajakan sesi dan serangan CSRF.


### 4.1.2 Implementasi Antarmuka Pelanggan

Antarmuka pelanggan dirancang responsif dan menampilkan ketersediaan stok bibit secara real-time. Halaman beranda (Gambar 4.3 dan Gambar 4.4) menampilkan informasi utama toko serta daftar Bibit Unggulan Pilihan. Pada setiap kartu produk, sistem menampilkan jumlah produk terjual riil yang dihitung secara dinamis dari pesanan berstatus selesai (atribut total_sold pada model FishSeed), badge hijau berkontras tinggi untuk sisa stok ready, serta overlay kartu redup dengan label tegas "HABIS" apabila total stok seluruh variasi ukuran bernilai nol.


![Gambar 4. 3 Halaman Beranda Pelanggan (Hero Section)](screenshots/03_beranda_pelanggan.png)
*Gambar 4. 3 Halaman Beranda Pelanggan (Hero Section)*


![Gambar 4. 4 Tampilan Kartu Bibit Unggulan dengan Label Stok Ready dan Habis](screenshots/03b_beranda_unggulan.png)
*Gambar 4. 4 Tampilan Kartu Bibit Unggulan dengan Label Stok Ready dan Habis*

Pada halaman katalog (Gambar 4.5), pelanggan dapat mencari bibit berdasarkan kata kunci atau menyaring berdasarkan kategori jenis ikan (Ikan Nila, Ikan Lele, Ikan Gurame, Ikan Patin, dan Ikan Mas). Saat memilih salah satu produk pada halaman detail (Gambar 4.6), pelanggan dapat memilih variasi ukuran (2-3 cm, 3-5 cm, atau 5-7 cm) yang otomatis memperbarui harga per ekor dan sisa stok ukuran terkait sebelum memasukkan pesanan ke keranjang (Gambar 4.7).


![Gambar 4. 5 Halaman Katalog Produk dengan Filter Kategori dan Pencarian](screenshots/04_katalog_produk.png)
*Gambar 4. 5 Halaman Katalog Produk dengan Filter Kategori dan Pencarian*


![Gambar 4. 6 Halaman Detail Produk dan Pilihan Variasi Ukuran Bibit](screenshots/05_detail_produk.png)
*Gambar 4. 6 Halaman Detail Produk dan Pilihan Variasi Ukuran Bibit*


![Gambar 4. 7 Halaman Keranjang Belanja Pelanggan](screenshots/06_keranjang_belanja.png)
*Gambar 4. 7 Halaman Keranjang Belanja Pelanggan*

Pada halaman checkout (Gambar 4.8), pelanggan mengisi alamat pengiriman dengan daftar provinsi dan kabupaten/kota yang dimuat dari dataset wilayah JSON lokal pada OngkirController. Dikarenakan layanan API ongkos kirim pihak ketiga (BinderByte) mengalami kendala keterbatasan kuota kredit (HTTP 400 Credit tidak cukup), perhitungan tarif kurir (JNE, TIKI, POS Indonesia, dan Kurir Khusus Bibit Beroksigen) diimplementasikan menggunakan perhitungan tarif simulasi yang stabil sehingga total tagihan terhitung otomatis tanpa kegagalan jaringan.


![Gambar 4. 8 Halaman Checkout Pengisian Alamat dan Pemilihan Kurir](screenshots/07_checkout_ongkir.png)
*Gambar 4. 8 Halaman Checkout Pengisian Alamat dan Pemilihan Kurir*


### 4.1.3 Integrasi Payment Gateway Midtrans dan Dashboard Pelanggan

Setelah pesanan dibuat pada CheckoutController::process(), aplikasi menghubungi Midtrans Snap API menggunakan server key terkonfigurasi untuk mendapatkan snap_token dan menyimpan referensi transaksi ke tabel payments. Pada halaman pembayaran (Gambar 4.9), menekan tombol "Bayar Sekarang" membuka jendela pop-up Midtrans Snap (Gambar 4.10) yang mendukung QRIS, GoPay, Virtual Account (BCA, Mandiri, BNI, BRI, Permata), kartu, dan Google Pay. Sistem menyediakan dua mekanisme sinkronisasi status: webhook asinkron melalui MidtransWebhookController dan sinkronisasi aktif via \Midtrans\Transaction::status() saat halaman pembayaran dimuat ulang.


![Gambar 4. 9 Halaman Ringkasan Tagihan dan Tombol Pembayaran Midtrans](screenshots/08a_halaman_pembayaran.png)
*Gambar 4. 9 Halaman Ringkasan Tagihan dan Tombol Pembayaran Midtrans*


![Gambar 4. 10 Antarmuka Pop-Up Midtrans Snap Multi-Metode (QRIS & Virtual Account)](screenshots/08_pembayaran_midtrans.png)
*Gambar 4. 10 Antarmuka Pop-Up Midtrans Snap Multi-Metode (QRIS & Virtual Account)*

Setelah pembayaran berhasil terverifikasi (settlement/capture), status pembayaran berubah menjadi berhasil, status pesanan menjadi diproses, stok pada tabel stocks otomatis berkurang sesuai jumlah item, serta tercatat riwayat keluar di tabel stock_movements. Pelanggan dapat memantau seluruh riwayat transaksi, status pengiriman, serta nomor resi melalui Dashboard Pelanggan (Gambar 4.11).


![Gambar 4. 11 Halaman Dashboard Pelanggan dan Riwayat Pesanan](screenshots/09_dashboard_pelanggan.png)
*Gambar 4. 11 Halaman Dashboard Pelanggan dan Riwayat Pesanan*


### 4.1.4 Implementasi Keamanan Kontrol Akses (RBAC) dan Basis Data

Pengendalian hak akses ditegakkan di sisi server melalui RoleMiddleware (app/Http/Middleware/RoleMiddleware.php). Seluruh rute panel admin (/admin/*) dilindungi oleh middleware auth dan role:admin, sedangkan rute dashboard pelanggan dilindungi oleh role:customer. Apabila akun pelanggan mencoba mengakses URL halaman admin secara langsung, sistem memblokir permintaan dengan halaman respons HTTP 403 Unauthorized Access (Gambar 4.12). Selain itu, rute /payment/{order} memeriksa kecocokan $order->user_id !== Auth::id() untuk mencegah celah Insecure Direct Object Reference (IDOR). Seluruh struktur 17 tabel basis data MySQL yang terimplementasi pada phpMyAdmin ditunjukkan pada Gambar 4.13.


![Gambar 4. 12 Respons Sistem HTTP 403 Unauthorized Access Saat Akses Lintas Peran](screenshots/10_akses_ditolak_403.png)
*Gambar 4. 12 Respons Sistem HTTP 403 Unauthorized Access Saat Akses Lintas Peran*


![Gambar 4. 13 Struktur Basis Data budidaya_bibit pada phpMyAdmin](screenshots/17_database_phpmyadmin.png)
*Gambar 4. 13 Struktur Basis Data budidaya_bibit pada phpMyAdmin*


### 4.1.5 Implementasi Antarmuka Administrator

Administrator memiliki dashboard khusus (Gambar 4.14) yang menyajikan ringkasan total pesanan, total pendapatan, jumlah pelanggan terdaftar, dan grafik pendapatan 7 hari terakhir menggunakan Chart.js yang diperbarui secara dinamis. Administrator dapat mengelola data master bibit ikan beserta foto produk (Gambar 4.15), mengatur variasi ukuran dan harga jual per ekor (Gambar 4.16), serta memperbarui stok panen masuk/keluar beserta catatan mutasi stok (Gambar 4.17).


![Gambar 4. 14 Dashboard Administrator dengan Grafik Pendapatan 7 Hari Terakhir](screenshots/11_dashboard_admin.png)
*Gambar 4. 14 Dashboard Administrator dengan Grafik Pendapatan 7 Hari Terakhir*


![Gambar 4. 15 Halaman Manajemen Data Master Bibit Ikan](screenshots/12_admin_bibit_ikan.png)
*Gambar 4. 15 Halaman Manajemen Data Master Bibit Ikan*


![Gambar 4. 16 Halaman Pengaturan Ukuran dan Harga Bibit Ikan](screenshots/13_admin_ukuran_harga.png)
*Gambar 4. 16 Halaman Pengaturan Ukuran dan Harga Bibit Ikan*


![Gambar 4. 17 Halaman Manajemen Stok dan Indikator Ketersediaan Bibit](screenshots/14_admin_stok_bibit.png)
*Gambar 4. 17 Halaman Manajemen Stok dan Indikator Ketersediaan Bibit*

Untuk operasional transaksi, halaman Daftar Pesanan (Gambar 4.18) dan Detail Pesanan (Gambar 4.19) memungkinkan admin memverifikasi status pembayaran lunas, memperbarui status pengiriman (diproses, dikemas, dikirim, selesai), serta menginput nomor resi pengiriman. Seluruh transaksi sah dan mutasi stok masuk/keluar dirangkum pada halaman Laporan Penjualan & Stok dengan filter rentang tanggal (Gambar 4.20).


![Gambar 4. 18 Halaman Daftar Pesanan Masuk Administrator](screenshots/15_admin_daftar_pesanan.png)
*Gambar 4. 18 Halaman Daftar Pesanan Masuk Administrator*


![Gambar 4. 19 Halaman Detail Pesanan, Update Status, dan Input Nomor Resi](screenshots/15b_admin_detail_pesanan.png)
*Gambar 4. 19 Halaman Detail Pesanan, Update Status, dan Input Nomor Resi*


![Gambar 4. 20 Halaman Laporan Penjualan dan Pergerakan Stok](screenshots/16_admin_laporan.png)
*Gambar 4. 20 Halaman Laporan Penjualan dan Pergerakan Stok*


### 4.1.6 Persiapan Deployment ke Shared Hosting

Agar sistem siap diunggah dan dijalankan pada lingkungan shared hosting (cPanel), telah disiapkan penyesuaian teknis pada kode dan panduan konfigurasi sebagai berikut: (1) pemaksaan skema HTTPS otomatis saat aplikasi berjalan di lingkungan produksi melalui URL::forceScheme('https') pada AppServiceProvider; (2) penyediaan aset statis CSS/JS terkompilasi pada public/build agar server shared hosting tidak memerlukan Node.js; (3) penyalinan file gambar produk ke public/storage/fish_seeds sebagai cadangan apabila fungsi symlink tidak diizinkan oleh penyedia hosting; (4) penyediaan berkas dump basis data budidaya_bibit.sql siap impor ke phpMyAdmin; serta (5) pengaturan parameter .env produksi (APP_ENV=production, APP_DEBUG=false, APP_URL, GOOGLE_REDIRECT_URI mengarah ke domain HTTPS, serta Notification URL Midtrans diarahkan ke https://domain/api/midtrans/webhook).


## 4.2 Pengujian Sistem


### 4.2.1 Deskripsi dan Prosedur Pengujian

Pengujian dilakukan menggunakan metode Black Box Testing yang berfokus pada kesesuaian masukan dan keluaran fungsional, pengujian autentikasi Google SSO, pengujian kontrol akses dan keamanan aplikasi web, serta pengujian integrasi payment gateway Midtrans Sandbox. Selain pengujian interaktif melalui browser Chrome pada server lokal (http://127.0.0.1:8000), seluruh skenario inti diverifikasi ulang melalui automated feature testing menggunakan PHPUnit (tests/Feature/SkripsiSystemTest.php dan ExampleTest.php) dengan basis data terisolasi sehingga hasilnya objektif dan dapat direproduksi.


### 4.2.2 Data Hasil Pengujian

Hasil pengujian fungsional sistem (Black Box Testing) terhadap 20 skenario pelanggan dan administrator disajikan pada Tabel 4.1.


**Tabel 4. 1 Data Hasil Pengujian Fungsional Sistem (Black Box Testing)**

| No | Skenario Pengujian | Hasil yang Diharapkan | Hasil yang Didapatkan | Status |
| --- | --- | --- | --- | --- |
| 1 | Pelanggan membuka halaman beranda (/) | Tampil halaman beranda dan daftar bibit unggulan aktif beserta stok real-time | Halaman beranda tampil normal (HTTP 200) lengkap dengan badge Ready dan HABIS | Sesuai |
| 2 | Pelanggan membuka halaman katalog (/katalog) | Daftar bibit ikan aktif tampil dengan informasi harga, terjual, dan stok | Seluruh 5 produk aktif tampil dengan paginasi dan foto produk | Sesuai |
| 3 | Pelanggan mencari bibit dengan kata kunci 'Lele' | Hanya produk yang mengandung kata 'Lele' yang ditampilkan | Ikan Lele Sangkuriang tampil dan produk lain tersaring | Sesuai |
| 4 | Pelanggan memfilter kategori 'Ikan Gurame' | Hanya produk kategori Ikan Gurame yang ditampilkan | Ikan Gurame Soang tampil sesuai filter kategori | Sesuai |
| 5 | Pelanggan membuka detail produk (/katalog/2) | Tampil variasi ukuran (2-3 cm, 3-5 cm, 5-7 cm), harga per ukuran, dan stok | Detail produk dan seluruh variasi ukuran beserta stok tampil akurat | Sesuai |
| 6 | Pelanggan menambah item valid ke keranjang | Item tersimpan di session cart dan badge keranjang bertambah | Item berhasil masuk keranjang dengan pesan sukses | Sesuai |
| 7 | Pelanggan menambah item melebihi sisa stok | Sistem menolak penambahan dan menampilkan pesan stok tidak cukup | Penambahan ditolak dengan pesan error sisa stok tersedia | Sesuai |
| 8 | Pelanggan memperbarui jumlah (qty) item di keranjang | Jumlah dan subtotal di keranjang diperbarui | Qty berubah dari 500 menjadi 1.000 ekor dan total dihitung ulang | Sesuai |
| 9 | Pelanggan menghapus item dari keranjang | Item terhapus dari session keranjang | Item berhasil dihapus dan daftar keranjang kosong | Sesuai |
| 10 | Sistem memuat daftar provinsi (/api/provinces) dan kota (/api/cities/14) | Mengembalikan JSON daftar provinsi dan kabupaten/kota | JSON 38 provinsi dan daftar kabupaten/kota Riau termuat HTTP 200 | Sesuai |
| 11 | Pelanggan memilih kurir TIKI pada halaman checkout (/api/check-ongkir) | Mengembalikan opsi layanan kurir (REG, ONS, ECO) dan menghitung total tagihan | Layanan TIKI REG (Rp 17.000) tampil dan total tagihan otomatis menjadi Rp 92.000 | Sesuai |
| 12 | Pelanggan melakukan submit checkout pesanan | Data alamat, pesanan (status pending), item pesanan, dan payment (menunggu) tersimpan | Order, Address, OrderItem, dan Payment tersimpan di DB dan redirect ke /payment/{id} | Sesuai |
| 13 | Pelanggan membuka Dashboard (/dashboard) | Tampil riwayat pesanan pelanggan beserta status pembayaran dan nomor resi | Daftar pesanan milik akun login tampil lengkap dengan status Lunas dan nomor resi | Sesuai |
| 14 | Admin membuka Dashboard (/admin/dashboard) & endpoint chart | Tampil statistik pesanan, pendapatan, pelanggan, dan grafik 7 hari terakhir | Statistik dan JSON chart-data termuat HTTP 200 dan Chart.js tergambar | Sesuai |
| 15 | Admin menambah data bibit ikan baru (/admin/fish-seeds) | Data bibit baru beserta foto tersimpan di basis data | Data 'Ikan Patin Siam' tersimpan ke tabel fish_seeds dan redirect sukses | Sesuai |
| 16 | Admin menambah variasi ukuran dan harga (/admin/fish-seed-sizes) | Ukuran dan harga per ekor tersimpan dan terhubung ke bibit ikan | Ukuran 3-5 cm dengan harga Rp 450 tersimpan ke tabel fish_seed_sizes | Sesuai |
| 17 | Admin menambah stok masuk panen (/admin/stocks) | Jumlah stok pada tabel stocks bertambah dan riwayat stock_movements tercatat | Stok bertambah dari 5.000 menjadi 6.000 ekor dan mutasi 'Panen Kolam A' tercatat | Sesuai |
| 18 | Admin memperbarui status pesanan menjadi 'dikirim' & input nomor resi | Status pesanan berubah dan nomor resi tampil di dashboard pelanggan | Status diperbarui menjadi 'dikirim' dan resi 'TIKI-88990011' tersimpan | Sesuai |
| 19 | Admin membuka laporan penjualan & mutasi stok (/admin/reports) | Tampil total pendapatan pesanan non-pending/batal serta log pergerakan stok | Laporan penjualan (Rp 730.000) dan pergerakan stok tampil sesuai rentang tanggal | Sesuai |
| 20 | Pengguna menekan tombol Logout (/logout) | Sesi autentikasi dihapus, token CSRF diregenerasi, dan kembali ke beranda | Sesi berakhir (guest) dan diarahkan kembali ke halaman utama | Sesuai |

Hasil pengujian autentikasi Single Sign-On (SSO) Google, login manual, dan perlindungan rate limiting terhadap serangan brute force disajikan pada Tabel 4.2.


**Tabel 4. 2 Hasil Pengujian Autentikasi SSO Google, Login Manual, dan Rate Limiting**

| No | Skenario Pengujian | Hasil yang Diharapkan | Hasil yang Didapatkan | Status |
| --- | --- | --- | --- | --- |
| 1 | Pelanggan klik tombol 'Lanjutkan dengan Google' (/auth/google) | Sistem mengarahkan pengguna ke endpoint OAuth 2.0 accounts.google.com | Redirect HTTP 302 menuju halaman otorisasi Google Sign-In untuk aplikasi gopal fish | Sesuai |
| 2 | Callback Google SSO untuk email pelanggan baru (/auth/google/callback) | Akun baru otomatis dibuat dengan google_id terisi, password null, dan role 'customer' | User faldi.sso@gmail.com terbuat di DB dengan role='customer', password=null, dan langsung login | Sesuai |
| 3 | Callback Google SSO untuk email yang sudah terdaftar | Sistem menautkan google_id ke akun yang sudah ada tanpa membuat duplikat | Kolom google_id terbarui pada akun user@user.com dan sesi login berhasil | Sesuai |
| 4 | Callback Google SSO gagal / ditolak (OAuth exception) | Sistem menangani galat aman tanpa menampilkan stack trace dan kembali ke /login | Pengguna tetap guest, diarahkan ke /login dengan pesan error berbahasa Indonesia | Sesuai |
| 5 | Login manual menggunakan akun Admin valid (admin@admin.com) | Autentikasi berhasil dan diarahkan ke /admin/dashboard | Berhasil login sebagai Administrator dan diarahkan ke /admin/dashboard | Sesuai |
| 6 | Login manual menggunakan akun Pelanggan valid (user@user.com) | Autentikasi berhasil dan diarahkan ke halaman beranda (/) | Berhasil login sebagai Pelanggan dan diarahkan ke / | Sesuai |
| 7 | Login manual menggunakan kata sandi salah | Login ditolak dan menampilkan pesan kesalahan validasi | Login ditolak dan muncul pesan error pada kolom email | Sesuai |
| 8 | Percobaan login salah berulang melebihi 5 kali dalam 1 menit | Rate limiter memblokir percobaan ke-6 untuk mencegah brute force | Percobaan ke-1 s.d. ke-5 ditolak validasi, percobaan ke-6 diblokir HTTP 429 Too Many Requests | Sesuai |

Hasil pengujian kontrol akses (RBAC) berbasis peran serta pengujian keamanan aplikasi web terhadap 11 skenario disajikan pada Tabel 4.3.


**Tabel 4. 3 Hasil Pengujian Kontrol Akses (RBAC) dan Keamanan Aplikasi Web**

| No | Skenario Pengujian | Hasil yang Diharapkan | Hasil yang Didapatkan | Status |
| --- | --- | --- | --- | --- |
| 1 | Pengguna tanpa login (guest) mengakses /dashboard | Akses ditolak middleware auth dan dialihkan ke /login | Dialihkan HTTP 302 ke halaman /login | Sesuai |
| 2 | Pengguna tanpa login mengakses /admin/dashboard | Akses ditolak middleware auth dan dialihkan ke /login | Dialihkan HTTP 302 ke halaman /login | Sesuai |
| 3 | Pengguna tanpa login mengakses /cart dan /checkout | Akses ditolak middleware auth dan dialihkan ke /login | Seluruh rute keranjang & checkout dialihkan ke /login | Sesuai |
| 4 | Pelanggan (customer) mengakses /admin/dashboard secara langsung | Akses ditolak RoleMiddleware dengan status HTTP 403 | Ditolak dengan respons HTTP 403 Unauthorized Access | Sesuai |
| 5 | Pelanggan mengakses menu master & transaksi admin (/admin/fish-seeds, stocks, orders, reports) | Seluruh rute panel admin menolak akses peran customer (HTTP 403) | Seluruh 4 rute admin mengembalikan status HTTP 403 Forbidden | Sesuai |
| 6 | Admin mengakses halaman dashboard khusus pelanggan (/dashboard) | Akses ditolak RoleMiddleware dengan status HTTP 403 | Ditolak dengan respons HTTP 403 Unauthorized Access | Sesuai |
| 7 | Anti-IDOR: Pelanggan A mencoba membuka /payment/{id} milik Pelanggan B | Sistem memverifikasi user_id pesanan dan menolak akses (HTTP 403) | Permintaan ditolak status HTTP 403 karena order->user_id != Auth::id() | Sesuai |
| 8 | Isolasi Riwayat Pesanan pada Dashboard Pelanggan | Pelanggan A tidak dapat melihat daftar pesanan milik Pelanggan B | Query where('user_id', Auth::id()) hanya menampilkan pesanan milik sendiri | Sesuai |
| 9 | Uji injeksi SQL pada input pencarian katalog (?search=' OR '1'='1) | Payload tidak mengeksekusi query SQL mentah dan data tetap aman | Eloquent Parameter Binding memperlakukan payload sebagai string literal (HTTP 200, 0 kebocoran) | Sesuai |
| 10 | Uji Cross-Site Scripting (?search=<script>alert("XSS")</script>) | Script tidak dieksekusi oleh browser dan di-escape menjadi teks | Blade template {{ }} meng-escape tag <script> dengan aman | Sesuai |
| 11 | Verifikasi enkripsi kata sandi dan kesiapan HTTPS produksi | Kata sandi tersimpan dalam bentuk hash Bcrypt dan URL produksi mendukung HTTPS | Hash::check() valid (bukan plaintext) dan URL::forceScheme('https') aktif di production | Sesuai |

Hasil pengujian integrasi Payment Gateway Midtrans (pembuatan Snap Token dan penanganan notifikasi webhook dengan verifikasi SHA-512 serta idempotency) disajikan pada Tabel 4.4.


**Tabel 4. 4 Hasil Pengujian Integrasi Payment Gateway Midtrans**

| No | Skenario Pengujian | Hasil yang Diharapkan | Hasil yang Didapatkan | Status |
| --- | --- | --- | --- | --- |
| 1 | Pembuatan Snap Token saat checkout dengan Midtrans Sandbox | Snap Token terbit dan jendela pop-up Midtrans Snap terbuka | Snap Token tersimpan di tabel payments dan pop-up pembayaran QRIS/VA muncul | Sesuai |
| 2 | Webhook Midtrans status 'settlement' dengan signature SHA-512 valid | Pembayaran menjadi 'berhasil', pesanan 'diproses', stok berkurang, StockMovement tercatat | Status payment=berhasil, order=diproses, stok berkurang 5.000->4.500, mutasi 'out' 500 tercatat | Sesuai |
| 3 | Webhook Midtrans status 'pending' dengan signature valid | Status pembayaran tetap bertahan pada 'menunggu' | Status payment tetap 'menunggu' dan stok belum dikurangi | Sesuai |
| 4 | Webhook Midtrans status 'expire' dengan signature valid | Status pembayaran menjadi 'kedaluwarsa' dan pesanan 'dibatalkan' | Status payment=kedaluwarsa dan order=dibatalkan otomatis | Sesuai |
| 5 | Webhook Midtrans status 'cancel' atau 'deny' dengan signature valid | Status pembayaran menjadi 'gagal' dan pesanan 'dibatalkan' | Status payment=gagal dan order=dibatalkan otomatis | Sesuai |
| 6 | Idempotency: Webhook 'settlement' yang sama dikirim dua kali | Notifikasi kedua diabaikan dan stok tidak terpotong dua kali | Respons 'Payment already processed', sisa stok tetap 4.500 ekor (tidak terpotong ganda) | Sesuai |
| 7 | Webhook dengan signature_key SHA-512 palsu / dimodifikasi | Permintaan ditolak (HTTP 403) dan status pesanan tidak berubah | Ditolak HTTP 403 'Invalid signature' dan status payment tetap 'menunggu' | Sesuai |
| 8 | Webhook dengan order_id yang tidak terdaftar di sistem | Permintaan ditolak dengan status HTTP 404 | Ditolak HTTP 404 'Order not found' | Sesuai |

Rekapitulasi seluruh 47 skenario dari 4 kelompok pengujian ditunjukkan pada Tabel 4.5, dan bukti hasil eksekusi pengujian otomatis PHPUnit (19 test cases dengan 150 assertions lulus dalam 2,53 detik) ditunjukkan pada Gambar 4.21.


**Tabel 4. 5 Rekapitulasi Hasil Pengujian Sistem**

| No | Kelompok Pengujian | Jumlah Skenario | Berhasil | Persentase |
| --- | --- | --- | --- | --- |
| 1 | Pengujian Fungsional Sistem (Black Box Testing) | 20 | 20 | 100% |
| 2 | Pengujian Autentikasi SSO Google, Login, & Rate Limiting | 8 | 8 | 100% |
| 3 | Pengujian Kontrol Akses (RBAC) & Keamanan Aplikasi Web | 11 | 11 | 100% |
| 4 | Pengujian Integrasi Payment Gateway Midtrans | 8 | 8 | 100% |
| Total | Keseluruhan Kelompok Pengujian | 47 | 47 | 100% |


![Gambar 4. 21 Bukti Eksekusi Pengujian Otomatis PHPUnit (19 Passed, 150 Assertions)](screenshots/18_hasil_pengujian_phpunit.png)
*Gambar 4. 21 Bukti Eksekusi Pengujian Otomatis PHPUnit (19 Passed, 150 Assertions)*


## 4.3 Analisis Data

Berdasarkan data hasil pengujian pada Tabel 4.1 hingga Tabel 4.5, seluruh 47 skenario uji di keempat kelompok pengujian (serta 19 test cases dengan 150 assertions pada PHPUnit) dinyatakan berhasil dengan persentase keberhasilan sebesar 100%. Pencapaian tersebut kemudian dievaluasi terhadap indikator keberhasilan yang telah ditetapkan pada Bab III:

1. Indikator Transaksi dan Manajemen Stok: Seluruh alur mulai dari tampilan katalog real-time (termasuk indikator stok ready, status habis, dan perhitungan produk terjual riil dari pesanan selesai), pemilihan variasi ukuran, pengelolaan keranjang, checkout, hingga pengurangan stok otomatis saat pembayaran terverifikasi telah berjalan konsisten tanpa kesalahan pencatatan. Penyesuaian fitur ongkos kirim dengan tarif simulasi lokal pada OngkirController terbukti menjaga ketersediaan proses checkout tetap 100% stabil meskipun API tarif pengiriman eksternal mengalami kendala kuota kredit.
2. Indikator Autentikasi Single Sign-On (SSO): Pengujian membuktikan bahwa Google SSO melalui Laravel Socialite (OAuth 2.0/OIDC) berhasil melakukan pengalihan aman ke Google Accounts, memetakan atribut google_id secara otomatis untuk pengguna baru maupun lama, mengunci peran awal sebagai customer, serta melindungi jalur login manual dengan rate limiting (HTTP 429 pada percobaan ke-6).
3. Indikator Kontrol Akses dan Keamanan Aplikasi Web: Penegakan otorisasi di sisi server melalui RoleMiddleware dan validasi kepemilikan data (Anti-IDOR) berhasil menolak seluruh percobaan akses lintas peran maupun akses pesanan pengguna lain dengan status HTTP 403. Selain itu, proteksi bawaan Laravel terhadap SQL Injection, XSS, CSRF, dan enkripsi kata sandi Bcrypt bekerja sesuai standar keamanan aplikasi web.
4. Indikator Keandalan Payment Gateway Midtrans: Integrasi Midtrans Snap API dan MidtransWebhookController terbukti andal dalam memperbarui status pesanan secara otomatis. Validasi SHA-512 signature berhasil menolak notifikasi palsu (HTTP 403), sedangkan pengecekan idempotency mencegah pemotongan stok berulang apabila notifikasi webhook yang sama diterima lebih dari satu kali.
5. Batasan Pengujian dan Kesiapan Shared Hosting: Perlu dicatat bahwa pengujian integrasi Midtrans pada tahap ini dijalankan pada mode Sandbox menggunakan Midtrans Simulator, dan callback Google SSO pada pengujian otomatis diverifikasi menggunakan simulasi driver Socialite serta pengalihan langsung di browser lokal. Sebelum dioperasikan secara penuh pada layanan shared hosting, pengelola wajib memastikan sertifikat SSL/HTTPS aktif pada domain produksi, mengubah APP_ENV=production dan APP_DEBUG=false, mendaftarkan URL callback produksi pada Google Cloud Console dan Midtrans Dashboard, serta mengalihkan kunci Midtrans ke mode Production apabila transaksi riil dimulai.

---

# BAB V PENUTUP


## 5.1 Kesimpulan

Berdasarkan hasil perancangan, implementasi, dan pengujian sistem yang telah dilaksanakan, diperoleh kesimpulan sebagai berikut:

1. Website penjualan budidaya bibit ikan (Gopal Fish) berhasil dirancang dan dibangun menggunakan framework Laravel 12.62.0 dan basis data MySQL dengan metode pengembangan Waterfall, sehingga mampu mengelola data bibit ikan, variasi ukuran, stok beserta mutasinya, pemesanan, serta laporan penjualan secara terintegrasi.
2. Autentikasi Single Sign-On (SSO) Google berbasis OAuth 2.0 dan OpenID Connect menggunakan Laravel Socialite berhasil diimplementasikan dan lulus seluruh 8 skenario pengujian autentikasi, termasuk pemetaan google_id otomatis, penguncian peran pelanggan, penanganan error OAuth yang aman, serta proteksi brute force rate limiting (HTTP 429).
3. Integrasi Payment Gateway Midtrans (Snap API) berhasil diterapkan untuk pembayaran digital (QRIS, GoPay, dan Virtual Account). Seluruh 8 skenario pengujian integrasi Midtrans berhasil (100%), termasuk pembaruan status otomatis, pengurangan stok dan pencatatan StockMovement saat settlement, penolakan signature palsu (HTTP 403), serta pencegahan pemotongan stok ganda (idempotency).
4. Penerapan kontrol akses berbasis peran (RoleMiddleware) dan pemeriksaan kepemilikan transaksi (Anti-IDOR) berhasil diimplementasikan dan lulus seluruh 11 skenario pengujian keamanan dengan persentase 100%, disertai ketahanan terhadap percobaan injeksi SQL dan XSS.
5. Pengujian keseluruhan menggunakan Black Box Testing terhadap 47 skenario (serta verifikasi otomatis PHPUnit sebanyak 19 test cases dan 150 assertions) menunjukkan tingkat keberhasilan 100% pada lingkungan pengembangan dan mode Sandbox, serta konfigurasi sistem telah siap untuk dideploy pada layanan shared hosting.

## 5.2 Saran

Untuk pengembangan sistem lebih lanjut pada masa mendatang, penulis memberikan saran sebagai berikut:

1. Menambahkan integrasi notifikasi otomatis melalui WhatsApp Gateway atau Email kepada pelanggan ketika pembayaran berhasil dan nomor resi pengiriman telah diinput oleh administrator.
2. Mengaktifkan kembali atau mengganti integrasi API ongkos kirim ekspedisi berbayar apabila usaha budidaya telah memiliki paket berlangganan API produksi yang stabil agar tarif pengiriman antarprovinsi mengikuti tarif kurir terbaru secara real-time.
3. Menambahkan fitur ekspor laporan penjualan dan mutasi stok ke dalam format PDF atau Excel (.xlsx) untuk mempermudah pengarsipan pembukuan usaha.
4. Melakukan pengujian keamanan lanjutan seperti Vulnerability Assessment and Penetration Testing (VAPT) serta User Acceptance Testing (UAT) secara langsung setelah sistem resmi dijalankan pada domain produksi shared hosting.

---

# DAFTAR PUSTAKA 

[1] D. Susandi, D. Karyaningsih, T. R. A. Fajrin, dan I. Hadi, "Rancang Bangun E-commerce Produk Pertanian dan Perikanan Berbasis Android," J. Sisfokom (Sistem Inf. dan Komputer), vol. 11, no. 3, pp. 387-393, 2022, doi: 10.32736/sisfokom.v11i3.1486.

[2] A. Fakhri dan T. Hidayat, "Sistem Informasi Manajemen Pembudidayaan Ikan Lele Menggunakan Metode Research and Development," J. Sist. Inf., vol. 8, no. 1, pp. 53-58, 2021.

[3] E. Sholihah dan R. Nurhapsari, "Percepatan Implementasi Digital Payment Pada UMKM: Intensi Pengguna QRIS Berdasarkan Technology Acceptance Model," Nominal Barom. Ris. Akunt. dan Manaj., vol. 12, no. 1, pp. 1-12, 2023, doi: 10.21831/nominal.v12i1.52480.

[4] T. Mary dan N. Febriyani, "Peningkatan Keamanan Sistem Informasi Berbasis Laravel 12 dengan Rate Limiting dan Role-Based Access Control (RBAC)," JTEKSIS, vol. 7, no. 3, pp. 473-481, Jul. 2025, doi: 10.47233/jteksis.v7i3.1976.

[5] Rismayani, F. H. Saputra, dan Mashud, "Perancangan E-Marketspace Teripang dengan Web Information System Development Methodology," Saturnus J. Teknol. dan Sist. Inf., vol. 3, no. 1, pp. 144-153, 2025, doi: 10.61132/saturnus.v3i2.734.

[6] A. Kristiyanto, I. Rohmawati, Z. Andriansah, dan I. Ahmad, "Penerapan Website E-commerce Guna Meningkatkan Penjualan Budidaya Ikan Desa Bugel Kecamatan Padarincang," J. AbdiMas Nusa Mandiri, vol. 7, no. 2, pp. 143-148, 2025, doi: 10.33480/abdimas.v7i2.6395.

[7] R. Auliya, A. A. Prabowo, R. Parlika, J. Shodiq, dan M. R. Waskito, "Perancangan Sistem Informasi Jual Beli Ikan Cupang Berbasis Website," JSTIE (Jurnal Sarj. Tek. Inform.), vol. 9, no. 3, pp. 119-125, 2021, doi: 10.12928/jstie.v9i3.19553.

[8] R. Rahimullaily, C. L. Virgo, dan A. I. Suryani, "Aplikasi Pengolahan Data Penjualan Ikan Laut Menggunakan Metode Fifo," Technol. J. Ilm., vol. 13, no. 3, p. 220, 2022, doi: 10.31602/tji.v13i3.7403.

[9] A. Rachman, N. Julianti, dan S. Arkoyah, "Challenges and Opportunities for QRIS Implementation as a Digital Payment System in Indonesia," EkBis J. Ekon. dan Bisnis, vol. 8, no. 1, pp. 1-13, 2024.

[10] B. Anugrah dan E. Maiyana, "Pengembangan Sistem Penjualan dan Pembudidayaan Ikan Hias Berbasis Web: Inovasi Teknologi untuk Keberlanjutan Bisnis," J. Inf. Syst. Educ. Dev., vol. 2, no. 3, pp. 8-13, 2024.

[11] F. A. Triwahyudi dan I. Yuhertiana, "The Use of Quick Response Code Indonesian Standard (QRIS) As A Digital Payment System: A Bibliometric Analysis," J. Econ. Business, Account., vol. 7, no. 4, pp. 7334-7346, 2024.

[12] N. Wahyudin, N. Herlissha, Christianingrum, dan D. R. Aldiesi, "The Utilization of E-commerce and QRIS as Digital Payment Tools to Improve Sales Performance through Competitive Advantage in MSME," J. Consum. Sci., vol. 7, no. 2, pp. 134-147, 2022.

[13] I. K. D. Senapartha, "Implementasi Single Sign-On Menggunakan Google Identity, REST dan OAuth 2.0 Berbasis Scrum," J. Tek. Inform. dan Sist. Inf., vol. 7, no. 2, pp. 307-320, 2021, doi: 10.28932/jutisi.v7i2.3437.

[14] C. Mainka, V. Mladenov, J. Schwenk, dan T. Wich, "SoK: Single Sign-On Security - An Evaluation of OpenID Connect," Proc. 2nd IEEE Eur. Symp. Secur. Privacy (EuroS&P), pp. 251-266, 2017.

[15] T. Moore, "The NIST Cybersecurity Framework (CSF) 2.0," Natl. Inst. Stand. Technol., 2024.

[16] S. Fugkeaw, "Achieving Decentralized and Dynamic SSO-Identity Access Management System for Multi-Application Outsourced in Cloud," IEEE Access, vol. 11, pp. 25480-25491, 2023.

[17] S. Fugkeaw, S. Rattagool, P. Jiangthiranan, dan P. Pholwiset, "FPRESSO: Fast and Privacy-Preserving SSO Authentication With Dynamic Load Balancing for Multi-Cloud-Based Web Applications," IEEE Access, vol. 12, pp. 157888-157900, 2024.

[18] P. K. Luhukay dan E. Mailoa, "Pengembangan Sistem Informasi Penjualan Menggunakan Framework Laravel," J. Mnemon., vol. 7, no. 2, pp. 234-240, 2024.

[19] D. N. Azizah, L. D. Chandra, M. G. Gumelar, dan W. Kuntari, "Implementasi Framework Laravel dalam Pembuatan Website Segitiga Motor dengan Metode Waterfall," Mars J. Tek. Mesin, Ind. Elektro dan Ilmu Komput., vol. 2, no. 6, pp. 183-191, 2024.

[20] I. P. G. T. Putra, I. M. B. Adnyana, dan M. A. B. Saputra, "Sistem Informasi Pemesanan dan Pengelolaan Barang Berbasis Framework Laravel (Studi Kasus: UD. Merta Nugraha)," Semin. Has. Penelit. Inform. dan Komput., vol. 1, no. 1, pp. 462-467, 2024.
