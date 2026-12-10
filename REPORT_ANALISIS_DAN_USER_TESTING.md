# Laporan Analisis Kode & Skenario User Testing (UAT)
**Proyek:** Sistem Pencatatan & Pelayanan Surat Warga — Kelurahan Bumirejo  
**Direktori:** `/home/mubarok/Desktop/htdocs/Web-pencatatan-kelurahan-bumirejo-1`  
**Tanggal Analisis:** 10 Desember 2026  

---

## 1. Ringkasan Eksekutif

Aplikasi **Buku Pencatatan Pelayanan Surat Warga Kelurahan Bumirejo** dibangun menggunakan framework **CodeIgniter 4 (`^4.7`)** dengan **PHP `^8.2`** (teruji pada PHP `8.3.6`) dan database **SQLite3** (`writable/database.db`). Aplikasi ini berfungsi untuk mencatat, memantau status, memfilter, dan mencetak register permohonan surat warga dengan dukungan 3 role pengguna (`admin`, `pejabat`, dan `warga`).

Dari hasil analisis seluruh kode sumber, fungsionalitas utama **CRUD pencatatan surat, pencarian/filter, statistik KPI, quick status update, dan cetak register** sudah tersedia dan bebas dari syntax error (`php -l` lulus di semua file `app/`). Namun, ditemukan **beberapa celah keamanan kritis dan bug fungsional** yang perlu segera diperbaiki sebelum aplikasi digunakan di lingkungan produksi, terutama terkait **bypass autentikasi melalui route alias (`/` dan `/surat/*`)**, **tidak adanya otorisasi role di Controller**, **link sidebar admin yang mengarah ke 404 (`/agenda/create`)**, serta **CSRF filter yang masih dinonaktifkan**.

---

## 2. Arsitektur & Inventaris Kode

### 2.1 Teknologi & Konfigurasi Inti
| Komponen | Detail Implementasi | Sumber File |
|---|---|---|
| Framework | CodeIgniter 4 (`codeigniter4/framework ^4.7`) | `composer.json` |
| Database Default | SQLite3 (`writable/database.db`) | `app/Config/Database.php` |
| Database Testing | SQLite3 `:memory:` (prefix `db_`) | `app/Config/Database.php` |
| Session Driver | `FileHandler` (`writable/session`, expire `7200` detik) | `app/Config/Session.php` |
| Timezone & Locale | `appTimezone = 'UTC'`, `defaultLocale = 'en'` | `app/Config/App.php` |
| Auto Routing | `false` (hanya route terdaftar di `Routes.php`) | `app/Config/Routing.php` |
| Frontend UI | Tailwind CSS CDN (login, layout, index) & Bootstrap 5.3.2 CDN (create, edit, detail, print) + SweetAlert2 + FontAwesome | `app/Views/**` |

### 2.2 Struktur Modul & Endpoint
| Komponen | File | Fungsi Utama |
|---|---|---|
| Routing | `app/Config/Routes.php` | Mendefinisikan route `/`, `/agenda/*`, `/surat/*`, `/login`, `/login/process`, `/logout`. |
| Filter | `app/Config/Filters.php`, `app/Filters/AuthFilter.php` | Validasi session `logged_in` untuk pola URI `agenda` dan `agenda/*`. |
| Auth Controller | `app/Controllers/AuthController.php` | `login()`, `processLogin()` (verifikasi NIK + `password_verify`), `logout()`. |
| Agenda Controller | `app/Controllers/AgendaController.php` | `index()`, `create()`, `store()`, `edit($id)`, `update($id)`, `updateStatus($id)`, `delete($id)`, `getDetail($id)`, `detailView($id)`, `print()`. |
| Models | `app/Models/AgendaModel.php`, `app/Models/UserModel.php` | Validasi input permohonan surat, `generateNomorAgenda()`, `getStats()`, manajemen data `users`. |
| Migrations | `2026-09-29-000001_CreateAgendaTable.php`, `2026-11-16-183554_CreateUsersTable.php` | Membuat tabel `agenda_umum` dan `users`, serta menambah kolom `user_id` dan `disetujui_oleh` pada `agenda_umum`. |
| Seeders | `AgendaSeeder.php`, `UserRoleSeeder.php`, `UserSeeder.php` | Data contoh 7 permohonan surat dan akun demo untuk 3 role. |
| Views | `layouts/app.php`, `auth/login.php`, `agenda/{index,create,edit,detail,print}.php` | Antarmuka pengguna per halaman. |

### 2.3 Hasil Pemeriksaan Awal (Syntax & Automated Tests)
1. **PHP Syntax Check (`php -l` pada seluruh file `.php` di `app/`)**: **LULUS** (tidak ada syntax error).
2. **PHPUnit (`./vendor/bin/phpunit`)**:
   - Menjalankan 3 file test bawaan starter CI4 (`tests/unit/HealthTest.php`, `tests/database/ExampleDatabaseTest.php`, `tests/session/ExampleSessionTest.php`).
   - Hasil: **5 Tests, 7 Assertions lulus**, namun keluar dengan kode `1` karena **1 PHPUnit Warning** (`No code coverage driver available` sementara `phpunit.dist.xml` menyetel `failOnWarning="true"`).
   - **Cakupan Pengujian Aplikasi**: **0%** fitur aplikasi (`AuthController`, `AgendaController`, `AgendaModel`, `AuthFilter`) yang memiliki unit/feature test otomatis.

---

## 3. Temuan Analisis Kode (Bug, Keamanan, & Inkonsistensi)

### 3.1 Temuan Kritis & Tinggi (Keamanan & Fungsional Utama)

| ID | Tingkat | Lokasi Kode | Deskripsi Masalah & Dampak | Rekomendasi Perbaikan |
|---|---|---|---|---|
| **F-01** | **KRITIS** | `app/Config/Filters.php:92-94`<br>`app/Config/Routes.php:8-32` | **Bypass Autentikasi pada Route `/` dan `/surat/*`**: `Filters::$filters` hanya memasang `'auth'` pada `['agenda', 'agenda/*']`. Route `'/'` dan seluruh alias `'/surat'` & `'/surat/*'` (termasuk `tambah`, `store`, `edit`, `update`, `delete`, `update-status`, `detail`, `print`) **tidak melewati `AuthFilter`**, sehingga dapat diakses penuh oleh user anonim tanpa login. | Tambahkan `'/'`, `'surat'`, `'surat/*'` ke filter `'auth'` pada `Filters.php` (atau gunakan global filter dengan `except => ['login', 'login/*', 'logout']`). |
| **F-02** | **KRITIS** | `app/Controllers/AgendaController.php` (seluruh method CRUD) | **Tidak Ada Otorisasi Role (RBAC) di Backend**: Pembatasan aksi hanya disembunyikan di UI (`layouts/app.php`, `agenda/index.php`). Controller tidak memeriksa `session()->get('role')`. User `warga` atau `pejabat` dapat langsung mengakses `/agenda/edit/{id}`, `/agenda/delete/{id}`, `POST /agenda/update/{id}`, atau `POST /agenda/update-status/{id}`. | Terapkan pengecekan role di Controller atau buat `RoleFilter` khusus (mis. hanya `admin` yang boleh `edit`, `update`, `delete`; `admin`/`pejabat` untuk `updateStatus`). |
| **F-03** | **TINGGI** | `app/Views/layouts/app.php:42`<br>`app/Config/Routes.php:13` | **Broken Link Sidebar Admin (404 Not Found)**: Menu sidebar *"Input Register Baru"* untuk role `admin` mengarah ke `/agenda/create`, padahal route yang terdaftar adalah `/agenda/tambah` dan `/surat/tambah`. | Ubah link pada `layouts/app.php:42` menjadi `/agenda/tambah` (atau tambahkan route `/agenda/create`). |
| **F-04** | **TINGGI** | `app/Config/Filters.php:69`<br>`app/Config/Routes.php:21-22` | **CSRF Dinonaktifkan & Delete via HTTP GET**: Filter `'csrf'` dikomentari pada `$globals['before']`. Selain itu, aksi hapus menggunakan `GET /agenda/delete/(:num)` sehingga rentan terhadap CSRF maupun pre-fetching browser. | Aktifkan `'csrf'` di `$globals['before']` (dengan mengirim header `X-CSRF-TOKEN` pada request AJAX `toggleStatus`) dan ubah route hapus menjadi `POST`/`DELETE` dengan form `csrf_field()`. |
| **F-05** | **TINGGI** | `app/Views/agenda/detail.php:94,173` | **Tombol Edit Terbuka untuk Semua Role di Halaman Detail**: Halaman detail menampilkan tombol *"Edit Data"* kepada seluruh user termasuk `warga` dan `pejabat`, berbeda dengan halaman `index.php` yang membatasi tombol edit hanya untuk `admin`. | Bungkus tombol Edit di `detail.php` dengan kondisi `if (session()->get('role') === 'admin')`. |

### 3.2 Temuan Menengah (Bug Logika, Validasi, & Integritas Data)

| ID | Tingkat | Lokasi Kode | Deskripsi Masalah & Dampak | Rekomendasi Perbaikan |
|---|---|---|---|---|
| **F-06** | **SEDANG** | `app/Views/layouts/app.php:46-68` | **Menu Sidebar Placeholder (`href="#"`) & Tidak Ada Navigasi Mobile**: Menu *"Verifikasi Warga"* (admin), *"Monitoring & Laporan"* (pejabat), *"Ajukan Surat Baru"* & *"Riwayat Permohonan"* (warga) belum terhubung ke fitur nyata (`href="#"`). Selain itu, sidebar memakai `hidden md:flex` tanpa tombol toggle mobile, sehingga pengguna mobile tidak dapat mengakses menu maupun tombol **Keluar Sistem**. | Arahkan *"Ajukan Surat Baru"* ke `/agenda/tambah`, selesaikan/sembunyikan menu yang belum siap, dan tambahkan mobile drawer/menu logout di topbar. |
| **F-07** | **SEDANG** | `app/Controllers/AgendaController.php:328-331` vs `48-55` | **Ketidakonsistenan Filter Tanggal di Halaman Print**: Di `index()`, filter bekerja jika hanya `tgl_awal` atau hanya `tgl_akhir` yang diisi. Di `print()`, filter tanggal hanya berjalan jika **keduanya** terisi. | Samakan logika filter parsial `tgl_awal` dan `tgl_akhir` antara `index()` dan `print()` (atau ekstrak helper query filter di `AgendaModel`). |
| **F-08** | **SEDANG** | `app/Database/Migrations/2026-11-16-183554_CreateUsersTable.php:48-61`<br>`app/Models/AgendaModel.php:15-24` | **Kolom Database Tidak Terpakai (`user_id`, `disetujui_oleh`)**: Migrasi menambahkan kolom `user_id` dan `disetujui_oleh` ke tabel `agenda_umum`, tetapi keduanya tidak dimasukkan ke `$allowedFields` `AgendaModel` dan tidak diisi saat warga membuat permohonan atau pejabat menyetujui status. Akibatnya warga tidak bisa difilter berdasarkan permohonannya sendiri (`Riwayat Permohonan`). | Tambahkan `user_id` dan `disetujui_oleh` ke `$allowedFields`, simpan `session('id')` saat `store()`, dan catat nama pejabat saat mengubah status. |
| **F-09** | **SEDANG** | `app/Models/AgendaModel.php:36,69-106` | **Validasi NIK Longgar & Potensi Duplikasi Nomor Agenda**: Kolom `instansi` (NIK pemohon) hanya divalidasi `min_length[5]|max_length[255]`, tidak mewajibkan 16 digit angka. `generateNomorAgenda()` juga rentan duplikasi jika dua admin input bersamaan (tidak ada constraint unik atau locking), serta tetap mengambil `maxNumber` lintas bulan/tahun. | Tambahkan validasi NIK (`numeric|exact_length[16]` atau sesuai kebijakan kelurahan) dan validasi `is_unique` pada `nomor_agenda`. |
| **F-10** | **SEDANG** | `app/Controllers/AgendaController.php:218` | **Handling `nomor_agenda` Kosong pada Update**: Pada `update($id)`, digunakan `$this->request->getPost('nomor_agenda') ?? $existing['nomor_agenda']`. Jika form mengirim string kosong `""`, operator `??` tidak fallback ke nilai lama. | Gunakan `?:` seperti pada `status` dan `kategori`, atau tambahkan rule `required` pada `nomor_agenda` di `AgendaModel`. |

### 3.3 Temuan Rendah (UX, Konsistensi UI, & Konfigurasi)

| ID | Tingkat | Lokasi Kode | Deskripsi Masalah & Dampak | Rekomendasi Perbaikan |
|---|---|---|---|---|
| **F-11** | **RENDAH** | `app/Config/App.php:136`<br>`app/Views/agenda/index.php:225` | **Timezone UTC & Nama Hari Bahasa Inggris**: `appTimezone` masih `'UTC'` sementara label UI menampilkan `WIB`. Pada tabel daftar surat, `date('l', ...)` menampilkan hari dalam bahasa Inggris (mis. `Thursday`) di tengah UI berbahasa Indonesia. | Set `$appTimezone = 'Asia/Jakarta'` dan format hari/bulan dalam bahasa Indonesia (`IntlDateFormatter` / mapping array hari). |
| **F-12** | **RENDAH** | `app/Views/agenda/*.php` | **Inkonsistensi Framework CSS & Layout**: `index.php` menggunakan Tailwind CSS dan meng-extend `layouts/app.php`, sedangkan `create.php`, `edit.php`, `detail.php`, dan `print.php` menggunakan Bootstrap 5 secara terpisah tanpa sidebar navigasi. | Pertimbangkan menyatukan layout atau minimal menyelaraskan pengalaman navigasi. |
| **F-13** | **RENDAH** | `app/Views/agenda/index.php:137-138,348-363` | **Highlight Shortcut Filter & Error Handling AJAX**: Shortcut *"7 Hari Terakhir"* dan *"Bulan Ini"* tidak memiliki indikator aktif saat dipilih. Pada fungsi JS `toggleStatus()`, `fetch()` tidak mengecek `response.ok` atau `.catch()`, sehingga jika server mengembalikan error (404/500), UI diam tanpa notifikasi. | Tambahkan state aktif untuk kedua shortcut dan tambahkan `.catch()` / pengecekan `!response.ok` di `toggleStatus()`. |
| **F-14** | **RENDAH** | `app/Views/agenda/print.php:186-194`<br>`app/Views/auth/login.php:27,32,40-45`<br>`database.sql` | **Data Hardcode & Artefak Repo**: Nama penandatangan di halaman cetak di-hardcode (`RATNA SARI, A.MD` & `H. DRS. BUDI SANTOSO, M.SI`). Di `login.php`, kelas `border-slate-750` tidak valid di Tailwind default, dan kredensial akun demo ditampilkan di halaman login (perlu dihapus sebelum rilis produksi). File `database.sql` di root berformat biner SQLite, bukan SQL text dump. | Jadikan nama penandatangan dinamis/konfigurasi, hapus blok akun demo untuk produksi, perbaiki class CSS, dan rapikan artefak `database.sql`. |

---

## 4. Rencana & Skenario User Testing (UAT)

### 4.1 Prasyarat & Data Akun Pengujian
Berdasarkan `app/Database/Seeds/UserRoleSeeder.php` dan `app/Views/auth/login.php`:

| Role | NIK | Password | Nama di Sistem |
|---|---|---|---|
| **Admin** | `3308090101010001` | `admin123` | Administrator Kelurahan |
| **Pejabat** | `3308090202020002` | `pejabat123` | Drs. H. Mulyono (Lurah Bumirejo) |
| **Warga** | `3308092408990001` | `warga123` | Muhammad Ivan Rizki Pratama |

*(Alternatif dari `UserSeeder.php`: Admin `1111111111111111`/`admin123`, Pejabat `2222222222222222`/`pejabat123`, Warga `3333333333333333`/`warga123`.)*

### 4.2 Matriks Hak Akses (Role-Based Access Matrix)
| Fitur / Aksi | Guest (Belum Login) | Warga | Pejabat | Admin |
|---|---|---|---|---|
| Login / Logout | Login ✅ | Logout ✅ | Logout ✅ | Logout ✅ |
| Lihat Dashboard & Daftar Surat | Ditolak ❌ *(Bug F-01: `/` & `/surat` lolos)* | ✅ | ✅ | ✅ |
| Filter, Pencarian & Lihat Detail | Ditolak ❌ *(Bug F-01)* | ✅ | ✅ | ✅ |
| Cetak Buku Register (`/agenda/print`) | Ditolak ❌ *(Bug F-01)* | ✅ | ✅ | ✅ |
| Catat Permohonan Surat Baru (`/agenda/tambah`) | Ditolak ❌ *(Bug F-01)* | ✅ | ❌ (Tombol disembunyikan di UI) | ✅ |
| Ubah Status Cepat (AJAX) | Ditolak ❌ *(Bug F-01)* | ❌ *(Bug F-02: lolos via POST langsung)* | ✅ | ✅ |
| Edit Data Permohonan | Ditolak ❌ *(Bug F-01)* | ❌ *(Bug F-02 & F-05)* | ❌ *(Bug F-02 & F-05)* | ✅ |
| Hapus Data Permohonan | Ditolak ❌ *(Bug F-01)* | ❌ *(Bug F-02)* | ❌ *(Bug F-02)* | ✅ |

---

### 4.3 Daftar Skenario User Testing

#### Modul A: Autentikasi & Manajemen Sesi (`TS-AUTH`)
| ID | Skenario Pengujian | Role / Prasyarat | Langkah Pengujian | Hasil yang Diharapkan (Expected Result) | Catatan Kondisi Kode Saat Ini | Hasil (Pass/Fail) |
|---|---|---|---|---|---|---|
| **TS-AUTH-01** | Login berhasil sebagai Admin | Guest di `/login` | 1. Buka `/login`<br>2. Masukkan NIK `3308090101010001` dan password `admin123`<br>3. Klik **Masuk Sistem** | Redirect ke `/agenda`; sidebar & topbar menampilkan role `ADMIN` dan nama `Administrator Kelurahan`. | Sesuai (`AuthController::processLogin`). | `[ ]` |
| **TS-AUTH-02** | Login berhasil sebagai Pejabat | Guest di `/login` | 1. Buka `/login`<br>2. Masukkan NIK `3308090202020002` dan password `pejabat123`<br>3. Klik **Masuk Sistem** | Redirect ke `/agenda`; topbar menampilkan role `PEJABAT`; tombol **Form Input**, **Edit**, dan **Hapus** di tabel tidak tampil. | Sesuai di `agenda/index.php`. | `[ ]` |
| **TS-AUTH-03** | Login berhasil sebagai Warga | Guest di `/login` | 1. Buka `/login`<br>2. Masukkan NIK `3308092408990001` dan password `warga123`<br>3. Klik **Masuk Sistem** | Redirect ke `/agenda`; topbar menampilkan role `WARGA`; tombol **Form Input** tampil; klik status tidak memunculkan popup ubah status. | Sesuai di `agenda/index.php`. | `[ ]` |
| **TS-AUTH-04** | Login gagal karena password salah | Guest di `/login` | 1. Masukkan NIK valid `3308090101010001`<br>2. Masukkan password salah `salah123`<br>3. Klik **Masuk Sistem** | Redirect kembali ke `/login` dengan pesan error *"Password salah!"*. | Sesuai (`AuthController.php:40-41`). | `[ ]` |
| **TS-AUTH-05** | Login gagal karena NIK tidak terdaftar | Guest di `/login` | 1. Masukkan NIK `9999999999999999` dan password sembarang<br>2. Klik **Masuk Sistem** | Redirect kembali ke `/login` dengan pesan error *"NIK tidak ditemukan!"*. | Sesuai (`AuthController.php:44-45`). | `[ ]` |
| **TS-AUTH-06** | Akses `/login` saat sudah login | User sudah login | 1. Dalam keadaan login, akses URL `/login` secara manual | Sistem otomatis mengarahkan kembali ke `/agenda` tanpa menampilkan form login. | Sesuai (`AuthController.php:12-14`). | `[ ]` |
| **TS-AUTH-07** | Logout dari sistem | User sudah login (Desktop) | 1. Klik tombol **Keluar Sistem** di kiri bawah sidebar<br>2. Coba akses `/agenda` | Session terhapus, redirect ke `/login`, akses `/agenda` ditolak kembali ke `/login`. | Catatan: di layar mobile (`< md`), tombol logout tersembunyi (F-06). | `[ ]` |

---

#### Modul B: Dashboard, KPI, Pencarian & Filter (`TS-DASH`)
| ID | Skenario Pengujian | Role / Prasyarat | Langkah Pengujian | Hasil yang Diharapkan (Expected Result) | Catatan Kondisi Kode Saat Ini | Hasil (Pass/Fail) |
|---|---|---|---|---|---|---|
| **TS-DASH-01** | Validasi akurasi KPI Cards | Login (semua role) | 1. Buka `/agenda`<br>2. Bandingkan angka pada 4 KPI card (*Total Surat Dicatat*, *Permohonan Hari Ini*, *Sedang Diproses / Siap*, *Surat Selesai Diserahkan*, dan persentase efektivitas) dengan data aktual di tabel | Angka KPI sesuai dengan jumlah seluruh data di tabel dan persentase efektivitas = `(Selesai + Siap Diambil) / Total * 100%`. | Perlu diperhatikan `App::$appTimezone` masih `UTC`, memengaruhi `date('Y-m-d')` pada pergantian hari WIB (F-11). | `[ ]` |
| **TS-DASH-02** | Pencarian berdasarkan kata kunci | Login; data seeder tersedia | 1. Ketik `Bambang` (nama) atau `3308095407950003` (NIK) atau `Melati` (alamat) atau `001` (nomor agenda) di kolom pencarian<br>2. Klik tombol Filter | Tabel hanya menampilkan baris yang cocok pada kolom nama, NIK (`instansi`), alamat, keterangan, atau nomor agenda. | Sesuai (`AgendaController.php:30-38`). | `[ ]` |
| **TS-DASH-03** | Filter kombinasi Jenis Surat dan Status | Login; data seeder tersedia | 1. Pilih *Jenis Surat* = `Surat Keterangan Usaha (SKU)`<br>2. Pilih *Status* = `Siap Diambil`<br>3. Klik tombol Filter | Tabel hanya menampilkan permohonan SKU dengan status `Siap Diambil`. | Sesuai (`AgendaController.php:40-46`). | `[ ]` |
| **TS-DASH-04** | Filter rentang tanggal & shortcut tanggal | Login; data dari beberapa hari tersedia | 1. Klik shortcut **Hari Ini**, **7 Hari Terakhir**, **Bulan Ini**, dan **Semua**<br>2. Uji input manual `tgl_awal` dan `tgl_akhir` (termasuk hanya mengisi salah satu) | Data terfilter sesuai rentang tanggal; klik **Reset Filter** mengembalikan seluruh data. | Shortcut *7 Hari Terakhir* & *Bulan Ini* tidak menampilkan highlight aktif (F-13). | `[ ]` |
| **TS-DASH-05** | Hasil pencarian kosong (Empty State) | Login | 1. Cari kata kunci yang tidak ada, mis. `ZZZZ9999`<br>2. Klik tombol Filter | Tabel menampilkan pesan *"Belum ada data pencatatan surat yang sesuai."* tanpa error PHP/JS. | Sesuai (`agenda/index.php:196-203`). | `[ ]` |
| **TS-DASH-06** | Navigasi menu sidebar Admin | Login sebagai **Admin** | 1. Klik menu **Buku Agenda Surat** di sidebar<br>2. Klik menu **Input Register Baru** di sidebar | Kedua menu membuka halaman masing-masing dengan sukses (`200 OK`). | **DIPREDIKSI GAGAL**: Menu *Input Register Baru* mengarah ke `/agenda/create` -> **404** (F-03). | `[ ]` |

---

#### Modul C: Pencatatan Permohonan Surat Baru / Create (`TS-CRT`)
| ID | Skenario Pengujian | Role / Prasyarat | Langkah Pengujian | Hasil yang Diharapkan (Expected Result) | Catatan Kondisi Kode Saat Ini | Hasil (Pass/Fail) |
|---|---|---|---|---|---|---|
| **TS-CRT-01** | Tambah permohonan surat valid (happy path) | Login sebagai **Admin** atau **Warga** | 1. Klik tombol **Form Input** di header (`/agenda/tambah`)<br>2. Verifikasi nomor surat otomatis terisi format `B / 140 / XXX / MM / YYYY`<br>3. Isi Nama `Andi Wijaya`, NIK `3308091205950001`, Alamat `Dusun Krajan RT 01/02`, Jenis `Surat Keterangan Domisili`, Keterangan `Pindah domisili kerja`<br>4. Klik **Simpan Pencatatan Surat** | Redirect ke `/agenda` dengan flash message sukses; data baru muncul di baris teratas daftar sesuai urutan tanggal & ID terbaru; KPI bertambah. | Sesuai (`AgendaController::store`). | `[ ]` |
| **TS-CRT-02** | Penggunaan tombol Quick Preset jenis surat | Berada di `/agenda/tambah` | 1. Klik preset **SKU (Usaha)**<br>2. Klik preset **Pengantar SKCK** | Dropdown *Jenis Surat* dan textarea *Keterangan* otomatis terisi sesuai preset dan kursor fokus ke textarea keterangan. | Sesuai (`agenda/create.php:290-312`). | `[ ]` |
| **TS-CRT-03** | Sinkronisasi bulan & tahun nomor surat saat tanggal diubah | Berada di `/agenda/tambah` | 1. Ubah *Tanggal Permohonan* menjadi `2027-03-15` | Field *Nomor Registrasi / Surat* otomatis berubah bagian bulan dan tahunnya menjadi `... / 03 / 2027`. | Sesuai (`agenda/create.php:314-332`). | `[ ]` |
| **TS-CRT-04** | Validasi server-side saat field wajib kosong / tidak valid | Berada di `/agenda/tambah` | 1. Hapus atribut `required` di DevTools (atau kirim POST langsung)<br>2. Kirim form dengan Nama 1 huruf (`A`) atau NIK `< 5` karakter (`123`) atau Alamat kosong | Sistem menolak penyimpanan, redirect kembali ke form dengan alert error validasi dalam bahasa Indonesia dan input lama (`withInput()`) tetap dipertahankan. | Catatan: di `create.php`, atribut `value="<?= old(...) ?>"` belum dipasang pada input form sehingga setelah redirect error, field kembali ke nilai default/kosong. | `[ ]` |
| **TS-CRT-05** | Validasi format NIK non-numerik / bukan 16 digit | Berada di `/agenda/tambah` | 1. Masukkan NIK berupa huruf `ABCDE` (5 karakter)<br>2. Isi field lainnya dengan valid<br>3. Simpan | Idealnya ditolak karena bukan 16 digit angka NIK. | Kondisi saat ini: **TERSIMPAN** karena rule hanya `min_length[5]` tanpa `numeric` atau `exact_length[16]` (F-09). | `[ ]` |
| **TS-CRT-06** | Tambah data dengan mengosongkan Nomor Agenda | Berada di `/agenda/tambah` | 1. Kosongkan field `nomor_agenda` (bypass `required` browser)<br>2. Simpan data valid | `AgendaController::store` otomatis memanggil `generateNomorAgenda($tanggal)` dan menyimpan nomor baru. | Sesuai (`AgendaController.php:144-146`). | `[ ]` |
| **TS-CRT-07** | Pengujian XSS pada input Nama / Keterangan / Alamat | Login sebagai Admin/Warga | 1. Masukkan `<script>alert('XSS')</script>` pada field Nama atau Keterangan<br>2. Simpan dan buka halaman daftar, detail, edit, dan print | Teks tampil sebagai literal string yang di-escape (`esc()`), script **tidak** dieksekusi di browser. | Seluruh view menggunakan `esc()` untuk field teks. (Periksa juga `confirmDelete` pada `index.php:265` jika `nomor_agenda` mengandung tanda kutip tunggal `'`). | `[ ]` |

---

#### Modul D: Detail, Edit & Quick Status / Read-Update (`TS-UPD`)
| ID | Skenario Pengujian | Role / Prasyarat | Langkah Pengujian | Hasil yang Diharapkan (Expected Result) | Catatan Kondisi Kode Saat Ini | Hasil (Pass/Fail) |
|---|---|---|---|---|---|---|
| **TS-UPD-01** | Melihat halaman detail surat & endpoint JSON | Login (semua role) | 1. Klik ikon mata (**Detail**) atau nama pemohon pada salah satu baris di `/agenda`<br>2. Akses `/agenda/detail/{id}` | Halaman `/agenda/detail-view/{id}` menampilkan seluruh 5 ketentuan pencatatan + waktu dibuat/diubah; `/agenda/detail/{id}` mengembalikan JSON `status: success`. | Sesuai; tombol **Edit** seharusnya hanya muncul untuk Admin (F-05). | `[ ]` |
| **TS-UPD-02** | Edit data permohonan surat oleh Admin | Login sebagai **Admin** | 1. Klik ikon pensil (**Edit**) pada salah satu baris<br>2. Ubah Alamat, Jenis Surat, Status menjadi `Selesai`, dan Keterangan<br>3. Klik **Perbarui Catatan Surat** | Redirect ke `/agenda` dengan flash message sukses; data di tabel dan halaman detail terbarui; `updated_at` berubah. | Sesuai (`AgendaController::update`). | `[ ]` |
| **TS-UPD-03** | Akses detail / edit untuk ID yang tidak ada | Login sebagai **Admin** | 1. Akses `/agenda/detail-view/99999`<br>2. Akses `/agenda/edit/99999`<br>3. Akses `/agenda/detail/99999` | Web view redirect ke `/agenda` dengan flash error *"Data pencatatan surat tidak ditemukan."*; endpoint JSON mengembalikan HTTP `404`. | Sesuai (`AgendaController.php:175, 272, 285`). | `[ ]` |
| **TS-UPD-04** | Quick status change (AJAX) oleh Admin & Pejabat | Login sebagai **Admin** atau **Pejabat** | 1. Di `/agenda`, klik badge status pada baris berstatus `Dalam Proses`<br>2. Konfirmasi popup SweetAlert *"Ya, Ubah Jadi Siap Diambil"*<br>3. Ulangi klik dari `Siap Diambil` -> `Selesai` -> `Dalam Proses` | Muncul notifikasi *"Status Diperbarui!"*, halaman reload, badge status dan angka KPI terupdate sesuai siklus status. | Sesuai (`agenda/index.php:314-366`). | `[ ]` |
| **TS-UPD-05** | Quick status change diblokir untuk Warga di UI | Login sebagai **Warga** | 1. Di `/agenda`, klik badge status pada baris mana pun | Tidak muncul popup konfirmasi dan status tidak berubah. | Sesuai di UI (`agenda/index.php:315-317`). | `[ ]` |
| **TS-UPD-06** | Toggle tema Light/Dark pada halaman Create/Edit/Detail | Berada di `/agenda/tambah`, `/agenda/edit/{id}`, atau `/agenda/detail-view/{id}` | 1. Klik ikon bulan/matahari di pojok kanan atas<br>2. Pindah ke halaman edit/detail lain atau refresh | Tema berubah antara Light dan Dark secara konsisten dan tersimpan di `localStorage` (`theme`). | Sesuai. | `[ ]` |
| **TS-UPD-07** | Mengirim `nomor_agenda` kosong saat Edit | Login sebagai **Admin** | 1. Di `/agenda/edit/{id}`, kosongkan field `nomor_agenda` (hapus `required` via DevTools) dan submit | Seharusnya mempertahankan nomor lama atau ditolak validasi. | Potensi tersimpan string kosong karena `update()` memakai `??` alih-alih `?:` (F-10). | `[ ]` |

---

#### Modul E: Penghapusan Data / Delete (`TS-DEL`)
| ID | Skenario Pengujian | Role / Prasyarat | Langkah Pengujian | Hasil yang Diharapkan (Expected Result) | Catatan Kondisi Kode Saat Ini | Hasil (Pass/Fail) |
|---|---|---|---|---|---|---|
| **TS-DEL-01** | Hapus data permohonan surat oleh Admin | Login sebagai **Admin** | 1. Klik ikon tempat sampah (**Hapus**) pada baris uji<br>2. Pada dialog SweetAlert, klik **Ya, Hapus!** | Redirect ke `/agenda` dengan pesan *"Data pencatatan surat berhasil dihapus!"*; baris hilang dari tabel & database; KPI berkurang. | Sesuai (`AgendaController::delete`). | `[ ]` |
| **TS-DEL-02** | Pembatalan hapus data pada dialog konfirmasi | Login sebagai **Admin** | 1. Klik ikon **Hapus**<br>2. Klik **Batal** pada dialog SweetAlert | Dialog tertutup, data tetap ada dan tidak terhapus. | Sesuai. | `[ ]` |
| **TS-DEL-03** | Hapus data dengan ID tidak ditemukan | Login sebagai **Admin** | 1. Akses `/agenda/delete/99999` | Redirect ke `/agenda` dengan flash error *"Data pencatatan surat tidak ditemukan."*. | Sesuai (`AgendaController.php:263`). | `[ ]` |

---

#### Modul F: Pratinjau & Cetak Register (`TS-PRT`)
| ID | Skenario Pengujian | Role / Prasyarat | Langkah Pengujian | Hasil yang Diharapkan (Expected Result) | Catatan Kondisi Kode Saat Ini | Hasil (Pass/Fail) |
|---|---|---|---|---|---|---|
| **TS-PRT-01** | Cetak semua data register | Login (semua role) | 1. Buka `/agenda` tanpa filter<br>2. Klik **Cetak Register** | Tab baru terbuka (`/agenda/print`), menampilkan Kop Surat resmi Kelurahan Bumirejo (logo Magelang), seluruh data urut tanggal ascending (`ASC`), dan blok tanda tangan. | Sesuai (`agenda/print.php`). | `[ ]` |
| **TS-PRT-02** | Cetak membawa filter aktif dari dashboard | Login; filter aktif di `/agenda` | 1. Di `/agenda`, filter `tgl_awal`, `tgl_akhir`, dan `kategori`<br>2. Klik **Cetak Register** | URL `/agenda/print?...` membawa parameter filter dan hanya mencetak baris sesuai filter. | Jika hanya `tgl_awal` atau `tgl_akhir` saja yang diisi, filter tanggal terabaikan saat print (F-07). | `[ ]` |
| **TS-PRT-03** | Cetak tanda bukti tunggal dari halaman Detail | Login; berada di `/agenda/detail-view/{id}` | 1. Klik tombol **Cetak Tanda Bukti / Register** | Membuka `/agenda/print?search={nomor_agenda}` dan menampilkan data surat tersebut. | Sesuai (`agenda/detail.php:176`). | `[ ]` |
| **TS-PRT-04** | Verifikasi tampilan media cetak (`@media print`) | Berada di `/agenda/print` | 1. Klik **Cetak / Simpan PDF** (atau tekan `Ctrl+P`) | Bar aksi biru/abu-abu di atas (`.no-print`) otomatis tersembunyi pada hasil pratinjau cetak/PDF. | Sesuai (`agenda/print.php:89-96`). | `[ ]` |

---

#### Modul G: Keamanan, Otorisasi & Edge Case (`TS-SEC`)
| ID | Skenario Pengujian | Role / Prasyarat | Langkah Pengujian | Hasil yang Diharapkan (Expected Result) | Catatan Kondisi Kode Saat Ini | Hasil (Pass/Fail) |
|---|---|---|---|---|---|---|
| **TS-SEC-01** | Akses `/agenda/*` tanpa login | Guest (Incognito / belum login) | 1. Buka `/agenda`, `/agenda/tambah`, `/agenda/edit/1`, `/agenda/delete/1`, `/agenda/print` | Seluruh URL diarahkan ke `/login` dengan flash error *"Silakan login terlebih dahulu."*. | Sesuai untuk prefix `agenda`. | `[ ]` |
| **TS-SEC-02** | Akses `/` dan `/surat/*` tanpa login | Guest (Incognito / belum login) | 1. Buka `/` dan `/surat`<br>2. Buka `/surat/tambah`, `/surat/edit/1`, `/surat/print`, `/surat/delete/1`<br>3. Kirim `POST /surat/store` dan `POST /surat/update-status/1` | **Seharusnya** ditolak dan diarahkan ke `/login`. | **DIPREDIKSI GAGAL (KRITIS)**: Filter `'auth'` tidak mencakup `/` dan `/surat/*` (F-01). | `[ ]` |
| **TS-SEC-03** | Privilege escalation oleh Warga/Pejabat (Edit & Delete) | Login sebagai **Warga** atau **Pejabat** | 1. Buka URL `/agenda/edit/1` secara langsung<br>2. Buka URL `/agenda/delete/1` secara langsung<br>3. Kirim `POST /agenda/update/1` | **Seharusnya** ditolak (`403 Forbidden` atau redirect error hak akses). | **DIPREDIKSI GAGAL (KRITIS)**: Controller tidak memvalidasi role (F-02). | `[ ]` |
| **TS-SEC-04** | Privilege escalation oleh Warga (Update Status AJAX) | Login sebagai **Warga** | 1. Ambil cookie session Warga<br>2. Kirim `POST /agenda/update-status/1` dengan body `status=Selesai` (via `curl` / DevTools `fetch`) | **Seharusnya** ditolak (`403 Forbidden`). | **DIPREDIKSI GAGAL (KRITIS)**: Endpoint `updateStatus` tidak mengecek role di backend (F-02). | `[ ]` |
| **TS-SEC-05** | Pengujian proteksi CSRF pada form POST | Login sebagai Admin | 1. Kirim `POST /agenda/store` atau `POST /login/process` tanpa field `csrf_test_name` atau dengan token palsu | **Seharusnya** ditolak dengan HTTP `403`. | **DIPREDIKSI GAGAL**: Filter `csrf` dikomentari di `Filters.php:69` (F-04). | `[ ]` |
| **TS-SEC-06** | SQL Injection pada parameter pencarian & filter | Login | 1. Masukkan `' OR '1'='1` atau `"; DROP TABLE agenda_umum;--` pada kolom `search` dan parameter `kategori`/`status` | Aplikasi tetap aman menggunakan query builder CI4 (parameterized binding), tidak terjadi error database atau kebocoran data. | Query Builder CI4 (`like()`, `where()`) melakukan escaping/binding secara default. | `[ ]` |

---

#### Modul H: Responsivitas & UX / Navigasi (`TS-UX`)
| ID | Skenario Pengujian | Role / Prasyarat | Langkah Pengujian | Hasil yang Diharapkan (Expected Result) | Catatan Kondisi Kode Saat Ini | Hasil (Pass/Fail) |
|---|---|---|---|---|---|---|
| **TS-UX-01** | Tampilan & navigasi di layar Mobile (`375x812`) | Login (semua role) | 1. Buka `/agenda` menggunakan mode responsive mobile di browser<br>2. Cari menu navigasi dan tombol **Keluar Sistem** | Tersedia menu drawer/hamburger agar pengguna mobile bisa berpindah menu dan melakukan logout; tabel dapat di-scroll horizontal tanpa merusak layout. | **DIPREDIKSI GAGAL pada navigasi/logout**: Sidebar `hidden md:flex` tidak memiliki tombol menu mobile (F-06). | `[ ]` |
| **TS-UX-02** | Pengujian menu placeholder pada sidebar | Login sebagai Admin, Pejabat, Warga | 1. Klik menu *Verifikasi Warga* (Admin), *Monitoring & Laporan* (Pejabat), *Ajukan Surat Baru* & *Riwayat Permohonan* (Warga) | Menu mengarah ke halaman fungsional yang sesuai. | Saat ini seluruh link tersebut bernilai `href="#"` (F-06). | `[ ]` |
| **TS-UX-03** | Error handling AJAX saat update status gagal | Login sebagai Admin/Pejabat | 1. Ubah ID target pada `toggleStatus(99999, ...)` via DevTools atau matikan server lokal sebelum klik konfirmasi | Sistem menampilkan pesan error yang informatif kepada user. | Saat ini tidak ada penanganan `!response.ok` / `.catch()` pada `fetch` (F-13). | `[ ]` |
| **TS-UX-04** | Kesesuaian jam real-time (`#liveClock`) & zona waktu | Berada di `/agenda` | 1. Amati jam pada header kanan atas dan timestamp `created_at` saat menyimpan data baru | Jam client menampilkan waktu lokal (`WIB`) dan waktu `created_at` pada halaman detail sesuai WIB. | Client JS menampilkan waktu lokal browser, namun `created_at` server memakai `UTC` karena `App::$appTimezone = 'UTC'` (F-11). | `[ ]` |

---

## 5. Ringkasan Rekomendasi Prioritas Perbaikan

1. **Prioritas 1 (Segera — Keamanan Kritis):**
   - Perbarui `app/Config/Filters.php` agar `AuthFilter` melindungi `'/'`, `'surat'`, `'surat/*'`, serta `'agenda'`, `'agenda/*'`.
   - Tambahkan pengecekan role (`admin`, `pejabat`, `warga`) di `AgendaController` (atau melalui filter role) untuk `create`, `store`, `edit`, `update`, `updateStatus`, dan `delete`.
   - Aktifkan filter `csrf` di `Filters::$globals['before']`, ubah endpoint `delete` dari `GET` menjadi `POST`/`DELETE`, dan sembunyikan tombol Edit di `agenda/detail.php` bagi non-admin.
2. **Prioritas 2 (Fungsional & UX Penting):**
   - Perbaiki link `/agenda/create` -> `/agenda/tambah` di `app/Views/layouts/app.php`.
   - Implementasikan atau rapikan menu sidebar yang masih `href="#"` serta tambahkan menu/tombol logout versi mobile.
   - Samakan filter tanggal `print()` dengan `index()`, integrasikan kolom `user_id` & `disetujui_oleh` ke `AgendaModel`, serta tambahkan `old()` value pada `agenda/create.php` agar input user tidak hilang saat validasi gagal.
3. **Prioritas 3 (Kualitas & Pengujian):**
   - Ubah `App::$appTimezone` ke `'Asia/Jakarta'` dan tampilkan nama hari berbahasa Indonesia pada daftar tabel.
   - Hapus blok akun demo dari `app/Views/auth/login.php` sebelum rilis produksi.
   - Tambahkan PHPUnit Feature Tests untuk `AuthFilter`, `AuthController`, dan `AgendaController` guna mencegah regresi keamanan.

---

## 6. Daftar Perbaikan yang Harus Dilakukan

### A. Prioritas Kritis (Keamanan & Otorisasi)
- [ ] **Tutup celah bypass login pada `/` dan `/surat/*`** (`app/Config/Filters.php:92-94`, `app/Config/Routes.php:8-32`)
  - Tambahkan `'/'`, `'surat'`, dan `'surat/*'` ke filter `'auth'` di `$filters` (atau terapkan filter `'auth'` secara global dengan pengecualian `login`, `login/*`, `logout`).
- [ ] **Tambahkan validasi role (RBAC) di sisi server / Controller** (`app/Controllers/AgendaController.php`)
  - Batasi hak akses langsung di backend (atau lewat filter role khusus), bukan hanya di UI:
    - `create()` & `store()`: hanya `admin` dan `warga`.
    - `edit()`, `update()`, `delete()`: hanya `admin`.
    - `updateStatus()`: hanya `admin` dan `pejabat` (tolak `warga` dengan status `403`).
- [ ] **Aktifkan proteksi CSRF & ubah endpoint Hapus dari `GET` ke `POST`/`DELETE`** (`app/Config/Filters.php:69`, `app/Config/Routes.php:21-22`, `app/Views/agenda/index.php:294-366`)
  - Aktifkan `'csrf'` pada `$globals['before']`, kirim header `X-CSRF-TOKEN` pada request `fetch` di fungsi `toggleStatus()`, dan ubah aksi `delete` menggunakan form `POST` + `csrf_field()`.

### B. Prioritas Tinggi (Bug Fungsional & Alur Utama)
- [ ] **Perbaiki broken link sidebar Admin (404)** (`app/Views/layouts/app.php:42`)
  - Ubah tautan `/agenda/create` pada menu *Input Register Baru* menjadi `/agenda/tambah` agar sesuai dengan `app/Config/Routes.php:13`.
- [ ] **Sembunyikan tombol Edit di halaman Detail untuk non-Admin** (`app/Views/agenda/detail.php:94-96, 173-175`)
  - Bungkus kedua tombol *Edit Data* / *Edit* dengan kondisi `session()->get('role') === 'admin'`.
- [ ] **Selesaikan atau rapikan menu sidebar `href="#"` & tambah navigasi/logout Mobile** (`app/Views/layouts/app.php:17-99`)
  - Arahkan menu *Ajukan Surat Baru* milik `warga` ke `/agenda/tambah`.
  - Implementasikan atau sembunyikan sementara menu placeholder `href="#"` (*Verifikasi Warga*, *Monitoring & Laporan*, *Riwayat Permohonan*).
  - Tambahkan tombol toggle sidebar/drawer dan tombol *Keluar Sistem* pada header mobile (saat ini sidebar memakai `hidden md:flex` sehingga user mobile tidak dapat logout).

### C. Prioritas Menengah (Integritas Data, Validasi & Logika)
- [ ] **Samakan logika filter tanggal di `print()` dengan `index()`** (`app/Controllers/AgendaController.php:328-331`)
  - Tambahkan kondisi `elseif ($tgl_awal)` dan `elseif ($tgl_akhir)` seperti di `index()` agar cetak tetap memfilter meskipun hanya salah satu tanggal yang diisi (ekstrak query filter menjadi helper bersama).
- [ ] **Gunakan kolom `user_id` dan `disetujui_oleh` yang sudah dibuat di migrasi** (`app/Models/AgendaModel.php:15-24`, `app/Controllers/AgendaController.php`)
  - Daftarkan `'user_id'` dan `'disetujui_oleh'` ke `$allowedFields`. Isi `user_id` dengan `session()->get('id')` saat `store()`, isi `disetujui_oleh` saat `pejabat`/`admin` mengubah status, dan gunakan `user_id` untuk memfilter *Riwayat Permohonan* warga.
- [ ] **Perketat validasi NIK, `nomor_agenda`, dan fallback saat `update()`** (`app/Models/AgendaModel.php:33-106`, `app/Controllers/AgendaController.php:218`)
  - Validasi `instansi` (NIK) dengan aturan `numeric|exact_length[16]` (jika wajib 16 digit NIK).
  - Tambahkan rule `required` dan `is_unique` pada `nomor_agenda` (dengan pengecualian `id` saat update), serta perbaiki `generateNomorAgenda()` jika penomoran perlu reset per tahun/bulan.
  - Ubah `$this->request->getPost('nomor_agenda') ?? $existing['nomor_agenda']` menjadi `?:` agar string kosong tidak menimpa nomor yang sudah ada.
- [ ] **Pertahankan input form saat validasi gagal (`old()`)** (`app/Views/agenda/create.php:195-260`)
  - Tambahkan helper `old('nama')`, `old('instansi')`, `old('alamat')`, `old('keterangan')`, dst. agar data isian user tidak hilang saat `store()` melakukan `redirect()->back()->withInput()`.

### D. Prioritas Rendah (UI/UX, Lokalisasi & Kesiapan Produksi)
- [ ] **Sesuaikan timezone ke `Asia/Jakarta` & lokalisasi nama hari** (`app/Config/App.php:136`, `app/Views/agenda/index.php:225`)
  - Ubah `$appTimezone = 'Asia/Jakarta'` dan ubah `date('l', ...)` ke nama hari bahasa Indonesia (Senin–Minggu).
- [ ] **Perbaiki error handling AJAX & highlight shortcut filter** (`app/Views/agenda/index.php:137-138, 344-363`)
  - Tambahkan state aktif untuk tombol shortcut *7 Hari Terakhir* dan *Bulan Ini*, serta tambahkan pengecekan `!response.ok` dan `.catch()` dengan alert error pada `toggleStatus()`.
- [ ] **Bersihkan detail UI & persiapan rilis produksi** (`app/Views/auth/login.php:27-45`, `app/Views/agenda/print.php:186-194`, `database.sql`, `tests/`)
  - Ganti class tidak valid `border-slate-750` di `login.php` (mis. ke `border-slate-700`) dan hapus blok kredensial akun demo sebelum deploy produksi.
  - Buat nama & NIP penandatangan di `print.php` dinamis atau sesuaikan dengan pejabat aktif (`Drs. H. Mulyono` di `UserRoleSeeder.php:22`).
  - Rapikan file `database.sql` (saat ini berisi file biner SQLite3, bukan SQL dump) dan tambahkan PHPUnit Feature Tests untuk `AuthFilter`, `AuthController`, `AgendaController`, dan `AgendaModel`.
