# 🚀 VyberTrack — System Monitoring & Reporting

![VyberTrack Badge](https://img.shields.io/badge/Status-Stable-green?style=for-the-badge&logo=laravel)
![PHP Version](https://img.shields.io/badge/PHP-8.2%2B-blue?style=for-the-badge&logo=php)
![Theme](https://img.shields.io/badge/Theme-Cyberpunk%20Dark-black?style=for-the-badge)

**VyberTrack** adalah aplikasi pelaporan tugas (*Ticketing System*) berbasis web yang dirancang khusus untuk **Uji Kompetensi Keahlian (UKK)**. Aplikasi ini menggunakan konsep **Role-Based Access Control (RBAC)** yang memisahkan tampilan dan hak akses antara **Karyawan** (Staff) dan **Supervisor** (Admin) dengan antarmuka bertema *Hacker/Cyberpunk*.

---

## 🔥 Fitur Utama (Key Features)

Aplikasi ini memiliki fitur keamanan dan fungsionalitas yang dibedakan berdasarkan hak akses:

### 1. Panel Karyawan (Staff / User)
* **🔒 Private Dashboard (MY_STATS):** Karyawan hanya bisa melihat statistik dan data laporan milik mereka sendiri. Tidak bisa mengintip data orang lain.
* **📝 Create Ticket with Evidence:** Melaporkan tugas dengan melampirkan bukti foto (Upload Image), Judul, Deskripsi, dan Tingkat Prioritas.
* **👀 Real-time Status Tracking:** Memantau status laporan apakah masih **Pending**, **Diproses (ACC)**, atau **Ditolak**.
* **⚠️ Feedback System:** Melihat pesan peringatan (*Admin Note*) dari Supervisor langsung di dashboard jika ada kesalahan pada laporan.
* **🛡️ Restricted Access:** Tombol hapus dan edit hanya tersedia untuk laporan milik sendiri.

### 2. Panel Supervisor (Admin)
* **global_monitoring Dashboard:** Statistik mencakup seluruh data sistem (Total Laporan Masuk, Pending, Selesai).
* **⚡ Supervisor Action Center:**
    * **✅ ACC / Approve:** Mengubah status laporan menjadi "Disetujui/Proses".
    * **❌ Reject:** Menolak laporan yang tidak valid.
    * **📢 Warning System:** Memberikan catatan/peringatan kepada karyawan tanpa mengubah data asli laporan.
* **🖨️ PDF Reporting:** Mengunduh rekapitulasi seluruh data laporan dalam format PDF siap cetak.
* **👥 User Management:** Melihat daftar personil dan menghapus akun pengguna (Dilengkapi proteksi: Admin Utama tidak bisa dihapus).

---

## 📖 Panduan Penggunaan (User Manual)

Berikut adalah alur penggunaan aplikasi untuk mendemokan sistem:

### 🅰️ Skenario Karyawan (Melapor Tugas)
1.  **Login:** Masuk menggunakan akun staff (Contoh: `staff@vybertrack.com`).
2.  **Buat Laporan:**
    * Klik tombol **"Buat_Laporan_Baru"** di pojok kanan atas.
    * Isi Judul, Deskripsi, pilih Prioritas (Low/Medium/High/Critical).
    * Upload Bukti Foto (Evidence).
    * Klik Simpan.
3.  **Monitoring:** Laporan akan muncul di tabel dengan status **"MENUNGGU"**.
4.  **Revisi (Opsional):** Jika ada ikon ⚠️ merah pada laporan, arahkan kursor untuk membaca pesan revisi dari Supervisor.

### 🅱️ Skenario Supervisor (Memantau & Menilai)
1.  **Login:** Masuk menggunakan akun admin (Contoh: `admin@vybertrack.com`).
2.  **Cek Dashboard:** Lihat angka statistik "GLOBAL_DATA" untuk memantau beban kerja tim.
3.  **Tindak Lanjut Laporan:**
    * Lihat tabel laporan yang masuk.
    * Klik tombol **Ungu (Status)** untuk melakukan **ACC** atau **TOLAK**.
    * Klik tombol **Merah (Warning)** untuk memberikan catatan revisi ke karyawan.
4.  **Cetak Laporan:** Klik tombol biru **"Export_All_Data.pdf"** di header untuk mengunduh laporan bulanan.
5.  **Kelola Personil:** Masuk ke menu "Data Personil" untuk melihat siapa saja yang terdaftar atau menghapus user non-aktif.

---

## 📐 Perancangan Sistem (System Design)

Berikut adalah dokumentasi visual mengenai alur dan struktur database aplikasi VyberTrack:

### 1. Entity Relationship Diagram (ERD)
Diagram ini menggambarkan struktur penyimpanan data dalam sistem. Terdapat dua entitas utama yaitu **Users** dan **Tickets** yang memiliki relasi *One-to-Many* (Satu User dapat memiliki banyak Tiket).

![ERD Diagram]
<img width="1080" height="589" alt="erd" src="https://github.com/user-attachments/assets/be338d28-ff08-411c-9997-2f65c898cea6" />

> *Gambar: Struktur Database VyberTrack yang efisien dan ternormalisasi.*

### 2. UML Use Case Diagram
<img width="1400" height="1000" alt="uml" src="https://github.com/user-attachments/assets/0d1e6ca3-d501-4f8b-93e1-5a03dd179e0d" />

Diagram ini menjelaskan interaksi antara aktor dengan sistem. Terlihat jelas pembagian hak akses (RBAC) dimana **Karyawan** fokus pada pelaporan, sedangkan **Supervisor** fokus pada manajemen dan monitoring.

![UML Use Case Diagram](masukkan-nama-file-uml-kamu-disini.png)
> *Gambar: Peta fitur berdasarkan hak akses pengguna.*

---

## 🛠️ Teknologi yang Digunakan (Tech Stack)

* **Backend Framework:** Laravel 12.x
* **Language:** PHP 8.2+
* **Database:** MySQL / MariaDB
* **Frontend Styling:** Tailwind CSS (Custom Dark Mode Configuration)
* **Templating Engine:** Laravel Blade
* **PDF Generator:** `barryvdh/laravel-dompdf`

---

## ⚙️ Instalasi & Konfigurasi (Installation)

Ikuti langkah ini untuk menjalankan project di komputer lokal (Localhost):

1.  **Clone Project:**
    ```bash
    git clone [https://github.com/username/vybertrack.git](https://github.com/username/vybertrack.git)
    cd vybertrack
    ```

2.  **Install Library:**
    ```bash
    composer install
    npm install && npm run build
    ```

3.  **Setup Database:**
    * Buat database baru di phpMyAdmin bernama `db_vybertrack`.
    * Copy file environment: `cp .env.example .env`
    * Atur konfigurasi di `.env`:
        ```env
        DB_DATABASE=db_vybertrack
        DB_USERNAME=root
        DB_PASSWORD=
        ```

4.  **Migrasi & Seeding (PENTING):**
    Jalankan perintah ini untuk membuat tabel dan akun dummy otomatis:
    ```bash
    php artisan migrate:fresh --seed
    ```

5.  **Jalankan Server:**
    ```bash
    php artisan serve
    ```
    Buka browser di: `http://127.0.0.1:8000`

---

## 🔑 Akun Demo (Default Credentials)

| Role | Email | Password |
| :--- | :--- | :--- |
| **Supervisor** | `admin@vybertrack.com` | `password` |
| **Karyawan** | `staff@vybertrack.com` | `password` |

---

*Project ini dibuat untuk keperluan Uji Kompetensi Keahlian (UKK).*
